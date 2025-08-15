@extends('admin.layout')
@section('title','Setting')
@section('content')
@inject('mail', 'App\Models\MailSetting')
@php
$mailSett = $mail::first();
@endphp
{{-- Tab --}}
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">Website Setting</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Website Setting</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-body">
                <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#generalSetting">General Setting</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#socialLink">Social Link</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#smtp">SMTP Configration</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane show active" id="generalSetting">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card comman-shadow">
                                    <div class="card-body">
                                        <form action="{{ route('admin.setting.update') }}" method="post" enctype="multipart/form-data" id="generalSettingForm">
                                            <input type="hidden" name="type" value="General Setting">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">General Setting</h5>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Website Name <span class="login-danger">*</span></label>
                                                        <input type="text" name="web_name" class="form-control" value="{{ $setting->web_name }}" placeholder="Enter Website Name">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Email <span class="login-danger">*</span></label>
                                                        <input type="email" name="email" class="form-control" value="{{ $setting->email }}" placeholder="Enter Email Address">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mobile <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="phone" value="{{ $setting->phone }}" placeholder="Enter Your Mobile Number">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Address <span class="login-danger">*</span></label>
                                                        <input type="text" name="address" class="form-control" value="{{ $setting->address }}" placeholder="Enter Address">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Content <span class="login-danger">*</span></label>
                                                        <input type="text" name="content" class="form-control" value="{{ $setting->content }}" placeholder="Enter Footer Content">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Footer Text <span class="login-danger">*</span></label>
                                                        <input type="text" name="footer_text" class="form-control" value="{{ $setting->footer_text }}" placeholder="Enter Footer Text">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms image-error">
                                                        <div class="image-upload-single text-center mb-5">
                                                            <div class="image-upload-container">
                                                                <div class="image-upload-placeholder" style="{{ $setting->favicon ? 'display: none;' : 'display: block;'}}">
                                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                                    <span>Upload Favicon Image</span>
                                                                </div>
                                                                <img class="image-single-preview" src="{{$setting && $setting->favicon ? asset('storage/website/favicon/' .$setting->favicon) : asset('website/favicon/favicon.png')}}" alt="Preview" style="{{ $setting->favicon ? 'display: block;' : 'display: none;'}}">
                                                                <button type="button" class="remove-image-btn btn btn-danger btn-sm rounded-circle" style="{{ $setting->favicon ? 'display: block;' : 'display: none;'}}">×</button>
                                                            </div>
                                                            <input type="file" name="favicon" class="image-upload-input d-none" accept=".jpg, .jpeg, .png">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms image-error">
                                                        <div class="image-upload-single text-center mb-5">
                                                            <div class="image-upload-container">
                                                                <div class="image-upload-placeholder" style="{{ $setting->header_logo ? 'display: none;' : 'display: block;'}}">
                                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                                    <span>Upload Header Logo</span>
                                                                </div>
                                                                <img class="image-single-preview" src="{{$setting && $setting->header_logo ? asset('storage/website/header_logo/' .$setting->header_logo) : asset('website/header_logo/header_logo.png')}}" alt="Preview" style="{{ $setting->header_logo ? 'display: block;' : 'display: none;'}}">
                                                                <button type="button" class="remove-image-btn btn btn-danger btn-sm rounded-circle" style="{{ $setting->header_logo ? 'display: block;' : 'display: none;'}}">×</button>
                                                            </div>
                                                            <input type="file" name="header_logo" class="image-upload-input d-none" accept=".jpg, .jpeg, .png">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms image-error">
                                                        <div class="image-upload-single text-center mb-5">
                                                            <div class="image-upload-container">
                                                                <div class="image-upload-placeholder" style="{{ $setting->footer_logo ? 'display: none;' : 'display: block;'}}">
                                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                                    <span>Upload Footer Logo</span>
                                                                </div>
                                                                <img class="image-single-preview" src="{{$setting && $setting->footer_logo ? asset('storage/website/footer_logo/' .$setting->footer_logo) : asset('website/footer_logo/footer_logo.png')}}" alt="Preview" style="{{ $setting->footer_logo ? 'display: block;' : 'display: none;'}}">
                                                                <button type="button" class="remove-image-btn btn btn-danger btn-sm rounded-circle" style="{{ $setting->footer_logo ? 'display: block;' : 'display: none;'}}">×</button>
                                                            </div>
                                                            <input type="file" name="footer_logo" class="image-upload-input d-none" accept=".jpg, .jpeg, .png">
                                                        </div>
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
                    <div class="tab-pane" id="socialLink">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card comman-shadow">
                                    <div class="card-body">
                                        <form action="{{ route('admin.setting.update') }}" method="post" enctype="multipart/form-data" id="socialLinkForm">
                                            <input type="hidden" name="type" value="Social Links">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">Social Link</h5>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Facebook <span class="login-danger">*</span></label>
                                                        <input type="text" name="facebook" class="form-control" value="{{ $setting->facebook }}" placeholder="Enter Your Facebook Url">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Instagram <span class="login-danger">*</span></label>
                                                        <input type="text" name="instagram" class="form-control" value="{{ $setting->instagram }}" placeholder="Enter Your Instagram Url">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Linkedin <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="linkedin" value="{{ $setting->linkedin }}" placeholder="Enter Your Linkedin Url">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Twitter <span class="login-danger">*</span></label>
                                                        <input type="text" name="twitter" class="form-control" value="{{ $setting->twitter }}" placeholder="Enter Your Twitter Url">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Youtube <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="youtube" value="{{ $setting->youtube }}" placeholder="Enter Your YouTube Url">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Pinterest <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="pinterest" value="{{ $setting->pinterest }}" placeholder="Enter Your Pinterest Url">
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
                    <div class="tab-pane" id="smtp">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card comman-shadow">
                                    <div class="card-body">
                                        <form action="{{ route('admin.setting.update') }}" method="post" enctype="multipart/form-data" id="smtpForm">
                                            <input type="hidden" name="type" value="Email Setting">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">SMTP Configration</h5>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail Transport <span class="login-danger">*</span></label>
                                                        <input type="text" name="mail_transport" class="form-control" value="{{ $mailSett->mail_transport }}" placeholder="Enter Your Mail Transport">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail Host <span class="login-danger">*</span></label>
                                                        <input type="text" name="mail_host" class="form-control" value="{{ $mailSett->mail_host }}" placeholder="Enter Your Mail Host">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail Port <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="mail_port" value="{{ $mailSett->mail_port }}" placeholder="Enter Your Mail Port">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail Username <span class="login-danger">*</span></label>
                                                        <input type="text" name="mail_username" class="form-control" value="{{ $mailSett->mail_username }}" placeholder="Enter Your Mail Username">
                                                    </div>
                                                </div>  
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail Password <span class="login-danger">*</span></label>
                                                        <input type="password" class="form-control" name="mail_password" value="{{ $mailSett->mail_password }}" placeholder="Enter Your Mail Password">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail Encryption <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="mail_encryption" value="{{ $mailSett->mail_encryption }}" placeholder="Enter Your Mail Encryption">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Mail From <span class="login-danger">*</span></label>
                                                        <input type="text" class="form-control" name="mail_from" value="{{ $mailSett->mail_from }}" placeholder="Enter Your Mail From">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
