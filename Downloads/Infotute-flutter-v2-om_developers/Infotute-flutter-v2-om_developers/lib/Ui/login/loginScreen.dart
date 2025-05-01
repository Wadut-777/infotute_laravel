// ignore_for_file: prefer_const_constructors, use_build_context_synchronously

import 'dart:io';

import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/forgotpassword/forgotpasswordScreen.dart';
import 'package:infotute_app/Ui/intro/institudeCodeScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/network/networkAvailablity.dart';
import 'package:infotute_app/constant/network/noNetwork.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/provider/loginProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/data/teacherRepository.dart';

class LoginScreen extends StatefulWidget {
  LoginScreen({required this.isLogin});
  bool isLogin;
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen>
    with TickerProviderStateMixin {
  FToast fToast = FToast();
  Animation? buttonSqueezeanimation;
  late AnimationController buttonController;
  String? logo;
  bool isLoading = false;
  @override
  void initState() {
    getLogo();
    super.initState();
    fToast = FToast();
    fToast.init(context);

    /*context.read<LoginProvider>().buttonController = AnimationController(
        duration: const Duration(milliseconds: 2000), vsync: this);

    buttonController = AnimationController(
        duration: const Duration(milliseconds: 2000), vsync: this);

    buttonSqueezeanimation = Tween(
      begin: 0 * 0.7,
      end: 50.0,
    ).animate(
      CurvedAnimation(
        parent: context.read<LoginProvider>().buttonController!,
        curve: const Interval(
          0.0,
          0.150,
        ),
      ),
    );*/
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
  void dispose() {
    // context.read<LoginProvider>().buttonController!.dispose();
    super.dispose();
  }

  setStateNoInternate() async {
    // _playAnimation();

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
          setState(
            () {},
          );
        }
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    var provider = context.watch<LoginProvider>();

    return Scaffold(
        // resizeToAvoidBottomInset: false,
        body: isNetworkAvail
            ? SingleChildScrollView(
                child: Column(
                  children: [
                    Stack(
                      children: [
                        Image.asset(
                          ImageConstant.login_top,
                          fit: BoxFit.cover,
                        ),
                        Positioned(
                          top: statusBarHeight + 20,
                          left: 20,
                          child: InkWell(
                            onTap: () {
                              // if (widget.isLogin) {
                              Navigator.push(
                                  context,
                                  CustomRoute(
                                      builder: (context) => InstituteCodeScreen(
                                            isShow: false,
                                          )));
                              // } else {
                              //   Navigator.of(context).pop(true);
                              // }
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

                                padding:
                                    const EdgeInsets.symmetric(horizontal: 10),
                                child: TextFormField(
                                  keyboardType: TextInputType.number,
                                  textInputAction: TextInputAction.next,
                                  initialValue: provider.nameText,
                                  decoration: InputDecoration(
                                    errorText: provider.userName.error,
                                    filled: true,
                                    fillColor: ColorConstant.textbg,
                                    constraints: const BoxConstraints(
                                      minHeight: 60,
                                    ),
                                    hintText: "User Name",
                                    hintStyle: const TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w400),
                                    border: InputBorder.none,
                                    // prefixIcon: Icon(Icons.call,)
                                  ),
                                  onChanged: (value) {
                                    context
                                        .read<LoginProvider>()
                                        .changeName(value);
                                  },
                                ),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              Container(
                                color: ColorConstant.textbg,
                                padding:
                                    const EdgeInsets.symmetric(horizontal: 10),
                                child: TextFormField(
                                  textInputAction: TextInputAction.done,
                                  initialValue: provider.passwordText,
                                  obscureText: provider.isPasswordShow,
                                  decoration: InputDecoration(
                                      errorText: provider.password.error,
                                      filled: true,
                                      fillColor: ColorConstant.textbg,
                                      constraints: const BoxConstraints(
                                        minHeight: 60,
                                      ),
                                      hintText: "Password",
                                      hintStyle: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w400),
                                      border: InputBorder.none,
                                      suffix: InkWell(
                                        onTap: () {
                                          context
                                              .read<LoginProvider>()
                                              .changeStatusOfPassword();
                                        },
                                        child: provider.isPasswordShow
                                            ? SvgPicture.asset(
                                                ImageConstant.password_show,
                                                height: 15,
                                              )
                                            : SvgPicture.asset(
                                                ImageConstant.password_hide,
                                                height: 15,
                                              ),
                                      )
                                      // suffixIcon:provider.isPasswordShow ? SvgPicture.asset(ImageConstant.password_show,height: 20,): SvgPicture.asset(ImageConstant.password_hide,height: 20,),
                                      ),
                                  onChanged: (value) {
                                    context
                                        .read<LoginProvider>()
                                        .changePassword(value);
                                  },
                                ),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              InkWell(
                                  onTap: (){
                                    Navigator.push(
                                        context,
                                        CustomRoute(
                                            builder: (context) => ForgotPasswordScreen()));
                                  },
                                  child: Center(child: Text("Forgot Password?",style: TextStyle(color: Colors.blueAccent),)))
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
                        onTap: provider.isValid
                            ? () {
                                setState(() {
                                  isLoading = true;
                                });
                                context.read<LoginProvider>().login(
                                    context,
                                    fToast,
                                    provider.userName.value!.trim(),
                                    provider.password.value!.trim()).then((value) {
                                });
                              }
                            : () {
                                ToastUtils.showToast(
                                    "Please Fill all Details", fToast);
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
                                ? CircularProgressIndicator(
                                    color: Colors.white,
                                    strokeWidth: 1.5,
                                  )
                                : Text(
                                    "LOGIN",
                                    style: TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w700,
                                        color: Colors.black),
                                  ),
                            // child: const Center(
                            //     child: Text(
                            //       "LOGIN",
                            //       style: TextStyle(
                            //           fontSize: 18,
                            //           fontWeight: FontWeight.w700,
                            //           color: Colors.black),
                            //     ),
                            // ),
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              )
            : noInternet(context, setStateNoInternate, buttonSqueezeanimation,
                context.read<LoginProvider>().buttonController));
  }
}
