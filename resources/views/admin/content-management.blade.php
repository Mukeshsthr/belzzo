@extends('admin.include.layout')
@section('admin-content')
    <script>
        page_active_id = "Content-Management";
    </script>

<style>
   .features-section-card{
 border: 3px solid #acacac;
    border-radius: 12px;
    }
</style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6">
            <div class="col-md-12">
                <div class="card">
                    <h5 class="card-header">Content Management</h5>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible mx-4 mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible mx-4 mt-3" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.content-management.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="card-body">
                            <!-- Hero Banner Section -->
                            <h6 class="mb-3">Animated Hero Section <small class="text-muted">(Homepage – "BELZZO / LITTLE DREAMERS" text)</small></h6>
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="animated_title" class="form-label">Title <small class="text-muted">(e.g. BELZZO)</small></label>
                                    <input type="text" class="form-control" id="animated_title" name="animated_title" 
                                           value="{{ old('animated_title', $heroBanner->animated_title ?? 'BELZZO') }}" 
                                           maxlength="255" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="animated_subtitle" class="form-label">Subtitle <small class="text-muted">(e.g. LITTLE DREAMERS)</small></label>
                                    <input type="text" class="form-control" id="animated_subtitle" name="animated_subtitle" 
                                           value="{{ old('animated_subtitle', $heroBanner->animated_subtitle ?? 'LITTLE DREAMERS') }}" 
                                           maxlength="500" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Features Section -->
                            <h6 class="mb-3">Features Section</h6>
                            
                            @if($features && $features->count() > 0)
                                @foreach($features as $feature)
                                    <div class="card mb-3">
                                        <div class="card-body features-section-card">
                                            <h6 class="card-title">Feature #{{ $loop->iteration }}</h6>
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label for="features_{{ $feature->id }}_image" class="form-label">Image (32x32)</label>
                                                    <input type="file" class="form-control feature-image-input" 
                                                           id="features_{{ $feature->id }}_image" 
                                                           name="features[{{ $feature->id }}][image]" 
                                                           accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                                                           data-preview-id="preview_{{ $feature->id }}">
                                                    <small class="text-muted d-block">Recommended size: 32x32px, Max 2MB</small>
                                                    
                                                    <div class="mt-2" id="preview_{{ $feature->id }}">
                                                        @if($feature->image)
                                                            <img src="{{ asset('resources/assets/upload/features/' . $feature->image) }}" 
                                                                 alt="{{ $feature->title }}" 
                                                                 class="img-thumbnail"
                                                                 style="width: 50px; height: 50px; object-fit: cover; display: block;">
                                                            <small class="text-muted">Current Image</small>
                                                        @else
                                                            <div class="text-muted">No image uploaded</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="features_{{ $feature->id }}_title" class="form-label">Title</label>
                                                    <input type="text" class="form-control" 
                                                           id="features_{{ $feature->id }}_title" 
                                                           name="features[{{ $feature->id }}][title]" 
                                                           value="{{ old('features.'.$feature->id.'.title', $feature->title) }}" 
                                                           maxlength="255" required>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="features_{{ $feature->id }}_desc1" class="form-label">Description</label>
                                                    <textarea class="form-control" 
                                                              id="features_{{ $feature->id }}_desc1" 
                                                              name="features[{{ $feature->id }}][description_line_1]" 
                                                              rows="3" maxlength="500" required>{{ old('features.'.$feature->id.'.description_line_1', $feature->description_line_1) }}</textarea>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="features_{{ $feature->id }}_order" class="form-label">Display Order</label>
                                                    <input type="number" class="form-control" 
                                                           id="features_{{ $feature->id }}_order" 
                                                           name="features[{{ $feature->id }}][display_order]" 
                                                           value="{{ old('features.'.$feature->id.'.display_order', $feature->display_order) }}" 
                                                           min="0" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="features_{{ $feature->id }}_status" class="form-label">Status</label>
                                                    <select class="form-select" 
                                                            id="features_{{ $feature->id }}_status" 
                                                            name="features[{{ $feature->id }}][status]" required>
                                                        <option value="1" {{ old('features.'.$feature->id.'.status', $feature->status) == 1 ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ old('features.'.$feature->id.'.status', $feature->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>

                                                
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">
                                    No features found. Please add features to the database first.
                                </div>
                            @endif

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInputs = document.querySelectorAll('.feature-image-input');
    
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const previewId = this.getAttribute('data-preview-id');
            const previewContainer = document.getElementById(previewId);
            
            if (file && previewContainer) {
                // Validate file size (2MB max)
                if (file.size > 2048 * 1024) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    return;
                }
                
                // Validate file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPG, PNG, GIF, or WebP)');
                    this.value = '';
                    return;
                }
                
                // Create preview
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewContainer.innerHTML = `
                        <img src="${event.target.result}" 
                             alt="Preview" 
                             class="img-thumbnail"
                             style="width: 100px; height: 100px; object-fit: cover; display: block;">
                        <small class="text-success">New Image (will be resized to 32x32)</small>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    });
});
</script>
@endpush
