@extends('layouts.master1')
@section('title')
    Teacher's Leave
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        @include('teachers.teacher-navbar')
        <div class="card" id="leaveDiv">
            <div class="card-header">
                <h3>Leave(s) :</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Leave Type</th>
                            <th scope="col">Leave Assigned</th>
                            <th scope="col">Leave Available</th>
                            <th scope="col">Carry Over</th>
                            <th scope="col">Valid From</th>
                            <th scope="col">Valid Till</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($leaveDetail as $key=>$singleLeave)
                            <tr>
                                <th scope="row">{{++$key}}</th>
                                <td>{{$singleLeave->leave_name}}({{$singleLeave->leave_short_name}})</td>
                                <td>{{$singleLeave->leave_assigned}}</td>
                                <td>
                                    @php $approved = \App\Services\MyHelper::getAvailableLeave($singleLeave->id) @endphp
                                    {{$singleLeave->leave_assigned-$approved}}
                                </td>
                                <td>
                                    @if($singleLeave->leave_carry_over==1)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                                <td>{{\Carbon\Carbon::parse($singleLeave->valid_from)->format('d-m-Y')}}</td>
                                <td>{{\Carbon\Carbon::parse($singleLeave->valid_till)->format('d-m-Y')}}</td>
                                <td>

                                    <button data-toggle="modal" class="btn btn-primary" data-target="#leaveApplyModal" @click="apply({{$singleLeave->id}})">
                                        Apply
                                    </button>

                                    <i class="fa fa-eye" style="color: blue" data-toggle="modal" data-target="#leaveRequestModal" @click="retrieveLeaveHistory({{$singleLeave->id}})"></i>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Leave Apply Modal -->
            <div class="modal fade" id="leaveApplyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form action="{{route('save-new-request')}}" method="post">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Leave Apply</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">From</label>
                                            <vuejs-datepicker name="date_from" v-model="from" format="dd-MM-yyyy" required></vuejs-datepicker>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Till</label>
                                            <vuejs-datepicker name="date_till" v-model="to" format="dd-MM-yyyy" required></vuejs-datepicker>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="halfday">Half-day</label>
                                            <input type="checkbox" name="halfday" id="halfday" v-model="halfday">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Reason</label>
                                            <textarea name="reason" id="" cols="30" rows="10" class="form-control" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <input type="hidden" name="leaveId" v-model="lId">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Leave Request Modal -->
            <div class="modal fade" id="leaveRequestModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Leave History</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">From</th>
                                        <th scope="col">Till</th>
                                        <th scope="col">Halfday</th>
                                        <th scope="col">Reason</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(single,key) in leaveRequested">
                                        <td>@{{  ++key }}</td>
                                        <td>@{{ single.date_from }}</td>
                                        <td>@{{ single.date_till }}</td>
                                        <td>
                                            <span v-if="single.halfday==1">Yes</span>
                                            <span v-else>No</span>
                                        </td>
                                        <td>@{{ single.reason }}</td>
                                        <td>
                                            <span v-if="single.status=='rejected'" style="background-color: #FF0000;color: #ffffff">
                                                @{{ single.status }}
                                            </span>
                                            <span v-else-if="single.status=='pending'">
                                                @{{ single.status }}
                                            </span>
                                            <span v-else-if="single.status=='approved'" style="background-color: #08b13c;color: #ffffff">
                                                @{{ single.status }}
                                            </span>
                                            <span v-else>
                                                @{{ single.status }}
                                            </span>

                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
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
                el : "#leaveDiv",
                components:{
                    vuejsDatepicker
                },
                data:{
                    leaveRequested  :  [],
                    to              :  new Date(),
                    from            :  new Date(),
                    halfday         :  false,
                    lId             :  null,
                },
                methods: {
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
                    }
                }
            });

        $(document).ready(function () {
        });
    </script>
@endsection

