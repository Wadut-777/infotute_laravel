@extends('layouts_new.master')

@section('title')
    Examination Schedule Plan
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="box top-header top-header-favorit bg-warning mb-1" style="position: relative;  padding: 5px;">

            <div class="box">
                <div class="box-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="row">
                                @php $myCount  =   0;@endphp
                                @foreach($room_column as $column)
                                    <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                                        <table class="table" border="1">
                                            @for($i=1;$i<=$column->bench_no;$i++)
                                                <tr>
                                                    @for($j=1;$j<=$column->exam_capacity;$j++)
                                                        <td style="">
                                                            @if(isset($sstudents[$myCount]))
                                                                @php $details   =   \App\Services\MyHelper::singleUserDetail($sstudents[$myCount]['id'],'student') @endphp
                                                                <div class="row">
                                                                    <div class="col-2"><i class="glyphicon glyphicon-user" aria-hidden="true" style="color: red"></i><i class="fa fa-times" aria-hidden="true"></i></div>
                                                                    <div class="col-10">
                                                                        <div class="ms-15">
                                                                            <h6 class="mb-0">{{$details['first_name']}}</h6>
                                                                            <p class="text-fade fs-12 mb-0">{{$sstudents[$myCount]['assessment']}}</p>
                                                                            {{$key}}-{{$i}}-{{$j}}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @else
                                                                XX
                                                            @endif

                                                        </td>
                                                        @php $myCount++;@endphp
                                                    @endfor
                                                </tr>
                                            @endfor
                                        </table>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection

@section('custom-script')



@endsection
