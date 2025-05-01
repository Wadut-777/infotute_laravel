@extends('mobile.mobile-layouts.master')
<style>
    .top-right {
        position: absolute;
        top: 25px;
        right: 16px;
    }

</style>
@section('mobile-main-body')
    <!-- Page Content Wrapper-->
    <div class="page-content-wrapper py-3">
        <div class="container">
            <h5>Answers</h5>
            <h6>Student : {{$student_details['first_name']}} {{$student_details['last_name']}} ({{$student_details['id_no']}})</h6>
            {{--            <div class="card">--}}
            {{--                <div class="card-body shadow">--}}
            {{--                    <div class="row" style="margin-bottom: 10%">--}}
            {{--                        <div class="col-sm-12">--}}
            {{--                            Marks Scored:  <span class="badge bg-primary top-right">25/30</span></div>--}}
            {{--                    </div>--}}
            {{--                    <h6>Q. Homework... Show that 1 + tan2(x) = sec2(x) vdf bdf hhh ddgd dgsg gdg</h6>--}}
            {{--                    <p> tan2(x) + 1 = sin2(x)/cos2(x) + 1 = [sin2(x) + cos2(x)]/cos2(x) = 1/cos2(x) = (1/cos(x))2 = sec2(x). Thus tan2(x) + 1 = sec2(x).</p>--}}
            {{--                </div>--}}
            {{--            </div>--}}



            <div class="card" style="margin-top: 3%">
                <div class="card-body shadow">
                    <div class="row">
                        {{--<div class="col-sm-12">--}}
                        {{--Marks Scored:    <span class="badge bg-primary top-right">10/30</span>--}}
                        {{--</div>--}}
                    </div>
                    <h6>{{$workshop->title}}</h6>
                    <p>{{$workshop->description}}</p>
                    <div class="row">
                        <div class="col-9 col-sm-9 col-md-9">
                            <h6>Attachment</h6>
                        </div>
                        <div class="col-3 col-sm-3 col-md-3">
                            @foreach($workshopAttachment as $singleAttachment)
                                <a download href="{{url('storage/LMS/Assignment/'.$singleAttachment->attachment)}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" style="color: #1A237E" viewBox="0 0 16 16">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                    </svg>
                                </a>
                            @endforeach

                        </div>
                    </div>
                    <h6>Answer :</h6>
                    @if($workshop->online_submit==1)
                        @foreach($retrieveUpload as $singleUpload)
                            @if($singleUpload->file==0)
                                <p><span style="font-size: 12px">{{$singleUpload->attachment}}</span></p>
                            @endif
                        @endforeach
                    @endif
                    @if($workshop->file_upload==1)
                        @php $sl    =   0; @endphp
                        @foreach($retrieveUpload as $singleUpload)
                            @if($singleUpload->file==1)
                                @php $sl++; @endphp
                                <a download href="{{url('storage/LMS/Assignment/'.$singleUpload->attachment)}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-download" style="color: #1A237E" viewBox="0 0 16 16">
                                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                    </svg>
                                </a>&emsp;
                            @endif
                        @endforeach

                        <p>Maximum File Size :<span style="color: red">{{$workshop->file_size}} MB</span>

                        <p>Acceptable File Types :
                            <span class="badge bg-primary">{{App\Services\MyHelper::checkAssignmentFileExtension($workshop->id) }}</span>
                        </p>
                    @endif
                </div>
            </div>


            <div class="card" style="margin-top: 3%">
                <div class="card-body shadow">
                    <div class="form-group mb-3" style="margin-top: 5%">
                        <div>
                            <label class="form-label" for="Username">Max Marks : {{$workshop->score}}</label>
                        </div>
                        <div>
                            <label class="form-label" for="Username">Max Secured : {{$retrieveScore}}</label>
                        </div>
                        <label class="form-label" for="Username">Enter Marks(For Teachers)</label>
                        {{--                        <input type="text" id="" class="alloteScore onlyNumber form-control" value="" data-assignment="{{$assignment->id}}">--}}
                        <input class="alloteScore onlyNumber form-control" type="text" value="" data-assignment="{{$workshop->id}}">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('mobile-custom-script')
    <script>
        $(function () {

            $('.alloteScore').blur(function (event) {
                console.log($(this).val());
                var score       =  $(this).val();
                var maxScore    =  '{{$workshop->score}}';
                // var keycode = (event.keyCode ? event.keyCode : event.which);
                // if(keycode === 13){
                    if ((score!=="")) {
                        // if(score<=maxScore){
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
                    // }
                // }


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

