@extends('layouts.master1')
@section('title')
    Notification
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="container-fluid">
        @include('layouts.messages')
        <div class="row">
            <div class="card">
                <div class="card-header">
                    <h3><b>Notification(s)</b></h3>
                </div>
                <div class="card-body">
                    <div class="item-content" id="notificationDiv">
                        @foreach (Auth::user()->notifications as $notification)
                            <div class="media">
                                <div class="item-img bg-skyblue author-online">
                                    <img src="{{ URL::asset('/static1/images/figure/student11.png')}}" alt="img">
                                </div>
                                <div class="media-body space-sm">
                                    <div class="item-title">
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4">
                                                <span class="item-name">{{$notification->data['type']}}</span>
                                            </div>
                                            <div class="col-md-8 col-sm-8">
                                                <span class="item-time" style="text-align: right">{{\Carbon\Carbon::parse($notification->created_at)->format('H:i d-m-Y')}}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p>{{$notification->data['message']}}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('custom-script')
@endsection
