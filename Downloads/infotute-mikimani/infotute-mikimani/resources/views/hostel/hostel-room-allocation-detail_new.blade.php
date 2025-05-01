@extends('layouts_new.master')
@section('title')
    Hostel Rooms Allocation History
@endsection
@section('custom-css')
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/hostel.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Hostel Room Allocation History</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Hostel</a></li>
                                    <li class="breadcrumb-item"><a href="{{route("hostel-room-allocation")}}">Hostel Room Allocation History</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Hostel Room Allocation Details</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="inner-all">
                                @include('hostel.hostel_sidemenu_new')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12">
                    <span id="msg" style="color: green"></span>
                    <div class="card">
                        <div class="card-body">
                            <table>
                                <tr>
                                    <td><b>Name   </b></td>
                                    <td><b> : </b></td>
                                    <td>{{$studentFirstName}}  {{$studentLastName}}</td>
                                </tr>
                                <tr>
                                    <td><b>Roll No</b></td>
                                    <td><b>:</b></td>
                                    <td>{{$studentRollSectionSubject->roll_no}}</td>
                                </tr>
                                <tr>
                                    <td><b>Class   </b></td>
                                    <td><b>:</b></td>
                                    <td>{{$studentRollSectionSubject->className}}</td>
                                </tr>
                                <tr>
                                    <td><b>Section</b></td>
                                    <td><b>:</b></td>
                                    <td>{{$studentRollSectionSubject->sectionName}}</td>
                                </tr>

                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            Hostel History
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                            @if($month==1)
                                <table class="table table-bordered table-hover nowrap margin-top-10 w-p100  search_functions">
                                    <thead class="bg-secondary" style="text-align: center">
                                    <tr>
                                        <th><b>Sl.No</b></th>
                                        <th><b>Hostel Name</b></th>
                                        <th><b>Room Number</b></th>
                                        <th><b>Room Type</b></th>
                                        <th><b>Joined On</b></th>
                                        <th><b>Vacated On</b></th>
                                        <th><b>Sub Total</b></th>
                                        <th><b>Paid</b></th>
                                        <th><b>Balance</b></th>
                                        <th><b>Pay</b></th>
                                    </tr>
                                    </thead>
                                    <tbody style="text-align: center">
                                    @php $sl            =   0; @endphp
                                    @php $totalPrice    =   0; @endphp
                                    @php $totalBalance  =   0; @endphp

                                    @php $roomIdandAmount =   null;@endphp

                                    @foreach($studentHostelHistory as $singleStudentHostelHistory)
                                        @php $sl++; @endphp
                                        @php $amount    =   0; @endphp
                                        @php $balance    =   0; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$singleStudentHostelHistory->hname}}</td>
                                            <td>{{$singleStudentHostelHistory->hrn}}</td>
                                            <td>{{$singleStudentHostelHistory->roomtype}}</td>
                                            <td>{{date('d-m-Y', strtotime($singleStudentHostelHistory->joinedOn))}}
                                            </td>
                                            <td>
                                                @if($singleStudentHostelHistory->vacatedOn==null)
                                                    @can('hostel-write')
                                                        <span class="badge badge-danger" id="btnVacate">Vacate</span>
                                                        <span id="vacate{{$studentId}}"></span>
                                                    @endcan
                                                @else
                                                    {{date('d-m-Y', strtotime($singleStudentHostelHistory->vacatedOn))}}
                                                @endif
                                            </td>
                                            <td>
                                                @foreach($roomIDandPrice as $hrID=>$price)
                                                    @if($singleStudentHostelHistory->hrID==$hrID)
                                                        <i class="fas fa-rupee-sign"></i> {{round($price)}}
                                                        @php $amount        =   round($price); @endphp
                                                        @php $balance       =   round($price); @endphp
                                                        @php $totalPrice    =   $totalPrice +   round($price); @endphp
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($paidHostelFees as $singlePaidHostelFees)
                                                    @if($singlePaidHostelFees->hostel_room_allocation_id==$singleStudentHostelHistory->hraID)
                                                        {{$singlePaidHostelFees->amount}}
                                                        @php $balance    =   $balance    -   $singlePaidHostelFees->amount; @endphp
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>
                                                {{$balance}}
                                                @php $totalBalance  =   $totalBalance   +   $balance; @endphp
                                                @if($balance>0)
                                                    @php $roomIdandAmount[$singleStudentHostelHistory->hraID] =   $balance;@endphp
                                                @endif
                                            </td>
                                            <td>
                                                @if($balance<>0)
                                                    @can('hostel-write')
                                                        <span class="badge badge-secondary" id="btnSinglePay" data-toggle="modal" data-target="#myRoomPricePay{{$singleStudentHostelHistory->hraID}}">Pay</span>
                                                        {{--<input type="button" id="btnSinglePay" class="btn btn-info" value="Pay" data-toggle="modal" data-target="#myRoomPricePay{{$singleStudentHostelHistory->hraID}}">--}}
                                                    @endcan
                                                @else
                                                    <span class="badge badge-success">Paid</span>
                                                {{--<input type="button" class="btn btn-info" value="Paid">--}}
                                            @endif

                                            <!-- Price  History Modal -->
                                                <div class="modal fade" id="myRoomPricePay{{$singleStudentHostelHistory->hraID}}" role="dialog">
                                                    <div class="modal-dialog modal-sm">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Hostel Room Payment
                                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="message{{$singleStudentHostelHistory->hraID}}"></span>
                                                                </h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <form action="{{route('pay-hostel-fees')}}" method="post">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    {{-- <div class="row">
                                                                         <div class="col-md-6">
                                                                             <span>Amount Due</span>
                                                                         </div>
                                                                         <div class="col-md-6">
                                                                             <span>{{$balance}}</span>
                                                                         </div>
                                                                         <div class="col-md-6">
                                                                             <span>Pay</span>
                                                                         </div>
                                                                         <div class="col-md-6">
                                                                             <input type="number" name="amount" class="form-control" min="1" max="{{$balance}}" value="{{$balance}}">
                                                                         </div>
                                                                     </div>--}}
                                                                    <table>
                                                                        <tr>
                                                                            <td>Amount Due</td>
                                                                            <td>{{$balance}}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Pay</td>
                                                                            <td><input type="number" name="amount" class="form-control" min="1" max="{{$balance}}" value="{{$balance}}"></td>
                                                                        </tr>
                                                                        <input type="hidden" value="{{$studentId}}" name="studentID">
                                                                        <input type="hidden" value="{{$singleStudentHostelHistory->hraID}}" name="hraID">
                                                                    </table>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button id="btnPriceUpdate" type="submit" class="btn btn-primary">Pay</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>


                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span style="font-size: 15px;color: green;float: right;">Total : <i class="fas fa-rupee-sign"></i>  {{$totalPrice}} </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span style="font-size: 15px;color: green;float: right;">Balance : <i class="fas fa-rupee-sign"></i>  {{$totalBalance}}</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" align="right">
                                        @if($roomIdandAmount!=null)
                                            @can('hostel-write')
                                                @if(!in_array('hostel-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                                    <i class="fas fa-rupee-sign" style="font-size: 15px;color: green;"></i>
                                                    <input type="button" id="btnVacate" class="btn btn-success" value="Pay {{$totalBalance}}" data-toggle="modal" data-target="#myRoomsPricePay">
                                                @endif
                                            @endcan
                                        @else
                                            <span style="font-size: 15px;color: green;float: right;">
                                <input type="button" class="btn btn-success" value="Paid">
                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Price  History Modal -->
                                <div class="modal fade" id="myRoomsPricePay" role="dialog">
                                    <br><br><br>
                                    <div class="modal-dialog modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Hostel Room Payment
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="message"></span>
                                                </h4>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            @if($roomIdandAmount!=null)
                                                <form action="{{route('pay-total-hostel-fees',$studentId)}}" method="post">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <table>
                                                            @foreach($roomIdandAmount as $id=>$amount)
                                                                <input type="number" name="{{$id}}" class="form-control" min="1" max="{{$amount}}" value="{{$amount}}">
                                                            @endforeach
                                                            <input type="hidden" value="{{$studentId}}" name="studentID">
                                                        </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button id="btnPriceUpdate" type="submit" class="btn btn-primary">Pay</button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>


                            @elseif($month==0)
                                {{--<table class="table table-striped table-bordered datatable" cellspacing="0" width="100%">
                                    <thead>
                                    <th><b>Sl.No</b></th>
                                    <th><b>Hostel Name</b></th>
                                    <th><b>Room Number</b></th>
                                    <th><b>Room Type</b></th>
                                    <th><b>Joined On</b></th>
                                    <th><b>Vacated On</b></th>
                                    <th><b>Sub Total</b></th>
                                    </thead>
                                    <tbody>
                                    @php $sl=0; @endphp
                                    @foreach($studentHostelHistory as $singleStudentHostelHistory)
                                        @php $sl++; @endphp
                                        <tr>
                                            <td>{{$sl}}</td>
                                            <td>{{$singleStudentHostelHistory->hname}}</td>
                                            <td>{{$singleStudentHostelHistory->hrn}}</td>
                                            <td>{{$singleStudentHostelHistory->roomtype}}</td>
                                            <td>{{date('d-m-Y', strtotime($singleStudentHostelHistory->joinedOn))}}
                                            </td>
                                            <td>
                                                @if($singleStudentHostelHistory->vacatedOn==null)
                                                    <input type="button" id="btnVacate" class="btn btn-danger" value="Vacate">
                                                    <span id="vacate{{$studentId}}">

                                                </span>
                                                @else
                                                    {{date('d-m-Y', strtotime($singleStudentHostelHistory->vacatedOn))}}
                                                @endif
                                            </td>
                                            <td>
                                                --}}{{--{{round($monthPrice)}}--}}{{--
                                                @foreach($roomIDandprice as $hrID=>$price)
                                                    @if($singleStudentHostelHistory->hrId==$hrID)
                                                        --}}{{--{{$hrId}}{{$price}}--}}{{--
                                                    @endif
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <span style="font-size: 15px;color: green;float: right;">Total : {{round($monthPrice)}}</span>--}}
                            @endif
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
            $('#hostel_warden').removeClass("active show");
            $('#hostel_room_allocation').addClass("active show");

        })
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
            catch (err) {
                console.log('catch data table error');
                console.log(err.message);
            }

            $('#btnVacate').click(function () {
                var check   =   confirm('Do you want to Vacate the room ? ');
                if(check===true){
                    console.log('{{$studentId}}');
                    var url         =   "{{route('vacate-hostel-room')}}";
                    var studentID   =   '{{$studentId}}';
                    $.post(url, {
                            studentID  :   studentID,
                            _token     :   "{{csrf_token()}}"},
                        function (data) {
                            if (data.status === "success") {
                                $('#btnVacate').remove();
                                $('#vacate'+studentID).html(data.vacatedOn);
                            }
                            else if(data.status==="fail"){
                            }
                            else if(data.status==="NotExist"){
                            }
                        })
                }
            });

        });
    </script>
@endsection
