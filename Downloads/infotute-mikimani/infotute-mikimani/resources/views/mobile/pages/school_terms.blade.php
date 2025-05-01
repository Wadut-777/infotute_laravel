@extends('mobile.mobile-layouts.login_master')
@section('mobile-login-main-body')

    <style>
        button {
            margin: 0;
            font-family: inherit;
            font-size: inherit;
            line-height: inherit;
            background: inherit;
            border: none;
            float: right;
        }
        .terms
        {
            text-align: center;
            padding-top: 15px;
        }
        .page-content-wrapper {
            position: relative;
            z-index: 1;
            margin-top: 0!important;
            margin-bottom: 0!important;
        }
    </style>

    <div class="page-content-wrapper py-3">
        <div class="container-fluid">
            <div class="card" style="border-radius: 2%">
                <div class="card-body">
                    <div class="card-content">
                        <p style="font-size: 18px;color: black">School Terms</p>
                        <p style="font-size: 20px;color: black">ACCEPTABLE USE POLICY : </p>
                        <ul class="list-unstyled">
                            <li>1.1 The application should be used for Educational information / working purpose only.</li>
                            <li>1.2 When using the Application, the user is required to follow our acceptable use policy outlined in this Section
                                <ol>
                                    <li>1. We work closely with law enforcement and we report any inappropriate content that may infringe applicable laws.</li>
                                </ol>
                            </li>
                            <li>1.3.  The user is not permitted to use Application in any manner that substitutes or contributes to the following activities (the list is representative and not exhaustive):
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
                                </ul></li>
                            <li>1.4.Reporting inappropriate content. If the user has grounds to think that some of the content available on this Educational App is inappropriate, infringes these Terms, applicable laws, or user’s or third party’s right to privacy, the user is requested to contact us immediately at mail2apexaspire@gmail.com. If any content is reported as inappropriate, we will immediately delete the content from Educational App and investigate the conduct of the reported user.</li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--    <div class="login-wrapper d-flex align-items-center justify-content-center">--}}
    {{--        <div class="container">--}}
    {{--            <div class="row justify-content-center">--}}
    {{--                <div class="col-12 col-sm-9 col-md-7 col-lg-6 col-xl-5">--}}
    {{--                    <div class="text-center px-4">--}}
    {{--                        --}}
    {{--                    <div class="register-form mt-4 px-4">--}}

    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </div>--}}
@endsection
