@extends("layouts_new.master")

@section('title')
    Parents management
@endsection

@section('custom-style')
    <style>
        .center {
            margin: auto;
  width: 50%;
  border: 3px solid green;
  padding: 10px;
}
    </style>
@endsection

@section('main-content')
    @include('layouts.messages')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="../new_UI/images/linkSubject.svg" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Parent's Detail</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Parent</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('manage-parents')}}">Manage</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="">
                        <div class="card skills">
                            <h5 class="card-header" style="padding-top: 15px; text-align:center;">Assign student as a child of this parent </h5>
                            <div class="card-body mt-0" style="padding-top: 10px">
                                <div class="chats-wrap media-list">
                                    <div class="chat-details mt-0 p-2 mb-1">
                                        @php $count=0; @endphp
                                        <form action="{{route("assign-student",'$retrieveSingleParents->id')}}" name="PostName" id="StudentName">
                                            @csrf
                                            <input type="text" name="parentID" hidden value="{{$retrieveSingleParents->id}}">
                                            <div class="form-group">
                                                <label>Student</label>
                                                <select class="select2" data-live-search="true" name="studentId" style="width: 100%" required>
                                                    <option value="" selected hidden disabled>Select student</option>
                                                    @foreach($UnStuds as $std)
                                                        <option value="{{$std->id}}">{{$std->first_name}} {{$std->last_name}} [{{$std->id_no}}]</option>
                                                        @php $count++; @endphp
                                                    @endforeach
                                                    {{--@foreach($studentUnAssignedFirstName as $singleStudentFirstName)
                                                        @foreach($studentUnAssignedLastName as $singleStudentLastName)
                                                            @if($singleStudentLastName->student_id==$singleStudentFirstName->student_id)
                                                                <option value="{{$singleStudentFirstName->student_id}}">{{$singleStudentFirstName->value}} {{$singleStudentLastName->value}}</option>
                                                                @php $count++; @endphp
                                                            @endif
                                                        @endforeach
                                                    @endforeach--}}
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary" style="width: 100%; height: 34px; box-shadow: none">Assign</button>
                                        </form>
                                        @if($count==0)
                                            <span style="color: #0a94e3">No student left as an un-assigned.</span>
                                        @else
                                            <span style="color: #0a94e3">{{$count}}</span> <span>student(s) left unassigned.</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3" >
                    <div class="d-flex flex-column flex-md-row flex-lg-row flex-xl-column">
                    <div class="box-body bg-white text-dark m-0">
                        <div class="box-header pt-0 pb-0">
                            <h4 class="box-title fw-bold">
                                Father Details
                            </h4>
                        </div>
                        <div class="d-flex flex-column mt-2">
                            <div class="w-80 ms-auto me-auto h-80 rounded-circle">
                                <img class="rounded-circle" src="{{URL::asset('/new_UI/images/dummy-male.jpg')}}" style="width:80%; height:80%;" alt="">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="fs-6 fw-bold"><b>Name</b>: {{$retrieveSingleParents->father_name}}</span>
                                <span>
							<i class="fa fa-mobile"></i><b>Username</b>: {{$retrieveSingleParents->mobile}}
						</span>
                                <span class="fs-6 text-mute"><b>Unique Id</b>: {{$retrieveSingleParents->unique_id}}<br>
 </span>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="col-sm-3" >
                    <div class="d-flex flex-column flex-md-row flex-lg-row flex-xl-column">
                        <div class="box-body bg-white text-dark m-0">
                        <div class="box-header pt-0 pb-0">
                            <h4 class="box-title fw-bold">
                                Mother Details
                            </h4>
                        </div>
                        <div class="d-flex flex-column mt-3">
                            <div class="w-80 ms-auto me-auto h-80 rounded-circle">
                                <img class="rounded-circle" src="{{URL::asset('/new_UI/images/dummy-female.jpg')}}" style="width:80%; height:80%;" alt="">
                            </div>
                            <div class="d-flex flex-column">
                                <span class="fs-6 fw-bold"><b>Name</b>: {{$retrieveSingleParents->mother_name}}</span>
                                <span class="fs-6 text-mute"><b>Status</b>: {{$retrieveSingleParents->status}}</span>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                   {{-- <div class="card">
                        <div class="row card-body border-top p-4" style="height: 240px">
                            <div class="col-sm-6">
                                <p><b>Father's Name</b>: {{$retrieveSingleParents->father_name}}</p>
                                <b>Phone Number</b>: {{$retrieveSingleParents->mobile}}<br>
                                <b>Unique Id</b>: {{$retrieveSingleParents->unique_id}}<br>
                                <b>Username</b>: <br>
                                --}}{{--<b>Username</b>: {{$retrieveSingleParents->user_id}}<br>--}}{{--
                            </div>
                            <div class="col-sm-6">
                                <p><b>Mother's Name</b>: {{$retrieveSingleParents->mother_name}}</p>
                                <b>Email</b>: {{$retrieveSingleParents->email}}<br>
                                <b>Status</b>: {{$retrieveSingleParents->status}}<br>
                            </div>
                        </div>
                    </div>--}}
                </div>
            </div> <br>

            <div class="row">

                @php $count    =   0;  @endphp
                @foreach($parentStudents as $std)
                    @php $count++;  @endphp


                    <div class="col-sm-3" id="student{{$std->id}}">
                        <div class="container">
                            <div class="card" {{--style="width:350px; min-height: 300px"--}}>

                                <div class="" align="right" style="padding-right: 10%;padding-top: 4%;">
                                    <i class="fa fa-trash unAllocateStudent" data-studid="{{$std->id}}" style="color: #FF0000; cursor: pointer;"></i>
                                </div>
                                <div style="margin: auto !important">
                                    <img class="card-img-top rounded-circle" src="{{$std->photo}}" alt="Card image" style="width: 142px;height: 142px;">
                                </div>


                                <div class="card-body" style="text-align: center">
                                    <h4 class="card-title"><span>{{$std->first_name}} {{$std->last_name}}</span></h4>
                                    <div class="card-text">
                                        <p>
                                            <b>Class-section</b>: <span>
                                                        {{$std->class_name}} {{$std->class_name}}
                                                    </span>
                                        </p>
                                    </div>
                                    <div class="card-text">
                                        <p>
                                            <b>Unique Id</b>: <span>{{$std->id_no}}</span>
                                        </p>
                                    </div>
                                    <a href="{{route('detail-student',[$std->id,$sess_id])}}" class="btn btn-primary">Profile</a>
                                </div>
                            </div>
                        </div>

                    </div>

                @endforeach
                {{--@foreach($studentFirstName as $singleStudentFirstName)
                    @foreach($studentLastName as $singleStudentLastName)
                        @if($singleStudentLastName->student_id==$singleStudentFirstName->student_id)
                            @php $count++;  @endphp
                            <div class="col-sm-4" id="student{{$singleStudentFirstName->student_id}}">
                                <div class="">
                                    <div class="container">
                                        <div class="card" style="width:350px; min-height: 300px">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <img class="card-img-top rounded-circle" src="{{URL::asset('assets/images/delete-faces/download.jpg')}}" alt="Card image" style="width: 142px;height: 142px;margin-top: 20px;margin-left: 20px;">
                                                </div>
                                                <div class="col-md-6" align="right" style="padding-right: 10%;padding-top: 4%">
                                                    <i class="fa fa-trash unAllocateStudent" data-studid="{{$singleStudentFirstName->student_id}}" style="color: #FF0000"></i>
                                                </div>
                                            </div>

                                            <div class="card-body">
                                                <h4 class="card-title"><span>{{$singleStudentFirstName->value}} {{$singleStudentLastName->value}}</span></h4>
                                                <div class="card-text">
                                                    <p>
                                                        <b>Batch</b>: <span>
                                                            {{\App\Services\MyHelper::getBatchDetail($singleStudentFirstName->section_id)}}
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="card-text">
                                                    <p>
                                                        <b>PIN</b>: <span>{{$singleStudentFirstName->roll_no}}</span>
                                                    </p>
                                                </div>
                                                <a href="{{route('detail-student',[$singleStudentFirstName->student_id])}}" class="btn btn-primary">Profile</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endforeach--}}
                @if($count==0)
                    <div class="col-sm-3">
                        <div class="">
                            <div class="container">
                                <div class="card" style="width:350px; min-height: 300px">
                                    <div class="card-body">
                                        <h4 class="card-title"><span>No assigned student(s) found</span></h4>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif


            </div>
