@extends('./include.layout')
@section('content')
    <script>
        Page_id = "Dashboard-Add-Shipping-Address";
    </script>

    @include('include.dashboard-theme')

    <input type="hidden" id="user_id" name="user_id" value="{{ $userId }}">

    <div class="page-content belzzo-dash-shell">
        <div class="container belzzo-dash-container">
            <div class="belzzo-dash-hero">
                <div>
                    <span class="belzzo-dash-kicker">Places</span>
                    <h1 class="belzzo-dash-title">{{ $flag == 'Edit' ? 'Edit' : 'Add' }} <em>Shipping</em></h1>
                    <p class="belzzo-dash-subtitle">Create a delivery destination in the same screenshot-inspired style.</p>
                </div>

                <div class="belzzo-dash-panel belzzo-dash-metric">
                    <div class="belzzo-dash-eyebrow">Address Type</div>
                    <div class="belzzo-dash-big">Shipping</div>
                </div>
            </div>

            <div class="belzzo-dash-grid">
                <aside>
                    @include('include.dashboard-profile')
                </aside>

                <section>
                    <div class="belzzo-dash-head">
                        <h2 class="belzzo-dash-section-title">Shipping Address</h2>
                    </div>

                    <div class="belzzo-dash-form">
                        <form class="row" action="#">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="label-title">First Name <span style="color: red"><b>*</b></span></label>
                                    <input name="FirstName" id="FirstName" placeholder="Enter First Name" class="form-control" value="{{ $flag == 'Edit' ? $Data->first_name : '' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="label-title">Last Name <span style="color: red"><b>*</b></span></label>
                                    <input name="LastName" id="LastName" placeholder="Enter Last Name" class="form-control" value="{{ $flag == 'Edit' ? $Data->last_name : '' }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Phone <span style="color: red"><b>*</b></span></label>
                                    <input name="PhoneNo" id="PhoneNo" placeholder="Enter Phone No." class="form-control" value="{{ $flag == 'Edit' ? $Data->phone_no : '' }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Email Address <span style="color: red"><b>*</b></span></label>
                                    <input name="EmailAddress" id="EmailAddress" placeholder="Enter Email Address" class="form-control" value="{{ $flag == 'Edit' ? $Data->email_address : '' }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Company Name</label>
                                    <input name="CompanyName" id="CompanyName" placeholder="Enter Company Name" class="form-control" value="{{ $flag == 'Edit' ? $Data->company_name : '' }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Country / Region</label>
                                    <select class="default-select form-select w-100" id="CountryName" name="CountryName" readonly>
                                        <option value="India" selected>India</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">State</label>
                                    <select class="default-select form-select w-100" id="StateName" name="StateName">
                                        <option value="">-- Select State --</option>
                                        @php
                                            $selectedState = $flag == 'Edit' ? $Data->state : '';
                                        @endphp
                                        @foreach (['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry'] as $state)
                                            <option value="{{ $state }}" {{ $selectedState == $state ? 'selected' : '' }}>{{ $state }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Town / City</label>
                                    <input name="CityName" id="CityName" placeholder="Enter Town / City" class="form-control" value="{{ $flag == 'Edit' ? $Data->city : '' }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Street Address</label>
                                    <input name="StreetAddress1" id="StreetAddress1" class="form-control mb-3" placeholder="House number and street name" value="{{ $flag == 'Edit' ? $Data->street_address_1 : '' }}">
                                    <input name="StreetAddress2" id="StreetAddress2" class="form-control" placeholder="Apartment, suite, unit, etc. (optional)" value="{{ $flag == 'Edit' ? $Data->street_address_2 : '' }}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="label-title">Pincode</label>
                                    <input name="Pincode" id="Pincode" placeholder="Enter Pincode" class="form-control" value="{{ $flag == 'Edit' ? $Data->pincode : '' }}">
                                </div>
                            </div>
                        </form>

                        <input type="hidden" id="row_id" name="row_id" value="{{ $flag == 'Edit' ? $Data->address_id : '' }}">
                        <input type="hidden" id="flag" name="flag" value="{{ $flag == 'Edit' ? 'U' : 'A' }}">
                        <button class="btn mt-3" type="button" onclick="SubmitBillingData('SA')">Save Changes</button>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
