@include('SellerHeader')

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
      --card-radius: 16px;
    }

    body {
      background-color: #f5f7ff;
      font-family: 'Poppins', sans-serif;
      color: var(--dark-text);
    }
    .container{
        margin-left: 300px !important;
    }
    .page-header {
      border-bottom: none;
      padding-bottom: 15px;
      margin-bottom: 30px;
    }
    
    .campaign-card {
      transition: all 0.3s ease;
      border: none;
      border-radius: var(--card-radius);
      overflow: hidden;
      margin-bottom: 25px;
      box-shadow: var(--card-shadow);
      background: white;
    }
    
    .campaign-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(67, 97, 238, 0.15);
    }
    
    .campaign-img {
      height: 180px;
      object-fit: cover;
      width: 100%;
    }
    
    .campaign-title {
      font-weight: 600;
      font-size: 1.1rem;
      margin-bottom: 10px;
      color: var(--primary-color);
    }
    
    .campaign-meta {
      font-size: 0.85rem;
      color: var(--gray-text);
      margin-bottom: 5px;
    }
    
    .status-badge {
      font-weight: 500;
      font-size: 0.75rem;
      padding: 5px 10px;
      border-radius: 50px;
      color: white;
    }
    
    .status-badge.active {
      background-color: var(--success-color);
    }
    
    .status-badge.upcoming {
      background-color: var(--warning-color);
    }
    
    .status-badge.ended {
      background-color: var(--gray-text);
    }
    
    .action-btn {
      border-radius: 50px;
      font-weight: 500;
      padding: 5px 15px;
      font-size: 0.85rem;
      transition: all 0.2s;
    }
    
    .action-btn:hover {
      transform: translateY(-2px);
    }
    
    .stats-card {
      border-radius: var(--card-radius);
      border: none;
      box-shadow: var(--card-shadow);
      background: white;
      transition: all 0.3s ease;
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
    }
    
    .stats-icon {
      font-size: 1.8rem;
      opacity: 0.9;
      background: var(--primary-light);
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 12px;
    }
    
    .stats-value {
      font-size: 1.8rem;
      font-weight: 700;
    }
    
    .stats-label {
      font-size: 0.85rem;
      color: var(--gray-text);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .search-box {
      border-radius: 50px;
      padding-left: 20px;
      border: 1px solid #dee2e6;
      height: 45px;
    }
    
    .search-btn {
      border-radius: 0 50px 50px 0;
      background-color: var(--primary-color);
      color: white;
      padding: 0 20px;
    }
    
    .filter-dropdown {
      border-radius: 50px;
    }
    
    .progress {
      height: 8px;
      border-radius: 4px;
      background-color: #e9ecef;
    }
    
    .progress-bar {
      background-color: var(--primary-color);
    }
    
    .chart-container {
      position: relative;
      height: 250px;
      width: 100%;
    }
    
    .section-title {
      font-weight: 600;
      color: var(--dark-text);
      margin-bottom: 20px;
      position: relative;
      padding-bottom: 10px;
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
    
    .nav-pills .nav-link.active {
      background-color: var(--primary-color);
    }
    
    .nav-pills .nav-link {
      color: var(--dark-text);
      border-radius: 50px;
      font-weight: 500;
    }
    
    .tab-content {
      background: white;
      border-radius: var(--card-radius);
      padding: 20px;
      box-shadow: var(--card-shadow);
    }
    
    .graph-card {
      background: white;
      border-radius: var(--card-radius);
      padding: 20px;
      box-shadow: var(--card-shadow);
      height: 100%;
    }
    
    .performance-metric {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    
    .metric-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      color: white;
    }
    
    .metric-value {
      font-weight: 700;
      font-size: 1.2rem;
    }
    
    .metric-label {
      font-size: 0.8rem;
      color: var(--gray-text);
    }
    
    .metric-change {
      font-size: 0.75rem;
      margin-left: 10px;
    }
    
    .metric-change.positive {
      color: var(--success-color);
    }
    
    .metric-change.negative {
      color: var(--danger-color);
    }
    
    .campaign-tabs {
      margin-bottom: 30px;
    }
    
    .empty-state {
      text-align: center;
      padding: 40px 0;
    }
    
    .empty-state-icon {
      font-size: 5rem;
      color: #dee2e6;
      margin-bottom: 20px;
    }
    
    .empty-state-text {
      color: var(--gray-text);
      margin-bottom: 20px;
    }
     .custom-select-box {
    border-radius: 0.5rem;
    padding: 0.6rem;
    border: 1px solid #ced4da;
    background-color: #f8f9fa;
    transition: all 0.3s ease;
  }

  .custom-select-box:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    background-color: #fff;
  }

  .form-label i {
    color: #0d6efd;
    margin-right: 5px;
  }
  </style>
</head>
<body>

<div class="container py-4">
  <!-- Page Header with Stats -->
  <div class="page-header">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 class="mb-0"><i class="fas fa-bullhorn me-2" style="color: var(--primary-color);"></i>Marketing Campaigns</h2>
        <p class="text-muted mb-0">Manage and track your marketing campaigns</p>
      </div>
      <div class="col-md-6 text-md-end">
<button class="btn btn-primary rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
  <i class="fas fa-plus me-2"></i>Create New Campaign
</button>      </div>
    </div>
  </div>
  
  <!-- Stats Cards -->
  <div class="row mb-4">
    <div class="col-md-3 mb-3">
      <div class="card stats-card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="me-3">
              <i class="fas fa-fire stats-icon" style="color: var(--danger-color);"></i>
            </div>
            <div>
              <div class="stats-value">{{$totalCompaince}}</div>
              <div class="stats-label">Active Campaigns</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">
      <div class="card stats-card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="me-3">
              <i class="fas fa-clock stats-icon" style="color: var(--warning-color);"></i>
            </div>
            <div>
              <div class="stats-value">{{$totalCompainceUnActive}}</div>
              <div class="stats-label">Upcoming</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-3">

    </div>
    <div class="col-md-3 mb-3">
    
    </div>
  </div>
  

  

  <!-- Campaign Tabs -->
<div class="row mb-4">
  <div class="col-12">
    
    <div class="tab-content mt-4" id="campaignTabsContent">
      <!-- Active Campaigns Tab -->
      <div class="tab-pane fade show active" id="active" role="tabpanel">
        <!-- Search and Filter -->
        <div class="row mb-4">
          <div class="col-md-8 mb-3">
         <form action="sellercampaigns.search" method="GET">
          <div class="input-group">
              <input type="text" name="query" class="form-control search-box" placeholder="Search campaigns...">
              <button class="btn search-btn" type="submit">
                  <i class="fas fa-search"></i>
              </button>
          </div>
        </form>
          </div>
         
        </div>

        <!-- Active Campaigns Grid -->
        <div class="row">
          @foreach($getCompains as $Compain)
            <div class="col-md-6 col-lg-4 mb-4">
              <div class="card campaign-card h-100">
                <div class="position-relative">
                  <img src="{{ asset('storage/' . $Compain->product->image1) }}" class="card-img-top campaign-img" alt="{{ $Compain->name }}">
                  <span class="position-absolute top-0 end-0 m-2">
                    <span class="badge status-badge active">{{$Compain->status}}</span>
                  </span>
                </div>
                <div class="card-body">
                  <h5 class="campaign-title">{{ $Compain->name }}</h5>
                  <p class="campaign-meta">
                    <i class="far fa-calendar-alt me-2"></i>
                    {{ $Compain->created_at->format('d M Y') }}
                  </p>
                  <p class="campaign-meta">
                    <i class="fas fa-tags me-2"></i>
                    {{ $Compain->product->category ?? 'N/A' }}
                  </p>
                  <div class="mb-3">
                    <strong>Affiliator Amount:</strong>
                    <p>{{ $Compain->Afiliatar_value }} $</p>
                  </div>
                  <button class="ViewCompainbtn btn btn-sm btn-outline-secondary" data-id="{{ $Compain->id }}">
                    <i class="fas fa-edit me-1"></i> Edit
                  </button>
 <button class="btn btn-sm btn-icon btn-outline-danger hover-scale delete-product-btn" 
        data-id="{{ $Compain->id }}" 
        title="Delete">
    <i class="fas fa-trash"></i>
</button>

                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Upcoming Campaigns Tab -->
      <div class="tab-pane fade" id="upcoming" role="tabpanel">
        <div class="empty-state text-center p-5 border rounded bg-light">
          <i class="fas fa-clock empty-state-icon fa-3x mb-3 text-secondary"></i>
          <h5>No Upcoming Campaigns</h5>
          <p class="text-muted">You don't have any upcoming campaigns scheduled yet.</p>
          <button class="btn btn-primary rounded-pill px-4 mt-3">
            <i class="fas fa-plus me-2"></i>Create New Campaign
          </button>
        </div>
      </div>

      <!-- Completed Campaigns Tab -->
      <div class="tab-pane fade" id="completed" role="tabpanel">
        <div class="empty-state text-center p-5 border rounded bg-light">
          <i class="fas fa-check-circle empty-state-icon fa-3x mb-3 text-success"></i>
          <h5>No Completed Campaigns</h5>
          <p class="text-muted">There are no completed campaigns at this time.</p>
        </div>
      </div>
    </div>
  </div>
</div>
        <div class="tab-pane fade" id="completed" role="tabpanel">
          <div class="row">
            <!-- Completed Campaign 1 -->
            <div class="col-md-6 col-lg-4">
              <div class="card campaign-card h-100">
                <div class="position-relative">
                  <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top campaign-img" alt="Spring Sale">
                  <span class="position-absolute top-0 end-0 m-2">
                    <span class="badge status-badge ended">Ended</span>
                  </span>
                </div>
                <div class="card-body">
                  <h5 class="campaign-title">Spring Clearance</h5>
                  <p class="campaign-meta"><i class="far fa-calendar-alt me-2"></i>Mar 1 - Apr 15, 2025</p>
                  <p class="campaign-meta"><i class="fas fa-tags me-2"></i>Seasonal</p>
                  
                  <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                      <small>Results</small>
                      <small>124% of goal</small>
                    </div>
                    <div class="progress">
                      <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                  </div>
                  
                  <div class="d-flex justify-content-between align-items-center">
                    <button class="btn btn-sm action-btn btn-outline-primary" onclick="viewCampaignDetails()">
                      <i class="far fa-eye me-1"></i> View
                    </button>
                    <div>
                      <button class="btn btn-sm action-btn btn-outline-success me-1" onclick="viewCampaignAnalytics()">
                        <i class="fas fa-chart-line me-1"></i> Stats
                      </button>
                      <button class="btn btn-sm action-btn btn-outline-secondary">
                        <i class="fas fa-redo me-1"></i> Repeat
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  

</div>
  <div class="modal fade" id="viewProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-eye me-2"></i> Product Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="productDetailsContent">
                <div class="row">
                    <div class="col-md-4">
                        <img id="productImage" src="" class="img-fluid rounded border hover-scale" alt="Product Image">
                    </div>
                    <div class="col-md-8">
                        <h5 id="productName" class="fw-bold mb-3"></h5>
                        <div class="d-flex align-items-center mb-2">
                            <span class="price-tag fw-bold fs-4 me-3" id="productPrice"></span>
                            <span class="badge bg-primary bg-opacity-10 text-primary" id="productStock"></span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted small">SKU:</span>
                            <span class="fw-semibold ms-2" id="productSKU"></span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted small">Category:</span>
                            <span class="fw-semibold ms-2" id="productCategory"></span>
                        </div>
                        <div>
                            <h6 class="mb-2">Description</h6>
                            <p class="text-muted" id="productDescription"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Create Campaign Modal -->
<div class="modal fade" id="createCampaignModal" tabindex="-1" aria-labelledby="createCampaignModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg rounded-4">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="createCampaignModalLabel"><i class="fas fa-bullhorn me-2"></i>Create New Campaign</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form method="POST" id="CreateCompainForm">
        <div class="modal-body p-4">
          <div class="row g-3">
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">📛 Campaign Title</label>
              <input type="text" class="form-control" name="name" placeholder="e.g., Summer Sale" required>
            </div>
            
            <div class="col-md-6">
              <label class="form-label fw-semibold">📦 Select Product</label>
              <select class="form-select" name="product_id" required>
                <option disabled selected>Select Product</option>
                @foreach ($products as $product)
                  <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->category }})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">💰Afiliatar Value</label>
              <input type="number" name="AfiliatarV" class="form-control" placeholder="e.g., 10 or 500" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">📝 Campaign Description</label>
              <textarea class="form-control" name="description" rows="3" placeholder="Write something about your campaign..." required></textarea>
            </div>
  <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" >Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="submit" class="btn btn-success w-100 fw-semibold rounded-pill py-2" id="CreateCompainbtn">
            <i class="fas fa-check-circle me-2"></i>Submit Campaign
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal for campaign analytics -->
<div class="modal fade" id="analyticsModal" tabindex="-1" aria-labelledby="analyticsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="analyticsModalLabel">Campaign Analytics: Summer Mega Sale</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row mb-4">
          <div class="col-md-3">
            <div class="card stats-card h-100">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="me-3">
                    <i class="fas fa-eye stats-icon" style="color: var(--primary-color);"></i>
                  </div>
                  <div>
                    <div class="stats-value">8,542</div>
                    <div class="stats-label">Impressions</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stats-card h-100">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="me-3">
                    <i class="fas fa-mouse-pointer stats-icon" style="color: var(--success-color);"></i>
                  </div>
                  <div>
                    <div class="stats-value">1,245</div>
                    <div class="stats-label">Clicks</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stats-card h-100">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="me-3">
                    <i class="fas fa-shopping-cart stats-icon" style="color: var(--info-color);"></i>
                  </div>
                  <div>
                    <div class="stats-value">312</div>
                    <div class="stats-label">Conversions</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="card stats-card h-100">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <div class="me-3">
                    <i class="fas fa-dollar-sign stats-icon" style="color: var(--warning-color);"></i>
                  </div>
                  <div>
                    <div class="stats-value">$5,842</div>
                    <div class="stats-label">Revenue</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row mb-4">
          <div class="col-md-8">
            <div class="graph-card">
              <h5 class="section-title">Daily Performance</h5>
              <div class="chart-container">
                <canvas id="dailyPerformanceChart"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="graph-card h-100">
              <h5 class="section-title">Traffic Sources</h5>
              <div class="chart-container">
                <canvas id="trafficChart"></canvas>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-md-6">
            <div class="graph-card">
              <h5 class="section-title">Top Performing Products</h5>
              <div class="chart-container">
                <canvas id="productsChart"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="graph-card">
              <h5 class="section-title">ROI by Channel</h5>
              <div class="chart-container">
                <canvas id="roiChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Export Report</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Performance Overview Chart
  const performanceCtx = document.getElementById('performanceChart').getContext('2d');
  const performanceChart = new Chart(performanceCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
      datasets: [
        {
          label: 'Impressions',
          data: [12500, 11000, 15000, 14000, 16000, 18500, 17500, 20000],
          borderColor: '#4361ee',
          backgroundColor: 'rgba(67, 97, 238, 0.1)',
          tension: 0.3,
          fill: true
        },
        {
          label: 'Conversions',
          data: [1200, 1000, 1500, 1300, 1800, 2200, 2000, 2500],
          borderColor: '#38b000',
          backgroundColor: 'rgba(56, 176, 0, 0.1)',
          tension: 0.3,
          fill: true
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
        },
        tooltip: {
          mode: 'index',
          intersect: false,
        }
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
  
  // Channel Performance Chart
  const channelCtx = document.getElementById('channelChart').getContext('2d');
  const channelChart = new Chart(channelCtx, {
    type: 'bar',
    data: {
      labels: ['Email', 'Social', 'Search', 'Direct', 'Referral'],
      datasets: [
        {
          label: 'Impressions',
          data: [3500, 5200, 4800, 2100, 1500],
          backgroundColor: 'rgba(67, 97, 238, 0.7)',
          borderRadius: 6
        },
        {
          label: 'Conversions',
          data: [420, 380, 510, 210, 120],
          backgroundColor: 'rgba(56, 176, 0, 0.7)',
          borderRadius: 6
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
        }
      },
      scales: {
        x: {
          grid: {
            display: false
          }
        },
        y: {
          beginAtZero: true
        }
      }
    }
  });
  
  // Conversion Funnel Chart
  const funnelCtx = document.getElementById('funnelChart').getContext('2d');
  const funnelChart = new Chart(funnelCtx, {
    type: 'doughnut',
    data: {
      labels: ['Impressions', 'Clicks', 'Add to Cart', 'Checkout', 'Purchase'],
      datasets: [{
        data: [10000, 3500, 1200, 600, 320],
        backgroundColor: [
          '#4361ee',
          '#3a0ca3',
          '#7209b7',
          '#f72585',
          '#4cc9f0'
        ],
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'right',
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              let label = context.label || '';
              if (label) {
                label += ': ';
              }
              if (context.parsed !== null) {
                const percentage = Math.round((context.parsed / 10000) * 100);
                label += context.parsed + ' (' + percentage + '%)';
              }
              return label;
            }
          }
        }
      }
    }
  });
  
  function viewCampaignDetails() {
    var campaignModal = new bootstrap.Modal(document.getElementById('campaignModal'));
    campaignModal.show();
  }
  
  function viewCampaignAnalytics() {
    // Initialize charts for the analytics modal
    initAnalyticsCharts();
    
    var analyticsModal = new bootstrap.Modal(document.getElementById('analyticsModal'));
    analyticsModal.show();
  }
  
  function initAnalyticsCharts() {
    // Daily Performance Chart
    const dailyCtx = document.getElementById('dailyPerformanceChart').getContext('2d');
    new Chart(dailyCtx, {
      type: 'line',
      data: {
        labels: ['Aug 1', 'Aug 2', 'Aug 3', 'Aug 4', 'Aug 5', 'Aug 6', 'Aug 7'],
        datasets: [
          {
            label: 'Impressions',
            data: [1200, 1900, 1700, 2100, 2300, 1900, 2500],
            borderColor: '#4361ee',
            backgroundColor: 'rgba(67, 97, 238, 0.1)',
            tension: 0.3,
            fill: true
          },
          {
            label: 'Conversions',
            data: [42, 56, 48, 62, 68, 55, 80],
            borderColor: '#38b000',
            backgroundColor: 'rgba(56, 176, 0, 0.1)',
            tension: 0.3,
            fill: true
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
          }
        },
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
    
    // Traffic Sources Chart
    const trafficCtx = document.getElementById('trafficChart').getContext('2d');
    new Chart(trafficCtx, {
      type: 'pie',
      data: {
        labels: ['Direct', 'Social', 'Email', 'Search', 'Referral'],
        datasets: [{
          data: [35, 30, 20, 10, 5],
          backgroundColor: [
            '#4361ee',
            '#3a0ca3',
            '#7209b7',
            '#f72585',
            '#4cc9f0'
          ],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'right',
          }
        }
      }
    });
    
    // Top Products Chart
    const productsCtx = document.getElementById('productsChart').getContext('2d');
    new Chart(productsCtx, {
      type: 'bar',
      data: {
        labels: ['T-Shirt', 'Jeans', 'Sneakers', 'Backpack', 'Watch'],
        datasets: [{
          label: 'Units Sold',
          data: [85, 62, 45, 32, 28],
          backgroundColor: 'rgba(67, 97, 238, 0.7)',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          x: {
            grid: {
              display: false
            }
          },
          y: {
            beginAtZero: true
          }
        }
      }
    });
    
    // ROI Chart
    const roiCtx = document.getElementById('roiChart').getContext('2d');
    new Chart(roiCtx, {
      type: 'radar',
      data: {
        labels: ['Email', 'Social', 'Search', 'Display', 'Affiliate'],
        datasets: [
          {
            label: 'ROI',
            data: [4.2, 3.8, 4.5, 2.9, 3.2],
            backgroundColor: 'rgba(67, 97, 238, 0.2)',
            borderColor: '#4361ee',
            pointBackgroundColor: '#4361ee',
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: '#4361ee'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          r: {
            angleLines: {
              display: true
            },
            suggestedMin: 0,
            suggestedMax: 5
          }
        }
      }
    });
  }



</script>


<script>
    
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
            title: 'Updated!',
            text: response.message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });

    
        var myModalEl = document.getElementById('createCampaignModal');
        var modal = bootstrap.Modal.getInstance(myModalEl);
        modal.hide();

        form[0].reset();
        form.removeClass('was-validated'); 
    }
    else {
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
}
    });
});



$(document).on('click', '.ViewCompainbtn', function() {
      var productId = $(this).data('id');
      var url = '{{ route("ViewCompain", ":id") }}'.replace(':id', productId);
      
      // Show loading state
      $('#productDetailsContent').html(`
          <div class="text-center py-5">
              <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
              </div>
              <p class="mt-2">Loading product details...</p>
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
                      Failed to load product details. Please try again.<br>
                      <strong>Error:</strong> ${xhr.responseText}
                  </div>
              `);
          }
      });
  });











$(document).on('click', '.delete-product-btn', function () {
    var productId = $(this).data('id');
    var $button = $(this);
    var url = "{{ route('CompaneDeleteSeller', ':id') }}".replace(':id', productId);
    var token = $('meta[name="csrf-token"]').attr('content');

    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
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
                        $button.closest('tr').fadeOut(300, function () {
                            $(this).remove();
                        });

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message
                        });
                    window.location.reload();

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
</script>

</body>
</html> 