@extends('layouts_new.master')
@section('title')
    School Structure
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/Academic Configuration.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">School Blocks</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">School Structure</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">School Blocks</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-success alert-dismissible" id="message" hidden>
                <button type="button" class="close" data-bs-dismiss="alert">&times;</button>
                <span id="messageDetail"></span>
            </div>
            <div class="block-box">
            <div class="row gx-2 gx-xxl-4 gy-2">
                @foreach($allBlocks as $block)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 col-xxl-3">
                            <div class="box bb-3 border-info">
                                <div class="d-flex flex-column justify-content-center text-center">
                                    <div class="h-150 position-relative sub-card1">
                                        <div class="sub-card1-img position-absolute top-100 start-50 translate-middle">
                                            <i class="fa fa-home avatar avatar-xl rounded-circle bg-warning-light fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="mt-40 mb-2">
                                        <span class="fs-4">Administrative</span>
                                    </div>
                                    <div class="d-flex flex-row justify-content-center">
                                        <div class="m-1">
                                            <a class="btn waves-effect waves-light full-screen btn-primary-light fs-5 p-2"> 100 </a>
                                        </div>
                                        <div class="m-1">
                                            <a class="btn waves-effect waves-light full-screen btn-success-light fs-5 p-2"> 50 </a>
                                        </div>
                                        <div class="m-1">
                                            <a class="btn waves-effect waves-light full-screen btn-danger-light fs-5 p-2"> 50 </a>
                                        </div>
                                    </div>
                                    <div class="mt-3 mb-4">
                                        <a href="{{route('school-structure-ui',[$block->id])}}" class="btn waves-effect waves-light full-screen btn-success btn-rounded"> View </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endforeach
            </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>

    </script>
@endsection
