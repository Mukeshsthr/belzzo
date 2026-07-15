@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Cart-Product";
    </script>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header p-4">
                <h5 class="card-title mb-0">Cart Products</h5>
            </div>
            <hr class="my-1">
            <div class="card-body table-responsive p-4">
                <table id="CartProductDataTable" class="table table-sm table-striped table-hover">
                    <thead class="border-top">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Customer Name</th>
                            <th>Email Address</th>
                            <th>Contact No.</th>
                            <th>Total Items</th>
                            <th>Total Qty</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- View Cart Products Modal -->
    <div class="modal fade" id="viewCartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff;">
                    <h5 class="modal-title"><i class="bx bx-cart me-1"></i> Cart Products</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="cartProductsBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewCartProducts(userId, customerName) {
            $('#viewCartModal').modal('show');
            $('#cartProductsBody').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');

            $.ajax({
                url: base_url + 'cart-action',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    flag: 'Products',
                    user_id: userId
                },
                success: function(response) {
                    if (response.products && response.products.length > 0) {
                        var html = '<h6 class="mb-3"><i class="bx bx-user me-1"></i> ' + customerName + '\'s Cart</h6>';
                        html += '<div class="table-responsive"><table class="table table-bordered table-sm">';
                        html += '<thead><tr><th>#</th><th>Product</th><th>Color</th><th>Size</th><th>Price</th><th>Offer Price</th><th>Qty</th></tr></thead><tbody>';
                        response.products.forEach(function(item, index) {
                            var imgUrl = '{{ config("app.url") }}resources/assets/upload/product_thumbnail_img/' + item.product_thumbnail_img;
                            html += '<tr>';
                            html += '<td>' + (index + 1) + '</td>';
                            html += '<td><div class="d-flex align-items-center"><img src="' + imgUrl + '" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:6px;" class="me-2"><span>' + item.product_nm + '</span></div></td>';
                            html += '<td>' + (item.color_nm || '-') + '</td>';
                            html += '<td>' + (item.size_nm || '-') + '</td>';
                            html += '<td>&#8377;' + parseFloat(item.sell_price).toFixed(2) + '</td>';
                            html += '<td>&#8377;' + parseFloat(item.offer_price).toFixed(2) + '</td>';
                            html += '<td>' + item.qty + '</td>';
                            html += '</tr>';
                        });
                        html += '</tbody></table></div>';
                        $('#cartProductsBody').html(html);
                    } else {
                        $('#cartProductsBody').html('<div class="text-center py-4 text-muted"><i class="bx bx-cart bx-lg mb-2"></i><p>No products found in cart</p></div>');
                    }
                },
                error: function(xhr) {
                    var msg = 'Failed to load cart products';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg += ': ' + xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        msg += ' (Status: ' + xhr.status + ')';
                    }
                    $('#cartProductsBody').html('<div class="text-center py-4 text-danger"><i class="bx bx-error bx-lg mb-2"></i><p>' + msg + '</p></div>');
                }
            });
        }
    </script>
@endsection