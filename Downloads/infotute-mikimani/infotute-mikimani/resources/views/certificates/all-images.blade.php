{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts.master1')
@section('title')
    All Images
@endsection

@section('main-content')
    <div class="">
        <div class="row" style="margin-top: 1%">
            @foreach($allTemplateImages as $singleImage)
                <div class="col-md-3 col-sm-3">
                    <div class="card" style="width: 100%;">
                        <div class="card-body">
                            <img class="card-img-top" src="{{ URL::asset('/storage/Templates/Images/'.$singleImage->image_name) }}" alt="Card image cap" width="200" height="200">
                            <div align="center" style="margin-top: 1%">
                                <a class="btn btn-primary image-url" onclick="myFunction({{$singleImage->id}})" style="color: white">Save url to clipboard</a>
                            </div>
                                <input type="text" id="image_url{{$singleImage->id}}" value="{{ URL::asset('/storage/Templates/Images/'.$singleImage->image_name) }}" style="opacity: 0">
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
        {{--<input type="text" value="Hello World 11" id="myInput">
        <button onclick="myFunction()">Copy text</button>--}}


    </div>

@endsection
@section('custom-script')

    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/1.7.1/clipboard.min.js"></script>--}}
    <script  src="{{ URL::asset('/static1/js/clipboard.js')}}"></script>

    <script>

        function myFunction(url) {
            var copyText = document.getElementById('image_url'+url);
            /* Select the text field */
            copyText.select();
            /* Copy the text inside the text field */
            document.execCommand("copy");
            /* Alert the copied text */
            alert("URL Copied to clipboard");
        }

        $(document).ready(function(){

            //var clipboard = new ClipboardJS('.btn');

            /*$('.image-url').click(function(){

            });*/

        });
    </script>

@endsection