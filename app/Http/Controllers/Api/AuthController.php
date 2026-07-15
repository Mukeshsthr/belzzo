<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use DateTime;
use DateInterval;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "contact_no" => "required",
            "state" => "nullable",
            "city" => "nullable",
            "area" => "nullable",
            "pincode" => "nullable",
            "address" => "nullable",
            "password" => "required|min:6",
        ]);

        // ✅ Check if email already exists
        if (
            DB::table("tbl_user")
                ->where("email", $request->email)
                ->exists()
        ) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "Email already registered",
                ],
                409
            );
        }

        // ✅ Check if contact number already exists
        if (
            DB::table("tbl_user")
                ->where("contact_no", $request->contact_no)
                ->exists()
        ) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "Contact number already registered",
                ],
                409
            );
        }

        // ✅ Get last user_common_id
        $lastUser = DB::table("tbl_user")
            ->select("user_common_id")
            ->orderByDesc("user_id")
            ->first();

        if (
            $lastUser &&
            preg_match("/USR(\d+)/", $lastUser->user_common_id, $matches)
        ) {
            $lastNumber = intval($matches[1]);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $newCommonId = "USR" . str_pad($newNumber, 4, "0", STR_PAD_LEFT);

        // ✅ Generate OTP
        $otp = rand(1000, 9999);

        // ✅ Insert new user
        $userId = DB::table("tbl_user")->insertGetId([
            "name" => $request->name,
            "user_common_id" => $newCommonId,
            "email" => $request->email,
            "contact_no" => $request->contact_no,
            "state" => $request->state,
            "city" => $request->city,
            "area" => $request->area,
            "pincode" => $request->pincode,
            "address" => $request->address,
            "password" => Hash::make($request->password),
            "role_nm" => "User",
            "role_id" => 0,
            "otp" => $otp,
            "active_sts" => 0,
            "delete_sts" => 0,
            "create_by" => 0,
            "register_date" => Carbon::now(),
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),
        ]);

        return response()->json(
            [
                "status" => true,
                "message" => "User registered successfully",
                "user_id" => $userId,
                "user_common_id" => $newCommonId,
                "otp" => $otp, // ✅ return generated OTP
            ],
            201
        );
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:tbl_user,user_id",
            "otp" => "required",
        ]);

        // Fetch user
        $user = DB::table("tbl_user")
            ->where("user_id", $request->user_id)
            ->where("otp", $request->otp)
            ->first();

        if (!$user) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "Invalid OTP",
                ],
                400
            );
        }

        // Update active_sts = 1 after OTP verified
        DB::table("tbl_user")
            ->where("user_id", $request->user_id)
            ->update([
                "active_sts" => 1,
                "updated_at" => now(),
            ]);

        return response()->json(
            [
                "status" => true,
                "message" => "OTP verified successfully. Account activated.",
            ],
            200
        );
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:tbl_user,user_id",
        ]);

        // ✅ Generate new OTP
        $newOtp = rand(1000, 9999);

        // ✅ Update in DB
        DB::table("tbl_user")
            ->where("user_id", $request->user_id)
            ->update([
                "otp" => $newOtp,
                "updated_at" => now(),
            ]);

        return response()->json(
            [
                "status" => true,
                "message" => "OTP resent successfully",
                "user_id" => $request->user_id,
                "otp" => $newOtp, // return OTP (later you can send via email/SMS)
            ],
            200
        );
    }

    public function login(Request $request)
    {
        $request->validate([
            "login_id" => "required", // can be email or contact_no
            "password" => "required",
        ]);

        // ✅ Find user by email or contact_no
        $user = DB::table("tbl_user")
            ->where("email", $request->login_id)
            ->orWhere("contact_no", $request->login_id)
            ->first();

        if (!$user) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "User not found",
                ],
                404
            );
        }

        // ✅ Check password
        if (!\Hash::check($request->password, $user->password)) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "Invalid credentials",
                ],
                401
            );
        }

        // ✅ Check if OTP verified
        if ($user->active_sts == 0) {
            $newOtp = rand(1000, 9999);

            DB::table("tbl_user")
                ->where("user_id", $user->user_id)
                ->update([
                    "otp" => $newOtp,
                    "updated_at" => now(),
                ]);

            return response()->json(
                [
                    "status" => false,
                    "message" => "OTP not verified. Please verify OTP.",
                    "user_id" => $user->user_id,
                    "email" => $user->email,
                    "contact_no" => $user->contact_no,
                    "otp" => $newOtp,
                ],
                403
            );
        }

        // ✅ Update last_login and current_login
        DB::table("tbl_user")
            ->where("user_id", $user->user_id)
            ->update([
                "last_login" => now(),
                // "current_login" => now(),
                "updated_at" => now(),
            ]);

        return response()->json(
            [
                "status" => true,
                "message" => "Login successful",
                "user_id" => $user->user_id,
                "email" => $user->email,
                "contact_no" => $user->contact_no,
                "user_common_id" => $user->user_common_id,
            ],
            200
        );
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            "login_id" => "required", // can be email or contact_no
        ]);

        // ✅ Find user by email or contact_no
        $user = DB::table("tbl_user")
            ->where("email", $request->login_id)
            ->orWhere("contact_no", $request->login_id)
            ->first();

        if (!$user) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "Account not found",
                ],
                404
            );
        }

        // ✅ Generate new OTP
        $newOtp = rand(1000, 9999);

        // ✅ Update user -> set active_sts = 0 + update OTP
        DB::table("tbl_user")
            ->where("user_id", $user->user_id)
            ->update([
                "active_sts" => 0,
                "otp" => $newOtp,
                "updated_at" => now(),
            ]);

        return response()->json(
            [
                "status" => true,
                "message" =>
                    "OTP sent successfully. Please verify to reset password.",
                "user_id" => $user->user_id,
                "email" => $user->email,
                "contact_no" => $user->contact_no,
                "otp" => $newOtp,
            ],
            200
        );
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:tbl_user,user_id",
            "new_password" => "required|min:6",
        ]);

        // ✅ Update password
        DB::table("tbl_user")
            ->where("user_id", $request->user_id)
            ->update([
                "password" => \Hash::make($request->new_password),
                "otp" => null, // clear otp if any
                "active_sts" => 1, // reactivate account
                "updated_at" => now(),
            ]);

        return response()->json(
            [
                "status" => true,
                "message" => "Password changed successfully",
            ],
            200
        );
    }

    public function getUserDetails(Request $request)
    {
        $request->validate([
            "user_id" => "required|exists:tbl_user,user_id",
        ]);

        $user = DB::table("tbl_user")
            ->select(
                "user_id",
                "user_common_id",
                "name",
                "email",
                "contact_no",
                "state",
                "city",
                "area",
                "pincode",
                "address",
                "role_id",
                "role_nm",
                "active_sts",
                "delete_sts",
                "otp",
                "register_date",
                "created_at",
                "updated_at"
            )
            ->where("user_id", $request->user_id)
            ->first();

        if (!$user) {
            return response()->json(
                [
                    "status" => false,
                    "message" => "User not found",
                ],
                404
            );
        }

        // 🛒 Get cart count
        $cartCount = DB::table("tbl_cart")
            ->where("user_id", $request->user_id)
            ->count();

        // ❤️ Get wishlist count
        $wishlistCount = DB::table("tbl_wishlist")
            ->where("user_id", $request->user_id)
            ->count();

        // Convert to array to add extra fields
        $userData = (array) $user;
        $userData["cart_count"] = $cartCount;
        $userData["wishlist_count"] = $wishlistCount;

        return response()->json(
            [
                "status" => true,
                "message" => "User details fetched successfully",
                "data" => $userData,
            ],
            200
        );
    }
    
    public function editProfile(Request $request)
{
    // Basic validation
    if (!$request->user_id) {
        return response()->json([
            "status" => false,
            "message" => "User ID is required",
        ], 400);
    }

    // Check if user exists
    $user = DB::table("tbl_user")->where("user_id", $request->user_id)->first();
    if (!$user) {
        return response()->json([
            "status" => false,
            "message" => "User not found",
        ], 404);
    }

    $updateData = [
        "updated_at" => Carbon::now(),
    ];

    // Update Full Name
    if ($request->filled("name")) {
        $updateData["name"] = $request->name;
    }

    // Update Email if changed and not already taken by another user
    if ($request->filled("email") && $request->email != $user->email) {
        $exists = DB::table("tbl_user")
            ->where("email", $request->email)
            ->where("user_id", "!=", $request->user_id)
            ->exists();
        if ($exists) {
            return response()->json([
                "status" => false,
                "message" => "Email already registered",
            ], 409);
        }
        $updateData["email"] = $request->email;
    }

    // Update Phone if changed and not already taken
    if ($request->filled("contact_no") && $request->contact_no != $user->contact_no) {
        $exists = DB::table("tbl_user")
            ->where("contact_no", $request->contact_no)
            ->where("user_id", "!=", $request->user_id)
            ->exists();
        if ($exists) {
            return response()->json([
                "status" => false,
                "message" => "Phone number already registered",
            ], 409);
        }
        $updateData["contact_no"] = $request->contact_no;
    }

    // Update State, City, Pincode
    if ($request->filled("state")) $updateData["state"] = $request->state;
    if ($request->filled("city")) $updateData["city"] = $request->city;
    if ($request->filled("pincode")) $updateData["pincode"] = $request->pincode;

    // Update DB
    DB::table("tbl_user")->where("user_id", $request->user_id)->update($updateData);

    // Return updated user data
    $updatedUser = DB::table("tbl_user")->where("user_id", $request->user_id)->first();

    return response()->json([
        "status" => true,
        "message" => "Profile updated successfully",
        "data" => $updatedUser,
    ], 200);
}
}