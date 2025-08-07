@include('AdminHeader')



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Settings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .container{
        margin-left: 280px;
    }

    .settings-section {
      display: none;
      background-color: #fff;
      border-radius: 10px;
      padding: 25px;
      box-shadow: 0 2px 15px rgba(0,0,0,0.08);
      margin-top: 20px;
    }

    .settings-section.active {
      display: block;
      animation: fadeIn 0.3s ease-in-out;
    }

    .btn-settings {
      margin: 5px;
      min-width: 120px;
      border-radius: 20px;
      font-weight: 500;
    }

    .btn-settings.active {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }

    .section-title {
      color: #2c3e50;
      border-bottom: 1px solid #eee;
      padding-bottom: 10px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    .section-title i {
      margin-right: 10px;
      color: #0d6efd;
    }

    .form-label {
      font-weight: 500;
      color: #495057;
    }

    .required-field::after {
      content: " *";
      color: #dc3545;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .settings-tabs {
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }

    .form-control:focus, .form-select:focus {
      border-color: #86b7fe;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
  </style>
</head>
<body>

<div class="container py-4">
  <div class="settings-tabs text-center">
    <button class="btn btn-outline-primary btn-settings active" onclick="showSection('general')">
      <i class="fas fa-cog me-2"></i>General
    </button>

    <button class="btn btn-outline-primary btn-settings" onclick="showSection('notification')">
     <i class="fas fa-wallet"></i>  Web Margin
    </button>

  </div>

  <!-- General Section -->
  <div id="general" class="settings-section active">
    <h5 class="section-title"><i class="fas fa-cog"></i>General Settings</h5>
    <form id="generalForm" novalidate>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label required-field">Site Name</label>
     <input type="text" name="site_name" class="form-control" value="{{ optional($getINfo)->web_name }}" placeholder="Enter Site Name" >
     <div class="invalid-feedback">
            Please provide a site name.
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label required-field"> Support Number</label>
          <input type="text" name="phone" class="form-control" placeholder="Enter Phone" value="{{ optional($getINfo)->support_number }}" >
          <div class="invalid-feedback">

          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label required-field">Support Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter Email" value="{{ optional($getINfo)->support_email }}" >
      <div class="invalid-feedback">
            Please provide a valid email address.
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">FaceBook link</label>
      <input type="text" name="facebook" class="form-control" placeholder="Enter Facebook" value="{{ optional($getINfo)->face_link }}">
       </div>
                <div class="col-md-6 mb-3">
          <label class="form-label">linkedin link</label>
      <input type="text" name="linkedin" class="form-control" placeholder="Enter LinkedIn" value="{{ optional($getINfo)->linkdin_link }}">  </div>
                <div class="col-md-6 mb-3">
          <label class="form-label">Instagram link</label>
       <input type="text" name="insta" class="form-control" placeholder="Enter Instagram" value="{{ optional($getINfo)->Instagram }}">
      </div>
          <div class="col-md-6 mb-3">
          <label class="form-label">Twitter link</label>
    <input type="text" name="twitter" class="form-control" placeholder="Enter Twitter" value="{{ optional($getINfo)->twitter_link }}">
     </div>
      </div>
      
      <div class="mb-3">
        <label class="form-label">Site Adrees</label>
     <input type="text" name="address" class="form-control" placeholder="Enter Address" value="{{ optional($getINfo)->adrees }}" >
      </div>
      <button type="submit" class="btn btn-primary px-4" id="save_gernal_Sitting">
        <i class="fas fa-save me-2"></i>Save Changes
      </button>
    </form>
  </div>

  <!-- Payment Section -->
 

  <!-- Notifications Section -->
 <div id="notification" class="settings-section">
  <h5 class="section-title"><i class="fas fa-bell"></i> Web Margins</h5>
  <form id="webMarginsForm">
    @csrf
    <div class="mb-4">
      <h6 class="mb-3"><i class="fas fa-percentage me-2"></i>Per Product Margin</h6>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Default Margin (%)</label>
          <input type="number" class="form-control" value="{{ optional($webMargin)->PerProduct }}" name="PerProduct" placeholder="e.g. 10%">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Custom Margin Allowed</label>
          <select class="form-select" name="CustomMarginAllowed">
            <option value="1" {{ optional($webMargin)->CustomMarginAllowed == 1 ? 'selected' : '' }}>Yes</option>
            <option value="0" {{ optional($webMargin)->CustomMarginAllowed == 0 ? 'selected' : '' }}>No</option>
          </select>
        </div>
      </div>
    </div>

    <div class="mb-4">
      <h6 class="mb-3"><i class="fas fa-shipping-fast me-2"></i>Delivery Charges</h6>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Fixed Delivery Charge</label>
          <input type="number" name="FixedDeliveryCharge" class="form-control" value="{{ optional($webMargin)->FixedDeliveryCharge }}" placeholder="e.g. 100">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Seller Minimum $ Place Product</label>
          <input type="number" name="MinimumPlaceProduct" class="form-control" value="{{ optional($webMargin)->MinimumPlaceProduct }}" placeholder="e.g. 500">
        </div>
      </div>
    </div>

    <div class="mb-4">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Seller / Afiliatar Minimum Withdraw</label>
          <input type="number" name="MinimamWithdra" class="form-control" value="{{ optional($webMargin)->MinimamWithdra }}" placeholder="e.g. 100">
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-primary px-4" id="webMarginsFormbtn">
      <i class="fas fa-save me-2"></i>Save Web Margin Settings
    </button>
  </form>
</div>


  <!-- Security Section -->

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  function showSection(id) {
    // Hide all sections
    document.querySelectorAll('.settings-section').forEach(section => {
      section.classList.remove('active');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.btn-settings').forEach(btn => {
      btn.classList.remove('active');
      btn.classList.add('btn-outline-primary');
      btn.classList.remove('btn-primary');
    });
    
    // Show selected section
    document.getElementById(id).classList.add('active');
    
    // Set active button
    const activeBtn = document.querySelector(`.btn-settings[onclick="showSection('${id}')"]`);
    activeBtn.classList.add('active');
    activeBtn.classList.remove('btn-outline-primary');
    activeBtn.classList.add('btn-primary');
    
    // Handle 2FA toggle visibility
    if(id === 'security') {
      const enable2fa = document.getElementById('enable2fa');
      const faSettings = document.getElementById('2faSettings');
      
      enable2fa.addEventListener('change', function() {
        faSettings.classList.toggle('d-none', !this.checked);
      });
    }
  }
  
  function copyToClipboard(button) {
    const input = button.closest('.input-group').querySelector('input');
    input.select();
    document.execCommand('copy');
    
    // Change icon temporarily
    const icon = button.querySelector('i');
    icon.classList.remove('fa-copy');
    icon.classList.add('fa-check');
    
    setTimeout(() => {
      icon.classList.remove('fa-check');
      icon.classList.add('fa-copy');
    }, 2000);
  }
  
  // Form validation
  (function() {
    'use strict';
    
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    const forms = document.querySelectorAll('.settings-section form');
    
    // Loop over them and prevent submission
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        
        form.classList.add('was-validated');
      }, false);
    });
  })();
  

  document.addEventListener('DOMContentLoaded', function() {
    const paymentGateway = document.querySelector('#paymentForm select');
    if(paymentGateway) {
      paymentGateway.addEventListener('change', function() {
        document.querySelectorAll('.gateway-settings').forEach(el => {
          el.classList.add('d-none');
        });
        
        if(this.value === 'Stripe') {
          document.getElementById('stripeSettings').classList.remove('d-none');
        } else if(this.value === 'PayPal') {
          document.getElementById('paypalSettings').classList.remove('d-none');
        }
      });
    }
  });

$('#save_gernal_Sitting').click(function (e) {
    e.preventDefault();

    const form = $('#generalForm');

    if (!form[0].checkValidity()) {
        form.addClass('was-validated');
        return;
    }

    let data = form.serialize(); // form data in key=value format

    $.ajax({
        url: "{{ route('addgernalInfo.store') }}",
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
    }

        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON?.message || 'Something went wrong!',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
});







$('#webMarginsFormbtn').click(function (e) {
    e.preventDefault();

    const form = $('#webMarginsForm');

    if (!form[0].checkValidity()) {
        form.addClass('was-validated');
        return;
    }

    let data = form.serialize();

    $.ajax({
        url: "{{ route('webMarginsForm.update') }}", 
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
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: xhr.responseJSON?.message || 'Something went wrong!',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
});
</script>

</body>
</html>