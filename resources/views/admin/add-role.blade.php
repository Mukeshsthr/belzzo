@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Role";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->

        @if ($flag == 'Edit-Role')
            <input type="hidden" id="roleScreenFlag" name="roleScreenFlag" value="{{ $flag }}">
            <input type="hidden" id="row_id" name="row_id" value="{{ $id }}">
        @else
            <input type="hidden" id="roleScreenFlag" name="roleScreenFlag" value="{{ $flag }}">
        @endif
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Add New Role</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <a href="{{ config('app.url') }}admin/role" class="btn btn-sm btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <form id="addRoleForm" class="row g-6" onsubmit="return false">
                    <div class="col-12">
                        <label class="form-label" for="RoleName">Role Name</label>
                        <input type="text" id="RoleName" name="RoleName" class="form-control"
                            placeholder="Enter a role name" tabindex="-1" />
                    </div>
                    <div class="col-12">
                        <h5 class="mb-6">Role Permissions</h5>
                        <!-- Permission table -->
                        <div class="table-responsive">
                            <table class="table table-flush-spacing mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">
                                            Administrator Access
                                            <i class="bx bx-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                                title="Allows a full access to the system"></i>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input " type="checkbox" id="selectAll" />
                                                    <label class="form-check-label" for="selectAll"> Select All </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Dashboard</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Dashboard-Stock-Management" id="StockManagement" />
                                                    <label class="form-check-label" for="StockManagement"> Stock
                                                        Management </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Dashboard-Order-Management" id="OrderManagement" />
                                                    <label class="form-check-label" for="OrderManagement"> Order
                                                        Management
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Category Master</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Category-Add" id="CategoryAdd" />
                                                    <label class="form-check-label" for="CategoryAdd"> Add
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Category-Edit" id="CategoryEdit" />
                                                    <label class="form-check-label" for="CategoryEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Category-Delete" id="CategoryDelete" />
                                                    <label class="form-check-label" for="CategoryDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Sub Category Master</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        id="dispManagementRead" value="Sub-Category-Add"
                                                        id="SubCategoryAdd" />
                                                    <label class="form-check-label" for="SubCategoryAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Sub-Category-Edit" id="SubCategoryEdit" />
                                                    <label class="form-check-label" for="SubCategoryEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Sub-Category-Delete" id="SubCategoryDelete" />
                                                    <label class="form-check-label" for="SubCategoryDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Size Master</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Size-Add" id="SizeMasterAdd" />
                                                    <label class="form-check-label" for="SizeMasterAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Size-Edit" id="SizeMasterEdit" />
                                                    <label class="form-check-label" for="SizeMasterEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Size-Delete" id="SizeMasterDelete" />
                                                    <label class="form-check-label" for="SizeMasterDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Color</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Color-Add" id="ColorMasterAdd" />
                                                    <label class="form-check-label" for="ColorMasterAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Color-Edit" id="ColorMasterEdit" />
                                                    <label class="form-check-label" for="ColorMasterEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Color-Delete" id="ColorMasterDelete" />
                                                    <label class="form-check-label" for="ColorMasterDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Coupon Code Master</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Coupon-Code-Add" id="CouponCodeMasterAdd" />
                                                    <label class="form-check-label" for="CouponCodeMasterAdd"> Add
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Coupon-Code-Edit" id="CouponCodeMasterEdit" />
                                                    <label class="form-check-label" for="CouponCodeMasterEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Coupon-Code-Delete" id="CouponCodeMasterDelete" />
                                                    <label class="form-check-label" for="CouponCodeMasterDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Market Place Master</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Market-Place-Add" id="MarketPlaceMasterAdd" />
                                                    <label class="form-check-label" for="MarketPlaceMasterAdd"> Add
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Market-Place-Edit" id="MarketPlaceMasterEdit" />
                                                    <label class="form-check-label" for="MarketPlaceMasterEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Market-Place-Delete" id="MarketPlaceMasterDelete" />
                                                    <label class="form-check-label" for="MarketPlaceMasterDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Vender</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Vender-Add" id="VenderAdd" />
                                                    <label class="form-check-label" for="VenderAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Vender-Edit" id="VenderEdit" />
                                                    <label class="form-check-label" for="VenderEdit"> Edit </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Vender-Delete" id="VenderDelete" />
                                                    <label class="form-check-label" for="VenderDelete"> Delete </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Purchase Stock</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Purchase-Stock-Add" id="PurchaseStockAdd" />
                                                    <label class="form-check-label" for="PurchaseStockAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Purchase-Stock-Edit" id="PurchaseStockEdit" />
                                                    <label class="form-check-label" for="PurchaseStockEdit"> Edit </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Purchase-Stock-Delete" id="PurchaseStockDelete" />
                                                    <label class="form-check-label" for="PurchaseStockDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Manage Stock</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Manage-Stock-Published" id="ManageStockPublished" />
                                                    <label class="form-check-label" for="ManageStockPublished"> Published
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Manage-Stock-Draft" id="ManageStockDraft" />
                                                    <label class="form-check-label" for="ManageStockDraft"> Draft </label>
                                                </div>
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Manage-Stock-Market-Place"
                                                        id="ManageStockSellOnMarketPlace" />
                                                    <label class="form-check-label" for="ManageStockSellOnMarketPlace">
                                                        Sell On Market
                                                        Place </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Manage Order</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Manage-Order-View-Order" id="ManageOrderViewOrder" />
                                                    <label class="form-check-label" for="ManageOrderViewOrder"> View Order
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Manage-Order-Delete" id="ManageOrderDelete" />
                                                    <label class="form-check-label" for="ManageOrderDelete"> Delete
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Purchase Return</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Purchase-Return-Add" id="PurchaseReturnAdd" />
                                                    <label class="form-check-label" for="PurchaseReturnAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Purchase-Return-View-Return"
                                                        id="PurchaseReturnViewReturn" />
                                                    <label class="form-check-label" for="PurchaseReturnViewReturn"> View
                                                        Return
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Purchase-Return-Update" id="PurchaseReturnUpdate" />
                                                    <label class="form-check-label" for="PurchaseReturnUpdate"> Update
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Sales Return</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Sales-Return-Return-View" id="SalesReturnReturnView" />
                                                    <label class="form-check-label" for="SalesReturnReturnView"> Return
                                                        View
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Sales-Return-Replacement-View"
                                                        id="SalesReturnReplacementView" />
                                                    <label class="form-check-label" for="SalesReturnReplacementView">
                                                        Replacement View
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Customer</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Customer-View-Profile" id="CustomerViewProfile" />
                                                    <label class="form-check-label" for="CustomerViewProfile"> View
                                                        Profile
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Customer-Delete" id="CustomerDelete" />
                                                    <label class="form-check-label" for="CustomerDelete">Delete</label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Cancellation Request</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Cancellation-Request-View-Order"
                                                        id="CancellationRequestViewOrder" />
                                                    <label class="form-check-label" for="CancellationRequestViewOrder">
                                                        View Order </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Payment History</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Payment-History-View-Order" id="PaymentHistoryViewOrder" />
                                                    <label class="form-check-label" for="PaymentHistoryViewOrder"> View
                                                        Order </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Manage Market Place Order</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Market-Place-Order-Update"
                                                        id="ManageMarketPlaceOrderUpdate" />
                                                    <label class="form-check-label" for="ManageMarketPlaceOrderUpdate">
                                                        Update </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Notification</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Notification-Send" id="NotificationSend" />
                                                    <label class="form-check-label" for="NotificationSend"> Send </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Staff</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Staff-Add" id="StaffAdd" />
                                                    <label class="form-check-label" for="StaffAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Staff-Edit" id="StaffEdit" />
                                                    <label class="form-check-label" for="StaffEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Staff-Delete" id="StaffDelete" />
                                                    <label class="form-check-label" for="StaffDelete"> Delete </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Role</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Role-Add" id="RoleAdd" />
                                                    <label class="form-check-label" for="RoleAdd"> Add </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Role-Edit" id="RoleEdit" />
                                                    <label class="form-check-label" for="RoleEdit"> Edit
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Role-Delete" id="RoleDelete" />
                                                    <label class="form-check-label" for="RoleDelete"> Delete </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-nowrap fw-medium text-heading">Website Manage</td>
                                        <td>
                                            <div class="d-flex justify-content-end">
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-Banner" id="WebsiteManageBanner" />
                                                    <label class="form-check-label" for="WebsiteManageBanner"> Banner
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-About" id="WebsiteManageAbout" />
                                                    <label class="form-check-label" for="WebsiteManageAbout"> About
                                                    </label>
                                                </div>
                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-Blog" id="WebsiteManageBlog" />
                                                    <label class="form-check-label" for="WebsiteManageBlog"> Blog </label>
                                                </div>

                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-Impact" id="WebsiteManageImpact" />
                                                    <label class="form-check-label" for="WebsiteManageImpact"> Impact </label>
                                                </div>

                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-Testimonials"
                                                        id="WebsiteManageTestimonials" />
                                                    <label class="form-check-label" for="WebsiteManageTestimonials">
                                                        Testimonials
                                                    </label>
                                                </div>

                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-Website-Setting"
                                                        id="WebsiteManageWebsiteSetting" />
                                                    <label class="form-check-label" for="WebsiteManageWebsiteSetting">
                                                        Website Setting
                                                    </label>
                                                </div>

                                                <div class="form-check mb-0 me-4 me-lg-12">
                                                    <input class="form-check-input permission" type="checkbox"
                                                        value="Website-Manage-Page-SEO" id="WebsiteManagePageSEO" />
                                                    <label class="form-check-label" for="WebsiteManagePageSEO"> Page SEO
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Permission table -->
                    </div>
                    <div class="col-12 text-center">
                        @if ($flag == 'Edit-Role')
                            <button type="button" onclick="UpdateRole()" class="btn btn-primary me-3">Update</button>
                        @else
                            <button type="button" onclick="SubmitRole()" class="btn btn-primary me-3">Add</button>
                        @endif

                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- / Content -->


    <script>
        function UpdateRole() {
            let checkboxes = document.querySelectorAll(".permission:checked");
            var role_nm = document.getElementById("RoleName");
            if (role_nm.value.trim().length < 1) {
                toastr.warning('Please Enter Role Name!', 'Warning');
                role_nm.focus();
                role_nm.style.borderColor = "#FF0000"
                return false;
            } else {
                // Extract values of checked checkboxes
                let selectedValues = [];
                checkboxes.forEach((checkbox) => {
                    selectedValues.push(checkbox.value);
                });


                var row_id = document.getElementById("row_id").value;


                var data = {
                    'role_nm': role_nm.value,
                    'data': selectedValues,
                    'flag': "U",
                    'row_id': row_id
                }


                 loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'role-permission-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                       loaderHide()
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            setInterval(function() {
                                window.location.replace(base_url + "role");
                            }, 500);
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    }
                });
                return false;
            }
        }


        function SubmitRole() {
            let checkboxes = document.querySelectorAll(".permission:checked");
            var role_nm = document.getElementById("RoleName");

            if (role_nm.value.trim().length < 1) {
                toastr.warning('Please Enter Role Name!', 'Warning');
                role_nm.focus();
                role_nm.style.borderColor = "#FF0000"
                return false;
            } else {
                // Extract values of checked checkboxes
                let selectedValues = [];
                checkboxes.forEach((checkbox) => {
                    selectedValues.push(checkbox.value);
                });


                var data = {
                    'role_nm': role_nm.value,
                    'data': selectedValues,
                    'flag': "A"
                }


                 loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'role-permission-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
              loaderHide()
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            setInterval(function() {
                                window.location.replace(base_url + "role");
                            }, 500);
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    }
                });
                return false;
            }
        }


        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('input.form-check-input:not(#selectAll)');

            selectAll.addEventListener('change', function() {
                checkboxes.forEach(function(checkbox) {
                    checkbox.checked = selectAll.checked;
                });
            });
        });
    </script>
@endsection
