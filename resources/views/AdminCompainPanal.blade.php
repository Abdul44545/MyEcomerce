@include('AdminHeader')

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Campaigns | Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root {
      --primary-color: #4361ee;
      --primary-light: #e0e5ff;
      --secondary-color: #3f37c9;
      --success-color: #38b000;
      --warning-color: #ff9e00;
      --danger-color: #ef233c;
      --info-color: #4cc9f0;
      --light-bg: #f8f9fa;
      --dark-text: #2b2d42;
      --gray-text: #6c757d;
      --card-shadow: 0 4px 20px rgba(0,0,0,0.08);
      --card-radius: 12px;
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    body {
      background-color: #f5f7ff;
      font-family: 'Poppins', sans-serif;
      color: var(--dark-text);
      line-height: 1.6;
    }
    
    .container{
        margin-left: 300px !important;
        max-width: calc(100% - 320px);
        padding: 0 20px;
    }
    
    .page-header {
      border-bottom: none;
      padding-bottom: 15px;
      margin: 20px 0 30px;
    }
    
    .page-header h2 {
      font-weight: 700;
      font-size: 1.8rem;
      color: var(--dark-text);
      display: flex;
      align-items: center;
    }
    
    .page-header p {
      color: var(--gray-text);
      font-size: 0.95rem;
    }
    
    /* Campaign Cards */
    .campaign-card {
      transition: var(--transition);
      border: none;
      border-radius: var(--card-radius);
      overflow: hidden;
      margin-bottom: 25px;
      box-shadow: var(--card-shadow);
      background: white;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    
    .campaign-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(67, 97, 238, 0.15);
    }
    
    .campaign-img-container {
      height: 180px;
      overflow: hidden;
      position: relative;
    }
    
    .campaign-img {
      height: 100%;
      width: 100%;
      object-fit: cover;
      transition: var(--transition);
    }
    
    .campaign-card:hover .campaign-img {
      transform: scale(1.05);
    }
    
    .campaign-body {
      padding: 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    
    .campaign-title {
      font-weight: 600;
      font-size: 1.2rem;
      margin-bottom: 12px;
      color: var(--dark-text);
    }
    
    .campaign-meta {
      font-size: 0.85rem;
      color: var(--gray-text);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
    }
    
    .campaign-meta i {
      margin-right: 8px;
      width: 16px;
      text-align: center;
    }
    
    .campaign-value {
      font-weight: 600;
      color: var(--dark-text);
      margin-top: 5px;
    }
    
    .campaign-actions {
      margin-top: auto;
      padding-top: 15px;
      display: flex;
      gap: 10px;
    }
    
    .status-badge {
      font-weight: 500;
      font-size: 0.75rem;
      padding: 5px 12px;
      border-radius: 50px;
      color: white;
      position: absolute;
      top: 15px;
      right: 15px;
      z-index: 1;
    }
    
    .status-badge.active {
      background-color: var(--success-color);
    }
    
    .status-badge.inactive {
      background-color: var(--danger-color);
    }
    
    /* Stats Cards */
    .stats-card {
      border-radius: var(--card-radius);
      border: none;
      box-shadow: var(--card-shadow);
      background: white;
      transition: var(--transition);
      padding: 20px;
      height: 100%;
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .stats-icon {
      font-size: 1.8rem;
      background: var(--primary-light);
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 12px;
      color: var(--primary-color);
      margin-bottom: 15px;
    }
    
    .stats-value {
      font-size: 1.8rem;
      font-weight: 700;
      color: var(--dark-text);
      margin-bottom: 5px;
    }
    
    .stats-label {
      font-size: 0.85rem;
      color: var(--gray-text);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    /* Search and Filter */
    .search-box {
      border-radius: 8px;
      padding: 10px 15px;
      border: 1px solid #e0e0e0;
      height: 45px;
      transition: var(--transition);
    }
    
    .search-box:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }
    
    .search-btn {
      border-radius: 8px;
      background-color: var(--primary-color);
      color: white;
      padding: 0 20px;
      border: none;
      transition: var(--transition);
    }
    
    .search-btn:hover {
      background-color: var(--secondary-color);
    }
    
    /* Buttons */
    .btn-primary {
      background-color: var(--primary-color);
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 500;
      transition: var(--transition);
    }
    
    .btn-primary:hover {
      background-color: var(--secondary-color);
      transform: translateY(-2px);
    }
    
    .btn-outline-secondary {
      border-radius: 8px;
      padding: 8px 15px;
      font-weight: 500;
    }
    
    .btn-outline-danger {
      border-radius: 8px;
      padding: 8px 15px;
      font-weight: 500;
    }
    
    /* Modal Styles */
    .modal-content {
      border-radius: 12px;
      border: none;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .modal-header {
      background-color: var(--primary-color);
      color: white;
      border-radius: 12px 12px 0 0 !important;
      padding: 15px 20px;
    }
    
    .modal-title {
      font-weight: 600;
    }
    
    .modal-body {
      padding: 25px;
    }
    
    /* Form Styles */
    .form-control, .form-select {
      border-radius: 8px;
      padding: 10px 15px;
      border: 1px solid #e0e0e0;
      transition: var(--transition);
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }
    
    .form-label {
      font-weight: 500;
      margin-bottom: 8px;
      color: var(--dark-text);
    }
    
    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 50px 20px;
      border-radius: var(--card-radius);
      background-color: white;
      box-shadow: var(--card-shadow);
    }
    
    .empty-state-icon {
      font-size: 4rem;
      color: #e0e0e0;
      margin-bottom: 20px;
    }
    
    .empty-state-text {
      color: var(--gray-text);
      margin-bottom: 25px;
      font-size: 1rem;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
      .container {
        margin-left: 0 !important;
        max-width: 100%;
        padding: 15px;
      }
      
      .stats-card {
        margin-bottom: 15px;
      }
    }
    
    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
      animation: fadeIn 0.5s ease-out forwards;
    }
    
    /* Custom Badges */
    .badge-value {
      background-color: var(--primary-light);
      color: var(--primary-color);
      padding: 5px 10px;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.85rem;
    }
    
    /* Section Titles */
    .section-title {
      font-weight: 600;
      color: var(--dark-text);
      margin-bottom: 20px;
      position: relative;
      padding-bottom: 10px;
      font-size: 1.3rem;
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 50px;
      height: 3px;
      background: var(--primary-color);
      border-radius: 3px;
    }
    
    /* Tab Content */
    .tab-content {
      background: white;
      border-radius: var(--card-radius);
      padding: 25px;
      box-shadow: var(--card-shadow);
      margin-top: 15px;
    }
    
    /* Hover Effects */
    .hover-scale {
      transition: var(--transition);
    }
    
    .hover-scale:hover {
      transform: scale(1.03);
    }
    
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
      background: var(--primary-color);
      border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: var(--secondary-color);
    }
  </style>
</head>
<body>

<div class="container py-4">
  <!-- Page Header with Stats -->
  <div class="page-header">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 class="mb-2"><i class="fas fa-bullhorn me-2" style="color: var(--primary-color);"></i>Marketing Campaigns</h2>
        <p class="text-muted mb-0">Manage and analyze your marketing campaigns</p>
      </div>
      <div class="col-md-6 text-md-end">
        <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
          <i class="fas fa-plus me-2"></i>Create Campaign
        </button>
      </div>
    </div>
  </div>
  
  <!-- Stats Cards -->
  <div class="row mb-4 g-4">
    <div class="col-md-3">
      <div class="stats-card fade-in" style="animation-delay: 0.1s;">
        <div class="stats-icon">
          <i class="fas fa-fire"></i>
        </div>
        <div class="stats-value">{{$totalCompaince}}</div>
        <div class="stats-label">Active Campaigns</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card fade-in" style="animation-delay: 0.2s;">
        <div class="stats-icon">
          <i class="fas fa-pause"></i>
        </div>
        <div class="stats-value">{{$totalCompainceUnActive}}</div>
        <div class="stats-label">Inactive Campaigns</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card fade-in" style="animation-delay: 0.3s;">
        <div class="stats-icon">
          <i class="fas fa-box-open"></i>
        </div>
        <div class="stats-value">{{count($getCompains)}}</div>
        <div class="stats-label">Total Campaigns</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card fade-in" style="animation-delay: 0.4s;">
        <div class="stats-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stats-value">-</div>
        <div class="stats-label">Avg. Performance</div>
      </div>
    </div>
  </div>

  <!-- Campaign List Section -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="section-title">
        <i class="fas fa-list me-2"></i>All Campaigns
      </div>
      
      <!-- Search and Filter -->
      <div class="row mb-4 g-3">
        <div class="col-md-8">
          <div class="input-group">
            <input type="text" class="form-control search-box" placeholder="Search campaigns by name, product...">
            <button class="btn search-btn" type="button">
              <i class="fas fa-search me-1"></i> Search
            </button>
          </div>
        </div>
      
      </div>
      
      <!-- Campaigns Grid -->
      <div class="row g-4">
        @foreach($getCompains as $Compain)
          <div class="col-md-6 col-lg-4">
            <div class="campaign-card fade-in">
              <div class="campaign-img-container">
                <img src="{{ asset('storage/' . $Compain->product->image1) }}" class="campaign-img" alt="{{ $Compain->name }}">
                <span class="status-badge {{ $Compain->status === 'active' ? 'active' : 'inactive' }}">{{ $Compain->status }}</span>
              </div>
              <div class="campaign-body">
                <h5 class="campaign-title">{{ $Compain->name }}</h5>
                
                <div class="campaign-meta">
                  <i class="far fa-calendar-alt"></i>
                  Created: {{ $Compain->created_at->format('M d, Y') }}
                </div>
                
                <div class="campaign-meta">
                  <i class="fas fa-tags"></i>
                  Category: {{ $Compain->product->category ?? 'N/A' }}
                </div>
                
                <div class="mt-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Affiliate Value:</span>
                    <span class="badge-value">{{ $Compain->Afiliatar_value }} $</span>
                  </div>
                </div>
                
                <div class="campaign-actions">
                  <button class="ViewCompainbtn btn btn-outline-secondary btn-sm flex-grow-1" data-id="{{ $Compain->id }}">
                    <i class="fas fa-edit me-1"></i> Edit
                  </button>
                  <button class="btn btn-outline-danger btn-sm delete-product-btn" data-id="{{ $Compain->id }}" title="Delete">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        @endforeach
        
        @if(count($getCompains) === 0)
          <div class="col-12">
            <div class="empty-state">
              <i class="fas fa-bullhorn empty-state-icon"></i>
              <h5>No Campaigns Found</h5>
              <p class="empty-state-text">You haven't created any campaigns yet. Get started by creating your first campaign.</p>
              <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
                <i class="fas fa-plus me-2"></i>Create Campaign
              </button>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- View Product Modal -->
<div class="modal fade" id="viewProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-eye me-2"></i> Campaign Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="productDetailsContent">
        <div class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-3">Loading campaign details...</p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Create Campaign Modal -->
<div class="modal fade" id="createCampaignModal" tabindex="-1" aria-labelledby="createCampaignModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="createCampaignModalLabel"><i class="fas fa-bullhorn me-2"></i>Create New Campaign</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form method="POST" id="CreateCompainForm">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold"><i class="fas fa-heading me-2"></i>Campaign Title</label>
              <input type="text" class="form-control" name="name" placeholder="e.g., Summer Sale" required>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold"><i class="fas fa-box me-2"></i>Select Product</label>
              <select class="form-select" name="product_id" required>
                <option disabled selected>Select Product</option>
                @foreach ($products as $product)
                  <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->category }})</option>
                @endforeach
              </select>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold"><i class="fas fa-dollar-sign me-2"></i>Affiliate Value</label>
              <input type="number" name="AfiliatarV" class="form-control" placeholder="e.g., 10 or 500" required>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold"><i class="fas fa-info-circle me-2"></i>Status</label>
              <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
            
            <div class="col-12">
              <label class="form-label fw-semibold"><i class="fas fa-align-left me-2"></i>Description</label>
              <textarea class="form-control" name="description" rows="3" placeholder="Describe your campaign..." required></textarea>
            </div>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success" id="CreateCompainbtn">
            <i class="fas fa-check-circle me-2"></i>Create Campaign
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Create Campaign Form Submission
$('#CreateCompainbtn').click(function (e) {
    e.preventDefault();

    const form = $('#CreateCompainForm');

    if (!form[0].checkValidity()) {
        form.addClass('was-validated');
        return;
    }

    let data = form.serialize();

    $.ajax({
        url: "{{ route('compain.store') }}",  
        method: 'POST',
        data: data,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                // Close modal and reset form
                var myModalEl = document.getElementById('createCampaignModal');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                modal.hide();

                form[0].reset();
                form.removeClass('was-validated');
                
                // Reload the page to see the new campaign
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Notice!',
                    text: response.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON?.message || 'Something went wrong.'
            });
        }
    });
});

