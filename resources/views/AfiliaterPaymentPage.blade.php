@include('AfiliaterHeader')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Seller Payment Methods</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <style>
    :root {
      --primary-color: #4f46e5;
      --primary-light: #eef2ff;
      --primary-dark: #3730a3;
      --secondary-color: #7c3aed;
      --success-color: #10b981;
      --danger-color: #ef4444;
      --warning-color: #f59e0b;
      --info-color: #3b82f6;
      --light-color: #f9fafb;
      --dark-color: #111827;
      --text-color: #374151;
      --text-light: #6b7280;
      --border-color: #e5e7eb;
      --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
      --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
      --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
      --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      --radius-sm: 8px;
      --radius-md: 12px;
      --radius-lg: 16px;
    }
    
    body {
      background-color: var(--light-color);
      font-family: 'Poppins', sans-serif;
      color: var(--text-color);
      line-height: 1.6;
    }
    
    .main-content {
      padding: 2rem;
      transition: var(--transition);
    }
    
    .card {
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-sm);
      border: none;
      transition: var(--transition);
      overflow: hidden;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }
    
    .section-title {
      color: var(--primary-color);
      font-weight: 700;
      font-size: 1.75rem;
      position: relative;
      display: inline-block;
      margin-bottom: 1.5rem;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -8px;
      width: 60px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
      border-radius: 2px;
    }
    
    .table th {
      background-color: var(--primary-color);
      color: white;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-size: 0.85rem;
      padding: 1rem 1.5rem;
    }
    
    .table td {
      padding: 1rem 1.5rem;
      vertical-align: middle;
    }
    
    .table tr {
      transition: var(--transition);
    }
    
    .table tr:hover {
      background-color: rgba(79, 70, 229, 0.05);
    }
    
    .btn-primary {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
      padding: 0.75rem 1.5rem;
      border-radius: var(--radius-sm);
      font-weight: 600;
      transition: var(--transition);
      box-shadow: var(--shadow-sm);
    }
    
    .btn-primary:hover {
      background-color: var(--primary-dark);
      border-color: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }
    
    .btn-outline-primary {
      color: var(--primary-color);
      border-color: var(--primary-color);
    }
    
    .btn-outline-primary:hover {
      background-color: var(--primary-light);
    }
    
    .btn-outline-danger {
      color: var(--danger-color);
      border-color: var(--danger-color);
    }
    
    .btn-outline-danger:hover {
      background-color: rgba(239, 68, 68, 0.1);
    }
    
    .form-control, .form-select {
      border-radius: var(--radius-sm);
      padding: 0.75rem 1rem;
      border: 1px solid var(--border-color);
      transition: var(--transition);
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
    }
    
    .method-badge {
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .bank-badge {
      background-color: #e3f2fd;
      color: #1565c0;
    }
    
    .jazzcash-badge {
      background-color: #e8f5e9;
      color: #2e7d32;
    }
    
    .easypaisa-badge {
      background-color: #fff3e0;
      color: #ef6c00;
    }
    
    .badge {
      font-weight: 600;
      padding: 0.5rem 0.8rem;
      border-radius: 20px;
    }
    
    .badge-success {
      background-color: rgba(16, 185, 129, 0.1);
      color: var(--success-color);
    }
    
    .badge-warning {
      background-color: rgba(245, 158, 11, 0.1);
      color: var(--warning-color);
    }
    
    .badge-danger {
      background-color: rgba(239, 68, 68, 0.1);
      color: var(--danger-color);
    }
    
    .seller_balance {
      display: flex;
      align-items: center;
      background-color: var(--primary-light);
      color: var(--primary-color);
      font-size: 1.1rem;
      font-weight: 600;
      padding: 1rem 1.5rem;
      border-radius: var(--radius-sm);
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }
    
    .seller_balance:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }
    
    .seller_balance i {
      font-size: 1.25rem;
      margin-right: 0.75rem;
      color: var(--primary-color);
    }
    
    .seller_balance .balance {
      font-size: 1.25rem;
      font-weight: 700;
      margin-left: 0.5rem;
      color: var(--primary-dark);
    }
    
    .empty-state {
      text-align: center;
      padding: 3rem 0;
      color: var(--text-light);
      border-radius: var(--radius-md);
      background-color: #fff;
      box-shadow: var(--shadow-sm);
    }
    
    .empty-state i {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      color: var(--primary-light);
      opacity: 0.7;
    }
    
    .empty-state h4 {
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--text-color);
    }
    
    .modal-header {
      background-color: var(--primary-color);
      color: white;
      border-bottom: none;
    }
    
    .modal-title {
      font-weight: 600;
    }
    
    .modal-footer {
      border-top: 1px solid var(--border-color);
    }
    
    @media (max-width: 768px) {
      .main-content {
        padding: 1.5rem;
      }
      
      .section-title {
        font-size: 1.5rem;
      }
      
      .seller_balance {
        font-size: 1rem;
        padding: 0.75rem 1rem;
      }
      
      .seller_balance .balance {
        font-size: 1rem;
      }
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
      background: var(--primary-color);
      border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary-dark);
    }
    
    /* Animation for buttons */
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    
    .btn-pulse:hover {
      animation: pulse 1.5s infinite;
    }
  </style>
