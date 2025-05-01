@extends('layouts_new.master')

@section('title')
    Cafeteria
@endsection
@section('custom-style')
    <style>
        .form-control {
            display: block;
            width: 100%;
            height: calc(2.25rem + 2px);
            padding: .375rem .75rem;
            font-size: 15px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
        .select2-container {
            box-sizing: border-box;
            display: inline-block;
            margin: 0;
            position: relative;
            vertical-align: middle;
            width: 300px!important;
        }
        hr {
            margin-top: 1rem;
            margin-bottom: 1rem;
            border: 7px;
            border-top: 2px solid rgba(0,0,0,.1);
            width: 535px;
        }
        .vc
        {
            margin-top: 1rem;
            margin-bottom: 1rem;
            border: 7px;
            border-top: 1px solid rgba(0,0,0,.1);
        }
    </style>

@endsection

@section('main-content')

    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                {{--@can('admin')--}}
                <div class="card height-auto" style="margin-top: 2%">
                    <div class="card-header" style="color: black;background-color: #80bdff">
                        {{--<span style="padding-top: 3%;font-weight: bold">{{$getCafe->cafe_name}}</span>--}}
                    </div>
                    <div class="card-body">
                        @if($getOrderId->order_status == 1)
                        @elseif($getOrderId->order_status == 2)
                        @else
                            <h3>Your Order with order ID <span style="color: green">{{$getOrderId->generated_id}}</span> has been placed </h3>
                        @endif

                        <div class="row">
                            <div class="col-md-12" style="padding-top: 10px;">
                                <div style="float: right">
                                    <a href="{{route('display-cafe')}}">
                                        <button class="btn btn-success" type="submit" style="font-size: 16px">Home Page</button>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{--@endcan--}}
                {{--@role('admin')--}}
                {{--Admin role--}}
                {{--@endrole--}}
                {{--@role('super_admin')--}}
                {{--Super Admin role--}}
                {{--@endrole--}}
                {{--@role('parent')--}}
                {{--Parent Role--}}
                {{--@endrole--}}
                {{--@role('student')--}}
                {{--Student Role--}}
                {{--@endrole--}}
                {{--@role('teacher')--}}
                {{--Teacher Role--}}
                {{--@endrole--}}
                {{--<div id="allClass" class="card height-auto">--}}
                {{--<div class="card-body" align="center">--}}
                {{--<a class="btn btn-primary" style="margin-top: 3%" href="{{route('all-classes-no-dept')}}"><label>No Department</label></a>--}}
                {{--</div>--}}
                {{--</div>--}}
            </div>

        </div>
    </div>

@endsection


@section('custom-script')


    <script>

        $(document).ready(function () {

        });

    </script>
@endsection
