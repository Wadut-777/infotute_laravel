@extends('layouts_new.master')
@section('custom-head')
    <title>Event Management</title>
@endsection
@section('custom-css')

    <style>
        .rheaGap
        {
            padding: 7px;
        }
        .wholeSpace
        {
            padding: 10px;
        }
        body {
            overflow-y: scroll !important;
        }

    #gif{
    display: none;
    position: fixed;
    width: 100%;
    top: 30%;
    left: 50%;
    z-index: 999;
}
</style>

@endsection

@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">
                <div class="row">
                    <div class="col-7">
                        <div class="author-thumb" style="float: left; margin-right: 10px;">
                            <img src="{{asset("/new_UI/images/events.svg/")}}" class="img-fluid me-1 w-50" alt="" style="margin-left: 30px" />
                        </div>
                        <div class="author-content" >
                            <a href="javascript:void(0);" class="h3 author-name">Event Management</a>
                            <div class="country">INFOTUTE |  School Management System</div>
                        </div>

                    </div>
                    <div class="col-5">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route("dashboard")}}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="#">Event Management</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Manage Event</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-8 col-md-6">
                    <div class="box">
                        <div align="right" class="box-header">
                            @if($retrieveEvent<>null)
                                <button class="btn btn-primary btn-sm">Update Event</button>
                            @else
                                <button class="btn btn-primary btn-sm">Add Event</button>
                            @endif
                        </div>

                        <div class="box-body">
                            @can('event-write')
                                @if(!in_array('event-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                                    @if($retrieveEvent<>null)
                                        <form action="{{route('update-event',$retrieveEvent->id)}}" method="post">
                                            @csrf
                                            <div class="row">
                                                <div class="col-12" align="right">
                                                    <a href="{{route('events')}}" class="btn btn-primary">
                                                        <i class="fa fa-arrow-left" aria-hidden="true"> Back</i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <label for="">Title</label>
                                                    <input type="text" class="form-control" name="title" value="{{$retrieveEvent->title}}" required>
                                                </div>
                                                <div class="col-12">
                                                    <label for="">Description</label>
                                                    <textarea id="" class="form-control" name="description" required>{{$retrieveEvent->description}}</textarea>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="">Start Date</label>
                                                    <input type="date" class="form-control" name="start_date" value="{{$retrieveEvent->start_date}}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label for="">End Date</label>
                                                    <input type="date" class="form-control" name="end_date" value="{{$retrieveEvent->end_date}}" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="">Start Time</label>
                                                    <input type="time" class="form-control" value="{{$retrieveEvent->start_time}}" name="start_time" required>
                                                </div>
                                                <div class="col-6">
                                                    <label for="">End Time</label>
                                                    <input type="time" class="form-control" value="{{$retrieveEvent->end_time}}" name="end_time" required>
                                                </div>
                                            </div>
                                            @php
                                                $detail = App\Services\MyHelper::allTeachersStaffs();
                                            @endphp
                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="">Responsible/Event Manager</label>
                                                    <select class="form-control select2" id="responsibleId" name="responsible" style="width: 100%" required>
                                                        @foreach($detail as $det)
                                                            <option value="{{$det['id']}}:{{$det['type']}}" @if($retrieveEvent->id_type == $det['id'].":".$det['type']) selected @endif>{{$det['first_name']}}&nbsp;{{$det['last_name']}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label>Category</label>
                                                    <select class="form-control select2" name="category" id="selectCatEdit" style="width: 100%" required>
                                                        @foreach($category as $cat)
                                                            @if($retrieveEvent->category == $cat->id)
                                                                <option value="{{$cat->id}}" selected>{{$cat->category}}</option>
                                                            @else
                                                                <option value="{{$cat->id}}">{{$cat->category}}</option>
                                                            @endif
                                                        @endforeach
                                                        {{-- <option value="add" style="color:blue">Add Category</option>--}}
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-6">
                                                    <label>Minimum Attendees(keep 0 if no limit)</label>
                                                    <input class="form-control" name="min_atnd" type="number" value="{{$retrieveEvent->min_attendees}}">
                                                </div>
                                                <div class="col-6">
                                                    <label>Maximum Attendees(keep 0 if no limit)</label>
                                                    <input class="form-control" name="max_atnd" type="number" value="{{$retrieveEvent->max_attendees}}">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="">Event Type</label>
                                                    <select class="form-control select2" id="typeEditId" name="type" required>
                                                        <option value="" selected>--select--</option>
                                                        @if($retrieveEvent->event_type == "private")
                                                            <option value="open">Open</option>
                                                            <option value="private" selected>Private</option>
                                                        @elseif($retrieveEvent->event_type == "open")
                                                            <option value="open" selected>Open</option>
                                                            <option value="private" >Private</option>
                                                        @else
                                                            <option value="open" >Open</option>
                                                            <option value="private" >Private</option>
                                                        @endif
                                                    </select>
                                                </div>
                                                <div class="col-6" style="margin-top: 30px">
                                                    <label for="">Color : </label>
                                                    <input type="color" value="{{$retrieveEvent->event_color}}" name="event_color">
                                                </div>
                                            </div>
                                            @if($ticket->isEmpty())
                                                <div id="ticketDivision">
                                                    <p style="font-weight:bold">Ticket</p>
                                                    <div id="ticketEditControl">
                                                        <div style="padding-bottom: 10px">
                                                            <div  style="border: 1px solid grey;padding: 15px">
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label>Ticket Name</label>
                                                                        <input class="form-control" name="ticket_name[]" type="text">
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <label>Price</label>
                                                                        <input class="form-control" name="ticket_price[]" type="text">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label>Minimum attendees</label>
                                                                        <input class="form-control" name="t_min_atnd[]" type="text">
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <label>Maximum attendees</label>
                                                                        <input class="form-control" name="t_max_atnd[]" type="text">
                                                                    </div>
                                                                </div>
                                                                <label>Type</label>
                                                                <select class="form-control select2" name="tic_type[]">
                                                                    <option value="">--select type--</option>
                                                                    <option value="open">Open</option>
                                                                    <option value="private">Private</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="buttons" style="padding-bottom:10px;padding-top:10px">
                                                        <button type="button" name="add" id="addEditControl" class="btn" style="background: blueviolet;color: white"><i class="fa fa-plus" aria-hidden="true"></i> Add More</button>
                                                        <span id="remEditControl"><button type="button" name="remove" id="remove" class="btn remove" style="background: blueviolet;color: white"><i class="fa fa-check" aria-hidden="true"></i> Remove</button></span>
                                                    </div>
                                                </div>
                                            @endif
                                            <br>
                                            @if(!$ticket->isEmpty())
                                                <div class="ticketEditDiv">
                                                    <p style="font-weight:bold">Ticket</p>
                                                    <div id="ticketEditId">
                                                        @foreach($ticket as $tic)
                                                            <div style="padding-bottom: 10px">
                                                                <div  style="border: 1px solid grey;padding: 15px">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label>Ticket Name</label>
                                                                            <input class="form-control" name="ticket_name[]" value="{{$tic->title}}" type="text">
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label>Price</label>
                                                                            <input class="form-control" name="ticket_price[]" value="{{$tic->price}}" type="text">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <label>Minimum attendees</label>
                                                                            <input class="form-control" name="t_min_atnd[]" value="{{$tic->min_attendees}}" type="text">
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label>Maximum attendees</label>
                                                                            <input class="form-control" name="t_max_atnd[]" value="{{$tic->max_attendees}}" type="text">
                                                                        </div>
                                                                    </div>
                                                                    <label>Type</label>
                                                                    <select class="form-control select2" name="tic_type[]">
                                                                        <option value="">--select type--</option>
                                                                        @if($tic->ticket_type == "open")
                                                                            <option value="open" selected>Open</option>
                                                                            <option value="private">Private</option>
                                                                        @elseif($tic->event_type == "private")
                                                                            <option value="open">Open</option>
                                                                            <option value="private" selected>Private</option>
                                                                        @else
                                                                            <option value="open">Open</option>
                                                                            <option value="private">Private</option>
                                                                        @endif
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="buttons" style="padding-bottom:10px;padding-top:10px">
                                                        <button type="button" name="add" id="addEdit" class="btn" style="background: blueviolet;color: white"><i class="fa fa-plus" aria-hidden="true"></i> Add More</button>
                                                        <span id="remEdit"><button type="button" name="remove" id="remove" class="btn remove" style="background: blueviolet;color: white"><i class="fa fa-check" aria-hidden="true"></i> Remove</button></span>
                                                    </div>
                                                </div>
                                            @endif
                                            <button type="submit" class=" btn btn-success" style="font-size: 14px"><i class="fa fa-check" aria-hidden="true"></i> Update</button>
                                            {{--                                                            <form id="deleteEvent" action="{{route('delete-event')}}" method="get">--}}
                                            {{--                                                                <input type="hidden" name="eventID" value="{{$retrieveEvent->id}}">--}}
                                            {{--                                                                <span class="btn btn-danger" style="font-size: 15px;" onclick="deleteEvent()"><i class="fa fa-trash" aria-hidden="true"></i> Delete </span>--}}
                                            {{--                                                            </form>--}}

                                            <span class="btn btn-danger" style="font-size: 15px;" onclick="deleteEvent({{$retrieveEvent->id}})"><i class="fa fa-trash" aria-hidden="true"></i> Delete </span>

                                        </form>
                                        <br>
                                    @elseif($retrieveEvent==null)
                                        <form action="{{route('save-event')}}" method="post" id="submitForm">
                                            @csrf
                                            @include('messaging.publish_new')
                                            <img src="/new_UI/images/load.gif" id="gif" style="display: block; margin: 0 auto; width: 100px; visibility: hidden;">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Title</label>
                                                        <input type="text" class="form-control" name="title" value="{{old('title')}}">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Description</label>
                                                        <textarea id="" class="form-control" name="description">{{old('description')}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Start Date</label>
                                                        <input type="text" class="form-control my_date_picker" name="start_date" value="{{old('start_date')}}" placeholder="dd-mm-yyyy">
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">End Date</label>
                                                        <input type="text" class="form-control my_date_picker" name="end_date" value="{{old('end_date')}}" placeholder="dd-mm-yyyy">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Start Time</label>
                                                        <input type="time" class="form-control" value="{{old('start_time')}}" name="start_time">
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">End Time</label>
                                                        <input type="time" class="form-control" value="{{old('end_time')}}" name="end_time">
                                                    </div>
                                                </div>
                                            </div>
                                            @php
                                                $detail = App\Services\MyHelper::allTeachersStaffs();
                                            @endphp
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Responsible/Event Manager</label>
                                                        <select class="form-control select2" id="responsibleId" name="responsible">
                                                            @foreach($detail as $det)
                                                                <option value="{{$det['id']}}:{{$det['type']}}">{{$det['first_name']}}&nbsp;{{$det['last_name']}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <div class="row">
                                                            <div class="col-md-8 col-sm-8">
                                                                <label class="text-success form-label" for="">Category</label>
                                                            </div>
                                                            <div class="col-md-4 col-sm-4 float-right">
                                                                <span class="form-control-label" data-bs-toggle="modal" data-bs-target="#CategoryModal"> + new</span>
                                                            </div>
                                                        </div>
                                                        <select class="form-control select2" id="selectCat" name="category">
                                                            @foreach($category as $cat)
                                                                <option value="{{$cat->id}}">{{$cat->category}}</option>
                                                            @endforeach
                                                            {{--<option value="add" style="color:blue">Add Category</option>--}}
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label">Minimum Attendees(keep 0 if no limit)</label>
                                                        <input class="form-control" name="min_atnd" type="number" value="0">
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label">Maximum Attendees(keep 0 if no limit)</label>
                                                        <input class="form-control" name="max_atnd" type="number" value="0">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label" for="">Event Type</label>
                                                        <select class="form-control select2" id="eveType" name="type">
                                                            {{--<option value="" selected>--select--</option>--}}
                                                            <option value="open">Open</option>
                                                            <option value="private">Private</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-group">
                                                        <label class="text-success form-label">Color</label>
                                                        <div class="form-group-feedback form-group-feedback-right">
                                                            <input class="form-control border-success" type="color" value="{{old('event_color')}}" id="example-color-input" name="event_color">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ticketDiv">
                                                <p style="font-weight:bold">Ticket</p>
                                                <div id="ticketId">
                                                    <div style="padding-bottom: 10px">
                                                        <div  style="border: 1px solid grey;padding: 15px">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label>Ticket Name</label>
                                                                    <input class="form-control" name="ticket_name[]" type="text">
                                                                </div>
                                                                <div class="col-6">
                                                                    <label>Price</label>
                                                                    <input class="form-control" name="ticket_price[]" type="text">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <label>Minimum attendees</label>
                                                                    <input class="form-control" name="t_min_atnd[]" type="text">
                                                                </div>
                                                                <div class="col-6">
                                                                    <label>Maximum attendees</label>
                                                                    <input class="form-control" name="t_max_atnd[]" type="text">
                                                                </div>
                                                            </div>
                                                            <label>Type</label>
                                                            <select class="form-control select2" name="tic_type[]" >
                                                                <option value="">--select type--</option>
                                                                <option value="open">Open</option>
                                                                <option value="private">Private</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="buttons" style="padding-bottom:10px;padding-top:10px">
                                                    <button type="button" name="add" id="add" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> Add More</button>
                                                    <span id="rem"><button type="button" name="remove" id="remove" class="btn btn-danger remove"> <i class="fa fa-times" aria-hidden="true"></i> Remove</button></span>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4">
                                                    <span class="form-check form-check-inline" style="margin-left: 1%">
                                                        <input type="checkbox" name="abiType" id="abiPush" value="push" class="form-check-input">
                                                        <label for="abiPush" class="form-check-label">Push</label>
                                                    </span>
                                                </div>
                                                <div class="col-4">
                                                    <input type="checkbox" name="abiType" id="abiSms" value="sms">
                                                    <label for="abiSms" class="form-check-label">SMS</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="checkbox" name="abiType" id="abiEmail" value="email">
                                                    <label for="abiEmail" class="form-check-label">Email</label>
                                                </div>
                                            </div>
                                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                                <button id="sendBtn" type="submit" class="btn btn-success"> <i class="fa fa-check" aria-hidden="true"></i> Save</button>
                                            </div>
                                        </form>
                                    @endif
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card m-b-20">
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <div class="card-body">
                                            {!! $calendar->calendar() !!}
                                            {!! $calendar->script() !!}
                                            {{--<div id='calendar1'></div>--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card m-b-20">
                        <div class="card-bodyy mt-1 b-0 mb-0">
                            <div class="m-t-10">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12">
                                        <h4 class="card-header" style="border-bottom: 1px solid #eae9e9;padding-top: 20px">
                                            Today's Event
                                        </h4>
                                        <div class="card-body">
                                            <div class="panel panel-default">
                                                <div class="list-group">
                                                    <ul>
                                                        @foreach($todays_events as $event)
                                                            <li><a data-bs-toggle="modal" onclick="eventDetail({{$event->id}})" data-bs-target="#eventDetailModal" class="list-group-item">{{$event->title}}</a></li>
                                                        @endforeach
                                                    </ul>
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
    </div>

    <!--add category-->
    <div id="CategoryModal" class="modal fade">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h5 class="modal-title col-12 text-center" style="color: black">Add Category</h5>
                    <button type="button" class="btn-close position-absolute top-0 end-0 p-2 m-2" data-bs-dismiss="modal" aria-label="Close" style="background-color: white; border-radius: 100%;">
                    </button>
                </div>
                <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="form-group" style="padding: 20px">
                            <span style="color: #FF0000"> * </span><label class="text-success form-label" for="eligibleType">Category</label>
                            <input class="form-control" name="categoryName" id="catId" type="text">
                        </div>
                    </div>
                </div>
                </div>
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <div class="modal-footer">
                    <button class="btn btn-primary" data-backdrop="false" onclick="addCat()">Save</button>
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- event details-->
    <div id="eventDetailModal" class="modal fade">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bb-3 border-warning d-flex justify-content-center custom-tabs-student p-3 bg-primary">
                    <h6 class="modal-title">Event Details</h6>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="wholeSpace">
                    <div class="row rheaGap">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-2 head" align="left">Event Title</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="mEventTitle"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-2 head" align="left">Description</div>
                        <div class="col-1" align="left">:</div>
                        <div class="col-8" align="left"><span id="mDescription"></span></div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Start Date</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="msdate"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">End Date</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="medate"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Start Time</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="mstime"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">End Time</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="metime"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Event Manager</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="emanager"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Category</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="ecategory"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Minimum Attendee</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="minAttendee"></span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-3 head" align="left">Maximum Attendee</div>
                                <div class="col-1" align="left">:</div>
                                <div class="col-8" align="left"><span id="maxAttendee"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="row rheaGap">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-4 head" align="left">Event Type</div>
                                <div class="col-2" align="left">:</div>
                                <div class="col-6" align="left"><span id="etype"></span></div>
                            </div>
                        </div>
                    </div>

                    <div id="ticketDivShow"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    @include('messaging.publish_js')

    <script>
        $(".modal").on("show.bs.modal", function () {
            $(".modal-backdrop").hide();
        });

        var path = "{{ route('dashboard-search') }}";

        $( "#searchUser" ).autocomplete({
            source: function( request, response ) {
                if(request.term.length > 2) {
                    $.ajax({
                        url: path,
                        type: 'GET',
                        dataType: "json",
                        data: {
                            search: request.term
                        },
                        success: function (data) {
                            if(!data.length){
                                var result = [
                                    {
                                        label: 'No matches found',
                                        value: response.term
                                    }
                                ];
                                response(result);
                            }
                            else{
                                // normal response
                                response(data);
                            }
                        }
                    });
                }
            },
            select: function (event, ui) {
                $('#searchUser').val(ui.item.id_no);
                console.log(ui.item);
                return false;
            }
        });

        function eventDetail(eId)
        {
            $('.modal-backdrop').hide();
            let id = eId;
            axios({
                method: 'get',
                url: "{{route('get-event-detail')}}",
                params: {
                    id: id,
                },
            })
                .then(function (response) {
                    console.log(response.data.manager.first_name);
                    $('#mEventTitle').text();
                    $('#mDescription').text();
                    $('#msdate').text();
                    $('#medate').text();
                    $('#mstime').text();
                    $('#metime').text();
                    $('#maxAttendee').text();
                    $('#minAttendee').text();
                    $('#etype').text();
                    $('#ecategory').text();
                    $('#emanager').text();
                    $('#mapplicablefor').empty();

                    // $("#tId").val(id);
                    $('#mEventTitle').text(response.data.event.title);
                    $('#mDescription').text(response.data.event.description);
                    $('#msdate').text(response.data.event.start_date);
                    $('#medate').text(response.data.event.end_date);
                    $('#mstime').text(response.data.event.start_time);
                    $('#metime').text(response.data.event.end_time);
                    $('#maxAttendee').text(response.data.event.max_attendees);
                    $('#minAttendee').text(response.data.event.min_attendees);
                    $('#etype').text(response.data.event.event_type);
                    $('#ecategory').text(response.data.category.category);
                    $('#emanager').text(response.data.manager.first_name+" "+response.data.manager.last_name);
                    $('#mapplicablefor').empty();
                    $('#ticketDivShow').empty();

                    if(response.data.event.event_type === "private")
                    {

                        $.each(response.data.tickets, function (index, speObj) {
                            $('#ticketDivShow').append(
                                '<div style="padding-bottom: 10px">' +
                                '<h4 style="padding-left: 5px"></h4>' +
                                '<div  style="border: 1px solid grey;padding: 15px">' +
                                '<div class="row">' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Ticket Name</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.title + '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Price</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.price + '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Minimum Attendee</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-1">' + speObj.min_attendees + '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Maximum Attendee</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.max_attendees + '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '<div class="row">' +
                                '<div class="col-6">' +
                                '<div class="row">' +
                                '<div class="col-5">Type</div>' +
                                '<div class="col-1">:</div>' +
                                '<div class="col-6">' + speObj.ticket_type + '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>' +
                                '</div>'
                            );

                        });
                    }
                    $('#eventDetailModal').modal('show');

                })
                .catch(function (error) {

                })
        }

        $( document ).ready(function() {
            $('.ticketDiv').hide();
            $('.ticketDivision').hide();

            $('#submitForm').submit(function (event) {
                if(confirm('Do you want to submit?')){
                    $('#sendBtn').prop('disabled', true).text("Submitting");
                    $('#gif').css('visibility', 'visible');
                    return true
                }
                else{
                    event.preventDefault();
                    return  false;
                }
            });
        });

        $('#eveType').on("change", function () {
            if($('#eveType').val() == "open")
            {
                $('.ticketDiv').hide();
            }
            if($('#eveType').val() == "private")
            {
                $('.ticketDiv').show();
            }

        })

        $('#typeEditId').on("change", function () {
            console.log($('#typeEditId').val());
            if($('#typeEditId').val() == "open")
            {
                $('#ticketDivision').hide();
                $('.ticketEditDiv').hide();
            }
            if($('#typeEditId').val() == "private")
            {
                $('#ticketDivision').show();
                $('.ticketEditDiv').show();
            }

        })

    /*    $("#selectCat").on("change", function () {
            $modal = $('#CategoryModal');
            if($(this).val() === 'add'){
                $modal.modal('show');
            }
        });

        $("#selectCatEdit").on("change", function () {
            $modal = $('#CategoryModal');
            if($(this).val() === 'add'){
                $modal.modal('show');
            }
        });*/

        $('#event-status').fadeOut(8000);

        function deleteEvent(eId)
        {

            Swal.fire({
                title: 'Are you sure?',
                text: "Delete Event! you will not be able to recover this action",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!'
            }).then((result) => {
                console.log(result.value);
                if (result.value) {

                    $.ajax({
                        method   : "get",
                        url      : "{{route('delete-event')}}",
                        dataType : "json",
                        data: {
                            eventID     :   eId,
                            "_token"    :   "{{ csrf_token() }}",
                        },
                        beforeSend: function () {
                            console.log("beforeSend")
                        },
                        success: function (response) {
                            if(response.status==="deleted") {

                                Swal.fire(
                                    'Deleted!',
                                    'Training Deleted!',
                                    'success'
                                )

                                window.location.href = "{{route('events')}}";

                            }
                            else if (response.status==="failed") {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong! Please try again',
                                    'error'
                                )
                            }
                        },
                        error: function () {
                            console.log("error")
                        }
                    })

                }
            })


            // if (confirm("Are you sure you want to delete the event?")) {
            //     $("#deleteEvent").submit();
            // }
        }

        $('#rem').hide();

        var i = 1;
        var j = 1;
        var k = 1;

        $("#add").click(function(){

            ++i;

            $("#ticketId").append(
                '<span class="iid">' +
                '<div style="padding-bottom: 10px">' +
                '<div  style="border: 1px solid grey;padding: 15px">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Ticket Name</label>' +
                '<input class="form-control" name="ticket_name[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Price</label>' +
                '<input class="form-control" name="ticket_price[]" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Minimum attendees</label>' +
                '<input class="form-control" name="t_min_atnd[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Maximum attendees</label>' +
                '<input class="form-control" name="t_max_atnd[]" type="text">' +
                '</div>' +
                '</div>' +
                '<label>Type</label>'+
                '<select class="form-control" name="tic_type[]" >' +
                '<option value="">--select type--</option>' +
                '<option value="open">Open</option>' +
                '<option value="private">Private</option>' +
                '</select>' +
                '</span>' +
                '</div>' +
                '</div>'
            );
            $('#rem').show();
        });

        $("#addEdit").click(function(){

            ++j;

            $("#ticketEditId").append(
                '<span class="iid">' +
                '<div style="padding-bottom: 10px">' +
                '<div  style="border: 1px solid grey;padding: 15px">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Ticket Name</label>' +
                '<input class="form-control" name="ticket_name[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Price</label>' +
                '<input class="form-control" name="ticket_price[]" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Minimum attendees</label>' +
                '<input class="form-control" name="t_min_atnd[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Maximum attendees</label>' +
                '<input class="form-control" name="t_max_atnd[]" type="text">' +
                '</div>' +
                '</div>' +
                '<label>Type</label>'+
                '<select class="form-control" name="tic_type[]" >' +
                '<option value="">--select type--</option>' +
                '<option value="open">Open</option>' +
                '<option value="private">Private</option>' +
                '</select>' +
                '</span>' +
                '</div>' +
                '</div>'
            );
            $('#remEdit').show();
        });

        $("#addEditControl").click(function(){

            ++k;

            $("#ticketEditControl").append(
                '<span class="iid">' +
                '<div style="padding-bottom: 10px">' +
                '<div  style="border: 1px solid grey;padding: 15px">' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Ticket Name</label>' +
                '<input class="form-control" name="ticket_name[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Price</label>' +
                '<input class="form-control" name="ticket_price[]" type="text">' +
                '</div>' +
                '</div>' +
                '<div class="row">' +
                '<div class="col-6">' +
                '<label>Minimum attendees</label>' +
                '<input class="form-control" name="t_min_atnd[]" type="text">' +
                '</div>' +
                '<div class="col-6">' +
                '<label>Maximum attendees</label>' +
                '<input class="form-control" name="t_max_atnd[]" type="text">' +
                '</div>' +
                '</div>' +
                '<label>Type</label>'+
                '<select class="form-control" name="tic_type[]" >' +
                '<option value="">--select type--</option>' +
                '<option value="open">Open</option>' +
                '<option value="private">Private</option>' +
                '</select>' +
                '</span>' +
                '</div>' +
                '</div>'
            );
            $('#remEditControl').show();
        });


        $(document).on('click','.remove', function(){
            if ( i > 1 ) {
                // $(this).parent('.remove').remove();
                $('#ticketId span:last').remove();
                $('#label' + i).remove();
                i--;
            }
            else
            {
                false;
            }

            if ( j > 1 ) {
                // $(this).parent('.remove').remove();
                $('#ticketEditId span:last').remove();
                $('#label' + j).remove();
                j--;
            }
            else
            {
                false;
            }

            if ( k > 1 ) {
                // $(this).parent('.remove').remove();
                $('#ticketEditControl span:last').remove();
                $('#label' + k).remove();
                k--;
            }
            else
            {
                false;
            }
        });



        function addCat(){
            console.log($('#catId').val());
            var category = $('#catId').val();
            axios({
                method: 'post',
                url: "{{route('post-save-event-category')}}",
                params: {
                    category: category,
                },
            })
                .then(function (response) {

                    $('#selectCat').empty();

                    $.each(response.data.category, function (index, speObj) {
                        $('#selectCat').append('<option value="' + speObj.id + '">' + speObj.category +'</option>');
                    });
                    /*$('#selectCat').append('<option data-bs-toggle="modal" value="add" data-bs-target="#CategoryModal" style="color:blue">Add Category</option>');*/

                    // $('#CategoryModal').hide();
                    $('#CategoryModal').modal('toggle');

                })
                .catch(function (error) {

                })
        }
        $('#event-status').fadeOut(8000);

    </script>

@endsection
