@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Hero-Banner";
    </script>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6">
            <div class="col-md-12">
                <div class="card">
                    <h5 class="card-header">Hero Banner Section</h5>
                    <div class="card-body">

                        {{-- Title & Description --}}
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Title <small class="text-muted">(plain part)</small></label>
                                <input type="text" id="hb_title" class="form-control"
                                    value="{{ $heroBanner->title ?? '' }}" placeholder="e.g. Aero">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Title Highlight <small class="text-muted">(accent/colored part)</small></label>
                                <input type="text" id="hb_title_highlight" class="form-control"
                                    value="{{ $heroBanner->title_highlight ?? '' }}" placeholder="e.g. Flex">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label">Description</label>
                                <textarea id="hb_description" class="form-control" rows="3"
                                    placeholder="Short description shown below the title">{{ $heroBanner->description ?? '' }}</textarea>
                            </div>
                        </div>

                        <hr>

                        {{-- 4 Feature Boxes --}}
                        <h6 class="mb-3 mt-3">Feature Boxes <small class="text-muted">(4 fixed points)</small></h6>
                        <div class="row mb-3">
                            @foreach ([1,2,3,4] as $n)
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body">
                                        <h6 class="card-title mb-2">Point {{ $n }}</h6>
                                        <div class="mb-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" id="hb_point{{ $n }}_title" class="form-control"
                                                value="{{ $heroBanner->{'point'.$n.'_title'} ?? '' }}"
                                                placeholder="e.g. Feather Light">
                                        </div>
                                        <div>
                                            <label class="form-label">Description</label>
                                            <input type="text" id="hb_point{{ $n }}_desc" class="form-control"
                                                value="{{ $heroBanner->{'point'.$n.'_desc'} ?? '' }}"
                                                placeholder="Short feature description">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <hr>

                        {{-- Button --}}
                        <h6 class="mb-3 mt-3">Button</h6>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Button Text</label>
                                <input type="text" id="hb_button_text" class="form-control"
                                    value="{{ $heroBanner->button_text ?? '' }}" placeholder="e.g. Shop Aero Flex">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Button Link</label>
                                <input type="text" id="hb_button_link" class="form-control"
                                    value="{{ $heroBanner->button_link ?? '' }}" placeholder="e.g. /shop">
                            </div>
                        </div>

                        <hr>

                        {{-- Image --}}
                        <h6 class="mb-3 mt-3">Section Image</h6>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Upload Image
                                    <small class="text-muted">(Recommended: 600×700 px, PNG/JPG, max 2 MB)</small>
                                </label>
                                <input type="file" id="hb_image_file" class="form-control"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                    onchange="previewHeroBannerImage(this)">
                                <input type="hidden" id="hb_img_value" value="0">
                                <input type="hidden" id="hb_image_base64" value="">
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <div id="hb_image_preview_wrap">
                                    @if(!empty($heroBanner->image))
                                        <img id="hb_image_preview"
                                            src="{{ config('app.url') }}resources/assets/upload/hero_img/{{ $heroBanner->image }}"
                                            alt="Hero image" style="max-height:180px;border-radius:8px;border:1px solid #ddd;">
                                    @else
                                        <img id="hb_image_preview" src="" alt=""
                                            style="max-height:180px;border-radius:8px;border:1px solid #ddd;display:none;">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-primary" onclick="SaveHeroBanner()">
                                    <i class="bx bx-save me-1"></i> Save Changes
                                </button>
                            </div>
                        </div>

                    </div>{{-- card-body --}}
                </div>{{-- card --}}
            </div>
        </div>
    </div>

    <script>
    /* ── Image preview ─────────────────────────────────────── */
    function previewHeroBannerImage(input) {
        if (!input.files || !input.files[0]) return;

        var file = input.files[0];
        var maxMB = 2;
        if (file.size > maxMB * 1024 * 1024) {
            toastr.error('Image must be smaller than ' + maxMB + ' MB.');
            input.value = '';
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            var base64Full = e.target.result;                       // data:image/png;base64,....
            var base64Data = base64Full.split(',')[1];              // strip prefix

            document.getElementById('hb_image_base64').value = base64Data;
            document.getElementById('hb_img_value').value    = '1';

            var preview = document.getElementById('hb_image_preview');
            preview.src   = base64Full;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    /* ── Save hero banner via AJAX ──────────────────────────── */
    function SaveHeroBanner() {
        var title           = document.getElementById('hb_title').value.trim();
        var title_highlight = document.getElementById('hb_title_highlight').value.trim();
        var description     = document.getElementById('hb_description').value.trim();
        var point1_title    = document.getElementById('hb_point1_title').value.trim();
        var point1_desc     = document.getElementById('hb_point1_desc').value.trim();
        var point2_title    = document.getElementById('hb_point2_title').value.trim();
        var point2_desc     = document.getElementById('hb_point2_desc').value.trim();
        var point3_title    = document.getElementById('hb_point3_title').value.trim();
        var point3_desc     = document.getElementById('hb_point3_desc').value.trim();
        var point4_title    = document.getElementById('hb_point4_title').value.trim();
        var point4_desc     = document.getElementById('hb_point4_desc').value.trim();
        var button_text     = document.getElementById('hb_button_text').value.trim();
        var button_link     = document.getElementById('hb_button_link').value.trim();
        var img_value       = document.getElementById('hb_img_value').value;
        var image_base64    = document.getElementById('hb_image_base64').value;

        if (!title) {
            toastr.error('Please enter a title.');
            return;
        }

        $.ajax({
            url:  '{{ route("admin.hero-banner.action") }}',
            type: 'POST',
            data: {
                _token:          '{{ csrf_token() }}',
                title:           title,
                title_highlight: title_highlight,
                description:     description,
                point1_title:    point1_title,
                point1_desc:     point1_desc,
                point2_title:    point2_title,
                point2_desc:     point2_desc,
                point3_title:    point3_title,
                point3_desc:     point3_desc,
                point4_title:    point4_title,
                point4_desc:     point4_desc,
                button_text:     button_text,
                button_link:     button_link,
                img_value:       img_value,
                image:           image_base64,
            },
            success: function (res) {
                if (res.status === 1) {
                    toastr.success(res.message);
                    // Reset the image change flag so a second save doesn't re-upload
                    document.getElementById('hb_img_value').value = '0';
                } else {
                    toastr.error(res.message || 'Something went wrong.');
                }
            },
            error: function () {
                toastr.error('Server error. Please try again.');
            }
        });
    }
    </script>
@endsection
