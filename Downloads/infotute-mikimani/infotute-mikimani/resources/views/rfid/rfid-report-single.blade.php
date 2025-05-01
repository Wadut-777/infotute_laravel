@extends('layouts_new.master')
@section('title')
    RFID Report
@endsection
@section('custom-css')

@endsection
@section('main-content')
    <!-- Page Content Wrapper-->
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">RFID Report</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">RFID</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">RFID Report</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box">
                <div class="box-body">
                    <form action="{{'search-report-single'}}" method="GET">
                            @csrf
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group">
                                    <label class="form-label text-success">Select</label>
                                    <select class="form-control select2" name="date" required>
                                        <option value="" selected disabled hidden>Select</option>
                                        <option value="punch_date" @if($date=="punch_date") selected @endif> Punch Date</option>
                                        <option value="save_date" @if($date=="save_date") selected @endif> Save Date</option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-2">
                            <div class="form-group">
                            <label class="text-success form-label"> From</label>
                            <input class="form-control my_date_picker" type="text" name="fromDate" id="fromDate" value="{{$fromDate}}">
                            </div>
                        </div>
                                <div class="col-2">
                            <div class="form-group">
                            <label class="text-success form-label"> To</label>
                            <input class="form-control my_date_picker" type="text" name="toDate" id="toDate" value="{{$toDate}}">
                            </div>
                        </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <label class="text-success form-label"> Search User</label>
                                        <input type="search" name="unique_id" value="{{$unique_id}}" class="typeahead form-control" id="search" placeholder="Search" aria-label="Search">
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button type="submit" class="btn btn-primary" style="margin-top: 11%">Find</button>
                                </div>
                            </div>
                        </form>

                    @if($show==1)
                    <div class="table-responsive" style="margin-top: 5%">
                        <table class="table table-bordered table-hover nowrap margin-top-10 w-p100 search_functions">
                            <thead class="bg-secondary text-center">
                            <tr>
                                <th>Sl</th>
                                <th>MID</th>
                                <th>Punched Date</th>
                                <th>Save Date</th>
                                <th>User</th>
                            </tr>
                            </thead>
                            <tbody class="text-center">
                            @php $sl=0; @endphp
                            @foreach($report as $key=>$reports)
                                @php $sl++; @endphp
                                <tr>
                                    <td>{{$sl}}</td>
                                    <td>{{$reports->MID}}</td>
                                    <td>{{\Carbon\Carbon::parse($reports->result_date)->format('d-m-Y H:i:s')}}</td>
                                    <td>{{\Carbon\Carbon::parse($reports->created_at)->format('d-m-Y H:i:s')}}</td>
                                    <td>
                                        @php $data =   \App\Services\MyHelper::getRfid($reports->RFID) @endphp
                                        @if($data<>null)
                                            {{$data}}
                                        @else
                                            {{$reports->RFID}}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        $(function() {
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

        var path = "{{ route('dashboard-search') }}";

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

    </script>
@endsection



