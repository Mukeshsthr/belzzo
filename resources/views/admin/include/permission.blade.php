@php
    use Illuminate\Support\Facades\Session;
    use App\Models\tbl_user;
    use App\Models\tbl_role_permission;

    $role_id = Session::get('admin_role_id');
    $user_id = Session::get('admin_user_id');

    $AdminName = Session::get('admin_name');

    $role_nm = Session::get('admin_role_nm');

    $Permissions_arr = [];

    $username = 'Super Admin';

    if ($role_id != 0) {
        $permissionRecord = tbl_role_permission::find($role_id);

        if ($role_nm == 'Super-Admin') {
            $username = Session::get('admin_name');
        } else {
            $username = $permissionRecord->role_nm;
        }

        if ($permissionRecord && !empty($permissionRecord->permission_nm)) {
            $Permissions_arr = explode(',', $permissionRecord->permission_nm);
        }
    }
@endphp
