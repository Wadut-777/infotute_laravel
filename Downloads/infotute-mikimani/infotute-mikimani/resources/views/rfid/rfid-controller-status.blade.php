@extends('layouts_new.master')
@section('title')
    RFID Controller Status
@endsection

@section('main-content')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">RFID</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">RFID</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">RFID</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <form id="myForm" action="{{ route('retrieve-datewise-controller') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-2 col-sm-2">
                        <div class="form-group">
                            <label class="text-success form-label" for="Date">Date</label>
                            <input type="text" class="form-control my_date_picker" value="{{$date}}" name="Date" id="Date">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <div class="form-group">
                            <input type="submit" value="Search" class="btn btn-primary" style="margin-top: 10%">
                        </div>
                    </div>
                </div>
            </form>
            @can('rfid-controller-status')
                @if(!in_array('rfid-controller-status', \Illuminate\Support\Facades\Session::get('block_permissions')))
                    <div class="col-xl-12 col-12">
                        <div class="box">
                            <div class="box-header"style="background-color: #e1e9ed; font-size: large;">Controllers</div>
                            @if($show == 0)
                            @if($controllers)
                                <div class="box-body">
                                    <div class="inner-user-div3">
                                        <div class="row">
                                            @foreach($controllers as $key=>$con)
                                            <div class="col-6">
                                                <div class="d-flex align-items-center mb-10">
                                                    <div class="d-flex flex-column flex-grow-1 fw-500">
                                                        <a href="#" class="text-dark hover-primary mb-1 fs-16">
                                                            @if($con->name<>null)
                                                                {{$con->name}}
                                                            @else
                                                                Controller {{++$key}}
                                                            @endif
                                                        </a>
                                                        @foreach($con->sync_at  as $syn)
                                                        <span class="text-fade">
                                                                    Sync :
                                                                {{\Carbon\Carbon::parse($syn->created_at)->format('h:i:s')}}
                                                        </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                            @endif
                            @endif

                            @if($show == 1)
                                @if($controllers)
                                    <div class="box-body">
                                        <div class="inner-user-div3">
                                            <div class="row">
                                                @foreach($controllers as $key=>$con)
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center mb-10">
                                                            <div class="d-flex flex-column flex-grow-1 fw-500">
                                                                <a href="#" class="text-dark hover-primary mb-1 fs-16">
                                                                    @if($con->name<>null)
                                                                        {{$con->name}}
                                                                    @else
                                                                        Controller {{++$key}}
                                                                    @endif
                                                                </a>
                                                                @foreach($con->sync_at  as $syn)
                                                                    <span class="text-fade">
                                                                    Sync :
                                                                {{\Carbon\Carbon::parse($syn->created_at)->format('h:i:s')}}
                                                        </span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif

                        </div>
                    </div>
                @endif
            @endcan

        </div>
    </div>
@endsection

@section('custom-script')
<script>



    $(function() {


    });
</script>
@endsection


