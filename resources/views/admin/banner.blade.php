 @extends('admin.include.layout')
 @section('admin-content')
     <script>
         page_active_id = "Banner";
     </script>
     <style>
         .banner-uploader {
             border: 1px solid #bdbdbd;
             background: #eee;
             border-radius: 14px;
             text-align: center;
             align-content: center;
             overflow: hidden;
             position: relative;
             display: inline-block;
             width: 100%;
             height: 200px;
         }

         .banner-uploader img {
             width: 100%;
             height: 100%;
             object-fit: cover;
             transition: opacity 0.3s ease-in-out;
         }

         .upload-btn {
             position: absolute;
             bottom: 10px;
             left: 50%;
             transform: translateX(-50%);
             background-color: rgba(0, 0, 0, 0.7);
             color: #fff;
             padding: 8px 16px;
             font-size: 14px;
             border-radius: 5px;
             opacity: 0;
             transition: opacity 0.3s ease-in-out;
             cursor: pointer;
         }

         .banner-uploader:hover .upload-btn {
             opacity: 1;
         }
     </style>

     <div class="container-xxl flex-grow-1 container-p-y">
         <div class="row g-6">
             <div class="col-md-12">
                 <div class="card">
                     <form id="submitsliderimgform">
                         <h5 class="card-header" style="line-height: 24px;"><span>Banner ( Banner Size - 1600 X 500 )</span>
                             <br><small>Slider Image Provide by Actifyy Global</small>
                         </h5>

                         <div class="card-body">
                             <div class="row">
                                 @foreach ($BannerData as $row)
                                     <div class="col-lg-4 mb-4">
                                         <a href="javascript:void(0);">
                                             <div class="banner-uploader">
                                                 <img src="{{ config('app.url') }}resources/assets/upload/banner_img/{{ $row->img_nm }}"
                                                     alt="img">
                                                 <div class="upload-btn"><a href="javascript:void(0);"
                                                         onclick="DeleteBanner({{ $row->banner_id }},'{{ $row->img_nm }}')"
                                                         style="color: #fff;"><i class="fa fa-trash"></i> Delete</a></div>
                                             </div>
                                         </a>
                                     </div>
                                 @endforeach


                                 <div class="col-lg-4">
                                     <a href="javascript:void(0);"
                                         onclick="document.getElementById('UploadBannerFile').click();">
                                         <div class="banner-uploader">
                                             <img id="LoadBannerImg"
                                                 src="{{ config('app.url') }}resources/admin-assets/img/image-upload-1.png"
                                                 alt="img" style="width: 100%;height:200px;">
                                         </div>
                                         <input type="file" style="visibility: hidden" id="UploadBannerFile"
                                             name="UploadBannerFile" onchange="image_show(0,this, 'LoadBannerImg')">
                                     </a>
                                 </div>
                             </div>
                         </div>
                     </form>
                 </div>
             </div>
         </div>
     </div>


     <script>
         function DeleteBanner(id, img_nm) {
             Swal.fire({
                 title: 'Are you sure?',
                 text: "Are you sure to delete Color?",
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
                         'id': id,
                         'img_nm': img_nm,
                         'flag': 'D'
                     }

                     loaderShow();

                     $.ajaxSetup({
                         headers: {
                             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                         }
                     });

                     $.ajax({
                         type: "POST",
                         url: base_url + "banner-action",
                         data: data,
                         dataType: "json",
                         success: function(response) {
                             loaderHide();
                             if (response.status == '1') {
                                 toastr.success(response.message, 'Success');

                                 location.reload();

                             } else if (response.status == '0') {
                                 toastr.error(response.message, 'Error');
                             }
                         }
                     });
                     return false;
                 }
             });
         }


         function image_show(id, input, preview_id) {
             if (input.files && input.files[0]) {
                 var reader = new FileReader();
                 reader.onload = function(e) {
                     var setimg = document.getElementById(preview_id).src = e.target.result;
                     loaderShow()
                     setTimeout(function() {
                         upload_images(preview_id);
                     }, 3000);
                 };
                 reader.readAsDataURL(input.files[0]);

             }
         }

         function upload_images(preview_id) {
             var image_src = document.getElementById(preview_id);
             var image = compress(image_src, 100, 'image/webp', 1600, 800).src;
             image = image.split(",")[1];

             var data = {
                 'image': image,
                 'flag': 'A'
             }

             loaderShow()

             $.ajaxSetup({
                 headers: {
                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                 }
             });

             $.ajax({
                 type: "POST",
                 url: base_url + "banner-action",
                 data: data,
                 dataType: "json",
                 success: function(response) {
                     loaderHide()
                     if (response.status == '1') {
                         toastr.success(response.message, 'Success');

                         location.reload();

                     } else if (response.status == '0') {
                         toastr.error(response.message, 'Error');
                     }
                 }
             });
             return false;
         }
     </script>
 @endsection
