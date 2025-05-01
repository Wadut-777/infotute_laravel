import 'package:flutter/material.dart';
import 'package:flutter_svg/flutter_svg.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/provider/changePasswordProvider.dart';
import 'package:provider/provider.dart';

import '../../provider/loginProvider.dart';
import '../../provider/logoutProvider.dart';

class ChangePasswordScreen extends StatefulWidget {
  ChangePasswordScreen({Key? key,required this.isOtp,required this.mobileNo}) : super(key: key);
  bool isOtp;
  String mobileNo;

  @override
  State<ChangePasswordScreen> createState() => _ChangePasswordScreenState();
}

class _ChangePasswordScreenState extends State<ChangePasswordScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<ChangePasswordProvider>();
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Theme.of(context).primaryColor,
        centerTitle: false,
        title: const Text(
          "Change Password",
          style: TextStyle(
              fontWeight: FontWeight.w500, fontSize: 18, color: Colors.white),
        ),
      ),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(15),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Card(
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
                          textInputAction: TextInputAction.next,
                          // initialValue: provider.passwordText,
                          decoration: InputDecoration(
                            errorText: provider.password.error,
                            filled: true,
                            fillColor: ColorConstant.textbg,
                            constraints: const BoxConstraints(
                              minHeight: 60,
                            ),

                            hintText: "Enter New Password",
                            hintStyle: const TextStyle(
                                fontSize: 18, fontWeight: FontWeight.w400),
                            border: InputBorder.none,
                            // prefixIcon: Icon(Icons.call,)
                          ),

                          onChanged: (value) {
                            context
                                .read<ChangePasswordProvider>()
                                .changeNewPassword(value);
                          },
                        ),
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      Container(
                        color: ColorConstant.textbg,
                        padding: const EdgeInsets.symmetric(horizontal: 10),
                        child: TextFormField(
                          textInputAction: TextInputAction.done,
                          // initialValue: provider.confirmPasswordText,
                          obscureText: provider.isPasswordShow,
                          decoration: InputDecoration(
                              errorText: provider.confirmPassword.error,
                              filled: true,
                              fillColor: ColorConstant.textbg,
                              constraints: const BoxConstraints(
                                minHeight: 60,
                              ),
                              hintText: "ReEnter To Confirm Password",
                              hintStyle: const TextStyle(
                                  fontSize: 18, fontWeight: FontWeight.w400),
                              border: InputBorder.none,
                              suffix: InkWell(
                                onTap: () {
                                  context
                                      .read<ChangePasswordProvider>()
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
                              )),
                          onChanged: (value) {
                            context
                                .read<ChangePasswordProvider>()
                                .changeConfirmPassword(value);
                          },
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(
                height: 50,
              ),
              InkWell(
                onTap: () async{
                  if (provider.isValid) {
                    context.read<ChangePasswordProvider>().changePassword(
                        fToast,
                        context,
                        provider.password.value!.trim(),
                        provider.confirmPassword.value!.trim()).then((value) {
                          if(widget.isOtp){
                            context.read<LoginProvider>().login(
                                context,
                                fToast,
                                widget.mobileNo,
                                provider.password.value!.trim());
                          }else {
                            context.read<LogoutProvider>().logout(
                                fToast, context);
                          }
                    });
                  } else {
                    ToastUtils.showToast("Enter valid Detail", fToast);
                  }
                },
                child: Container(
                  height: 50,
                  decoration: BoxDecoration(
                    color: ColorConstant.btnColor,
                    borderRadius: BorderRadius.circular(25),
                  ),
                  child: const Center(
                    child: Text(
                      "CONFIRM",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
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
