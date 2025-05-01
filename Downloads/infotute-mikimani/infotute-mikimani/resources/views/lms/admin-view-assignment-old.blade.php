@extends('layouts.master1')

@section('title')
    Assignment Score
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}

    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        a {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
        .nav-link{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    @include("layouts.messages")
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>Student ID : {{$studentId}}</h1>
            </div>
            <div class="card-body">

                <h4>Max Mark : {{$assignment->score}}</h4>
                <span style="font-size: 15px">Give mark : </span>
                <input type="text" id="" class="alloteScore onlyNumber" size="3" value="" data-assignment="{{$assignment->id}}">
                <br><span style="font-size: 15px">Mark Secured : </span>
                <span id="assId" style="font-size: 15px">{{$retrieveScore}}</span>
                <br><span style="font-weight: bold;font-size: 15px">Title : </span>
                <span>{{$assignment->title}}</span><br>
                <span style="font-weight: bold;font-size: 15px">Description</span>
                <span>{{$assignment->description}}</span><br>
                <span style="font-weight: bold;font-size: 15px">Attachment</span>
                @php $sl    =   0; @endphp
                @foreach($assignmentAttachment as $singleAttachment)
                    @php $sl++; @endphp
                    <br><a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                @endforeach
                @if($assignment->file_upload==1)
                    <div>
                        <span style="font-weight: bold;font-size: 15px">Uploaded Files : </span>
                        @php $sl    =   0; @endphp
                        @foreach($retrieveUpload as $singleUpload)
                            @if($singleUpload->file==1)
                                @php $sl++; @endphp
                                <br><a target="_blank" href="{{url('storage/LMS/Assignment/'.$singleUpload->attachment)}}">Attachment {{$sl}}</a>
                            @endif
                        @endforeach
                        <br>Maximum File Size : <span style="color: red">{{$assignment->file_size}} MB</span><br>
                        Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkAssignmentFileExtension($assignment->id) }}
                                            </span><br>
                    </div>
                @endif

                @if($assignment->online_submit==1)
                    <div>
                        <span style="font-weight: bold;font-size: 15px">Online : </span>
                        @foreach($retrieveUpload as $singleUpload)
                            @if($singleUpload->file==0)
                                <br><span style="font-size: 12px">{{$singleUpload->attachment}}</span>
                            @endif
                        @endforeach
                    </div>
                @endif
                {{--<span style="color: blue;font-size: 15px"><a href="{{route('attempt-quiz-view',[$quizId,$studentId])}}">View my answers</a></span>--}}
            </div>
        </div>


    </div>
@endsection



@section('custom-script')
    <script>
        $(document).ready(function () {

            $('.alloteScore').keypress(function (event) {
                var score       =  $(this).val();
                console.log(score);
                var maxScore    =  '{{$assignment->score}}';
                var keycode = (event.keyCode ? event.keyCode : event.which);
                if(keycode === 13){
                    if ((score!=="")) {
                        //if(score<=maxScore){
                            var assId   =  $(this).attr('data-assignment');
                            $.ajax({
                                url        :  "{{route('update-lms-assignment-score')}}",
                                method     :  "post",
                                dataType   :  "json",
                                data       :  {
                                    assignmentId  :  assId,
                                    mark          :  score,
                                    studentId     :  '{{$studentId}}',
                                    "_token"      :   "{{ csrf_token() }}",
                                },
                                beforeSend:function () {
                                    console.log('before send');
                                },
                                success:function (response) {
                                    if (response.status==="success"){
                                        $('#assId').html(score);
                                    }
                                    else if (response.status==="fail"){
                                        alert(response.message);
                                        $('.alloteScore').val('');
                                    }
                                },
                                error:function () {
                                    console.log('error in send');
                                }

                            });
                        /*}
                        else {
                            alert('Score cant be greater than Max Score');
                            $('.alloteScore').val('');
                        }*/



                    }

                }



            });

            $(".onlyNumber").keypress(function (e) {
                //if the letter is not digit then display error and don't type anything
                if ((e.which != 8) && (e.which !=	46) && (e.which != 0) && (e.which < 48 || e.which > 57)) {
                    //display error message
                    // $("#errmsg").html("Digits Only").show().fadeOut("slow");
                    return false;
                }
            });

        });

    </script>

@endsection
