@extends('layouts.master1')
@section('custom-style')
    <style>

    </style>
@endsection
@section('main-content')
    <div class="container-fluid" id="idDivBlock">
        @include('layouts.messages')
        <div class="row" style="margin-top: 1%">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Student(s)</div>
                    <div class="card-body">
                        @if($type=="student")
                            <table class="table table-striped data-table">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">ID Name</th>
                                    <th scope="col">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($allIds as $key=>$singleIds)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>
                                            {{$singleIds->id_name}}
                                        </td>
                                        <td>
                                            <a href="{{route('display-id-template',[\Vinkla\Hashids\Facades\Hashids::encode($singleIds->id),$sId])}}"><i class="fa fa-eye" style="color: #047d65"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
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
        catch (err) {
            console.log('catch data table error : all-classes');
            console.log(err.message);
        }
    </script>
@endsection
