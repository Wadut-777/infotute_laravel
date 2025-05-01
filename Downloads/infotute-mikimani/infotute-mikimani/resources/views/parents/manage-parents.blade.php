@extends('layouts.UI.master')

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
        <div class="page-header">
            <h4 class="page-title">Manage Parents</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Parents</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manage</li>
            </ol>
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
            <form class="example_search">
                <input type="text" name="search" id="search" autocomplete="off" placeholder="Search Here...">
                <button type="submit" id="search_form"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div id="table_data" class="table_data">
            @include('parents.manage-parents-table')
        </div>


        <input type="hidden" name="hidden_page" id="hidden_page" value="1" />
        <input type="hidden" name="hidden_column_name" id="hidden_column_name" value="father_name" />
        <input type="hidden" name="hidden_sort_type" id="hidden_sort_type" value="asc" />

    </div>

    <script>
        $(document).ready(function() {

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
                                $('#user'+unique_id).addClass('btn btn-success clsParent');
                            }
                            else{
                                $('#user'+unique_id).addClass('btn btn-danger clsParent');
                            }
                        }
                    })
                    .catch(function (error) {

                    });
            });

        });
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
