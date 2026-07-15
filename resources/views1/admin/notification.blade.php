@extends('admin.include.layout')
@section('admin-content')
    <script>
            page_active_id = "Notification";
        </script>
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Product List Table -->
    <div class="card">
        <div class="card-header p-4">
            <h5 class="card-title mb-0">Notification</h5>
        </div>
        <hr class="my-1">
        <div class="card-body table-responsive p-4">
            <div class="row">
                <div class="col-lg-4">
                    <div class="mb-6">
                        <label class="form-label" for="basic-default-fullname">Customer</label>
                        <select name="" class="form-control" id="">
                            <option value="Y">Mukesh Suthar</option>
                            <option value="N">Dhanesh Lohar</option>
                            <option value="N">Harmish Patel</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="mb-6">
                        <label class="form-label" for="basic-default-fullname">Title</label>
                        <input type="text" class="form-control" id="basic-default-fullname" placeholder="Enter Title">
                    </div>
                </div>
               
                <div class="col-lg-8">
                    <div class="mb-6">
                        <label class="form-label" for="basic-default-fullname">Description</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="10"></textarea>
                    </div>
                </div>
                <style>
                    .image-upload-box {
                        border: 1px solid #e3e3e3;
                        text-align: center;
                        border-radius: 12px;
                        background: #eee;
                    }
                </style>
                <div class="col-lg-4">
                    <label class="form-label" for="basic-default-fullname">Image</label>
                    <div class="image-upload-box">
                        <img src="./assets/img/image-upload.png" style="max-width: 60%;" alt="">
                    </div>
                </div>

                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary">Send</button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- / Content -->
</div>


@endsection