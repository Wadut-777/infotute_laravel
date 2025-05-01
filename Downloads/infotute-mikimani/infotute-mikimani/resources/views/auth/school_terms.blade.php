<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        School Terms
    </title>

    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/bootstrap4.css')}}">
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/fontawesome.min.css')}}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/multiple-select/1.2.2/multiple-select.min.css">
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static/css/jqueryUI.css')}}">

    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/gh/dmuy/MDTimePicker/mdtimepicker.css">

    <link rel="stylesheet" href="https://jqueryvalidation.org/files/demo/site-demos.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />

    <style>
        body,html{
            width: 100%;
            height: 100%;
            background-color: #f8f9fa;
        }
        .user-authentication {
            display: flex;
            justify-content: center;
            /*align-items: center;*/
            /*width: 100%;*/
            /*height: 100vh;*/
            background: linear-gradient(-135deg,#c850c0,#4158d0);
            /*background: url("static1/images/background2.jpg") no-repeat center;*/
            /*background-size: cover;*/
        }
        .user-authentication .card {
            position: relative;
            width: 100%;
            border-radius: 10px;
            /*margin-left: 100px;*/

        }

        input {
            outline: none;
            border: none;
        }
        button, input {
            overflow: visible;
        }

        input {
            outline: none;
            border: none;
        }
        button, input {
            overflow: visible;
        }
        button, input, optgroup, select, textarea {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
        }

        [role=button], a, area, button, input, label, select, summary, textarea {
            -ms-touch-action: manipulation;
            touch-action: manipulation;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


    </style>
</head>
<body>

<div class="user-authentication">
    <div class="col-10">
        <div class="row">
            <h4 style="color: white">{{$subject}}</h4>
            <div class="card">
                <div class="row" style="margin: 30px 80px;">
                    {!! html_entity_decode($myvalue)   !!}
                </div>
                {{--<div class="row" style="margin: 30px 80px;">
                    <p style="font-size: 18px;color: black">School Terms</p>
                    <p style="font-size: 20px;color: black">ACCEPTABLE USE POLICY : </p>
                    <ol>
                        <li>The application should be used for Educational information / working purpose only.</li>
                        <li>When using the Application, the user is required to follow our acceptable use policy outlined in this Section
                            <ol>
                                <li>We work closely with law enforcement and we report any inappropriate content that may infringe applicable laws.</li>
                            </ol>
                        </li>
                        <li>
                            The user is not permitted to use Application in any manner that substitutes or contributes to the following activities (the list is representative and not exhaustive):
                            <ul>
                                <li>Any unlawful activity, including violation of any laws, statutes, ordinances, or regulations;</li>
                                <li>Fraud;</li>
                                <li>Provision of false, inaccurate, or misleading information;</li>
                                <li>Dissemination of information about the acts, including pranks and challenges, that may result in injuries and physical harm;    </li>
                                <li>Posting of the Records that depict or incite others to commit acts of violence;</li>
                                <li>Provision of the Records that depict children or may cause emotional distress to children;</li>
                                <li>Gambling, including contests, lotteries, games of chance, bidding fee auctions, sports forecasting or odds making, Internet gaming, fantasy sports leagues with cash prizes, and sweepstakes;</li>
                                <li>Spreading of malware (e.g., viruses, worms, Trojan horses), spam, and other illegal messaging;</li>
                                <li>Spreading ethnically, racially, or otherwise objectionable information;</li>
                                <li>Spreading religious or cultural intolerance;</li>
                                <li>Sexually explicit, libellous, harassing, defamatory, abusive, profane, vulgar, threatening, hateful, obscene behaviour and terrorism-related content;</li>
                                <li>Advertising or encouraging the use of tobacco, alcohol, and any illegal substances;</li>
                                <li>Copying, distributing, renting, reselling, modifying, compromising, damaging, disabling, impairing, and overburdening this application;</li>
                                <li>Interfering with or abusing other users of this Application;</li>
                                <li>Using bots, scripts, and other automated methods; and</li>
                                <li>Collecting and disclosing any information about other users of this Application.</li>
                            </ul>
                        </li>
                        <li>Reporting inappropriate content. If the user has grounds to think that some of the content available on this Educational App is inappropriate, infringes these Terms, applicable laws, or user’s or third party’s right to privacy, the user is requested to contact us immediately at mail2apexaspire@gmail.com. If any content is reported as inappropriate, we will immediately delete the content from Educational App and investigate the conduct of the reported user.</li>
                    </ol>
                </div>--}}
            </div>
        </div>
    </div>
</div>
<div class="user_options-container">

</div>


<script  src="{{ URL::asset('/static/js/jquery.js')}}"></script>
<script  src="{{ URL::asset('/static/js/jquery-ui.js')}}"></script>

<script  src="{{ URL::asset('/static/js/popper.js')}}"></script>
<script  src="{{ URL::asset('/static/js/bootstrap4.js')}}"></script>

<script  src="{{ URL::asset('/static/js/comboTreePlugin.js')}}"></script>
<script  src="{{ URL::asset('/static/js/icontains.js')}}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/multiple-select/1.2.2/multiple-select.min.js"></script>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>


</body>
</html>





