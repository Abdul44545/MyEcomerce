   <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

        .thumbnail-item {
            border: 2px solid transparent;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .thumbnail-item.active,
        .thumbnail-item:hover {
            border-color: #28a745;
            transform: scale(1.05);
        }
        .thumbnail-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>


 <form id="updateCampaignForm" action="{{ route('campaigns.update', $Compain->id) }}" method="POST" enctype="multipart/form-data">

@csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Image Preview -->
            <div class="col-md-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="bg-light d-flex align-items-center justify-content-center p-3" style="height: 360px;">
                        <img id="mainProductImage" src="{{ asset('storage/' . $Compain->product->image1) }}" class="img-fluid rounded-3" alt="Product Image">
                    </div>
                    <div class="card-body py-3 px-4">
                        <div class="d-flex gap-3 flex-wrap justify-content-start">
                            <div class="thumbnail-item active" onclick="changeMainImage('{{ asset('storage/' . $Compain->product->image1) }}', this)">
                                <img src="{{ asset('storage/' . $Compain->product->image1) }}" class="img-thumbnail">
                            </div>
                            @if($Compain->product->image2)
                            <div class="thumbnail-item" onclick="changeMainImage('{{ asset('storage/' . $Compain->product->image2) }}', this)">
                                <img src="{{ asset('storage/' . $Compain->product->image2) }}" class="img-thumbnail">
                            </div>
                            @endif
                            @if($Compain->product->image3)
                            <div class="thumbnail-item" onclick="changeMainImage('{{ asset('storage/' . $Compain->product->image3) }}', this)">
                                <img src="{{ asset('storage/' . $Compain->product->image3) }}" class="img-thumbnail">
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="col-md-7">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body px-4 py-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Campaign Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $Compain->name }}" required>
                            <input type="hidden" name="compain_id" value="{{ $Compain->name }}" >
                    
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Affiliator Value</label>
                            <input type="number"  class="form-control" name="Afiliatar_value" value="{{ $Compain->Afiliatar_value }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <input type="text" class="form-control" value="{{ $Compain->product->category }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ $Compain->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $Compain->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ $Compain->CampaignDiscription }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Campaign</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



<script>
    $(document).ready(function () {
        $('#updateCampaignForm').submit(function (e) {
            e.preventDefault();

            let form = $(this)[0];
            let formData = new FormData(form);

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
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

                        // Optional: hide modal if used
                        let modalElement = document.getElementById('createCampaignModal');
                        if (modalElement) {
                            let modal = bootstrap.Modal.getInstance(modalElement);
                            modal.hide();
                        }

                        // Reset form (optional)
                        form.reset();
                        $(form).removeClass('was-validated');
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
                error: function (xhr) {
                    let errorMsg = 'Something went wrong!';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMsg,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        });
    });
</script>
