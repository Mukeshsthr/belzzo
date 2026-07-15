     @extends('admin.include.layout')
     @section('admin-content')
         <script>
             page_active_id = "Manage-Customer";
         </script>
         <div class="container-xxl flex-grow-1 container-p-y">
             <div
                 class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between mb-6 text-center text-sm-start gap-2">
                 <div class="mb-2 mb-sm-0">
                     <h4 class="mb-1">Customer ID #{{ $UserData->user_common_id }}</h4>
                     <p class="mb-0">Registration Date -
                         {{ \Carbon\Carbon::parse($UserData->register_date)->format('M d, Y') }}</p>
                 </div>
                 @if ($UserData->active_sts == 1)
                     <button type="button" class="btn btn-label-danger delete-customer"
                         onclick="AccountActiveDeactive(0)">Deactive Account</button>
                 @else
                     <button type="button" class="btn btn-label-success delete-customer"
                         onclick="AccountActiveDeactive(1)">Active Account</button>
                 @endif

                 <input type="hidden" id="user_id" name="user_id" value="{{ $UserData->user_id }}">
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
                                 <a class="nav-link active"
                                     href="{{ \App\Support\AdminOrderUrl::customerProfile($UserData->user_id) }}"><i
                                         class="bx bx-user bx-sm me-1_5"></i>Profile</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link"
                                     href="{{ \App\Support\AdminOrderUrl::customerOrders($UserData->user_id) }}"><i
                                         class="bx bx-package bx-sm me-1_5"></i>All Orders</a>
                             </li>
                             <li class="nav-item">
                                 <a class="nav-link"
                                     href="{{ \App\Support\AdminOrderUrl::customerBillingAddress($UserData->user_id) }}"><i
                                         class="bx bx-map bx-sm me-1_5"></i>Address & Billing</a>
                             </li>
                         </ul>
                     </div>
                     <!--/ Customer Pills -->

                     <!-- / Customer cards -->
                     <div class="row text-nowrap">
                         <div class="col-md-4 mb-6">
                             <div class="card h-100">
                                 <div class="card-body p-3">
                                     <a
                                         href="{{ \App\Support\AdminOrderUrl::customerOrders($UserData->user_id) }}">
                                         <div class="d-flex align-items-center mb-2">
                                             <div class="avatar me-2">
                                                 <div class=" avatar-initial rounded bg-label-primary ">
                                                     <i class="bx bx-package bx-lg"></i>
                                                 </div>
                                             </div>

                                             <h5 class="card-title mb-0">Total Order</h5>
                                         </div>
                                         <div class="d-flex align-items-baseline gap-1">
                                             <h3 class="text-primary mb-0"><b>{{ $OrderDataCount->TotalOrder }}</b></h3>
                                         </div>
                                     </a>
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-4 mb-6">
                             <div class="card">
                                 <div class="card-body p-3">
                                     <a
                                         href="{{ \App\Support\AdminOrderUrl::customerOrders($UserData->user_id) }}">
                                         <div class="d-flex align-items-center mb-2">
                                             <div class="avatar me-2">
                                                 <div class=" avatar-initial rounded bg-label-success ">
                                                     <i class="bx bx-check-shield bx-lg"></i>
                                                 </div>
                                             </div>

                                             <h5 class="card-title mb-0">Complete Order</h5>
                                         </div>
                                         <div class="d-flex align-items-baseline gap-1">
                                             <h3 class="text-primary mb-0"><b>{{ $OrderDataCount->CompleteOrder }}</b></h3>
                                         </div>
                                     </a>
                                 </div>
                             </div>
                         </div>
                         <div class="col-md-4 mb-6">
                             <div class="card">
                                 <div class="card-body p-3">
                                     <a
                                         href="{{ \App\Support\AdminOrderUrl::customerOrders($UserData->user_id) }}">
                                         <div class="d-flex align-items-center mb-2">
                                             <div class="avatar me-2">
                                                 <div class="avatar-initial rounded bg-label-warning ">
                                                     <i class="bx bx-loader bx-lg"></i>
                                                 </div>
                                             </div>
                                             <h5 class="card-title mb-0">Processing Order</h5>
                                         </div>
                                         <div class="d-flex align-items-baseline gap-1">
                                             <h3 class="text-primary mb-0"><b>{{ $OrderDataCount->ProccessingOrder }}</b>
                                             </h3>
                                         </div>
                                     </a>
                                 </div>
                             </div>
                         </div>
                     </div>

                     <!-- / customer cards -->

                     <!-- Invoice table -->
                     <h5 style="font-weight: 600;">Processing Orders</h5>
                     <div class="card mb-6">
                         <div class="table-responsive mb-4">
                             <table id="processingOrdersDataTable" class="table border-top">
                                 <thead>
                                     <tr>
                                         <th>Order ID</th>
                                         <th>Date</th>
                                         <th>Status</th>
                                         <th>Amount</th>
                                         <th>View</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     @foreach ($ProccessingOrderData as $row)
                                         <tr>
                                             <td>{{ $row->order_no }}</td>
                                             <td>{{ $row->order_date }}</td>
                                             <td>
                                                 @if ($row->complete_status == 0)
                                                     <span class="badge bg-warning">Pending</span>
                                                 @endif
                                                 <span class="badge bg-info">{{ $row->step_name }}</span>
                                             </td>

                                             <td>₹ {{ $row->final_amount }}</td>
                                             <td>
                                                 <a href="{{ \App\Support\AdminOrderUrl::viewOrder((int) $row->order_id, (int) $row->order_status) }}"
                                                     class="btn btn-sm rounded-pill btn-icon btn-secondary"><span
                                                         class="tf-icons bx bx-show bx-18px"></span></a>
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>
                                 <!-- Pending, Shipped, Delivered, Cancelled -->
                             </table>
                         </div>
                     </div>
                     <!-- /Invoice table -->
                 </div>
                 <!--/ Customer Content -->
             </div>

             <!-- Modal -->
             <!-- Edit User Modal -->
             <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
                 <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                     <div class="modal-content">
                         <div class="modal-body">
                             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                             <div class="text-center mb-6">
                                 <h4 class="mb-2">Edit User Information</h4>
                                 <p>Updating user details will receive a privacy audit.</p>
                             </div>
                             <form class="row g-6" method="POST">
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserFirstName">First Name</label>
                                     <input type="text" id="modalEditUserFirstName" name="modalEditUserFirstName"
                                         class="form-control" placeholder="John" value="John" />
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserLastName">Last Name</label>
                                     <input type="text" id="modalEditUserLastName" name="modalEditUserLastName"
                                         class="form-control" placeholder="Doe" value="Doe" />
                                 </div>
                                 <div class="col-12">
                                     <label class="form-label" for="modalEditUserName">Username</label>
                                     <input type="text" id="modalEditUserName" name="modalEditUserName"
                                         class="form-control" placeholder="johndoe007" value="johndoe007" />
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserEmail">Email</label>
                                     <input type="text" id="modalEditUserEmail" name="modalEditUserEmail"
                                         class="form-control" placeholder="example@domain.com"
                                         value="example@domain.com" />
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserStatus">Status</label>
                                     <select id="modalEditUserStatus" name="modalEditUserStatus"
                                         class="select2 form-select" aria-label="Default select example">
                                         <option selected>Status</option>
                                         <option value="1">Active</option>
                                         <option value="2">Inactive</option>
                                         <option value="3">Suspended</option>
                                     </select>
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditTaxID">Tax ID</label>
                                     <input type="text" id="modalEditTaxID" name="modalEditTaxID"
                                         class="form-control modal-edit-tax-id" placeholder="123 456 7890"
                                         value="123 456 7890" />
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserPhone">Phone Number</label>
                                     <div class="input-group">
                                         <span class="input-group-text">US (+1)</span>
                                         <input type="text" id="modalEditUserPhone" name="modalEditUserPhone"
                                             class="form-control phone-number-mask" placeholder="202 555 0111"
                                             value="202 555 0111" />
                                     </div>
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserLanguage">Language</label>
                                     <select id="modalEditUserLanguage" name="modalEditUserLanguage"
                                         class="select2 form-select" multiple>
                                         <option value="">Select</option>
                                         <option value="english" selected>English</option>
                                         <option value="spanish">Spanish</option>
                                         <option value="french">French</option>
                                         <option value="german">German</option>
                                         <option value="dutch">Dutch</option>
                                         <option value="hebrew">Hebrew</option>
                                         <option value="sanskrit">Sanskrit</option>
                                         <option value="hindi">Hindi</option>
                                     </select>
                                 </div>
                                 <div class="col-12 col-md-6">
                                     <label class="form-label" for="modalEditUserCountry">Country</label>
                                     <select id="modalEditUserCountry" name="modalEditUserCountry"
                                         class="select2 form-select" data-allow-clear="true">
                                         <option value="">Select</option>
                                         <option value="Australia">Australia</option>
                                         <option value="Bangladesh">Bangladesh</option>
                                         <option value="Belarus">Belarus</option>
                                         <option value="Brazil">Brazil</option>
                                         <option value="Canada">Canada</option>
                                         <option value="China">China</option>
                                         <option value="France">France</option>
                                         <option value="Germany">Germany</option>
                                         <option value="India" selected>India</option>
                                         <option value="Indonesia">Indonesia</option>
                                         <option value="Israel">Israel</option>
                                         <option value="Italy">Italy</option>
                                         <option value="Japan">Japan</option>
                                         <option value="Korea">Korea, Republic of</option>
                                         <option value="Mexico">Mexico</option>
                                         <option value="Philippines">Philippines</option>
                                         <option value="Russia">Russian Federation</option>
                                         <option value="South Africa">South Africa</option>
                                         <option value="Thailand">Thailand</option>
                                         <option value="Turkey">Turkey</option>
                                         <option value="Ukraine">Ukraine</option>
                                         <option value="United Arab Emirates">United Arab Emirates</option>
                                         <option value="United Kingdom">United Kingdom</option>
                                         <option value="United States">United States</option>
                                     </select>
                                 </div>
                                 <div class="col-12">
                                     <div class="form-check form-switch my-2 ms-2">
                                         <input type="checkbox" class="form-check-input" id="editBillingAddress"
                                             checked />
                                         <label for="editBillingAddress" class="switch-label">Use as a billing
                                             address?</label>
                                     </div>
                                 </div>
                                 <div class="col-12 text-center">
                                     <button type="submit" class="btn btn-primary me-3">Submit</button>
                                     <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                         aria-label="Close">
                                         Cancel
                                     </button>
                                 </div>
                             </form>
                         </div>
                     </div>
                 </div>
             </div>
             <!--/ Edit User Modal -->

             <!-- Add New Credit Card Modal -->
             <div class="modal fade" id="upgradePlanModal" tabindex="-1" aria-hidden="true">
                 <div class="modal-dialog modal-dialog-centered modal-simple modal-upgrade-plan">
                     <div class="modal-content">
                         <div class="modal-body">
                             <button type="button" class="btn-close" data-bs-dismiss="modal"
                                 aria-label="Close"></button>
                             <div class="text-center mb-6">
                                 <h4 class="mb-2">Upgrade Plan</h4>
                                 <p>Choose the best plan for user.</p>
                             </div>
                             <form id="upgradePlanForm" class="row g-4" onsubmit="return false">
                                 <div class="col-sm-9">
                                     <label class="form-label" for="choosePlan">Choose Plan</label>
                                     <select id="choosePlan" name="choosePlan" class="form-select"
                                         aria-label="Choose Plan">
                                         <option selected>Choose Plan</option>
                                         <option value="standard">Standard - $99/month</option>
                                         <option value="exclusive">Exclusive - $249/month</option>
                                         <option value="Enterprise">Enterprise - $499/month</option>
                                     </select>
                                 </div>
                                 <div class="col-sm-3 d-flex align-items-end">
                                     <button type="submit" class="btn btn-primary">Upgrade</button>
                                 </div>
                             </form>
                         </div>
                         <hr class="mx-5 my-2" />
                         <div class="modal-body">
                             <p class="mb-0">User current plan is standard plan</p>
                             <div class="d-flex justify-content-between align-items-center flex-wrap">
                                 <div class="d-flex justify-content-center me-2 mt-1">
                                     <sup class="h6 pricing-currency pt-1 mt-2 mb-0 me-1 text-primary fw-normal">$</sup>
                                     <h1 class="mb-0 text-primary">99</h1>
                                     <sub class="pricing-duration mt-auto mb-5 pb-1 small text-body">/month</sub>
                                 </div>
                                 <button class="btn btn-label-danger cancel-subscription">Cancel Subscription</button>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
             <!--/ Add New Credit Card Modal -->

             <!-- /Modal -->
         </div>
     @endsection
