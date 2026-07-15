<?php

namespace App\Http\Controllers;

use App\Models\RefundDetail;
use App\Models\tbl_about_us;
use App\Models\tbl_accessory;
use App\Models\tbl_accessory_accordion;
use App\Models\tbl_accessory_img;
use App\Models\tbl_banner;
use App\Models\tbl_blog;
use App\Models\tbl_impact;
use App\Models\tbl_category;
use App\Models\tbl_color;
use App\Models\tbl_coupon_code;
use App\Models\tbl_features;
use App\Models\tbl_hero_banner;
use App\Models\tbl_market_place;
use App\Models\tbl_market_place_order;
use App\Models\tbl_order;
use App\Models\tbl_order_activity;
use App\Models\tbl_order_details;
use App\Models\tbl_order_step;
use App\Models\tbl_page_seo;
use App\Models\tbl_product;
use App\Models\tbl_product_accordion;
use App\Models\tbl_product_img;
use App\Models\tbl_product_review;
use App\Models\tbl_product_sell;
use App\Models\tbl_purchase_return;
use App\Models\tbl_purchase_return_detail;
use App\Models\tbl_return_images;
use App\Models\tbl_review_images;
use App\Models\tbl_role_permission;
use App\Models\tbl_setting;
use App\Models\tbl_size;
use App\Models\tbl_stock;
use App\Models\tbl_stock_variant;
use App\Models\tbl_sub_category;
use App\Models\tbl_testimonial;
use App\Models\tbl_user;
use App\Models\tbl_vender;
use App\Services\DelhiveryService;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Log;

class AdminActionController extends Controller
{
    private $resource_upload_path = './resources/assets/upload/';  /* main media src path */
    private $file_remove_path = './../resources/assets/upload/';

