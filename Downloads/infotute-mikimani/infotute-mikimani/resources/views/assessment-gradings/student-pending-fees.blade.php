@extends('layouts_new.master')
@section('title')
    Grade Book Status
@endsection
@section('custom-css')
    <style>
    #demoDW {
    width: 100%;
    max-height: 550px;
    overflow: auto;
    }

    /* (B) STICKY HEADERS */
    #demoDT th {
    position: sticky;
    top: 0;
    z-index: 2;
    }
    #demoDT th[scope=row] {
    left: 0;
    z-index: 1;
    }

    #demoDT th { background: #e4ebff; }
    #demoDT td { background: #f9fafc; }
     </style>
@endsection
@section('main-content')

    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/assesment & grading.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Grade Book Status</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("assessments_gr_setup")}}">Assessment & Grading</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Student Pending Fees</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-body">
                    <div id="demoDW" class="table-responsive">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 export_functions" id="demoDT">
                            <thead class="text-center">
                            <tr>
                                <th>Sl No</th>
                                <th>Roll No</th>
                                <th>Unique Id</th>
                                <th>Student Name</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">
                            @php $sl=0; @endphp
                            @foreach($students as $key=>$std)
                                @php $sl++; @endphp
                                @if(\App\Services\MyHelper::checkStdPendingFees($std['id'],$grade_id)=="pending")
                                <tr>
                                    <td>{{$sl}}</td>
                                    <td>{{$std['roll_number']}}</td>
                                    <td>{{$std['id_no']}}</td>
                                    <td>{{$std['std_full_name']}}</td>
                                </tr>
                                @endif
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')

@endsection
