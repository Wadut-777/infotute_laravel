@extends('layouts_new.master')

@section('title')
    Examination Schedule Plan
@endsection
@section('main-content')

    @php $myCount  =   0;@endphp
    @foreach($room_column as $key=>$column)
        @php ++$key;@endphp
                @for($i=1;$i<=$column->bench_no;$i++)
                        @for($j=1;$j<=$column->exam_capacity;$j++)
                                @if(isset($sstudents[$myCount]))
                                    @php $details   =   \App\Services\MyHelper::singleUserDetail($sstudents[$myCount]['id'],'student') @endphp

                                    <section>
                                        <div class="container">
                                            <div class="admit-card">
                                                <div class="BoxA border- padding mar-bot">
                                                    <div class="row">
                                                        <div class="col-sm-4 txt-center">
                                                            <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" width="100px;" />
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <h5>Admit Card</h5>
                                                            {{--                            <p>B.Tech - 2019</p>--}}
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <h5>{{$objSettings->inst_name}}</h5>
                                                            <p>{{$objSettings->inst_address}}</p>
                                                        </div>


                                                    </div>
                                                </div>

                                                <div class="BoxD border- padding mar-bot">
                                                    <div class="row">
                                                        <div class="col-sm-10">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                <tr>
                                                                    <td><b>Unique Id : {{$details['id_no']}}</b></td>
                                                                    <td><b>Class-section: </b>{{$details['class_section']}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b>Student Name: </b>{{$details['first_name']}} {{$details['last_name']}}</td>
                                                                    <td><b>DOB: </b>{{$details['dob_formated']}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b>Father Name: </b>{{$details['father_name']}}</td>
                                                                    <td><b>Seat:</b>{{$key}}-{{$i}}-{{$j}}</td>
                                                                </tr>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col-sm-2 txt-center">
                                                            <table class="table table-bordered">
                                                                <tbody>
                                                                <tr>
                                                                    <th scope="row txt-center"><img src="{{$details['photo_thumbnail']}}" width="123px" height="165px" /></th>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{--<div class="BoxF border- padding mar-bot txt-center">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                <tr>
                                                                    <th>Sr. No.</th>
                                                                    <th>Subject/Paper</th>
                                                                    <th>Exam Date</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>English</td>
                                                                    <td>5 July 2019</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>English</td>
                                                                    <td>5 July 2019</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3</td>
                                                                    <td>English</td>
                                                                    <td>5 July 2019</td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>--}}


                                            </div>
                                        </div>

                                    </section>

                                @else
                                    XX
                                @endif

                            @php $myCount++;@endphp
                        @endfor
                @endfor
    @endforeach



    {{--@foreach($sstudents as $std)
        @php $details   =   \App\Services\MyHelper::singleUserDetail($std['id'],'student') @endphp
    <section>
        <div class="container">
            <div class="admit-card">
                <div class="BoxA border- padding mar-bot">
                    <div class="row">
                        <div class="col-sm-4 txt-center">
                            <img src="{{asset('storage/Settings/OrganizationProfile/'.$objSettings->inst_logo)}}" width="100px;" />
                        </div>
                        <div class="col-sm-4">
                            <h5>Admit Card</h5>
                            --}}{{--                            <p>B.Tech - 2019</p>--}}{{--
                        </div>
                        <div class="col-sm-4">
                            <h5>{{$objSettings->inst_name}}</h5>
                            <p>{{$objSettings->inst_address}}</p>
                        </div>


                    </div>
                </div>

                <div class="BoxD border- padding mar-bot">
                    <div class="row">
                        <div class="col-sm-10">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <td><b>Unique Id : {{$details['id_no']}}</b></td>
                                    <td><b>Class-section: </b>{{$details['class_section']}}</td>
                                </tr>
                                <tr>
                                    <td><b>Student Name: </b>{{$details['first_name']}} {{$details['last_name']}}</td>
                                    <td><b>DOB: </b>{{$details['dob_formated']}}</td>
                                </tr>
                                <tr>
                                    <td><b>Father Name: </b>{{$details['father_name']}}</td>
                                    <td><b>Seat:</b>{{$key}}-{{$i}}-{{$j}}</td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-sm-2 txt-center">
                            <table class="table table-bordered">
                                <tbody>
                                <tr>
                                    <th scope="row txt-center"><img src="{{$details['photo_thumbnail']}}" width="123px" height="165px" /></th>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                --}}{{--<div class="BoxF border- padding mar-bot txt-center">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Subject/Paper</th>
                                    <th>Exam Date</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>English</td>
                                    <td>5 July 2019</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>English</td>
                                    <td>5 July 2019</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>English</td>
                                    <td>5 July 2019</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>--}}{{--


            </div>
        </div>

    </section>
    @endforeach

    <div class="content-area">
        <div class="container-fluid">

            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="row">
                                @php $myCount  =   0;@endphp
                                @foreach($sstudents as $std)
                                    @php $details   =   \App\Services\MyHelper::singleUserDetail($std['id'],'student') @endphp
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                        <div class="ms-15">
                                            Logo
                                            Exam Name
                                            Admit
                                        <h6 class="mb-0">Name:{{$details['first_name']}} {{$details['last_name']}}</h6>
                                        <h6 class="mb-0">Roll No:{{$details['first_name']}} {{$details['last_name']}}</h6>
                                        Photo:<img src="{{$details['photo']}}" alt="N/A">
                                        <h6 class="mb-0">Class-Section:{{$details['first_name']}} {{$details['last_name']}}</h6>
                                            <p class="text-fade fs-12 mb-0">{{$sstudents[$myCount]['assessment']}}</p>
                                    </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                    </div>

                </div>
            </div>

    </div>
    </div>--}}
@endsection

@section('custom-script')



@endsection
