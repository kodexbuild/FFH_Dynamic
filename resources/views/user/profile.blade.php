@extends('layout.user')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Profile</h4>
                <h6>Manage Your Profile</h6>
            </div>
        </div>

        <!-- Profile Photo Section -->
        <div class="card">
            <div class="card-header">
                <h4>Profile Photo</h4>
            </div>
            <div class="card-body profile-body">
                <form method="POST" action="{{ route('user.profile.photo') }}" enctype="multipart/form-data" id="avatar-form">
                    @csrf
                    <div class="profile-pic-upload image-field">
                        <div class="profile-pic p-2">
                            <img id="profile-preview" src="{{ auth()->user()->profileImageUrl() }}"
                                class="object-fit-cover h-100 rounded-1" alt="user profile"
                                onerror="this.src='/images/default-avatar.jpg'">
                        </div>
                        <div class="">
                            <div class="image-upload mb-2 d-inline-flex">
                                <input type="file" id="avatar-input" name="avatar"
                                    accept="image/jpeg,image/png,image/jpg" required>
                                <div class="btn btn-primary fs-13">Choose Image</div>
                            </div>
                            <button class="btn btn-success" type="submit">
                                <i class="fa fa-check me-1"></i>Update Photo
                            </button>
                            <button class="btn btn-secondary ms-2" type="button" id="reset-image" style="display: none;">
                                <i class="fa fa-times me-1"></i>Cancel
                            </button>

                            <div id="file-validation" class="mt-1"></div>

                            @error('avatar')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <p class="text-muted mt-2" style="font-size:12px">
                                Upload an image below 2 MB<br /> Accepted formats: JPG, PNG
                            </p>
                        </div>
                    </div>
                </form>
            </div>

        </div>

        <!-- Profile Information Section -->
        <div class="card">
            <div class="card-header">
                <h4>Profile Information</h4>
            </div>
            <div class="card-body">
                <h5 class="mb-3">
                    <i class="ti ti-user text-primary me-1"></i>Basic Information
                </h5>

                <form method="POST" action="{{ route('user.profile.update') }}" data-submit-spinner
                    data-spinner-text="Saving Changes...">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Surname<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="surname"
                                    value="{{ old('surname', ucfirst(Auth::user()->surname)) }}" placeholder="Surname"
                                    required>
                                @error('surname')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Other Names<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="othernames"
                                    value="{{ old('othernames', ucfirst(Auth::user()->othernames)) }}"
                                    placeholder="Other Names" required>
                                @error('othernames')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Phone Number<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" value="{{ Auth::user()->phone }}" readonly>
                                <small class="text-muted">Phone cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Company Name<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" value="{{ Auth::user()->company_name }}"
                                    readonly>
                                <small class="text-muted">Company name cannot be changed</small>
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" placeholder="Address" name="address" rows="3">{{ old('address', Auth::user()->profile?->address) }}</textarea>
                                @error('address')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary shadow-none">
                                <i class="fa fa-save me-1"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password Section (Optional) -->
        <div class="card">
            <div class="card-header">
                <h4>Change Password</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('user.profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Current Password<span class="text-danger ms-1">*</span></label>
                                <input type="password" class="form-control" name="current_password"
                                    placeholder="Current Password" required>
                                @error('current_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">New Password<span class="text-danger ms-1">*</span></label>
                                <input type="password" class="form-control" name="new_password"
                                    placeholder="New Password" required>
                                @error('new_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Confirm Password<span class="text-danger ms-1">*</span></label>
                                <input type="password" class="form-control" name="new_password_confirmation"
                                    placeholder="Confirm Password" required>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary shadow-none">
                                <i class="fa fa-key me-1"></i>Update Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const avatarInput = document.getElementById('avatar-input');
            const profilePreview = document.getElementById('profile-preview');
            const resetButton = document.getElementById('reset-image');
            const submitBtn = document.getElementById('submit-btn');
            const validationDiv = document.getElementById('file-validation');
            const form = document.getElementById('avatar-form');

            // Client-side validation
            avatarInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                validationDiv.innerHTML = '';
                validationDiv.className = 'mt-1';

                if (!file) {
                    resetButton.style.display = 'none';
                    return;
                }

                // Check file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    showError('File size must be less than 2MB.');
                    resetSelection();
                    return;
                }

                // Check file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    showError('Only JPEG and PNG images are allowed.');
                    resetSelection();
                    return;
                }

                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                    resetButton.style.display = 'inline-block';
                    showSuccess('Image selected. Click "Update Photo" to save.');
                };
                reader.readAsDataURL(file);
            });

            resetButton.addEventListener('click', function() {
                resetSelection();
                validationDiv.innerHTML = '';
            });

            // Form submission handler
            form.addEventListener('submit', function(e) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i>Processing...';
            });

            function resetSelection() {
                avatarInput.value = '';
                profilePreview.src = "{{ auth()->user()->profileImageUrl() }}";
                resetButton.style.display = 'none';
            }

            function showError(message) {
                validationDiv.innerHTML = '<div class="text-danger">' + message + '</div>';
                validationDiv.className = 'mt-1';
            }

            function showSuccess(message) {
                validationDiv.innerHTML = '<div class="text-success">' + message + '</div>';
                validationDiv.className = 'mt-1';
            }
        });
    </script>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr('#dob', {
                dateFormat: 'Y-m-d',
                maxDate: 'today'
            });
        });
    </script>
@endpush
