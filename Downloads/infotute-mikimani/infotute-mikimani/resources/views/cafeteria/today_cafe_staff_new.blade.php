@extends('layouts_new.master')

@section('title')
    Cafeteria
@endsection
@section('custom-style')
    <style>
        .form-control {
            display: block;
            width: 100%;
            height: calc(2.25rem + 2px);
            padding: .375rem .75rem;
            font-size: 15px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
    </style>
@endsection

@section('main-content')

    <div class="container-fluid">
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Menu</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Cafeteria</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Menu</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                {{--                @can('dept_list')--}}
                <div class="box">
                    <div class="box-header box bb-2 border-warning">
                        <span style="font-weight: bold">All Cafeteria : </span>
                    </div>
                    <div class="box-body" style="">
                        <div class="table-responsive">
                            <table id="cafe_list" class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                <thead class="bg-secondary" style="text-align: center">
                                <tr>
                                    <th>sl</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody class="text-center">
                                @php $sl=0; @endphp
                                @foreach($getCafe as $cafe)
                                    @php $sl++; @endphp
                                    <tr id="cafe{{$cafe->id}}">
                                        <td>{{$sl}}</td>
                                        <td>
                                            <span>{{$cafe->cafe_name}}</span>
                                        </td>
                                        <td>
                                            <span>{{$cafe->phone}}</span>
                                        </td>
                                        <td>
                                            <a href="{{route('display-menu',$cafe->id)}}"><i class="glyphicon glyphicon-menu-hamburger"></i></a>
                                            {{--@can('dept_delete')--}}
                                            {{--<span style="color: red;padding-left: 7px">--}}
                                            {{--<i title="Delete" class="fas fa-trash" id="" onclick="ajaxDeleteDepartment({{$cafe->id}})"></i>--}}
                                            {{--</span>--}}
                                            {{--@endcan--}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{--@endcan--}}

            </div>
        </div>
    </div>

@endsection


@section('custom-script')
    <script>

        $(document).ready(function () {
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

        });
    </script>
@endsection
