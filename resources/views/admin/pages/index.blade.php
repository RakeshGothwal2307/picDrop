@extends('admin.layout')
@section('title','Manage Pages')
@section('content')
{{-- Tab --}}
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <div class="page-sub-header">
                <h3 class="page-title">Website Manage Pages</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">All Manage Pages</li>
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
                    <li class="nav-item"><a class="nav-link active" href="#faq" data-bs-toggle="tab">FAQs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#privacy" data-bs-toggle="tab">Privacy Policy</a></li>
                    <li class="nav-item"><a class="nav-link" href="#terms" data-bs-toggle="tab">Terms & Conditions</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane show active" id="faq">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">FAQs</h5>
                                <hr>
                                <div class="row">
                                    <div class="col-md-10 col-lg-12">
                                        <form action="{{ route('admin.pages.update') }}" method="post" enctype="multipart/form-data" id="FAQs">
                                            <input type="hidden" name="type" value="FAQs">
                                            @csrf
                                            @php
                                            $faq = json_decode($faqPage->content);
                                            @endphp
                                            <div id="faq-container">
                                                @forelse ($faq as $value)
                                                <div class="row faq-item">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <input type="text" name="que[]" class="ques form-control" value="{{ $value->que }}" placeholder="Please Enter Question">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <input type="text" name="ans[]" class="ans form-control" value="{{ $value->ans }}" placeholder="Please Enter Answer">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 d-flex align-items-start">
                                                        <button type="button" class="btn btn-block btn-outline-primary add-more {{ $loop->first ? 'd-block' : 'd-none' }}"><i class="fas fa-plus"></i></button>

                                                        <button type="button" class="btn btn-block btn-outline-danger remove-faq {{ $loop->first ? 'd-none' : 'd-block' }}"><i class="feather-trash-2"></i></button>
                                                    </div>
                                                </div>
                                                @empty
                                                <div class="row faq-item">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <input type="text" name="que[]" class="ques form-control" value="" placeholder="Please Enter Question">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <input type="text" name="ans[]" class="ans form-control" value="" placeholder="Please Enter Answer">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 d-flex align-items-start">
                                                        <button type="button" class="btn btn-block btn-outline-primary add-more"><i class="fas fa-plus"></i></button>
                                                    </div>
                                                </div>
                                                @endforelse
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 text-center">
                                                    <button class="btn btn-rounded btn-primary" type="submit">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="privacy">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Privacy Policy</h5>
                                <hr>
                                <div class="row">
                                    <div class="col-md-10 col-lg-12">
                                        <form action="{{ route('admin.pages.update') }}" method="post" id="privacy_policy">
                                            @csrf
                                            <input type="hidden" name="type" value="Privacy_Policy">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="">Content</label><span class="text-danger">*</span>
                                                    <div class="form-group">
                                                        <textarea class="form-control pagesummernote" name="content" rows="5">{!! $privacyPage->content !!}</textarea>
                                                        <div class="text-danger mt-2 error-summernote" style="display: none;">
                                                            Content is required and must be at least 300 characters.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 text-center">
                                                    <button class="btn btn-rounded btn-primary" type="submit">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="terms">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Terms & Conditions</h5>
                                <hr>
                                <div class="row">
                                    <div class="col-md-10 col-lg-12">
                                        <form action="{{ route('admin.pages.update') }}" method="post" id="terms_and_condition">
                                            @csrf
                                            <input type="hidden" name="type" value="Terms_Conditions">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="">Content</label><span class="text-danger">*</span>
                                                    <div class="form-group">
                                                        <textarea class="form-control pagesummernote" name="content" rows="5">{!! $termPage->content !!}</textarea>
                                                        <div class="text-danger mt-2 error-summernote" style="display: none;">
                                                            Content is required and must be at least 300 characters.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 text-center">
                                                    <button class="btn btn-rounded btn-primary" type="submit">Save Changes</button>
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
