@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Coupon-Code";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <div class="row">
                    <div class="col-lg-6">
                        <h5 class="card-title mb-0">Coupon Code</h5>
                    </div>
                    <div class="col-lg-6" style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#AddCouponCode"><i class='bx bx-plus'></i> Add</button>
                    </div>
                </div>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="CouponCodeDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Coupon Code</th>
                            <th>Type</th>
                            <th>Discount Value</th>
                            <th>Applicable For</th>
                            <th>Total Usage Limit</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- / Content -->
    </div>


    <!-- Modal -->
    <div class="modal fade" id="AddCouponCode" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="AddCouponCodeTitle">Add Coupon Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <label for="CouponCode" class="form-label mb-2">Coupon Code <span
                                    class="bg-red"><b>*</b></span></label>
                            <input type="text" id="CouponCode" name="CouponCode" class="form-control"
                                placeholder="Enter Coupon Code" />
                        </div>


                        <div class="col-lg-6 mb-4">
                            <label for="ValidFrom" class="form-label mb-2">Valid From</label>
                            <input type="date" id="ValidFrom" name="ValidFrom" class="form-control" />
                        </div>


                        <div class="col-lg-6 mb-4">
                            <label for="ValidTill" class="form-label mb-2">Valid Till</label>
                            <input type="date" id="ValidTill" name="ValidTill" class="form-control" />
                        </div>

                        <div class="col-lg-12 mb-4">
                            <label for="nameBackdrop" class="form-label mb-2">Type <span
                                    class="bg-red"><b>*</b></span></label>
                            <select name="DiscountType" class="form-control" id="DiscountType">
                               <option value="fixed">Flat Amount</option>
                                <option value="percentage">Percentage (%)</option>
                            </select>
                        </div>


                        <div class="col-md-6 mb-4">
                            <label class="form-label">Discount Value <span class="bg-red"><b>*</b></span></label>
                            <input type="number" class="form-control" id="DiscountValue" name="DiscountValue"
                                placeholder="Enter amount or percentage">
                        </div>



                        <div class="col-md-6 mb-4">
                            <label class="form-label">Min Purchase Amount (Optional)</label>
                            <input type="number" class="form-control" id="MinPurchaseAmount" name="MinPurchaseAmount"
                                placeholder="₹ e.g. 500">
                        </div>


                        <div class="col-md-6 mb-4">
                            <label class="form-label">Applicable For</label>
                            <select class="form-select" id="ApplicableFor" name="ApplicableFor">
                                <option value="1">All Users</option>
                                <option value="2">New Users Only</option>
                                <option value="3">Second-Time Buyers</option>
                                <option value="4">First 5 Orders</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Total Usage Limit</label>
                            <input type="number" class="form-control" id="TotalUsageLimit" name="TotalUsageLimit"
                                placeholder="e.g. 100 (optional)">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Use Time Limit</label>
                            <input type="number" class="form-control" id="UseTimeLimit" name="UseTimeLimit"
                                placeholder="e.g. 1 (optional)">
                        </div>

                        <div class="col-md-6 mb-4" style="align-content:center;">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="ActivateCoupon"
                                    name="ActivateCoupon" checked>
                                <label class="form-check-label">Activate Coupon</label>
                            </div>
                        </div>


                        <div class="col-md-12 mb-4">
                            <label class="form-label">Coupon Description</label>
                            <textarea name="CouponDescription" class="form-control" rows="5" id="CouponDescription"
                                placeholder="Enter here"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <input type="hidden" id="row_id" name="row_id">
                    <input type="hidden" id="flag" name="flag" value="A">
                    <button type="button" class="btn btn-primary" onclick="SubmitCouponData()">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function DeleteCouponData(row_id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Are you sure to delete Coupon Code?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, confirm!',
                customClass: {
                    confirmButton: 'btn btn-primary me-3',
                    cancelButton: 'btn btn-label-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var data = {
                        'flag': "D",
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
                        url: base_url + 'coupon-code-action',
                        data: data,
                        dataType: "json",
                        success: function(response) {
                            loaderHide()
                            if (response.status == '1') {
                                toastr.success(response.message, 'Success');
                                setInterval(function() {
                                    location.reload();
                                }, 500);
                            } else {
                                toastr.error(response.message, 'Error');
                            }
                        }
                    });
                    return false;
                }
            });
        }


        function EditCouponData(row_id) {
            var data = {
                'row_id': row_id,
                'flag': 'GD',
            }

            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'coupon-code-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == 1) {
                        toastr.success(response.message, 'Success');

                        var data = response.data;

                        document.getElementById("CouponCode").value = data.coupon_code;
                        document.getElementById("ValidFrom").value = data.valid_from;
                        document.getElementById("ValidTill").value = data.valid_till;
                        document.getElementById("DiscountType").value = data.discount_type;
                        document.getElementById("DiscountValue").value = data.discount;
                        document.getElementById("MinPurchaseAmount").value = data.min_purchase_amount;
                        document.getElementById("ApplicableFor").value = data.applicable_for;
                        document.getElementById("TotalUsageLimit").value = data.total_usage_limit;
                        document.getElementById("UseTimeLimit").value = data.use_time_limit;
                        if (data.active_status == 1) {
                            document.getElementById("ActivateCoupon").checked = true;
                        } else {
                            document.getElementById("ActivateCoupon").checked = false;
                        }
                        document.getElementById("CouponDescription").innerHTML = data.coupon_desc;
                        document.getElementById("row_id").value = data.code_id;


                        document.getElementById("flag").value = "U";



                        $("#AddCouponCode").modal('show');
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }



        function SubmitCouponData() {
            var coupon_code = document.getElementById("CouponCode");
            var valid_from = document.getElementById("ValidFrom");
            var valid_till = document.getElementById("ValidTill");
            var discount_type = document.getElementById("DiscountType");
            var discount_value = document.getElementById("DiscountValue");
            var min_purchase_amount = document.getElementById("MinPurchaseAmount");
            var applicable_for = document.getElementById("ApplicableFor");
            var total_usage_limit = document.getElementById("TotalUsageLimit");
            var use_time_limit = document.getElementById("UseTimeLimit");
            var activate_coupon = document.getElementById("ActivateCoupon");
            var coupon_description = document.getElementById("CouponDescription");


            coupon_code.style.borderColor = "#E3E3E3"
            discount_type.style.borderColor = "#E3E3E3"
            discount_value.style.borderColor = "#E3E3E3"

            if (coupon_code.value.trim().length < 1) {
                toastr.warning('Please Enter Coupon Code!', 'Warning');
                coupon_code.focus();
                coupon_code.style.borderColor = "#FF0000"
                return false;
            } else if (discount_type.value.trim().length < 1) {
                toastr.warning('Please Select Discount Type!', 'Warning');
                discount_type.focus();
                discount_type.style.borderColor = "#FF0000"
                return false;
            } else if (discount_value.value.trim().length < 1) {
                toastr.warning('Please Enter Discount!', 'Warning');
                discount_value.focus();
                discount_value.style.borderColor = "#FF0000"
                return false;
            } else {
                activate_status = 0;
                if (activate_coupon.checked == true) {
                    activate_status = 1;
                }

                var row_id = document.getElementById("row_id").value;
                var flag = document.getElementById("flag").value;

                var data = {
                    'coupon_code': coupon_code.value,
                    'valid_from': valid_from.value,
                    'valid_till': valid_till.value,
                    'discount_type': discount_type.value,
                    'discount_value': discount_value.value,
                    'min_purchase_amount': min_purchase_amount.value,
                    'applicable_for': applicable_for.value,
                    'total_usage_limit': total_usage_limit.value,
                    'use_time_limit': use_time_limit.value,
                    'activate_coupon': activate_status,
                    'coupon_description': coupon_description.value,
                    'row_id': row_id,
                    'flag': flag,
                }

                loaderShow()

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: base_url + 'coupon-code-action',
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        loaderHide()
                        if (response.status == '1') {
                            toastr.success(response.message, 'Success');
                            setInterval(function() {
                                location.reload();
                            }, 500);
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    }
                });
                return false;
            }
        }
    </script>
@endsection
