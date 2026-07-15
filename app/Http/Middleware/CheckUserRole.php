<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\tbl_role_permission; // Ensure the model is correctly imported

class CheckUserRole
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('admin_user_id')) {
            return redirect('/admin/login')->with('error', 'Session expired. Please login again.');
        }

        // Retrieve the admin's role ID and role name from the session.
        $roleId = $request->session()->get('admin_role_id');
        $role_nm = $request->session()->get('admin_role_nm'); // e.g., 'Super-Admin', 'Editor', 'Viewer'


        $currentRoute = Route::currentRouteName();


        $permissionMap = [
            // 'admin.home' => '',
            // 'admin.add-purchase-return' => '',
            // 'adminadmin.add-stock' => '',
            'admin.category' => ['Category-Add', 'Category-Edit', 'Category-Delete'],
            'admin.sub-category' => ['Sub-Category-Add', 'Sub-Category-Edit', 'Sub-Category-Delete'],
            'admin.vender' => ['Vender-Add', 'Vender-Edit', 'Vender-Delete'],
            'admin.size' => ['Size-Add', 'Size-Edit', 'Size-Delete'],
            'admin.color' => ['Color-Add', 'Color-Edit', 'Color-Delete'],
            'admin.coupon-code' => ['Coupon-Code-Add', 'Coupon-Code-Edit', 'Coupon-Code-Delete'],
            'admin.market-place' => ['Market-Place-Add', 'Market-Place-Edit', 'Market-Place-Delete'],
            'admin.stock-purchases' => ['Purchase-Stock-Add', 'Purchase-Stock-Edit', 'Purchase-Stock-Delete'],
            'admin.stock' => ['Manage-Stock-Published', 'Manage-Stock-Draft', 'Manage-Stock-Market-Place'],
            'admin.published-stock' => 'Manage-Stock-Published',
            'admin.sell-product-market-place' => 'Manage-Stock-Market-Place',
            'admin.manage-order' => 'Manage-Order-View-Order',
            'admin.view-order' => 'Manage-Order-View-Order',
            'admin.purchase-return' => ['Purchase-Return-Add', 'Purchase-Return-View-Return', 'Purchase-Return-Update'],
            'admin.add-purchase-return' => 'Purchase-Return-Add',
            'admin.sales-return' => 'Sales-Return-Return-View',
            'admin.sales-replacement' =>  'Sales-Return-Replacement-View',
            'admin.view-return' => 'Sales-Return-Return-View',
            'admin.view-replacement' => 'Sales-Return-Replacement-View',
            'admin.manage-customer' => ['Customer-View-Profile', 'Customer-Delete'],
            'admin.customer-profile' => 'Customer-View-Profile',
            'admin.cancellation-requests' => 'Cancellation-Request-View-Order',
            'admin.view-cancel' => 'Cancellation-Request-View-Order',
            'admin.payment-history' => 'Payment-History-View-Order',
            'admin.market-place-sell-product-list' => 'Market-Place-Order-Update',
            'admin.notification' => 'Notification-Send',
            'admin.staff-list' => ['Staff-Add', 'Staff-Edit', 'Staff-Delete'],
            'admin.add-staff' => 'Staff-Add',
            'admin.role' => ['Role-Add', 'Role-Edit', 'Role-Delete'],
            'admin.add-role' => 'Role-Add',
            'admin.edit-role' => 'Role-Edit',
            'admin.banner' => 'Website-Manage-Banner',
            'admin.blog' => 'Website-Manage-Blog',
            'admin.impact' => 'Website-Manage-Impact',
            'admin.testimonial' => 'Website-Manage-Testimonials',
            'admin.website-setting' => 'Website-Manage-Website-Setting',
            'admin.seo-page' => 'Website-Manage-Page-SEO',
            'admin.about' => 'Website-Manage-About',
        ];

        
        $mappedPermission = $permissionMap[$currentRoute] ?? null;

        
        if ($role_nm === 'Super-Admin' || $mappedPermission === null) {
            return $next($request); // Allow the request to proceed.
        }

        
        $permissionString = tbl_role_permission::where('id', $roleId)->value('permission_nm');

        
        if (empty($permissionString)) {
            return redirect('/admin/not-authorized')->with('error', 'Access denied: No permissions assigned to your role.');
        }

       
        $permissions = explode(',', $permissionString);

        
        $permissions = array_map('trim', $permissions);

       
        if (is_array($mappedPermission)) {
            $hasRequiredPermission = false;
            foreach ($mappedPermission as $requiredPerm) {
                if (in_array($requiredPerm, $permissions)) {
                    $hasRequiredPermission = true;
                    break; // Found at least one required permission, so access is granted.
                }
            }
            if (!$hasRequiredPermission) {
                return redirect('/admin/not-authorized')->with('error', 'Access denied for this module.');
            }
        } else { // It's a single string permission
            if (!in_array($mappedPermission, $permissions)) {
                // If the required permission is not found, deny access.
                return redirect('/admin/not-authorized')->with('error', 'Access denied for this module.');
            }
        }

       
        return $next($request);
    }
}
