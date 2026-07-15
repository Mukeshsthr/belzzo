@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Page-Seo";
    </script>
    <div class="container-xxl flex-grow-1 container-p-y">


        <style>
            .product-box-seperate {
                border: 1px solid #e6e6e6;
                padding: 10px;
                border-radius: 7px;
                background-color: #f5f5f5;
            }

            #ProductPage {
                display: none;
            }
        </style>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add Page SEO Content</h5>
            </div>
            <div class="card-body table-responsive">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="mb-6">
                            <label class="form-label" for="SelectPageId">Select Page</label>
                            <select name="SelectPageId" class="form-control" id="SelectPageId" onchange="SelectSeoPage()">
                                <option value="" selected>-Select Page-</option>
                                <option value="Home-Page">Home Page</option>
                                <option value="About-Page">About us</option>
                                <option value="Shop-Page">Shop</option>
                                <option value="Product-Page">Product Page</option>
                                <option value="Contact-Page">Contact us</option>
                                <option value="Blog-Page">Blog</option>
                                <option value="Impact-Page">Impact</option>
                                <option value="Cart-Page">Cart</option>
                                <option value="WishList-Page">Wish List</option>
                                <option value="Check-Out-Page">Check Out Page</option>
                                <option value="Login-Page">Login Page</option>
                                <option value="Register-Page">Register Page</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-lg-3" id="ProductPage">
                        <div class="mb-6">
                            <label class="form-label" for="SelectPageId">Select Product</label>
                            <select name="ProductPageId" class="form-control" id="ProductPageId" onchange="GetProductSeo()">


                            </select>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Meta Title </label>
                            <input type="text" class="form-control" id="MetaTitle" name="MetaTitle"
                                placeholder="Enter Meta Title">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Meta keyword</label>
                            <input type="text" class="form-control" id="Metakeyword" name="Metakeyword"
                                placeholder="Enter Meta keyword">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-6">
                            <label class="form-label" for="basic-default-fullname">Meta Description </label>
                            <textarea name="MetaDescription" class="form-control" id="MetaDescription" rows="5"></textarea>
                        </div>
                    </div>
                </div>


                <div class="col-lg-12 mt-5">
                    <button type="button" class="btn btn-primary" onclick="SaveSeoPage()">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->


    <script>
        function SaveSeoPage() {
            var select_page_id = document.getElementById("SelectPageId").value;
            var product_page_id = document.getElementById("ProductPageId").value;

            var meta_title = document.getElementById("MetaTitle").value;
            var meta_keyword = document.getElementById("Metakeyword").value;
            var meta_description = document.getElementById("MetaDescription").value;




            if (select_page_id == "Product-Page") {
                var data = {
                    'select_page_id': select_page_id,
                    'product_page_id': product_page_id,
                    'meta_title': meta_title,
                    'meta_keyword': meta_keyword,
                    'meta_description': meta_description,
                    'flag': "Add-Update-Seo-Data"
                }
            } else {
                var data = {
                    'select_page_id': select_page_id,
                    'meta_title': meta_title,
                    'meta_keyword': meta_keyword,
                    'meta_description': meta_description,
                    'flag': "Add-Update-Seo-Data"
                }
            }


            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'page-seo-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        location.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }


        function GetProductSeo() {
             $('#MetaTitle').val("");
            $('#Metakeyword').val("");
            $('#MetaDescription').val("");
            var page = document.getElementById("ProductPageId").value;

            var data = {
                'page': page,
                'flag': "Get-product-Page-Data"
            }

            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'page-seo-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        const seoData = response.data;

                        $('#MetaTitle').val(seoData.meta_title);
                        $('#Metakeyword').val(seoData.meta_keyword);
                        $('#MetaDescription').val(seoData.meta_description);

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }



        function SelectSeoPage() {
            $('#MetaTitle').val("");
            $('#Metakeyword').val("");
            $('#MetaDescription').val("");

            var page = document.getElementById("SelectPageId").value;

            if (page == "Product-Page") {
                document.getElementById("ProductPage").style.display = "block";
            } else {
                document.getElementById("ProductPage").style.display = "none";
            }

            var data = {
                'page': page,
                'flag': "Get-Page-Data"
            }

            loaderShow()

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: base_url + 'page-seo-action',
                data: data,
                dataType: "json",
                success: function(response) {
                    loaderHide()
                    if (response.status == '1') {
                        toastr.success(response.message, 'Success');

                        if (data.page === "Product-Page") {
                            const pageList = response.page || [];

                            let pageOptions = `<option value="" selected>-Select Page-</option>`;
                            pageList.forEach(val => {
                                pageOptions +=
                                    `<option value="${val.product_id}">${val.product_nm}</option>`;
                            });

                            $("#ProductPageId").html(pageOptions);
                        } else {
                            const seoData = response.data;

                            $('#MetaTitle').val(seoData.meta_title);
                            $('#Metakeyword').val(seoData.meta_keyword);
                            $('#MetaDescription').val(seoData.meta_description);
                        }


                    } else {
                        toastr.error(response.message, 'Error');
                    }
                }
            });
            return false;
        }
    </script>
@endsection
