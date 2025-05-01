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
                    <form action="{{route('search-report')}}" method="get">
                            @csrf
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group">
                                    <label class="form-label text-success">Select</label>
                                    <select class="form-control select2 fromDate" name="date" id="type"required>
                                        <option value="" selected disabled hidden>Select</option>
                                        <option value="punch_date"> Punch Date</option>
                                        <option value="save_date"> Save Date</option>
                                    </select>
                                    </div>
                                </div>
                        <div class="col-3">
                            <div class="form-group">
                            <label class="text-success form-label"> From</label>
                            <input class="form-control my_date_picker fromDate" type="text" name="fromDate" id="fromDate" value="{{$fromDate}}">
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group">
                            <label class="text-success form-label"> To</label>
                            <input class="form-control my_date_picker fromDate" type="text" name="toDate" id="toDate" value="{{$toDate}}">
                            </div>
                        </div>

                        <div class="col-2">
                           {{-- <input type="hidden" name="from" id="from" value="">
                            <input type="hidden" name="to" id="to" value="">
                            <input type="hidden" name="date" id="date" value="">--}}
                            <button type="submit" class="btn btn-primary sendValue" id="search" style="margin-top: 11%">Find</button>
                        </div>
                            </div>

                    <div class="table_data table-responsive" id="table_data" style="margin-top: 5%">
                       {{-- @include('rfid.rfid-table')--}}
                        <table class="table table-bordered">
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
                            @php $sl = 0 @endphp
                            @foreach($report as $key=>$reports)
                                @php $sl++ @endphp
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
                        <?php echo $report->links(); ?>
                    </div>


                    </form>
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

      /*  $('.fromDate').change(function (type,from,to) {
            var type = $("#type").val();
            var from = $("#fromDate").val();
            var to = $("#toDate").val();
            console.log(type,from,to);

            $("#date").val(type);
            $("#from").val(from);
            $("#to").val(to);
        });

        $('.sendValue').click(function () {
            event.preventDefault();

            var date = $("#type").val();
            var from_date = $("#from").val();
            var to_date  =  $("#to").val();
            console.log(date,from_date,to_date);
            axios({
                method  : 'patch',
                url     : "{{route("search-report" )}}",
                data  : {
                    date : date,
                    from : from_date,
                    to   : to_date
                },
            })

                .then(function (response) {
                    console.log(response.data.report.id)
                    var bRowStarted = true;
                    $('#table_data tbody>tr').each(function () {
                        $('td', this).each(function () {

                                response.data.report += $(this).text();
                                bRowStarted = false;

                        });
                        response.data.report += "\n";
                        bRowStarted = true;
                    });

                    alert(response.data.report);


                })
                .catch(function (error) {

                });

        });*/

    </script>
@endsection



