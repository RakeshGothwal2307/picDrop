@extends('admin.layout')
@section('title','Notifications')
@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">Notifications</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Notifications</li>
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
                            <h3 class="page-title">Notifications</h3>
                        </div>
                        <div class="col-auto text-end float-end ms-auto download-grp">
                            <a href="{{ route('admin.notifications.delete.all')}}" class="btn btn-rounded btn-outline-primary">Delete All</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table border-0 star-student table-hover table-center mb-0 datatables table-striped">

                        <thead class="student-thread">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Read At</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notifications as $notification)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$notification->data['title'] ?? 'No Title'}}</td>
                                <td>{{$notification->data['message'] ?? 'No Message'}}</td>
                                <td>
                                    @if ($notification->read_at)
                                    <span class="badge rounded-pill badge-soft-success">Read</span>
                                    @else
                                    <span class="badge rounded-pill badge-soft-danger">Unread</span>
                                    @endif
                                </td>
                                <td>{{$notification->created_at->diffForHumans()}}</td>
                                <td>
                                    @if ($notification->read_at)
                                    <span class="badge rounded-pill badge-soft-success">{{$notification->read_at->format(' d-m-Y H:i:s')}}</span>                                    
                                    @else
                                    <span class="badge rounded-pill badge-soft-danger">Not Read</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="actions">
                                        @if (!$notification->read_at)
                                        <a href="{{ route('admin.notifications') }}" class="btn btn-sm bg-success-light me-2 mark-as-read" data-id="{{ $notification->id }}">
                                            <i class="feather-check"></i>
                                        </a>
                                        @endif
                                        <a href="{{ route('admin.notifications.delete', $notification->id) }}" class="btn btn-sm bg-danger-light confirm" message="Delete">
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
@endsection
