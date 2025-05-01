@extends('layouts.master1')
@section('title')
    Academic Process
@endsection
@section('main-content')
    <style>
    </style>
    <div class="container">
        @include('layouts.messages')
        <div class="card" style="margin-top: 1%;  width: fit-content">
            <div class="card-body">
                <a href="">
                    <span>Class -> Section </span>
                </a>
                <span style="color: red">
                        [ School => class 1 -> section 1 A ]
                </span>
            </div>
        </div>
        <div class="card" style=" width: fit-content">
            <div class="card-body">
                <a href="">
                    <span>Course -> Class/Year/Sem -> Section </span>
                </a>
                <span style="color: red;line-break: auto">
                        [ BCA/MCA => BCA -> 1st sem -> section A ]
                </span>
            </div>
        </div>
        <div class="card" style=" width: fit-content">
            <div class="card-body">
                <a href="">
                    <span>Course -> Specialization -> Class/Year/Sem -> Section </span>
                </a>
                <span style="color: red">
                        [ HS/UG/PG => HS -> Science -> 1st year -> section A ]
                </span>
                <span style="color: red">
                        [ HS/UG/PG => BSC -> Chemistry -> 1st sem -> section A ]
                </span>
            </div>
        </div>

    </div>

@endsection
@section('custom-script')

@endsection
