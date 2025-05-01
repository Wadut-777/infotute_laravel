@extends('layouts.master1')
@section('title')
    Workshop Score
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
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4>Student ID : {{$studentId}}</h4>
            </div>
            <div class="card-body">
                <h4>Max Mark : {{$workshop->score}}</h4>
                <span style="font-size: 15px">Give mark : </span>
                <input type="text" id="" class="onlyNumber alloteScore" size="3" value="" data-assignment="{{$workshop->id}}">
                <br><span style="font-size: 15px">Mark Secured : </span>
                <span id="workId" style="font-size: 15px">{{$retrieveScore}}</span>
                <br><span style="font-weight: bold;font-size: 15px">Title : </span>
                <span>{{$workshop->title}}</span><br>
                <span style="font-weight: bold;font-size: 15px">Description</span>
                <span>{{$workshop->description}}</span><br>
                <span style="font-weight: bold;font-size: 15px">Attachment</span>
                @php $sl    =   0; @endphp
                @foreach($workshopAttachment as $singleAttachment)
                    @php $sl++; @endphp
                    <br><a target="_blank" href="{{url('storage/LMS/Workshop/'.$singleAttachment->attachment)}}">Attachment {{$sl}}</a>
                @endforeach
                @if($workshop->file_upload==1)
                    <div>
                        <span style="font-weight: bold;font-size: 15px">Uploaded Files : </span>
                        @php $sl    =   0; @endphp
                        @foreach($retrieveUpload as $singleUpload)
                            @if($singleUpload->file==1)
                                @php $sl++; @endphp
                                <br><a target="_blank" href="{{url('storage/LMS/Workshop/'.$singleUpload->attachment)}}">Attachment {{$sl}}</a>
                            @endif
                        @endforeach
                        <br>Maximum File Size : <span style="color: red">{{$workshop->file_size}} MB</span><br>
                        Acceptable File Types : <span style="color: red">
                                                {{App\Services\MyHelper::checkWorkshopFileExtension($workshop->id) }}
                                            </span><br>
                    </div>
                @endif

                @if($workshop->online_submit==1)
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
                var maxScore    =  '{{$workshop->score}}';
                var keycode = (event.keyCode ? event.keyCode : event.which);
                if(keycode === 13){
                    if ((score!=="")) {
                        if(score<=maxScore){
                            var workId   =  $(this).attr('data-assignment');
                            $.ajax({
                                url        :  "{{route('update-lms-workshop-score')}}",
                                method     :  "post",
                                dataType   :  "json",
                                data       :  {
                                    workshopId  :  workId,
                                    mark        :  score,
                                    "_token"    :   "{{ csrf_token() }}",
                                },
                                beforeSend:function () {
                                    console.log('before send');
                                },
                                success:function (response) {
                                    if (response.status==="success"){
                                        $('#workId').html(score);
                                        $('.alloteScore').val('');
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
                        }
                        else {
                            alert('Score cant be greater than Max Score');
                            $('.alloteScore').val('');
                        }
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
