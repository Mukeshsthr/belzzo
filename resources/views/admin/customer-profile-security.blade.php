        @extends('admin.include.layout')
        @section('admin-content')
            <script>
            page_active_id = "Manage-Customer";
        </script>
            <div class="container-xxl flex-grow-1 container-p-y">
                <div
                    class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
                    <div class="mb-2 mb-sm-0">
                        <h4 class="mb-1">Customer ID #634759</h4>
                        <p class="mb-0">Registration Date - Aug 17, 2020, 5:48</p>
                    </div>
                    <button type="button" class="btn btn-label-danger delete-customer">Deactive Account</button>
                </div>

                <div class="row">
                    <!-- Customer-detail Sidebar -->
                    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
                        <!-- Customer-detail Card -->
                        @include('admin.include.customer-profile-info')
                        <!-- /Customer-detail Card -->
                    </div>
                    <!--/ Customer Sidebar -->

                    <!-- Customer Content -->
                    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
                        <!-- Customer Pills -->
                        <div class="nav-align-top">
                            <ul class="nav nav-pills flex-column flex-md-row mb-6">
                                <li class="nav-item">
                                    <a class="nav-link " href="{{ config('app.url') }}admin/customer-profile"><i
                                            class="bx bx-user bx-sm me-1_5"></i>Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" href="{{ config('app.url') }}admin/customer-profile-security"><i
                                            class="bx bx-lock bx-sm me-1_5"></i>Security</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ config('app.url') }}admin/customer-profile-billing-address"><i
                                            class="bx bx-map bx-sm me-1_5"></i>Address & Billing</a>
                                </li>
                            </ul>
                        </div>
                        <!--/ Customer Pills -->
                        <!-- Change Password -->
                        <div class="card mb-6">
                            <h5 class="card-header">Change Password</h5>
                            <div class="card-body">
                                <form id="formChangePassword" method="GET" onsubmit="return false">
                                    <div class="alert alert-warning alert-dismissible py-3" role="alert">
                                        <h5 class="alert-heading mb-1">Ensure that these requirements are met</h5>
                                        <span>Minimum 8 characters long, uppercase & symbol</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="row gy-4 gx-6">
                                        <div class="col-12 col-sm-6 form-password-toggle">
                                            <label class="form-label" for="newPassword">Password</label>
                                            <div class="input-group input-group-merge">
                                                <input class="form-control" type="password" id="newPassword"
                                                    name="newPassword"
                                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                                <span class="input-group-text cursor-pointer"><i
                                                        class="bx bx-hide"></i></span>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 form-password-toggle">
                                            <label class="form-label" for="confirmPassword">Confirm Password</label>
                                            <div class="input-group input-group-merge">
                                                <input class="form-control" type="password" name="confirmPassword"
                                                    id="confirmPassword"
                                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                                <span class="input-group-text cursor-pointer"><i
                                                        class="bx bx-hide"></i></span>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="submit" class="btn btn-primary me-2">Change Password</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--/ Change Password -->

                    </div>
                    <!--/ Customer Content -->
                </div>

                <!-- /Modal -->
            </div>
        @endsection
