@extends('layouts.master1')

@section('title')
    Export
@endsection

@section('custom-style')
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">--}}
    <style>
        .field-name-disabled {
            border              :   none;
            padding-left        :   7px;
            background-color    :   white;
        }
        td {
            cursor              :   pointer;
        }
        span{
            cursor              :   pointer;
        }
    </style>
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        {{--<template>--}}
            <div id="idDivBlock">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <span>Export Data</span>
                            </div>
                            <div class="col-md-6" align="right">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" ><a
                                                href="{{route('pre-admission-export')}}">Pre Admission</a></span></div>
                            </div>
                            <div class="col-md-3">
                                <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" ><a
                                                href="{{route('student-export')}}">Student</a></span></div>
                            </div>
                            <div class="col-md-3">
                                <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" ><a
                                                href="{{route('teacher-export')}}">Teacher</a></span></div>
                            </div>
                            <div class="col-md-3">
                                <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" ><a
                                                href="{{route('staff-export')}}">Staff</a></span></div>
                            </div>
                            <div class="col-md-3">
                                <div class="card-body" style="margin-top: 1%"><span style="cursor: pointer" >Library</span></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        {{--</template>--}}

    </div>
@endsection

@section('custom-script')
    <script>
        $(function () {
            let idDiv = new Vue({
                el : '#idDivBlock',
                components:{
                },
                data () {
                    return {
                    }
                },
                methods: {
                },
                mounted(){
                }
            });
        });
    </script>
@endsection
