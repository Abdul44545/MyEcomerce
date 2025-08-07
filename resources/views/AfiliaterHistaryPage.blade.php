@include('AfiliaterHeader')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Seller Earnings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #4f46e5;
      --primary-light: #eef2ff;
      --primary-dark: #3730a3;
      --secondary-color: #7c3aed;
      --light-color: #f9fafb;
      --dark-color: #111827;
      --success-color: #10b981;
      --danger-color: #ef4444;
      --warning-color: #f59e0b;
      --info-color: #3b82f6;
      --text-color: #374151;
      --text-light: #6b7280;
      --border-color: #e5e7eb;
      --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
      --shadow-md: 0 4px 6px rgba(0,0,0,0.05);
      --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
      background-color: var(--light-color);
      font-family: 'Poppins', sans-serif;
      color: var(--text-color);
      line-height: 1.6;
    }

    .container-custom {
      width: calc(100% - 280px);
      margin-left: 280px;
      padding: 2rem;
      transition: var(--transition);
    }

    .page-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 2.5rem;
      color: var(--primary-color);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      position: relative;
      text-align: center;
    }

    .page-title::after {
      content: '';
      display: block;
      width: 100px;
      height: 5px;
      background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      border-radius: 5px;
      opacity: 0.8;
    }

    .page-title i {
      color: var(--primary-color);
      font-size: 1.8rem;
    }

    .table-container {
      background: #fff;
      padding: 2rem;
      border-radius: 16px;
      box-shadow: var(--shadow-md);
      border: 1px solid var(--border-color);
      margin-top: 2rem;
    }

    .search-filter-container {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 2rem;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .search-box {
      max-width: 350px;
      width: 100%;
    }

    .search-box .input-group {
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid var(--border-color);
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }

    .search-box .input-group:hover {
      box-shadow: var(--shadow-md);
    }

    .search-box .input-group-text {
      background-color: var(--primary-light);
      border: none;
      padding: 0.75rem 1.25rem;
      color: var(--primary-color);
    }

    .search-box input {
      border: none;
      padding: 0.75rem 1.25rem;
      background-color: #fff;
      transition: var(--transition);
    }

    .search-box input:focus {
      box-shadow: none;
      outline: none;
    }

    .search-box .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      padding: 0.75rem 1.5rem;
      font-weight: 500;
      transition: var(--transition);
    }

    .search-box .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-1px);
    }

    .product-img-container {
      width: 70px;
      height: 70px;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
      border: 1px solid var(--border-color);
      background-color: #fff;
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }

    .product-img-container:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-md);
    }

    .product-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .default-product-img {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--primary-light);
      color: var(--primary-color);
      font-size: 1.5rem;
    }

    .table thead th {
      background-color: var(--primary-color);
      color: white;
      font-weight: 600;
      border-bottom: none;
      padding: 1.25rem 1.5rem;
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 0.5px;
      vertical-align: middle;
    }

    .table tbody tr {
      transition: var(--transition);
      border-bottom: 1px solid var(--border-color);
    }

    .table tbody tr:last-child {
      border-bottom: none;
    }

    .table tbody tr:hover {
      background-color: rgba(79, 70, 229, 0.03);
      transform: translateX(5px);
    }

    .table tbody td {
      padding: 1.5rem;
      vertical-align: middle;
    }

    .transaction-id {
      font-weight: 700;
      color: var(--primary-color);
      font-family: 'Courier New', monospace;
      letter-spacing: 0.5px;
    }

    .amount {
      font-weight: 700;
      color: var(--success-color);
      font-size: 1.1rem;
    }

    .category-badge {
      padding: 0.5rem 1rem;
      border-radius: 10px;
      font-size: 0.8rem;
      font-weight: 600;
      background-color: var(--primary-light);
      color: var(--primary-color);
      text-transform: capitalize;
      display: inline-block;
      box-shadow: var(--shadow-sm);
    }

    .stats-card {
      background: #fff;
      border-radius: 16px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: var(--shadow-md);
      border: none;
      transition: var(--transition);
      height: 100%;
    }

    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }

    .stats-title {
      font-size: 1rem;
      color: var(--text-light);
      margin-bottom: 0.75rem;
      font-weight: 500;
    }

    .stats-value {
      font-size: 2rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .stats-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--primary-light);
      color: var(--primary-color);
      font-size: 1.5rem;
      box-shadow: var(--shadow-sm);
    }

    .empty-state {
      padding: 4rem 2rem;
      text-align: center;
      border-radius: 16px;
      background-color: #f9fafb;
      margin: 2rem 0;
    }

    .empty-state-icon {
      font-size: 5rem;
      color: var(--primary-light);
      margin-bottom: 2rem;
      opacity: 0.7;
    }

    .empty-state-text {
      color: var(--text-light);
      font-size: 1.25rem;
      margin-bottom: 2rem;
      font-weight: 500;
    }

    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      padding: 0.75rem 2rem;
      font-weight: 600;
      border-radius: 12px;
      transition: var(--transition);
    }

    .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .text-muted {
      color: var(--text-light) !important;
    }

    .fw-semibold {
      font-weight: 600;
    }

    @media (max-width: 1199.98px) {
      .container-custom {
        width: 100%;
        margin-left: 0;
        padding: 1.5rem;
      }
      
      .page-title {
        font-size: 1.75rem;
      }
      
      .stats-card {
        padding: 1.5rem;
      }
    }

    @media (max-width: 767.98px) {
      .search-filter-container {
        flex-direction: column;
        align-items: stretch;
      }
      
      .search-box {
        max-width: 100%;
      }
      
      .table-container {
        padding: 1.25rem;
        border-radius: 12px;
      }
      
      .table thead th, 
      .table tbody td {
        padding: 1rem;
      }

      .page-title {
        font-size: 1.5rem;
      }
      
      .stats-value {
        font-size: 1.75rem;
      }
      
      .product-img-container {
        width: 50px;
        height: 50px;
      }
    }

    @media (max-width: 575.98px) {
      .container-custom {
        padding: 1rem;
      }
      
      .page-title {
        font-size: 1.4rem;
        flex-direction: column;
        gap: 0.5rem;
      }
      
      .page-title::after {
        width: 80px;
        bottom: -10px;
      }
      
      .table-container {
        padding: 1rem;
      }
    }
  </style>
