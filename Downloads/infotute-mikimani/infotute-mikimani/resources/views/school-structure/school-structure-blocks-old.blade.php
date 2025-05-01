@extends('layouts.master1')
@section('title')
    School Structure
@endsection
@section('custom-style')
@endsection
@section('main-content')
    <div class="container">
        @include('layouts.messages')
        <div class="alert alert-success alert-dismissible" id="message" hidden>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <span id="messageDetail"></span>
        </div>
        <div class="row" style="margin-top: 1%">
            @foreach($allBlocks as $block)
                <div class="col-md-3 col-sm-3">
                    <div class="card" style="z-index: 1;">
                        <div class="card-header">
                            <a href="{{route('school-structure-ui',[$block->id])}}">
                                {{$block->block_name}}
                            </a>
                        </div>
                        <div class="card-body">
                            <p>
                                <span>Total classes : 999</span>
                            </p>
                            <p>
                                <span>Ongoing classes : 999</span>
                            </p>
                            <p>
                                <span>Empty classes : 999</span>
                            </p>
                            <p align="right">
                                <a href="{{route('school-structure-ui',[$block->id])}}">...more</a>
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection

@section('custom-script')
    <script>

    </script>
@endsection
