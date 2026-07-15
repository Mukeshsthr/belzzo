function UpdateOrderStatus() {
    var row_id = document.getElementById("sell_row_id").value;
    var OrderActivityType = document.getElementById("OrderActivityType").value;

    var data = {
        'row_id': row_id,
        'order_activity_type': OrderActivityType,
        'flag': 'Update-Status'
    }

    console.log(data);
    loaderShow()

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: base_url + 'market-place-order-action',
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


function ViewOrderDetails(id) {
    var data = {
        'row_id': id,
        'flag': 'View-Order-Details'
    }

    console.log(data);
    loaderShow()

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: base_url + 'market-place-order-action',
        data: data,
        dataType: "json",
        success: function(response) {
            loaderHide()
            if (response.status == '1') {
                toastr.success(response.message, 'Success');

                var orderData = response.orderData;
                var productData = response.productData;


                let productInfo = '';

                productData.forEach(val => {
                    const total = parseFloat(val.qty) * parseFloat(val.product_price);
                    productInfo += `
                    <tr>
                        <td>${val.product_nm}</td>
                        <td>₹ ${parseFloat(val.product_price).toFixed(2)}</td>
                        <td>${val.qty}</td>
                        <td>₹ ${total.toFixed(2)}</td>
                    </tr>`;
                });

                const CustomerInfoHtml = `
                <div class="modal-header">
                    <h5 class="modal-title">Order Details 
                        <span class="badge bg-secondary" style="font-size:13px;">
                            Invoice No. - ${orderData.invoice_no}
                        </span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="product-details-section">
                        <div class="purchase-return-vender-info">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Customer Name</label>
                                    <p>${orderData.customer_nm}</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Contact Number</label>
                                    <p>${orderData.contact_no}</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Email</label>
                                    <p>${orderData.email_id}</p>
                                </div>
                                <div class="col-lg-6">
                                    <label style="font-weight:600;">Order Date</label>
                                    <p>${orderData.sell_date}</p>
                                </div>
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <div class="col-lg-12">
                                <label class="mb-2"><b>Product Details</b></label>
                                <table class="table table-striped table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Per Unit Price</th>
                                            <th>Qty</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${productInfo}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-lg-6">
                                <span class="badge bg-${orderData.order_status == 1 ? 'success' : orderData.order_status == 2 ? 'danger' : 'warning'} mb-3" style="font-size:13px;">
                                    Status -  ${orderData.order_status == 1 ? 'Complete' : orderData.order_status == 2 ? 'Cancel' : 'Pending'}
                                </span>
                            </div>
                            <div class="col-lg-6 text-end">
                                <h5 style="font-weight:600;">Total Amount - ₹ ${parseFloat(orderData.total_amt).toFixed(2)}</h5>
                            </div>
                        </div>
                    </div>
                </div>`;

                document.getElementById("CustomerInfo").innerHTML = CustomerInfoHtml;
                // Show the modal
                $("#MarketPlaceViewDetailModal").modal('show');

            } else {
                toastr.error(response.message, 'Error');
            }
        }
    });
    return false;
}




function setActive() {
    $(".menu-item").removeClass("active open"); // Remove active classes from all menu items

    let activeMenuItem = $("#" + page_active_id); // Select the active menu item

    if (activeMenuItem.length) {
        activeMenuItem.addClass("active"); // Activate the menu item
        activeMenuItem.closest(".menu-item").addClass("open active"); // Activate parent for dropdown
    }
}

setActive();


// THE VALIDATION SCRIPT USE FOR ONLY ENTER NUMERIC VALUE IN AMOUNT.
function isNumber(evt) {
    var iKeyCode = (evt.which) ? evt.which : evt.keyCode
    if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)) {
        return false;
    } else {
        return true;
    }
}

// THE VALIDATION SCRIPT USE FOR ONLY ENTER LETTERS.
function SpecialCharNotAllow(evt) {
    var iKeyCode = (evt.which) ? evt.which : evt.keyCode
    if (iKeyCode == 32) {
        return false;
    } else if ((iKeyCode > 64 && iKeyCode < 91) || (iKeyCode > 96 && iKeyCode < 123) || iKeyCode == 8 || iKeyCode ==
        32 || (iKeyCode >= 48 && iKeyCode <= 57)) {
        return true;
    } else {
        return false;
    }
}

$(document).ready(function() {
    $('.color-checkbox').change(function() {
        var colorId = $(this).val();
        var section = $('#section_color_' + colorId);

        if ($(this).is(':checked')) {
            section.slideDown(); // or .show()
        } else {
            section.slideUp(); // or .hide()
        }
    });
});


$(document).on('change', '.color-checkbox', function() {
    var targetId = $(this).data('target');
    if ($(this).is(':checked')) {
        $('#' + targetId).stop(true, true).slideDown();
    } else {
        $('#' + targetId).stop(true, true).slideUp();
    }
});