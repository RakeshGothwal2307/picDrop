@extends('admin.layout')
@section('title','Service')
@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">Service</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Service</li>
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
                            <h3 class="page-title">Service</h3>
                        </div>
                        <div class="col-auto text-end float-end ms-auto download-grp">
                            <a href="" class="btn btn-rounded btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-default">Add Service</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table border-0 star-student table-hover table-center mb-0 datatables table-striped">

                        <thead class="student-thread">
                            <tr>
                                <th>S.N.</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>
                                    <h2 class="table-avatar">
                                        <a href="#" class="avatar avatar-sm me-2"><img class="avatar-img rounded-circle" src="{{ $service->image ? asset('storage/service/' . $service->image) : asset('admin/profile/profile.jpg') }}" alt="Service Image"></a>
                                        <a href="#">{{$service->name ?? ''}}</a>
                                    </h2>
                                </td>
                                <td>{{$service->description ?? ''}}</td>
                                <td>
                                    @if ($service->status == 1)
                                    <span class="badge rounded-pill badge-soft-success">Active</span>
                                    @else
                                    <span class="badge rounded-pill badge-soft-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="actions ">
                                        <a href="javascript:void(0);" class="btn btn-sm bg-danger-light me-2 editService" serviceId="{{$service->id}}" serviceName="{{$service->name}}" serviceDes="{{$service->description}}" serviceMin="{{$service->min_weight}}" serviceMax="{{$service->max_weight}}" serviceStatus="{{$service->status}}" serviceImg="{{ $service->image ? asset('storage/service/' . $service->image) : asset('admin/profile/profile.jpg') }}">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <a href="{{route('admin.service.destroy',$service->id)}}" class="btn btn-sm bg-success-light confirm" message="Delete">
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

{{-- Add Service Modal --}}
<div class="modal fade modal_service" id="modal-default" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="serviceModalTitle">Add Service</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addService" action="{{ route('admin.service.store')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            <div class="form-group local-forms image-error">
                                <div class="image-upload-single text-center mb-5">
                                    <div class="image-upload-container">
                                        <div class="image-upload-placeholder">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Upload Service Image</span>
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
                                <label>Name <span class="login-danger">*</span></label>
                                <input type="text" class="form-control name" id="name" name="name" placeholder="Enter Service Name" value="">
                            </div>
                        </div>

                        <div class="col-12 col-sm-12">
                            <div class="form-group local-forms">
                                <label>Description <span class="login-danger">*</span></label>
                                <textarea class="form-control description" id="description" name="description" placeholder="Enter Service Description"></textarea>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Min. Weight <span class="login-danger">*</span></label>
                                <input type="number" class="form-control min_weight" id="min_weight" name="min_weight" placeholder="Enter Min. Weight" value="">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="form-group local-forms">
                                <label>Max. Weight <span class="login-danger">*</span></label>
                                <input type="number" class="form-control max_weight" id="max_weight" name="max_weight" placeholder="Enter Max. Weight" value="">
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