</head>
<body>

<div class="container-custom">
  <h2 class="page-title">
    <i class="fas fa-chart-line"></i>
    Earnings Dashboard
  </h2>

  <!-- Stats Cards -->
  <div class="row">
    <div class="col-md-6 col-lg-4">
      <div class="stats-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="stats-title">Total Earnings</div>
            <div class="stats-value">${{ number_format($totalearning ?? 0, 2) }}</div>
          </div>
          <div class="stats-icon">
            <i class="fas fa-wallet"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="stats-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="stats-title">Total Transactions</div>
            <div class="stats-value">{{ count($customers) ?? 0 }}</div>
          </div>
          <div class="stats-icon">
            <i class="fas fa-exchange-alt"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="table-container">
    <div class="search-filter-container">
      <div class="search-box">
        <form action="{{ route('affiliate.earnings') }}" method="GET" class="input-group">
          <span class="input-group-text">
            <i class="fas fa-search"></i>
          </span>
          <input type="text" name="search" class="form-control"
                placeholder="Search Transaction Id..."
                value="{{ request('search') }}">
          <button type="submit" class="btn btn-primary">
            Search
          </button>
        </form>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Transaction ID</th>
            <th>Product</th>
            <th>Details</th>
            <th>Category</th>
            <th>Earnings</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody id="customerTable">
          @forelse ($customers as $customer)
            <tr>
              <td class="transaction-id">#TX{{ $customer->id}}</td>
              <td>
                <div class="product-img-container">
                  @if($customer->product->image1)
                    <img src="{{ asset('storage/' . $customer->product->image1) }}" alt="{{ $customer->product->name }}" class="product-img">
                  @else
                    <div class="default-product-img">
                      <i class="fas fa-box-open"></i>
                    </div>
                  @endif
                </div>
              </td>
              <td>
                <div class="fw-semibold">{{ $customer->product->name }}</div>
                <div class="text-muted small">${{ number_format($customer->product->Price, 2) }}</div>
              </td>
              <td>
                <span class="category-badge">{{ $customer->product->category }}</span>
              </td>
              <td class="amount">${{ number_format($customer->amount, 2) }}</td>
              <td>
                <div class="text-muted small">{{ $customer->created_at->format('M d, Y') }}</div>
                <div class="text-muted small">{{ $customer->created_at->format('h:i A') }}</div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-5">
                <div class="empty-state">
                  <div class="empty-state-icon">
                    <i class="fas fa-money-bill-wave"></i>
                  </div>
                  <h5 class="empty-state-text">No earnings records found</h5>
                  <a href="#" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Start Selling
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>

      @if($customers->count())
        <div class="d-flex justify-content-between align-items-center mt-4">
          <div class="text-muted small">
            Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }} of {{ $customers->total() }} entries
          </div>
          <nav aria-label="Page navigation">
            {{ $customers->links('pagination::bootstrap-5') }}
          </nav>
        </div>
      @endif
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function() {
    // Search functionality
    $("#searchInput").on("keyup", function() {
      const value = $(this).val().toLowerCase();
      $("#customerTable tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });

    // Add animation to table rows
    $("tbody tr").each(function(index) {
      $(this).delay(100 * index).fadeIn(300);
    });

    // Tooltip initialization
    $('[data-bs-toggle="tooltip"]').tooltip();
  });
</script>

</body>
</html>