@extends('layouts.main')
@section('title', 'Admin Privacy Policy')
@section('content')
    <style>
        .cke_notification_warning {
            display: none;
        }
    </style>

    <div class="content">
        <div class="container-fluid">
            <h4 class="page-title mb-4">Update Privacy Policy</h4>

            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="card">
                        <div class="card-body pb-3">
                            <form id="updatePolicyForm">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="privacy_policy" class="form-label">Privacy Policy</label>
                                        <textarea id="privacy_policy" name="privacy_policy" class="form-control" required>{{ $policy->content ?? '' }}</textarea>
                                    </div>
                                    <button type="submit" id="saveBtn" class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm d-none" id="btnLoader" role="status"
                                            aria-hidden="true"></span>
                                        <span id="btnText">Update Policy</span>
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
            $('#updatePolicyForm').on('submit', function(e) {
                e.preventDefault();

                // Show loader
                $('#btnLoader').removeClass('d-none');
                $('#btnText').text('Updating...');
                $('#saveBtn').attr('disabled', true);

                // Get data from CKEditor
                let policyContent = '';
                if (typeof CKEDITOR !== 'undefined') {
                    policyContent = CKEDITOR.instances['privacy_policy'].getData();
                }

                let formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('privacy_policy', policyContent);

                $.ajax({
                    url: "{{ route('admin.update.privacy.policy') }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#btnLoader').addClass('d-none');
                        $('#btnText').text('Update Policy');
                        $('#saveBtn').attr('disabled', false);

                        toastr.success(response.message || 'Privacy Policy updated successfully!');
                        setTimeout(() => { location.reload(); }, 1500);
                    },
                    error: function(xhr) {
                        $('#btnLoader').addClass('d-none');
                        $('#btnText').text('Update Policy');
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
                CKEDITOR.replace('privacy_policy');
            } else {
                console.error("CKEditor failed to load.");
            }
        });
    </script>
@endsection
