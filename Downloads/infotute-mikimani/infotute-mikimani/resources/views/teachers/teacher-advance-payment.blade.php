@extends('layouts.master1')
@section('title')
    Teacher's Advance Payment
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        @include('teachers.teacher-navbar')
        <div class="card" id="advancePaymentDiv">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">Advance Payment(s)</div>
                    <div class="col-md-6" align="right">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#advancePaymentModal"> + New Advance Payment</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Amount(Rs.)</th>
                            <th scope="col">Request Date</th>
                            <th scope="col">Required Date</th>
                            <th scope="col">Re-pay in Month(s)</th>
                            <th scope="col">Re-pay start Month</th>
                            <th scope="col">Payment Date</th>
                            {{--<th scope="col">Re-paid(Rs.)</th>--}}
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($allAdvance as $key=>$singleAdvance)
                            <tr>
                                <th scope="row">{{++$key}}</th>
                                <td>{{$singleAdvance->amount}}</td>
                                <td>{{\Carbon\Carbon::parse($singleAdvance->created_at)->format('d-m-Y')}}</td>
                                <td>{{\Carbon\Carbon::parse($singleAdvance->payment_required_date)->format('d-m-Y')}}</td>
                                <td>{{$singleAdvance->repay_months}}</td>
                                <td>{{\Carbon\Carbon::parse($singleAdvance->repay_month_start)->format('m-Y')}}</td>
                                <td>
                                    @if($singleAdvance->payment_date<>null)
                                        {{\Carbon\Carbon::parse($singleAdvance->payment_date)->format('d-m-Y')}}
                                    @endif
                                </td>
                                {{--<td></td>--}}
                                <td>{{$singleAdvance->status}}</td>
                                <td>
                                    <i class="fa fa-eye" style="color: blue" data-toggle="modal" data-target="#viewAdvanceSalaryMonthModal" @click="retrieveAdvanceSalaryMonth({{$singleAdvance->id}})"></i>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pay Advance Payment Month Modal -->
            <div class="modal fade" id="viewAdvanceSalaryMonthModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 4%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <!--<form @submit="submitPayment">-->
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewAdvanceSalaryMonthModalLabel">Advance Payment Month(s)</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Month</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Paid Date</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="(single,index) in findAbiMonth">
                                            <th scope="row">@{{ ++index }}</th>
                                            <td>@{{ single.month }}</td>
                                            <td>@{{ single.amount }}</td>
                                            <td>@{{ single.status }}</td>
                                            <td>@{{ single.paid_on }}</td>
                                        </tr>
                                        </tbody>
                                    </table>

                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                        <!--</form>-->
                    </div>
                </div>
            </div>

            <!-- New Advance Payment Apply Modal -->
            <div class="modal fade" id="advancePaymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route('save-new-advance-payment')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Advance Payment</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Amount</label>
                                            <input type="text" name="amount" @keypress="isNumber" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Required Date</label>
                                            <vuejs-datepicker name="req_date" format="dd-MM-yyyy" required></vuejs-datepicker>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Re-pay in Month(s)</label>
                                            <input type="text" name="months" @keypress="isNumber" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Re-pay Month Start's</label>
                                            <vuejs-datepicker name="re_pay_month_start" format="dd-MM-yyyy" required></vuejs-datepicker>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Description</label>
                                            <textarea name="description" cols="30" rows="10" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Apply</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Advance Payment Detail Modal -->
            <div class="modal fade" id="advancePaymentDetailModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Advance Payment Detail</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('custom-script')
    <script>
            let app = new Vue({
                el : "#advancePaymentDiv",
                components:{
                    vuejsDatepicker
                },
                data:{
                    leaveRequested  :  [],
                    to              :  new Date(),
                    from            :  new Date(),
                    halfday         :  false,
                    lId             :  null,
                    findAbiMonth    :  [],
                },
                methods: {

                    retrieveAdvanceSalaryMonth(adId){
                        axios({
                            method  :  'get',
                            url     :  "/get-advance-payment-month",
                            params:{
                                advancePaymentId      :  adId,
                            }
                        })
                            .then(response => {
                                if (response.data.status==="success"){
                                    this.findAbiMonth  =  response.data.findAbiMonth;
                                }
                                else {
                                    alert("Something Went Wrong");
                                }
                            })
                            .catch(response => {
                                alert("Something Went Wrong");
                            })
                    },

                    retrieveLeaveHistory(lId) {
                        console.log(lId);
                        axios
                            .get('/get-leave-request', {
                                params: {
                                    'id': lId
                                }
                            })
                            .then(response => {
                                this.leaveRequested = response.data.leaveRequested;

                            }).catch(error => {
                            console.log(error);
                        });
                    },

                    apply(lId){
                        this.lId  =  lId;
                    },

                    isNumber(evt) {
                        evt = (evt) ? evt : window.event;
                        var charCode = (evt.which) ? evt.which : evt.keyCode;
                        if ((charCode > 31 && (charCode < 48 || charCode > 57)) && charCode !== 46) {
                            evt.preventDefault();
                        } else {
                            return true;
                        }
                    },
                }
            });

        $(document).ready(function () {
        });
    </script>
@endsection

