@extends('layouts.main')

@section('title', 'Admin Profile')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <h4 class="page-title mb-4">Admin Profile</h4>

            <!-- Profile Header -->
            <div class="card mb-4">
                <div class="card-body d-flex align-items-center">
                    <div class="text-center mr-4">
                        <img src="{{ $admin->image ? asset($admin->image) : asset('admin/img/profile.jpg') }}"
                            alt="Profile Image" class="rounded-circle border" width="120">
                    </div>
                    <div>
                        <h4 class="mb-1">{{ $admin->name }}</h4>
                        <p class="mb-0">{{ $admin->email }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3 mb-4">
                    <div class="card">
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#profile" role="tab">
                                        <i class="fa fa-user mr-2"></i> Update Profile
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#password" role="tab">
                                        <i class="fa fa-key mr-2"></i> Change Password
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class="col-md-9">
                    <div class="tab-content">
                        <!-- Profile Tab -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fa fa-user-edit mr-2"></i>Update Profile</h5>
                                </div>
                                <div class="card-body">
                                    <form id="updateProfileForm">
                                        <div class="form-group">
                                            <label for="name">Full Name</label>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="{{ $admin->name ?? '' }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="email">Email Address</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                value="{{ $admin->email ?? '' }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="profileImage">Profile Image</label>
                                            <input type="file" class="form-control" name="profile_image"
                                                id="profileImage" accept="image/*">
                                            <small class="form-text text-muted">Upload a new profile picture (JPG, PNG,
                                                GIF).</small>
                                        </div>
                                        <button type="submit" id="saveBtn" class="btn btn-primary">
                                            <span class="spinner-border spinner-border-sm d-none" id="btnLoader"
                                                role="status" aria-hidden="true"></span>
                                            <span id="btnText">Update Profile</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Password Tab -->
                        <div class="tab-pane fade" id="password" role="tabpanel">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fa fa-key mr-2"></i>Change Password</h5>
                                </div>
                                <div class="card-body">
                                    <form id="changePasswordForm" method="POST">
                                        <div class="form-group">
                                            <label for="currentPassword">Current Password</label>
                                            <input type="password" class="form-control" id="currentPassword"
                                                name="current_password" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="newPassword">New Password</label>
                                            <input type="password" class="form-control" id="newPassword" name="new_password"
                                                required>
                                            <small class="form-text text-muted">Password must be at least 6 characters
                                                long.</small>
                                        </div>

                                        <div class="form-group">
                                            <label for="confirmPassword">Confirm New Password</label>
                                            <input type="password" class="form-control" id="confirmPassword"
                                                name="new_password_confirmation" required>
                                        </div>

                                        <button type="submit" id="passwordBtn" class="btn btn-primary">
                                            <span class="spinner-border spinner-border-sm d-none" id="passwordLoader"
                                                role="status" aria-hidden="true"></span>
                                            <span id="passwordBtnText">Change Password</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- /container-fluid -->
    </div>
    <script>
        $(document).ready(function() {
            $('#updateProfileForm').on('submit', function(e) {
                e.preventDefault();

                // Loader ON
                $('#btnLoader').removeClass('d-none');
                $('#btnText').text('Updating...');
                $('#saveBtn').attr('disabled', true);

                let formData = new FormData(this);
                formData.append('_token', '{{ csrf_token() }}');

                $.ajax({
                    url: "{{ route('admin.profile.update') }}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Loader OFF
                        $('#btnLoader').addClass('d-none');
                        $('#btnText').text('Update Profile');
                        $('#saveBtn').attr('disabled', false);

                        // Success message
                        toastr.success(response.message || 'Profile updated successfully!');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);

                    },
                    error: function(xhr) {
                        // Loader OFF
                        $('#btnLoader').addClass('d-none');
                        $('#btnText').text('Update Profile');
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
        $('#changePasswordForm').on('submit', function(e) {
            e.preventDefault();

            // Create FormData from form
            let formData = new FormData(this);
            formData.append('_token', '{{ csrf_token() }}'); // Add CSRF token

            // Loader ON
            $('#passwordLoader').removeClass('d-none');
            $('#passwordBtnText').text('Changing...');
            $('#passwordBtn').attr('disabled', true);

            $.ajax({
                url: "{{ route('admin.change.password') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    // Loader OFF
                    $('#passwordLoader').addClass('d-none');
                    $('#passwordBtnText').text('Change Password');
                    $('#passwordBtn').attr('disabled', false);

                    if (response.status) {
                        toastr.success(response.message);
                        $('#changePasswordForm')[0].reset();
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    // Hide loader
                    $('#passwordLoader').addClass('d-none');
                    $('#passwordBtnText').text('Change Password');
                    $('#passwordBtn').attr('disabled', false);

                    if (xhr.status === 422) {
                        // If validation errors exist
                        if (xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                toastr.error(value[0]);
                            });
                        }
                        // If custom error message exists (like current password mismatch)
                        else if (xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        }
                    } else {
                        toastr.error('Something went wrong. Please try again!');
                    }
                }
            });
        });
    </script>
@endsection
