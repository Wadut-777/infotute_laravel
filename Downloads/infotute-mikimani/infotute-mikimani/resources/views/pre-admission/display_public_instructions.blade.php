@extends('layouts.UI.master')
@section('title')
    Pre-Admission Instructions
@endsection
@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ URL::asset('/static1/css/mobile_verification.css')}}">
    <style>
        .form-group input[type=file] {
            opacity: 1;
            position: relative;
        }
    </style>
@endsection
@section('main-content')
    <div class="content-area">
        <div class="container-fluid">
            <div class="page-header">
                <h4 class="page-title">INSTRUCTIONS FOR FILLING ONLINE APPLICATION</h4>
            </div>
            <div class="card">
                <div class="card-header"><b>{{$form_details->form_name}}</b></div>
                <div class="card-body">
                    {!! $form_details->terms !!}
                    <table>
                        <tr>
                            <td class="td6">
                                <p style="text-align:justify;color:#ff0000;font-size:13px;"><strong>PLEASE REFER ADVERTISEMENT AND ENSURE YOUR ELIGIBILITY FOR THE POST YOU ARE GOING TO APPLY.</strong></p>

                                <p style="text-align:justify;font-size:13px;">
                                    <input type="checkbox" id="checkboxForInstructions" name="checkboxForInstructions"/>
                                    <strong><i>I Agree that I have read and understood clearly all the above instructions and eligibility conditions including advertisement for the Post I am applying and agree to abide by all conditions during the process of recruitment.</i></strong></p>
                                @if(\Carbon\Carbon::now()->between(Carbon\Carbon::parse($form_details->start_date),Carbon\Carbon::parse($form_details->lastt_date)))
                                    <p style="text-align:center;"><a onclick="fnCheckIAgree();" style="font-size:16px;font-weight:bold;color:#ffffff;background-color:#357CD4;padding:7px 90px;text-decoration:none;border-radius:5px;">START</a></p>
                                @else
                                    <p style="text-align:center;"><span style="font-size:16px;font-weight:bold;color:#ffffff;background-color:#357CD4;padding:7px 90px;text-decoration:none;border-radius:5px;">NOT ACTIVATED</span></p>
                                @endif
                            </td>
                        </tr>
                        <!--                        <tr>
                                                    <td class="td6">
                                                        <p style="text-align:center;"><a href="#nogo" onclick="fnLoginForRegistered();" style="font-size:16px;font-weight:bold;color:#ffffff;background-color:#357CD4;padding:7px 40px;text-decoration:none;border-radius:5px;">ALREADY REGISTERED CANDIDATES - CLICK HERE TO LOGIN</a></p>
                                                    </td>
                                                </tr>-->
                    </table>
                </div>
                </div>
            </div>
        </div>

    <!--    otp modal-->
    <div class="modal fade" id="otpModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{route('submit-otp')}}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Mobile No. Validation</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="mobile">Mobile</label>
                            <span class="phone1">
                            <input type="text" id="No1" class="form-control onlyNumeric" data-limit="10" name="mobile" value="" required>

                        {{--                    @if($my_field_id_check)--}}
                        <div class="row" style="padding-top: 5px;">
                            <div class="col-3">
                                <a class="btn btn-primary otpCss" onclick="otpButton(1);" style="font-size: 8px;padding: 1px 6px;color: white">Send OTP</a>
                            </div>
                            <div class="col-6">
                                <input class="form-control onlyNumeric" data-limit="4" id="otp1" name="otp[1]" placeholder="enter OTP" style="height: 24px;width: 100%;font-size: 11px">
                                <span class="otpinputResult1"></span>
                            </div>
                            <div class="col-3">
                                <a class="btn btn-primary otpCss" onclick="verifyOtpButton(1);" style="font-size: 8px;padding: 1px 6px;color: white">Verify</a>
                            </div>
                        </div>
                        {{--                    @endif--}}
                        </span>
                            <span class="otpinput1" style="font-weight: bold;color: #00ff00"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button hidden type="submit" class="btn btn-primary btnSubmit">Submit</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <input type="hidden" name="fid" value="{{Hashids::encode($form_details->id)}}">
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('custom-script')
    <script  src="{{ URL::asset('/static1/js/mobile_verification.js')}}"></script>
    <script type="text/javascript">
        function fnCheckIAgree(){
            if (document.getElementById("checkboxForInstructions").checked == false) {
                alert("Please accept the Terms and Conditions.");
                return false;
            }
            else
            {
                $('#otpModal').modal('toggle')
            }
        }
    </script>
@endsection
