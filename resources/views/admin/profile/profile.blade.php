@extends('admin.layout')
@section('title', 'Profile')
@section('content')
@php
$admin = auth()->guard('admin')->user();
@endphp
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">Profile</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Edit Profile</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="profile-section">
                <img src="{{ $admin->image ? asset('storage/admin/profile/' . $admin->image) : asset('/admin/profile/profile.jpg') }}" alt="profile-image" class="rounded-circle shadow mb-3 show_image" style="width: 150px; height: 150px; object-fit: cover;">

                <h5 class="mb-3 mt-2">{{ $admin->fullname }}</h5>

                <ul class="list-inline mb-3 social-icons">
                    @if($setting->facebook)<li class="list-inline-item"><a href="{{ $setting->facebook }}" target="_blank"><i class="fab fa-facebook"></i></a></li>@endif
                    @if($setting->instagram)<li class="list-inline-item"><a href="{{ $setting->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a></li>@endif
                    @if($setting->twitter)<li class="list-inline-item"><a href="{{ $setting->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a></li>@endif
                    @if($setting->linkedin)<li class="list-inline-item"><a href="{{ $setting->linkedin }}" target="_blank"><i class="fab fa-linkedin"></i></a></li>@endif
                    @if($setting->youtube)<li class="list-inline-item"><a href="{{ $setting->youtube }}" target="_blank"><i class="fab fa-youtube"></i></a></li>@endif
                    @if($setting->pinterest)<li class="list-inline-item"><a href="{{ $setting->pinterest }}" target="_blank"><i class="fab fa-pinterest"></i></a></li>@endif
                </ul>
            </div>
        </div>

        <div class="card mt-3 p-3">
            <div class="contact-info">
                <p class="mb-1"><small class="text-muted">Email:</small><br>{{ $admin->email ?? '' }}</p>
                <hr class="my-2">
                <p class="mb-1"><small class="text-muted">Phone:</small><br>{{ $admin->phone ?? '' }}</p>
                <hr class="my-2">
                <p class="mb-0"><small class="text-muted">Address:</small><br>{{ $admin->address ?? '' }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card bg-white">
            <div class="card-body">
                <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#personal-info">Personal Info</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#change-password">Change Password</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#delete-account">Delete Account</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane show active" id="personal-info">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card comman-shadow">
                                    <div class="card-body">
                                        <form id="changeInfo" action="{{ route('admin.update.info') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">Personal Info</h5>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>First Name <span class="login-danger">*</span></label>
                                                        <input name="firstname" class="form-control @error('firstname') is-invalid @enderror" value="{{ $admin->firstname }}" type="text">
                                                        @error('firstname')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Last Name <span class="login-danger">*</span></label>
                                                        <input name="lastname" class="form-control @error('lastname') is-invalid @enderror" value="{{ $admin->lastname }}" type="text">
                                                        @error('lastname')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Email <span class="login-danger">*</span></label>
                                                        <input name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $admin->email }}" type="email">
                                                        @error('email')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Address <span class="login-danger">*</span></label>
                                                        <input name="address" class="form-control @error('address') is-invalid @enderror" value="{{ $admin->address }}" type="text">
                                                        @error('address')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Phone No. <span class="login-danger">*</span></label>
                                                        <input name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $admin->phone }}" type="number">
                                                        @error('phone')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label for="file">Profile <span class="login-danger">*</span></label>
                                                        <div class="settings-btn">
                                                            <label for="file" style="cursor: pointer; margin-bottom: 0;">
                                                                Upload Profile Image <i class="fas fa-cloud-upload-alt"></i>
                                                            </label>
                                                            <input type="file" accept=".jpg, .jpeg, .png" name="image" id="file" class="hide-input profile @error('image') is-invalid @enderror">
                                                        </div>
                                                        @error('image')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-12 text-center">
                                                    <button type="submit" class="btn btn-rounded btn-primary">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="change-password">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card comman-shadow">
                                    <div class="card-body">
                                        <form id="changePassword" action="{{ route('admin.update.password') }}" method="post">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">Change Password</h5>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Current Password <span class="login-danger">*</span></label>
                                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="Enter Current Password" value="">
                                                        @error('current_password')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>New Password <span class="login-danger">*</span></label>
                                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="new_password" name="password" placeholder="Enter New Password" value="">
                                                        @error('password')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Confirm Password <span class="login-danger">*</span></label>
                                                        <input type="password" class="form-control @error('confirm_password') is-invalid @enderror" id="confirm_password" name="confirm_password" placeholder="Enter Confirm Password" value="">
                                                        @error('confirm_password')
                                                        <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-12 text-center">
                                                    <button type="submit" class="btn btn-rounded btn-primary">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="delete-account">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card common-shadow">
                                    <div class="card-body">
                                        <form id="deleteAccount" action="{{ route('admin.delete.account') }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <h5 class="form-title student-info mb-3">Delete Account</h5>

                                            <p class="mb-4 text-muted">
                                                Deleting your account is a <strong>permanent action</strong>. Once deleted, all your data will be removed from our system and <strong>cannot be recovered</strong>.
                                                Please make sure to back up any important information before proceeding.
                                            </p>

                                            <div class="form-group local-forms mb-4">
                                                <label for="password">Enter Your Password <span class="text-danger">*</span></label>
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter Your Password">
                                                @error('password')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="text-center mb-3">
                                                <button type="submit" class="btn btn-primary btn-rounded">
                                                    Delete Account
                                                </button>
                                            </div>

                                            <p class="text-center text-muted mb-0">
                                                If you are sure about deleting your account, enter your password and click the <strong>"Delete Account"</strong> button.
                                            </p>
                                        </form>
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
@endsection