</head>
<body>

<div class="main-content">
  <div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <h2 class="section-title">Payment Methods</h2>
      
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="seller_balance">
          <i class="fas fa-wallet"></i>
          Your balance: 
          <span class="balance" id="crountBalance">${{ number_format($totalPayment, 2) }}</span>
        </div>
        
        <button class="btn btn-primary btn-pulse" data-bs-toggle="modal" data-bs-target="#addMethodModal">
          <i class="fas fa-plus me-2"></i>Add New Method
        </button>
        
        <button class="btn btn-success btn-pulse" data-bs-toggle="modal" data-bs-target="#addrequestbtn">
          <i class="fas fa-money-bill-wave me-2"></i>Request Withdrawal
        </button>
      </div>
    </div>

    <!-- Add Payment Method Modal -->
    <div class="modal fade" id="addMethodModal" tabindex="-1" aria-labelledby="addMethodModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addMethodModalLabel">
              <i class="fas fa-plus-circle me-2"></i>Add Payment Method
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="paymentMethodForm" novalidate>
              <div class="mb-3">
                <label for="method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                <select class="form-select" id="method" required>
                  <option value="" selected disabled>Select payment method</option>
                  <option value="Bank Transfer">Bank Transfer</option>
                  <option value="JazzCash">JazzCash</option>
                  <option value="EasyPaisa">EasyPaisa</option>
                </select>
                <div class="invalid-feedback">Please select a payment method</div>
              </div>
              
              <div class="mb-3">
                <label for="accountTitle" class="form-label">Account Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="accountTitle" required>
                <div class="invalid-feedback">Please enter account title</div>
              </div>
              
              <div class="mb-3">
                <label for="accountNumber" class="form-label">Account Number <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="accountNumber" required>
                <div class="invalid-feedback">Please enter account number</div>
              </div>
              
              <!-- Additional fields based on payment method -->
              <div id="bankFields" class="additional-fields d-none">
                <div class="mb-3">
                  <label for="bankName" class="form-label">Bank Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="bankName">
                  <div class="invalid-feedback">Please enter bank name</div>
                </div>
                <div class="mb-3">
                  <label for="iban" class="form-label">IBAN Number <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="iban" placeholder="PKXX XXXX XXXX XXXX XXXX XXXX">
                  <div class="invalid-feedback">Please enter valid IBAN</div>
                </div>
                <div class="mb-3">
                  <label for="branchCode" class="form-label">Branch Code</label>
                  <input type="text" class="form-control" id="branchCode">
                </div>
              </div>
              
              <div id="mobileFields" class="additional-fields d-none">
                <div class="mb-3">
                  <label for="mobileNumber" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control" id="mobileNumber" placeholder="03001234567">
                  <div class="invalid-feedback">Please enter valid mobile number</div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" id="saveMethodBtn">Save Method</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Withdrawal Request Modal -->
    <div class="modal fade" id="addrequestbtn" tabindex="-1" aria-labelledby="addrequestbtn" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="fas fa-money-bill-transfer me-2"></i>Withdrawal Request
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="paymentWidthraForm" novalidate>
              <div class="mb-3">
                <label for="method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                <select class="form-select" id="method" required>
                  <option value="" selected disabled>Select payment method</option>
                  @foreach ($Methods as $method)
                  <option value="{{$method->id}}">{{$method->method}}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback">Please select a payment method</div>
              </div>
              
              <div class="mb-3">
                <label for="accountNumber" class="form-label">Withdrawal Amount <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="accountNumber" name="amount" required>
                <div class="invalid-feedback">Please enter amount</div>
              </div>
              
              <div class="mb-3">
                <label for="description" class="form-label">Description (Optional)</label>
                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter any additional details..."></textarea>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" id="saveWithdrawalBtn" class="btn btn-success">Submit Request</button>
          </div>
        </div>
      </div>
    </div>

    <!-- View Product Modal -->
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
            <button type="button" class="btn btn-outline-secondary rounded-pill" id="widthraREquest" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment Methods Table -->
    <div class="card p-4 mb-5">
      <div class="table-responsive">
        <table class="table table-hover align-middle" id="paymentMethodsTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Method</th>
              <th>Account Title</th>
              <th>Account Number</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($Methods as $Method)
            <tr>
              <td>{{$Method->id}}</td>
              <td>
                <span class="method-badge jazzcash-badge">
                  <i class="fas fa-mobile-alt me-2"></i>{{$Method->method}}
                </span>
              </td>
              <td>{{$Method->AccountTitle}}</td>
              <td>{{$Method->AccountNumber}}</td>
              <td><span class="badge bg-success">Active</span></td>
              <td class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-primary updatePaymentMethodbtn" data-id="{{ $Method->id }}">
                  <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-outline-danger delete-payment-btn" data-id="{{ $Method->id }}">
                  <i class="fas fa-trash-alt"></i> Delete
                </button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Empty state (hidden by default) -->
      <div class="empty-state d-none" id="emptyState">
        <i class="fas fa-wallet"></i>
        <h4>No Payment Methods Added</h4>
        <p class="text-muted">You haven't added any payment methods yet. Click the button above to add one.</p>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#addMethodModal">
          <i class="fas fa-plus me-2"></i>Add Payment Method
        </button>
      </div>
    </div>

    <!-- Withdrawal Requests Section -->
    <h2 class="section-title">Withdrawal Requests</h2>
    
    <div class="card p-4">
      <div class="table-responsive">
        <table class="table table-hover align-middle" id="withdrawalRequestsTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Account</th>
              <th>Account Title</th>
              <th>Account Number</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($Onrequested as $Method)
            <tr>
              <td>{{$Method->id}}</td>
              <td>
                <span class="method-badge jazzcash-badge">
                  <i class="fas fa-mobile-alt me-2"></i>{{$Method->paymentinfo->method}}
                </span>
              </td>
              <td>{{$Method->paymentinfo->AccountTitle}}</td>
              <td>{{$Method->paymentinfo->AccountNumber}}</td>
              <td>${{ number_format($Method->WithdrawelAmount, 2) }}</td>
              <td>
                <span class="badge bg-success">{{$Method->status}}</span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Your existing JavaScript remains unchanged -->
