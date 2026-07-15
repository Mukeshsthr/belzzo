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
                                    <a class="nav-link "
                                        href="{{ \App\Support\AdminOrderUrl::customerProfile($UserData->user_id) }}"><i
                                            class="bx bx-user bx-sm me-1_5"></i>Profile</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link "
                                        href="{{ \App\Support\AdminOrderUrl::customerOrders($UserData->user_id) }}"><i
                                            class="bx bx-package bx-sm me-1_5"></i>All Orders</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        href="{{ \App\Support\AdminOrderUrl::customerBillingAddress($UserData->user_id) }}"><i
                                            class="bx bx-map bx-sm me-1_5"></i>Address & Billing</a>
                                </li>
                            </ul>
                        </div>
                        <!--/ Customer Pills -->

                        <!-- Address accordion -->

                        <div class="card card-action mb-6">
                            <div class="card-header align-items-center py-6">
                                <h5 class="card-action-title mb-0">Shipping Address</h5>
                                {{-- <div class="card-action-element">
                                    <button class="btn btn-sm btn-label-primary" type="button" data-bs-toggle="modal"
                                        data-bs-target="#addNewAddress">
                                        Add Shipping Address
                                    </button>
                                </div> --}}
                            </div>
                            <div class="card-body">
                                <div class="accordion accordion-flush accordion-arrow-left"
                                    id="ecommerceBillingAccordionAddress">
                                    @php
                                        $i = 1;
                                    @endphp
                                    @if (!empty($ShippingAddressData) && count($ShippingAddressData) > 0)
                                        @foreach ($ShippingAddressData as $row)
                                            <div class="accordion-item border-bottom">
                                                <div class="accordion-header d-flex justify-content-between align-items-center flex-wrap flex-sm-nowrap"
                                                    id="headingAddress{{ $i }}">
                                                    <a class="accordion-button collapsed" data-bs-toggle="collapse"
                                                        data-bs-target="#ecommerceshippingAddressHome{{ $i }}"
                                                        aria-expanded="false"
                                                        aria-controls="ecommerceshippingAddressHome{{ $i }}"
                                                        role="button">
                                                        <span>
                                                            <span class="d-flex gap-2 align-items-baseline">
                                                                <span
                                                                    class="h6 mb-1">{{ $row->first_name . ' ' . $row->last_name }}</span>
                                                            </span>
                                                        </span>
                                                    </a>
                                                    {{-- <div class="d-flex gap-4 p-6 p-sm-0 pt-0 ms-1 ms-sm-0">
                                                        <a href="javascript:void(0);"
                                                            onclick="EditBillingAddress({{ $row->address_id }})">
                                                            <i class="bx bx-edit text-body bx-md"></i>
                                                        </a>
                                                        <a href="javascript:void(0);"
                                                            onclick="DeleteBillingAddress({{ $row->address_id }})">
                                                            <i class="bx bx-trash text-body bx-md"></i>
                                                        </a>
                                                    </div> --}}
                                                </div>
                                                <div id="ecommerceshippingAddressHome{{ $i }}"
                                                    class="accordion-collapse collapse"
                                                    data-bs-parent="#ecommerceBillingAccordionAddress">
                                                    <div class="accordion-body ps-8 ms-1_5">
                                                        <h6 class="mb-1">{{ $row->name }}</h6>
                                                        <p class="mb-1">{{ $row->street_address_1 }}</p>
                                                        <p class="mb-1">{{ $row->street_address_2 }}</p>
                                                        <p class="mb-1">{{ $row->city }}, {{ $row->state }}
                                                            {{ $row->zip }}</p>
                                                        <p class="mb-1">{{ $row->country }}</p>
                                                        <p class="mb-1">{{ $row->phone_no }}</p>
                                                        <p class="mb-1">{{ $row->email_address }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @php $i++; @endphp
                                        @endforeach
                                    @else
                                        <div class="text-center text-muted py-4">
                                            <i class="bx bx-map-pin bx-lg d-block mb-2"></i>
                                            <strong>No Shipping address found.</strong>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                        <!-- Address accordion -->
                        <div class="card card-action mb-6">
                            <div class="card-header align-items-center py-6">
                                <h5 class="card-action-title mb-0">Billing Address</h5>
                                {{-- <div class="card-action-element">
                                    <button class="btn btn-sm btn-label-primary" type="button" data-bs-toggle="modal"
                                        data-bs-target="#addBillingAddress">
                                        Add Billing Address
                                    </button>
                                </div> --}}
                            </div>
                            <div class="card-body">
                                <div class="accordion accordion-flush accordion-arrow-left"
                                    id="ecommerceBillingAccordionAddress">
                                    @php
                                        $j = 1;
                                    @endphp
                                    @if (!empty($BillingAddressData) && count($BillingAddressData) > 0)
                                        @foreach ($BillingAddressData as $row)
                                            <div class="accordion-item border-bottom">
                                                <div class="accordion-header d-flex justify-content-between align-items-center flex-wrap flex-sm-nowrap"
                                                    id="headingAddress{{ $j }}">
                                                    <a class="accordion-button collapsed" data-bs-toggle="collapse"
                                                        data-bs-target="#ecommerceBillingAddressHome{{ $j }}"
                                                        aria-expanded="false"
                                                        aria-controls="ecommerceBillingAddressHome{{ $j }}"
                                                        role="button">
                                                        <span>
                                                            <span class="d-flex gap-2 align-items-baseline">
                                                                <span
                                                                    class="h6 mb-1">{{ $row->first_name . ' ' . $row->last_name }}</span>
                                                            </span>
                                                        </span>
                                                    </a>
                                                    {{-- <div class="d-flex gap-4 p-6 p-sm-0 pt-0 ms-1 ms-sm-0">
                                                        <a href="javascript:void(0);"
                                                            onclick="EditBillingAddress({{ $row->address_id }})">
                                                            <i class="bx bx-edit text-body bx-md"></i>
                                                        </a>
                                                        <a href="javascript:void(0);"
                                                            onclick="DeleteBillingAddress({{ $row->address_id }})">
                                                            <i class="bx bx-trash text-body bx-md"></i>
                                                        </a>
                                                    </div> --}}
                                                </div>
                                                <div id="ecommerceBillingAddressHome{{ $j }}"
                                                    class="accordion-collapse collapse"
                                                    data-bs-parent="#ecommerceBillingAccordionAddress">
                                                    <div class="accordion-body ps-8 ms-1_5">
                                                        <h6 class="mb-1">{{ $row->name }}</h6>
                                                        <p class="mb-1">{{ $row->street_address_1 }}</p>
                                                        <p class="mb-1">{{ $row->street_address_2 }}</p>
                                                        <p class="mb-1">{{ $row->city }}, {{ $row->state }}
                                                            {{ $row->zip }}</p>
                                                        <p class="mb-1">{{ $row->country }}</p>
                                                        <p class="mb-1">{{ $row->phone_no }}</p>
                                                        <p class="mb-1">{{ $row->email_address }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @php $j++; @endphp
                                        @endforeach
                                    @else
                                        <div class="text-center text-muted py-4">
                                            <i class="bx bx-map-pin bx-lg d-block mb-2"></i>
                                            <strong>No Billing address found.</strong>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ Customer Content -->
                </div>



                <!--/ Add New Credit Card Modal -->

                <!-- Add New Address Modal -->
                <div class="modal fade" id="addNewAddress" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                                <div class="text-center mb-6">
                                    <h4 class="address-title mb-2">Add New Address</h4>
                                    <p class="address-subtitle">Add new address for express delivery</p>
                                </div>
                                <form id="addNewAddressForm" class="row g-4" onsubmit="return false">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="modalAddressFirstName">First Name</label>
                                        <input type="text" id="modalAddressFirstName" name="modalAddressFirstName"
                                            class="form-control" placeholder="Enter First Name" />
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="modalAddressLastName">Last Name</label>
                                        <input type="text" id="modalAddressLastName" name="modalAddressLastName"
                                            class="form-control" placeholder="Enter Last Name" />
                                    </div>

                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressLastName">Company name
                                            (optional)</label>
                                        <input type="text" id="modalAddressLastName" name="modalAddressLastName"
                                            class="form-control" placeholder="Enter Company Name" />
                                    </div>

                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressLastName">Street address</label>
                                        <input type="text" id="" name="" class="form-control"
                                            placeholder="House number and street name" />

                                        <input type="text" id="" name="" class="form-control mt-3"
                                            placeholder="Apartment, suite, unit, etc. (optional)" />
                                    </div>


                                    <div class="col-12">
                                        <label class="form-label" for="modalAddressCountry">Country / Region </label>
                                        <select id="modalAddressCountry" name="modalAddressCountry"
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
                                            <option value="India">India</option>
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
                                        <label class="form-label" for="modalAddressCountry">State</label>
                                        <select id="modalAddressCountry" name="modalAddressCountry"
                                            class="select2 form-select" data-allow-clear="true">
                                            <option selected>Rajasthan</option>
                                            <option value="1">Another option</option>
                                            <option value="2">Rajasthan</option>
                                            <option value="3">Rajasthan</option>
                                        </select>
                                    </div>


                                    <div class="col-12">
                                        <label class="form-label" for="modalAddressCountry">Town / City </label>
                                        <select id="modalAddressCountry" name="modalAddressCountry"
                                            class="select2 form-select" data-allow-clear="true">

                                            <option selected>Kota</option>
                                            <option value="1">Another option</option>
                                            <option value="2">Jaipur</option>
                                            <option value="3">Udaipur</option>
                                        </select>
                                    </div>


                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressZipCode">Pincode</label>
                                        <input type="text" id="modalAddressZipCode" name="modalAddressZipCode"
                                            class="form-control" placeholder="Enter Pincode" />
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
                <!--/ Add New Address Modal -->


                <div class="modal fade" id="addBillingAddress" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                                <div class="text-center mb-6">
                                    <h4 class="address-title mb-2">Add Billing Address</h4>
                                </div>
                                <form id="addNewAddressForm" class="row g-4" onsubmit="return false">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="modalAddressFirstName">First Name</label>
                                        <input type="text" id="modalAddressFirstName" name="modalAddressFirstName"
                                            class="form-control" placeholder="Enter First Name" />
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="modalAddressLastName">Last Name</label>
                                        <input type="text" id="modalAddressLastName" name="modalAddressLastName"
                                            class="form-control" placeholder="Enter Last Name" />
                                    </div>

                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressLastName">Company name
                                            (optional)</label>
                                        <input type="text" id="modalAddressLastName" name="modalAddressLastName"
                                            class="form-control" placeholder="Enter Company name" />
                                    </div>

                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressLastName">Street address</label>
                                        <input type="text" id="" name="" class="form-control"
                                            placeholder="House number and street name" />

                                        <input type="text" id="" name="" class="form-control mt-3"
                                            placeholder="Apartment, suite, unit, etc. (optional)" />
                                    </div>




                                    <div class="col-12">
                                        <label class="form-label" for="modalAddressCountry">Country / Region </label>
                                        <select id="modalAddressCountry" name="modalAddressCountry"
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
                                            <option value="India">India</option>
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
                                        <label class="form-label" for="modalAddressCountry">State</label>
                                        <select id="modalAddressCountry" name="modalAddressCountry"
                                            class="select2 form-select" data-allow-clear="true">
                                            <option selected>Rajasthan</option>
                                            <option value="1">Another option</option>
                                            <option value="2">Rajasthan</option>
                                            <option value="3">Rajasthan</option>
                                        </select>
                                    </div>


                                    <div class="col-12">
                                        <label class="form-label" for="modalAddressCountry">Town / City </label>
                                        <select id="modalAddressCountry" name="modalAddressCountry"
                                            class="select2 form-select" data-allow-clear="true">

                                            <option selected>Kota</option>
                                            <option value="1">Another option</option>
                                            <option value="2">Jaipur</option>
                                            <option value="3">Udaipur</option>
                                        </select>
                                    </div>


                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressZipCode">Pincode</label>
                                        <input type="text" id="modalAddressZipCode" name="modalAddressZipCode"
                                            class="form-control" placeholder="Enter Pincode" />
                                    </div>

                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressZipCode">Phone</label>
                                        <input type="text" id="modalAddressZipCode" name="modalAddressZipCode"
                                            class="form-control" placeholder="Enter Phone " />
                                    </div>

                                    <div class="col-12 col-md-12">
                                        <label class="form-label" for="modalAddressZipCode">Email address</label>
                                        <input type="text" id="modalAddressZipCode" name="modalAddressZipCode"
                                            class="form-control" placeholder="Enter Email address" />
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


                <!-- /Modal -->
            </div>
        @endsection
