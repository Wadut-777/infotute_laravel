@extends('layouts.master1')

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

    <div class="container">
        <div class="row">

            <div class="col-md-12">
                {{--                @can('dept_list')--}}
                <div class="card" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        <span style="padding-top: 3%;font-weight: bold">All Cafeteria : </span>
                    </div>
                    <div class="card-body" style="">
                        <div class="table-responsive">
                            <table width="100%" id="cafe_list" class="table table-bordered table-striped table-condensed data-table display data-table text-nowrap">
                                <thead style="background-color: #80bdff">
                                <tr>
                                    <th>sl</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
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
                                            <a href="{{route('display-menu',$cafe->id)}}"><i class="fas fa-bars"></i></a>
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