<script>
  $('#saveMethodBtn').click(function () {
    const form = $('#paymentMethodForm')[0];

    if (form.checkValidity()) {
        let data = {
            method: $('#method').val(),
            account_title: $('#accountTitle').val(),
            account_number: $('#accountNumber').val(),
            bank_name: $('#bankName').val(),
            iban: $('#iban').val(),
            branch_code: $('#branchCode').val(),
            mobile_number: $('#mobileNumber').val(),
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: "{{ route('seller.payment_method.store') }}",
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                       Swal.fire({
                        icon: 'success',
                        title: 'Added!',
                        text: response.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });

                    $('#addMethodModal').modal('hide');
                    $('#paymentMethodForm')[0].reset();
                    $('.additional-fields').addClass('d-none');
                    form.classList.remove('was-validated');

                    // You can reload or append row here
                    location.reload(); 
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: xhr.responseJSON?.message || 'Something went wrong.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    } else {
        form.classList.add('was-validated');
    }
});

$(document).on('click', '.delete-payment-btn', function () {
    var productId = $(this).data('id');
    var $button = $(this);
    var url = "{{ route('paymentDelete', ':id') }}".replace(':id', productId);
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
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
                beforeSend: function () {
                    $button.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                },
                success: function (response) {
                    if (response.success) {
                        $button.closest('tr').fadeOut(300, function () {
                            $(this).remove();
                        });
                        Swal.fire('Deleted!', 'Product has been deleted.', 'success');
                    } else {
                        Swal.fire('Error!', response.message || 'Delete failed.', 'error');
                        $button.html('<i class="fas fa-trash"></i>').prop('disabled', false);
                    }
                },
                error: function (xhr) {
                    Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong.', 'error');
                    $button.html('<i class="fas fa-trash"></i>').prop('disabled', false);
                }
            });
        }
    });
});

$(document).on('click', '.updatePaymentMethodbtn', function() {
    var productId = $(this).data('id');
    var url = '{{ route("updatePaymentMethodbtn", ":id") }}'.replace(':id', productId);
    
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

$('#saveWithdrawalBtn').click(function () {
    const form = $('#paymentWidthraForm')[0];

    if (form.checkValidity()) {
        let data = {
            method_id: $('#paymentWidthraForm #method').val(),
            amount: $('#paymentWidthraForm #accountNumber').val(),
            description: $('#paymentWidthraForm #description').val(),
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: "{{ route('tWidthraRequestStore') }}",
            method: 'POST',
            data: data,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Added!',
                        text: response.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });

                    // Update balance
                    $('#crountBalance').html(response.data);

                    // Hide modal and reset form
                    $('#addrequestbtn').modal('hide');
                    $('#paymentWidthraForm')[0].reset();
                    $('.additional-fields').addClass('d-none');
                    form.classList.remove('was-validated');

                    // Generate HTML rows from Onrequested
                    let rows = '';
                    response.Onrequested.forEach((method, index) => {
                        rows += `
                            <tr>
                                <td>${method.id}</td>
                                <td>
                                    <span class="method-badge jazzcash-badge">
                                        <i class="fas fa-mobile-alt me-2"></i>${method.paymentinfo.method}
                                    </span>
                                </td>
                                <td>${method.paymentinfo.AccountTitle}</td>
                                <td>${method.paymentinfo.AccountNumber}</td>
                                <td>${method.WithdrawelAmount}</td>
                                <td>
                                    <span class="badge bg-success">${method.status}</span>
                                </td>
                            </tr>
                        `;
                    });

                    // Inject into table body
                    $('#withdrawalRequestsTable tbody').html(rows);
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: xhr.responseJSON?.message || 'Something went wrong.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    } else {
        form.classList.add('was-validated');
    }
});
</script>
</body>
</html>