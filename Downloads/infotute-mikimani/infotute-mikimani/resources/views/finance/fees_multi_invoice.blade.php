<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Fees Invoice</title>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">--}}
    @include('layouts.UI.head')
    {{--@include('layouts.UI.bootstrap_min_css')--}}
    <style>
        .table td
        {
            padding: 0!important;
        }
    </style>
</head>
<body>

@include('finance.multi_invoice_content')
</body>

<script>
    $(function () {
        window.print();
    })
    // $('.print-window').(function() {
    //     $('.print-window').hide();
    //     window.print();
    // })
</script>
</html>






