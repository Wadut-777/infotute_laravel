@extends('mobile.mobile-layouts.master')
@section('mobile-main-body')

    <div class="page-content-wrapper py-3">
        <div class="notification-area">
            <div class="container">
                @foreach($my_sms as $sms)
                    <div class="card mt-1">
                        <div class="card-body">
                            <a href="{{route('mob-notification-details-sms',$sms->id)}}">{{$sms->message}}</a>
                        </div>
                    </div>
                @endforeach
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

