import 'dart:async';
import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/changePassword/changePasswordScreen.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/codeField.dart';
import '../../constant/color/colorConstant.dart';
import '../../constant/images/imageConstant.dart';
import '../../constant/route/customRoute.dart';
import '../../constant/service_constant.dart';
import '../../constant/toast.dart';
import '../../models/OrganizationSettingResponse.dart';
import '../../provider/changePasswordProvider.dart';

class OTPScreen extends StatefulWidget {
  const OTPScreen({super.key, required this.mobileNo});

  final mobileNo;

  @override
  State<OTPScreen> createState() => _OTPScreenState();
}

class _OTPScreenState extends State<OTPScreen> {
  late FToast fToast;
  final TextEditingController _first = TextEditingController();
  final TextEditingController _second = TextEditingController();
  final TextEditingController _third = TextEditingController();
  final TextEditingController _fourth = TextEditingController();
  bool isLoaded = false;
  bool isResend = true;

  //Timer relates vars
  int _minutesRemaining = 1;
  int _secondsRemaining = 00;
  bool _isTimerRunning = false;
  late Timer _timer;

  void startTimer() {
    setState(() {
      _isTimerRunning = true;
    });
    _timer = Timer.periodic(Duration(seconds: 1), (timer) {
      setState(() {
        if (_minutesRemaining == 0 && _secondsRemaining == 0) {
          _isTimerRunning = false;
          _timer.cancel();
        } else if (_secondsRemaining == 0) {
          _minutesRemaining--;
          _secondsRemaining = 59;
        } else {
          _secondsRemaining--;
        }
      });
    });
  }

  @override
  void dispose() {
    _timer.cancel();
    super.dispose();
  }

  @override
  void initState() {
    super.initState();
    fToast = FToast();
    fToast.init(context);
    startTimer();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final bottomBarHeight = MediaQuery.of(context).padding.bottom;

    return Scaffold(
      backgroundColor: Colors.transparent,
      body: Stack(
        // fit: StackFit.loose,
        clipBehavior: Clip.none,
        children: [
          Column(
            children: [
              Image.asset(
                ImageConstant.otp_view,
                fit: BoxFit.cover,
              ),
              Expanded(
                  child: Image.asset(
                ImageConstant.backGroundImage,
                fit: BoxFit.cover,
                width: double.infinity,
              )),
            ],
          ),
          Positioned(
            top: statusBarHeight + 20,
            left: 20,
            child: InkWell(
              onTap: () {
                Navigator.pop(context);
              },
              child: Container(
                height: 30,
                width: 30,
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(15),
                  color: Colors.white,
                ),
                child: const Center(
                  child: Icon(
                    Icons.arrow_back,
                    color: Colors.black87,
                  ),
                ),
              ),
            ),
          ),
          Positioned(
            top: statusBarHeight + 20,
            left: 0.0,
            right: 0.0,
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  const Text(
                    "OTP Screen",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w600,
                        fontSize: 17),
                  ),
                  const SizedBox(
                    height: 130,
                  ),
                  Material(
                    elevation: 2,
                    borderRadius: BorderRadius.circular(20),
                    // color: Colors.black12,
                    shadowColor: Colors.black54,
                    child: Container(
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(20),
                        color: Colors.white,
                      ),
                      padding: const EdgeInsets.fromLTRB(30, 30, 30, 15),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Enter you 4 digit OTP code",
                            style: TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.w700,
                                color: Colors.black),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          const Text(
                            "Don't share it with any other",
                            style: TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.w400,
                                color: Colors.black),
                          ),
                          const SizedBox(
                            height: 25,
                          ),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                            crossAxisAlignment: CrossAxisAlignment.center,
                            mainAxisSize: MainAxisSize.min,
                            children: <Widget>[
                              const SizedBox(
                                width: 15,
                              ),
                              CodeField(_first, true),
                              const SizedBox(
                                width: 15,
                              ),
                              CodeField(_second, false),
                              const SizedBox(
                                width: 15,
                              ),
                              CodeField(_third, false),
                              const SizedBox(
                                width: 15,
                              ),
                              CodeField(_fourth, false),
                            ],
                          ),
                          const SizedBox(
                            height: 25,
                          ),
                          isResend ? Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              const Text(
                                "Didn't receive OTP? ",
                                style: TextStyle(fontSize: 15),
                              ),
                              _isTimerRunning
                                  ? Text(
                                      "$_minutesRemaining:${_secondsRemaining < 10 ? '0' : ''}$_secondsRemaining",style: const TextStyle(color: Colors.blueAccent),)
                                  : InkWell(
                                      onTap: () async{
                                        SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
                                        OrganizationSettingResponse organizationSettingResponse = OrganizationSettingResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.organizationSettings)!));

                                        await context.read<ChangePasswordProvider>().forgotPassword(
                                            fToast,
                                            context,
                                            organizationSettingResponse.inst_webapplication.toString(),
                                            widget.mobileNo).then((value){
                                              if(value){
                                                setState(() {
                                                  isResend = false;
                                                });
                                              }
                                        });
                                      },
                                      child: const Text("Resend OTP",style: TextStyle(color: Colors.red),),
                                    ),
                            ],
                          ) : Container()
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(
                    height: 60,
                  ),
                  InkWell(
                    onTap: () {
                      setState(() {
                        isLoaded = true;
                      });
                      if (_first.text.isNotEmpty &&
                          _second.text.isNotEmpty &&
                          _third.text.isNotEmpty &&
                          _fourth.text.isNotEmpty) {
                        String getCode = _first.text +
                            _second.text +
                            _third.text +
                            _fourth.text;

                        context
                            .read<ChangePasswordProvider>()
                            .otpVerify(
                                fToast, context, widget.mobileNo, getCode)
                            .then((value) {
                          setState(() {
                            isLoaded = false;
                          });
                        });
                      } else {
                        setState(() {
                          isLoaded = false;
                        });
                        ToastUtils.showToast("Please Enter OTP Code", fToast);
                      }
                    },
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      child: Container(
                        height: 50,
                        decoration: BoxDecoration(
                          color: ColorConstant.btnColor,
                          borderRadius: BorderRadius.circular(25),
                        ),
                        child: Center(
                          child: isLoaded
                              ? const CircularProgressIndicator()
                              : const Text(
                                  "Submit",
                                  style: TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.w700,
                                      color: Colors.black),
                                ),
                        ),
                      ),
                    ),
                  ),
                  SizedBox(
                    height: bottomBarHeight,
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
