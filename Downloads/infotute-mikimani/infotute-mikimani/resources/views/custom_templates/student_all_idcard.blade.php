<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <link href="{{URL::asset('new_UI/bootstrap-5/css/bootstrap.min.css')}}" rel="stylesheet"/>
    {{--<style>
        @page {
            size:  {{$retrieveTemplate->width}} {{$retrieveTemplate->height}};
            margin: 100px;
        }
        .chapter {
            break-before: page;
        }
    </style>--}}
</head>
<body>
<div class="container-fluid">
@php
    $domain =   $_SERVER['REQUEST_SCHEME']."://".$_SERVER['SERVER_NAME']."/api/";
@endphp
<div  class="row">
    @foreach($students as $key=>$sinStd)

                @php
                    $url1    =   \App\Services\Admin::adminDetails();
                    $url    =   $url1->template_domain;
                    /*$url    =   \App\Services\Template::customTemplateUrl();*/
                    $type   =   "student";
                    $user_id    =   Hashids::encode($sinStd['id']);
                    $setUrl     =   $url."?type=$type&tempid=$temp_id&user_id=$user_id";


                    $url    =   \App\Services\MyHelper::templateResult($temp_id,'image','student',$user_id)
                @endphp
                @if($url<>null)

                    <div  class=" chapter">
                    <img src="{{$url}}" height="{{$retrieveTemplate->height}}" width="{{$retrieveTemplate->width}}" style="margin: 100px;">
                    </div>

                @else
                    @php $url =    route('template-get');
                                                                    $width  =   $retrieveTemplate->width  ;
                                                                    $height  =   $retrieveTemplate->height;
                                                                    $combine    =   "?url=".$domain."&temp_type=student&temp_id=$temp_id&user_id=$user_id&width=$width&height=$height"
                                                                    /*$combine    =   $url.+"&temp_type=student&temp_id=$temp_id&user_id=$user_id"*/

                    @endphp

                @endif
    @endforeach
</div>
</div>
</body>
</html>
