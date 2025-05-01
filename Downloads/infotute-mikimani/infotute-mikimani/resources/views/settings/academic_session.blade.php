@extends('layouts.UI.master')
@section('title')
    Active Current Academic Session
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="">
                <h4 class="page-title">Active Current Academic Session</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Tables</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Tables</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="card" style="width: 100%!important;">
                        <div class="card-header" style="">
                        </div>
                        <div class="card-body">
                            <form action="{{route('update-current-session')}}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="">Session</label>
                                    <select name="session_id" id="" class="form-control">
                                        <option value="" selected hidden>select</option>
                                        @foreach($acc_session as $sess)
                                            <option value="{{$sess->id}}" @if(Session::get('acc_session')==$sess->id) selected @endif>{{$sess->session_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="submit" value="submit">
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
