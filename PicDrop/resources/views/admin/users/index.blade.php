@extends('admin.layout')
@section('title', 'Users')
@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">Users</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Users</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card card-table comman-shadow">
            <div class="card-body">

                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title">Users</h3>
                        </div>
                        <div class="col-auto text-end float-end ms-auto download-grp">
                            <a href="" class="btn btn-rounded btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-default">Add User</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table border-0 star-student table-hover table-center mb-0 datatables table-striped">

                        <thead class="student-thread">
                            <tr>
                                <th>S.N.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>
                                    <h2 class="table-avatar">
                                        <a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="{{$user && $user->image ? asset('storage/user/' . $user->image) : asset('admin/profile/profile.jpg')}}" alt="User Image"></a>
                                        <a href="#">{{$user->firstname ?? ''}} {{ $user->lastname ?? ''}}</a>
                                    </h2>
                                </td>
                                <td>{{$user->email ?? ''}}</td>
                                <td>
                                    @if ($user->status == 1)
                                    <span class="badge rounded-pill badge-soft-success">Active</span>
                                    @else
                                    <span class="badge rounded-pill badge-soft-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="actions ">
                                        <a href="javascript:void(0);" class="btn btn-sm bg-danger-light me-2 editUser" userId="{{$user->id}}" fName="{{$user->firstname}}" lName="{{$user->lastname}}" email="{{$user->email}}" status="{{$user->status}}" image="{{$user && $user->image ? asset('storage/user/' . $user->image) : asset('admin/profile/profile.jpg')}}">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <a href="{{route('admin.user.destroy',$user->id)}}" class="btn btn-sm bg-success-light confirm" message="Delete">
                                            <i class="feather-trash-2"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add User Modal --}}
<div class="modal fade modal_user" id="modal-default" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="userModalTitle">Add User</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addUser" action="{{ route('admin.user.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">

                    <div class="row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group local-forms image-error">
                                <div class="image-upload-single text-center mb-5">
                                    <div class="image-upload-container">
                                        <div class="image-upload-placeholder">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Upload User Image</span>
                                        </div>
                                        <img class="image-single-preview" src="" alt="Preview">
                                        <button type="button" class="remove-image-btn btn btn-danger btn-sm rounded-circle" style="display: none;">×</button>
                                    </div>
                                    <input type="file" name="image" class="image-upload-input d-none" accept=".jpg, .jpeg, .png">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group local-forms">
                                <label>First Name <span class="login-danger">*</span></label>
                                <input type="text" class="form-control firstname" id="firstname" name="firstname" placeholder="Enter User First Name" value="">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group local-forms">
                                <label>Last Name <span class="login-danger">*</span></label>
                                <input type="text" class="form-control lastname" id="lastname" name="lastname" placeholder="Enter User Last name" value="">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group local-forms">
                                <label>Email <span class="login-danger">*</span></label>
                                <input type="email" class="form-control email" id="email" name="email" placeholder="Enter User Email" value="">
                            </div>
                        </div>
                        <div class="col-12 col-sm-12">
                            <div class="form-group">
                                <label class="d-block">Status <span class="login-danger">*</span></label>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="status" id="active" class="form-check-input active" value="1" checked>
                                    <label class="form-check-label" for="active">Active</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="radio" name="status" id="inactive" class="form-check-input inactive" value="0">
                                    <label class="form-check-label" for="inactive">Inactive</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-admin btn-rounded btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