@endsection

@section('custom-script')


    <script>
        function check() {
            return confirm('Do you really want to submit the form?');
        }

        $(function () {

            $('.unAllocateStudent').on('click',function () {
                let check   =   confirm("Do yo want to unallocate ? ");
                if(check){
                    let studIdAbi   =   $(this).data('studid');
                    console.log(studIdAbi);
                    axios({
                        method  : 'delete',
                        url     : '{{route("remove-child")}}',
                        data  : {
                            parent_id   :   '{{$retrieveSingleParents->id}}',
                            student_id  :   studIdAbi,
                            'token'     :   '{{csrf_token()}}'
                        },
                    })
                        .then(function (response) {
                            var mydata  =   response.data;
                            if(mydata.status==="success") {
                                alert(mydata.message);
                                $('#student'+studIdAbi).remove();
                            }
                            else{
                                alert(mydata.message);
                            }
                        })
                        .catch(function (error) {

                        });
                }
            });
        });

        {{--function unlinkStudent(studentID,parentID) {
            console.log(studentID);
            console.log(parentID);
            var r =confirm("Do you want to unlink?")
            if(r==true){
                $.ajax({
                    method       :      "GET",
                    url          :      "{{route('remove-child')}}",
                    dataType     :      "json",
                    data: {
                        parentID     :   parentID,
                        studentID    :   studentID,
                        "_token"     :   "{{ csrf_token() }}",
                    },
                    beforeSend: function () {
                        console.log("beforeSend");
                    },
                    success: function (response) {
                        console.log(response);
                    },
                    error: function () {
                    }
                })
            }
        }--}}
    </script>
@endsection




