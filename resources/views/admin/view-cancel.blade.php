@extends('admin.include.layout')
@section('admin-content')
    <script>
            page_active_id = "Cancellation-Request";
        </script>
<style>
    .progressbar {
        counter-reset: step;
        margin: 0;
        padding: 0;
    }

    .progressbar .step {
        position: relative;
        text-align: center;
        flex: 1;
        color: #6c757d;
        font-weight: 500;
        font-size: 14px;
    }

    .progressbar .step::before {
        content: counter(step);
        counter-increment: step;
        width: 28px;
        height: 28px;
        border: 2px solid #dee2e6;
        display: block;
        margin: 0 auto 10px;
        border-radius: 50%;
        line-height: 24px;
        background-color: #fff;
        color: #6c757d;
        font-weight: bold;
    }

    .progressbar .step::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 4px;
        background-color: #dee2e6;
        top: 14px;
        left: -50%;
        z-index: -5;
        /* sits just below the circles but above the background */
    }

    .progressbar .step:first-child::after {
        content: none;
    }

    .progressbar .step.completed::before {
        border-color: #28a745;
        background-color: #28a745;
        color: #fff;
    }

    .progressbar .step.completed::after {
        background-color: #28a745;
    }

    .progressbar .step.active::before {
        border-color: #17a2b8;
        background-color: #17a2b8;
        color: #fff;
    }

    .progressbar .step.active::after {
        background-color: #17a2b8;
    }

    .order-tracking {
        background: #eee;
        border-radius: 10px;
        padding: 1rem;
        position: relative;
        z-index: 1;
        /* ensures the container doesn't sit above the connecting line */
    }
