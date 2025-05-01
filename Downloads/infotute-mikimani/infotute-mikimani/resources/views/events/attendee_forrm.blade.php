@extends('layouts.master1')
@section('title')
    Register Attendee
@endsection
@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css"/>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}
@endsection

@section('main-content')

    <div class="container">
        @include('layouts.messages')
        @if (session('event-status'))
            <div class="alert alert-success" role="alert" id="event-status">
                {{ session('event-status') }}
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Attendee form</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{route('post-save-outsider')}}" method="post">
                            @csrf
                            <label for="">Name</label>
                            <input type="text" class="form-control" name="name" value="{{old('name')}}">
                            <label for="">Email</label>
                            <input name="email" type="text" class="form-control" value="{{old('email')}}">
                            <label for="">Contact</label>
                            <input type="text" class="form-control" name="phone" value="{{old('phone')}}">
                            <label for="">Address</label>  
                            <textarea name="address" class="form-control"></textarea>
                            <label for="">Event</label>
                            <select class="form-control" name="event" id="event" onchange="myFunction()">
                            <option value="" disabled selected>--select event--</option>
                            @foreach($event as $eve)
                            <option value="{{$eve->id}}">{{$eve->title}}</option>
                            @endforeach
                            </select>
                            <label>Select Ticket</label>
                            <select class="form-control" name="ticket" id="ticket">
                            <option disabled>--select--</option>
                            </select>
                           
                            <input type="submit" class="btn-success" value="save">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-script')

<script>

function myFunction()
{
    console.log($('#event').val());
    axios({
        method: 'get',
        url: "{{route('get-open-ticket')}}",
        params: {
            id : $('#event').val(),
        },
    })
        .then(function (response)
        {
            $('#ticket').empty();
            console.log(response.data.length);
            // $('#appendSelect'+id+'').empty();
            if(response.data.length)
            {
                $.each(response.data, function (index, speObj) {
                    $('#ticket').append('<option value="' + speObj.id + '">' + speObj.title +'</option>');
                });
            }
            

        })
        .catch(function (error) {})
     
        
}


</script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>

    <script src="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>
@endsection

{{--<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>--}}

{{--<script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>--}}

{{--<script src="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>--}}

{{--<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>--}}

{{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}


