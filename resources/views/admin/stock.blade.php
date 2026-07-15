@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Manage-Stock";
    </script>


    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product List Table -->
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Stock</h5>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="ManageStockListDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. NO.</th>
                            <th>Product Name</th>
                            <th>Category Name</th>
                            <th>Total Quantity</th>
                            <th>Sell Quantity</th>
                            <th>Reserve Quantity</th>
                            <th>Remaining Quantity</th>
                            <th>Status</th>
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




    <!-- Product Details Modal -->
    <div class="modal fade" id="ProductDetailsModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shoesCategoryTitle">View Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="product-details-section">
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="">Vendor Name</label>
                                <p>Dhaval Thakor</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Contact Number</label>
                                <p>+91 8978675667</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Email</label>
                                <p>dhawal123@gmail.com</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Address</label>
                                <p>S Cube, T-332, Radhanpur Rd, opp. Bansari Township, Kunal, Mehsana, Gujarat 384002</p>
                            </div>
                            <hr>
                            <div class="col-lg-6">
                                <label for="">Product Name</label>
                                <p>MiniSteps</p>
                            </div>
                            <div class="col-lg-6">
                                <label for="">Category</label>
                                <p> Kids' Shoes</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Sub Category</label>
                                <p>Little Steps</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Size</label>
                                <p>1</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Color</label>
                                <p>Red</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Quantity Purchased</label>
                                <p>100</p>
                            </div>

                            <div class="col-lg-6">
                                <label for="">Price per Unit</label>
                                <p>₹ 1000.00</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .product-details-section {
            border: 1px solid #e5e5e5;
            padding: 10px;
            border-radius: 7px;
            background: #eee;
        }

        .product-details-section label {
            font-weight: 600;
        }
    </style>
@endsection