</style>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
            <div class="d-flex flex-column justify-content-center">
                <div class="mb-1">
                    <span class="h5">Order #32543 </span>
                    <span class="badge bg-warning me-1 ms-2">Request for Cancellation</span>
                </div>
            </div>
        </div>


        <div class="tracking-box mb-5">
            <div class="row">
                <div class="col-lg-10">
                    <div class="order-tracking px-4 py-3">
                        <ul class="progressbar d-flex justify-content-between list-unstyled position-relative">
                            <li class="step completed">Requested <br><small>Mon, June 24</small></li>
                            <li class="step completed">Approved <br> <small>Tue, June 25</small></li>
                            <li class="step active">Initiated <br> <small>Fri, June 28</small></li>
                            <li class="step">Refund Credited <br> <small>Sat, June 29</small></li>
                            <li class="step">Cancelled <br> <small>Sun, June 30</small></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2" style="align-content: center;">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addNewAddress">Update Activity</a>
                    <a href="javascript:void(0)" class="btn btn-sm btn-secondary mt-2">View Refund Invoice</a>
                </div>

                <!-- <div class="col-lg-12 text-center mt-5">
                    <h5 style="font-weight: 600;color:green;" class="mb-0">Order Delivered on 30 June 2025 (Sunday) at 11:00 AM</h5>
                </div> -->
            </div>
        </div>

        <style>
                .return-reason {
                background-color: #eee;
                border-radius: 10px;
                padding: 1rem;
            }
        </style>

        <div class="return-reason mt-5 mb-5">
            <div class="row">
                <div class="col-lg-12">
                    <label for="exampleFormControlTextarea1" class="form-label" style="font-weight:600;font-size:14px;">Cancellation Reason</label>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ratione, officiis itaque? Sed libero impedit ullam? Voluptatibus sunt iure est doloremque veritatis corporis quaerat nostrum mollitia debitis, obcaecati facere cupiditate, veniam similique laudantium eum saepe sapiente inventore minus iste, eius excepturi quibusdam vero maxime! Repellat fugit debitis tempora quae, tenetur consectetur.</p>
                </div>
            </div>
        </div>

        <!-- Order Details Table -->

        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card mb-6">
                    <div class="card-datatable table-responsive p-0">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f4f8; padding: 20px;">
                            <tr>
                                <td align="center">
                                    <table cellpadding="0" cellspacing="0" style="background-color: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); font-family: 'Arial', sans-serif; color: #333;">
                                        <tr>
                                            <td style="text-align: center;">
                                                <img src="./assets/img/header.png" style="width: 100%; border-radius: 12px 12px 0 0;" alt="Belzzo Kids Footwear">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding: 24px;">
                                                <!-- Customer & Contact Info -->
                                                <table width="100%" style="margin-bottom: 20px;">
                                                    <tr>
                                                        <td width="60%" style="font-size: 14px;">
                                                            <strong>Customer:</strong><br>
                                                            Mukesh Suthar<br>
                                                            mukeshsthr690@gmail.com<br>
                                                            +91 8978675708
                                                        </td>
                                                        <td width="40%" style="font-size: 14px; text-align: right;">
                                                            <strong>Belzzo Footwear</strong><br>
                                                            info@belzzo.com<br>
                                                            +91 7867564567<br>
                                                            www.belzzo.com
                                                        </td>
                                                    </tr>
                                                </table>

                                                <!-- Message -->
                                                <p style="font-size: 15px; margin-bottom: 10px;">Thank you for shopping with <strong>Belzzo</strong> – where every tiny step matters!</p>
                                                <p style="font-size: 15px; margin-bottom: 20px;">Here are the details of your purchase:</p>

                                                <!-- Product Table Headers -->
                                                <table width="100%" cellpadding="8" cellspacing="0" style="background: #f7faff; border-radius: 8px; margin-bottom: 10px;">
                                                    <tr style="font-weight: bold; color: #555;">
                                                        <td style="width: 50%;">Product Description</td>
                                                        <td style="width: 15%; text-align: center;">Qty</td>
                                                        <td style="width: 15%; text-align: center;">Size</td>
                                                        <td style="width: 20%; text-align: right;">Amount</td>
                                                    </tr>
                                                </table>

                                                <!-- Product Rows -->
                                                <table width="100%" cellpadding="8" cellspacing="0">
                                                    <tr>
                                                        <td style="width: 50%; border-bottom: 1px solid #eee;">MiniSteps - Baby Sneaker</td>
                                                        <td style="width: 15%; text-align: center; border-bottom: 1px solid #eee;">1</td>
                                                        <td style="width: 15%; text-align: center; border-bottom: 1px solid #eee;">12</td>
                                                        <td style="width: 20%; text-align: right; border-bottom: 1px solid #eee;">₹ 999.00</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width: 50%; border-bottom: 1px solid #eee;">TinyTrend Booties</td>
                                                        <td style="width: 15%; text-align: center; border-bottom: 1px solid #eee;">1</td>
                                                        <td style="width: 15%; text-align: center; border-bottom: 1px solid #eee;">4</td>
                                                        <td style="width: 20%; text-align: right; border-bottom: 1px solid #eee;">₹ 1999.00</td>
                                                    </tr>
                                                </table>

                                                <!-- Total -->
                                                <table width="100%" cellpadding="8" cellspacing="0" style="margin-top: 15px;">
                                                    <tr>
                                                        <td style="width: 80%; text-align: right; font-size: 16px; font-weight: bold;">Total Amount:</td>
                                                        <td style="width: 20%; text-align: right; font-size: 16px; font-weight: bold;">₹ 2998.00</td>
                                                    </tr>
                                                </table>

                                                <!-- Footer Message -->
                                                <p style="margin-top: 20px; font-size: 14px; line-height: 1.6; text-align: center;">
                                                    Need help? Reach out to us anytime. We're always here to support you and your little one's journey!<br>
                                                    <strong>Belzzo – For Little Steps & Big Dreams.</strong>
                                                </p>
                                            </td>
                                        </tr>

                                        <!-- Footer -->
                                        <tr>
                                            <td style="text-align: center;">
                                                <img src="./assets/img/footer.png" style="width: 100%; border-radius: 0 0 12px 12px;" alt="Belzzo Footer">
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-4">
                <div class="card mb-6">
                    <div class="card-header">
                        <h5 class="card-title m-0">Customer details</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-start align-items-center mb-6">
                            <div class="avatar me-3">
                                <img src="./assets/img/user.png" alt="Avatar" class="rounded-circle" />
                            </div>
                            <div class="d-flex flex-column">
                                <a href="app-user-view-account.html" class="text-body text-nowrap">
                                    <h6 class="mb-0">Mukesh SUthar</h6>
                                </a>
                                <span>Customer ID: #58909</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">Contact info</h6>
                            <!-- <h6 class="mb-1">
                                <a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editUser">Edit</a>
                            </h6> -->
                        </div>
                        <p class="mb-1">Email: Shamus889@yahoo.com</p>
                        <p class="mb-0">Mobile: +1 (609) 972-22-22</p>
                    </div>
                </div>

                <div class="card mb-6">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title m-0">Shipping address</h5>
                        <!-- <h6 class="m-0">
                            <a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a>
                        </h6> -->
                    </div>
                    <div class="card-body">
                        <p class="mb-0">45 Roker Terrace <br />Latheronwheel <br />KW5 8NW,London <br />UK</p>
                    </div>
                </div>
                <div class="card mb-6">
                    <div class="card-header d-flex justify-content-between pb-2">
                        <h5 class="card-title m-0">Billing address</h5>
                        <!-- <h6 class="m-0">
                            <a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a>
                        </h6> -->
                    </div>
                    <div class="card-body">
                        <p class="mb-6">45 Roker Terrace <br />Latheronwheel <br />KW5 8NW,London <br />UK</p>
                        <h5 class="mb-1">Mastercard</h5>
                        <p class="mb-0">Card Number: ******4291</p>
                    </div>
                </div>
            </div>
        </div>


        <!-- Add New Address Modal -->
        <div class="modal fade" id="addNewAddress" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-6">
                            <h4 class="address-title mb-2">Update Shipping activity</h4>
                            <p class="address-subtitle">Please update the shipping status for this order to ensure accurate tracking.</p>
                        </div>
                        <form id="addNewAddressForm" class="row g-6" onsubmit="return false">
                            <div class="col-12">
                                <label class="form-label" for="modalAddressCountry">Activity Type</label>
                                <select id="" name="" class="select2 form-select" data-allow-clear="true">
                                    <option value="">Select</option>
                                    <option value="Ready to Ship">Requested</option>
                                    <option value="Ready to Ship">Approved</option>
                                    <option value="Belarus">Cancelled</option>
                                    <option value="Brazil">Cancellation Rejected</option>
                                    <option value="Canada">Cancellation Failed</option>
                                    <option value="China">Refund Initiated</option>
                                    <option value="China">Refund Credited</option>
                                </select>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary me-3">Submit</button>
                                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--/ Add New Address Modal -->
    </div>
    <!-- / Content -->


</div>

@endsection