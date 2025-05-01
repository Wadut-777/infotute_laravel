<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Document</title>
    <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>
</head>
<body>
<div class="content-area">
    <div class="container-fluid">
        {{--<div align="right">
            <button id="btn" class="btn btn-sm" style="background-color: green; color: white;  margin-top: 2%; margin-right: 3%">Print</button>
        </div>--}}

            <div class="pages pages-2" style="">
                @foreach($sections as $section)
                    {!!  $section   !!}
                @endforeach
            </div>

    </div>
</div>

</body>
</html>
