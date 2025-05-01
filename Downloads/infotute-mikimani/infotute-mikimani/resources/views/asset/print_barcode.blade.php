<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Print Barcode</title>
    @include('layouts.UI.head')

    <style>
        @page {
            size: 70mm 35mm;
            margin: 2px;
            /*margin-right: 1px;
            margin-left: 1px;
            margin-top: 1px;
            margin-bottom: 1px;*/
        }
        .chapter {
            break-before: page;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        @foreach($assetCopies as $sinCopy)
            <div class="col-12 chapter" style="text-align: center;/*height: 43mm;width: 105mm*/;margin-top: 3%">
                {{--<div class="col-md-12" style="margin-left: 1%;;margin-right:1%;text-align: center">--}}
                <div class="col-md-12 col-sm-12 col-xs-12" style="text-align: center;height: 43mm;width: 96mm">
                    <div class="">
                        <div class="col-md-12 col-sm-6 col-xs-12 col-12" style="padding-top: 2%;margin-bottom: 2%">
                            <img style="width: 100%;" src="data:image/png;base64,{{\Milon\Barcode\DNS1D::getBarcodePNG(strval($sinCopy->copy_unique_id), 'C39')}}" alt="barcode" />
                        </div>
                        <div class="row" style="border:solid;border-width: thin">
                            <div class="col-md-12 col-sm-12 col-xs-12 col-12" style="padding: 1%;background-color: #000000">
                                <span style="font-weight: bolder;font-size: large;color: #ffffff" class="shortDisplay" data-limit="38">{{Session::get('acc_school')->inst_name}}</span>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6 col-6 outer" id="outer" style="border-top:solid;border-width: thin;padding: 1%">
                                <span style="font-weight: bolder;font-size: 12px;color: black" class="shortDisplay" data-limit="23">{{$sinCopy->title}}</span>
                            </div>

                            <div class="col-md-6 col-sm-6 col-xs-6 col-6" style="border-top:solid;border-width: thin;color: black/*padding: 1%*/">
                                <i class="fa fa-inr" style="font-size: 1em" aria-hidden="true"><span style="font-weight: bolder;font-size: 1em;color: black"> {{$sinCopy->price}}</span></i>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6 col-6" style="border-top:solid;border-left: solid;border-width: thin;/*padding: 1%*/;background-color: #000000">
                                <span style="font-weight: bolder;font-size: 1em;color: #ffffff">{{$sinCopy->copy_unique_id}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       @endforeach
    </div>
</div>
</body>
@include('layouts_new.script')
<script>
    function resize_to_fit() {
        let count =  $('div.outer span').text().length;
        console.log(count);
        if(count>22){
            //$('div.outer span').css("fontSize", 10);
        }
    }
    $(function () {
        resize_to_fit();

        window.print();
    })
</script>
</html>






