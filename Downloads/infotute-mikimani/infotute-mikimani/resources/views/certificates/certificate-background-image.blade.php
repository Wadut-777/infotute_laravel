{{-- Created and Maintain by Abinash Talukdar --}}
@extends('layouts.master1')
@section('title')
    Certificate
@endsection

@section('main-content')

    <div class="">
        @include('layouts.messages')

        <div class="card" style="margin-top: 1%">
            <div class="card-body">
                <form action="{{route('save-background-image')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="email">Background Image :</label>
                        <input type="file" name="certificate_background_image" class="form-control">
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>All Background Images</h3>
            </div>
            <div class="card-body">
                <div class="row" style="margin-top: 1%">

                    @foreach($allBackgroundImages as $singleImage)
                        <div class="col-md-3">
                            <div class="card" style="width: 100%;">
                                <div class="card-body">
                                    <img class="card-img-top" src="{{ URL::asset('/storage/Templates/Certificate_border/'.$singleImage->background_image_name) }}" alt="Card image cap" width="200" height="200">
                                    <div align="center" style="margin-top: 1%">
                                        <a class="btn btn-primary image-url" onclick="myFunction({{$singleImage->id}})" style="color: white">Save url to clipboard</a>
                                    </div>

                                    {{--<span class="image_url{{$singleImage->id}}">{{ URL::asset('/storage/Templates/Images/'.$singleImage->image_name) }}</span>--}}


                                    <input type="text" id="image_url{{$singleImage->id}}" value="{{ URL::asset('/storage/Templates/Certificate_border/'.$singleImage->background_image_name) }}" style="opacity: 0">


                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

    </div>

@endsection
@section('custom-script')
    <script>
        function myFunction(url) {
            let copyText = document.getElementById('image_url'+url);
            /* Select the text field */
            copyText.select();
            /* Copy the text inside the text field */
            document.execCommand("copy");
            /* Alert the copied text */
            alert("URL Copied to clipboard");
        }

        $(document).ready(function () {



        });
    </script>
@endsection
