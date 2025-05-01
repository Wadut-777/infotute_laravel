import 'dart:convert';

import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/Ui/otp/otpScreen.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/color/colorConstant.dart';
import '../../constant/images/imageConstant.dart';
import '../../constant/network/networkAvailablity.dart';
import '../../constant/network/noNetwork.dart';
import '../../constant/route/customRoute.dart';
import '../../constant/service_constant.dart';
import '../../models/OrganizationSettingResponse.dart';
import '../../provider/changePasswordProvider.dart';
import '../../provider/loginProvider.dart';

class ForgotPasswordScreen extends StatefulWidget {
  const ForgotPasswordScreen({super.key});

  @override
  State<ForgotPasswordScreen> createState() => _ForgotPasswordScreenState();
}

class _ForgotPasswordScreenState extends State<ForgotPasswordScreen> {
  Animation? buttonSqueezeanimation;
  String? logo;
  bool isLoaded = false;
  TextEditingController controller = TextEditingController();
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    getLogo();
    super.initState();
  }
  void getLogo() async {
    SharedPreferences pref = await SharedPreferences.getInstance();
    String? getLogo = pref.getString(ServiceConstant.getLogo);
    if (getLogo != null && getLogo.isNotEmpty) {
      setState(() {
        logo = getLogo;
      });
    }
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return  Scaffold(
      // resizeToAvoidBottomInset: false,
        body: isNetworkAvail
            ? SingleChildScrollView(
          child: Column(
            children: [
              Stack(
                children: [
                  Image.asset(
                    ImageConstant.studentBg,
                    fit: BoxFit.cover,
                    height: 100 ,
                    width: MediaQuery.sizeOf(context).width,
                  ),
                  Positioned(
                    top: statusBarHeight + 20,
                    left: 20,
                    child: Row(
                      children: [
                        InkWell(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) => LoginScreen(isLogin: true,)));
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
                        const Padding(padding: EdgeInsets.only(left: 70),child: Text("Forgot Password",style: TextStyle(fontSize: 22,color: Colors.white,fontWeight: FontWeight.bold),),)
                      ],
                    ),
                  ),
                ],
              ),
              const SizedBox(
                height: 15,
              ),
              // Image.network(logo.toString()),
              Container(
                height: 150,
                width: 150,
                // child: Image.file(File(logo!)),
                decoration: BoxDecoration(
                  image: DecorationImage(
                      image: NetworkImage(logo.toString()),
                      fit: BoxFit.cover),
                ),
              ),
              Padding(
                padding: const EdgeInsets.all(15),
                child: Card(
                  color: Colors.white,
                  elevation: 3,
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(40)),
                  child: Padding(
                    padding: const EdgeInsets.all(25),
                    child: Column(
                      children: [
                        Container(
                          // height: 29,
                          decoration: BoxDecoration(
                            color: ColorConstant.textbg,
                            borderRadius: BorderRadius.circular(5),
                          ),
                          padding: const EdgeInsets.symmetric(horizontal: 10),
                          child: TextFormField(
                            controller: controller,
                            keyboardType: TextInputType.number,
                            textInputAction: TextInputAction.next,
                            maxLength: 10,
                            decoration: InputDecoration(
                              filled: true,
                              fillColor: ColorConstant.textbg,
                              constraints: const BoxConstraints(
                                minHeight: 60,
                              ),
                              hintText: "Mobile Number",
                              hintStyle: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w400),
                              border: InputBorder.none,
                              // prefixIcon: Icon(Icons.call,)
                            ),
                          ),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                      ],
                    ),
                  ),
                ),
              ),
              const SizedBox(
                height: 30,
              ),
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 10),
                child: InkWell(
                  onTap: () async {
                    if(controller.text.isEmpty){
                      Fluttertoast.showToast(msg: "Mobile no is required");
                      return ;
                    }
                    setState(() {
                      isLoaded = true;
                    });
                    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
                    OrganizationSettingResponse organizationSettingResponse = OrganizationSettingResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.organizationSettings)!));

                    await context.read<ChangePasswordProvider>().forgotPassword(
                        fToast,
                        context,
                        organizationSettingResponse.inst_webapplication.toString(),
                        controller.text.toString()).then((value) {
                      setState(() {
                        isLoaded = false;
                        if(value){
                          Navigator.pushReplacement(
                              context,
                              CustomRoute(
                                  builder: (context) => OTPScreen(mobileNo: controller.text.toString())));
                        }
                      });
                    });
                  },
                  child: Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 20),
                    child: Container(
                      alignment: Alignment.center,
                      height: 50,
                      width: 350,
                      decoration: BoxDecoration(
                        color: ColorConstant.btnColor,
                        borderRadius: BorderRadius.circular(25),
                      ),
                      child: (isLoaded == true)
                          ? const CircularProgressIndicator(
                        color: Colors.white,
                        strokeWidth: 1.5,
                      )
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
            ],
          ),
        )
            : noInternet(context, setStateNoInternet, buttonSqueezeanimation,
            context.read<LoginProvider>().buttonController));
  }

  setStateNoInternet() async {
    Future.delayed(const Duration(seconds: 2)).then(
          (_) async {
        isNetworkAvail = await isNetworkAvailable(false) == 0;
        // isNetworkAvail = true;
        if (isNetworkAvail) {
          Navigator.pushReplacement(
            context,
            CupertinoPageRoute(builder: (BuildContext context) => super.widget),
          );
        } else {
          await context.read<LoginProvider>().buttonController!.reverse();
          setState(() {});
        }
      },
    );
  }

}
