@extends('layouts.UI.master')

@section('title')
    Examination Schedule Plan
@endsection

@section('custom-style')

    <style>
        @media (min-width: 576px) {
            .modal-dialog {
                max-width: 5000px;
            }
        }
    </style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header" style="">
                <h4 class="page-title">Exam Schedule Plan</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Examination</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Exam Schedule Plan</li>
                </ol>

            </div>
            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-status bg-blue br-tr-7 br-tl-7"></div>
                        <div class="card-body">
                            @include('examination.examination_sidemenu')
                        </div>
                    </div>
                    <div class="row">
                        @foreach($exam_rooms as $room_key=>$room)
                            <div class="col-3">
                                <div class="card" style="margin-top: 1%">
                                    <div class="card-body">
                                        {{--<i class="fa fa-info-circle clsExamPlanSection" data-examplanid="" data-toggle="modal" data-target="#studentModal"></i>
                                        <span style="display: block">{{$room->room_details->room_number}}</span>
                                        <span style="display: block">{{$room->teacher->name}}</span>
                                        <p>
                                            @foreach($room->exams as $exam)
                                                <span style="display: block">{{$exam->class_section->secCode}}</span>
                                                <span style="display: block">{{$exam->subject}}</span>
                                                <span style="display: block">{{$exam->assessment->name}} [{{$exam->room_sec_stds}}]</span>
                                            @endforeach
                                        </p>--}}

                                        <div class="outer-box box-outline-secondary">
                                            <div id="carouselExampleControls{{$room_key}}" class="carousel slide"  data-bs-ride="carousel" style="padding-left: 13%">
                                                <div class="carousel-inner">
                                                    <i class="fa fa-info-circle clsExamPlanSection" data-toggle="modal" style="padding-left: 80%" data-target="#studentModal" data-examroomid="{{$room->room_id}}"></i>
                                                    <span style="display: block">{{$room->room_details->room_number}}</span>
                                                    <span style="display: block">{{$room->teacher->name}}</span>
                                                    @foreach($room->exams as $keyy=>$exam)
                                                        <div class="carousel-item @if($keyy==0) active @endif" id="pId{{$keyy}}">
                                                            <div>
                                                                <span style="">{{$exam->class_section->secCode}}</span>
                                                            </div>
                                                            <div>
                                                                {{$exam->subject}}
                                                            </div>
                                                            <div>
                                                                <span style="">{{$exam->assessment->name}} [{{$exam->room_sec_stds}}]</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                                                        <span class="carousel-control-prev-icon" aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-left" aria-hidden="true"></i> </span></span>
                                                    <span class="sr-only">Previous</span>
                                                </a>
                                                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                                                                        <span class="carousel-control-next-icon" aria-hidden="true"><span style="color:#6c757d;">
                                                                                <i class="fa fa-arrow-right" aria-hidden="true"></i> </span></span>
                                                    <span class="sr-only">Next</span>
                                                </a>


                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach




                        {{--@foreach($exam_schedule as $schedule)
                            <div class="col-3">
                                <div class="card" style="margin-top: 1%">
                                    <div class="card-body">
                                        <i class="fa fa-info-circle clsExamPlanSection" data-examplanid="{{$schedule->id}}" data-toggle="modal" data-target="#studentModal"></i>
                                        <p>{{$schedule->data->class_section->secCode}}</p>
                                        <p>{{$schedule->data->subject}}</p>
                                        <p>{{$schedule->data->assessment->name}}</p>
                                        <p>
                                        @foreach($schedule->data->rooms as $room)
                                            <span>{{$room->room_number}} [{{$room->qty}}]</span>
                                        @endforeach
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach--}}
                    </div>

                </div>

            </div>


            <div class="modal fade" id="studentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Seat Plan</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row" id="capacity">
                                {{--@for($i=0;$i<3;$i++)
                                    <div class="col-4">
                                        <table class="table table-bordered text-nowrap">
                                            <tr>
                                                <td>{{$i}}</td>
                                                <td>X</td>
                                                <td>b</td>
                                                <td>X</td>
                                            </tr>
                                        </table>
                                    </div>
                                @endfor--}}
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
        $(function () {
            $('.clsExamPlanSection').click(function () {
                let exam_room_id   =   $(this).data('examroomid');
                console.log(exam_room_id);
                $('#capacity').html('');
                axios({
                    method  : 'get',
                    url     : "{{route('retrieve-exam-room-details')}}",
                    params  : {
                        exam_room_id      : exam_room_id,
                        exam_plan_id      : '{{$eId}}',
                        exam_session_id   : '{{$sId}}',
                    },
                })
                    .then(function (response) {
                        myData  =   response.data;
                        // console.log(myData);
                        if (myData.status==="success"){
                                let mydata  =   "";
                                let stud        =   0;
                                let seatNo      =   1;
                                $.each(myData.data.school_room_details,function (index,obj) {
                                    let capacity    =   "";
                                    let bench       =   "";
                                    // console.log(obj.class_capacity);
                                    for(let j = 0; j < obj.bench_no; j++) {
                                        let exam_cap    =   obj.exam_capacity;
                                        let recent      =   0;

                                        capacity    =   "";
                                        /*for (let i = 0; i < obj.class_capacity; i++) {
                                            capacity += '<td>aaa</td>';
                                        }*/

                                        for (let i = 0; i < obj.class_capacity; i++) {
                                            if (i === 0) {
                                                if (exam_cap > 0) {
                                                    capacity += '<td><span style="display: block">' + myData.data.allStudents[stud].id_no + '</span><span style="display: block">('+ seatNo +')<span/></td>';
                                                    exam_cap--;
                                                    recent = i;
                                                    console.log(stud);
                                                    stud++;
                                                    seatNo++;
                                                } else {
                                                    capacity += '<td>X</td>';
                                                }
                                            } else if (obj.class_capacity === i + 1) {
                                                if (exam_cap > 0) {
                                                    capacity += '<td><span style="display: block">' + myData.data.allStudents[stud].id_no + '</span><span style="display: block">('+ seatNo +')<span/></td>';
                                                    exam_cap--;
                                                    recent = i;
                                                    console.log(stud);
                                                    stud++;
                                                    seatNo++;
                                                } else {
                                                    capacity += '<td>X</td>';
                                                }
                                            } else {
                                                if (exam_cap > 0 && recent !== i - 1) {
                                                    // console.log('xx');
                                                    capacity += '<td><span style="display: block">' + myData.data.allStudents[stud].id_no + '</span><span style="display: block">('+ seatNo +')<span/></td>';
                                                    exam_cap--;
                                                    recent = i;
                                                    console.log(stud);
                                                    stud++;
                                                    seatNo++;
                                                } else {
                                                    // console.log(recent,i);
                                                    capacity += '<td>X</td>';
                                                }
                                            }
                                        }
                                        bench    +=     '<tr>'+
                                            capacity+
                                            '</tr>';
                                    }
                                /*for(let j = 0; j < obj.bench_no; j++) {
                                    bench    +=     '<tr>'+
                                                        capacity+
                                                    '</tr>';
                                }*/

                                mydata  +=  '<div class="col-4">'+
                                                '<table class="table table-bordered text-nowrap">'+
                                                    bench+
                                                '</table>'+
                                            '</div>'
                            });
                            $('#capacity').append(mydata);
                        }
                        else{
                            alert(myData.message);
                        }
                    })
                    .catch(function (error) {

                    });
            });

        });
    </script>

@endsection
