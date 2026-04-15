@extends('layouts.main')
@section('title', 'Admin Terms & Conditions')
@section('content')
    <style>
        .cke_notification_warning {
            display: none;
        }
    </style>

    <div class="content">
        <div class="container-fluid">
            <h4 class="page-title mb-4">Update Terms & Conditions</h4>

            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-body p-3">
                            <form id="updateTermsForm">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="terms_conditions" class="form-label">Terms & Conditions</label>
                                        <textarea id="terms_conditions" name="terms_conditions" class="form-control" required>{{ $terms->content ?? '' }}</textarea>
                                    </div>
                                    <button type="submit" id="saveBtn" class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm d-none" id="btnLoader" role="status"
                                            aria-hidden="true"></span>
                                        <span id="btnText">Update Terms</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- /container-fluid -->
    </div>

    <script>
        $(document).ready(function() {
            $('#updateTermsForm').on('submit', function(e) {
                e.preventDefault();

                // Show loader
                $('#btnLoader').removeClass('d-none');
                $('#btnText').text('Updating...');
                $('#saveBtn').attr('disabled', true);

                // Get data from CKEditor
                let termsContent = '';
                if (typeof CKEDITOR !== 'undefined') {
                    termsContent = CKEDITOR.instances['terms_conditions'].getData();
                }

                let formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('terms_conditions', termsContent);

                $.ajax({
                    url: "{{ route('admin.update.terms.and.conditions') }}", // Your update route
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#btnLoader').addClass('d-none');
                        $('#btnText').text('Update Terms');
                        $('#saveBtn').attr('disabled', false);

                        toastr.success(response.message || 'Terms & Conditions updated successfully!');
                        setTimeout(() => { location.reload(); }, 1500);
                    },
                    error: function(xhr) {
                        $('#btnLoader').addClass('d-none');
                        $('#btnText').text('Update Terms');
                        $('#saveBtn').attr('disabled', false);

                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error('Something went wrong. Please try again!');
                        }
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof CKEDITOR !== "undefined") {
                CKEDITOR.replace('terms_conditions');
            } else {
                console.error("CKEditor failed to load.");
            }
        });
    </script>
@endsection
