@extends('layouts.UI.master')

@section('title')
    Parents management
@endsection

@section('custom-css')
    <style>
    </style>
@endsection

@section('main-content')
    <div class="container-fluid">
        <div class="page-header">
            <h4 class="page-title">Manage Parents</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Parents</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manage</li>
            </ol>
        </div>
        <table class="table table-bordered" id="users-table" style="background-color: white">
            <thead>
                <tr>
                    <th>Sl No.</th>
                    <th>Unique Id</th>
                    <th>Father Name</th>
                    <th>Mother Name</th>
                    <th>Parents Phone</th>
                    <th>Parents Email</th>
                    <th>Students</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>

        @push('scripts')

        {{-- <link href="https://datatables.yajrabox.com/css/datatables.bootstrap.css" rel="stylesheet"> --}}
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">
        <link href="https://datatables.yajrabox.com/css/datatables.bootstrap.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">
        <script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js
        "></script>
        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.html5.min.js"></script>
        <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/2.0.1/js/buttons.print.min.js"></script>
        <script>
        $(function() {
            $('#users-table').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                responsive: true,
                // searchable: true,
                // orderable: true,
                ajax: '{{route("manage-parents-data")}}',
                columns: [
                    {"data": 'sl_no',
                    orderable: false,
                    searchable: false},
                    { data: 'unique_id', name: 'unique_id' },
                    { data: 'father_name', name: 'father_name' },
                    { data: 'mother_name', name: 'mother_name' },
                    { data: 'mobile', name: 'mobile' },
                    { data: 'email', name: 'email' },
                    { data: 'students', name: 'students' },
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],

            });
        });

        </script>
        @endpush

    </div>
@endsection


