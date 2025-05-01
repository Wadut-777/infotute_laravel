// ignore_for_file: prefer_const_constructors

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/intro/getStartedScreen.dart';
import 'package:infotute_app/Ui/intro/institudeCodeScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';

class PrivacyScreen extends StatefulWidget {
  const PrivacyScreen({Key? key}) : super(key: key);

  @override
  State<PrivacyScreen> createState() => _PrivacyScreenState();
}

class _PrivacyScreenState extends State<PrivacyScreen> {
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final screenHeight = MediaQuery.of(context).size.height;
    final availableHeight = screenHeight - statusBarHeight - 300;

    return Container(
      height: double.infinity,
      width: double.infinity,
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.backGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(20, statusBarHeight + 20, 20, 20),
          child: Stack(
            // alignment: Alignment.topLeft,
            children: [
              Column(
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  SizedBox(
                      height: 100,
                      child: Image.asset(
                        ImageConstant.privacyPolicy,
                        fit: BoxFit.cover,
                      )),
                  const Text(
                    "Data & Privacy",
                    style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.w500,
                        color: Color(0xff0B56A2)),
                  ),
                  const SizedBox(
                    height: 15,
                  ),
                  SizedBox(
                    height: availableHeight,
                    child: const Scrollbar(
                      trackVisibility: true,
                      child: SingleChildScrollView(
                        scrollDirection: Axis.vertical,
                        child: Text(
                          """         In order to use our application, you agree to provide correct, up-to date and precise information during registration of our application services, where ever necessary and need to update / correct if any changes in information details occurs. If any user furnishes untrue or incorrect information, Infotute will suspect such information to be untrue and accordingly will terminate the account with immediate effect until correct or appropriate information with proper validation from concerned authority has been provided to the allocated manager of the company associated with that institution. No user should upload any content that are harmful to the sentiments of any society, religion or community or abusive, child pornography, invasive to another privacy or otherwise objectionable. abide by the rules and regulations as stated in information Technology Act,2002 of Government of India. Infotute is completely a solution-based information platform, where Institutional admin are the sole authorised person responsible for usability of the application and users associated with that institution. The content, material or information shared through this application "Infotute" is the sole responsibility of the institution. We (members/partners/employees) associated with Infotute doesn't hold responsibility for any information, content, message shared by the respective institution using the application""",
                          style: TextStyle(
                            fontWeight: FontWeight.w400,
                            fontSize: 15,
                          ),
                          textAlign: TextAlign.justify,
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(
                    height: 20,
                  ),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 8.0),
                    child: InkWell(
                      onTap: () {
                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) => InstituteCodeScreen(
                                      isShow: false,
                                    )));
                      },
                      child: Container(
                        height: 50,
                        // width: 100,
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(40),
                          color: ColorConstant.btnColor,
                        ),
                        child: const Center(
                          child: Text(
                            "Agree & Continue",
                            style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w700,
                                color: Colors.black),
                          ),
                        ),
                      ),
                    ),
                  ),
                  const SizedBox(
                    height: 20,
                  ),
                  const Text(
                    "Powered by Infotute",
                    style: TextStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.w500,
                        color: Color(0xff0B56A2)),
                  )
                ],
              ),
              Positioned(
                top: 0,
                child: InkWell(
                  onTap: () {
                    Navigator.of(context).pushAndRemoveUntil(
                        CustomRoute(builder: (context) => GetStartedScreen()),
                        (route) => false);
                    // Navigator.push(context,
                    //     CustomRoute(builder: (context) => GetStartedScreen()));
                    // Navigator.of(context).pop(true);
                  },
                  child: Container(
                    height: 30,
                    width: 30,
                    decoration: BoxDecoration(
                      // borderRadius: BorderRadius.circular(20),
                      image: DecorationImage(
                        image: AssetImage(ImageConstant.back_blue),
                      ),

                      // color: const Color(0xff0B56A2),
                    ),
                    /*child: const Center(
                      child: Icon(Icons.arrow_back,color: Colors.white,),
                    ),*/
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