// View Campaign Details
$(document).on('click', '.ViewCompainbtn', function() {
    var productId = $(this).data('id');
    var url = '{{ route("ViewCompain", ":id") }}'.replace(':id', productId);
    
    // Show loading state
    $('#productDetailsContent').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Loading campaign details...</p>
        </div>
    `);
    
    $('#viewProductModal').modal('show');
    
    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            $('#productDetailsContent').html(response);
        },
        error: function(xhr) {
            $('#productDetailsContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Failed to load campaign details. Please try again.
                </div>
            `);
        }
    });
});

// Delete Campaign
$(document).on('click', '.delete-product-btn', function () {
    var productId = $(this).data('id');
    var $button = $(this);
    var url = "{{ route('CompaneDeleteSeller', ':id') }}".replace(':id', productId);
    var token = $('meta[name="csrf-token"]').attr('content');

    Swal.fire({
        title: 'Are you sure?',
        text: "This will permanently delete the campaign and its data!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token
                },
                beforeSend: function () {
                    $button.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                },
                success: function (response) {
                    if (response.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        
                        // Fade out and remove the card
                        $button.closest('.campaign-card').fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if no campaigns left
                            if ($('.campaign-card').length === 0) {
                                $('.campaigns-grid').html(`
                                    <div class="col-12">
                                        <div class="empty-state">
                                            <i class="fas fa-bullhorn empty-state-icon"></i>
                                            <h5>No Campaigns Found</h5>
                                            <p class="empty-state-text">You haven't created any campaigns yet. Get started by creating your first campaign.</p>
                                            <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
                                                <i class="fas fa-plus me-2"></i>Create Campaign
                                            </button>
                                        </div>
                                    </div>
                                `);
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message || 'Delete failed.'
                        });
                        $button.html('<i class="fas fa-trash"></i>').prop('disabled', false);
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong.'
                    });
                    $button.html('<i class="fas fa-trash"></i>').prop('disabled', false);
                }
            });
        }
    });
});

// Search functionality
$('.search-box').on('keyup', function() {
    var searchTerm = $(this).val().toLowerCase();
    
    $('.campaign-card').each(function() {
        var cardText = $(this).text().toLowerCase();
        if (cardText.indexOf(searchTerm) > -1) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
</script>

</body>
</html>