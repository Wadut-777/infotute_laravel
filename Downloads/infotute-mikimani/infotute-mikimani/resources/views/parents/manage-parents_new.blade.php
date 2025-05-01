@extends('layouts_new.master')

@section('title')
    Parents management
@endsection

@section('custom-css')
    <style>
    </style>
@endsection

@section('main-content')

    <style>
        .loader {
            position: absolute;
            width: 40px;
            height: auto;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            margin: auto
        }

        .example_search {
            max-width: 300px;
            float: right;
            margin-bottom: 5px;
        }

        form.example_search input[type=text] {
            padding: 5px;
            font-size: 14px;
            border: 1px solid grey !important;
            float: left;
            width: 80%;
            background: #f1f1f1;
            color: #43464d;
            box-shadow: 0 0 5px rgba(81, 203, 238, 1);
        }

        form.example_search input[type=text]:focus {
            box-shadow: 0 0 5px rgba(81, 203, 238, 1);
            border: 1px solid rgba(81, 203, 238, 1);
            outline-width: 0;
        }

        ::placeholder {
            color: #43464d;
            opacity: 1;
            font-size: 12px;
            /* Firefox */
        }

        :-ms-input-placeholder {
            /* Internet Explorer 10-11 */
            color: #43464d;
        }

        ::-ms-input-placeholder {
            /* Microsoft Edge */
            color: #43464d;
        }

        form.example_search button {
            float: left;
            width: 20%;
            padding: 5px;
            background: #6772E4;
            color: white;
            font-size: 14px;
            border: 1px solid grey;
            border-left: none;
            cursor: pointer;
        }

        form.example_search button:hover {
            background: #0b7dda;
        }

        form.example_search::after {
            content: "";
            clear: both;
            display: table;
        }

        .table thead tr th {
            font-size: 12px !important;
            font-weight: 700;
            /* text-align: center; */
        }

        .table tbody tr td {
            font-size: 13px !important;
            color: #43464d;


        }
        /* .table tbody tr td::first-letter
        {
            text-transform: uppercase;
        }

        .table tbody tr td
        {
            text-transform: lowercase;
        } */

        .lengthChengerid{
            padding-right: 20px;
            padding-bottom: 5px;
            color: black;

        }
        table td{
            padding: 0.4rem 0.75rem !important;
        }
        tr:nth-child(even) {background-color: #f2f2f2;}

        .table_data{
            background-color: white;
            padding: 0 2px 5px;
            border-radius: 5px;
        }
        table tr:not(:last-child) td:first-child::first-letter {
            text-transform: capitalize;
        }
    </style>

    <div class="container-fluid">
        <div id="loading_ajax" style="display: none">
            <img id="loading-image" class="loader" src="/assets/loading/loading.gif" />
        </div>

        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Manage Parents</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Parents</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Manage</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <span class="lengthChengerid">Show
            <select name="lengthChenger" id="lengthChenger">
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="200">200</option>
                <option value="all">All</option>
              </select>
              entries
            </span>
            <button class="btn btn-primary" style="margin-bottom: 5px;" onclick="exportTableToExcel('parents_table')">Excel</button>
           {{-- <form class="example_search">
                <input type="text" name="search" id="search" autocomplete="off" placeholder="Search Here...">
                <button type="submit" id="search_form"><i class="fa fa-search"></i></button>
            </form>--}}
            <form  class="example_search" action="{{route('search-parent')}}" method="get">
                <div class="form-group">
                    <label class="text-success form-label" for="">Unique Id/Parent Name</label>
                    <input type="text" name="unique_id" value="{{--{{$unique_id}}--}}" class="typeahead form-control" id="search" required>
                    {{-- <button class="btn btn-primary" style="">Retrieve</button>--}}
                    <button {{--type="submit" id="search_form"--}}><i class="fa fa-search"></i></button>
                </div>
            </form>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addParent">
                <i class="fs-6" data-feather="plus"></i>
                <div class="d-inline pt-1">Add Parent</div>
            </button>
        </div>

        <div id="table_data" class="table_data">
            @include('parents.manage-parents-table')
        </div>


        <input type="hidden" name="hidden_page" id="hidden_page" value="1" />
        <input type="hidden" name="hidden_column_name" id="hidden_column_name" value="father_name" />
        <input type="hidden" name="hidden_sort_type" id="hidden_sort_type" value="asc" />

        <div class="modal fade" id="addParent" tabindex="-1" role="dialog"  aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form style="" method="post" action="{{route('save-new-parent')}}">
                        @csrf
                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                            <h4 class="modal-title col-12 text-center" id="myLargeModalLabel" style="color: black">Add Parent</h4>
                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Father Name</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" name="father_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Mother Name</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" name="mother_name" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Mobile No</label>
                                        <span style="color: #ff0000">*</span>
                                        <input type="text" name="mobile" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Email</label>
                                        <input type="text" name="email" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Father Photo</label>
                                        <input type="file" name="father_photo" class="form-control">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="text-success form-label">Mother Photo</label>
                                        <input type="file" name="mother_photo" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        $(document).ready(function() {

            var path = "{{ route('search-parents') }}";

            $( "#search" ).autocomplete({
                source: function( request, response ) {
                    if(request.term.length > 2) {
                        $.ajax({
                            url: path,
                            type: 'GET',
                            dataType: "json",
                            data: {
                                search: request.term
                            },
                            success: function (data) {
                                console.log(data);
                                if(!data.length){
                                    var result = [
                                        {
                                            label: 'No matches found',
                                            value: response.term
                                        }
                                    ];
                                    response(result);
                                }
                                else{
                                    // normal response
                                    response(data);
                                }
                            }
                        });
                    }
                },
                select: function (event, ui) {
                    $('#search').val(ui.item.id_no);
                    console.log(ui.item);
                    return false;
                }
            });

            function clear_icon() {
                $('#id_icon').html('');
                $('#post_title_icon').html('');
            }

            function fetch_data(page, sort_type, sort_by, query, length_chenger) {
                event.preventDefault();
                $("#loading_ajax").show();
                $.ajax({
                    url: "/manage-parents/fetch_data?page=" + page + "&sortby=" + sort_by + "&sorttype=" +
                        sort_type + "&query=" + query + "&lengthchenger=" + length_chenger,
                    success: function(data) {
                        $("#loading_ajax").hide();
                        $('#table_data').html('');
                        $('#table_data').html(data);
                    }
                })
            }

            $(document).on('change', '#lengthChenger', function(event) {
                event.preventDefault();
                //var query = "";
                var query = $('#search').val('');
                var query = $('#search').val();
                //if (query.length > 2 || query.length == 0) {
                if ($('#hidden_page').val() != "") {
                    var page = 1;
                } else {
                    var page = $('#hidden_page').val();
                }
                //var page = $('#hidden_page').val();
                var column_name = $('#hidden_column_name').val();
                var sort_type = $('#hidden_sort_type').val();
                var length_chenger = $('#lengthChenger').val();

                fetch_data(page, sort_type, column_name, query, length_chenger);
                //}
            });

            $(document).on('click', '#search_form', function(event) {
                event.preventDefault();
                var query = $('#search').val();
                //if (query.length > 2 || query.length == 0) {
                if ($('#hidden_page').val() != "") {
                    var page = 1;
                } else {
                    var page = $('#hidden_page').val();
                }
                //var page = $('#hidden_page').val();
                var column_name = $('#hidden_column_name').val();
                var sort_type = $('#hidden_sort_type').val();
                var length_chenger = $('#lengthChenger').val();

                fetch_data(page, sort_type, column_name, query, length_chenger);
                //}
            });

            $(document).on('keyup', '#search', function() {
                // event.preventDefault();
                var query = $('#search').val();
                if (query.length == 0) {
                    if ($('#hidden_page').val() != "") {
                        var page = 1;
                    } else {
                        var page = $('#hidden_page').val();
                    }
                    //var page = $('#hidden_page').val();
                    var column_name = $('#hidden_column_name').val();
                    var sort_type = $('#hidden_sort_type').val();
                    var length_chenger = $('#lengthChenger').val();

                    fetch_data(page, sort_type, column_name, query, length_chenger);
                }
            });

            var order = 'desc';
            $(document).on('click', '.sorting', function() {
                var column_name = $(this).data('column_name');
                var order_type = $(this).data('sorting_type');
                var reverse_order = '';
                if (order == 'asc') {
                    $(this).data('sorting_type', 'desc');
                    reverse_order = order;
                    order = 'desc';
                    clear_icon();
                    $('#' + column_name + '_icon').html(
                        '<span class="glyphicon glyphicon-triangle-bottom"></span>');
                }
                else if(order == 'desc') {
                    $(this).data('sorting_type', 'asc');
                    reverse_order = order;
                    order = 'asc';
                    clear_icon
                    $('#' + column_name + '_icon').html(
                        '<span class="glyphicon glyphicon-triangle-top"></span>');
                }
                // if (order_type == 'asc') {
                //     $(this).data('sorting_type', 'desc');
                //     reverse_order = 'desc';
                //     clear_icon();
                //     $('#' + column_name + '_icon').html(
                //         '<span class="glyphicon glyphicon-triangle-bottom"></span>');
                // }

                // if (order_type == 'desc') {
                //     $(this).data('sorting_type', 'asc');
                //     reverse_order = 'asc';
                //     clear_icon
                //     $('#' + column_name + '_icon').html(
                //         '<span class="glyphicon glyphicon-triangle-top"></span>');
                // }
                $('#hidden_column_name').val(column_name);
                $('#hidden_sort_type').val(reverse_order);
                var page = $('#hidden_page').val();
                var query = $('#search').val();
                var length_chenger = $('#lengthChenger').val();
                fetch_data(page, reverse_order, column_name, query, length_chenger);
            });

            $(document).on('click', '.pagination a', function(event) {
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                $('#hidden_page').val(page);
                var column_name = $('#hidden_column_name').val();
                var sort_type = $('#hidden_sort_type').val();
                var length_chenger = $('#lengthChenger').val();
                var query = $('#search').val();

                $('li').removeClass('active');
                $(this).parent().addClass('active');
                fetch_data(page, sort_type, column_name, query, length_chenger);
            });

            $("#parents_table tbody tr td").on("click", ".clsParent",function () {
                console.log($(this).data('parent'));
                console.log($(this).text());
                let unique_id  =   $(this).data('parent');
                let status     =   $(this).text();
                axios({
                    method  : 'patch',
                    url     : "{{route('update-user-status')}}",
                    data  : {
                        unique_id  :  unique_id,
                        status     :   status,
                    },
                })
                    .then(function (response) {
                        if (response.data.status=="success"){
                            $('#user'+unique_id).removeClass();
                            $('#user'+unique_id).text(response.data.login_status);
                            if(response.data.login_status=="active"){
                                $('#user'+unique_id).addClass('badge badge-pill badge-success clsParent');
                            }
                            else{
                                $('#user'+unique_id).addClass('badge badge-pill badge-danger clsParent');
                            }
                        }
                    })
                    .catch(function (error) {

                    });
            });

        });

        function deleteParent(pid) {
            console.log(pid);
            var check = confirm("Do you want to delete?")
            if(check===true){
                $.ajax({
                    method   : "DELETE",
                    url      : "{{route("delete-parent")}}",
                    dataType : "json",
                    data: {
                        parentID  :  pid,
                        "_token"  :  "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log("successfully");
                        // console.log(response);
                        $("#parent"+response.parentID).remove();
                    },
                    error: function () {
                        console.log("error");
                    }
                })
            }

        }
    </script>


    <script>
        function exportTableToExcel(parents_table, filename = ''){
            var downloadLink;
            var dataType = 'application/vnd.ms-excel';
            var tableSelect = document.getElementById(parents_table);
            var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
            //var tableHTML = tableSelect.outerHTML.replace(/ /g, ‘%20’).replace(/#/g, ‘%23’);

            // Specify file name
            filename = filename?filename+'.xls':'parents_data_table.xls';

            // Create download link element
            downloadLink = document.createElement("a");

            document.body.appendChild(downloadLink);

            if(navigator.msSaveOrOpenBlob){
                var blob = new Blob(['\ufeff', tableHTML], {
                    type: dataType
                });
                navigator.msSaveOrOpenBlob( blob, filename);
            }else{
                // Create a link to the file
                downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

                // Setting the file name
                downloadLink.download = filename;

                //triggering the function
                downloadLink.click();
            }
        }

    </script>

@endsection