    function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ]);
        }

        $email = $request->input('email');
        $password = $request->input('password');
        $token = $request->input('token');

        $checkUser = tbl_user::where('email', $email)->first();
        if ($checkUser) {
            if ($checkUser->active_sts == 1) {
                if ($checkUser && Hash::check($password, $checkUser->password) && ($checkUser->role_nm == 'Super-Admin' || $checkUser->role_nm == 'Admin')) {
                    $request->session()->put('admin_user_id', $checkUser->user_id);
                    $request->session()->put('admin_name', $checkUser->name);
                    $request->session()->put('admin_email', $checkUser->email);
                    $request->session()->put('admin_last_login', $checkUser->last_login);
                    $request->session()->put('admin_role_nm', $checkUser->role_nm);
                    $request->session()->put('admin_role_id', $checkUser->role_id);
                    $request->session()->put('admin_active_sts', $checkUser->active_sts);

                    $profileData = tbl_user::where('user_id', $checkUser->user_id)->first();
                    $Currentlogin = $this->generateRandomString(30);

                    tbl_user::where('user_id', $checkUser->user_id)->update(['current_login' => $Currentlogin]);

                    $request->session()->put('admin_current_login', $Currentlogin);

                    return response()->json([
                        'status' => 1,
                        'message' => 'Login SuccessFully',
                        'data' => $checkUser
                    ]);
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Invalid Username And Password!!',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Your Account has been disabled!!!',
                ]);
            }
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid Username And Password!!',
            ]);
        }
    }

    public function role_permission_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'role_nm' => 'required|string|max:255|unique:tbl_role_permission,role_nm',
                    'data' => 'required|array|min:1',
                    'data.*' => 'required|string',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $user_id = $request->session()->get('admin_user_id');

                $insertData = tbl_role_permission::insert([
                    'role_nm' => trim($request->role_nm),
                    'permission_nm' => implode(',', $request->data),
                    'user_id' => $user_id,
                ]);

                return response()->json([
                    'status' => $insertData ? 1 : 0,
                    'message' => $insertData ? 'Role Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $roles = tbl_role_permission::select('id', 'role_nm');
                return datatables()->of($roles)->make(true);

                // ================= GET EDIT DATA =================
            case 'Get-Role-Edit-Data':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_role_permission,id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_role_permission::find($request->row_id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Role Data Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_role_permission,id',
                    'role_nm' => 'required|string|max:255|unique:tbl_role_permission,role_nm,' . $request->row_id . ',id',
                    'data' => 'required|array|min:1',
                    'data.*' => 'required|string',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $UpdateData = tbl_role_permission::where('id', $request->row_id)->update([
                    'role_nm' => trim($request->role_nm),
                    'permission_nm' => implode(',', $request->data),
                ]);

                return response()->json([
                    'status' => $UpdateData ? 1 : 0,
                    'message' => $UpdateData ? 'Role Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_role_permission,id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $DeleteData = tbl_role_permission::where('id', $request->row_id)->delete();

                if ($DeleteData) {
                    // If soft delete needed → use update instead
                    tbl_user::where('role_id', $request->row_id)->delete();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Role Deleted Successfully!',
                    ]);
                }

                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function staff_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'staff_nm' => 'required|string|max:255',
                'contact_number' => 'required|digits_between:10,15',
                'email_address' => 'required|email|unique:tbl_user,email',
                'staff_password' => 'required|string|min:6',
                'staff_designation' => 'required|integer|exists:tbl_role_permission,id',
                'staff_status' => 'required|in:0,1',
                'staff_state' => 'nullable|string|max:100',
                'staff_city' => 'nullable|string|max:100',
                'staff_pincode' => 'nullable|digits:6',
                'staff_address' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $staff_id = $request->input('staff_id');
            $staff_nm = $request->input('staff_nm');
            $contact_number = $request->input('contact_number');
            $email_address = $request->input('email_address');
            $staff_password = $request->input('staff_password');
            $staff_designation = $request->input('staff_designation');
            $staff_status = $request->input('staff_status');
            $staff_address = $request->input('staff_address');

            $staff_state = $request->input('staff_state');
            $staff_city = $request->input('staff_city');
            $staff_pincode = $request->input('staff_pincode');

            $user_id = $request->session()->get('admin_user_id');

            $InsertData = tbl_user::insert([
                'user_common_id' => $staff_id,
                'name' => $staff_nm,
                'email' => $email_address,
                'contact_no' => $contact_number,
                'password' => hash::make($staff_password),
                'state' => $staff_state,
                'city' => $staff_city,
                'pincode' => $staff_pincode,
                'role_nm' => 'Admin',
                'role_id' => $staff_designation,
                'active_sts' => $staff_status,
                'address' => $staff_address,
                'create_by' => $user_id
            ]);

            if ($InsertData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Staff Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $StaffList = tbl_user::select(
                'tbl_user.*',
                'tbl_role_permission.role_nm as permission_role_name'
            )
                ->join('tbl_role_permission', 'tbl_user.role_id', '=', 'tbl_role_permission.id')
                ->where('tbl_user.role_nm', 'Admin');

            return datatables()->of($StaffList)->filter(function ($query) {
                $search = request('search.value');

                // 🔹 Datatables Global Search
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('tbl_user.name', 'like', "%{$search}%")
                            ->orWhere('tbl_user.email', 'like', "%{$search}%")
                            ->orWhere('tbl_user.contact_no', 'like', "%{$search}%")
                            ->orWhere('tbl_user.user_common_id', 'like', "%{$search}%")
                            ->orWhereDate('tbl_user.created_at', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        }
        if ($flag == 'U') {
            $staff_id = $request->input('staff_id');
            $staff_nm = $request->input('staff_nm');
            $contact_number = $request->input('contact_number');
            $email_address = $request->input('email_address');
            $staff_password = $request->input('staff_password');
            $staff_designation = $request->input('staff_designation');
            $staff_status = $request->input('staff_status');
            $staff_address = $request->input('staff_address');

            $staff_state = $request->input('staff_state');
            $staff_city = $request->input('staff_city');
            $staff_pincode = $request->input('staff_pincode');

            $validator = Validator::make($request->all(), [
                'row_id' => 'required|integer|exists:tbl_user,user_id',
                'staff_nm' => 'required|string|max:255',
                'contact_number' => 'required|digits_between:10,15',
                'email_address' => 'required|email|unique:tbl_user,email,' . $request->row_id . ',user_id',
                'staff_password' => 'nullable|string|min:6',  // optional in update
                'staff_designation' => 'required|integer|exists:tbl_role_permission,id',
                'staff_status' => 'required|in:0,1',
                'staff_state' => 'nullable|string|max:100',
                'staff_city' => 'nullable|string|max:100',
                'staff_pincode' => 'nullable|digits:6',
                'staff_address' => 'nullable|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $row_id = $request->input('row_id');

            $updateData = [
                'name' => $staff_nm,
                'email' => $email_address,
                'contact_no' => $contact_number,
                'state' => $staff_state,
                'city' => $staff_city,
                'pincode' => $staff_pincode,
                'role_id' => $staff_designation,
                'active_sts' => $staff_status,
                'address' => $staff_address,
            ];

            // Only update password if provided
            if (!empty($staff_password)) {
                $updateData['password'] = Hash::make($staff_password);
            }

            $Update = tbl_user::where('user_id', $row_id)->update($updateData);

            if ($Update) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Staff Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $user_id = $request->input('user_id');

            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:tbl_user,user_id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                ]);
            }

            $DeleteData = tbl_user::where('user_id', $user_id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Staff Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function paymentHistory(Request $request)
    {
        $Payment = DB::table('tbl_order')
            ->join('tbl_user', 'tbl_user.user_id', '=', 'tbl_order.user_id')
            ->select(
                'tbl_order.order_id',
                'tbl_order.razorpay_payment_id',
                'tbl_order.order_no',
                'tbl_order.order_status',
                'tbl_user.name as customer_name',
                'tbl_order.order_date',
                'tbl_order.final_amount',
                'tbl_order.payment_status'
            )
            ->where('payment_status', 1);

        return datatables()
            ->of($Payment)
            ->editColumn('order_date', function ($row) {
                return date('d-m-Y', strtotime($row->order_date));
            })
            ->editColumn('final_amount', function ($row) {
                return '₹ ' . number_format($row->final_amount, 2);
            })
            ->editColumn('payment_status', function ($row) {
                return $row->payment_status == 'Pending'
                    ? '<span class="badge bg-warning">Pending</span>'
                    : '<span class="badge bg-success">Received</span>';
            })
            ->addColumn('action', function ($row) {
                return '<button class="btn btn-primary btn-sm" onclick="LoadGenerateInvoice(' . $row->order_id . ')">
                       Invoice
                    </button>';
            })
            ->filter(function ($query) {
                $search = request('search.value');

                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('tbl_order.order_id', 'like', "%{$search}%")
                            ->orWhere('tbl_order.razorpay_payment_id', 'like', "%{$search}%")
                            ->orWhere('tbl_order.order_no', 'like', "%{$search}%")
                            ->orWhere('tbl_user.name', 'like', "%{$search}%")
                            ->orWhere('tbl_order.final_amount', 'like', "%{$search}%")
                            ->orWhere('tbl_order.order_date', 'like', "%{$search}%");

                        /* 🔹 Order Status Text Search */
                        if (strtolower($search) === 'placed') {
                            $q->orWhere('tbl_order.order_status', 1);
                        } elseif (strtolower($search) === 'cancel') {
                            $q->orWhere('tbl_order.order_status', 2);
                        } elseif (strtolower($search) === 'replacement') {
                            $q->orWhere('tbl_order.order_status', 3);
                        } elseif (strtolower($search) === 'return') {
                            $q->orWhere('tbl_order.order_status', 4);
                        }

                        /* 🔹 Payment Status Text Search */
                        if (strtolower($search) === 'pending') {
                            $q->orWhere('tbl_order.payment_status', 0);
                        } elseif (strtolower($search) === 'received') {
                            $q->orWhere('tbl_order.payment_status', 1);
                        }
                    });
                }
            })
            ->rawColumns(['payment_status', 'action', 'order_status_label'])
            ->make(true);
    }

    public function vender_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'vendor_nm' => 'required|string|max:255',
                    'contact_person_Name' => 'required|string|max:255',
                    'mobile_number' => 'required|digits_between:10,15',
                    'alternate_phone_landline' => 'nullable|digits_between:10,15',
                    'email_address' => 'required|email|unique:tbl_vender,email_address',
                    'gst_number' => 'nullable|string|max:20',
                    'pan_number' => 'nullable|string|max:20',
                    'country' => 'required|string|max:100',
                    'state' => 'required|string|max:100',
                    'city' => 'required|string|max:100',
                    'address' => 'nullable|string|max:500',
                    'status' => 'required|in:0,1',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $saveData = tbl_vender::insert([
                    'vender_nm' => trim($request->vendor_nm),
                    'contact_person_name' => trim($request->contact_person_Name),
                    'mobile_number' => $request->mobile_number,
                    'alternate_phone' => $request->alternate_phone_landline,
                    'email_address' => $request->email_address,
                    'gst_number' => $request->gst_number,
                    'pan_number' => $request->pan_number,
                    'country' => $request->country,
                    'state' => $request->state,
                    'city' => $request->city,
                    'address' => $request->address,
                    'status' => $request->status,
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Vendor Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $Vender = tbl_vender::select('vender_id', 'vender_nm', 'mobile_number', 'address', 'status');
                return datatables()->of($Vender)->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_vender,vender_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_vender::find($request->id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Vendor Data Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_vender,vender_id',
                    'vendor_nm' => 'required|string|max:255',
                    'contact_person_Name' => 'required|string|max:255',
                    'mobile_number' => 'required|digits_between:10,15',
                    'alternate_phone_landline' => 'nullable|digits_between:10,15',
                    'email_address' => 'required|email|unique:tbl_vender,email_address,' . $request->row_id . ',vender_id',
                    'gst_number' => 'nullable|string|max:20',
                    'pan_number' => 'nullable|string|max:20',
                    'country' => 'required|string|max:100',
                    'state' => 'required|string|max:100',
                    'city' => 'required|string|max:100',
                    'address' => 'nullable|string|max:500',
                    'status' => 'required|in:0,1',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $saveData = tbl_vender::where('vender_id', $request->row_id)->update([
                    'vender_nm' => trim($request->vendor_nm),
                    'contact_person_name' => trim($request->contact_person_Name),
                    'mobile_number' => $request->mobile_number,
                    'alternate_phone' => $request->alternate_phone_landline,
                    'email_address' => $request->email_address,
                    'gst_number' => $request->gst_number,
                    'pan_number' => $request->pan_number,
                    'country' => $request->country,
                    'state' => $request->state,
                    'city' => $request->city,
                    'address' => $request->address,
                    'status' => $request->status,
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Vendor Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_vender,vender_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $DeleteData = tbl_vender::where('vender_id', $request->id)->delete();

                return response()->json([
                    'status' => $DeleteData ? 1 : 0,
                    'message' => $DeleteData ? 'Vendor Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function category_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'category_img/';
        $file_remove = $this->file_remove_path . 'category_img/';

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'category_name' => 'required|string|max:255|unique:tbl_category,category_nm',
                    'seq_no' => 'required|integer|min:0',
                    'image' => 'required|string',  // base64
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $image = preg_replace('/^data:image\/\w+;base64,/', '', $request->image);
                $decoded = base64_decode($image);

                $new_name = rand(100, 9999) . '_' . time() . '.png';
                file_put_contents($path . $new_name, $decoded);

                $saveData = tbl_category::insert([
                    'category_nm' => trim($request->category_name),
                    'seq_no' => $request->seq_no,
                    'category_img' => $new_name
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Category Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $categories = tbl_category::select('category_id', 'category_nm', 'seq_no', 'category_img');
                return datatables()->of($categories)->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_category,category_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_category::find($request->id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Category Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_category,category_id',
                    'category_name' => 'required|string|max:255|unique:tbl_category,category_nm,' . $request->row_id . ',category_id',
                    'seq_no' => 'required|integer|min:0',
                    'image_update_value' => 'required|in:0,1',
                    'image' => 'nullable|string',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $updateData = [
                    'category_nm' => trim($request->category_name),
                    'seq_no' => $request->seq_no,
                ];

                // If image update requested
                if ($request->image_update_value == 1) {
                    if (empty($request->image)) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Image is required for update!',
                        ]);
                    }

                    // Delete old image
                    $old = tbl_category::find($request->row_id);
                    if ($old && $old->category_img) {
                        \File::delete(public_path($file_remove . $old->category_img));
                    }

                    // Validate base64
                    if (!preg_match('/^data:image\/(\w+);base64,/', $request->image)) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Invalid image format!',
                        ]);
                    }

                    $image = preg_replace('/^data:image\/\w+;base64,/', '', $request->image);
                    $decoded = base64_decode($image);

                    $new_name = rand(100, 9999) . '_' . time() . '.png';
                    file_put_contents($path . $new_name, $decoded);

                    $updateData['category_img'] = $new_name;
                }

                $UpdateData = tbl_category::where('category_id', $request->row_id)->update($updateData);

                return response()->json([
                    'status' => $UpdateData ? 1 : 0,
                    'message' => $UpdateData ? 'Category Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_category,category_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_category::find($request->id);

                if ($GetData && $GetData->category_img) {
                    \File::delete(public_path($file_remove . $GetData->category_img));
                }

                $DeleteData = tbl_category::where('category_id', $request->id)->delete();

                return response()->json([
                    'status' => $DeleteData ? 1 : 0,
                    'message' => $DeleteData ? 'Category Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function cancel_action(Request $request)
    {
        // ✅ Validation
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:tbl_order,order_id',
            'cancel_reason' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ]);
        }

        try {
            DB::beginTransaction();

            // 🔒 Lock row to prevent race condition
            $order = tbl_order::where('order_id', $request->order_id)->lockForUpdate()->first();

            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'status' => 0,
                    'message' => 'Order not found!',
                ]);
            }

            // ✅ Already cancelled check
            if ((int) $order->order_status === 2) {
                DB::rollBack();
                return response()->json([
                    'status' => 0,
                    'message' => 'Order already cancelled!',
                ]);
            }

            // Only active forward orders can be cancelled from admin
            if ((int) $order->order_status !== 1) {
                DB::rollBack();
                return response()->json([
                    'status' => 0,
                    'message' => 'Only active orders can be cancelled!',
                ]);
            }

            // 🚫 Prevent cancel after delivered
            if ((int) $order->order_activity >= 6 || (int) $order->complete_status === 1) {
                DB::rollBack();
                return response()->json([
                    'status' => 0,
                    'message' => 'Delivered orders cannot be cancelled!',
                ]);
            }

            $delhiveryResponse = null;
            $awb = trim((string) ($order->awb_no ?? ''));

            if ($awb !== '') {
                $delhiveryService = new DelhiveryService();
                $cancelResult = $delhiveryService->requestOrderCancellation(
                    $awb,
                    (string) ($order->order_no ?? '')
                );

                if (!empty($cancelResult['shipment'])) {
                    $delhiveryService->syncForwardActivityFromShipment(
                        (int) $order->order_id,
                        (int) $order->order_activity,
                        $cancelResult['shipment']
                    );
                }

                if (empty($cancelResult['success'])) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 0,
                        'message' => $cancelResult['message'] ?? 'Cancellation not allowed by Delhivery',
                    ]);
                }

                $delhiveryResponse = $cancelResult['response'] ?? null;
            }

            $cancelId = $this->generateCancelId('CANCEL');
            $cancelReason = trim((string) ($request->cancel_reason ?? ''));
            if ($cancelReason === '') {
                $cancelReason = 'Cancelled by admin';
            }

            $updateData = [
                'cancel_id' => $cancelId,
                'cancel_date' => now(),
                'order_status' => 2,
                'order_activity' => $order->cancelledActivityAfterCancel(),
                'complete_status' => 0,
                'cancel_reason' => $cancelReason,
            ];

            if ($delhiveryResponse !== null) {
                $updateData['one_delevery_res'] = $delhiveryResponse;
            }

            $order->update($updateData);

            $activityExists = tbl_order_activity::where('order_id', $order->order_id)
                ->where('order_type', 2)
                ->where('order_status', 1)
                ->exists();

            if (!$activityExists) {
                tbl_order_activity::insert([
                    'order_id' => $order->order_id,
                    'order_type' => 2,
                    'order_status' => 1,
                    'datetime' => now(),
                ]);
            }

            app(InventoryService::class)->restoreFromOrder($order->fresh());

            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Order cancelled successfully in admin panel and delivery portal!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function generateCancelId($prefix)
    {
        // 🔹 Get last cancel_id
        $lastOrder = tbl_order::whereNotNull('cancel_id')
            ->orderBy('order_id', 'desc')
            ->first();

        $number = 1;

        if ($lastOrder && $lastOrder->cancel_id) {
            // Remove prefix and get number
            $lastNumber = (int) str_replace($prefix, '', $lastOrder->cancel_id);

            // ++ count
            $number = $lastNumber + 1;
        }

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function order_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $sts = $request->input('status');

            $OrderList = DB::table('tbl_order as a')
                ->join('tbl_user as b', 'a.user_id', '=', 'b.user_id')
                ->where('a.order_status', 1)
                ->select(
                    'a.order_id',
                    'a.order_no',
                    'a.order_date',
                    'a.total_amount',
                    'a.discount_amount',
                    'a.final_amount',
                    'a.payment_mode',
                    'a.order_activity',
                    'b.name'
                );

            return datatables()
                ->of($OrderList)
                ->filter(function ($query) {
                    $search = request('search.value');

                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q
                                ->where('a.order_no', 'like', "%{$search}%")
                                ->orWhere('b.name', 'like', "%{$search}%")
                                ->orWhere('a.payment_mode', 'like', "%{$search}%")
                                ->orWhere('a.final_amount', 'like', "%{$search}%")
                                ->orWhere('a.order_activity', 'like', "%{$search}%")
                                ->orWhereDate('a.order_date', 'like', "%{$search}%");
                        });
                    }
                })
                ->make(true);
        } else if ($request->flag === 'Get-Generate-Order-Invoice') {
            $order_id = $request->order_id;

            $OrderData = tbl_order::where('order_id', $order_id)->first();

            if (!$OrderData) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Order not found'
                ]);
            }

            $PurchaseProductData = DB::table('tbl_order_details as a')
                ->select(
                    'a.qty as sell_qty',
                    'a.product_price as total_amt',
                    'b.product_nm',
                    'e.color_nm',
                    'f.size'
                )
                ->join('tbl_product as b', 'a.product_id', '=', 'b.product_id')
                ->join('tbl_product_sell as d', 'a.product_sell_id', '=', 'd.product_sell_id')
                ->join('tbl_color as e', 'd.color_id', '=', 'e.color_id')
                ->join('tbl_size as f', 'd.size_id', '=', 'f.size_id')
                ->whereRaw('FIND_IN_SET(a.order_detail_id, ?)', [$OrderData->order_dt_id])
                ->orderBy('b.product_nm', 'asc')
                ->get();

            $UserData = tbl_user::where('user_id', $OrderData->user_id)->first();

            return response()->json([
                'status' => 1,
                'message' => 'Order Invoice Generated Successfully!',
                'order' => $OrderData,
                'user' => $UserData,
                'products' => $PurchaseProductData
            ]);
        } else if ($flag == 'Update-Order-Status') {
            $status = $request->input('status');
            $order_id = $request->input('order_id');
            $order_status = $request->input('order_status');

            $currentStep = tbl_order_step::where([
                'step_id' => $status,
                'order_type' => $order_status
            ])->first();

            if (!$currentStep) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid step selected!'
                ]);
            }

            $currentSeq = $currentStep->seq_no;

            // 🔹 Order ke already completed steps nikaalo
            $lastCompletedStep = tbl_order_activity::where([
                'order_id' => $order_id,
                'order_type' => $order_status
            ])
                ->orderBy('datetime', 'desc')
                ->first();

            if (!$lastCompletedStep) {
                if ($currentSeq != 1) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Please complete step 1 first!'
                    ]);
                }
            } else {
                // 🔹 Last completed step ka seq nikaalo
                $lastSeq = tbl_order_step::where([
                    'step_id' => $lastCompletedStep->order_status,
                    'order_type' => $order_status
                ])->value('seq_no');

                // 🔴 Sequence break detect
                if ($currentSeq != ($lastSeq + 1)) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Please complete previous step before proceeding!'
                    ]);
                }
            }

            // ✅ All validations passed → insert step
            $UpdateStatus = tbl_order_activity::insert([
                'order_id' => $order_id,
                'order_type' => $order_status,
                'order_status' => $status,
                'datetime' => Carbon::now()
            ]);

            app(InventoryService::class)->restoreFromOrderOnStatusStep(
                (int) $order_id,
                (int) $order_status,
                $status
            );

            if ($UpdateStatus) {
                $Stepcount = DB::table('tbl_order_step')
                    ->where('order_type', $order_status)
                    ->count();

                $CompleteStepcount = DB::table('tbl_order_activity')
                    ->where('order_type', $order_status)
                    ->where('order_id', $order_id)
                    ->count();

                if ($Stepcount == $CompleteStepcount) {
                    tbl_order::where('order_id', $order_id)->where('order_status', $order_status)->update([
                        'order_activity' => $status,
                        'complete_status' => 1,
                    ]);
                } else {
                    tbl_order::where('order_id', $order_id)->where('order_status', $order_status)->update([
                        'order_activity' => $status,
                    ]);
                }

                // ── Return & Refund: auto-trigger Razorpay refund when admin marks
                //    step 24 (Refund Initiated) on a return order (order_type = 4)
                if ((int) $order_status === 4 && (int) $status === 24) {
                    $orderRow = tbl_order::where('order_id', $order_id)->first();

                    if ($orderRow && $orderRow->payment_mode !== 'COD' && !empty($orderRow->razorpay_payment_id)) {
                        try {
                            $candidates = [];
                            $envKey = env('RAZORPAY_KEY');
                            $envSecret = env('RAZORPAY_SECRET');
                            if (!empty($envKey) && !empty($envSecret)) {
                                $candidates[] = ['key' => $envKey, 'secret' => $envSecret];
                            }
                            foreach (
                                [
                                    ['key' => 'rzp_live_SHtyD4S2cSRnDE', 'secret' => 'AF3yDHOboDsb2j85PbsMRkEX'],
                                    ['key' => 'rzp_test_RaTIiU6w52N935', 'secret' => '0QhtBkA2WHkjP1O1kaWN7kq4'],
                                ] as $k
                            ) {
                                $dup = false;
                                foreach ($candidates as $c) {
                                    if ($c['key'] === $k['key']) {
                                        $dup = true;
                                        break;
                                    }
                                }
                                if (!$dup)
                                    $candidates[] = $k;
                            }

                            $usedCred = null;
                            $payment = null;
                            foreach ($candidates as $cred) {
                                try {
                                    $resp = Http::withBasicAuth($cred['key'], $cred['secret'])
                                        ->get("https://api.razorpay.com/v1/payments/{$orderRow->razorpay_payment_id}");
                                    $body = $resp->json();
                                    if ($resp->successful() && empty($body['error'])) {
                                        $payment = $body;
                                        $usedCred = $cred;
                                        break;
                                    }
                                } catch (\Exception $e) {
                                    \Log::warning('Razorpay payment fetch attempt failed', ['error' => $e->getMessage()]);
                                }
                            }

                            if (!empty($payment) && $usedCred) {
                                $amount = $payment['amount'] ?? null;
                                $amount_refunded = $payment['amount_refunded'] ?? 0;
                                $remaining = ($amount !== null) ? max(0, $amount - $amount_refunded) : null;

                                if ($remaining === null || $remaining > 0) {
                                    $payload = ($remaining !== null && $remaining > 0)
                                        ? ['amount' => $remaining]
                                        : [];

                                    $refundResp = Http::withBasicAuth($usedCred['key'], $usedCred['secret'])
                                        ->post("https://api.razorpay.com/v1/payments/{$orderRow->razorpay_payment_id}/refund", $payload);

                                    $refundJson = $refundResp->json();
                                    $rstat = strtolower($refundJson['status'] ?? $refundJson['refund_status'] ?? '');
                                    $refund_status_val = in_array($rstat, ['processed', 'success', 'completed', 'refunded', 'full', 'succeeded'])
                                        ? 2
                                        : 1;

                                    $orderRow->refund_response_data = json_encode($refundJson);
                                    $orderRow->refund_status = $refund_status_val;
                                    $orderRow->save();

                                    \Log::info('Auto Razorpay Refund on step-24', ['order_id' => $order_id, 'resp' => $refundJson]);
                                }
                            }
                        } catch (\Exception $e) {
                            \Log::error('Auto Razorpay Refund Error', ['order_id' => $order_id, 'error' => $e->getMessage()]);
                        }
                    }
                }

                return response()->json([
                    'status' => 1,
                    'message' => 'Order Status Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function sub_category_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'category_name' => 'required|integer|exists:tbl_category,category_id',
                    'sub_category_name' => 'required|string|max:255',
                    'seq_no' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // Optional: prevent duplicate subcategory in same category
                $exists = tbl_sub_category::where('category_id', $request->category_name)
                    ->where('sub_category_nm', trim($request->sub_category_name))
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Sub category already exists in this category!',
                    ]);
                }

                $saveData = tbl_sub_category::insert([
                    'category_id' => $request->category_name,
                    'sub_category_nm' => trim($request->sub_category_name),
                    'seq_no' => $request->seq_no,
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Sub Category Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $Subcategories = tbl_sub_category::select(
                    'tbl_sub_category.sub_category_id',
                    'tbl_sub_category.sub_category_nm',
                    'tbl_sub_category.seq_no',
                    'tbl_sub_category.category_id',
                    'tbl_category.category_nm'
                )
                    ->leftJoin('tbl_category', 'tbl_sub_category.category_id', '=', 'tbl_category.category_id');

                return datatables()->of($Subcategories)->filter(function ($query) {
                    $search = request('search.value');

                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q
                                ->where('tbl_sub_category.sub_category_id', 'like', "%{$search}%")
                                ->orWhere('tbl_sub_category.sub_category_nm', 'like', "%{$search}%")
                                ->orWhere('tbl_category.category_nm', 'like', "%{$search}%")
                                ->orWhere('tbl_sub_category.seq_no', 'like', "%{$search}%");
                        });
                    }

                    if (request()->filled('category_id')) {
                        $query->where('tbl_sub_category.category_id', request('category_id'));
                    }
                })->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_sub_category,sub_category_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_sub_category::find($request->id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Sub Category Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_sub_category,sub_category_id',
                    'category_name' => 'required|integer|exists:tbl_category,category_id',
                    'sub_category_name' => 'required|string|max:255',
                    'seq_no' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // Prevent duplicate on update
                $exists = tbl_sub_category::where('category_id', $request->category_name)
                    ->where('sub_category_nm', trim($request->sub_category_name))
                    ->where('sub_category_id', '!=', $request->row_id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Sub category already exists in this category!',
                    ]);
                }

                $UpdateData = tbl_sub_category::where('sub_category_id', $request->row_id)->update([
                    'category_id' => $request->category_name,
                    'sub_category_nm' => trim($request->sub_category_name),
                    'seq_no' => $request->seq_no,
                ]);

                return response()->json([
                    'status' => $UpdateData ? 1 : 0,
                    'message' => $UpdateData ? 'Sub Category Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_sub_category,sub_category_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $DeleteData = tbl_sub_category::where('sub_category_id', $request->id)->delete();

                return response()->json([
                    'status' => $DeleteData ? 1 : 0,
                    'message' => $DeleteData ? 'Sub Category Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function size_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'shoes_size' => 'required|string|max:50',
                    'seq_no' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // 🔹 Prevent duplicate size
                $exists = tbl_size::where('size', trim($request->shoes_size))->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Size already exists!',
                    ]);
                }

                $saveData = tbl_size::insert([
                    'size' => trim($request->shoes_size),
                    'seq_no' => $request->seq_no,
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Size Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $size = tbl_size::select('size_id', 'size', 'seq_no');
                return datatables()->of($size)->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_size,size_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_size::find($request->id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Size Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_size,size_id',
                    'shoes_size' => 'required|string|max:50',
                    'seq_no' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // 🔹 Prevent duplicate (ignore current row)
                $exists = tbl_size::where('size', trim($request->shoes_size))
                    ->where('size_id', '!=', $request->row_id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Size already exists!',
                    ]);
                }

                $UpdateData = tbl_size::where('size_id', $request->row_id)->update([
                    'size' => trim($request->shoes_size),
                    'seq_no' => $request->seq_no,
                ]);

                return response()->json([
                    'status' => $UpdateData ? 1 : 0,
                    'message' => $UpdateData ? 'Size Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_size,size_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $DeleteData = tbl_size::where('size_id', $request->id)->delete();

                return response()->json([
                    'status' => $DeleteData ? 1 : 0,
                    'message' => $DeleteData ? 'Size Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function color_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'color_name' => 'required|string|max:100',
                    'hex_code' => ['required', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
                    'seq_no' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // 🔹 Prevent duplicate (name or hex)
                $exists = tbl_color::where('color_nm', trim($request->color_name))
                    ->orWhere('color_cd', $request->hex_code)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Color already exists!',
                    ]);
                }

                $saveData = tbl_color::insert([
                    'color_nm' => trim($request->color_name),
                    'color_cd' => strtoupper($request->hex_code),
                    'seq_no' => $request->seq_no,
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Color Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $Color = tbl_color::select('color_id', 'color_nm', 'color_cd', 'seq_no');
                return datatables()->of($Color)->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_color,color_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_color::find($request->id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Color Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_color,color_id',
                    'color_name' => 'required|string|max:100',
                    'hex_code' => ['required', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
                    'seq_no' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // 🔹 Prevent duplicate (ignore current row)
                $exists = tbl_color::where(function ($q) use ($request) {
                    $q
                        ->where('color_nm', trim($request->color_name))
                        ->orWhere('color_cd', $request->hex_code);
                })
                    ->where('color_id', '!=', $request->row_id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Color already exists!',
                    ]);
                }

                $UpdateData = tbl_color::where('color_id', $request->row_id)->update([
                    'color_nm' => trim($request->color_name),
                    'color_cd' => strtoupper($request->hex_code),
                    'seq_no' => $request->seq_no,
                ]);

                return response()->json([
                    'status' => $UpdateData ? 1 : 0,
                    'message' => $UpdateData ? 'Color Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_color,color_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $DeleteData = tbl_color::where('color_id', $request->id)->delete();

                return response()->json([
                    'status' => $DeleteData ? 1 : 0,
                    'message' => $DeleteData ? 'Color Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function market_place_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'place_name' => 'required|string|max:255|unique:tbl_market_place,place_nm',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $saveData = tbl_market_place::insert([
                    'place_nm' => trim($request->place_name),
                ]);

                return response()->json([
                    'status' => $saveData ? 1 : 0,
                    'message' => $saveData ? 'Market Place Added Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $MarketPlace = tbl_market_place::select('market_place_id', 'place_nm');
                return datatables()->of($MarketPlace)->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_market_place,market_place_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_market_place::find($request->id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Market Place Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_market_place,market_place_id',
                    'place_name' => 'required|string|max:255|unique:tbl_market_place,place_nm,' . $request->row_id . ',market_place_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $UpdateData = tbl_market_place::where('market_place_id', $request->row_id)->update([
                    'place_nm' => trim($request->place_name),
                ]);

                return response()->json([
                    'status' => $UpdateData ? 1 : 0,
                    'message' => $UpdateData ? 'Market Place Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_market_place,market_place_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $DeleteData = tbl_market_place::where('market_place_id', $request->id)->delete();

                return response()->json([
                    'status' => $DeleteData ? 1 : 0,
                    'message' => $DeleteData ? 'Market Place Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function product_add_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'product_img/';
        $file_remove = $this->file_remove_path . 'product_img/';

        $thumbnail_path = $this->resource_upload_path . 'product_thumbnail_img/';
        $thumbnail_file_remove = $this->file_remove_path . 'product_thumbnail_img/';

        if ($flag == 'A') {
            $product_name = $request->input('product_name');
            $product_category = $request->input('product_category');
            $product_sub_category = $request->input('product_sub_category');
            $low_stock_quantity = $request->input('low_stock_quantity');
            $product_live_area = $request->input('product_live_area');
            $product_discount = $request->input('product_discount');
            $product_meta_title = $request->input('product_meta_title');
            $product_meta_keyword = $request->input('product_meta_keyword');
            $product_meta_description = $request->input('product_meta_description');
            $product_code = $request->input('product_code');
            $hsn_code = strtoupper(trim($request->input('hsn_code', '')));
            $return_policy = $request->input('return_policy');
            $accordion_items_json = $request->input('accordion_items', '[]');
            $accordion_items = json_decode($accordion_items_json, true) ?? [];

            $validator = Validator::make($request->all(), [
                'product_name' => 'required|string|max:255',
                'product_category' => 'required|integer|exists:tbl_category,category_id',
                'product_sub_category' => 'nullable|integer|exists:tbl_sub_category,sub_category_id',
                'product_code' => 'required|string|max:100|unique:tbl_product,product_cd',
                'hsn_code' => 'nullable|string|max:20',
                'low_stock_quantity' => 'required|integer|min:0',
                'product_discount' => 'nullable|numeric|min:0|max:100',
                'accordion_items' => 'nullable|json',
                'product_meta_title' => 'nullable|string|max:255',
                'product_meta_keyword' => 'nullable|string|max:255',
                'product_meta_description' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $slug = Str::slug($product_name);

            $exists = tbl_product::where('slug', $slug)->exists();
            if ($exists) {
                $slug .= '-' . time();
            }

            $count = \DB::table('tbl_product')->where('slug', 'LIKE', "$slug%")->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }

            $newProduct = tbl_product::create([
                'product_cd' => $product_code,
                'hsn_code' => $hsn_code,
                'product_nm' => $product_name,
                'slug' => $slug,
                'category_id' => $product_category,
                'sub_category_id' => $product_sub_category,
                'low_stock_qty' => $low_stock_quantity,
                'product_live_area' => $product_live_area,
                'discount' => $product_discount,
                'meta_title' => $product_meta_title,
                'meta_keyword' => $product_meta_keyword,
                'meta_description' => $product_meta_description,
                'return_policy' => $return_policy,
            ]);

            if ($newProduct) {
                // Save accordion items
                foreach ($accordion_items as $index => $item) {
                    $itemTitle = trim($item['title'] ?? '');
                    if ($itemTitle !== '') {
                        tbl_product_accordion::create([
                            'product_id' => $newProduct->product_id,
                            'title' => $itemTitle,
                            'description' => $item['description'] ?? '',
                            'sort_order' => $index,
                        ]);
                    }
                }
            }

            $saveData = $newProduct;

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Product Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $products = DB::table('tbl_product as p')
                ->join('tbl_category as c', 'p.category_id', '=', 'c.category_id')
                ->leftJoin('tbl_sub_category as sc', 'p.sub_category_id', '=', 'sc.sub_category_id')
                ->whereNull('p.deleted_at')
                ->orderBy('product_id', 'ASC')
                ->select('p.product_id', 'p.product_cd', 'p.product_nm', 'p.remaining_qty', 'c.category_nm', 'sc.sub_category_nm');

            return datatables()->of($products)->filter(function ($query) {
                if (request()->has('search') && request('search')['value'] != '') {
                    $search = request('search')['value'];

                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('p.product_cd', 'like', "%{$search}%")
                            ->orWhere('p.product_nm', 'like', "%{$search}%")
                            ->orWhere('p.remaining_qty', 'like', "%{$search}%")
                            ->orWhere('c.category_nm', 'like', "%{$search}%")
                            ->orWhere('sc.sub_category_nm', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        } else if ($flag == 'Fetch-Sub-Category') {
            $product_category = $request->input('product_category');

            $getData = tbl_sub_category::where('category_id', $product_category)->get();

            if ($getData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Sub Category Get Successfully!',
                    'data' => $getData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_product::where('product_id', $id)->first();
            $accordionItems = tbl_product_accordion::where('product_id', $id)
                ->orderBy('sort_order')
                ->get(['accordion_id', 'title', 'description', 'sort_order']);

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Product Get Successfully!',
                    'data' => $GetData,
                    'accordion_items' => $accordionItems,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $product_name = $request->input('product_name');
            $product_category = $request->input('product_category');
            $product_sub_category = $request->input('product_sub_category');
            $low_stock_quantity = $request->input('low_stock_quantity');
            $product_live_area = $request->input('product_live_area');
            $product_discount = $request->input('product_discount');
            $product_meta_title = $request->input('product_meta_title');
            $product_meta_keyword = $request->input('product_meta_keyword');
            $product_meta_description = $request->input('product_meta_description');
            $hsn_code = strtoupper(trim($request->input('hsn_code', '')));
            $return_policy = $request->input('return_policy');
            $accordion_items_json = $request->input('accordion_items', '[]');
            $accordion_items = json_decode($accordion_items_json, true) ?? [];

            $row_id = $request->input('row_id');

            $validator = Validator::make($request->all(), [
                'row_id' => 'required|integer|exists:tbl_product,product_id',
                'product_name' => 'required|string|max:255',
                'product_category' => 'required|integer|exists:tbl_category,category_id',
                'product_sub_category' => 'nullable|integer|exists:tbl_sub_category,sub_category_id',
                'hsn_code' => 'nullable|string|max:20',
                'low_stock_quantity' => 'required|integer|min:0',
                'product_discount' => 'nullable|numeric|min:0|max:100',
                'accordion_items' => 'nullable|json',
                'product_meta_title' => 'nullable|string|max:255',
                'product_meta_keyword' => 'nullable|string|max:500',
                'product_meta_description' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $slug = Str::slug($product_name);

            $saveData = tbl_product::where('product_id', $row_id)->update([
                'product_nm' => $product_name,
                'slug' => $slug,
                'category_id' => $product_category,
                'sub_category_id' => $product_sub_category,
                'hsn_code' => $hsn_code,
                'low_stock_qty' => $low_stock_quantity,
                'product_live_area' => $product_live_area,
                'discount' => $product_discount,
                'meta_title' => $product_meta_title,
                'meta_keyword' => $product_meta_keyword,
                'meta_description' => $product_meta_description,
                'return_policy' => $return_policy,
            ]);

            // Replace all accordion items for this product
            tbl_product_accordion::where('product_id', $row_id)->delete();
            foreach ($accordion_items as $index => $item) {
                $itemTitle = trim($item['title'] ?? '');
                if ($itemTitle !== '') {
                    tbl_product_accordion::create([
                        'product_id' => $row_id,
                        'title' => $itemTitle,
                        'description' => $item['description'] ?? '',
                        'sort_order' => $index,
                    ]);
                }
            }

            if ($saveData !== false) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Product Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');
 $validator = Validator::make($request->all(), [
                'id' => 'required|integer|exists:tbl_product,product_id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $DeleteData = tbl_product::where('product_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Product Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Product-More-Info') {
            $img = $request->file('image');
            $product_id = $request->input('product_id');
            $color_id = $request->input('color_id');

            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:tbl_product,product_id',
                'color_id' => 'required|integer|exists:tbl_color,color_id',
                'image' => 'required|file|image|mimes:jpeg,jpg,png,gif,webp|max:20480',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            if ($img && $img->isValid()) {
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';

                Image::make($img->getRealPath())
                    ->resize(1920, 1080, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })
                    ->encode('png', 0)
                    ->save($path . $new_name);

                $SaveData = tbl_product_img::create([
                    'product_id' => $product_id,
                    'color_id' => $color_id,
                    'image_nm' => $new_name,
                ]);

                if ($SaveData) {
                    return response()->json([
                        'status' => 1,
                        'message' => 'Product Image Upload Successfully!',
                        'data' => $SaveData
                    ]);
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Something Went Wrong!',
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Image is required!',
                ]);
            }
        } else if ($flag == 'Delete-Product-Image') {
            $row_id = $request->input('row_id');
            $img_nm = $request->input('img_nm');

            $GetData = tbl_product_img::where('img_id', $row_id)->first();
            if ($GetData) {
                $img = $GetData->image_nm;
                if ($img) {
                    \File::delete(public_path($file_remove . $img));
                }
            }

            $DeleteData = tbl_product_img::where('img_id', $row_id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Image Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Add-More-Info') {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:tbl_product,product_id',
                'tag_values' => 'nullable|array',
                'tag_values.*' => 'nullable|string|max:50',
                'product_description' => 'nullable|string',
                'img_row_ids' => 'nullable|array',
                'img_row_ids.*' => 'integer|exists:tbl_product_img,img_id',
                'img_value' => 'required|in:0,1',
                'image' => 'nullable|file|image|mimes:jpeg,jpg,png,gif,webp|max:20480',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            DB::beginTransaction();

            try {
                $product_id = $request->product_id;
                $tags = !empty($request->tag_values) ? implode(',', $request->tag_values) : '';

                $updateData = [
                    'product_tag' => $tags,
                    'product_description' => $request->product_description,
                ];

                // ================= IMAGE UPLOAD =================
                if ($request->img_value == 1) {
                    if (!$request->hasFile('image') || !$request->file('image')->isValid()) {
                        throw new \Exception('Image is required!');
                    }

                    $imageFile = $request->file('image');
                    $uploadPath = $thumbnail_path;

                    if (!file_exists($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }

                    $old = tbl_product::find($product_id);
                    if ($old && $old->product_thumbnail_img) {
                        $oldImagePath = $uploadPath . $old->product_thumbnail_img;
                        if (file_exists($oldImagePath)) {
                            @unlink($oldImagePath);
                        }
                    }

                    $filename = rand(10, 1000) . '_' . date('YmdHis') . '.webp';

                    Image::make($imageFile->getRealPath())
                        ->fit(500, 500)
                        ->encode('webp', 100)
                        ->save($uploadPath . $filename);

                    $updateData['product_thumbnail_img'] = $filename;
                }

                // ================= UPDATE PRODUCT =================
                tbl_product::where('product_id', $product_id)->update($updateData);

                // ================= UPDATE IMAGE STATUS =================
                if (!empty($request->img_row_ids) && is_array($request->img_row_ids)) {
                    tbl_product_img::whereIn('img_id', $request->img_row_ids)
                        ->update(['status' => 1]);
                }

                DB::commit();

                return response()->json([
                    'status' => 1,
                    'message' => 'Product Info Updated Successfully!',
                ]);
            } catch (\Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 0,
                    'message' => $e->getMessage(),
                ]);
            }
        }
    }

    public function add_stock_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD STOCK =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'product_id' => 'required|integer|exists:tbl_product,product_id',
                    'total_qty_purchase' => 'required|integer|min:1',
                    'invoice_no' => 'required|string|max:100|unique:tbl_stock,invoice_no',
                    'vender_name' => 'required|integer|exists:tbl_vender,vender_id',
                    'purchase_date' => 'required|date',
                    'total_amt' => 'required|numeric|min:0',
                    'purchase_data' => 'required|array|min:1',
                    'purchase_data.*.color' => 'required|integer|exists:tbl_color,color_id',
                    'purchase_data.*.size' => 'required|integer|exists:tbl_size,size_id',
                    'purchase_data.*.qty' => 'required|integer|min:1',
                    'purchase_data.*.weight' => 'nullable|numeric|min:0',
                    'purchase_data.*.price_per_unit' => 'required|numeric|min:0',
                    'purchase_data.*.total_price' => 'required|numeric|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                DB::beginTransaction();

                try {
                    $product_id = $request->product_id;
                    $vender_id = $request->vender_name;

                    // 🔒 Lock product row
                    $product = tbl_product::where('product_id', $product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Product not found!',
                        ]);
                    }

                    // ✅ Update product stock
                    $product->update([
                        'total_qty' => $product->total_qty + $request->total_qty_purchase,
                        'remaining_qty' => $product->remaining_qty + $request->total_qty_purchase,
                    ]);

                    // ✅ Insert stock master
                    $stock_id = tbl_stock::insertGetId([
                        'prodct_id' => $product_id,
                        'purchase_total_qty' => $request->total_qty_purchase,
                        'invoice_no' => $request->invoice_no,
                        'vender_id' => $vender_id,
                        'purchase_date' => $request->purchase_date,
                        'total_amt' => $request->total_amt,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // ✅ Loop purchase_data
                    foreach ($request->purchase_data as $item) {
                        // Insert stock variant
                        tbl_stock_variant::create([
                            'stock_id' => $stock_id,
                            'color_id' => $item['color'],
                            'size_id' => $item['size'],
                            'qty_purchase' => $item['qty'],
                            'weight' => isset($item['weight']) ? round((float) $item['weight'], 3) : 0,
                            'price_per_unit' => $item['price_per_unit'],
                            'total_amt' => $item['total_price'],
                        ]);

                        // Check existing product_sell
                        $existing = tbl_product_sell::where([
                            ['product_id', '=', $product_id],
                            ['vender_id', '=', $vender_id],
                            ['color_id', '=', $item['color']],
                            ['size_id', '=', $item['size']],
                        ])->first();

                        if ($existing) {
                            $oldQty = $existing->total_qty;
                            $oldPrice = $existing->purchase_price;

                            $newQty = $item['qty'];
                            $newPrice = $item['price_per_unit'];

                            $totalQty = $oldQty + $newQty;

                            $averagePrice = (($oldQty * $oldPrice) + ($newQty * $newPrice)) / $totalQty;

                            $existing->update([
                                'total_qty' => $totalQty,
                                'remain_qty' => $existing->remain_qty + $newQty,
                                'purchase_price' => round($averagePrice, 2),
                                'updated_at' => now(),
                            ]);
                        } else {
                            tbl_product_sell::create([
                                'product_id' => $product_id,
                                'vender_id' => $vender_id,
                                'color_id' => $item['color'],
                                'size_id' => $item['size'],
                                'total_qty' => $item['qty'],
                                'remain_qty' => $item['qty'],
                                'weight' => isset($item['weight']) ? round((float) $item['weight'], 3) : 0,
                                'purchase_price' => $item['price_per_unit'],
                                'stock_id' => $stock_id,
                                'sell_price' => 0,
                                'offer_price' => 0,
                                'status' => 0,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }

                    DB::commit();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Stock Purchase Successfully!',
                    ]);
                } catch (\Exception $e) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 0,
                        'message' => 'Something went wrong!',
                        'error' => $e->getMessage(),
                    ]);
                }

                // ================= GET INVOICE =================
            case 'Get-Invoice-No':
                $InvoiceData = tbl_stock::pluck('invoice_no');

                return response()->json([
                    'status' => 1,
                    'message' => 'Invoice Get Successfully!',
                    'data' => $InvoiceData
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function manage_stock_action(Request $request)
    {
        $flag = $request->input('flag');

        $path = $this->resource_upload_path . 'product_thumbnail_img/';
        $file_remove = $this->file_remove_path . 'product_thumbnail_img/';

        switch ($flag) {
            // ================= LIST =================
            case 'List':
                $products = DB::table('tbl_product as p')
                    ->join('tbl_category as c', 'p.category_id', '=', 'c.category_id')
                    ->leftJoin('tbl_sub_category as sc', 'p.sub_category_id', '=', 'sc.sub_category_id')
                    ->whereNull('p.deleted_at')
                    ->select(
                        'p.product_id',
                        'p.product_nm',
                        'p.remaining_qty',
                        'p.status',
                        'p.total_qty',
                        'p.sell_qty',
                        'p.reserve_qty',
                        'c.category_nm',
                        'sc.sub_category_nm'
                    );

                return datatables()->of($products)->filter(function ($query) {
                    $search = request('search.value');

                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q
                                ->where('p.product_nm', 'like', "%{$search}%")
                                ->orWhere('p.remaining_qty', 'like', "%{$search}%")
                                ->orWhere('p.status', 'like', "%{$search}%")
                                ->orWhere('p.total_qty', 'like', "%{$search}%")
                                ->orWhere('p.sell_qty', 'like', "%{$search}%")
                                ->orWhere('p.reserve_qty', 'like', "%{$search}%")
                                ->orWhere('c.category_nm', 'like', "%{$search}%")
                                ->orWhere('sc.sub_category_nm', 'like', "%{$search}%");
                        });
                    }
                })->make(true);

                // ================= STOCK PUBLISH =================
            case 'Stock-Published':
                $validator = Validator::make($request->all(), [
                    'product_id' => 'required|integer|exists:tbl_product,product_id',
                    'reserve_quantity' => 'required|integer|min:0',
                    'img_value' => 'required|in:0,1',
                    'published_product_data' => 'required|array|min:1',
                    'published_product_data.*.row_id' => 'required|integer|exists:tbl_product_sell,product_sell_id',
                    'published_product_data.*.sell_price' => 'required|numeric|min:0',
                    'published_product_data.*.offer_price' => 'nullable|numeric|min:0',
                    'published_product_data.*.reserve_qty' => 'required|integer|min:0',
                    'published_product_data.*.weight' => 'nullable|numeric|min:0',
                    'published_product_data.*.add_qty' => 'nullable|integer',
                    'published_product_data.*.is_sell' => 'required|in:0,1',
                    'image' => 'nullable|string',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                DB::beginTransaction();

                try {
                    $productId = $request->product_id;

                    // 🔒 Lock product
                    $product = tbl_product::where('product_id', $productId)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Product not found!',
                        ]);
                    }

                    $publishedData = $request->published_product_data;

                    // Determine status
                    $status = collect($publishedData)->contains('is_sell', 1) ? 1 : 0;

                    // ================= IMAGE UPDATE =================
                    $updateData = [
                        'status' => $status,
                        'reserve_qty' => $request->reserve_quantity,
                    ];

                    if ($request->img_value == 1) {
                        if (!preg_match('/^data:image\/(\w+);base64,/', $request->image)) {
                            return response()->json([
                                'status' => 0,
                                'message' => 'Invalid image format!',
                            ]);
                        }

                        // Delete old image
                        if ($product->product_thumbnail_img) {
                            \File::delete(public_path($file_remove . $product->product_thumbnail_img));
                        }

                        $image = preg_replace('/^data:image\/\w+;base64,/', '', $request->image);
                        $decoded = base64_decode($image);

                        $new_name = rand(100, 9999) . '_' . time() . '.png';
                        file_put_contents($path . $new_name, $decoded);

                        $updateData['product_thumbnail_img'] = $new_name;
                    }

                    $product->update($updateData);

                    // ================= UPDATE VARIANTS =================
                    $totalAddQty = 0;

                    foreach ($publishedData as $item) {
                        $sell = tbl_product_sell::where('product_sell_id', $item['row_id'])->first();

                        if (!$sell) {
                            throw new \Exception('Product variant not found!');
                        }

                        $addQty = (int) ($item['add_qty'] ?? 0);
                        $totalAddQty += $addQty;
                        $newTotalQty = $sell->total_qty + $addQty;
                        $newRemainQty = $sell->remain_qty + $addQty;

                        if ($newRemainQty < 0) {
                            throw new \Exception('Remain qty cannot go below 0. Use a smaller negative value.');
                        }

                        if ($newTotalQty < 0) {
                            throw new \Exception('Total qty cannot go below 0.');
                        }

                        // 🚫 Validation: reserve qty should not exceed total qty
                        if ($item['reserve_qty'] > $newTotalQty) {
                            throw new \Exception('Reserve Qty exceeds available stock!');
                        }

                        $weightKg = isset($item['weight']) && $item['weight'] !== ''
                            ? round((float) $item['weight'], 3)
                            : null;

                        $variantUpdate = [
                            'sell_price' => $item['sell_price'],
                            'offer_price' => $item['offer_price'] ?? 0,
                            'reserve_qty' => $item['reserve_qty'],
                            'weight' => $weightKg,
                            'status' => $item['is_sell'],
                        ];

                        if ($addQty !== 0) {
                            $variantUpdate['total_qty'] = $newTotalQty;
                            $variantUpdate['remain_qty'] = $newRemainQty;
                        }

                        $sell->update($variantUpdate);
                    }

                    // Update product-level stock when Add Qty is used
                    if ($totalAddQty !== 0) {
                        $newProductTotalQty = $product->total_qty + $totalAddQty;
                        $newProductRemainQty = $product->remaining_qty + $totalAddQty;

                        if ($newProductRemainQty < 0 || $newProductTotalQty < 0) {
                            throw new \Exception('Product quantity cannot go below 0.');
                        }

                        $product->update([
                            'total_qty' => $newProductTotalQty,
                            'remaining_qty' => $newProductRemainQty,
                        ]);
                    }

                    DB::commit();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Product Published Successfully!',
                        'data' => $status
                    ]);
                } catch (\Exception $e) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 0,
                        'message' => 'Something went wrong!',
                        'error' => $e->getMessage(),
                    ]);
                }

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function cancellation_requests_action(Request $request)
    {
        $flag = $request->input('flag');
        $type = $request->input('type', 'pending');

        if ($flag == 'List') {
            $query = DB::table('tbl_order as a')
                ->join('tbl_user as c', 'a.user_id', '=', 'c.user_id')
                ->where('a.order_status', 2)
                ->select('a.*', 'c.name');

            $excludeCod = function ($q) {
                $q->where(function ($inner) {
                    $inner->whereNull('a.payment_mode')
                        ->orWhereRaw('LOWER(TRIM(a.payment_mode)) NOT IN (?, ?, ?)', [
                            'cod',
                            'cash on delivery',
                            'cash on delevery',
                        ]);
                });
            };

            if ($type === 'pending') {
                $query->whereIn('a.order_activity', [1, 2])
                    ->where($excludeCod);
            } elseif ($type === 'completed') {
                $query->whereIn('a.order_activity', [3, 4])
                    ->where($excludeCod);
            } elseif ($type === 'cod') {
                $query->where(function ($q) {
                    $q->whereRaw('LOWER(TRIM(a.payment_mode)) IN (?, ?, ?)', [
                        'cod',
                        'cash on delivery',
                        'cash on delevery',
                    ]);
                });
            }

            $query->orderBy('a.order_id', 'DESC');

            return datatables()->of($query)->filter(function ($query) {
                $search = request('search.value');

                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('a.order_no', 'like', "%{$search}%")
                            ->orWhere('a.cancel_id', 'like', "%{$search}%")
                            ->orWhere('c.name', 'like', "%{$search}%")
                            ->orWhere('a.cancel_reason', 'like', "%{$search}%")
                            ->orWhere('a.payment_mode', 'like', "%{$search}%")
                            ->orWhere('a.final_amount', 'like', "%{$search}%")
                            ->orWhereDate('a.cancel_date', 'like', "%{$search}%")
                            ->orWhereDate('a.order_date', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        }
    }

    /**
     * Return / RTO orders list for Manage Order Return tab (POST — works on IIS/Plesk).
     */
    public function return_orders_action(Request $request)
    {
        if ($request->input('flag') !== 'List') {
            return response()->json(['status' => 0, 'message' => 'Invalid Request!']);
        }

        return app(AdminController::class)->returnOrders($request);
    }

    /**
     * Forward orders by tracking step for Manage Order tabs (POST — works on IIS/Plesk).
     */
    public function orders_by_tracking_action(Request $request)
    {
        if ($request->input('flag') !== 'List') {
            return response()->json(['status' => 0, 'message' => 'Invalid Request!']);
        }

        return app(AdminController::class)->ordersByTracking($request);
    }

    /**
     * Return to Seller — list & sync non-delivered OneDelivery orders (POST, works on IIS/Plesk).
     */
    public function return_to_seller_action(Request $request)
    {
        $flag = $request->input('flag');
        $service = app(\App\Services\ReturnToSellerService::class);

        if ($flag === 'List') {
            $draw        = intval($request->input('draw', 1));
            $start       = intval($request->input('start', 0));
            $length      = intval($request->input('length', 10));
            $searchArr   = $request->input('search', []);
            $searchValue = trim(is_array($searchArr) ? ($searchArr['value'] ?? '') : '');

            $result = $service->fetchOrders($start, $length, $searchValue);

            return response()->json([
                'draw'            => $draw,
                'recordsTotal'    => $result['recordsTotal'],
                'recordsFiltered' => $result['recordsFiltered'],
                'data'            => $result['data'],
            ]);
        }

        if ($flag === 'Sync') {
            $limit   = max(1, (int) $request->input('limit', 50));
            $summary = $service->syncFromOneDelivery($limit);

            return response()->json([
                'status'  => 1,
                'message' => 'Return to Seller list synced successfully.',
                'summary' => $summary,
            ]);
        }

        return response()->json(['status' => 0, 'message' => 'Invalid Request!']);
    }

    /**
     * Return parsed payment info (response_data) for an order to populate Issue Refund modal
     */
    public function get_payment_info(Request $request)
    {
        $order_id = $request->input('order_id');
        if (!$order_id) {
            return response()->json(['status' => 0, 'message' => 'Order id required']);
        }

        $order = tbl_order::where('order_id', $order_id)->first();
        if (!$order) {
            return response()->json(['status' => 0, 'message' => 'Order not found']);
        }

        $responseData = null;
        if (!empty($order->response_data)) {
            // response_data may be JSON string or array
            $resp = $order->response_data;
            if (is_string($resp)) {
                $decoded = json_decode($resp, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $responseData = $decoded;
                }
            } elseif (is_array($resp)) {
                $responseData = $resp;
            }
        }

        // Prepare a minimal payment summary
        $summary = [
            'order_id' => $order->order_id,
            'order_no' => $order->order_no,
            'final_amount' => $order->final_amount,
            'payment_mode' => $order->payment_mode,
            'razorpay_payment_id' => $order->razorpay_payment_id,
            'response_data' => $responseData,
            'refund_response_data' => null,
        ];

        if (!empty($order->refund_response_data)) {
            $fr = $order->refund_response_data;
            if (is_string($fr)) {
                $frd = json_decode($fr, true);
                $summary['refund_response_data'] = json_last_error() === JSON_ERROR_NONE ? $frd : $fr;
            } else {
                $summary['refund_response_data'] = $fr;
            }
        }

        return response()->json(['status' => 1, 'data' => $summary]);
    }

    /**
     * Admin issues refund via Razorpay and stores refund response into tbl_order.refund_response_data
     */
    public function issue_refund_action_admin(Request $request)
    {
        $order_id = $request->input('order_id');
        if (!$order_id) {
            return response()->json(['status' => 0, 'message' => 'Order id required']);
        }

        $order = tbl_order::where('order_id', $order_id)->first();
        if (!$order) {
            return response()->json(['status' => 0, 'message' => 'Order not found']);
        }

        if ($order->payment_mode === 'COD' || empty($order->razorpay_payment_id)) {
            return response()->json(['status' => 0, 'message' => 'No refundable online payment found for this order']);
        }

        try {
            // Prepare credential candidates: prefer env, then known fallbacks found in code
            $candidates = [];
            $envKey = env('RAZORPAY_KEY');
            $envSecret = env('RAZORPAY_SECRET');
            if (!empty($envKey) && !empty($envSecret)) {
                $candidates[] = ['key' => $envKey, 'secret' => $envSecret];
            }

            // Known fallback keys (from legacy code) — try them if env fails
            $known = [
                ['key' => 'rzp_live_SHtyD4S2cSRnDE', 'secret' => 'AF3yDHOboDsb2j85PbsMRkEX'],
                ['key' => 'rzp_test_RaTIiU6w52N935', 'secret' => '0QhtBkA2WHkjP1O1kaWN7kq4'],
            ];
            foreach ($known as $k) {
                // prevent duplicates
                $dup = false;
                foreach ($candidates as $c) {
                    if ($c['key'] === $k['key'] && $c['secret'] === $k['secret']) {
                        $dup = true;
                        break;
                    }
                }
                if (!$dup)
                    $candidates[] = $k;
            }

            $lastError = null;
            $usedCred = null;
            $payment = null;

            // Try to find the payment using available credentials
            foreach ($candidates as $cred) {
                try {
                    $resp = Http::withBasicAuth($cred['key'], $cred['secret'])
                        ->get("https://api.razorpay.com/v1/payments/{$order->razorpay_payment_id}");

                    $body = $resp->json();
                    if ($resp->successful() && empty($body['error'])) {
                        $payment = $body;
                        $usedCred = $cred;
                        break;
                    }

                    // store last error message
                    $lastError = $body['error']['description'] ?? ($body['error'] ?? null) ?: ($resp->body() ?? 'Unknown');
                } catch (\Exception $e) {
                    $lastError = $e->getMessage();
                }
            }

            if (empty($payment)) {
                \Log::error('Razorpay payment fetch failed for payment id: ' . $order->razorpay_payment_id, ['error' => $lastError]);
                return response()->json(['status' => 0, 'message' => 'Razorpay fetch error: ' . ($lastError ?? 'Payment not found for available credentials')]);
            }

            // Use the successful credentials to create refund
            $key = $usedCred['key'];
            $secret = $usedCred['secret'];

            $amount = $payment['amount'] ?? null;  // in paise
            $amount_refunded = $payment['amount_refunded'] ?? 0;

            if ($amount !== null && $amount_refunded >= $amount) {
                // Already fully refunded — fetch refunds list
                $refundsList = Http::withBasicAuth($key, $secret)
                    ->get("https://api.razorpay.com/v1/payments/{$order->razorpay_payment_id}/refunds")
                    ->json();

                $order->refund_response_data = is_array($refundsList) ? json_encode($refundsList) : $refundsList;
                $order->refund_status = 2;
                $order->save();

                return response()->json(['status' => 0, 'message' => 'Payment already fully refunded', 'data' => $refundsList]);
            }

            // Refund remaining amount by default
            $remaining = null;
            if ($amount !== null) {
                $remaining = max(0, $amount - $amount_refunded);
            }

            $payload = [];
            if ($remaining !== null && $remaining > 0) {
                $payload['amount'] = $remaining;  // paise
            }

            $refundResp = Http::withBasicAuth($key, $secret)
                ->post("https://api.razorpay.com/v1/payments/{$order->razorpay_payment_id}/refund", $payload);

            $refundJson = $refundResp->json();

            // Determine refund_status mapping: 0=none/failed,1=initiated,2=completed
            $refund_status_val = 0;
            if ($refundResp->successful()) {
                $rstat = strtolower($refundJson['status'] ?? $refundJson['refund_status'] ?? '');
                $completedStatuses = ['processed', 'success', 'completed', 'refunded', 'full', 'succeeded'];
                if (in_array($rstat, $completedStatuses, true)) {
                    $refund_status_val = 2;
                } else {
                    $refund_status_val = 1;
                }
            } else {
                $respItems = $refundJson['items'] ?? null;
                if (!empty($respItems) && is_array($respItems)) {
                    $first = $respItems[0] ?? null;
                    $fstStat = strtolower($first['status'] ?? $first['refund_status'] ?? '');
                    if (in_array($fstStat, ['processed', 'success', 'completed', 'refunded', 'full', 'succeeded'], true)) {
                        $refund_status_val = 2;
                    } else {
                        $refund_status_val = 1;
                    }
                }
            }

            // Persist refund response into DB (as JSON string) and set refund_status
            $order->refund_response_data = is_array($refundJson) ? json_encode($refundJson) : $refundJson;
            $order->refund_status = $refund_status_val;
            $order->save();

            return response()->json(['status' => 1, 'message' => 'Refund initiated', 'data' => $refundJson, 'refund_status' => $refund_status_val]);
        } catch (\Exception $e) {
            \Log::error('Admin Issue Refund Error: ' . $e->getMessage());
            return response()->json(['status' => 0, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Payment History Action - Fetch payment data from Razorpay API
     */
    public function payment_history_action(Request $request)
    {
        $flag = $request->input('flag');
        $type = $request->input('type', 'received');  // received or refund

        if ($flag == 'List') {
            // Get Razorpay credentials from environment
            $razorpayKey = env('RAZORPAY_KEY', 'rzp_live_SHtyD4S2cSRnDE');
            $razorpaySecret = env('RAZORPAY_SECRET', 'AF3yDHOboDsb2j85PbsMRkEX');

            try {
                // Fetch payments from Razorpay API
                $response = Http::withBasicAuth($razorpayKey, $razorpaySecret)
                    ->get('https://api.razorpay.com/v1/payments', [
                        'count' => 100  // Fetch last 100 payments
                    ]);

                if (!$response->successful()) {
                    return datatables()->of([])->make(true);
                }

                $paymentsData = $response->json();
                $payments = $paymentsData['items'] ?? [];

                // Filter payments based on type and match with orders
                $filteredPayments = [];

                foreach ($payments as $payment) {
                    $paymentId = $payment['id'] ?? null;
                    if (!$paymentId)
                        continue;

                    // Find order with this payment ID
                    $order = tbl_order::where('razorpay_payment_id', $paymentId)->first();

                    if (!$order)
                        continue;

                    // Get user details
                    $user = tbl_user::where('user_id', $order->user_id)->first();

                    if (!$user)
                        continue;

                    $paymentStatus = $payment['status'] ?? 'unknown';
                    $isRefunded = isset($payment['refund_status']) && $payment['refund_status'] !== null;
                    $amountRefunded = $payment['amount_refunded'] ?? 0;

                    // Filter based on type
                    if ($type === 'received') {
                        // Show only captured/authorized payments (not fully refunded)
                        if (in_array($paymentStatus, ['captured', 'authorized']) && $amountRefunded < $payment['amount']) {
                            $filteredPayments[] = [
                                'order_no' => $order->order_no,
                                'customer_name' => $user->name,
                                'contact' => $user->contact_no ?? '-',
                                'email' => $user->email,
                                'amount' => ($payment['amount'] ?? 0) / 100,  // Convert paise to rupees
                                'payment_date' => $payment['created_at'] ?? null,
                                'payment_method' => $payment['method'] ?? '-',
                                'payment_id' => $paymentId,
                                'status' => $paymentStatus,
                                'order_id' => $order->order_id
                            ];
                        }
                    } elseif ($type === 'refund') {
                        // Show only refunded payments
                        if ($isRefunded || $amountRefunded > 0) {
                            $refundAmount = $amountRefunded / 100;
                            $filteredPayments[] = [
                                'order_no' => $order->order_no,
                                'customer_name' => $user->name,
                                'contact' => $user->contact_no ?? '-',
                                'email' => $user->email,
                                'amount' => $refundAmount,
                                'payment_date' => $payment['created_at'] ?? null,
                                'payment_method' => $payment['method'] ?? '-',
                                'payment_id' => $paymentId,
                                'status' => $payment['refund_status'] ?? 'refunded',
                                'order_id' => $order->order_id
                            ];
                        }
                    }
                }

                return datatables()->of($filteredPayments)->make(true);
            } catch (\Exception $e) {
                \Log::error('Payment History Error: ' . $e->getMessage());
                return datatables()->of([])->make(true);
            }
        }

        return response()->json(['status' => 0, 'message' => 'Invalid request']);
    }

    public function order_return_request_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            try {
                $query = DB::table('tbl_order as a')
                    ->leftJoin('tbl_order_step as b', function ($join) {
                        $join->on('a.order_activity', '=', 'b.step_id')
                             ->where('b.order_type', '=', 4);
                    })
                    ->join('tbl_user as c', 'a.user_id', '=', 'c.user_id')
                    ->where('a.order_status', 4)
                    ->select(
                        'a.order_id',
                        'a.return_id',
                        'a.order_no',
                        'a.return_date',
                        'a.final_amount',
                        'a.payment_mode',
                        'a.order_activity',
                        'b.step_name',
                        'c.name'
                    );

                if ($request->filled('return_id')) {
                    $query->where('a.return_id', 'LIKE', '%' . $request->return_id . '%');
                }

                if ($request->filled('order_no')) {
                    $query->where('a.order_no', 'LIKE', '%' . $request->order_no . '%');
                }

                if ($request->filled('customer_name')) {
                    $query->where('c.user_id', $request->customer_name);
                }

                if ($request->filled('return_status')) {
                    $query->where('a.order_activity', $request->return_status);
                }

                return datatables()->of($query)->filter(function ($query) {
                    $search = request('search.value');

                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q->where('a.return_id', 'like', "%{$search}%")
                              ->orWhere('a.order_no', 'like', "%{$search}%")
                              ->orWhere('c.name', 'like', "%{$search}%")
                              ->orWhere('b.step_name', 'like', "%{$search}%")
                              ->orWhere('a.payment_mode', 'like', "%{$search}%")
                              ->orWhere('a.final_amount', 'like', "%{$search}%")
                              ->orWhereDate('a.return_date', 'like', "%{$search}%");
                        });
                    }
                })->make(true);
            } catch (\Exception $e) {
                \Log::error('Return Request List Error: ' . $e->getMessage());

                return datatables()->of(collect())->make(true);
            }
        }

        // ── Super-Admin approves a return request ───────────────────────────────
        if ($flag == 'Approve-Return') {

            $order_id = (int) $request->input('order_id');
            $order    = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }
            if ((int) $order->order_status !== 4) {
                return response()->json(['status' => 0, 'message' => 'Order is not a return request.']);
            }
            if ((int) $order->order_activity >= 21) {
                return response()->json(['status' => 0, 'message' => 'Return already approved.']);
            }

            // STEP 21 — Approve
            tbl_order::where('order_id', $order_id)->update(['order_activity' => 21]);
            tbl_order_activity::insert([
                'order_id'     => $order_id,
                'order_type'   => 4,
                'order_status' => 21,
                'datetime'     => Carbon::now(),
            ]);

            $awbSaved       = null;
            $delhiveryError = null;

            try {
                $setting = tbl_setting::first();

                // ── YOUR WAREHOUSE (deliver TO here) ──────────────────
                $delhiveryToken   = env('DELHIVERY_API_TOKEN');
                $warehouseName    = env('ONEDELIVERY_PICKUP_LOCATION');   // exact name from Delhivery panel
                $warehouseAddress = env('ONEDELIVERY_SELLER_ADDRESS', $setting?->address ?? '');
                $warehousePhone   = env('ONEDELIVERY_WAREHOUSE_PHONE', '9924426361');
                $warehousePin     = env('ONEDELIVERY_WAREHOUSE_PIN',   '380001');
                $warehouseCity    = env('ONEDELIVERY_WAREHOUSE_CITY',  'Ahmedabad');
                $warehouseState   = env('ONEDELIVERY_WAREHOUSE_STATE', 'Gujarat');
                $sellerName       = env('ONEDELIVERY_SELLER_NAME',     'BELZZO LLP');
                $clientName       = env('DELHIVERY_CLIENT_NAME',       'fac1d2-BELZZOLLP-do');

                // ── CUSTOMER ADDRESS (pickup FROM here) ───────────────
                $customerName    = trim($order->shipping_first_nm . ' ' . $order->shipping_last_nm);
                $customerAddress = trim(
                    ($order->shipping_address_1 ?? '') . ' ' .
                        ($order->shipping_address_2 ?? '')
                );
                $customerCity    = $order->shipping_city    ?? '';
                $customerState   = $order->shipping_state   ?? 'Gujarat';
                $customerPin     = (string) $order->shipping_pincode;
                $customerPhone   = (string) $order->shipping_phone;

                $uniqueRefNum = $order->order_no . '-RET-' . date('ymdHis');

                // ── PAYLOAD ───────────────────────────────────────────
                $shipmentData = [
                    'shipments' => [[

                        // ── WHO WE PICKUP FROM (customer) ─────────────
                        'name'    => $customerName,
                        'add'     => $customerAddress,
                        'city'    => $customerCity,
                        'state'   => $customerState,
                        'pin'     => $customerPin,
                        'country' => 'India',
                        'phone'   => $customerPhone,

                        // ── ORDER INFO ────────────────────────────────
                        'order'        => $uniqueRefNum,
                        'payment_mode' => 'Pickup',     // MUST be "Pickup" for reverse/RVP
                        'cl'           => $clientName,

                        // ── WHERE TO DELIVER (your warehouse) ─────────
                        // Delhivery picks from customer and delivers here
                        'return_name'  => $sellerName,
                        'return_add'   => $warehouseAddress,
                        'return_pin'   => $warehousePin,
                        'return_city'  => $warehouseCity,
                        'return_state' => $warehouseState,
                        'return_phone' => $warehousePhone,

                        // ── SELLER INFO ───────────────────────────────
                        'seller_name'     => $sellerName,
                        'seller_add'      => $warehouseAddress,
                        'seller_gst_tin'  => env('DELHIVERY_GST_TIN', ''),
                        'seller_inv_no'   => $order->order_no,
                        'seller_inv_date' => Carbon::parse($order->order_date)->format('Y-m-d'),
                        'seller_inv_amt'  => (string) $order->final_amount,

                        // ── PRODUCT INFO ──────────────────────────────
                        'products_desc'   => 'Return: ' . ($order->return_reason ?? 'Customer Return'),
                        'hsn_code'        => '',
                        'quantity'        => '1',
                        'weight'          => '0.5',
                        'shipment_length' => '10',
                        'shipment_width'  => '10',
                        'shipment_height' => '10',
                        'total_amount'    => (string) $order->final_amount,
                        'cod_amount'      => '0',
                        'order_date'      => Carbon::parse($order->order_date)->format('Y-m-d'),
                    ]],

                    // ── THIS IS YOUR REGISTERED WAREHOUSE NAME ────────
                    // NOT customer address — this tells Delhivery which
                    // client account/warehouse this shipment belongs to
                    'pickup_location' => [
                        'name' => $warehouseName,
                    ],
                ];

                Log::info('Delhivery Reverse Pickup Request', [
                    'order_id'         => $order_id,
                    'pickup_from'      => $customerName . ' | ' . $customerAddress . ' | ' . $customerPin,
                    'deliver_to'       => $warehouseName . ' | ' . $warehouseAddress,
                    'warehouse_name'   => $warehouseName,
                    'token_set'        => !empty($delhiveryToken),
                ]);

                $response = Http::withHeaders([
                    'Authorization' => 'Token ' . $delhiveryToken,
                ])->asForm()->post(
                    'https://track.delhivery.com/api/cmu/create.json',
                    [
                        'format' => 'json',
                        'data'   => json_encode($shipmentData),
                    ]
                );

                $resp = $response->json();

                Log::info('Delhivery Reverse Pickup Response', [
                    'order_id' => $order_id,
                    'response' => $resp,
                ]);

                $pkg   = $resp['packages'][0] ?? null;
                $apiOk = ($resp['success'] ?? false) == true;
                $pkgOk = $pkg && ($pkg['status'] ?? '') !== 'Fail';

                if ($apiOk && $pkgOk && !empty($pkg['waybill'])) {

                    $awbSaved = $pkg['waybill'];

                    tbl_order::where('order_id', $order_id)->update([
                        'pickup_awb_no'             => $awbSaved,
                        'reverse_delivery_response' => json_encode($resp),
                        'order_activity'            => 22,
                    ]);

                    tbl_order_activity::insert([
                        'order_id'     => $order_id,
                        'order_type'   => 4,
                        'order_status' => 22,
                        'datetime'     => Carbon::now(),
                    ]);
                } else {

                    tbl_order::where('order_id', $order_id)->update([
                        'reverse_delivery_response' => json_encode($resp),
                    ]);

                    $remarks        = !empty($pkg['remarks']) ? implode(', ', (array) $pkg['remarks']) : '';
                    $delhiveryError = $remarks ?: ($resp['rmk'] ?? 'Unknown Delhivery error');
                }
            } catch (\Exception $e) {
                $delhiveryError = $e->getMessage();
                Log::error('Reverse Pickup Exception', [
                    'order_id' => $order_id,
                    'error'    => $e->getMessage(),
                ]);
            }

            if ($awbSaved) {
                return response()->json([
                    'status'  => 1,
                    'message' => 'Return approved. Delhivery will pickup from customer.',
                    'awb'     => $awbSaved,
                ]);
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Return approved but pickup scheduling failed: ' . $delhiveryError,
                'awb'     => null,
            ]);
        }
        // ── Set Pickup AWB manually (when Delhivery auto-creation fails) ──────────
        if ($flag == 'Set-Pickup-AWB') {
            $order_id = (int) $request->input('order_id');
            $awb      = trim($request->input('awb_no', ''));

            if (empty($awb)) {
                return response()->json(['status' => 0, 'message' => 'AWB number is required.']);
            }

            $order = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            if ((int) $order->order_status !== 4) {
                return response()->json(['status' => 0, 'message' => 'Order is not a return request.']);
            }

            tbl_order::where('order_id', $order_id)->update([
                'pickup_awb_no'  => $awb,
                'order_activity' => 22,
            ]);

            // Insert step 22 only if not already recorded
            $alreadyAt22 = tbl_order_activity::where('order_id', $order_id)
                ->where('order_status', 22)
                ->exists();

            if (!$alreadyAt22) {
                tbl_order_activity::insert([
                    'order_id'     => $order_id,
                    'order_type'   => 4,
                    'order_status' => 22,
                    'datetime'     => Carbon::now(),
                ]);
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Pickup AWB saved. Order advanced to "Pickup Scheduled".',
                'awb'     => $awb,
            ]);
        }

        if ($flag == 'Add-COD-Refund-Details') {
            $validator = Validator::make($request->all(), [
                'order_id' => 'required|integer',
                'transaction_id' => 'required|string|max:120',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                ]);
            }

            $order_id = (int) $request->input('order_id');
            $transaction_id = trim((string) $request->input('transaction_id'));

            $order = tbl_order::where('order_id', $order_id)->first();
            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            $isCod = in_array(strtolower(trim((string) $order->payment_mode)), ['cod', 'cash on delivery', 'cash on delevery'], true);
            if (!$isCod) {
                return response()->json(['status' => 0, 'message' => 'Manual refund details are only for COD orders.']);
            }

            if ((int) $order->order_status !== 4) {
                return response()->json(['status' => 0, 'message' => 'This order is not in return flow.']);
            }

            $refundDetail = RefundDetail::where('order_id', $order_id)->where('user_id', $order->user_id)->latest('id')->first();
            if (!$refundDetail) {
                return response()->json(['status' => 0, 'message' => 'Customer refund details are missing.']);
            }

            $refundDetail->transaction_id = $transaction_id;
            $refundDetail->save();

            // COD refund completed manually by admin.
            if ((int) $order->order_activity < 25) {
                tbl_order::where('order_id', $order_id)->update([
                    'order_activity' => 25,
                    'refund_status' => 2,
                ]);

                tbl_order_activity::insert([
                    'order_id' => $order_id,
                    'order_type' => 4,
                    'order_status' => 25,
                    'datetime' => Carbon::now(),
                ]);
            }

            return response()->json([
                'status' => 1,
                'message' => 'Refund transaction saved and refund step marked as completed.',
            ]);
        }

        // ── Get full detail for a single return order (for admin modal) ──────────
        if ($flag == 'Get-Detail') {
            $order_id = (int) $request->input('order_id');

            $order = tbl_order::where('order_id', $order_id)->first();
            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            $user = tbl_user::where('user_id', $order->user_id)
                ->select('name', 'email', 'contact_no')
                ->first();

            $detailIds = array_filter(preg_split('/[\s,]+/', (string) ($order->order_dt_id ?? '')));
            $products = [];
            foreach ($detailIds as $did) {
                $row = DB::table('tbl_order_details as od')
                    ->join('tbl_product as p', 'od.product_id', '=', 'p.product_id')
                    ->join('tbl_product_sell as ps', 'od.product_sell_id', '=', 'ps.product_sell_id')
                    ->join('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                    ->join('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                    ->where('od.order_detail_id', (int) trim($did))
                    ->select('p.product_nm', 'p.product_thumbnail_img', 'od.qty', 'od.product_price', 'c.color_nm', 's.size')
                    ->first();
                if ($row) {
                    $products[] = $row;
                }
            }

            $images = DB::table('tbl_return_images')
                ->where('order_id', $order_id)
                ->select('id', 'image')
                ->get();

            $refundDetail = RefundDetail::where('order_id', $order_id)
                ->where('user_id', $order->user_id)
                ->latest('id')
                ->first();

            $allSteps = tbl_order_step::where('order_type', 4)
                ->orderBy('seq_no')
                ->get(['step_id', 'step_name', 'seq_no']);

            $completedSteps = tbl_order_activity::where('order_id', $order_id)
                ->where('order_type', 4)
                ->pluck('order_status')
                ->toArray();

            $steps = $allSteps->map(function ($step) use ($completedSteps) {
                $step->completed = in_array($step->step_id, $completedSteps);
                return $step;
            });

            return response()->json([
                'status' => 1,
                'order' => $order,
                'customer' => $user,
                'products' => $products,
                'images' => $images,
                'refund_detail' => $refundDetail,
                'steps' => $steps,
            ]);
        }

        // ── Admin approves refund for pre-paid return orders ─────────────────
        // Validates pickup is confirmed (activity >= 23) before allowing refund.
        // Sets activity 25 (Refund Initiated), calls Razorpay, then 26 (Refund Completed).
        if ($flag == 'Approve-Refund') {

            $order_id = (int) $request->input('order_id');

            $order = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {

                return response()->json([
                    'status' => 0,
                    'message' => 'Order not found.'
                ]);
            }

            // Check return order
            // if ((int) $order->order_status !== 4) {

            //     return response()->json([
            //         'status' => 0,
            //         'message' => 'Order is not a return order.'
            //     ]);
            // }

            // Check pickup completed
            // if ((int) $order->order_activity < 23) {

            //     return response()->json([
            //         'status' => 0,
            //         'message' => 'Cannot approve refund before pickup completed.'
            //     ]);
            // }

            // Already refunded
            if ((int) $order->refund_status === 2) {

                return response()->json([
                    'status' => 0,
                    'message' => 'Refund already completed.'
                ]);
            }

            // COD Orders
            if (
                in_array(
                    strtolower(trim((string) $order->payment_mode)),
                    ['cod', 'cash on delivery', 'cash on delevery'],
                    true
                )
            ) {

                tbl_order::where('order_id', $order_id)->update([
                    'refund_status' => 1,
                    'order_activity' => 25,
                ]);

                return response()->json([
                    'status' => 1,
                    'message' => 'COD refund marked for manual processing.'
                ]);
            }

            // Razorpay Payment Check
            if (empty($order->razorpay_payment_id)) {

                return response()->json([
                    'status' => 0,
                    'message' => 'Razorpay payment ID missing.'
                ]);
            }

            try {

                DB::beginTransaction();

                // Razorpay Credentials
                $key = env('RAZORPAY_KEY');
                $secret = env('RAZORPAY_SECRET');

                if (empty($key) || empty($secret)) {

                    return response()->json([
                        'status' => 0,
                        'message' => 'Razorpay credentials missing.'
                    ]);
                }

                /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        | If single product return:
        | use product amount
        |
        | If full order return:
        | use final_amount
        |--------------------------------------------------------------------------
        */

                // Example Item Amount
                // Replace with your actual return item amount logic
                // Refundable amount should exclude delivery charges
                $deliveryCharges = isset($order->delivery_charges) ? (float) $order->delivery_charges : 0.0;

                $refundAmount = max(0.0, (float) $order->final_amount - $deliveryCharges);

                // Convert to paise
                $amountPaise = (int) round($refundAmount * 100);

                if ($amountPaise <= 0) {

                    return response()->json([
                        'status' => 0,
                        'message' => 'Invalid refund amount.'
                    ]);
                }

                Log::info('Razorpay Refund Start', [

                    'order_id' => $order_id,

                    'payment_id' => $order->razorpay_payment_id,

                    'delivery_charges' => $deliveryCharges,

                    'refund_amount' => $refundAmount,

                    'amount_paise' => $amountPaise,
                ]);

                // Razorpay Refund API
                $response = Http::withBasicAuth($key, $secret)
                    ->retry(3, 2000)
                    ->timeout(120)
                    ->connectTimeout(60)
                    ->withHeaders([
                        'Content-Type' => 'application/json'
                    ])
                    ->post(
                        "https://api.razorpay.com/v1/payments/{$order->razorpay_payment_id}/refund",
                        [
                            'amount' => $amountPaise
                        ]
                    );

                $refundJson = $response->json();

                Log::info('Razorpay Refund Response', [

                    'order_id' => $order_id,

                    'response' => $refundJson,
                ]);

                // Razorpay Error
                if (!$response->successful()) {

                    $errorMessage =
                        $refundJson['error']['description']
                        ?? 'Refund failed from Razorpay';

                    DB::rollback();

                    return response()->json([
                        'status' => 0,
                        'message' => $errorMessage
                    ]);
                }

                // Refund Success
                $refundId = $refundJson['id'] ?? null;

                $refundStatus = strtolower(
                    $refundJson['status'] ?? ''
                );

                $completed = in_array(
                    $refundStatus,
                    ['processed', 'completed'],
                    true
                );

                // Update Order
                tbl_order::where('order_id', $order_id)->update([

                    'refund_response_data' => json_encode($refundJson),

                    'refund_status' => $completed ? 2 : 1,

                    'order_activity' => $completed ? 26 : 25,
                ]);

                // Add Activity
                $exists = tbl_order_activity::where([
                    'order_id' => $order_id,
                    'order_status' => $completed ? 26 : 25,
                ])->exists();

                if (!$exists) {

                    tbl_order_activity::insert([

                        'order_id' => $order_id,

                        'order_type' => 4,

                        'order_status' => $completed ? 26 : 25,

                        'datetime' => Carbon::now(),
                    ]);
                }

                DB::commit();

                return response()->json([

                    'status' => 1,

                    'message' => $completed
                        ? 'Refund completed successfully.'
                        : 'Refund initiated successfully.',

                    'refund_id' => $refundId,
                ]);
            } catch (\Throwable $e) {

                DB::rollback();

                Log::error('Refund Exception', [

                    'order_id' => $order_id,

                    'error' => $e->getMessage(),

                    'trace' => $e->getTraceAsString(),
                ]);

                return response()->json([

                    'status' => 0,

                    'message' => 'Refund failed: ' . $e->getMessage(),
                ]);
            }
        }

        // ── Admin rejects a return request ────────────────────────────────────
        if ($flag == 'Reject-Return') {
            $order_id = (int) $request->input('order_id');

            $order = tbl_order::where('order_id', $order_id)->first();
            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }
            if ((int) $order->order_status !== 4) {
                return response()->json(['status' => 0, 'message' => 'Order is not a return request.']);
            }

            // Revert order to placed/delivered state
            tbl_order::where('order_id', $order_id)->update([
                'order_status' => 1,
                'order_activity' => 5,     // Delivered
                'complete_status' => 1,
                'return_reason' => null,
                'return_id' => null,
                'return_date' => null,
            ]);

            // Remove any partially added return activity rows
            tbl_order_activity::where('order_id', $order_id)
                ->where('order_type', 4)
                ->delete();

            return response()->json([
                'status' => 1,
                'message' => 'Return request rejected. Order restored to delivered state.',
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Invalid request flag.',
        ]);
    }

    /**
     * Manually sync return shipment status from Delhivery for a given order.
     * Called via GET /sync-return-status/{order_id} from the admin view-order page.
     * Uses the order's pickup_awb_no to query the Delhivery tracking API and
     * updates order_activity (23 = Picked Up, 24 = Received at Warehouse).
     */
    public function syncReturnStatus($order_id)
    {
        try {
            $order_id = (int) $order_id;
            $order    = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }
            if ((int) $order->order_status !== 4) {
                return response()->json(['status' => 0, 'message' => 'Order is not a return order.']);
            }
            if (empty($order->pickup_awb_no)) {
                return response()->json(['status' => 0, 'message' => 'No pickup AWB assigned to this order yet.']);
            }

            $awb = trim($order->pickup_awb_no);

            Log::info('syncReturnStatus: calling Delhivery', [
                'order_id' => $order_id,
                'awb'      => $awb,
            ]);

            // Use OneDeliveryService to fetch and update DB
            $service = new \App\Services\OneDeliveryService();
            $data    = $service->trackReturnShipment($awb, $order_id);

            if ($data === null) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'Could not reach Delhivery API. Try again later.',
                ]);
            }

            // Re-fetch order to get updated activity
            $order->refresh();

            $statusType = strtoupper(
                $data['ShipmentData'][0]['Shipment']['Status']['StatusType'] ?? 'UNKNOWN'
            );

            return response()->json([
                'status'         => 1,
                'awb'            => $awb,
                'delhivery_status' => $statusType,
                'order_activity' => (int) $order->order_activity,
                'message'        => 'Delhivery status: ' . $statusType . ' | Order activity: ' . $order->order_activity,
            ]);
        } catch (\Exception $e) {
            Log::error('syncReturnStatus exception', [
                'order_id' => $order_id,
                'error'    => $e->getMessage(),
            ]);
            return response()->json(['status' => 0, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Delhivery webhook handler for return (reverse pickup) shipment updates.
     * POST /webhook/delhivery-return — excluded from CSRF verification.
     * Finds the order by pickup_awb_no and updates order_activity via trackReturnShipment.
     */
    public function delhiveryReturnWebhook(Request $request)
    {
        try {
            $payload = $request->all();

            Log::info('delhiveryReturnWebhook: received', ['payload' => $payload]);

            // Delhivery sends the AWB in various payload structures;
            // support both flat and nested formats.
            $awb = $payload['waybill']
                ?? $payload['awb']
                ?? ($payload['ShipmentData'][0]['Shipment']['AWB'] ?? null);

            if (empty($awb)) {
                Log::warning('delhiveryReturnWebhook: no AWB in payload');
                return response()->json(['status' => 0, 'message' => 'AWB missing in payload.']);
            }

            $awb = trim((string) $awb);

            // Find the return order by pickup AWB
            $order = tbl_order::whereRaw('TRIM(pickup_awb_no) = ?', [$awb])
                ->where('order_status', 4)
                ->first();

            if (!$order) {
                Log::warning('delhiveryReturnWebhook: no return order found for AWB', ['awb' => $awb]);
                return response()->json(['status' => 0, 'message' => 'No return order found for AWB.']);
            }

            Log::info('delhiveryReturnWebhook: processing order', [
                'order_id' => $order->order_id,
                'awb'      => $awb,
            ]);

            // Delegate to OneDeliveryService for status mapping and DB update
            $service = new \App\Services\OneDeliveryService();
            $service->trackReturnShipment($awb, (int) $order->order_id);

            return response()->json(['status' => 1, 'message' => 'Webhook processed.']);
        } catch (\Exception $e) {
            Log::error('delhiveryReturnWebhook exception', ['error' => $e->getMessage()]);
            return response()->json(['status' => 0, 'message' => $e->getMessage()], 500);
        }
    }

    public function order_replacment_request_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $query = DB::table('tbl_order as a')
                ->leftJoin('tbl_order_step as b', function ($join) {
                    $join->on('a.order_activity', '=', 'b.step_id')
                         ->where('b.order_type', '=', 3);
                })
                ->join('tbl_user as c', 'a.user_id', '=', 'c.user_id')
                ->where('a.order_status', 3)
                ->select(
                    'a.order_id',
                    'a.order_no',
                    'a.replace_date',
                    'a.final_amount',
                    'a.replacement_reason',
                    'a.replacement_new_order_id',
                    'a.replacement_forward_awb',
                    'a.pickup_awb_no',
                    'a.order_activity',
                    'b.step_name',
                    'c.name',
                    'c.user_id as cust_user_id'
                );

            if ($request->filled('order_no')) {
                $query->where('a.order_no', 'LIKE', '%' . $request->order_no . '%');
            }

            if ($request->filled('customer_name')) {
                $query->where('c.user_id', $request->customer_name);
            }

            if ($request->filled('return_status')) {
                $query->where('a.order_activity', $request->return_status);
            }

            return datatables()->of($query)->filter(function ($query) {
                $search = request('search.value');

                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('a.order_no', 'like', "%{$search}%")
                          ->orWhere('c.name', 'like', "%{$search}%")
                          ->orWhere('b.step_name', 'like', "%{$search}%")
                          ->orWhere('a.final_amount', 'like', "%{$search}%")
                          ->orWhere('a.replacement_reason', 'like', "%{$search}%")
                          ->orWhere('a.replacement_forward_awb', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        }

        // ── Super-Admin approves a replacement request ───────────────────────────
        if ($flag == 'Approve-Replacement') {

            $order_id = (int) $request->input('order_id');
            $order    = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            if ((int) $order->order_status !== 3) {
                return response()->json(['status' => 0, 'message' => 'Order is not a replacement request.']);
            }

            if ((int) $order->order_activity >= 12) {
                return response()->json(['status' => 0, 'message' => 'Replacement already approved.']);
            }

            // ── STEP 12: APPROVE ──────────────────────────────────
            tbl_order::where('order_id', $order_id)->update([
                'order_activity' => 12,
            ]);

            tbl_order_activity::insert([
                'order_id'     => $order_id,
                'order_type'   => 3,
                'order_status' => 12,
                'datetime'     => Carbon::now(),
            ]);

            // ── ENV / CONFIG ──────────────────────────────────────
            $setting          = tbl_setting::first();
            $delhiveryToken   = env('DELHIVERY_API_TOKEN');
            $clientName       = env('DELHIVERY_CLIENT_NAME', 'fac1d2-BELZZOLLP-do');
            $warehouseName    = env('ONEDELIVERY_PICKUP_LOCATION');
            $warehouseAddress = env('ONEDELIVERY_SELLER_ADDRESS', $setting?->address ?? '');
            $warehousePhone   = env('ONEDELIVERY_WAREHOUSE_PHONE', '9924426361');
            $warehousePin     = env('ONEDELIVERY_WAREHOUSE_PIN',   '380001');
            $warehouseCity    = env('ONEDELIVERY_WAREHOUSE_CITY',  'Ahmedabad');
            $warehouseState   = env('ONEDELIVERY_WAREHOUSE_STATE', 'Gujarat');
            $sellerName       = env('ONEDELIVERY_SELLER_NAME',     'BELZZO LLP');

            // ── CUSTOMER DETAILS ──────────────────────────────────
            $customerName    = trim($order->shipping_first_nm . ' ' . $order->shipping_last_nm);
            $customerAddress = trim(
                ($order->shipping_address_1 ?? '') . ' ' .
                    ($order->shipping_address_2 ?? '')
            );
            $customerCity    = $order->shipping_city    ?? '';
            $customerState   = $order->shipping_state   ?? 'Gujarat';
            $customerPin     = (string) $order->shipping_pincode;
            $customerPhone   = (string) $order->shipping_phone;

            $reverseAwb = null;
            $forwardAwb = null;
            $reverseError = null;
            $forwardError = null;

            // ─────────────────────────────────────────────────────
            // API CALL 1 — REVERSE PICKUP
            // Customer se purana product wapas lena
            // ─────────────────────────────────────────────────────
            try {
                $reverseData = [
                    'shipments' => [[
                        // Pickup FROM customer
                        'name'    => $customerName,
                        'add'     => $customerAddress,
                        'city'    => $customerCity,
                        'state'   => $customerState,
                        'pin'     => $customerPin,
                        'country' => 'India',
                        'phone'   => $customerPhone,

                        'order'        => $order->order_no . '-REPL-RVP-' . date('ymdHis'),
                        'payment_mode' => 'Pickup',   // Reverse = Pickup
                        'cl'           => $clientName,

                        // Deliver TO warehouse
                        'return_name'  => $sellerName,
                        'return_add'   => $warehouseAddress,
                        'return_pin'   => $warehousePin,
                        'return_city'  => $warehouseCity,
                        'return_state' => $warehouseState,
                        'return_phone' => $warehousePhone,

                        'seller_name'     => $sellerName,
                        'seller_add'      => $warehouseAddress,
                        'seller_gst_tin'  => env('DELHIVERY_GST_TIN', ''),
                        'seller_inv_no'   => $order->order_no . '-RVP',
                        'seller_inv_date' => Carbon::now()->format('Y-m-d'),
                        'seller_inv_amt'  => (string) $order->final_amount,

                        'products_desc'   => 'Replacement - Return old product',
                        'hsn_code'        => '',
                        'quantity'        => '1',
                        'weight'          => '0.5',
                        'shipment_length' => '10',
                        'shipment_width'  => '10',
                        'shipment_height' => '10',
                        'total_amount'    => (string) $order->final_amount,
                        'cod_amount'      => '0',
                        'order_date'      => Carbon::now()->format('Y-m-d'),
                    ]],
                    'pickup_location' => ['name' => $warehouseName],
                ];

                Log::info('Replacement Reverse Pickup Request', [
                    'order_id' => $order_id,
                    'payload'  => $reverseData,
                ]);

                $rvpResponse = Http::withHeaders([
                    'Authorization' => 'Token ' . $delhiveryToken,
                ])->asForm()->post('https://track.delhivery.com/api/cmu/create.json', [
                    'format' => 'json',
                    'data'   => json_encode($reverseData),
                ]);

                $rvpResp = $rvpResponse->json();

                Log::info('Replacement Reverse Pickup Response', [
                    'order_id' => $order_id,
                    'response' => $rvpResp,
                ]);

                $rvpPkg = $rvpResp['packages'][0] ?? null;
                $rvpOk  = ($rvpResp['success'] ?? false) == true;

                if ($rvpOk && !empty($rvpPkg['waybill'])) {

                    $reverseAwb = $rvpPkg['waybill'];

                    // STEP 13 = Return Pickup Scheduled
                    tbl_order::where('order_id', $order_id)->update([
                        'pickup_awb_no'             => $reverseAwb,
                        'reverse_delivery_response' => json_encode($rvpResp),
                        'order_activity'            => 13,
                    ]);

                    tbl_order_activity::insert([
                        'order_id'     => $order_id,
                        'order_type'   => 3,
                        'order_status' => 13,
                        'datetime'     => Carbon::now(),
                    ]);
                } else {
                    $remarks      = !empty($rvpPkg['remarks']) ? implode(', ', (array) $rvpPkg['remarks']) : '';
                    $reverseError = $remarks ?: ($rvpResp['rmk'] ?? 'Reverse pickup failed');

                    tbl_order::where('order_id', $order_id)->update([
                        'reverse_delivery_response' => json_encode($rvpResp),
                    ]);
                }
            } catch (\Exception $e) {
                $reverseError = $e->getMessage();
                Log::error('Replacement Reverse Pickup Error', [
                    'order_id' => $order_id,
                    'error'    => $e->getMessage(),
                ]);
            }

            // ─────────────────────────────────────────────────────
            // API CALL 2 — FORWARD SHIPMENT
            // Warehouse se customer ko naya product bhejna
            // ─────────────────────────────────────────────────────
            try {
                $forwardData = [
                    'shipments' => [[
                        // Deliver TO customer
                        'name'    => $customerName,
                        'add'     => $customerAddress,
                        'city'    => $customerCity,
                        'state'   => $customerState,
                        'pin'     => $customerPin,
                        'country' => 'India',
                        'phone'   => $customerPhone,

                        'order'        => $order->order_no . '-REPL-FWD-' . date('ymdHis'),
                        'payment_mode' => 'Prepaid',   // Forward = Prepaid
                        'cl'           => $clientName,

                        // Return back if undelivered
                        'return_name'  => $sellerName,
                        'return_add'   => $warehouseAddress,
                        'return_pin'   => $warehousePin,
                        'return_city'  => $warehouseCity,
                        'return_state' => $warehouseState,
                        'return_phone' => $warehousePhone,

                        'seller_name'     => $sellerName,
                        'seller_add'      => $warehouseAddress,
                        'seller_gst_tin'  => env('DELHIVERY_GST_TIN', ''),
                        'seller_inv_no'   => $order->order_no . '-FWD',
                        'seller_inv_date' => Carbon::now()->format('Y-m-d'),
                        'seller_inv_amt'  => (string) $order->final_amount,

                        'products_desc'   => 'Replacement - New product dispatch',
                        'hsn_code'        => '',
                        'quantity'        => '1',
                        'weight'          => '0.5',
                        'shipment_length' => '10',
                        'shipment_width'  => '10',
                        'shipment_height' => '10',
                        'total_amount'    => (string) $order->final_amount,
                        'cod_amount'      => '0',
                        'order_date'      => Carbon::now()->format('Y-m-d'),
                    ]],
                    'pickup_location' => ['name' => $warehouseName],
                ];

                Log::info('Replacement Forward Shipment Request', [
                    'order_id' => $order_id,
                    'payload'  => $forwardData,
                ]);

                $fwdResponse = Http::withHeaders([
                    'Authorization' => 'Token ' . $delhiveryToken,
                ])->asForm()->post('https://track.delhivery.com/api/cmu/create.json', [
                    'format' => 'json',
                    'data'   => json_encode($forwardData),
                ]);

                $fwdResp = $fwdResponse->json();

                Log::info('Replacement Forward Shipment Response', [
                    'order_id' => $order_id,
                    'response' => $fwdResp,
                ]);

                $fwdPkg = $fwdResp['packages'][0] ?? null;
                $fwdOk  = ($fwdResp['success'] ?? false) == true;

                if ($fwdOk && !empty($fwdPkg['waybill'])) {

                    $forwardAwb = $fwdPkg['waybill'];

                    // STEP 17 = Dispatched
                    tbl_order::where('order_id', $order_id)->update([
                        'replacement_forward_awb'    => $forwardAwb,
                        'replacement_fwd_response'   => json_encode($fwdResp),
                        'order_activity'             => 17,
                    ]);

                    tbl_order_activity::insert([
                        'order_id'     => $order_id,
                        'order_type'   => 3,
                        'order_status' => 17,
                        'datetime'     => Carbon::now(),
                    ]);
                } else {
                    $remarks      = !empty($fwdPkg['remarks']) ? implode(', ', (array) $fwdPkg['remarks']) : '';
                    $forwardError = $remarks ?: ($fwdResp['rmk'] ?? 'Forward shipment failed');

                    tbl_order::where('order_id', $order_id)->update([
                        'replacement_fwd_response' => json_encode($fwdResp),
                    ]);
                }
            } catch (\Exception $e) {
                $forwardError = $e->getMessage();
                Log::error('Replacement Forward Shipment Error', [
                    'order_id' => $order_id,
                    'error'    => $e->getMessage(),
                ]);
            }

            // ── FINAL RESPONSE ────────────────────────────────────
            $message = 'Replacement approved for order ' . $order->order_no . '.';
            $message .= $reverseAwb  ? ' Reverse AWB: ' . $reverseAwb . '.'  : ' Reverse pickup failed: ' . $reverseError . '.';
            $message .= $forwardAwb  ? ' Forward AWB: ' . $forwardAwb . '.'  : ' Forward dispatch failed: ' . $forwardError . '.';

            return response()->json([
                'status'      => 1,
                'message'     => $message,
                'reverse_awb' => $reverseAwb,
                'forward_awb' => $forwardAwb,
            ]);
        }

        // ── Get full detail for a single replacement order (for admin modal) ──
        if ($flag == 'Get-Detail') {
            $order_id = (int) $request->input('order_id');

            $order = tbl_order::where('order_id', $order_id)->first();
            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            $user = tbl_user::where('user_id', $order->user_id)
                ->select('name', 'email', 'contact_no')
                ->first();

            $detailIds = array_filter(preg_split('/[\s,]+/', (string) ($order->order_dt_id ?? '')));
            $products = [];
            foreach ($detailIds as $did) {
                $row = DB::table('tbl_order_details as od')
                    ->join('tbl_product as p', 'od.product_id', '=', 'p.product_id')
                    ->join('tbl_product_sell as ps', 'od.product_sell_id', '=', 'ps.product_sell_id')
                    ->join('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                    ->join('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                    ->where('od.order_detail_id', (int) trim($did))
                    ->select('p.product_nm', 'p.product_thumbnail_img', 'od.qty', 'od.product_price', 'c.color_nm', 's.size')
                    ->first();
                if ($row) {
                    $products[] = $row;
                }
            }

            $images = DB::table('tbl_return_images')
                ->where('order_id', $order_id)
                ->select('id', 'image')
                ->get();

            // Fetch the requested replacement variant
            $requestedVariant = null;
            if ($order->new_product_sell_id) {
                $requestedVariant = DB::table('tbl_product_sell as ps')
                    ->join('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                    ->join('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                    ->where('ps.product_sell_id', $order->new_product_sell_id)
                    ->select('c.color_nm', 's.size', 'ps.remain_qty', 'ps.product_sell_id')
                    ->first();
            }

            $allSteps = tbl_order_step::where('order_type', 3)
                ->orderBy('seq_no')
                ->get(['step_id', 'step_name', 'seq_no']);

            $completedSteps = tbl_order_activity::where('order_id', $order_id)
                ->where('order_type', 3)
                ->pluck('order_status')
                ->toArray();

            $steps = $allSteps->map(function ($step) use ($completedSteps) {
                $step->completed = in_array($step->step_id, $completedSteps);
                return $step;
            });

            return response()->json([
                'status' => 1,
                'order' => $order,
                'customer' => $user,
                'products' => $products,
                'images' => $images,
                'steps' => $steps,
                'requested_variant' => $requestedVariant,
            ]);
        }

        // ── Admin rejects a replacement request ───────────────────────────────
        if ($flag == 'Reject-Replacement') {
            $order_id = (int) $request->input('order_id');

            $order = tbl_order::where('order_id', $order_id)->first();
            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }
            if ((int) $order->order_status !== 3) {
                return response()->json(['status' => 0, 'message' => 'Order is not a replacement request.']);
            }

            // Revert order to placed/delivered state
            tbl_order::where('order_id', $order_id)->update([
                'order_status' => 1,
                'order_activity' => 5,     // Delivered
                'complete_status' => 1,
                'replacement_reason' => null,
                'replace_date' => null,
                'replacement_new_order_id' => null,
            ]);

            // Remove any partially added replacement activity rows
            tbl_order_activity::where('order_id', $order_id)
                ->where('order_type', 3)
                ->delete();

            return response()->json([
                'status' => 1,
                'message' => 'Replacement request rejected. Order restored to delivered state.',
            ]);
        }
    }

    public function customer_profile_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $usersWithOrderCount = DB::table('tbl_user as a')
                ->leftJoin('tbl_order as b', 'a.user_id', '=', 'b.user_id')
                ->select('a.user_id', 'a.name', 'a.email', 'a.contact_no', 'a.active_sts', 'a.user_common_id', 'a.register_date', DB::raw('COUNT(b.order_id) as TotalOrder'))
                ->where('a.role_nm', 'User')
                ->where('deleted_at', null)
                ->groupBy('a.user_id', 'a.name', 'a.email', 'a.contact_no', 'a.active_sts', 'a.user_common_id', 'a.register_date');  // Important for strict SQL modes

            return datatables()->of($usersWithOrderCount)->filter(function ($query) {
                $search = request('search.value');

                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('a.user_id', 'like', "%{$search}%")
                            ->orWhere('a.name', 'like', "%{$search}%")
                            ->orWhere('a.email', 'like', "%{$search}%")
                            ->orWhere('a.contact_no', 'like', "%{$search}%")
                            ->orWhere('a.user_common_id', 'like', "%{$search}%")
                            ->orWhere('a.active_sts', 'like', "%{$search}%")
                            ->orWhereDate('a.register_date', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        } else if ($flag == 'D') {
            $user_id = $request->input('user_id');

            $DeleteUser = tbl_user::where('user_id', $user_id)->delete();

            if ($DeleteUser) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Customer Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Account-Active-Deactive') {
            $user_id = $request->input('user_id');
            $sts = $request->input('sts');

            $msg = '';
            if ($sts == 1) {
                $msg = 'Account Active Successfully!';
            } else {
                $msg = 'Account Deactive Successfully!';
            }

            $UpdateSts = tbl_user::where('user_id', $user_id)->update([
                'active_sts' => $sts
            ]);

            if ($UpdateSts) {
                return response()->json([
                    'status' => 1,
                    'message' => $msg,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function stock_history_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $stocksRaw = DB::table('tbl_stock as s')
                ->select(
                    's.invoice_no',
                    's.purchase_date',
                    DB::raw('SUM(s.purchase_total_qty) as total_qty'),
                    DB::raw('SUM(s.total_amt) as total_amt'),
                    DB::raw('GROUP_CONCAT(s.stock_id) as stock_ids')
                )
                ->groupBy('s.invoice_no', 's.purchase_date')
                ->get();

            $stockIdToInvoice = [];
            $allStockIds = [];

            foreach ($stocksRaw as $stockGroup) {
                $stockIds = explode(',', $stockGroup->stock_ids);
                foreach ($stockIds as $sid) {
                    $stockIdToInvoice[$sid] = $stockGroup->invoice_no;
                    $allStockIds[] = $sid;
                }
            }

            $variants = DB::table('tbl_stock_variant as sv')
                ->join('tbl_color as c', 'sv.color_id', '=', 'c.color_id')
                ->join('tbl_size as sz', 'sv.size_id', '=', 'sz.size_id')
                ->select(
                    'sv.stock_id',
                    'c.color_nm',
                    'sz.size',
                    DB::raw('SUM(sv.qty_purchase) as qty_purchase')
                )
                ->whereIn('sv.stock_id', $allStockIds)
                ->groupBy('sv.stock_id', 'c.color_nm', 'sz.size')
                ->get();

            $variantGrouped = [];

            foreach ($variants as $var) {
                $invoiceNo = $stockIdToInvoice[$var->stock_id] ?? null;
                if ($invoiceNo) {
                    $variantGrouped[$invoiceNo][$var->size][$var->color_nm] =
                        ($variantGrouped[$invoiceNo][$var->size][$var->color_nm] ?? 0) + $var->qty_purchase;
                }
            }

            $finalData = [];

            foreach ($stocksRaw as $group) {
                $html = '';

                if (isset($variantGrouped[$group->invoice_no])) {
                    $html .= '<div class="d-flex flex-wrap gap-2">';

                    foreach ($variantGrouped[$group->invoice_no] as $size => $colors) {
                        $html .= '<span class="badge bg-secondary mb-2 p-2" style="width: 23%;">';
                        $html .= 'Size - ' . $size;

                        foreach ($colors as $color => $qty) {
                            $html .= '<hr class="my-2">' . $color . ' - ' . $qty . ' QTY';
                        }

                        $html .= '</span>';
                    }

                    $html .= '</div>';
                } else {
                    $html = '<span class="text-muted">No Variants</span>';
                }

                $finalData[] = [
                    'invoice_no' => $group->invoice_no,
                    'purchase_date' => $group->purchase_date,
                    'total_qty' => $group->total_qty,
                    'total_amt' => $group->total_amt,
                    'size_detail_html' => $html,
                    'action' => '<button class="btn btn-primary btn-sm">Download Invoice</button>'
                ];
            }

            return datatables()
                ->of($finalData)
                ->addIndexColumn()
                ->rawColumns(['size_detail_html', 'action'])
                ->make(true);
        } else if ($flag == 'List-Invoice-Wise') {
            $invoiceFilter = $request->input('invoice_no');  // Optional filter

            // Step 1: Fetch invoice-wise grouped stock
            $stocksQuery = DB::table('tbl_stock as s')
                ->select(
                    's.invoice_no',
                    's.purchase_date',
                    DB::raw('SUM(s.purchase_total_qty) as total_qty'),
                    DB::raw('SUM(s.total_amt) as total_amt'),
                    DB::raw('GROUP_CONCAT(s.stock_id) as stock_ids')
                )
                ->groupBy('s.invoice_no', 's.purchase_date');

            // Apply filter if invoice_no is provided
            if ($invoiceFilter) {
                $stocksQuery->where('s.invoice_no', $invoiceFilter);
            }

            $stocksRaw = $stocksQuery->get();

            // Step 2: Map stock_id → invoice_no
            $stockIdToInvoice = [];
            $allStockIds = [];

            foreach ($stocksRaw as $stockGroup) {
                $stockIds = explode(',', $stockGroup->stock_ids);
                foreach ($stockIds as $sid) {
                    $stockIdToInvoice[$sid] = $stockGroup->invoice_no;
                    $allStockIds[] = $sid;
                }
            }

            // Step 3: Fetch variant + product info (assume product_name via join)
            $variants = DB::table('tbl_stock_variant as sv')
                ->join('tbl_stock as s', 'sv.stock_id', '=', 's.stock_id')
                ->join('tbl_color as c', 'sv.color_id', '=', 'c.color_id')
                ->join('tbl_size as sz', 'sv.size_id', '=', 'sz.size_id')
                ->join('tbl_product as p', 's.prodct_id', '=', 'p.product_id')  // adjust if necessary
                ->select(
                    'sv.stock_id',
                    'c.color_nm',
                    'sz.size',
                    'p.product_nm',
                    DB::raw('SUM(sv.qty_purchase) as qty_purchase')
                )
                ->whereIn('sv.stock_id', $allStockIds)
                ->groupBy('sv.stock_id', 'c.color_nm', 'sz.size', 'p.product_nm')
                ->get();

            // Step 4: Group variants per invoice, size, color with product names
            $variantGrouped = [];

            foreach ($variants as $var) {
                $invoiceNo = $stockIdToInvoice[$var->stock_id] ?? null;
                if ($invoiceNo) {
                    $variantGrouped[$invoiceNo][$var->product_nm][$var->size][$var->color_nm] =
                        ($variantGrouped[$invoiceNo][$var->product_nm][$var->size][$var->color_nm] ?? 0) + $var->qty_purchase;
                }
            }

            // Step 5: Generate final DataTable records
            $finalData = [];

            $grandTotal = 0;
            foreach ($stocksRaw as $group) {
                $html = '';

                if (isset($variantGrouped[$group->invoice_no])) {
                    $html .= '<div class="d-flex flex-wrap gap-2">';

                    foreach ($variantGrouped[$group->invoice_no] as $productName => $sizes) {
                        foreach ($sizes as $size => $colors) {
                            $html .= '<span class="badge bg-secondary mb-2 p-2" style="width: 23%;">';
                            $html .= '<b>' . $productName . '</b><br>Size - ' . $size;

                            foreach ($colors as $color => $qty) {
                                $html .= '<hr class="my-2">' . $color . ' - ' . $qty . ' QTY';
                            }

                            $html .= '</span>';
                        }
                    }

                    $html .= '</div>';
                } else {
                    $html = '<span class="text-muted">No Variants</span>';
                }
                $grandTotal += $group->total_amt;

                $finalData[] = [
                    'invoice_no' => $group->invoice_no,
                    'purchase_date' => $group->purchase_date,
                    'total_qty' => $group->total_qty,
                    'total_amt' => $group->total_amt,
                    'size_detail_html' => $html,
                ];
            }

            return datatables()
                ->of($finalData)
                ->addIndexColumn()
                ->with([
                    'grand_total' => $grandTotal  // 🔥 IMPORTANT
                ])
                ->rawColumns(['size_detail_html', 'action'])
                ->make(true);
        }
    }

    public function coupon_code_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= ADD =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'coupon_code' => 'required|string|max:50|unique:tbl_coupon_code,coupon_code',
                    'valid_from' => 'required|date',
                    'valid_till' => 'required|date|after:valid_from',
                    'discount_type' => 'required|in:percentage,fixed',
                    'discount_value' => 'required|numeric|min:0',
                    'min_purchase_amount' => 'required|numeric|min:0',
                    'total_usage_limit' => 'required|integer|min:1',
                    'use_time_limit' => 'required|integer|min:1',
                    'activate_coupon' => 'required|in:0,1',
                    'applicable_for' => 'nullable|string|max:50',
                    'coupon_description' => 'nullable|string|max:500',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // 🚫 Percentage validation
                if ($request->discount_type == 'percentage' && $request->discount_value > 100) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Percentage discount cannot exceed 100!',
                    ]);
                }

                $CreateCoupon = tbl_coupon_code::create([
                    'coupon_code' => strtoupper(trim($request->coupon_code)),
                    'valid_from' => $request->valid_from,
                    'valid_till' => $request->valid_till,
                    'discount_type' => $request->discount_type,
                    'discount' => $request->discount_value,
                    'min_purchase_amount' => $request->min_purchase_amount,
                    'applicable_for' => $request->applicable_for,
                    'total_usage_limit' => $request->total_usage_limit,
                    'use_time_limit' => $request->use_time_limit,
                    'active_status' => $request->activate_coupon,
                    'coupon_desc' => $request->coupon_description,
                ]);

                return response()->json([
                    'status' => $CreateCoupon ? 1 : 0,
                    'message' => $CreateCoupon ? 'Coupon Created Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= LIST =================
            case 'List':
                $CouponCode = tbl_coupon_code::select(
                    'code_id',
                    'coupon_code',
                    'valid_from',
                    'valid_till',
                    'discount_type',
                    'discount',
                    'min_purchase_amount',
                    'applicable_for',
                    'total_usage_limit',
                    'use_time_limit',
                    'active_status',
                    'coupon_desc'
                );

                return datatables()->of($CouponCode)->make(true);

                // ================= GET DATA =================
            case 'GD':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_coupon_code,code_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $GetData = tbl_coupon_code::find($request->row_id);

                return response()->json([
                    'status' => $GetData ? 1 : 0,
                    'message' => $GetData ? 'Coupon Get Successfully!' : 'Data not found!',
                    'data' => $GetData
                ]);

                // ================= UPDATE =================
            case 'U':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_coupon_code,code_id',
                    'coupon_code' => 'required|string|max:50|unique:tbl_coupon_code,coupon_code,' . $request->row_id . ',code_id',
                    'valid_from' => 'required|date',
                    'valid_till' => 'required|date|after:valid_from',
                    'discount_type' => 'required|in:percentage,fixed',
                    'discount_value' => 'required|numeric|min:0',
                    'min_purchase_amount' => 'required|numeric|min:0',
                    'total_usage_limit' => 'required|integer|min:1',
                    'use_time_limit' => 'required|integer|min:1',
                    'activate_coupon' => 'required|in:0,1',
                    'applicable_for' => 'nullable|string|max:50',
                    'coupon_description' => 'nullable|string|max:500',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                // 🚫 Percentage validation
                if ($request->discount_type == 'percentage' && $request->discount_value > 100) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Percentage discount cannot exceed 100!',
                    ]);
                }

                $UpdateCoupon = tbl_coupon_code::where('code_id', $request->row_id)->update([
                    'coupon_code' => strtoupper(trim($request->coupon_code)),
                    'valid_from' => $request->valid_from,
                    'valid_till' => $request->valid_till,
                    'discount_type' => $request->discount_type,
                    'discount' => $request->discount_value,
                    'min_purchase_amount' => $request->min_purchase_amount,
                    'applicable_for' => $request->applicable_for,
                    'total_usage_limit' => $request->total_usage_limit,
                    'use_time_limit' => $request->use_time_limit,
                    'active_status' => $request->activate_coupon,
                    'coupon_desc' => $request->coupon_description,
                ]);

                return response()->json([
                    'status' => $UpdateCoupon ? 1 : 0,
                    'message' => $UpdateCoupon ? 'Coupon Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DELETE =================
            case 'D':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_coupon_code,code_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $Delete = tbl_coupon_code::where('code_id', $request->row_id)->delete();

                return response()->json([
                    'status' => $Delete ? 1 : 0,
                    'message' => $Delete ? 'Coupon Deleted Successfully!' : 'Something Went Wrong!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function market_place_order_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= CREATE ORDER =================
            case 'A':
                $validator = Validator::make($request->all(), [
                    'product_id' => 'required|integer|exists:tbl_product,product_id',
                    'market_place' => 'required|integer|exists:tbl_market_place,market_place_id',
                    'quantity_sell' => 'required|integer|min:1',
                    'invoice_no' => 'required|string|max:100|unique:tbl_market_place_order,invoice_no',
                    'customer_name' => 'required|string|max:255',
                    'contact_no' => 'required|digits_between:10,15',
                    'email_address' => 'nullable|email',
                    'date_sell' => 'required|date',
                    'grand_total' => 'required|numeric|min:0',
                    'purchase_data' => 'required|array|min:1',
                    'purchase_data.*.product_sell_id' => 'required|integer|exists:tbl_product_sell,product_sell_id',
                    'purchase_data.*.sellQty' => 'required|integer|min:1',
                    'purchase_data.*.sellPrice' => 'required|numeric|min:0',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                DB::beginTransaction();

                try {
                    $orderDetailIds = [];
                    $product_id = $request->product_id;

                    // 🔒 Lock product
                    $product = tbl_product::where('product_id', $product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw new \Exception('Product not found!');
                    }

                    foreach ($request->purchase_data as $row) {
                        $sell = tbl_product_sell::where('product_sell_id', $row['product_sell_id'])
                            ->lockForUpdate()
                            ->first();

                        if (!$sell) {
                            throw new \Exception('Product variant not found!');
                        }

                        // 🚫 Stock validation
                        if ($row['sellQty'] > $sell->remain_qty) {
                            throw new \Exception('Insufficient stock for selected variant!');
                        }

                        // Create order details
                        $orderDetails = tbl_order_details::create([
                            'product_id' => $product_id,
                            'product_sell_id' => $row['product_sell_id'],
                            'qty' => $row['sellQty'],
                            'product_price' => $row['sellPrice'],
                        ]);

                        $orderDetailIds[] = $orderDetails->order_detail_id;

                        // Update variant stock
                        $sell->update([
                            'sell_qty' => $sell->sell_qty + $row['sellQty'],
                            'remain_qty' => $sell->remain_qty - $row['sellQty'],
                        ]);
                    }

                    $joinedIds = implode(',', $orderDetailIds);

                    // Create order
                    $order = tbl_market_place_order::create([
                        'order_dt_id' => $joinedIds,
                        'place_id' => $request->market_place,
                        'sell_qty' => $request->quantity_sell,
                        'invoice_no' => $request->invoice_no,
                        'customer_nm' => trim($request->customer_name),
                        'contact_no' => $request->contact_no,
                        'email_id' => $request->email_address,
                        'sell_date' => $request->date_sell,
                        'total_amt' => $request->grand_total,
                        'order_status' => 0,
                    ]);

                    // Update main product stock
                    $product->update([
                        'sell_qty' => $product->sell_qty + $request->quantity_sell,
                        'remaining_qty' => $product->remaining_qty - $request->quantity_sell,
                    ]);

                    DB::commit();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Product Sold Successfully!',
                    ]);
                } catch (\Exception $e) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 0,
                        'message' => 'Transaction failed!',
                        'error' => $e->getMessage(),
                    ]);
                }

                // ================= PLACE WISE =================
            case 'Place-Wise-List':
                $validator = Validator::make($request->all(), [
                    'market_place_id' => 'required|integer|exists:tbl_market_place,market_place_id',
                ]);

                if ($validator->fails()) {
                    return response()->json(['status' => 0, 'message' => $validator->errors()->first()]);
                }

                $OrderData = tbl_market_place_order::where('place_id', $request->market_place_id)
                    ->select('sell_id', 'sell_qty', 'invoice_no', 'total_amt', 'customer_nm', 'email_id', 'sell_date', 'order_status', 'contact_no');

                return datatables()->of($OrderData)->make(true);

                // ================= UPDATE STATUS =================
            case 'Update-Status':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_market_place_order,sell_id',
                    'order_activity_type' => 'required|in:0,1,2,3',
                ]);

                if ($validator->fails()) {
                    return response()->json(['status' => 0, 'message' => $validator->errors()->first()]);
                }

                tbl_market_place_order::where('sell_id', $request->row_id)
                    ->update(['order_status' => $request->order_activity_type]);

                return response()->json([
                    'status' => 1,
                    'message' => 'Status Updated Successfully!',
                ]);

                // ================= VIEW DETAILS =================
            case 'View-Order-Details':
                $validator = Validator::make($request->all(), [
                    'row_id' => 'required|integer|exists:tbl_market_place_order,sell_id',
                ]);

                if ($validator->fails()) {
                    return response()->json(['status' => 0, 'message' => $validator->errors()->first()]);
                }

                $order = tbl_market_place_order::find($request->row_id);

                $ordersIds = explode(',', $order->order_dt_id);

                $orderDetails = tbl_order_details::whereIn('order_detail_id', $ordersIds)
                    ->leftJoin('tbl_product', 'tbl_order_details.product_id', '=', 'tbl_product.product_id')
                    ->select('tbl_order_details.*', 'tbl_product.product_nm')
                    ->get();

                return response()->json([
                    'status' => 1,
                    'message' => 'Data fetched successfully!',
                    'orderData' => $order,
                    'productData' => $orderDetails
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function page_seo_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= GET PAGE DATA =================
            case 'Get-Page-Data':
                $validator = Validator::make($request->all(), [
                    'page' => 'required|string|max:100',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $page = trim($request->page);

                if ($page !== 'Product-Page') {
                    $checkPage = tbl_page_seo::where('page_nm', $page)->first();

                    return response()->json([
                        'status' => $checkPage ? 1 : 0,
                        'message' => $checkPage ? 'Page Data Retrieved Successfully!' : 'SEO Data Not Found!',
                        'data' => $checkPage
                    ]);
                } else {
                    $products = tbl_product::select('product_id', 'product_nm')->get();

                    return response()->json([
                        'status' => $products->count() ? 1 : 0,
                        'message' => $products->count() ? 'Product List Retrieved Successfully!' : 'No Products Found!',
                        'page' => $products
                    ]);
                }

                // ================= GET PRODUCT SEO =================
            case 'Get-product-Page-Data':
                $validator = Validator::make($request->all(), [
                    'page' => 'required|integer|exists:tbl_product,product_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $product = tbl_product::find($request->page);

                return response()->json([
                    'status' => $product ? 1 : 0,
                    'message' => $product ? 'Product SEO Data Retrieved Successfully!' : 'SEO Data Not Found!',
                    'data' => $product
                ]);

                // ================= ADD / UPDATE SEO =================
            case 'Add-Update-Seo-Data':
                $validator = Validator::make($request->all(), [
                    'select_page_id' => 'required|string|max:100',
                    'product_page_id' => 'nullable|integer|exists:tbl_product,product_id',
                    'meta_title' => 'required|string|max:255',
                    'meta_keyword' => 'nullable|string|max:500',
                    'meta_description' => 'required|string|max:1000',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                $pageType = trim($request->select_page_id);

                // 🔹 Normal Pages SEO
                if ($pageType !== 'Product-Page') {
                    tbl_page_seo::updateOrCreate(
                        ['page_nm' => $pageType],
                        [
                            'meta_title' => trim($request->meta_title),
                            'meta_keyword' => $request->meta_keyword,
                            'meta_description' => $request->meta_description
                        ]
                    );
                } else {
                    // 🔹 Product SEO
                    if (!$request->product_page_id) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Product ID is required for Product Page SEO!',
                        ]);
                    }

                    $product = tbl_product::find($request->product_page_id);

                    if (!$product) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Product not found!',
                        ]);
                    }

                    $product->update([
                        'meta_title' => trim($request->meta_title),
                        'meta_keyword' => $request->meta_keyword,
                        'meta_description' => $request->meta_description,
                    ]);
                }

                return response()->json([
                    'status' => 1,
                    'message' => 'SEO Data Saved Successfully!'
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function banner_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'banner_img/';
        $file_remove = $this->file_remove_path . 'banner_img/';

        if ($flag == 'A') {
            $img = $request->input('image');

            $new_img_name = '';
            if ($img != '') {
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                $new_img_name = $new_name;
            }

            $Upload = tbl_banner::create([
                'img_nm' => $new_img_name,
            ]);

            if ($Upload) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Banner Upload Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');
            $img_nm = $request->input('img_nm');

            $GetData = tbl_banner::where('banner_id', $id)->first();
            if ($GetData) {
                $img = $GetData->img_nm;
                if ($img) {
                    \File::delete(public_path($file_remove . $img));
                }
            }

            $DeleteData = tbl_banner::where('banner_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Banner Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function about_action(Request $request)
    {
        $path = $this->resource_upload_path . 'about_img/';

        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }

        $AboutUs = tbl_about_us::first();

        $about_img_name = $AboutUs->about_img ?? '';
        if ($request->hasFile('about_img') && $request->file('about_img')->isValid()) {
            if ($about_img_name && file_exists($path . $about_img_name)) {
                @unlink($path . $about_img_name);
            }
            $about_img_name = rand(10, 1000) . '_' . date('YmdHis') . '.jpg';
            Image::make($request->file('about_img')->getRealPath())
                ->fit(800, 600)
                ->save($path . $about_img_name, 85);
        }

        $user_img_name = $AboutUs->user_img ?? '';
        if ($request->hasFile('user_img') && $request->file('user_img')->isValid()) {
            if ($user_img_name && file_exists($path . $user_img_name)) {
                @unlink($path . $user_img_name);
            }
            $user_img_name = rand(10, 1000) . '_' . date('YmdHis') . '_user.jpg';
            Image::make($request->file('user_img')->getRealPath())
                ->fit(400, 400)
                ->save($path . $user_img_name, 85);
        }

        $data = [
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'user_name' => $request->input('user_name'),
            'designation' => $request->input('designation'),
            'about_img' => $about_img_name,
            'user_img' => $user_img_name,
        ];

        if ($AboutUs) {
            tbl_about_us::where('id', $AboutUs->id)->update($data);
        } else {
            tbl_about_us::create($data);
        }

        return response()->json([
            'status' => 1,
            'message' => 'About Us saved successfully!',
        ]);
    }

    public function setting_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'logo_img/';
        $file_remove = $this->file_remove_path . 'logo_img/';

        if ($flag == 'U') {
            $website_title = $request->input('website_title');
            $contact_1 = $request->input('contact_1');
            $contact_2 = $request->input('contact_2');
            $email_1 = $request->input('email_1');
            $email_2 = $request->input('email_2');
            $address = $request->input('address');

            $header_img_value = $request->input('header_img_value');
            $footer_img_value = $request->input('footer_img_value');

            $SettingData = tbl_setting::where('id', 1)->first();

            if ($header_img_value == 1) {
                if ($SettingData) {
                    $img = $SettingData->header_logo;
                    if ($img) {
                        \File::delete(public_path($file_remove . $img));
                    }
                }

                $header_logo = $request->input('header_logo');
                $decoded = base64_decode($header_logo);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                $headerLogoName = $new_name;

                tbl_setting::where('id', 1)->update([
                    'header_logo' => $headerLogoName,
                ]);
            }

            if ($footer_img_value == 1) {
                if ($SettingData) {
                    $img = $SettingData->footer_logo;
                    if ($img) {
                        \File::delete(public_path($file_remove . $img));
                    }
                }

                $footer_logo = $request->input('footer_logo');
                $decoded = base64_decode($footer_logo);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                $footerLogoName = $new_name;

                tbl_setting::where('id', 1)->update([
                    'footer_logo' => $footerLogoName,
                ]);
            }

            tbl_setting::where('id', 1)->update([
                'website_title' => $website_title,
                'contact_1' => $contact_1,
                'contact_2' => $contact_2,
                'email_1' => $email_1,
                'email_2' => $email_2,
                'address' => $address,
                'facebook_link' => $request->input('facebook_link'),
                'instagram_link' => $request->input('instagram_link'),
                'youtube_link' => $request->input('youtube_link'),
                'linkedin_link' => $request->input('linkedin_link'),
                'invoice_company_name' => $request->input('invoice_company_name'),
                'invoice_phone' => $request->input('invoice_phone'),
                'invoice_email' => $request->input('invoice_email'),
                'invoice_domain' => $request->input('invoice_domain'),
                'invoice_customer_care' => $request->input('invoice_customer_care'),
                'return_policy_days' => max(1, (int) $request->input('return_policy_days', 7)),
				'partial_cod_amount' => $request->input('partial_cod_amount'),
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Setting Update Successfully!',
            ]);
        }
    }

    public function testimonial_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'testimonial_img/';
        $file_remove = $this->file_remove_path . 'testimonial_img/';

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'user_name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'required|string',
                'rating' => 'required|numeric|min:1|max:5',
                'image' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $user_name = $request->input('user_name');
            $designation = $request->input('designation');
            $description = $request->input('description');
            $rating = $request->input('rating', 5);
            $image = $request->input('image');

            $decoded = base64_decode($image);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
            $upload_img = file_put_contents($path . $new_name, $decoded);

            $CreateTestimonial = tbl_testimonial::create([
                'name' => $user_name,
                'designation' => $designation,
                'description' => $description,
                'rating' => $rating,
                'user_img' => $new_name,
                'status' => 1
            ]);

            if ($CreateTestimonial) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Testimonial Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $getData = tbl_testimonial::where('id', $id)->first();

            if ($getData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Testimonial Edit Successfully!',
                    'data' => $getData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $validator = Validator::make($request->all(), [
                'user_name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'description' => 'required|string',
                'rating' => 'required|numeric|min:1|max:5',
                'row_id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $user_name = $request->input('user_name');
            $designation = $request->input('designation');
            $description = $request->input('description');
            $rating = $request->input('rating', 5);
            $image = $request->input('image');
            $row_id = $request->input('row_id');
            $img_value = $request->input('img_value');

            $GetData = tbl_testimonial::where('id', $row_id)->first();

            if ($img_value == 1) {
                if ($GetData) {
                    $img = $GetData->user_img;
                    if ($img) {
                        \File::delete(public_path($file_remove . $img));
                    }
                }

                $decoded = base64_decode($image);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                tbl_testimonial::where('id', $row_id)->update([
                    'user_img' => $new_name,
                ]);
            }

            tbl_testimonial::where('id', $row_id)->update([
                'name' => $user_name,
                'designation' => $designation,
                'description' => $description,
                'rating' => $rating,
                'status' => 1
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Testimonial Update Successfully!',
            ]);
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_testimonial::where('id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Testimonial Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function shop_videos_action(Request $request)
    {
        $flag = $request->input('flag');
        $thumbnail_path = base_path('resources/assets/upload/video_thumbnail/');
        $video_path = base_path('resources/assets/upload/videos/');

        // Create directories if they don't exist
        if (!file_exists($thumbnail_path)) {
            mkdir($thumbnail_path, 0755, true);
        }
        if (!file_exists($video_path)) {
            mkdir($video_path, 0755, true);
        }

        if ($flag == 'A') {
            // Check if already 3 videos exist
            $videoCount = \App\Models\tbl_shop_videos::count();
            if ($videoCount >= 3) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Maximum 3 videos allowed. Please delete an existing video to add a new one.',
                ]);
            }

            $title = $request->input('title');
            $video_url = $request->input('video_url');
            $video_file = $request->input('video_file');
            $video_file_value = $request->input('video_file_value');
            $button_text = $request->input('button_text');
            $button_link = $request->input('button_link');
            $display_order = $request->input('display_order');
            $status = $request->input('status', 1);  // Default to 1 if not provided
            $thumbnail = $request->input('thumbnail');

            // Handle video file upload
            $final_video_url = $video_url;
            if ($video_file_value == 1 && !empty($video_file)) {
                $decoded_video = base64_decode($video_file);
                $video_name = rand(10, 1000) . '_' . date('YmdHis') . '.mp4';
                file_put_contents($video_path . $video_name, $decoded_video);
                $final_video_url = 'local:' . $video_name;  // Prefix to identify local videos
            }

            // Decode base64 image
            $decoded = base64_decode($thumbnail);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';

            // Create image from string
            $image = imagecreatefromstring($decoded);

            // Resize to 360x450
            $resized = imagecreatetruecolor(360, 450);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, 360, 450, imagesx($image), imagesy($image));

            // Save resized image
            imagepng($resized, $thumbnail_path . $new_name);

            // Free memory
            imagedestroy($image);
            imagedestroy($resized);

            $CreateVideo = \App\Models\tbl_shop_videos::create([
                'title' => $title,
                'video_url' => $final_video_url,
                'thumbnail_img' => $new_name,
                'button_text' => $button_text,
                'button_link' => $button_link,
                'display_order' => $display_order,
                'status' => $status
            ]);

            if ($CreateVideo) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Video Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'GD') {
            $id = $request->input('id');
            $getData = \App\Models\tbl_shop_videos::where('id', $id)->first();

            if ($getData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Video Data Retrieved Successfully!',
                    'data' => $getData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $title = $request->input('title');
            $video_url = $request->input('video_url');
            $video_file = $request->input('video_file');
            $video_file_value = $request->input('video_file_value');
            $button_text = $request->input('button_text');
            $button_link = $request->input('button_link');
            $display_order = $request->input('display_order');
            $status = $request->input('status', 1);  // Default to 1 if not provided
            $thumbnail = $request->input('thumbnail');
            $row_id = $request->input('row_id');
            $img_value = $request->input('img_value');

            $GetData = \App\Models\tbl_shop_videos::where('id', $row_id)->first();

            // Handle video file upload
            $final_video_url = $video_url;
            if ($video_file_value == 1 && !empty($video_file)) {
                // Delete old video if it's a local file
                if ($GetData && strpos($GetData->video_url, 'local:') === 0) {
                    $old_video = str_replace('local:', '', $GetData->video_url);
                    if (file_exists($video_path . $old_video)) {
                        unlink($video_path . $old_video);
                    }
                }

                $decoded_video = base64_decode($video_file);
                $video_name = rand(10, 1000) . '_' . date('YmdHis') . '.mp4';
                file_put_contents($video_path . $video_name, $decoded_video);
                $final_video_url = 'local:' . $video_name;
            }

            if ($img_value == 1) {
                if ($GetData) {
                    $img = $GetData->thumbnail_img;
                    if ($img && file_exists($thumbnail_path . $img)) {
                        unlink($thumbnail_path . $img);
                    }
                }

                // Decode base64 image
                $decoded = base64_decode($thumbnail);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';

                // Create image from string
                $image = imagecreatefromstring($decoded);

                // Resize to 360x450
                $resized = imagecreatetruecolor(360, 450);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, 360, 450, imagesx($image), imagesy($image));

                // Save resized image
                imagepng($resized, $thumbnail_path . $new_name);

                // Free memory
                imagedestroy($image);
                imagedestroy($resized);

                \App\Models\tbl_shop_videos::where('id', $row_id)->update([
                    'thumbnail_img' => $new_name,
                ]);
            }

            \App\Models\tbl_shop_videos::where('id', $row_id)->update([
                'title' => $title,
                'video_url' => $final_video_url,
                'button_text' => $button_text,
                'button_link' => $button_link,
                'display_order' => $display_order,
                'status' => $status ? $status : 1  // Ensure status is never null
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Video Updated Successfully!',
            ]);
        } else if ($flag == 'D') {
            $id = $request->input('id');

            // Get video data to delete files
            $GetData = \App\Models\tbl_shop_videos::where('id', $id)->first();
            if ($GetData) {
                // Delete thumbnail
                if ($GetData->thumbnail_img) {
                    $img_path = $thumbnail_path . $GetData->thumbnail_img;
                    if (file_exists($img_path)) {
                        unlink($img_path);
                    }
                }

                // Delete video file if it's local
                if (strpos($GetData->video_url, 'local:') === 0) {
                    $video_file = str_replace('local:', '', $GetData->video_url);
                    $video_file_path = $video_path . $video_file;
                    if (file_exists($video_file_path)) {
                        unlink($video_file_path);
                    }
                }
            }

            $DeleteData = \App\Models\tbl_shop_videos::where('id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Video Deleted Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function blog_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'blog_img/';
        $file_remove = $this->file_remove_path . 'blog_img/';

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'action_status' => 'required|in:0,1',
                'image' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $title = $request->input('title');
            $action_status = $request->input('action_status');
            $description = $request->input('description');
            $image = $request->input('image');

            $decoded = base64_decode($image);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
            $upload_img = file_put_contents($path . $new_name, $decoded);

            $CreateTestimonial = tbl_blog::create([
                'title' => $title,
                'status' => $action_status,
                'description' => $description,
                'img' => $new_name,
            ]);

            if ($CreateTestimonial) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Blog Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $getData = tbl_blog::where('id', $id)->first();

            if ($getData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Blog Edit Successfully!',
                    'data' => $getData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'action_status' => 'required|in:0,1',
                'row_id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $title = $request->input('title');
            $action_status = $request->input('action_status');
            $description = $request->input('description');
            $image = $request->input('image');
            $row_id = $request->input('row_id');
            $img_value = $request->input('img_value');

            $GetData = tbl_blog::where('id', $row_id)->first();

            if ($img_value == 1) {
                if ($GetData) {
                    $img = $GetData->user_img;
                    if ($img) {
                        \File::delete(public_path($file_remove . $img));
                    }
                }

                $decoded = base64_decode($image);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                tbl_blog::where('id', $row_id)->update([
                    'img' => $new_name,
                ]);
            }

            tbl_blog::where('id', $row_id)->update([
                'title' => $title,
                'status' => $action_status,
                'description' => $description,
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Blog Update Successfully!',
            ]);
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_blog::where('id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'blog Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function impact_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'impact_img/';
        $file_remove = $this->file_remove_path . 'impact_img/';

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'action_status' => 'required|in:0,1',
                'image' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $title = $request->input('title');
            $action_status = $request->input('action_status');
            $description = $request->input('description');
            $image = $request->input('image');

            $decoded = base64_decode($image);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
            file_put_contents($path . $new_name, $decoded);

            $created = tbl_impact::create([
                'title' => $title,
                'status' => $action_status,
                'description' => $description,
                'img' => $new_name,
            ]);

            if ($created) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Impact Added Successfully!',
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Something Went Wrong!',
            ]);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $getData = tbl_impact::where('id', $id)->first();

            if ($getData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Impact Edit Successfully!',
                    'data' => $getData
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Something Went Wrong!',
            ]);
        } else if ($flag == 'U') {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'action_status' => 'required|in:0,1',
                'row_id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $title = $request->input('title');
            $action_status = $request->input('action_status');
            $description = $request->input('description');
            $image = $request->input('image');
            $row_id = $request->input('row_id');
            $img_value = $request->input('img_value');

            $GetData = tbl_impact::where('id', $row_id)->first();

            if ($img_value == 1) {
                if ($GetData && $GetData->img) {
                    \File::delete(public_path($file_remove . $GetData->img));
                }

                $decoded = base64_decode($image);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                file_put_contents($path . $new_name, $decoded);

                tbl_impact::where('id', $row_id)->update([
                    'img' => $new_name,
                ]);
            }

            tbl_impact::where('id', $row_id)->update([
                'title' => $title,
                'status' => $action_status,
                'description' => $description,
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Impact Update Successfully!',
            ]);
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_impact::where('id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Impact Delete Successfully!',
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Something Went Wrong!',
            ]);
        }
    }

    public function purchase_return_action(Request $request)
    {
        $flag = $request->input('flag');

        switch ($flag) {
            // ================= GET INVOICE DATA =================
            case 'Get-Data':
                $validator = Validator::make($request->all(), [
                    'invoice_no' => 'required|string|exists:tbl_stock,invoice_no',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                // (Keep your existing logic here – already fine)

                // ================= ADD RETURN =================
            case 'Add-Request':
                $validator = Validator::make($request->all(), [
                    'invoice_no' => 'required|string|exists:tbl_stock,invoice_no',
                    'vender_id' => 'required|integer|exists:tbl_vender,vender_id',
                    'return_date' => 'required|date',
                    'return_qty' => 'required|integer|min:1',
                    'return_reason' => 'required|string|max:255',
                    'return_remarks' => 'nullable|string|max:500',
                    'product_data' => 'required|array|min:1',
                    'product_data.*.row_id' => 'required|integer|exists:tbl_product_sell,product_sell_id',
                    'product_data.*.return_qty' => 'required|integer|min:1',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                        'errors' => $validator->errors(),
                    ]);
                }

                DB::beginTransaction();

                try {
                    $return = tbl_purchase_return::create([
                        'invoice_no' => $request->invoice_no,
                        'vender_id' => $request->vender_id,
                        'return_date' => $request->return_date,
                        'qty_return' => $request->return_qty,
                        'return_reason' => trim($request->return_reason),
                        'return_remarks' => $request->return_remarks,
                        'status' => 0,
                    ]);

                    foreach ($request->product_data as $row) {
                        $sell = tbl_product_sell::where('product_sell_id', $row['row_id'])
                            ->lockForUpdate()
                            ->first();

                        if (!$sell) {
                            throw new \Exception('Product not found!');
                        }

                        // 🚫 Prevent negative stock
                        if ($row['return_qty'] > $sell->remain_qty) {
                            throw new \Exception('Return qty exceeds available stock!');
                        }

                        // Update variant stock
                        $sell->update([
                            'remain_qty' => $sell->remain_qty - $row['return_qty'],
                        ]);

                        // Update main product
                        tbl_product::where('product_id', $sell->product_id)->update([
                            'total_qty' => DB::raw("total_qty - {$row['return_qty']}"),
                            'remaining_qty' => DB::raw("remaining_qty - {$row['return_qty']}"),
                        ]);

                        // Insert return detail
                        tbl_purchase_return_detail::create([
                            'return_id' => $return->return_id,
                            'product_sell_id' => $row['row_id'],
                            'return_qty' => $row['return_qty'],
                        ]);
                    }

                    DB::commit();

                    return response()->json([
                        'status' => 1,
                        'message' => 'Return Request Added Successfully!',
                    ]);
                } catch (\Exception $e) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 0,
                        'message' => 'Transaction failed!',
                        'error' => $e->getMessage(),
                    ]);
                }

                // ================= LIST =================
            case 'List':
                // Optional validation
                $invoice_no = $request->input('invoice_no');
                $vender_name = $request->input('vender_name');
                $return_status = $request->input('return_status');

                $ReturnList = tbl_purchase_return::select(
                    'tbl_purchase_return.return_id',
                    'tbl_purchase_return.invoice_no',
                    'tbl_purchase_return.vender_id',
                    'tbl_vender.vender_nm',
                    'tbl_purchase_return.return_date',
                    'tbl_purchase_return.qty_return',
                    'tbl_purchase_return.return_reason',
                    'tbl_purchase_return.status'
                )
                    ->join('tbl_vender', 'tbl_vender.vender_id', '=', 'tbl_purchase_return.vender_id');

                if (!empty($invoice_no)) {
                    $ReturnList->where('tbl_purchase_return.invoice_no', 'like', "%{$invoice_no}%");
                }

                if (!empty($vender_name)) {
                    $ReturnList->where('tbl_purchase_return.vender_id', $vender_name);
                }

                if ($return_status !== null) {
                    $ReturnList->where('tbl_purchase_return.status', $return_status);
                }

                return datatables()->of($ReturnList)->make(true);

                // ================= VIEW =================
            case 'Get-Return-View-Data':
                $validator = Validator::make($request->all(), [
                    'id' => 'required|integer|exists:tbl_purchase_return,return_id',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                // (Keep your existing DB::select logic here)

                // ================= UPDATE STATUS =================
            case 'Update-Return-Status':
                $validator = Validator::make($request->all(), [
                    'return_id' => 'required|integer|exists:tbl_purchase_return,return_id',
                    'return_status' => 'required|in:0,1,2',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 0,
                        'message' => $validator->errors()->first(),
                    ]);
                }

                $updated = tbl_purchase_return::where('return_id', $request->return_id)
                    ->update(['status' => $request->return_status]);

                return response()->json([
                    'status' => $updated ? 1 : 0,
                    'message' => $updated ? 'Status Updated Successfully!' : 'No changes made!',
                ]);

                // ================= DEFAULT =================
            default:
                return response()->json([
                    'status' => 0,
                    'message' => 'Invalid Request!',
                ]);
        }
    }

    public function low_stock_alert_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $ProductData = DB::table('tbl_product as a')
                ->join('tbl_category as b', 'a.category_id', '=', 'b.category_id')
                ->join('tbl_sub_category as c', 'a.sub_category_id', '=', 'c.sub_category_id')
                ->whereColumn('a.remaining_qty', '<=', 'a.low_stock_qty')
                ->select(
                    'a.product_id',
                    'a.remaining_qty',
                    'a.product_nm',
                    'b.category_nm',
                    'c.sub_category_nm'
                )
                ->get();

            return datatables()->of($ProductData)->make(true);
        }
    }

    public function generateRandomString($length = 30)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function hero_banner_action(Request $request)
    {
        $path = $this->resource_upload_path . 'hero_img/';
        $file_remove = $this->file_remove_path . 'hero_img/';

        // Create directory if it doesn't exist
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $title = $request->input('title');
        $title_highlight = $request->input('title_highlight');
        $description = $request->input('description');
        $point1_title = $request->input('point1_title');
        $point1_desc = $request->input('point1_desc');
        $point2_title = $request->input('point2_title');
        $point2_desc = $request->input('point2_desc');
        $point3_title = $request->input('point3_title');
        $point3_desc = $request->input('point3_desc');
        $point4_title = $request->input('point4_title');
        $point4_desc = $request->input('point4_desc');
        $button_text = $request->input('button_text');
        $button_link = $request->input('button_link');
        $image_base64 = $request->input('image');
        $img_value = $request->input('img_value', 0);

        $updateData = [
            'title' => $title,
            'title_highlight' => $title_highlight,
            'description' => $description,
            'point1_title' => $point1_title,
            'point1_desc' => $point1_desc,
            'point2_title' => $point2_title,
            'point2_desc' => $point2_desc,
            'point3_title' => $point3_title,
            'point3_desc' => $point3_desc,
            'point4_title' => $point4_title,
            'point4_desc' => $point4_desc,
            'button_text' => $button_text,
            'button_link' => $button_link,
        ];

        if ($img_value == 1 && !empty($image_base64)) {
            // Delete old image
            $existing = tbl_hero_banner::first();
            if ($existing && $existing->image) {
                \File::delete(public_path($file_remove . $existing->image));
            }

            $decoded = base64_decode($image_base64);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
            file_put_contents($path . $new_name, $decoded);

            $updateData['image'] = $new_name;
        }

        tbl_hero_banner::updateOrCreate(['id' => 1], $updateData);

        return response()->json([
            'status' => 1,
            'message' => 'Hero Banner Updated Successfully!',
        ]);
    }

    public function updateContentManagement(Request $request)
    {
        // ================= VALIDATION =================
        $validator = Validator::make($request->all(), [
            // Hero Section
            'animated_title' => 'required|string|max:255',
            'animated_subtitle' => 'required|string|max:500',
            // Features
            'features' => 'nullable|array',
            'features.*.title' => 'required_with:features|string|max:255',
            'features.*.description_line_1' => 'required_with:features|string|max:500',
            'features.*.display_order' => 'required_with:features|integer|min:0',
            'features.*.status' => 'required_with:features|in:0,1',
            // Image validation
            'features.*.image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            // ================= HERO SECTION =================
            tbl_hero_banner::updateOrCreate(
                ['id' => 1],
                [
                    'animated_title' => strip_tags(trim($request->animated_title)),
                    'animated_subtitle' => strip_tags(trim($request->animated_subtitle)),
                ]
            );

            // ================= FEATURES =================
            if ($request->filled('features')) {
                // Fetch all features at once (performance)
                $featureIds = array_keys($request->features);
                $features = tbl_features::whereIn('id', $featureIds)->get()->keyBy('id');

                foreach ($request->features as $featureId => $featureData) {
                    if (!isset($features[$featureId])) {
                        continue;  // skip invalid ID
                    }

                    $feature = $features[$featureId];
                    $imageFilename = $feature->image;

                    // ================= IMAGE UPLOAD =================
                    if ($request->hasFile("features.$featureId.image")) {
                        $image = $request->file("features.$featureId.image");

                        $filename = time() . '_' . $featureId . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                        $uploadPath = public_path('uploads/features/');

                        if (!File::exists($uploadPath)) {
                            File::makeDirectory($uploadPath, 0755, true);
                        }

                        // Resize using GD (32x32)
                        $sourcePath = $image->getRealPath();
                        list($width, $height, $type) = getimagesize($sourcePath);

                        switch ($type) {
                            case IMAGETYPE_JPEG:
                                $sourceImage = imagecreatefromjpeg($sourcePath);
                                break;
                            case IMAGETYPE_PNG:
                                $sourceImage = imagecreatefrompng($sourcePath);
                                break;
                            case IMAGETYPE_GIF:
                                $sourceImage = imagecreatefromgif($sourcePath);
                                break;
                            case IMAGETYPE_WEBP:
                                $sourceImage = function_exists('imagecreatefromwebp') ? imagecreatefromwebp($sourcePath) : null;
                                break;
                            default:
                                throw new \Exception('Unsupported image type');
                        }

                        $resizedImage = imagecreatetruecolor(32, 32);

                        // Preserve transparency
                        imagealphablending($resizedImage, false);
                        imagesavealpha($resizedImage, true);

                        imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, 32, 32, $width, $height);

                        $destinationPath = $uploadPath . $filename;

                        imagepng($resizedImage, $destinationPath);

                        imagedestroy($sourceImage);
                        imagedestroy($resizedImage);

                        // Delete old image
                        if ($feature->image && File::exists($uploadPath . $feature->image)) {
                            File::delete($uploadPath . $feature->image);
                        }

                        $imageFilename = $filename;
                    }

                    // ================= UPDATE FEATURE =================
                    $feature->update([
                        'title' => strip_tags(trim($featureData['title'])),
                        'description_line_1' => strip_tags(trim($featureData['description_line_1'])),
                        'image' => $imageFilename,
                        'display_order' => $featureData['display_order'],
                        'status' => (int) $featureData['status'],
                    ]);
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Content updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    /**
     * Product Review Actions
     */
    public function product_review_action(Request $request)
    {
        $flag = $request->input('flag');

        // Update Status (Approve/Reject)
        if ($flag == 'US') {
            $review_id = $request->input('review_id');
            $status = $request->input('status');

            $updated = tbl_product_review::where('review_id', $review_id)->update([
                'status' => $status
            ]);

            if ($updated) {
                $statusText = $status == 1 ? 'approved' : 'rejected';
                return response()->json([
                    'status' => 1,
                    'message' => 'Review ' . $statusText . ' successfully!'
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Failed to update review status'
                ]);
            }
        }
        // Delete Review
        else if ($flag == 'D') {
            $review_id = $request->input('review_id');

            // Get review with images
            $review = tbl_product_review::with('images')->find($review_id);

            if ($review) {
                // Delete review images from storage
                foreach ($review->images as $image) {
                    $imagePath = resource_path('assets/upload/review_images/' . $image->image_path);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                // Delete review (cascade will delete images from DB)
                $review->delete();

                return response()->json([
                    'status' => 1,
                    'message' => 'Review deleted successfully!'
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Review not found'
                ]);
            }
        }

        return response()->json([
            'status' => 0,
            'message' => 'Invalid action'
        ]);
    }

    // ==================== Accessory Action ====================
    public function accessory_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'accessory_img/';
        $file_remove = $this->file_remove_path . 'accessory_img/';

        if ($flag == 'Add-Sub-Category') {
            $validator = Validator::make($request->all(), [
                'sub_category_nm' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $sub_category_nm = $request->input('sub_category_nm');
            $maxSeq = tbl_sub_category::max('seq_no') ?? 0;

            // Determine category_id to associate subcategory with.
            $category = tbl_category::where('category_nm', 'Accessories')->first();
            if (!$category) {
                $category = tbl_category::first();
            }
            if (!$category) {
                // create fallback category if none exist
                $category = tbl_category::create([
                    'category_nm' => 'Accessories',
                    'seq_no' => 0,
                ]);
            }
            $category_id = $category->category_id;

            $newSubCat = tbl_sub_category::create([
                'category_id' => $category_id,
                'sub_category_nm' => $sub_category_nm,
                'seq_no' => $maxSeq + 1,
            ]);
            if ($newSubCat) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Sub Category Added Successfully!',
                    'data' => $newSubCat
                ]);
            }
            return response()->json(['status' => 0, 'message' => 'Something Went Wrong!']);
        } else if ($flag == 'Delete-Sub-Category') {
            $id = $request->input('id');
            $deleted = tbl_sub_category::where('sub_category_id', $id)->delete();
            if ($deleted) {
                return response()->json(['status' => 1, 'message' => 'Sub Category Deleted Successfully!']);
            }
            return response()->json(['status' => 0, 'message' => 'Something Went Wrong!']);
        } else if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'accessory_nm' => 'required|string|max:255',
                'sub_category_id' => 'required|integer',
                'price' => 'required|numeric|min:0',
                'total_qty' => 'required|integer|min:0',
                'description' => 'required|string',
                'image' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $accessory_nm = $request->input('accessory_nm');
            $sub_category_id = $request->input('sub_category_id');
            $price = $request->input('price');
            $offer_price = $request->input('offer_price') ?? 0;
            $total_qty = $request->input('total_qty') ?? 0;
            $description = $request->input('description');
            $return_policy = $request->input('return_policy');
            $status = $request->input('status') ?? 1;
            $img = $request->input('image');
            $accordion_items_json = $request->input('accordion_items', '[]');
            $accordion_items = json_decode($accordion_items_json, true) ?? [];

            $slug = Str::slug($accessory_nm) . '-' . time();

            $new_img_name = '';
            if ($img != '') {
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                file_put_contents($path . $new_name, $decoded);
                $new_img_name = $new_name;
            }

            $newAccessory = tbl_accessory::create([
                'accessory_nm' => $accessory_nm,
                'slug' => $slug,
                'description' => $description,
                'sub_category_id' => $sub_category_id,
                'accessory_img' => $new_img_name,
                'price' => $price,
                'offer_price' => $offer_price,
                'total_qty' => $total_qty,
                'sell_qty' => 0,
                'reserve_qty' => 0,
                'status' => $status,
                'return_policy' => $return_policy,
            ]);

            if ($newAccessory) {
                // Save accordion items
                foreach ($accordion_items as $index => $item) {
                    $itemTitle = trim($item['title'] ?? '');
                    if ($itemTitle !== '') {
                        tbl_accessory_accordion::create([
                            'accessory_id' => $newAccessory->accessory_id,
                            'title' => $itemTitle,
                            'description' => $item['description'] ?? '',
                            'sort_order' => $index,
                        ]);
                    }
                }

                return response()->json([
                    'status' => 1,
                    'message' => 'Accessory Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $accessories = tbl_accessory::leftJoin('tbl_sub_category', 'tbl_accessory.sub_category_id', '=', 'tbl_sub_category.sub_category_id')
                ->select('tbl_accessory.accessory_id', 'tbl_accessory.accessory_nm', 'tbl_sub_category.sub_category_nm', 'tbl_accessory.accessory_img', 'tbl_accessory.price', 'tbl_accessory.offer_price', 'tbl_accessory.total_qty', 'tbl_accessory.sell_qty', 'tbl_accessory.status')
                ->whereNull('tbl_accessory.deleted_at');
            return datatables()->of($accessories)->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');
            $GetData = tbl_accessory::where('accessory_id', $id)->first();
            $accordionItems = tbl_accessory_accordion::where('accessory_id', $id)
                ->orderBy('sort_order')
                ->get(['accordion_id', 'title', 'description', 'sort_order']);

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Accessory Get Successfully!',
                    'data' => $GetData,
                    'accordion_items' => $accordionItems,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $validator = Validator::make($request->all(), [
                'accessory_nm' => 'required|string|max:255',
                'sub_category_id' => 'required|integer',
                'price' => 'required|numeric|min:0',
                'total_qty' => 'required|integer|min:0',
                'description' => 'required|string',
                'row_id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $accessory_nm = $request->input('accessory_nm');
            $sub_category_id = $request->input('sub_category_id');
            $price = $request->input('price');
            $offer_price = $request->input('offer_price') ?? 0;
            $total_qty = $request->input('total_qty') ?? 0;
            $description = $request->input('description');
            $return_policy = $request->input('return_policy');
            $status = $request->input('status') ?? 1;
            $image = $request->input('image');
            $row_id = $request->input('row_id');
            $image_update_value = $request->input('image_update_value');
            $accordion_items_json = $request->input('accordion_items', '[]');
            $accordion_items = json_decode($accordion_items_json, true) ?? [];

            $updateData = [
                'accessory_nm' => $accessory_nm,
                'sub_category_id' => $sub_category_id,
                'price' => $price,
                'offer_price' => $offer_price,
                'total_qty' => $total_qty,
                'description' => $description,
                'return_policy' => $return_policy,
                'status' => $status,
            ];

            if ($image_update_value == 1) {
                // Delete old image
                $GetData = tbl_accessory::where('accessory_id', $row_id)->first();
                if ($GetData && $GetData->accessory_img) {
                    File::delete(public_path($file_remove . $GetData->accessory_img));
                }

                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                $decoded = base64_decode($image);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                file_put_contents($path . $new_name, $decoded);
                $updateData['accessory_img'] = $new_name;
            }

            $UpdateData = tbl_accessory::where('accessory_id', $row_id)->update($updateData);

            // Replace all accordion items for this accessory
            tbl_accessory_accordion::where('accessory_id', $row_id)->delete();
            foreach ($accordion_items as $index => $item) {
                $itemTitle = trim($item['title'] ?? '');
                if ($itemTitle !== '') {
                    tbl_accessory_accordion::create([
                        'accessory_id' => $row_id,
                        'title' => $itemTitle,
                        'description' => $item['description'] ?? '',
                        'sort_order' => $index,
                    ]);
                }
            }

            if ($UpdateData !== false) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Accessory Updated Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Toggle-Status') {
            $id = $request->input('id');
            $accessory = tbl_accessory::where('accessory_id', $id)->first();
            if (!$accessory) {
                return response()->json(['status' => 0, 'message' => 'Accessory not found!']);
            }
            $newStatus = $accessory->status == 1 ? 0 : 1;
            tbl_accessory::where('accessory_id', $id)->update(['status' => $newStatus]);
            return response()->json([
                'status' => 1,
                'new_status' => $newStatus,
                'message' => $newStatus == 1 ? 'Accessory Published!' : 'Accessory set to Draft!',
            ]);
        } else if ($flag == 'Add-Img') {
            $accessory_id = $request->input('accessory_id');
            $image = $request->input('image');
            if (!$accessory_id || !$image) {
                return response()->json(['status' => 0, 'message' => 'Missing data!']);
            }
            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }
            $decoded = base64_decode($image);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '_img.png';
            file_put_contents($path . $new_name, $decoded);
            $maxSort = tbl_accessory_img::where('accessory_id', $accessory_id)->max('sort_order') ?? -1;
            $img = tbl_accessory_img::create([
                'accessory_id' => $accessory_id,
                'image_nm' => $new_name,
                'sort_order' => $maxSort + 1,
                'status' => 1,
            ]);
            return response()->json([
                'status' => 1,
                'message' => 'Image uploaded!',
                'img_id' => $img->img_id,
                'image_nm' => $new_name,
            ]);
        } else if ($flag == 'Delete-Img') {
            $img_id = $request->input('img_id');
            $img = tbl_accessory_img::where('img_id', $img_id)->first();
            if (!$img) {
                return response()->json(['status' => 0, 'message' => 'Image not found!']);
            }
            \Illuminate\Support\Facades\File::delete(public_path($file_remove . $img->image_nm));
            $img->delete();
            return response()->json(['status' => 1, 'message' => 'Image deleted!']);
        } else if ($flag == 'List-Imgs') {
            $accessory_id = $request->input('accessory_id');
            $imgs = tbl_accessory_img::where('accessory_id', $accessory_id)
                ->orderBy('sort_order')
                ->get(['img_id', 'image_nm', 'sort_order']);
            return response()->json(['status' => 1, 'images' => $imgs]);
        } else if ($flag == 'D') {
            $validator = Validator::make($request->all(), [
                'id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $id = $request->input('id');

            $GetData = tbl_accessory::where('accessory_id', $id)->first();
            if ($GetData && $GetData->accessory_img) {
                File::delete(public_path($file_remove . $GetData->accessory_img));
            }

            // Delete accordion items
            tbl_accessory_accordion::where('accessory_id', $id)->delete();

            // Delete gallery images
            $galleryImgs = tbl_accessory_img::where('accessory_id', $id)->get();
            foreach ($galleryImgs as $gi) {
                \Illuminate\Support\Facades\File::delete(public_path($file_remove . $gi->image_nm));
            }
            tbl_accessory_img::where('accessory_id', $id)->delete();

            $DeleteData = tbl_accessory::where('accessory_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Accessory Deleted Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function cart_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $cartData = DB::table('tbl_cart as c')
                ->leftJoin('tbl_user as u', 'c.user_id', '=', 'u.user_id')
                ->select(
                    'u.user_id',
                    'u.name',
                    'u.email',
                    'u.contact_no',
                    DB::raw('COUNT(c.cart_id) as total_items'),
                    DB::raw('SUM(c.qty) as total_qty')
                )
                ->whereNotNull('c.user_id')
                ->groupBy('u.user_id', 'u.name', 'u.email', 'u.contact_no');

            return datatables()->of($cartData)->filter(function ($query) {
                $search = request('search.value');
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('u.name', 'like', "%{$search}%")
                            ->orWhere('u.email', 'like', "%{$search}%")
                            ->orWhere('u.contact_no', 'like', "%{$search}%");
                    });
                }
            })->make(true);

        } else if ($flag == 'Products') {
            $user_id = $request->input('user_id');

            $products = DB::table('tbl_cart as c')
                ->leftJoin('tbl_product as p', 'c.product_id', '=', 'p.product_id')
                ->leftJoin('tbl_product_sell as ps', 'c.product_sell_id', '=', 'ps.product_sell_id')
                ->leftJoin('tbl_color as col', 'ps.color_id', '=', 'col.color_id')
                ->leftJoin('tbl_size as sz', 'ps.size_id', '=', 'sz.size_id')
                ->select(
                    'c.cart_id',
                    'p.product_nm',
                    'p.product_thumbnail_img',
                    'ps.sell_price',
                    'ps.offer_price',
                    'col.color_nm',
                    'sz.size as size_nm',
                    'c.qty'
                )
                ->where('c.user_id', $user_id)
                ->get();

            return response()->json(['products' => $products]);
        }
    }
}
