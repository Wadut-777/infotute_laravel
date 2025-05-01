@extends('layouts_new.master')
@section('title')
    Active Current Academic Session
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Active Current Academic Session</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Change Academic Session</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Change Academic Session</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card">
                        <div class="card-header" style="">
                            <h4>Change Academic Session</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{route('update-current-session')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-5">
                                        <span>Current Active Session : </span>
                                        <span style="color: #cc12c6;font-weight: bolder">@if ($acc_session_name<>''){{$acc_session_name->session_name}} @endif</span>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 1%;">
                                    <div class="col-5">
                                        <div class="form-group">
                                            <label class="text-success form-label" for="">Session</label>
                                            <select name="session_id" id="" class="form-control select2">
                                                <option value="" selected hidden>select</option>
                                                @foreach($acc_session as $sess)
                                                    <option value="{{$sess->id}}" @if(Session::get('acc_session')==$sess->id) selected @endif>{{$sess->session_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input class="btn btn-primary" type="submit" value="submit">
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
@section('custom-script')
    <script>
        $(function () {
            try {
                if ($.fn.DataTable !== undefined) {
                    $('.data-table').DataTable({
                        paging: true,
                        searching: true,
                        info: true,
                        lengthChange: true,
                        lengthMenu: [10, 30, 50, 100],
                        columnDefs: [{
                            targets: [0, -1], // column or columns numbers
                            orderable: false // set orderable for selected columns
                        }],
                    });
                }
            }
            catch (err){
                console.log('catch data table error');
                console.log(err.message);
            }
        })

    </script>
@endsection
