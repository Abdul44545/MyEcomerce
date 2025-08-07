 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <style>
    .card-img {
      max-height: 200px;
      object-fit: cover;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .action-btns button {
      min-width: 120px;
    }
    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #007bff;
      margin-bottom: 15px;
    }
  </style>



  <div class="container my-5">
    <div class="card shadow-lg">
      <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
        <h4 class="mb-0">Seller Approval Request</h4>
      </div>
      <div class="card-body">

        <div class="row mb-4">
          <!-- Seller Info -->
          <div class="col-md-6">
            <h5>Seller Information</h5>

            @if($seller && $seller->user)
              <!-- Seller Profile Image -->
              <div class="text-center">
                <img src="{{ asset('storage/' . $seller->Pimage) }}" alt="Profile Image" class="profile-img">
              </div>
              <p><strong>Name:</strong> {{ $seller->user->name }}</p>
              <p><strong>Email:</strong> {{ $seller->user->email }}</p>
              <p><strong>Phone:</strong> {{ $seller->phon }}</p>
              <p><strong>Adress:</strong> {{ $seller->adrees }}</p>
            @else
              <div class="alert alert-warning">User information not available.</div>
            @endif
          </div>

          <!-- ID Card Images -->
          <div class="col-md-6">
            <h5>ID Card Images</h5>
            @if($seller)
              <div class="mb-2">
                <label class="form-label">Front Image:</label><br>
                <img src="{{ asset('storage/' . $seller->C_F_image) }}" alt="ID Front" class="card-img w-100">
              </div>
              <div>
                <label class="form-label">Back Image:</label><br>
                <img src="{{ asset('storage/' . $seller->C_B_image) }}" alt="ID Back" class="card-img w-100">
              </div>
            @endif
          </div>
        </div>

        <!-- Action Buttons -->
       <div class="text-center action-btns">
 <button class="btn btn-success me-3 approve-profile-btn" data-id="{{ $seller->user_id }}">Approve</button>
<button class="btn btn-danger reject-profile-btn" data-id="{{ $seller->user_id }}">Reject</button>

    </div>

      </div>
    </div>
  </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // CSRF token setup for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Approve Payment Button
    $(document).on('click', '.approve-profile-btn', function() {
        var requestId = $(this).data('id');
        var $button = $(this);
        var url = "{{ route('adminsellerapprove', ':id') }}".replace(':id', requestId);

        Swal.fire({
            title: 'Approve Payment Request',
            text: 'Are you sure you want to approve this payment?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    beforeSend: function() {
                        $button.html('<i class="fas fa-spinner fa-spin"></i> Processing').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Approved!',
                                text: response.message,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Approval failed.', 'error');
                            $button.html('<i class="fas fa-check-circle"></i> Approve Payment').prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong.', 'error');
                        $button.html('<i class="fas fa-check-circle"></i> Approve Payment').prop('disabled', false);
                    }
                });
            }
        });
    });

    // Reject Payment Button
    $(document).on('click', '.reject-profile-btn', function() {
        var requestId = $(this).data('id');
        var $button = $(this);
        var url = "{{ route('adminsellerreject', ':id') }}".replace(':id', requestId);

        Swal.fire({
            title: 'Reject Payment Request',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Confirm Rejection',
            focusConfirm: false,
         
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        reason: result.value.reason
                    },
                    beforeSend: function() {
                        $button.html('<i class="fas fa-spinner fa-spin"></i> Processing').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Rejected!',
                                text: response.message,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message || 'Rejection failed.', 'error');
                            $button.html('<i class="fas fa-times-circle"></i> Reject Payment').prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong.', 'error');
                        $button.html('<i class="fas fa-times-circle"></i> Reject Payment').prop('disabled', false);
                    }
                });
            }
        });
    });
});
</script>