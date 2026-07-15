<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use App\Models\tbl_role_permission;
use App\Models\tbl_setting;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Share site settings (contact info, email, address) with all views
        View::composer('*', function ($view) {
            $SiteSettings = tbl_setting::where('id', 1)->first();
            $view->with('SiteSettings', $SiteSettings);
        });

        // Share features data with all views
        View::composer('*', function ($view) {
            // Fetch features for all pages
            $features = \App\Models\tbl_features::where('status', 1)
                ->orderBy('display_order', 'ASC')
                ->get();
            
            $view->with('features', $features);
        });

        View::composer('*', function ($view) {
            $role_id = Session::get('admin_role_id');
            $role_nm = Session::get('admin_role_nm');
            $username = 'Super Admin';

            $AdminName = Session::get('admin_name');
            $Permissions_arr = [];

            if ($role_id != 0) {
                $permissionRecord = tbl_role_permission::find($role_id);

                if ($role_nm == 'Super-Admin') {
                    $username = Session::get('admin_name');
                } else {
                    $username = $permissionRecord->role_nm ?? 'Unknown Role';
                }

                if ($permissionRecord && !empty($permissionRecord->permission_nm)) {
                    $Permissions_arr = explode(',', $permissionRecord->permission_nm);
                }
            }

            $view->with([
                'Permissions_arr' => $Permissions_arr,
                'username' => $username,
                'role_nm' => $role_nm,
                'AdminName' => $AdminName
            ]);
        });
    }
}
