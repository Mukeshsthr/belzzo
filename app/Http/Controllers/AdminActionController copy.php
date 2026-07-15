<?php

namespace App\Http\Controllers;

use App\Models\RefundDetail;
use App\Models\tbl_about_us;
use App\Models\tbl_accessory;
use App\Models\tbl_accessory_accordion;
use App\Models\tbl_accessory_img;
use App\Models\tbl_banner;
use App\Models\tbl_blog;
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

class AdminActionController extends Controller
{
    private $resource_upload_path = './resources/assets/upload/';  /* main media src path */
    private $file_remove_path = './../resources/assets/upload/';

    function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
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

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'role_nm' => 'required|string|max:255',
                'data' => 'required|array',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $role_nm = $request->input('role_nm');
            $data = $request->input('data');

            $user_id = $request->session()->get('admin_user_id');

            $permmisions = implode(',', $data);

            $insertData = tbl_role_permission::insert([
                'role_nm' => $role_nm,
                'permission_nm' => $permmisions,
                'user_id' => $user_id,
            ]);

            if ($insertData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Role Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $roles = tbl_role_permission::select('id', 'role_nm');

            return datatables()->of($roles)->make(true);
        } else if ($flag == 'Get-Role-Edit-Data') {
            $row_id = $request->input('row_id');

            $GetData = tbl_role_permission::where('id', $row_id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Role Data Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
        if ($flag == 'U') {
            $role_nm = $request->input('role_nm');
            $data = $request->input('data');
            $row_id = $request->input('row_id');

            $validator = Validator::make($request->all(), [
                'role_nm' => 'required|string|max:255',
                'data' => 'required|array',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $user_id = $request->session()->get('admin_user_id');

            $permmisions = implode(',', $data);

            $UpdateData = tbl_role_permission::where('id', $row_id)->update([
                'role_nm' => $role_nm,
                'permission_nm' => $permmisions,
            ]);

            if ($UpdateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Role Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $row_id = $request->input('row_id');

            $DeleteData = tbl_role_permission::where('id', $row_id)->delete();

            if ($DeleteData) {
                tbl_user::where('role_id', $row_id)->delete();  // ✅ Soft delete

                return response()->json([
                    'status' => 1,
                    'message' => 'Role Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function staff_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'staff_nm' => 'required|string|max:255',
                'contact_number' => 'required|string|max:15',
                'email_address' => 'required|email|unique:tbl_user,email',
                'staff_password' => 'required|string|min:6',
                'staff_designation' => 'required|integer',
                'staff_status' => 'required|in:0,1',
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
                'staff_nm' => 'required|string|max:255',
                'contact_number' => 'required|string|max:15',
                'email_address' => 'required|email|unique:tbl_user,email',
                'staff_password' => 'required|string|min:6',
                'staff_designation' => 'required|integer',
                'staff_status' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $row_id = $request->input('row_id');

            $InsertData = tbl_user::where('user_id', $row_id)->update([
                'name' => $staff_nm,
                'email' => $email_address,
                'contact_no' => $contact_number,
                'state' => $staff_state,
                'city' => $staff_city,
                'pincode' => $staff_pincode,
                'role_id' => $staff_designation,
                'active_sts' => $staff_status,
                'address' => $staff_address,
            ]);

            if ($InsertData) {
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

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'vendor_nm' => 'required|string|max:255',
                'contact_person_Name' => 'required|string|max:255',
                'mobile_number' => 'required|string|max:15',
                'email_address' => 'required|email',
                'country' => 'required|string',
                'state' => 'required|string',
                'city' => 'required|string',
                'status' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $vendor_nm = $request->input('vendor_nm');
            $contact_person_Name = $request->input('contact_person_Name');
            $mobile_number = $request->input('mobile_number');
            $alternate_phone_landline = $request->input('alternate_phone_landline');
            $email_address = $request->input('email_address');
            $gst_number = $request->input('gst_number');
            $pan_number = $request->input('pan_number');
            $country = $request->input('country');
            $state = $request->input('state');
            $city = $request->input('city');
            $status = $request->input('status');
            $address = $request->input('address');

            $saveData = tbl_vender::insert([
                'vender_nm' => $vendor_nm,
                'contact_person_name' => $contact_person_Name,
                'mobile_number' => $mobile_number,
                'alternate_phone' => $alternate_phone_landline,
                'email_address' => $email_address,
                'gst_number' => $gst_number,
                'pan_number' => $pan_number,
                'country' => $country,
                'state' => $state,
                'city' => $city,
                'address' => $address,
                'status' => $status,
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Vender Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $Vender = tbl_vender::select('vender_id', 'vender_nm', 'mobile_number', 'address', 'status');

            return datatables()->of($Vender)->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_vender::where('vender_id', $id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Vender Data Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $vendor_nm = $request->input('vendor_nm');
            $contact_person_Name = $request->input('contact_person_Name');
            $mobile_number = $request->input('mobile_number');
            $alternate_phone_landline = $request->input('alternate_phone_landline');
            $email_address = $request->input('email_address');
            $gst_number = $request->input('gst_number');
            $pan_number = $request->input('pan_number');
            $country = $request->input('country');
            $state = $request->input('state');
            $city = $request->input('city');
            $status = $request->input('status');
            $address = $request->input('address');

            $validator = Validator::make($request->all(), [
                'vendor_nm' => 'required|string|max:255',
                'contact_person_Name' => 'required|string|max:255',
                'mobile_number' => 'required|string|max:15',
                'email_address' => 'required|email',
                'country' => 'required|string',
                'state' => 'required|string',
                'city' => 'required|string',
                'status' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $row_id = $request->input('row_id');

            $saveData = tbl_vender::where('vender_id', $row_id)->update([
                'vender_nm' => $vendor_nm,
                'contact_person_name' => $contact_person_Name,
                'mobile_number' => $mobile_number,
                'alternate_phone' => $alternate_phone_landline,
                'email_address' => $email_address,
                'gst_number' => $gst_number,
                'pan_number' => $pan_number,
                'country' => $country,
                'state' => $state,
                'city' => $city,
                'address' => $address,
                'status' => $status,
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Vender Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_vender::where('vender_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Vender Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function category_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'category_img/';
        $file_remove = $this->file_remove_path . 'category_img/';

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required|string|max:255',
                'seq_no' => 'required|integer|min:0',
                'image' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $category_name = $request->input('category_name');
            $seq_no = $request->input('seq_no');

            $img = $request->input('image');

            $new_img_name = '';
            if ($img != '') {
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                $new_img_name = $new_name;
            }

            $saveData = tbl_category::insert([
                'category_nm' => $category_name,
                'seq_no' => $seq_no,
                'category_img' => $new_img_name
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Category Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $categories = tbl_category::select('category_id', 'category_nm', 'seq_no', 'category_img');

            return datatables()->of($categories)->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_category::where('category_id', $id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Category Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $category_name = $request->input('category_name');
            $seq_no = $request->input('seq_no');
            $image = $request->input('image');
            $row_id = $request->input('row_id');
            $image_update_value = $request->input('image_update_value');

            $validator = Validator::make($request->all(), [
                'category_name' => 'required|string|max:255',
                'seq_no' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            if ($image_update_value == 1) {
                $GetData = tbl_category::where('category_id', $row_id)->first();
                if ($GetData) {
                    $img = $GetData->category_img;
                    if ($img) {
                        \File::delete(public_path($file_remove . $img));
                    }
                }

                $img = $request->input('image');
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                $UpdateData = tbl_category::where('category_id', $row_id)->update([
                    'category_nm' => $category_name,
                    'seq_no' => $seq_no,
                    'category_img' => $new_name
                ]);
            } else {
                $UpdateData = tbl_category::where('category_id', $row_id)->update([
                    'category_nm' => $category_name,
                    'seq_no' => $seq_no,
                ]);
            }

            if ($UpdateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Category Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $GetData = tbl_category::where('category_id', $id)->first();
            if ($GetData) {
                $img = $GetData->category_img;
                if ($img) {
                    \File::delete(public_path($file_remove . $img));
                }
            }

            $DeleteData = tbl_category::where('category_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Category Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function cancel_action(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer|exists:tbl_order,order_id',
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

            $order = tbl_order::where('order_id', $request->order_id)->first();

            // ✅ Extra safety
            if (!$order) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Order not found!',
                ], 200);
            }

            // ✅ Already cancelled check
            if ($order->order_status == 3) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Order already cancelled!',
                ], 200);
            }

            $cancelId = $this->generateCancelId('CANCEL');

            $cancel_date = date('Y-m-d');
            // ✅ Update order
            $order->update([
                'cancel_id' => $cancelId,
                'cancel_date' => $cancel_date,
                'order_status' => 2,
                'order_activity' => 6,
                'complete_status' => 0,
                'cancel_reason' => 'Order Cancel From Store!!'
            ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Order cancelled successfully!',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()->first(),
            ], 200);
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

            if ($order_status == 2 || $order_status == 4) {
                if ($status == '10' || $status == '25') {
                    $GetOrderDetails = tbl_order::where('order_id', $order_id)->first();

                    if (!$GetOrderDetails) {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Order not found.',
                        ]);
                    }

                    $ProductInfoIds = explode(' ', $GetOrderDetails->order_dt_id);

                    foreach ($ProductInfoIds as $ids) {
                        $GetOrderdData = tbl_order_details::find($ids);

                        if (!$GetOrderdData) {
                            continue;
                        }

                        $product_id = $GetOrderdData->product_id;
                        $product_sell_id = $GetOrderdData->product_sell_id;
                        $qty = $GetOrderdData->qty;

                        // Update main product table
                        tbl_product::where('product_id', $product_id)->update([
                            'remaining_qty' => DB::raw("remaining_qty + $qty"),
                            'sell_qty' => DB::raw("sell_qty - $qty")
                        ]);

                        // Update variant (sell) table
                        tbl_product_sell::where('product_sell_id', $product_sell_id)->update([
                            'remain_qty' => DB::raw("remain_qty + $qty"),
                            'sell_qty' => DB::raw("sell_qty - $qty")
                        ]);
                    }
                }
            }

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
                            foreach ([
                                ['key' => 'rzp_live_SHtyD4S2cSRnDE', 'secret' => 'AF3yDHOboDsb2j85PbsMRkEX'],
                                ['key' => 'rzp_test_RaTIiU6w52N935', 'secret' => '0QhtBkA2WHkjP1O1kaWN7kq4'],
                            ] as $k) {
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

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'category_name' => 'required|integer',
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

            $category_name = $request->input('category_name');
            $sub_category_name = $request->input('sub_category_name');
            $seq_no = $request->input('seq_no');

            $saveData = tbl_sub_category::insert([
                'category_id' => $category_name,
                'sub_category_nm' => $sub_category_name,
                'seq_no' => $seq_no,
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Sub Category Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $Subcategories = tbl_sub_category::select(
                'tbl_sub_category.sub_category_id',
                'tbl_sub_category.sub_category_nm',
                'tbl_sub_category.seq_no',
                'tbl_sub_category.category_id',  // Keep this if you need the ID
                'tbl_category.category_nm'  // Select the category name from the joined table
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

                // 🔹 Category-wise filter (dropdown)
                if (request()->filled('category_id')) {
                    $query->where('tbl_sub_category.category_id', request('category_id'));
                }
            })->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_sub_category::where('sub_category_id', $id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Sub Category Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $category_name = $request->input('category_name');
            $sub_category_name = $request->input('sub_category_name');
            $seq_no = $request->input('seq_no');

            $validator = Validator::make($request->all(), [
                'category_name' => 'required|integer',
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

            $row_id = $request->input('row_id');

            $UpdateData = tbl_sub_category::where('sub_category_id', $row_id)->update([
                'category_id' => $category_name,
                'sub_category_nm' => $sub_category_name,
                'seq_no' => $seq_no,
            ]);

            if ($UpdateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Sub Category Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_sub_category::where('sub_category_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Sub Category Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function size_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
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

            $shoes_size = $request->input('shoes_size');
            $seq_no = $request->input('seq_no');

            $saveData = tbl_size::insert([
                'size' => $shoes_size,
                'seq_no' => $seq_no,
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Size Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $size = tbl_size::select('size_id', 'size', 'seq_no');

            return datatables()->of($size)->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_size::where('size_id', $id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Size Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $shoes_size = $request->input('shoes_size');
            $seq_no = $request->input('seq_no');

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

            $row_id = $request->input('row_id');

            $UpdateData = tbl_size::where('size_id', $row_id)->update([
                'size' => $shoes_size,
                'seq_no' => $seq_no,
            ]);

            if ($UpdateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Size Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_size::where('size_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Size Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function color_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'color_name' => 'required|string|max:100',
                'hex_code' => 'required|string|max:7',
                'seq_no' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $color_name = $request->input('color_name');
            $hex_code = $request->input('hex_code');
            $seq_no = $request->input('seq_no');

            $saveData = tbl_color::insert([
                'color_nm' => $color_name,
                'color_cd' => $hex_code,
                'seq_no' => $seq_no,
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Color Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $Color = tbl_color::select('color_id', 'color_nm', 'color_cd', 'seq_no');

            return datatables()->of($Color)->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_color::where('color_id', $id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Color Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $color_name = $request->input('color_name');
            $hex_code = $request->input('hex_code');
            $seq_no = $request->input('seq_no');

            $validator = Validator::make($request->all(), [
                'color_name' => 'required|string|max:100',
                'hex_code' => 'required|string|max:7',
                'seq_no' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $row_id = $request->input('row_id');

            $UpdateData = tbl_color::where('color_id', $row_id)->update([
                'color_nm' => $color_name,
                'color_cd' => $hex_code,
                'seq_no' => $seq_no,
            ]);

            if ($UpdateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Color Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_color::where('color_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Color Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function market_place_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'place_name' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $place_name = $request->input('place_name');

            $saveData = tbl_market_place::insert([
                'place_nm' => $place_name,
            ]);

            if ($saveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Market Place Added Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $MarketPlace = tbl_market_place::select('market_place_id', 'place_nm');

            return datatables()->of($MarketPlace)->make(true);
        } else if ($flag == 'GD') {
            $id = $request->input('id');

            $GetData = tbl_market_place::where('market_place_id', $id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Market Place Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $place_name = $request->input('place_name');

            $validator = Validator::make($request->all(), [
                'row_id' => 'required|integer|exists:tbl_market_place,market_place_id',
                'place_name' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }
            $row_id = $request->input('row_id');

            $UpdateData = tbl_market_place::where('market_place_id', $row_id)->update([
                'place_nm' => $place_name,
            ]);

            if ($UpdateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Market Place Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $id = $request->input('id');

            $DeleteData = tbl_market_place::where('market_place_id', $id)->delete();

            if ($DeleteData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Market Place Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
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
            $validator = Validator::make($request->all(), [
                'product_name' => 'required|string|max:255',
                'product_category' => 'required|integer',
                'product_code' => 'required|string|max:100',
                'low_stock_quantity' => 'required|integer|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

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
            $return_policy = $request->input('return_policy');
            $accordion_items_json = $request->input('accordion_items', '[]');
            $accordion_items = json_decode($accordion_items_json, true) ?? [];

            $slug = Str::slug($product_name);

            $count = \DB::table('tbl_product')->where('slug', 'LIKE', "$slug%")->count();
            if ($count > 0) {
                $slug .= '-' . ($count + 1);
            }

            $newProduct = tbl_product::create([
                'product_cd' => $product_code,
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
            $return_policy = $request->input('return_policy');
            $accordion_items_json = $request->input('accordion_items', '[]');
            $accordion_items = json_decode($accordion_items_json, true) ?? [];

            $row_id = $request->input('row_id');

            $slug = Str::slug($product_name);

            $saveData = tbl_product::where('product_id', $row_id)->update([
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
            $img = $request->input('image');
            $product_id = $request->input('product_id');
            $color_id = $request->input('color_id');

            $decoded = base64_decode($img);
            $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
            $upload_img = file_put_contents($path . $new_name, $decoded);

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
        } else if ($flag == 'Delete-Product-Image') {
            $validator = Validator::make($request->all(), [
                'row_id' => 'required|integer|exists:tbl_product_img,img_id',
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
                $row_id = $request->row_id;

                // 🔹 Get image record
                $imageData = tbl_product_img::where('img_id', $row_id)->first();

                if (!$imageData) {
                    throw new \Exception('Image record not found!');
                }

                $img = $imageData->image_nm;

                // 🔹 Delete DB first (important)
                $deleted = tbl_product_img::where('img_id', $row_id)->delete();

                if ($deleted === 0) {
                    throw new \Exception('Failed to delete image from database!');
                }

                // 🔹 Delete file AFTER DB success
                if (!empty($img)) {
                    $imagePath = public_path($path . $img);

                    if (File::exists($imagePath)) {
                        File::delete($imagePath);
                    }
                }

                DB::commit();

                return response()->json([
                    'status' => 1,
                    'message' => 'Image Deleted Successfully!',
                ]);
            } catch (\Exception $e) {
                DB::rollBack();

                return response()->json([
                    'status' => 0,
                    'message' => $e->getMessage(),
                ]);
            }
        } else if ($flag == 'Add-More-Info') {
            $tag_values = $request->input('tag_values');
            $product_description = $request->input('product_description');
            $img_row_ids = $request->input('img_row_ids');
            $product_id = $request->input('product_id');

            $tags = '';
            if ($tag_values) {
                $tags = implode(',', $tag_values);
            }

            $img_value = $request->input('img_value');

            if ($img_value == 1) {
                $GetData = tbl_product::where('product_id', $product_id)->first();
                if ($GetData) {
                    $img = $GetData->product_thumbnail_img;
                    if ($img) {
                        \File::delete(public_path($thumbnail_file_remove . $img));
                    }
                }

                $img = $request->input('image');
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($thumbnail_path . $new_name, $decoded);

                $updateData = tbl_product::where('product_id', $product_id)->update([
                    'product_tag' => $tags,
                    'product_description' => $product_description,
                    'product_thumbnail_img' => $new_name
                ]);
            } else {
                $updateData = tbl_product::where('product_id', $product_id)->update([
                    'product_tag' => $tags,
                    'product_description' => $product_description,
                ]);
            }

            if ($img_row_ids) {
                foreach ($img_row_ids as $row) {
                    tbl_product_img::where('img_id', $row)->update([
                        'status' => 1,
                    ]);
                }
            }

            if ($updateData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Product Info Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function add_stock_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer',
                'total_qty_purchase' => 'required|integer|min:1',
                'invoice_no' => 'required|string|max:100',
                'vender_name' => 'required|integer',
                'purchase_date' => 'required|date',
                'total_amt' => 'required|numeric|min:0',
                'purchase_data' => 'required|array',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $product_id = $request->input('product_id');
            $total_qty_purchase = $request->input('total_qty_purchase');
            $invoice_no = $request->input('invoice_no');
            $vender_name = $request->input('vender_name');
            $purchase_date = $request->input('purchase_date');
            $total_amt = $request->input('total_amt');
            $purchase_data = $request->input('purchase_data');

            $GetProductQty = tbl_product::where('product_id', $product_id)->first();

            if ($GetProductQty) {
                $updated_total_qty = $GetProductQty->total_qty + $total_qty_purchase;
                $updated_remaining_qty = $GetProductQty->remaining_qty + $total_qty_purchase;

                // Update the product with new totals
                tbl_product::where('product_id', $product_id)->update([
                    'total_qty' => $updated_total_qty,
                    'remaining_qty' => $updated_remaining_qty,
                ]);
            }

            $SaveData = tbl_stock::insertGetId([
                'prodct_id' => $product_id,
                'purchase_total_qty' => $total_qty_purchase,
                'invoice_no' => $invoice_no,
                'vender_id' => $vender_name,
                'purchase_date' => $purchase_date,
                'total_amt' => $total_amt
            ]);

            // ✅ Loop and insert into tbl_stock_variant
            foreach ($purchase_data as $item) {
                tbl_stock_variant::create([
                    'stock_id' => $SaveData,
                    'color_id' => $item['color'],
                    'size_id' => $item['size'],
                    'qty_purchase' => $item['qty'],
                    'weight' => $item['weight'],
                    'price_per_unit' => $item['price_per_unit'],
                    'total_amt' => $item['total_price'],
                ]);

                // Check if product_sell record already exists for product + vendor + color + size
                $existing = tbl_product_sell::where([
                    ['product_id', '=', $product_id],
                    ['vender_id', '=', $vender_name],
                    ['color_id', '=', $item['color']],
                    ['size_id', '=', $item['size']],
                    ['remain_qty', '=', $item['qty']],
                    ['stock_id', '=', $SaveData],
                ])->first();

                if ($existing) {
                    $oldQty = $existing->total_qty;
                    $oldPrice = $existing->purchase_price;

                    $newQty = $item['qty'];
                    $newPrice = $item['price_per_unit'];

                    $totalQty = $oldQty + $newQty;

                    // Update quantities
                    $existing->total_qty = $totalQty;
                    $existing->remain_qty += $newQty;

                    // Calculate average price
                    if ($totalQty > 0) {
                        $averagePrice = (($oldQty * $oldPrice) + ($newQty * $newPrice)) / $totalQty;
                        $existing->purchase_price = round($averagePrice, 2);
                    }

                    // Update existing record
                    $existing->total_qty += $item['qty'];
                    $existing->remain_qty += $newQty;
                    $existing->purchase_price = round($averagePrice, 2);  // Optional: update to latest
                    $existing->updated_at = now();
                    $existing->save();
                } else {
                    // Create new record
                    tbl_product_sell::create([
                        'product_id' => $product_id,
                        'vender_id' => $vender_name,
                        'color_id' => $item['color'],
                        'size_id' => $item['size'],
                        'total_qty' => $item['qty'],
                        'weight' => $item['weight'],
                        'remain_qty' => $item['qty'],
                        'purchase_price' => $item['price_per_unit'],
                        'stock_id' => $SaveData,
                        'sell_price' => 0,
                        'offer_price' => 0,
                        'status' => 0,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            if ($SaveData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Stack Purchase Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Get-Invoice-No') {
            $InvoiceData = tbl_stock::pluck('invoice_no');  // returns ["INV000001", "INV000002", ...]

            return response()->json([
                'status' => 1,
                'message' => 'Invoice Get Successfully!',
                'data' => $InvoiceData
            ]);
        }
    }

    public function manage_stock_action(Request $request)
    {
        $flag = $request->input('flag');
        $path = $this->resource_upload_path . 'product_thumbnail_img/';
        $file_remove = $this->file_remove_path . 'product_thumbnail_img/';

        if ($flag == 'List') {
            $products = DB::table('tbl_product as p')
                ->join('tbl_category as c', 'p.category_id', '=', 'c.category_id')
                ->leftJoin('tbl_sub_category as sc', 'p.sub_category_id', '=', 'sc.sub_category_id')
                ->whereNull('p.deleted_at')
                ->select('p.product_id', 'p.product_nm', 'p.remaining_qty', 'p.status', 'p.total_qty', 'p.sell_qty', 'c.category_nm', 'sc.sub_category_nm', 'p.reserve_qty');

            return datatables()->of($products)->filter(function ($query) {
                $search = request('search.value');  // DataTables global search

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
        } else if ($flag == 'Stock-Published') {
            $reserve_quantity = $request->input('reserve_quantity');
            $published_product_data = $request->input('published_product_data');
            $img_value = $request->input('img_value');

            if (!is_array($published_product_data) || empty($published_product_data)) {
                return response()->json(['error' => 'Invalid product data.'], 400);
            }

            $allSellValues = array_column($published_product_data, 'is_sell');

            // If any row has is_sell = 1, status = 1; else 0
            $status = in_array(1, $allSellValues) ? 1 : 0;

            $productId = $request->input('product_id');  // Or infer it if needed

            if ($img_value == 1) {
                $GetData = tbl_product::where('product_id', $productId)->first();
                if ($GetData) {
                    $img = $GetData->product_thumbnail_img;
                    if ($img) {
                        \File::delete(public_path($file_remove . $img));
                    }
                }

                $img = $request->input('image');
                $decoded = base64_decode($img);
                $new_name = rand(10, 1000) . '_' . date('YmdHis') . '.png';
                $upload_img = file_put_contents($path . $new_name, $decoded);

                DB::table('tbl_product')
                    ->where('product_id', $productId)
                    ->update(['status' => $status, 'reserve_qty' => $reserve_quantity, 'product_thumbnail_img' => $new_name]);
            } else {
                DB::table('tbl_product')
                    ->where('product_id', $productId)
                    ->update(['status' => $status, 'reserve_qty' => $reserve_quantity]);
            }

            foreach ($published_product_data as $product) {
                $row_id = $product['row_id'];

                $checkQty = tbl_product_sell::where('product_sell_id', $row_id)->first();

                if ($checkQty) {
                    // Ensure reserved quantity does not exceed total available quantity
                    if ($product['reserve_qty'] <= $checkQty->total_qty) {
                        DB::table('tbl_product_sell')
                            ->where('product_sell_id', $row_id)
                            ->update([
                                'offer_price' => $product['offer_price'],
                                'sell_price' => $product['sell_price'],
                                'reserve_qty' => $product['reserve_qty'],
                                'status' => $product['is_sell'],
                            ]);
                    } else {
                        return response()->json([
                            'status' => 0,
                            'message' => 'Reserve Qty exceeds available stock!',
                            'data' => $product,
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Product not found!',
                        'data' => $product,
                    ]);
                }
            }

            return response()->json([
                'status' => 1,
                'message' => 'Product Published Successfully!',
                'data' => $status
            ]);
        }
    }

    public function cancellation_requests_action(Request $request)
    {
        $flag = $request->input('flag');
        $type = $request->input('type', 'pending');  // Get type parameter (default: pending)

        if ($flag == 'List') {
            $query = DB::table('tbl_order as a')
                ->join('tbl_order_step as b', 'a.order_activity', '=', 'b.step_id')
                ->join('tbl_user as c', 'a.user_id', '=', 'c.user_id')
                ->where('a.order_status', 2)  // Cancelled orders
                ->select('a.*', 'b.step_name', 'c.name');

            // Filter based on type
            if ($type === 'pending') {
                // Pending Refund: order_status = 2 AND order_activity = 2 (Refund Processing)
                $query->where('a.order_activity', 2);
            } elseif ($type === 'completed') {
                // Complete Refund: order_status = 2 AND order_activity = 3 (Refund Completed)
                $query->where('a.order_activity', 3);
            } elseif ($type === 'cod') {
                // Cash on Delivery: order_status = 2 AND payment_mode = 'COD'
                $query->where('a.payment_mode', 'COD');
            }

            $query->orderBy('a.order_id', 'DESC');

            return datatables()->of($query)->filter(function ($query) {
                $search = request('search.value');

                // 🔹 Datatables Global Search
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('a.order_no', 'like', "%{$search}%")
                            ->orWhere('c.name', 'like', "%{$search}%")
                            ->orWhere('b.step_name', 'like', "%{$search}%")
                            ->orWhere('a.payment_mode', 'like', "%{$search}%")
                            ->orWhere('a.final_amount', 'like', "%{$search}%")
                            ->orWhereDate('a.order_date', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        }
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
            $query = DB::table('tbl_order as a')
                ->join('tbl_order_step as b', 'a.order_activity', '=', 'b.step_id')
                ->join('tbl_user as c', 'a.user_id', '=', 'c.user_id')
                ->where('a.order_status', 4)  // 4 => Return
                ->select('a.*', 'b.step_name', 'c.name');

            // Optional filters
            if ($request->filled('return_id')) {
                $query->where('a.return_id', 'LIKE', '%' . $request->return_id . '%');
            }

            if ($request->filled('order_no')) {
                $query->where('a.order_no', 'LIKE', '%' . $request->order_no . '%');
            }

            if ($request->filled('customer_name')) {
                $query->where('c.user_id', 'LIKE', '%' . $request->customer_name . '%');
            }

            if ($request->filled('return_status')) {
                $query->where('a.order_activity', $request->return_status);
            }

            return datatables()->of($query)->filter(function ($query) {
                $search = request('search.value');

                // 🔹 Datatables Global Search
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('a.return_id', 'like', "%{$search}%")
                            ->orWhere('a.order_no', 'like', "%{$search}%")
                            ->orWhere('c.name', 'like', "%{$search}%")
                            ->orWhere('b.step_name', 'like', "%{$search}%")
                            ->orWhere('a.payment_mode', 'like', "%{$search}%")
                            ->orWhere('a.final_amount', 'like', "%{$search}%")
                            ->orWhereDate('a.order_date', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        }

        // ── Super-Admin approves a return request ───────────────────────────────
        if ($flag == 'Approve-Return') {
            $order_id = (int) $request->input('order_id');

            $order = tbl_order::where('order_id', $order_id)->first();

            if (!$order) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            if ((int) $order->order_status !== 4) {
                return response()->json(['status' => 0, 'message' => 'Order is not a return request.']);
            }

            if ((int) $order->order_activity >= 21) {
                return response()->json(['status' => 0, 'message' => 'Return already approved for this order.']);
            }

            // Mark order_activity → 21 (Return Approved)
            tbl_order::where('order_id', $order_id)->update([
                'order_activity' => 21,
            ]);

            // Log activity record
            tbl_order_activity::insert([
                'order_id' => $order_id,
                'order_type' => 4,
                'order_status' => 21,
                'datetime' => Carbon::now(),
            ]);

            // Create Delhivery reverse pickup for the return shipment
            try {
                $delhiveryService = new DelhiveryService();

                $customerAddress = trim(
                    $order->shipping_address_1 . ' '
                    . $order->shipping_address_2 . ' '
                    . $order->shipping_city
                );

                $payload = [
                    'pickup_location' => [
                        'name' => $order->shipping_first_nm . ' ' . $order->shipping_last_nm,
                        'add' => $customerAddress,
                        'city' => $order->shipping_city,
                        'pin' => $order->shipping_pincode,
                        'country' => 'India',
                        'phone' => $order->shipping_phone,
                    ],
                    'shipments' => [[
                        'name' => 'BELZZO LLP',
                        'add' => 'Ahmedabad, Gujarat, India',
                        'pin' => '380001',
                        'city' => 'Ahmedabad',
                        'state' => 'Gujarat',
                        'country' => 'India',
                        'phone' => '9876543210',
                        'order' => $order->order_no . '-RET',
                        'payment_mode' => 'Prepaid',
                        'products_desc' => 'Return Request',
                        'quantity' => '1',
                        'weight' => '0.5',
                    ]],
                ];

                $resp = $delhiveryService->createReversePickup($payload);
                \Log::info('Delhivery Return Reverse Pickup on Approve', ['resp' => $resp, 'order_id' => $order_id]);
            } catch (\Exception $e) {
                \Log::error('Delhivery Return Reverse Pickup Error', ['error' => $e->getMessage()]);
            }

            return response()->json([
                'status' => 1,
                'message' => 'Return approved! Pickup has been scheduled.',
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

        return response()->json([
            'status' => 0,
            'message' => 'Invalid request flag.',
        ]);
    }

    public function order_replacment_request_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'List') {
            $query = DB::table('tbl_order as a')
                ->join('tbl_order_step as b', 'a.order_activity', '=', 'b.step_id')
                ->join('tbl_user as c', 'a.user_id', '=', 'c.user_id')
                ->where('a.order_status', 3)  // 4 => Return
                ->select('a.*', 'b.step_name', 'c.name');

            if ($request->filled('order_no')) {
                $query->where('a.order_no', 'LIKE', '%' . $request->order_no . '%');
            }

            if ($request->filled('customer_name')) {
                $query->where('c.user_id', 'LIKE', '%' . $request->customer_name . '%');
            }

            if ($request->filled('return_status')) {
                $query->where('a.order_activity', $request->return_status);
            }

            return datatables()->of($query)->filter(function ($query) {
                $search = request('search.value');

                // 🔹 Datatables Global Search
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('a.order_no', 'like', "%{$search}%")
                            ->orWhere('c.name', 'like', "%{$search}%")
                            ->orWhere('b.step_name', 'like', "%{$search}%")
                            ->orWhere('a.payment_mode', 'like', "%{$search}%")
                            ->orWhere('a.final_amount', 'like', "%{$search}%")
                            ->orWhereDate('a.order_date', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        }

        // ── Super-Admin approves a replacement request ───────────────────────────
        if ($flag == 'Approve-Replacement') {
            $order_id = (int) $request->input('order_id');

            $oldOrder = tbl_order::where('order_id', $order_id)->first();

            if (!$oldOrder) {
                return response()->json(['status' => 0, 'message' => 'Order not found.']);
            }

            if ((int) $oldOrder->order_status !== 3) {
                return response()->json(['status' => 0, 'message' => 'Order is not a replacement request.']);
            }

            if ($oldOrder->replacement_new_order_id) {
                return response()->json(['status' => 0, 'message' => 'Replacement already approved for this order.']);
            }

            // Generate new order number ORD0001 style
            $lastOrder = tbl_order::orderBy('order_id', 'desc')->first();
            $newNumber = 1;
            if ($lastOrder && preg_match('/ORD(\d+)/', $lastOrder->order_no, $m)) {
                $newNumber = (int) $m[1] + 1;
            }
            $newOrderNo = 'ORD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            // Duplicate order details (product rows) for new order
            $oldDetailIds = array_filter(preg_split('/[,\s]+/', $oldOrder->order_dt_id ?? ''));
            $newDetailIds = [];

            foreach ($oldDetailIds as $detailId) {
                $detail = tbl_order_details::find((int) trim($detailId));
                if ($detail) {
                    $newDetail = tbl_order_details::create([
                        'product_id' => $detail->product_id,
                        'product_sell_id' => $detail->product_sell_id,
                        'accessory_id' => $detail->accessory_id,
                        'qty' => $detail->qty,
                        'product_price' => $detail->product_price,
                    ]);
                    $newDetailIds[] = $newDetail->order_detail_id;
                }
            }

            $joinedDetailIds = implode(',', $newDetailIds);

            // Create the replacement (new) order — payment_mode = Replacement, free of charge
            $newOrder = tbl_order::create([
                'order_no' => $newOrderNo,
                'order_date' => date('Y-m-d'),
                'order_dt_id' => $joinedDetailIds,
                'user_id' => $oldOrder->user_id,
                'total_amount' => $oldOrder->total_amount,
                'discount_amount' => 0,
                'final_amount' => $oldOrder->final_amount,
                'payment_mode' => 'Replacement',
                'payment_status' => 1,
                'order_status' => 1,
                'order_activity' => 1,
                'complete_status' => 0,
                'billing_id' => $oldOrder->billing_id,
                'shipping_first_nm' => $oldOrder->shipping_first_nm,
                'shipping_last_nm' => $oldOrder->shipping_last_nm,
                'shipping_address_1' => $oldOrder->shipping_address_1,
                'shipping_address_2' => $oldOrder->shipping_address_2,
                'shipping_city' => $oldOrder->shipping_city,
                'shipping_state' => $oldOrder->shipping_state,
                'shipping_country' => $oldOrder->shipping_country,
                'shipping_pincode' => $oldOrder->shipping_pincode,
                'shipping_phone' => $oldOrder->shipping_phone,
                'shipping_email' => $oldOrder->shipping_email,
                'order_notes' => 'Replacement order for ' . $oldOrder->order_no,
                'delivery_charges' => 0,
                'shipping_type' => $oldOrder->shipping_type,
            ]);

            // Mark old order as approved and link to new order
            tbl_order::where('order_id', $order_id)->update([
                'order_activity' => 12,  // Approved (order_type 3)
                'replacement_new_order_id' => $newOrder->order_id,
            ]);

            // Insert order_activity record for step 12 (Approved) on old order
            tbl_order_activity::insert([
                'order_id' => $order_id,
                'order_type' => 3,
                'order_status' => 12,
                'datetime' => Carbon::now(),
            ]);

            // Create Delhivery forward shipment for the new replacement order
            try {
                $delhiveryService = new DelhiveryService();

                $customerAddress = trim(
                    $oldOrder->shipping_address_1 . ' '
                    . $oldOrder->shipping_address_2 . ' '
                    . $oldOrder->shipping_city
                );

                $payload = [
                    'shipments' => [[
                        'name' => $oldOrder->shipping_first_nm . ' ' . $oldOrder->shipping_last_nm,
                        'add' => $customerAddress,
                        'pin' => $oldOrder->shipping_pincode,
                        'city' => $oldOrder->shipping_city,
                        'state' => $oldOrder->shipping_state,
                        'country' => 'India',
                        'phone' => $oldOrder->shipping_phone,
                        'order' => $newOrderNo,
                        'payment_mode' => 'Prepaid',
                        'products_desc' => 'Replacement Order',
                        'quantity' => '1',
                        'weight' => '0.5',
                    ]],
                    'pickup_location' => [
                        'name' => 'BELZZO LLP',
                        'add' => 'Ahmedabad, Gujarat, India',
                        'city' => 'Ahmedabad',
                        'pin' => '380001',
                        'country' => 'India',
                        'phone' => '9876543210',
                    ],
                ];

                $resp = $delhiveryService->createForwardShipment($payload);
                \Log::info('Delhivery Replacement Forward Shipment', ['resp' => $resp, 'new_order_id' => $newOrder->order_id]);
            } catch (\Exception $e) {
                \Log::error('Delhivery Replacement Shipment Error', ['error' => $e->getMessage()]);
            }

            return response()->json([
                'status' => 1,
                'message' => 'Replacement approved! New order ' . $newOrderNo . ' has been created.',
                'new_order_no' => $newOrderNo,
                'new_order_id' => $newOrder->order_id,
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

        if ($flag == 'A') {
            $validator = Validator::make($request->all(), [
                'coupon_code' => 'required|string|max:50|unique:tbl_coupon_code,coupon_code',
                'valid_from' => 'required|date',
                'valid_till' => 'required|date|after:valid_from',
                'discount_type' => 'required|in:percentage,fixed',
                'discount_value' => 'required|numeric|min:0',
                'min_purchase_amount' => 'required|numeric|min:0',
                'total_usage_limit' => 'required|integer|min:1',
                'use_time_limit' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ]);
            }

            $coupon_code = $request->input('coupon_code');
            $valid_from = $request->input('valid_from');
            $valid_till = $request->input('valid_till');
            $discount_type = $request->input('discount_type');
            $discount_value = $request->input('discount_value');
            $min_purchase_amount = $request->input('min_purchase_amount');
            $applicable_for = $request->input('applicable_for');
            $total_usage_limit = $request->input('total_usage_limit');
            $use_time_limit = $request->input('use_time_limit');
            $activate_coupon = $request->input('activate_coupon');
            $coupon_description = $request->input('coupon_description');

            $CreateCoupon = tbl_coupon_code::create([
                'coupon_code' => $coupon_code,
                'valid_from' => $valid_from,
                'valid_till' => $valid_till,
                'discount_type' => $discount_type,
                'discount' => $discount_value,
                'min_purchase_amount' => $min_purchase_amount,
                'applicable_for' => $applicable_for,
                'total_usage_limit' => $total_usage_limit,
                'use_time_limit' => $use_time_limit,
                'active_status' => $activate_coupon,
                'coupon_desc' => $coupon_description
            ]);

            if ($CreateCoupon) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Coupon Code Create Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'List') {
            $CouponCode = tbl_coupon_code::select('code_id', 'coupon_code', 'valid_from', 'valid_till', 'discount_type', 'discount', 'min_purchase_amount', 'applicable_for', 'total_usage_limit', 'use_time_limit', 'active_status', 'coupon_desc');

            return datatables()->of($CouponCode)->make(true);
        } else if ($flag == 'GD') {
            $row_id = $request->input('row_id');

            $GetData = tbl_coupon_code::where('code_id', $row_id)->first();

            if ($GetData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Coupon Code Get Successfully!',
                    'data' => $GetData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'U') {
            $coupon_code = $request->input('coupon_code');
            $valid_from = $request->input('valid_from');
            $valid_till = $request->input('valid_till');
            $discount_type = $request->input('discount_type');
            $discount_value = $request->input('discount_value');
            $min_purchase_amount = $request->input('min_purchase_amount');
            $applicable_for = $request->input('applicable_for');
            $total_usage_limit = $request->input('total_usage_limit');
            $use_time_limit = $request->input('use_time_limit');
            $activate_coupon = $request->input('activate_coupon');
            $coupon_description = $request->input('coupon_description');
            $row_id = $request->input('row_id');

            $UpdateCoupon = tbl_coupon_code::where('code_id', $row_id)->update([
                'coupon_code' => $coupon_code,
                'valid_from' => $valid_from,
                'valid_till' => $valid_till,
                'discount_type' => $discount_type,
                'discount' => $discount_value,
                'min_purchase_amount' => $min_purchase_amount,
                'applicable_for' => $applicable_for,
                'total_usage_limit' => $total_usage_limit,
                'use_time_limit' => $use_time_limit,
                'active_status' => $activate_coupon,
                'coupon_desc' => $coupon_description
            ]);

            if ($UpdateCoupon) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Coupon Code Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'D') {
            $row_id = $request->input('row_id');

            $Delete = tbl_coupon_code::where('code_id', $row_id)->delete();

            if ($Delete) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Coupon Code Delete Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        }
    }

    public function market_place_order_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'A') {
            $product_id = $request->input('product_id');
            $product_name = $request->input('product_name');
            $market_place = $request->input('market_place');
            $quantity_sell = $request->input('quantity_sell');
            $invoice_no = $request->input('invoice_no');
            $customer_name = $request->input('customer_name');
            $contact_no = $request->input('contact_no');
            $email_address = $request->input('email_address');
            $date_sell = $request->input('date_sell');
            $grand_total = $request->input('grand_total');
            $purchase_data = $request->input('purchase_data');

            $orderDetailIds = [];

            foreach ($purchase_data as $row) {
                $orderDetails = tbl_order_details::create([
                    'product_id' => $product_id,
                    'product_sell_id' => $row['product_sell_id'],
                    'qty' => $row['sellQty'],
                    'product_price' => $row['sellPrice'],
                ]);

                $orderDetailIds[] = $orderDetails->order_detail_id;

                $sellQty = $row['sellQty'];

                tbl_product_sell::where('product_sell_id', $row['product_sell_id'])->update([
                    'sell_qty' => DB::raw("sell_qty + $sellQty"),
                    'remain_qty' => DB::raw("remain_qty - $sellQty"),
                ]);
            }

            $joinedIds = implode(',', $orderDetailIds);

            $OrderData = tbl_market_place_order::create([
                'order_dt_id' => $joinedIds,
                'place_id' => $market_place,
                'sell_qty' => $quantity_sell,
                'invoice_no' => $invoice_no,
                'customer_nm' => $customer_name,
                'contact_no' => $contact_no,
                'email_id' => $email_address,
                'sell_date' => $date_sell,
                'total_amt' => $grand_total,
                'order_status' => 0,
            ]);

            if ($OrderData) {
                tbl_product::where('product_id', $product_id)->update([
                    'sell_qty' => DB::raw("sell_qty + $quantity_sell"),
                    'remaining_qty' => DB::raw("remaining_qty - $quantity_sell"),
                ]);

                return response()->json([
                    'status' => 1,
                    'message' => 'Product Sell Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Place-Wise-List') {
            $market_place_id = $request->input('market_place_id');

            $OrderData = tbl_market_place_order::where('place_id', $market_place_id)->select('sell_id', 'sell_qty', 'invoice_no', 'total_amt', 'customer_nm', 'email_id', 'sell_date', 'order_status', 'contact_no');

            return datatables()->of($OrderData)->make(true);
        } else if ($flag == 'Market-place-order-List') {
            $OrderData = DB::table('tbl_market_place_order as o')
                ->join('tbl_market_place as p', 'o.place_id', '=', 'p.market_place_id')
                ->where('o.order_status', 0)
                ->select(
                    'o.sell_id',
                    'o.place_id',
                    'p.place_nm',  // Assuming this is the column for marketplace name
                    'o.sell_qty',
                    'o.invoice_no',
                    'o.total_amt',
                    'o.customer_nm',
                    'o.email_id',
                    'o.sell_date',
                    'o.order_status',
                    'o.contact_no'
                )
                ->get();

            return datatables()->of($OrderData)->make(true);
        } else if ($flag == 'Filter-Place-Wise-List') {
            $market_place_id = $request->input('market_place_id');
            $invoice_no = $request->input('invoice_no');
            $customer_name = $request->input('customer_name');
            $order_status = $request->input('order_status');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $OrderData = tbl_market_place_order::select(
                'sell_id',
                'sell_qty',
                'invoice_no',
                'total_amt',
                'customer_nm',
                'email_id',
                'sell_date',
                'order_status',
                'contact_no'
            );

            // Apply filters only when fields are present
            if (!empty($market_place_id)) {
                $OrderData->where('place_id', $market_place_id);
            }

            if (!empty($invoice_no)) {
                $OrderData->where('invoice_no', 'LIKE', '%' . $invoice_no . '%');
            }

            if (!empty($customer_name)) {
                $OrderData->where('customer_nm', 'LIKE', '%' . $customer_name . '%');
            }

            if (isset($order_status)) {
                $OrderData->where('order_status', $order_status);
            }

            if (!empty($start_date) && !empty($end_date)) {
                $OrderData->whereBetween('sell_date', [$start_date, $end_date]);
            }

            return datatables()->of($OrderData)->make(true);
        } else if ($flag == 'Update-Status') {
            $row_id = $request->input('row_id');
            $order_activity_type = $request->input('order_activity_type');

            $updateStatus = tbl_market_place_order::where('sell_id', $row_id)->update([
                'order_status' => $order_activity_type
            ]);

            if ($updateStatus) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Status Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'View-Order-Details') {
            $row_id = $request->input('row_id');

            $GetData = tbl_market_place_order::where('sell_id', $row_id)->first();

            if ($GetData) {
                $ordersIds = explode(',', $GetData->order_dt_id);

                $orderDetails = tbl_order_details::whereIn('order_detail_id', $ordersIds)
                    ->leftJoin('tbl_product', 'tbl_order_details.product_id', '=', 'tbl_product.product_id')
                    ->select(
                        'tbl_order_details.*',
                        'tbl_product.product_nm',
                    )
                    ->get();

                return response()->json([
                    'status' => 1,
                    'message' => 'Data Get Successfully!',
                    'orderData' => $GetData,
                    'productData' => $orderDetails
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found'
                ]);
            }
        }
    }

    public function page_seo_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'Get-Page-Data') {
            $page = $request->input('page');

            if ($page != 'Product-Page') {
                $checkPage = tbl_page_seo::where('page_nm', $page)->first();

                if ($checkPage) {
                    return response()->json([
                        'status' => 1,
                        'message' => 'Page Data Retrieved Successfully!',
                        'data' => $checkPage
                    ]);
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'SEO Data Not Found!',
                    ]);
                }
            } else {
                $products = tbl_product::select('product_id', 'product_nm')->get();

                if ($products->count()) {
                    return response()->json([
                        'status' => 1,
                        'message' => 'Product List Retrieved Successfully!',
                        'page' => $products
                    ]);
                } else {
                    return response()->json([
                        'status' => 0,
                        'message' => 'No Products Found!',
                    ]);
                }
            }
        } else if ($flag == 'Get-product-Page-Data') {
            $page = $request->input('page');

            $GetProductData = tbl_product::where('product_id', $page)->first();

            if ($GetProductData) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Page Data Retrieved Successfully!',
                    'data' => $GetProductData
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'SEO Data Not Found!',
                ]);
            }
        } else if ($flag == 'Add-Update-Seo-Data') {
            $select_page_id = $request->input('select_page_id');  // Can be page name or "Product-Page"
            $product_page_id = $request->input('product_page_id');

            $meta_title = $request->input('meta_title');
            $meta_keyword = $request->input('meta_keyword');
            $meta_description = $request->input('meta_description');

            if ($select_page_id !== 'Product-Page') {
                // ✅ Save/Update for regular pages
                $seo = tbl_page_seo::updateOrCreate(
                    ['page_nm' => $select_page_id],
                    [
                        'meta_title' => $meta_title,
                        'meta_keyword' => $meta_keyword,
                        'meta_description' => $meta_description
                    ]
                );
            } else {
                // ✅ Save/Update for product-specific SEO
                $product = tbl_product::find($product_page_id);

                if (!$product) {
                    return response()->json([
                        'status' => 0,
                        'message' => 'Product not found!'
                    ]);
                }

                $product->meta_title = $meta_title;
                $product->meta_keyword = $meta_keyword;
                $product->meta_description = $meta_description;
                $product->save();
            }

            return response()->json([
                'status' => 1,
                'message' => 'SEO Data Saved Successfully!'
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
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Setting Update Successfully!',
            ]);
        } else if ($flag == 'Update-About') {
            $about_us = $request->input('about_us');

            tbl_setting::where('id', 1)->update([
                'about' => $about_us,
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'About us Update Successfully!',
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

    public function purchase_return_action(Request $request)
    {
        $flag = $request->input('flag');

        if ($flag == 'Check-Invoice') {
            $invoice = $request->input('invoice');

            $CheckInvoice = tbl_stock::where('invoice_no', $invoice)->get();

            if ($CheckInvoice->isNotEmpty()) {
                $venderId = $CheckInvoice[0]->vender_id;
                $VenderData = tbl_vender::where('vender_id', $venderId)->first();

                $productData = [];

                foreach ($CheckInvoice as $stockRow) {
                    $stock_id = $stockRow->stock_id;

                    $variants = DB::table('tbl_product_sell as ps')
                        ->join('tbl_product as p', 'ps.product_id', '=', 'p.product_id')
                        ->leftJoin('tbl_color as c', 'ps.color_id', '=', 'c.color_id')
                        ->leftJoin('tbl_size as s', 'ps.size_id', '=', 's.size_id')
                        ->where('ps.stock_id', $stock_id)
                        ->select(
                            'p.product_id',
                            'p.product_nm',
                            'ps.product_sell_id',
                            'ps.sell_qty',
                            'ps.remain_qty',
                            'ps.status',
                            'ps.color_id',
                            'c.color_nm',
                            'ps.size_id',
                            'ps.purchase_price',
                            's.size as size_nm'
                        )
                        ->get();

                    foreach ($variants->groupBy('product_id') as $product_id => $productGroup) {
                        $product_nm = $productGroup->first()->product_nm;

                        $colorGroups = $productGroup->groupBy('color_id');
                        $colors = [];

                        foreach ($colorGroups as $color_id => $colorGroup) {
                            $color_name = $colorGroup->first()->color_nm;

                            $color_variants = $colorGroup->map(function ($item) {
                                return [
                                    'product_sell_id' => $item->product_sell_id,
                                    'size' => $item->size_nm,
                                    'qty' => $item->remain_qty,
                                    'purchase_price' => $item->purchase_price,
                                    'remain_qty' => $item->remain_qty,
                                    'status' => $item->status,
                                ];
                            })->values();

                            $colors[] = [
                                'color_id' => $color_id,
                                'color' => $color_name,
                                'product_data' => $color_variants,
                            ];
                        }

                        $existingIndex = collect($productData)->search(function ($p) use ($product_nm) {
                            return $p['product_nm'] === $product_nm;
                        });

                        if ($existingIndex !== false) {
                            $productData[$existingIndex]['colors'] = array_merge(
                                $productData[$existingIndex]['colors'],
                                $colors
                            );
                        } else {
                            $productData[] = [
                                'product_nm' => $product_nm,
                                'colors' => $colors
                            ];
                        }
                    }
                }

                return response()->json([
                    'status' => 1,
                    'message' => 'Data Get Successfully!',
                    'invoice_data' => $CheckInvoice,
                    'vender_data' => $VenderData,
                    'product_data' => $productData,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Invoice Not Found!',
                ]);
            }
        } else if ($flag == 'Add-Request') {
            $invoice_no = $request->input('invoice_no');
            $vender_id = $request->input('vender_id');
            $return_date = $request->input('return_date');
            $return_qty = $request->input('return_qty');
            $return_reason = $request->input('return_reason');
            $return_remarks = $request->input('return_remarks');
            $product_data = $request->input('product_data');

            $AddReq = tbl_purchase_return::create([
                'invoice_no' => $invoice_no,
                'vender_id' => $vender_id,
                'return_date' => $return_date,
                'qty_return' => $return_qty,
                'return_reason' => $return_reason,
                'return_remarks' => $return_remarks,
                'status' => 0,
            ]);

            foreach ($product_data as $row) {
                $getProduct = tbl_product_sell::where('product_sell_id', $row['row_id'])->first();

                if ($getProduct) {
                    $productId = $getProduct->product_id;

                    tbl_product_sell::where('product_sell_id', $row['row_id'])->update([
                        'remain_qty' => DB::raw("remain_qty - {$row['return_qty']}")
                    ]);

                    tbl_product::where('product_id', $productId)->update([
                        'total_qty' => DB::raw("total_qty - {$row['return_qty']}"),
                        'remaining_qty' => DB::raw("remaining_qty - {$row['return_qty']}")
                    ]);
                }

                tbl_purchase_return_detail::create([
                    'return_id' => $AddReq->return_id,
                    'product_sell_id' => $row['row_id'],
                    'return_qty' => $row['return_qty'],
                ]);
            }

            return response()->json([
                'status' => 1,
                'message' => 'Return Request Added Successfully!'
            ]);
        } else if ($flag == 'List') {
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

            // Apply filters
            if (!empty($invoice_no)) {
                $ReturnList->where('tbl_purchase_return.invoice_no', 'LIKE', "%{$invoice_no}%");
            }

            if (!empty($vender_name)) {
                $ReturnList->where('tbl_purchase_return.vender_id', 'LIKE', "%{$vender_name}%");
            }

            if (!empty($return_status)) {
                $ReturnList->where('tbl_purchase_return.status', $return_status);
            }

            return datatables()->of($ReturnList)->filter(function ($query) {
                $search = request('search.value');

                // 🔹 Datatables Global Search
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q
                            ->where('tbl_purchase_return.invoice_no', 'like', "%{$search}%")
                            ->orWhere('tbl_vender.vender_nm', 'like', "%{$search}%")
                            ->orWhere('tbl_purchase_return.qty_return', 'like', "%{$search}%")
                            ->orWhere('tbl_purchase_return.return_reason', 'like', "%{$search}%")
                            ->orWhere('tbl_purchase_return.status', 'like', "%{$search}%")
                            ->orWhereDate('tbl_purchase_return.return_date', 'like', "%{$search}%");
                    });
                }
            })->make(true);
        } else if ($flag == 'Pending-Return-List') {
            $ReturnList = tbl_purchase_return::select(
                'tbl_purchase_return.return_id',
                'tbl_purchase_return.invoice_no',
                'tbl_purchase_return.vender_id',
                'tbl_vender.vender_nm',
                'tbl_purchase_return.return_date',
                'tbl_purchase_return.qty_return',
                'tbl_purchase_return.return_reason',
                'tbl_purchase_return.status'
            )->join('tbl_vender', 'tbl_vender.vender_id', '=', 'tbl_purchase_return.vender_id');

            $ReturnList->where('tbl_purchase_return.status', 0);

            return datatables()->of($ReturnList)->make(true);
        } else if ($flag == 'Get-Return-View-Data') {
            $id = $request->input('id');

            // Fetch return data with vendor details
            $GetData = DB::select('
        SELECT 
            a.*, 
            b.vender_nm, 
            b.mobile_number, 
            b.email_address, 
            b.address 
        FROM tbl_purchase_return a
        INNER JOIN tbl_vender b ON a.vender_id = b.vender_id
        WHERE a.return_id = ?
    ', [$id]);

            if (!empty($GetData)) {
                $return_id = $GetData[0]->return_id;

                // Fetch return items with product name and purchase price
                $OrderItems = DB::select('
            SELECT 
                a.*, 
                c.product_nm, 
                b.purchase_price 
            FROM tbl_purchase_return_detail a
            INNER JOIN tbl_product_sell b ON a.product_sell_id = b.product_sell_id
            INNER JOIN tbl_product c ON b.product_id = c.product_id
            WHERE a.return_id = ?
        ', [$return_id]);

                return response()->json([
                    'status' => 1,
                    'message' => 'Data Get Successfully!',
                    'return_data' => $GetData[0],  // return single object
                    'return_items' => $OrderItems,
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
        } else if ($flag == 'Update-Return-Status') {
            $return_status = $request->input('return_status');
            $return_id = $request->input('return_id');

            $updateStatus = tbl_purchase_return::where('return_id', $return_id)->update([
                'status' => $return_status
            ]);

            if ($updateStatus) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Status Update Successfully!',
                ]);
            } else {
                return response()->json([
                    'status' => 0,
                    'message' => 'Something Went Wrong!',
                ]);
            }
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
        // Validate Hero Banner data
        $request->validate([
            'animated_title' => 'required|string|max:255',
            'animated_subtitle' => 'required|string|max:500',
        ]);

        // Update Hero Banner animated section
        tbl_hero_banner::updateOrCreate(
            ['id' => 1],
            [
                'animated_title' => strip_tags($request->animated_title),
                'animated_subtitle' => strip_tags($request->animated_subtitle),
            ]
        );

        // Update Features if provided
        if ($request->has('features')) {
            foreach ($request->features as $featureId => $featureData) {
                $feature = tbl_features::find($featureId);

                if ($feature) {
                    // Validate feature data
                    $request->validate([
                        "features.{$featureId}.title" => 'required|string|max:255',
                        "features.{$featureId}.description_line_1" => 'required|string|max:500',
                        "features.{$featureId}.image" => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
                        "features.{$featureId}.display_order" => 'required|integer|min:0',
                        "features.{$featureId}.status" => 'required|boolean',
                    ]);

                    $imageFilename = $feature->image;  // Keep existing image by default

                    // Handle image upload with resize
                    if ($request->hasFile("features.{$featureId}.image")) {
                        try {
                            $image = $request->file("features.{$featureId}.image");
                            $filename = time() . '_' . $featureId . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                            // Create directory if it doesn't exist - in resources folder
                            $uploadPath = resource_path('assets/upload/features/');
                            if (!File::exists($uploadPath)) {
                                File::makeDirectory($uploadPath, 0755, true);
                            }

                            // Resize image to 32x32
                            $sourcePath = $image->getRealPath();
                            $destinationPath = $uploadPath . $filename;

                            // Get image info
                            list($width, $height, $type) = getimagesize($sourcePath);

                            // Create image resource based on type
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
                                    if (function_exists('imagecreatefromwebp')) {
                                        $sourceImage = imagecreatefromwebp($sourcePath);
                                    } else {
                                        throw new Exception('WebP support not available');
                                    }
                                    break;
                                default:
                                    throw new Exception('Unsupported image type');
                            }

                            // Create new image with 32x32 dimensions
                            $resizedImage = imagecreatetruecolor(32, 32);

                            // Preserve transparency for PNG and GIF
                            if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF || $type == IMAGETYPE_WEBP) {
                                imagealphablending($resizedImage, false);
                                imagesavealpha($resizedImage, true);
                                $transparent = imagecolorallocatealpha($resizedImage, 255, 255, 255, 127);
                                imagefilledrectangle($resizedImage, 0, 0, 32, 32, $transparent);
                            }

                            // Resize and copy
                            imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, 32, 32, $width, $height);

                            // Save resized image
                            switch ($type) {
                                case IMAGETYPE_JPEG:
                                    imagejpeg($resizedImage, $destinationPath, 90);
                                    break;
                                case IMAGETYPE_PNG:
                                    imagepng($resizedImage, $destinationPath, 9);
                                    break;
                                case IMAGETYPE_GIF:
                                    imagegif($resizedImage, $destinationPath);
                                    break;
                                case IMAGETYPE_WEBP:
                                    if (function_exists('imagewebp')) {
                                        imagewebp($resizedImage, $destinationPath, 90);
                                    }
                                    break;
                            }

                            // Free memory
                            imagedestroy($sourceImage);
                            imagedestroy($resizedImage);

                            // Delete old image
                            if ($feature->image && File::exists(resource_path('assets/upload/features/' . $feature->image))) {
                                File::delete(resource_path('assets/upload/features/' . $feature->image));
                            }

                            $imageFilename = $filename;
                        } catch (Exception $e) {
                            // Log error but continue with update
                            \Log::error('Feature image upload error: ' . $e->getMessage());
                        }
                    }

                    // Sanitize text inputs and update
                    $feature->update([
                        'title' => strip_tags($featureData['title']),
                        'description_line_1' => strip_tags($featureData['description_line_1']),
                        'image' => $imageFilename,
                        'display_order' => $featureData['display_order'],
                        'status' => $featureData['status'],
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Content updated successfully');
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
}
