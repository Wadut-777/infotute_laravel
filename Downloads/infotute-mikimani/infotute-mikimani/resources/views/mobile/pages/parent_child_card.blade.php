@extends('mobile.mobile-layouts.login_master')
@section('mobile-login-main-body')

    <style>
        button {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
            background: inherit;
            border: none;
            float: right;
        }
    </style>
    <div class="login-wrapper d-flex align-items-center justify-content-center" style="background-color: #e2e9fe">
        <div class="container" >
            <div class="row g-3">
                @foreach($students as $student)
                    @php
                        $detail = \App\Services\MyHelper::singleUserDetail($student->id,'student')
                    @endphp

                    <div class="col-6">
                        <div class="card team-member-card shadow" onclick="changeStudentSession({{$student->id}})">
                            <div class="card-body">
                                <div class="team-member-img shadow-sm"><img src="{{$detail['photo']}}" alt=""></div>
                                <div class="team-info">
                                    <h6 class="mb-0">{{$detail['first_name']}} {{$detail['last_name']}}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <script>
        function changeStudentSession(id)
        {
            window.location.href = "{{url('mobile/select-mob-student')}}" + "/" + id;
            // window.location.href = $("#select").val();
            // location.reload();
        }
    </script>
@endsection

