import 'dart:io';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/intro/privacyScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';

class GetStartedScreen extends StatefulWidget {
  const GetStartedScreen({Key? key}) : super(key: key);

  @override
  State<GetStartedScreen> createState() => _GetStartedScreenState();
}

class _GetStartedScreenState extends State<GetStartedScreen> {
  @override
  Widget build(BuildContext context) {
    DateTime? _lastTappedTime;
    int _selectedIndex = 2;
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final bottomBarHeight = MediaQuery.of(context).padding.bottom;

    SystemChrome.setSystemUIOverlayStyle(
      const SystemUiOverlayStyle(
          statusBarColor: Color(0xff3208A6),
          statusBarBrightness: Brightness.dark),
    );
    return WillPopScope(
      onWillPop: () async {
        if (_selectedIndex == 2) {
          final currentTime = DateTime.now();
          if (_lastTappedTime != null &&
              currentTime.difference(_lastTappedTime!) <=
                  const Duration(seconds: 1)) {
            Fluttertoast.showToast(
              msg: 'Tap again to exit',
              toastLength: Toast.LENGTH_SHORT,
              gravity: ToastGravity.BOTTOM,
              backgroundColor: Colors.black54,
              textColor: Colors.white,
            );
            if (Platform.isAndroid) {
              SystemNavigator.pop();
            } else if (Platform.isIOS) {
              exit(0);
            }
          }
          _lastTappedTime = currentTime;
        } else {
          setState(() {
            _selectedIndex = 2;
          });
        }
        return false;
      },
      child: Container(
        height: double.infinity,
        width: double.infinity,
        decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.backGroundImage),
              fit: BoxFit.cover),
        ),
        child: Scaffold(
          backgroundColor: Colors.transparent,
          extendBody: false,
          body: Center(
            child: Padding(
              padding: EdgeInsets.fromLTRB(
                  30, statusBarHeight + 15, 30, bottomBarHeight + 10),
              child: SingleChildScrollView(
                child: Column(
                  // mainAxisAlignment: MainAxisAlignment.center,
                  crossAxisAlignment: CrossAxisAlignment.center,
                  children: [
                    Image.asset(
                      ImageConstant.welcomeHeader,
                      fit: BoxFit.cover,
                      height: 50,
                    ),
                    const SizedBox(
                      height: 20,
                    ),
                    Image.asset(
                      ImageConstant.welcomeImage,
                      fit: BoxFit.cover,
                    ),
                    const SizedBox(
                      height: 30,
                    ),
                    const Text(
                      "Welcome to Infotute",
                      style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 15,
                    ),
                    const Text(
                      "We are excited to welcome you on board with Infotute and invite all to explore on this journey with various interactive features. Infotute on the go shares real-time activites that is happening with your institue through out the year; so that you are always moving together and building future of your children along with your institue",
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w400,
                        color: Color(0xff474C4E),
                      ),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(
                      height: 20,
                    ),
                    // Spacer(),
                    /* InkWell(
                      onTap: () {
                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) => const PrivacyScreen()));
                      },
                      child: Container(
                        height: 60,
                        width: 180,
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(40),
                          color: const Color(0xffF6B324),
                        ),
                        child: const Center(
                          child: Text(
                            "Get Started",
                            style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w700,
                                color: Colors.black),
                          ),
                        ),
                      ),
                    ),*/
                  ],
                ),
              ),
            ),
          ),
          bottomNavigationBar: Container(
            height: 80,
            color: Colors.transparent,
            padding: const EdgeInsets.fromLTRB(120, 0, 120, 40),
            child: InkWell(
              onTap: () {
                Navigator.push(context,
                    CustomRoute(builder: (context) => const PrivacyScreen()));
              },
              child: Container(
                height: 32,
                width: 130,
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(16),
                  color: ColorConstant.btnColor,
                ),
                child: const Center(
                  child: Text(
                    "Get Started",
                    style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.w700,
                        color: Colors.black),
                  ),
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }
}
