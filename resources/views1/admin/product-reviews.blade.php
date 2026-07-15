@extends('admin.include.layout')
@section('admin-content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Product Reviews Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Product Reviews Management</h5>
                <div>
                    <button type="button" class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#addReviewModal">
                        <i class="bx bx-plus"></i> Add Review
                    </button>
                    <button type="button" class="btn btn-sm btn-success" id="bulkApproveBtn" style="display:none;">
                        <i class="bx bx-check"></i> Bulk Approve
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" id="bulkRejectBtn" style="display:none;">
                        <i class="bx bx-x"></i> Bulk Reject
                    </button>
                </div>
            </div>
            
            <!-- Modern Tabs Design -->
            <div class="card-body">
                <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" data-status="0" onclick="filterByStatus('0')">
                                <i class="tf-icons bx bx-time-five me-1"></i>
                                New Requests <span class="badge bg-label-warning ms-1" id="count-pending">{{ $counts['pending'] }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-status="1" onclick="filterByStatus('1')">
                                <i class="tf-icons bx bx-check-circle me-1"></i>
                                Approved <span class="badge bg-label-success ms-1" id="count-approved">{{ $counts['approved'] }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-status="2" onclick="filterByStatus('2')">
                                <i class="tf-icons bx bx-x-circle me-1"></i>
                                Rejected <span class="badge bg-label-danger ms-1" id="count-rejected">{{ $counts['rejected'] }}</span>
                            </button>
                        </li>
                    </ul>
                    
                    <!-- Search and Per Page -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-search"></i></span>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search by product, customer, or review...">
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <select class="form-select d-inline-block w-auto" id="perPageSelect">
                                <option value="10">10 entries</option>
                                <option value="25" selected>25 entries</option>
                                <option value="50">50 entries</option>
                                <option value="100">100 entries</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="tab-content p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="3%">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th width="5%">Sr. No.</th>
                                        <th width="15%">Product</th>
                                        <th width="12%">Customer</th>
                                        <th width="10%">Rating</th>
                                        <th width="20%">Review</th>
                                        <th width="8%">Image</th>
                                        <th width="10%">Date</th>
                                        <th width="10%">Status</th>
                                        <th width="12%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="reviewsTableBody">
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p class="mt-2">Loading reviews...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div id="paginationInfo"></div>
                            </div>
                            <div class="col-md-6">
                                <nav>
                                    <ul class="pagination justify-content-end" id="paginationLinks"></ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Detail Modal -->
    <div class="modal fade" id="reviewDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border: none; border-radius: 16px; overflow: hidden;">
                <div class="modal-body p-0" id="reviewDetailContent" style="max-height: 85vh; overflow-y: auto;"></div>
                <div class="modal-footer" id="reviewModalFooter" style="border-top: 1px solid #e2e8f0; background: #f8f9fa;"></div>
            </div>
        </div>
    </div>

    <!-- Add Review Modal -->
    <div class="modal fade" id="addReviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 16px; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 20px 30px;">
                    <h5 class="modal-title" style="color: white; font-weight: 700;"><i class="bx bx-message-add me-2"></i>Add Product Review</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addReviewForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" style="padding: 30px;">
                        <div class="row g-3">
                            <!-- Product -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Product <span class="text-danger">*</span></label>
                                <select class="form-select" id="ar_product_id" name="product_id" required>
                                    <option value="">-- Select Product --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->product_id }}">{{ $product->product_nm }} ({{ $product->product_cd }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Customer Name & Email -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="ar_name" name="name" placeholder="Enter customer name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="ar_email" name="email" placeholder="Enter email address" required>
                            </div>

                            <!-- Star Rating -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Rating <span class="text-danger">*</span></label>
                                <div class="star-rating-input" id="starRatingInput">
                                    <i class="bx bx-star star-icon" data-star="1"></i>
                                    <i class="bx bx-star star-icon" data-star="2"></i>
                                    <i class="bx bx-star star-icon" data-star="3"></i>
                                    <i class="bx bx-star star-icon" data-star="4"></i>
                                    <i class="bx bx-star star-icon" data-star="5"></i>
                                </div>
                                <input type="hidden" id="ar_star" name="star" value="0" required>
                                <small class="text-muted" id="starLabel">No rating selected</small>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="ar_status" name="status" required>
                                    <option value="0">Pending</option>
                                    <option value="1">Approved</option>
                                    <option value="2">Rejected</option>
                                </select>
                            </div>

                            <!-- Description -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Review Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="ar_description" name="description" rows="4" placeholder="Write the review description..." required></textarea>
                            </div>

                            <!-- Multiple Image Upload -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Review Images <small class="text-muted">(optional, max 5 images, 2MB each)</small></label>
                                <div class="ar-upload-zone" id="arUploadZone" style="position:relative; cursor:pointer; overflow:hidden;">
                                    <input type="file" id="ar_images" name="images[]" multiple accept="image/*" style="position:absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer; z-index:10; font-size:100px;">
                                    <i class="bx bx-cloud-upload" style="font-size: 36px; color: #667eea;"></i>
                                    <p class="mb-0 mt-2 fw-bold" style="color: #667eea;">Click to upload images</p>
                                    <small class="text-muted">JPG, PNG, WEBP — Max 2MB each</small>
                                </div>
                                <div class="ar-upload-preview mt-2" id="arUploadPreview"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #e2e8f0; background: #f8f9fa; padding: 15px 30px;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addReviewSubmitBtn">
                            <i class="bx bx-save me-1"></i> Save Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .review-image {
        max-width: 60px;
        max-height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
    .star-rating {
        color: #FFD700;
        font-size: 16px;
    }
    .nav-pills .nav-link {
        border-radius: 0.375rem;
        padding: 0.5rem 1.5rem;
        margin-right: 0.5rem;
    }
    .nav-pills .nav-link.active {
        background-color: #696cff;
        color: white;
    }
    
    /* Enhanced Admin Review Modal */
    .admin-modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        position: relative;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }
    
    .admin-modal-header h5 {
        color: white;
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .admin-modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .admin-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }
    
    .admin-rd-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding: 30px;
        background: #f8f9fa;
    }
    
    .admin-rd-left-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .admin-rd-right-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    /* Product Card */
    .admin-rd-product-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .admin-rd-card-title {
        font-size: 14px;
        font-weight: 700;
        color: #667eea;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .admin-rd-product-header {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .admin-rd-product-image-wrapper {
        flex-shrink: 0;
    }
    
    .admin-rd-product-main-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border: 3px solid #f1f5f9;
    }
    
    .admin-rd-product-info {
        flex: 1;
    }
    
    .admin-rd-product-name {
        font-size: 18px;
        font-weight: 700;
        color: #2d3748;
        margin: 0 0 6px;
        line-height: 1.3;
    }
    
    .admin-rd-product-code {
        font-size: 12px;
        color: #718096;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .admin-rd-product-meta {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .admin-rd-meta-item {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        border-left: 3px solid #667eea;
    }
    
    .admin-rd-meta-label {
        font-size: 10px;
        text-transform: uppercase;
        color: #a0aec0;
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    
    .admin-rd-meta-value {
        font-size: 14px;
        font-weight: 600;
        color: #2d3748;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .admin-rd-price-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
    }
    
    .admin-rd-price-current {
        font-size: 24px;
        font-weight: 800;
        color: #48bb78;
    }
    
    .admin-rd-price-original {
        font-size: 16px;
        color: #a0aec0;
        text-decoration: line-through;
    }
    
    .admin-rd-price-discount {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(72, 187, 120, 0.3);
    }
    
    /* Review Images Section */
    .admin-rd-image-section {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .admin-rd-main-image {
        width: 100%;
        max-height: 400px;
        object-fit: contain;
        border-radius: 12px;
        background: #f8f9fa;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .admin-rd-thumbnails {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        overflow-x: auto;
        padding: 5px 0;
    }
    
    .admin-rd-thumbnail {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        cursor: pointer;
        border: 3px solid transparent;
        transition: all 0.3s;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .admin-rd-thumbnail:hover {
        border-color: #667eea;
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .admin-rd-thumbnail.active {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    /* Rating Section */
    .admin-rd-rating-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .admin-rd-stars {
        display: flex;
        gap: 8px;
        color: #fbbf24;
        font-size: 36px;
        justify-content: center;
        margin-bottom: 12px;
        text-shadow: 0 2px 4px rgba(251, 191, 36, 0.3);
    }
    
    .admin-rd-rating-text {
        font-size: 18px;
        font-weight: 700;
        color: #2d3748;
    }
    
    /* Review Text */
    .admin-rd-review-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .admin-rd-review-label {
        font-size: 14px;
        font-weight: 700;
        color: #667eea;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .admin-rd-description {
        font-size: 15px;
        line-height: 1.8;
        color: #4a5568;
        white-space: pre-wrap;
    }
    
    /* Customer Info */
    .admin-rd-customer-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .admin-rd-author {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .admin-rd-author-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        border: 3px solid #f1f5f9;
    }
    
    .admin-rd-author-info {
        flex: 1;
    }
    
    .admin-rd-author-name {
        font-size: 18px;
        font-weight: 700;
        color: #2d3748;
        margin: 0 0 4px;
    }
    
    .admin-rd-author-email {
        font-size: 14px;
        color: #718096;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .admin-rd-author-verified {
        font-size: 13px;
        color: #48bb78;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .admin-rd-date {
        font-size: 13px;
        color: #718096;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .admin-rd-content {
            grid-template-columns: 1fr;
        }
        
        .admin-rd-product-meta {
            grid-template-columns: 1fr;
        }
    }

    /* Star Rating Input */
    .star-rating-input {
        display: flex;
        gap: 6px;
        cursor: pointer;
        padding: 8px 0;
    }
    .star-rating-input .star-icon {
        font-size: 30px;
        color: #d1d5db;
        transition: all 0.2s ease;
    }
    .star-rating-input .star-icon:hover,
    .star-rating-input .star-icon.hover {
        color: #fbbf24;
        transform: scale(1.15);
    }
    .star-rating-input .star-icon.active {
        color: #fbbf24;
    }

    /* Image Upload Zone */
    .ar-upload-zone {
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fafbff;
    }
    .ar-upload-zone:hover {
        border-color: #667eea;
        background: #f0f2ff;
    }
    .ar-upload-zone.dragover {
        border-color: #667eea;
        background: #eef0ff;
        transform: scale(1.01);
    }
    .ar-upload-placeholder p {
        font-size: 14px;
    }
    .ar-upload-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .ar-upload-thumb {
        position: relative;
        width: 80px;
        height: 80px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .ar-upload-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ar-upload-thumb .ar-remove-img {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #ef4444;
        color: white;
        border: none;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .ar-upload-thumb .ar-img-order {
        position: absolute;
        bottom: 2px;
        left: 2px;
        background: rgba(0,0,0,0.6);
        color: white;
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 6px;
    }
</style>
@endpush

@push('scripts')
<script>
    page_active_id = "Product-Reviews";
    
    let currentStatus = '0'; // Default to "New Requests" (Pending)
    let currentSearch = '';
    let currentPage = 1;
    let perPage = 25;
    let searchTimeout = null;

    $(document).ready(function() {
        fetchReviews();
        
        // Search with debounce
        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                currentSearch = $('#searchInput').val();
                currentPage = 1;
                fetchReviews();
            }, 500);
        });
        
        // Per page change
        $('#perPageSelect').on('change', function() {
            perPage = $(this).val();
            currentPage = 1;
            fetchReviews();
        });
        
        // Select all checkbox
        $('#selectAll').on('change', function() {
            $('.review-checkbox').prop('checked', $(this).prop('checked'));
            toggleBulkButtons();
        });
        
        // Individual checkbox
        $(document).on('change', '.review-checkbox', function() {
            toggleBulkButtons();
        });
        
        // Bulk approve
        $('#bulkApproveBtn').on('click', function() {
            bulkAction('approve');
        });
        
        // Bulk reject
        $('#bulkRejectBtn').on('click', function() {
            bulkAction('reject');
        });
    });

    function filterByStatus(status) {
        currentStatus = status;
        currentPage = 1;
        
        // Update active tab
        $('.nav-pills .nav-link').removeClass('active');
        $(`.nav-pills .nav-link[data-status="${status}"]`).addClass('active');
        
        fetchReviews();
    }

    function fetchReviews() {
        loaderShow();
        
        console.log('Fetching reviews with:', {
            status: currentStatus,
            search: currentSearch,
            page: currentPage,
            per_page: perPage
        });
        
        $.ajax({
            url: '{{ route("admin.reviews.list") }}',
            type: 'GET',
            data: {
                status: currentStatus,
                search: currentSearch,
                page: currentPage,
                per_page: perPage
            },
            success: function(response) {
                console.log('Response received:', response);
                loaderHide();
                
                if (response.success) {
                    renderTable(response.data);
                    renderPagination(response.pagination);
                    updateCounts(response.counts);
                } else {
                    console.error('Response not successful:', response);
                    toastr.error(response.message || 'Failed to load reviews', 'Error');
                    $('#reviewsTableBody').html('<tr><td colspan="10" class="text-center py-4 text-danger">Error: ' + (response.message || 'Failed to load reviews') + '</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                loaderHide();
                console.error('AJAX Error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                let errorMsg = 'Failed to load reviews';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.status === 404) {
                    errorMsg = 'API endpoint not found (404)';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error (500). Check Laravel logs.';
                } else if (xhr.status === 0) {
                    errorMsg = 'Network error. Check your connection.';
                }
                
                toastr.error(errorMsg, 'Error');
                $('#reviewsTableBody').html('<tr><td colspan="10" class="text-center py-4 text-danger">' + errorMsg + '<br><small>Check browser console for details</small></td></tr>');
            }
        });
    }

    function renderTable(data) {
        let html = '';
        
        if (data.length === 0) {
            html = '<tr><td colspan="10" class="text-center py-4">No reviews found</td></tr>';
        } else {
            data.forEach((review, index) => {
                html += `
                    <tr>
                        <td><input type="checkbox" class="form-check-input review-checkbox" value="${review.review_id}"></td>
                        <td>${(currentPage - 1) * perPage + index + 1}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                ${review.product_image ? `<img src="${review.product_image}" class="review-image me-2">` : ''}
                                <div>
                                    <strong>${review.product_name}</strong><br>
                                    <small class="text-muted">ID: ${review.product_id}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong>${review.customer_name}</strong><br>
                            <small class="text-muted">${review.customer_email}</small>
                        </td>
                        <td>
                            <div class="star-rating">
                                ${generateStars(review.rating)}
                                <span class="text-muted">(${review.rating})</span>
                            </div>
                        </td>
                        <td>${truncateText(review.review_text, 100)}</td>
                        <td>
                            ${review.review_image ? `<img src="${review.review_image}" class="review-image">` : '<span class="text-muted">No image</span>'}
                            ${review.images_count > 1 ? `<br><small class="badge bg-info">${review.images_count} images</small>` : ''}
                        </td>
                        <td>${review.date}</td>
                        <td>${review.status_badge}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewReview(${review.review_id})">
                                <i class="bx bx-show"></i> View
                            </button>
                            ${review.status != 1 ? `<button class="btn btn-sm btn-success" onclick="updateStatus(${review.review_id}, 1)"><i class="bx bx-check"></i></button>` : ''}
                            ${review.status != 2 ? `<button class="btn btn-sm btn-warning" onclick="updateStatus(${review.review_id}, 2)"><i class="bx bx-x"></i></button>` : ''}
                            <button class="btn btn-sm btn-danger" onclick="deleteReview(${review.review_id})"><i class="bx bx-trash"></i></button>
                        </td>
                    </tr>
                `;
            });
        }
        
        $('#reviewsTableBody').html(html);
    }

    function renderPagination(pagination) {
        // Info
        let info = `Showing ${pagination.from || 0} to ${pagination.to || 0} of ${pagination.total} entries`;
        $('#paginationInfo').html(info);
        
        // Links
        let links = '';
        
        if (pagination.last_page > 1) {
            // Previous
            links += `<li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                <a class="page-link" href="javascript:void(0)" onclick="changePage(${pagination.current_page - 1})">Previous</a>
            </li>`;
            
            // Pages
            for (let i = 1; i <= pagination.last_page; i++) {
                if (i === 1 || i === pagination.last_page || (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
                    links += `<li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                        <a class="page-link" href="javascript:void(0)" onclick="changePage(${i})">${i}</a>
                    </li>`;
                } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
                    links += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }
            
            // Next
            links += `<li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
                <a class="page-link" href="javascript:void(0)" onclick="changePage(${pagination.current_page + 1})">Next</a>
            </li>`;
        }
        
        $('#paginationLinks').html(links);
    }

    function updateCounts(counts) {
        $('#count-pending').text(counts.pending);
        $('#count-approved').text(counts.approved);
        $('#count-rejected').text(counts.rejected);
    }

    function changePage(page) {
        currentPage = page;
        fetchReviews();
    }

    function generateStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += i <= rating ? '<i class="bx bxs-star"></i>' : '<i class="bx bx-star"></i>';
        }
        return stars;
    }

    function truncateText(text, length) {
        return text.length > length ? text.substring(0, length) + '...' : text;
    }

    function viewReview(id) {
        loaderShow();
        
        console.log('Viewing review ID:', id);
        console.log('API URL:', '{{ url("admin/reviews/detail") }}/' + id);
        
        $.ajax({
            url: '{{ url("admin/reviews/detail") }}/' + id,
            type: 'GET',
            success: function(response) {
                loaderHide();
                console.log('Review detail response:', response);
                
                if (response.success) {
                    let review = response.data;
                    
                    // Header with close button
                    let html = '<div class="admin-modal-header">';
                    html += '<h5><i class="bx bxs-star"></i>Review Details</h5>';
                    html += '<button type="button" class="admin-modal-close" data-bs-dismiss="modal">&times;</button>';
                    html += '</div>';
                    
                    // Two column layout
                    html += '<div class="admin-rd-content">';
                    
                    // LEFT COLUMN
                    html += '<div class="admin-rd-left-column">';
                    
                    // Product Card
                    html += '<div class="admin-rd-product-card">';
                    html += '<div class="admin-rd-card-title"><i class="bx bx-package"></i>Product Information</div>';
                    html += '<div class="admin-rd-product-header">';
                    
                    if (review.product.image) {
                        html += '<div class="admin-rd-product-image-wrapper">';
                        html += `<img src="${review.product.image}" class="admin-rd-product-main-image" alt="Product">`;
                        html += '</div>';
                    }
                    
                    html += '<div class="admin-rd-product-info">';
                    html += `<div class="admin-rd-product-name">${review.product.name}</div>`;
                    html += `<div class="admin-rd-product-code"><i class="bx bx-barcode"></i>${review.product.code}</div>`;
                    
                    if (review.product.price) {
                        html += '<div class="admin-rd-price-wrapper">';
                        html += `<span class="admin-rd-price-current">₹${review.product.price.sell_price}</span>`;
                        if (review.product.price.mrp > review.product.price.sell_price) {
                            html += `<span class="admin-rd-price-original">₹${review.product.price.mrp}</span>`;
                            html += `<span class="admin-rd-price-discount">${review.product.price.discount}% OFF</span>`;
                        }
                        html += '</div>';
                    }
                    
                    html += '</div></div>';
                    
                    // Product Meta
                    html += '<div class="admin-rd-product-meta">';
                    html += '<div class="admin-rd-meta-item">';
                    html += '<div class="admin-rd-meta-label">Category</div>';
                    html += `<div class="admin-rd-meta-value"><i class="bx bx-category"></i>${review.product.category}</div>`;
                    html += '</div>';
                    
                    html += '<div class="admin-rd-meta-item">';
                    html += '<div class="admin-rd-meta-label">Subcategory</div>';
                    html += `<div class="admin-rd-meta-value"><i class="bx bx-folder"></i>${review.product.subcategory}</div>`;
                    html += '</div>';
                    
                    html += '<div class="admin-rd-meta-item">';
                    html += '<div class="admin-rd-meta-label">Product ID</div>';
                    html += `<div class="admin-rd-meta-value"><i class="bx bx-hash"></i>${review.product.id}</div>`;
                    html += '</div>';
                    
                    html += '<div class="admin-rd-meta-item">';
                    html += '<div class="admin-rd-meta-label">Status</div>';
                    html += `<div class="admin-rd-meta-value"><i class="bx bx-check-circle"></i>${review.status_text}</div>`;
                    html += '</div>';
                    html += '</div>';
                    
                    html += '</div>'; // End product card
                    
                    // Customer Card
                    html += '<div class="admin-rd-customer-card">';
                    html += '<div class="admin-rd-card-title"><i class="bx bx-user"></i>Customer Information</div>';
                    html += '<div class="admin-rd-author">';
                    html += `<div class="admin-rd-author-avatar">${review.customer.initial}</div>`;
                    html += '<div class="admin-rd-author-info">';
                    html += `<div class="admin-rd-author-name">${review.customer.name}</div>`;
                    html += `<div class="admin-rd-author-email"><i class="bx bx-envelope"></i>${review.customer.email}</div>`;
                    html += '<div class="admin-rd-author-verified"><i class="bx bx-check-circle"></i>Verified Purchase</div>';
                    html += '</div></div>';
                    html += `<div class="admin-rd-date"><i class="bx bx-calendar"></i>${review.date}</div>`;
                    html += '</div>';
                    
                    html += '</div>'; // End left column
                    
                    // RIGHT COLUMN
                    html += '<div class="admin-rd-right-column">';
                    
                    // Rating Card
                    html += '<div class="admin-rd-rating-card">';
                    html += '<div class="admin-rd-card-title"><i class="bx bxs-star"></i>Rating</div>';
                    html += '<div class="admin-rd-stars">';
                    for (let i = 1; i <= 5; i++) {
                        html += i <= review.rating ? '<i class="bx bxs-star"></i>' : '<i class="bx bx-star"></i>';
                    }
                    html += '</div>';
                    html += `<div class="admin-rd-rating-text">${review.rating} out of 5 Stars</div>`;
                    html += '</div>';
                    
                    // Review Text Card
                    html += '<div class="admin-rd-review-card">';
                    html += '<div class="admin-rd-review-label"><i class="bx bx-message-square-detail"></i>Customer Review</div>';
                    html += `<div class="admin-rd-description">${review.review_text}</div>`;
                    html += '</div>';
                    
                    // Review Images (if available)
                    if (review.images.length > 0) {
                        html += '<div class="admin-rd-image-section">';
                        html += '<div class="admin-rd-card-title"><i class="bx bx-image"></i>Review Images</div>';
                        html += `<img src="${review.images[0]}" class="admin-rd-main-image" id="adminRdMainImage" alt="Review Image">`;
                        
                        if (review.images.length > 1) {
                            html += '<div class="admin-rd-thumbnails">';
                            review.images.forEach((img, index) => {
                                html += `<img src="${img}" class="admin-rd-thumbnail ${index === 0 ? 'active' : ''}" 
                                         onclick="changeAdminMainImage(this, '${img}')" alt="Thumbnail ${index + 1}">`;
                            });
                            html += '</div>';
                        }
                        html += '</div>';
                    }
                    
                    html += '</div>'; // End right column
                    
                    html += '</div>'; // End content
                    
                    $('#reviewDetailContent').html(html);
                    
                    let footer = '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x me-1"></i>Close</button>';
                    if (review.status != 1) {
                        footer += ` <button type="button" class="btn btn-success" onclick="updateStatusFromModal(${id}, 1)"><i class="bx bx-check me-1"></i>Approve</button>`;
                    }
                    if (review.status != 2) {
                        footer += ` <button type="button" class="btn btn-danger" onclick="updateStatusFromModal(${id}, 2)"><i class="bx bx-x me-1"></i>Reject</button>`;
                    }
                    $('#reviewModalFooter').html(footer);
                    
                    $('#reviewDetailModal').modal('show');
                } else {
                    toastr.error(response.message || 'Failed to load review details', 'Error');
                }
            },
            error: function(xhr, status, error) {
                loaderHide();
                console.error('View review error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                let errorMsg = 'Failed to load review details';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.status === 404) {
                    errorMsg = 'Review not found';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error. Check logs.';
                }
                
                toastr.error(errorMsg, 'Error');
            }
        });
    }

    function updateStatus(id, status) {
        let action = status == 1 ? 'approve' : 'reject';
        
        Swal.fire({
            title: `${action.charAt(0).toUpperCase() + action.slice(1)} Review?`,
            text: `Are you sure you want to ${action} this review?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: `Yes, ${action}!`,
            customClass: {
                confirmButton: 'btn btn-primary me-3',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                performStatusUpdate(id, status);
            }
        });
    }

    function updateStatusFromModal(id, status) {
        $('#reviewDetailModal').modal('hide');
        setTimeout(() => updateStatus(id, status), 300);
    }
    
    function changeAdminMainImage(thumbnail, imageUrl) {
        // Update main image
        document.getElementById('adminRdMainImage').src = imageUrl;
        
        // Update active state on thumbnails
        document.querySelectorAll('.admin-rd-thumbnail').forEach(thumb => {
            thumb.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }

    function performStatusUpdate(id, status) {
        loaderShow();
        
        $.ajax({
            url: '{{ route("admin.reviews.status-update") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                review_id: id,
                status: status
            },
            success: function(response) {
                loaderHide();
                
                if (response.success) {
                    toastr.success(response.message, 'Success');
                    fetchReviews();
                } else {
                    toastr.error(response.message, 'Error');
                }
            },
            error: function() {
                loaderHide();
                toastr.error('Failed to update status', 'Error');
            }
        });
    }

    function deleteReview(id) {
        Swal.fire({
            title: 'Delete Review?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            customClass: {
                confirmButton: 'btn btn-danger me-3',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                loaderShow();
                
                $.ajax({
                    url: '{{ url("admin/reviews") }}/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        loaderHide();
                        
                        if (response.success) {
                            toastr.success(response.message, 'Success');
                            fetchReviews();
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    },
                    error: function() {
                        loaderHide();
                        toastr.error('Failed to delete review', 'Error');
                    }
                });
            }
        });
    }

    function toggleBulkButtons() {
        let checked = $('.review-checkbox:checked').length;
        if (checked > 0) {
            $('#bulkApproveBtn, #bulkRejectBtn').show();
        } else {
            $('#bulkApproveBtn, #bulkRejectBtn').hide();
        }
    }

    function bulkAction(action) {
        let ids = [];
        $('.review-checkbox:checked').each(function() {
            ids.push($(this).val());
        });
        
        if (ids.length === 0) {
            toastr.warning('Please select reviews', 'Warning');
            return;
        }
        
        Swal.fire({
            title: `Bulk ${action.charAt(0).toUpperCase() + action.slice(1)}?`,
            text: `${action.charAt(0).toUpperCase() + action.slice(1)} ${ids.length} selected reviews?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: `Yes, ${action}!`,
            customClass: {
                confirmButton: 'btn btn-primary me-3',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                loaderShow();
                
                $.ajax({
                    url: action === 'approve' ? '{{ route("admin.reviews.bulk-approve") }}' : '{{ route("admin.reviews.bulk-reject") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        review_ids: ids
                    },
                    success: function(response) {
                        loaderHide();
                        
                        if (response.success) {
                            toastr.success(response.message, 'Success');
                            $('#selectAll').prop('checked', false);
                            fetchReviews();
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    },
                    error: function() {
                        loaderHide();
                        toastr.error('Failed to perform bulk action', 'Error');
                    }
                });
            }
        });
    }

    // ── Add Review: Star Rating Interaction ──
    var uploadedFiles = [];
    var maxFiles = 5;
    var maxFileSize = 2 * 1024 * 1024;

    function removeImage(index) {
        uploadedFiles.splice(index, 1);
        renderPreviews();
    }

    function renderPreviews() {
        var $preview = $('#arUploadPreview');
        $preview.html('');
        uploadedFiles.forEach(function(file, index) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var thumb = '<div class="ar-upload-thumb">' +
                    '<img src="' + e.target.result + '" alt="Preview">' +
                    '<button type="button" class="ar-remove-img" onclick="removeImage(' + index + ')">&times;</button>' +
                    '<span class="ar-img-order">#' + (index + 1) + '</span>' +
                    '</div>';
                $preview.append(thumb);
            };
            reader.readAsDataURL(file);
        });
    }

    $(document).ready(function() {
        var $stars = $('#starRatingInput .star-icon');
        var $starInput = $('#ar_star');
        var $starLabel = $('#starLabel');
        var starNames = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];

        $stars.on('mouseenter', function() {
            var val = $(this).data('star');
            $stars.removeClass('hover');
            for (var i = 1; i <= val; i++) {
                $stars.eq(i - 1).addClass('hover');
            }
        });

        $stars.on('mouseleave', function() {
            $stars.removeClass('hover');
        });

        $stars.on('click', function() {
            var val = $(this).data('star');
            $starInput.val(val);
            $stars.removeClass('active');
            for (var i = 1; i <= val; i++) {
                $stars.eq(i - 1).addClass('active');
            }
            $starLabel.text(starNames[val] + ' (' + val + '/5)');
        });

        // ── Add Review Form Submit (with image upload) ──
        $('#addReviewForm').on('submit', function(e) {
            e.preventDefault();

            if ($starInput.val() == '0') {
                toastr.warning('Please select a star rating', 'Rating Required');
                return;
            }

            var $btn = $('#addReviewSubmitBtn');
            $btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i>Saving...');

            var formData = new FormData(this);

            var files = document.getElementById('ar_images').files;
            for (var i = 0; i < files.length; i++) {
                formData.append('images[]', files[i]);
            }

            // Also append any files from the custom uploader
            for (var i = 0; i < uploadedFiles.length; i++) {
                formData.append('images[]', uploadedFiles[i]);
            }

            $.ajax({
                url: '{{ route("admin.reviews.store") }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Save Review');
                    if (response.success) {
                        toastr.success(response.message, 'Success');
                        var modal = bootstrap.Modal.getInstance(document.getElementById('addReviewModal'));
                        modal.hide();
                        $('#addReviewForm')[0].reset();
                        $stars.removeClass('active');
                        $starInput.val('0');
                        $starLabel.text('No rating selected');
                        $('#arUploadPreview').html('');
                        uploadedFiles = [];
                        fetchReviews();
                    } else {
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html('<i class="bx bx-save me-1"></i> Save Review');
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to save review';
                    toastr.error(msg, 'Error');
                }
            });
        });

        // ── Image Upload Handler ──
        $('#arUploadZone').on('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('dragover');
        });
        $('#arUploadZone').on('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('dragover');
        });
        $('#arUploadZone').on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('dragover');
            handleFiles(e.originalEvent.dataTransfer.files);
        });

        $('#ar_images').on('change', function() {
            handleFiles(this.files);
            this.value = '';
        });

        function handleFiles(fileList) {
            for (var i = 0; i < fileList.length; i++) {
                var file = fileList[i];
                if (!file.type.startsWith('image/')) {
                    toastr.warning('Only image files are allowed', 'Invalid File');
                    continue;
                }
                if (file.size > maxFileSize) {
                    toastr.warning(file.name + ' exceeds 2MB limit', 'File Too Large');
                    continue;
                }
                if (uploadedFiles.length >= maxFiles) {
                    toastr.warning('Maximum 5 images allowed', 'Limit Reached');
                    break;
                }
                uploadedFiles.push(file);
            }
            renderPreviews();
        }

        // Reset on modal close
        $('#addReviewModal').on('hidden.bs.modal', function() {
            $('#addReviewForm')[0].reset();
            $stars.removeClass('active');
            $starInput.val('0');
            $starLabel.text('No rating selected');
            $('#arUploadPreview').html('');
            uploadedFiles = [];
        });
    });
</script>
@endpush
