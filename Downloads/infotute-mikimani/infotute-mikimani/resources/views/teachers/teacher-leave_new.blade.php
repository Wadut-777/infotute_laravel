@extends('layouts_new.master')
@section('title')
    Teacher's Leave
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
      {{--  @include('teachers.teacher-navbar')--}}
        <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
            <div class="row">
                <div class="col-7">
                    <div class="author-thumb" style="float: left; margin-right: 10px;">
                        <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                    </div>
                    <div class="author-content" >
                        <a href="javascript:void(0);" class="h3 author-name">Profile</a>
                        <div class="country">INFOTUTE |  School Management System</div>
                    </div>

                </div>
                <div class="col-5">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Teachers</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Leaves</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3">
                @include('teachers.side_profile_menu_new')
            </div>

            <div class="col-xl-9 mt-2">
                @include('teachers.teacher-topbar')
                <div class="row row-cards mt-5">
                @foreach($leaveDetail as $key=>$singleLeave)
                        <div class="col-sm-12 col-lg-6 col-md-6 col-xl-6 ">
                            <div class="box ps-15 bs-5 border-danger rounded pull-up card-counter">
                                <div class="box-body">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center pe-2 justify-content-between">
                                            <h5 class="fw-500">
                                                Leave Type: {{$singleLeave->leave_name}}({{$singleLeave->leave_short_name}})
                                            </h5>
                                            <div class="card-value float-right text-purple" style="float: right">
                                                <i class="fa fa-eye" style="color: blue" data-bs-toggle="modal" data-bs-target="#leaveRequestModal" @click="retrieveLeaveHistory({{$singleLeave->id}})"></i>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                Assigned: {{$singleLeave->leave_assigned}}
                                            </div>
                                            <div class="col-6">
                                                @php $approved = \App\Services\MyHelper::getAvailableLeave($singleLeave->id) @endphp
                                                Available:  {{$singleLeave->leave_assigned-$approved}}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <i class="fa fa-calendar" aria-hidden="true" style="margin-right: 1%;color: green"></i>
                                                {{\Carbon\Carbon::parse($singleLeave->valid_from)->format('d-m-Y')}}
                                            </div>
                                            <div class="col-6">
                                                <i class="fa fa-calendar" aria-hidden="true" style="margin-right: 1%; color: green"></i>
                                                {{\Carbon\Carbon::parse($singleLeave->valid_till)->format('d-m-Y')}}
                                            </div>
                                        </div>
                                        <div align="right">
                                            <button data-bs-toggle="modal" class="btn btn-success btn-sm" data-bs-target="#leaveApplyModal" @click="apply({{$singleLeave->id}})" style="border-radius: 100%"><i class="fa fa-plus" aria-hidden="true"></i></button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endforeach
                </div>
                <div class="col-sm-12 col-lg-12 mt-2">
                    <div class="box" id="leaveDiv">
                       {{-- <div class="box-header">
                            <h3>Leave(s) :</h3>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive">
                                <table class="table data-table table-striped table-bordered dataTable no-footer">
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

                                                <button data-bs-toggle="modal" class="btn btn-primary btn-sm" data-bs-target="#leaveApplyModal" @click="apply({{$singleLeave->id}})">
                                                    Apply
                                                </button>

                                                <i class="fa fa-eye" style="color: blue" data-bs-toggle="modal" data-bs-target="#leaveRequestModal" @click="retrieveLeaveHistory({{$singleLeave->id}})"></i>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>--}}

                        <!-- Leave Apply Modal -->
                        <div class="modal fade" id="leaveApplyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <form action="{{route('save-new-request')}}" method="post">
                                        @csrf
                                        <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                            <h5 class="modal-title col-12 text-center" id="exampleModalLabel" style="color: black">Leave Apply</h5>
                                            <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">From</label>
                                                        <vuejs-datepicker name="date_from" v-model="from" format="dd-MM-yyyy" required></vuejs-datepicker>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Till</label>
                                                        <vuejs-datepicker name="date_till" v-model="to" format="dd-MM-yyyy" required></vuejs-datepicker>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="halfday">Half-day</label>
                                                        <input type="checkbox" name="halfday" id="halfday" v-model="halfday">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Reason</label>
                                                        <textarea name="reason" id="" cols="30" rows="10" class="form-control" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <input type="hidden" name="leaveId" v-model="lId">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Leave Request Modal -->
                        <div class="modal fade" id="leaveRequestModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top: 3%">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                                        <h5 class="modal-title col-12 text-center" id="exampleModalLabel"  style="color: black">Leave History</h5>
                                        <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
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
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
@endsection

@section('custom-script')
    <script>
        $(function() {
            $('#home').removeClass("active show");
            $('#leave').addClass("active show");
        })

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

