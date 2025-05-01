@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')

    <div class="page-content-wrapper py-3">
        <div class="notification-area">
            <div class="container">

                @foreach($user->notifications as $notification)

                    <div @if($notification->read_at == null) class="alert unread custom-alert-3 alert-primary" @else class="alert custom-alert-3 alert-primary"  @endif role="alert" onclick="readAtNotification('{{$notification->id}}')" id="notDiv{{$notification->id}}">
                        <svg width="24" height="24" viewBox="0 0 16 16" class="bi bi-chat-dots" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M2.678 11.894a1 1 0 0 1 .287.801 10.97 10.97 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8.06 8.06 0 0 0 8 14c3.996 0 7-2.807 7-6 0-3.192-3.004-6-7-6S1 4.808 1 8c0 1.468.617 2.83 1.678 3.894zm-.493 3.905a21.682 21.682 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a9.68 9.68 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105z"/>
                            <path d="M5 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                        </svg>
                        <div class="alert-text w-75">
                            @if($notification->data['type']=="Homework")
                                {{--                                <a href="{{route('get-lms-student-homework',[auth()->user()->user_id,auth()->user()->user_type])}}">--}}
                                <h6 class="text-truncate">{{$notification->data['type']}}</h6>
                                {{--                                </a>--}}
                            @elseif($notification->data['type']=="Assignment")
                                {{--                                <a href="{{route('get-lms-student-assignment',[auth()->user()->user_id,auth()->user()->user_type])}}">--}}
                                <h6 class="text-truncate">{{$notification->data['type']}}</h6>
                                {{--                                </a>--}}
                            @elseif($notification->data['type']=="Workshop")
                                {{--                                <a href="{{route('get-lms-student-workshop',[auth()->user()->user_id,auth()->user()->user_type])}}">--}}
                                <h6 class="text-truncate">{{$notification->data['type']}}</h6>
                                {{--                                </a>--}}
                            @elseif($notification->data['type']=="Quiz")
                                {{--                                <a href="{{route('get-lms-lms-quiz',[auth()->user()->user_id,auth()->user()->user_type])}}">--}}
                                <h6 class="text-truncate">{{$notification->data['type']}}</h6>
                                {{--                                </a>--}}
                            @endif
                            <span class="text-truncate">{{$notification->data['message']}}</span>
                            <p>{{\Carbon\Carbon::parse($notification->created_at)->format('H:i d-m-Y')}}</p>
                        </div>
                    </div>

                @endforeach
                {{--                <a href="{{route('mob-notification-details')}}">--}}
                {{--                    <div class="alert unread custom-alert-3 alert-primary" role="alert"><svg width="24" height="24" viewBox="0 0 16 16" class="bi bi-chat-dots" fill="currentColor" xmlns="http://www.w3.org/2000/svg">--}}
                {{--                            <path fill-rule="evenodd" d="M2.678 11.894a1 1 0 0 1 .287.801 10.97 10.97 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8.06 8.06 0 0 0 8 14c3.996 0 7-2.807 7-6 0-3.192-3.004-6-7-6S1 4.808 1 8c0 1.468.617 2.83 1.678 3.894zm-.493 3.905a21.682 21.682 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a9.68 9.68 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105z"/>--}}
                {{--                            <path d="M5 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>--}}
                {{--                        </svg>--}}
                {{--                        <div class="alert-text w-75">--}}
                {{--                            <h6 class="text-truncate">New message </h6>--}}
                {{--                            <span class="text-truncate">From The Principal’s Desk – Message to the parents--}}
                {{--                                Dear Parents,--}}
                {{--                                While this may be my 10th year as Principal, it is my first experience as a Principal during a pandemic--}}
                {{--                                quarantine situation and I approach each day thinking first and foremost about the physical, social, and emotional wellbeing of our students and staff.</span>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </a>--}}
                {{--                <a href="../../mobile-pages/page-notification-details.html">--}}
                {{--                    <div class="alert unread custom-alert-3 alert-primary" role="alert">--}}
                {{--                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16">--}}
                {{--                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>--}}
                {{--                            <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>--}}
                {{--                        </svg>--}}
                {{--                        <div class="alert-text w-75">--}}
                {{--                            <h6 class="text-truncate">Bus Fee Due</h6><span class="text-truncate">A new rating has been received for Saasbox - Bootstrap 5 Multipurpose HTML Template for Saas &amp; Agency</span>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </a>--}}
                {{--                <a href="../../mobile-pages/page-notification-details.html">--}}
                {{--                    <div class="alert unread custom-alert-3 alert-primary" role="alert">--}}
                {{--                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">--}}
                {{--                            <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>--}}
                {{--                        </svg>--}}
                {{--                        <div class="alert-text w-75">--}}
                {{--                            <h6 class="text-truncate">Parents Teacher Meet</h6><span class="text-truncate">Congratulations! You sold a Single License for Apland.</span>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </a>--}}
                {{--                <a href="../../mobile-pages/page-notification-details.html">--}}
                {{--                    <div class="alert unread custom-alert-3 alert-primary" role="alert">--}}
                {{--                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-card-checklist" viewBox="0 0 16 16">--}}
                {{--                            <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13z"/>--}}
                {{--                            <path d="M7 5.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm-1.496-.854a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 1 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0zM7 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm-1.496-.854a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 0 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0z"/>--}}
                {{--                        </svg>--}}
                {{--                        <div class="alert-text w-75">--}}
                {{--                            <h6 class="text-truncate">Final Exam Schedule</h6><span class="text-truncate">Congratulations! You sold a Single License for Apland.</span>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </a>--}}
                {{--                <a href="../../mobile-pages/page-notification-details.html">--}}
                {{--                    <div class="alert unread custom-alert-3 alert-primary" role="alert">--}}
                {{--                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-calendar2-check" viewBox="0 0 16 16">--}}
                {{--                            <path d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>--}}
                {{--                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM2 2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H2z"/>--}}
                {{--                            <path d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5V4z"/>--}}
                {{--                        </svg>--}}
                {{--                        <div class="alert-text w-75">--}}
                {{--                            <h6 class="text-truncate">Monthly Attendance Report</h6><span class="text-truncate">Congratulations! You sold a Single License for Apland.</span>--}}
                {{--                        </div>--}}
                {{--                    </div>--}}
                {{--                </a>--}}

            </div>
        </div>
    </div>

@endsection


@section('mobile-custom-script')
    <script>
        //delete homework
        function readAtNotification(id)
        {
            var id = id;
            $.ajax({
                method   : "PATCH",
                url      : "{{route('readat-notifications')}}",
                dataType : "json",
                data: {
                    notification_id   :  id,
                    "_token"        :  "{{ csrf_token() }}",
                },
                beforeSend: function () {
                    console.log("before");
                },
                success: function (response) {
                    if (response.status==="success"){
                        console.log("success");
                        // $('#notDiv' + id).append('class = ""')
                    }
                    else if (response.status==="error"){
                    }
                },
                error: function () {
                }
            });

        }
    </script>
@endsection

