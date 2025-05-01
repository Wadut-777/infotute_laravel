// ignore_for_file: use_build_context_synchronously, prefer_const_constructors

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/intro/privacyScreen.dart';
import 'package:infotute_app/constant/codeField.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/network/networkAvailablity.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/provider/codeProvider.dart';
import 'package:provider/provider.dart';

class InstituteCodeScreen extends StatefulWidget {
  InstituteCodeScreen({required this.isShow});
  bool isShow;

  @override
  State<InstituteCodeScreen> createState() => _InstituteCodeScreenState();
}

class _InstituteCodeScreenState extends State<InstituteCodeScreen> {
  late FToast fToast;
  final TextEditingController _first = TextEditingController();
  final TextEditingController _second = TextEditingController();
  final TextEditingController _third = TextEditingController();
  final TextEditingController _fourth = TextEditingController();
  String getCode = '';

  @override
  void initState() {
    super.initState();
    fToast = FToast();
    fToast.init(context);
  }

  Future<void> checkNetwork(String code) async {
    isNetworkAvail = await isNetworkAvailable(false) == 0;
    // isNetworkAvail =  true;
    // if (isNetworkAvail) {
      context.read<CodeProvider>().getCode(context, fToast, code);
    // } else {
    //   setState(
    //     () {
    //       isNetworkAvail = false;
    //     },
    //   );
    // }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final bottomBarHeight = MediaQuery.of(context).padding.bottom;
    var provider = context.watch<CodeProvider>();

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
                if (widget.isShow) {
                } else {
                  Navigator.push(context,
                      CustomRoute(builder: (context) => PrivacyScreen()));
                  // Navigator.of(context).pop(true);
                }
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
                    "Institute Code",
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
                            "Enter you 4 digit Institute code",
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
                          const Text(
                            "For institute code please contact institute administration.",
                            style: TextStyle(fontWeight: FontWeight.w400, color: Color(0xff0086C8)),
                          )
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(
                    height: 100,
                  ),
                  InkWell(
                    onTap: () {
                      if (_first.text.isNotEmpty &&
                          _second.text.isNotEmpty &&
                          _third.text.isNotEmpty &&
                          _fourth.text.isNotEmpty) {
                        getCode = _first.text +
                            _second.text +
                            _third.text +
                            _fourth.text;
                        checkNetwork(getCode);

                        // _first.text = "";
                        // _second.text = "";
                        // _third.text = "";
                        // _fourth.text = "";

                        // Navigator.push(context, CustomRoute(builder: (context)=>LoginScreen()));
                      } else {
                        ToastUtils.showToast(
                            "Please Enter Institute Code", fToast);
                      }
                      // Navigator.push(context, CustomRoute(builder: (context)=>LoginScreen()));
                    },
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      child: Container(
                        height: 50,
                        decoration: BoxDecoration(
                          color: ColorConstant.btnColor,
                          borderRadius: BorderRadius.circular(25),
                        ),
                        child: const Center(
                          child: Text(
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
