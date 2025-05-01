import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/codeField.dart';
import '../../constant/color/colorConstant.dart';
import '../../constant/images/imageConstant.dart';
import '../../constant/route/customRoute.dart';
import '../../constant/service_constant.dart';
import '../../constant/toast.dart';
import '../../models/LoginResponse.dart';
import '../../provider/loginProvider.dart';

class Authenticate extends StatefulWidget {
  Authenticate({super.key,required this.isLogin,required this.loginResponse,required this.userType,required this.isMulti,required this.isAdmin,required this.isUpdate});

  bool isLogin;
  LoginResponse? loginResponse;
  String? userType;
  bool? isAdmin;
  bool? isMulti;
  bool? isUpdate;
  @override
  State<Authenticate> createState() => _AuthenticateState();
}

class _AuthenticateState extends State<Authenticate> {

  late FToast fToast;
  final TextEditingController _first = TextEditingController();
  final TextEditingController _second = TextEditingController();
  final TextEditingController _third = TextEditingController();
  final TextEditingController _fourth = TextEditingController();
  bool isLoaded = false;
  bool isUpdate = false;
  bool isValid = true;

  @override
  void initState() {
    super.initState();
    fToast = FToast();
    fToast.init(context);
  }

  @override
  void didChangeDependencies() {
    // TODO: implement didChangeDependencies
    if(isValid) {
      redirectForm();
    }
    super.didChangeDependencies();
  }

  void redirectForm() async {
    if(_isFormComplete()){
      SharedPreferences sharedPreferences =
          await SharedPreferences.getInstance();
      String getCode = _first.text +
          _second.text +
          _third.text +
          _fourth.text;

      if(!isUpdate) {
        if(widget.isUpdate != null){
          sharedPreferences.setBool(ServiceConstant.isAuthenticate, true);
        }
        if (widget.loginResponse != null) {
          sharedPreferences.setString(
              ServiceConstant.authenticate, getCode);
          await context.read<LoginProvider>().getUser(
              context, widget
              .loginResponse!.user_type!,
              widget.loginResponse!
                  .is_multi!,
              widget.loginResponse!.is_admin!);
        }else if(widget.loginResponse == null && widget.isLogin){
          sharedPreferences.setString(
              ServiceConstant.authenticate, getCode);
          await context.read<LoginProvider>().getUser(
              context, widget
              .userType!, widget.isMulti! ? "1" : "0",
              widget.isAdmin! ? "1" : "0");
        }
        else {
          String? shareCode = sharedPreferences.getString(
              ServiceConstant.authenticate);
          if (getCode == shareCode) {
            await context.read<LoginProvider>().getUser(
                context, widget
                .userType!, widget.isMulti! ? "1" : "0",
                widget.isAdmin! ? "1" : "0");
          } else {
            setState(() {
              isLoaded = false;
              isValid = false;
            });
            ToastUtils.showToast(
                "Please Enter Valid M-pin code", fToast);
          }
        }
      }
    }
  }

  bool _isFormComplete() {
    return _first.text.isNotEmpty &&
        _second.text.isNotEmpty && _third.text.isNotEmpty &&
        _fourth.text.isNotEmpty;
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final bottomBarHeight = MediaQuery.of(context).padding.bottom;

    if(widget.isUpdate != null){
      isUpdate = widget.isUpdate!;
    }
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
                    "M-pin Authentication",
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
                          Text(
                            !isUpdate ? (widget.isLogin ? "Set your 4 digit M-pin code" : "Verify your 4 digit M-pin code") : "Update your 4 digit 2FA code",
                            style: const TextStyle(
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
                          if(!isUpdate && !widget.isLogin)
                          InkWell(
                              onTap: (){
                                setState(() {
                                  isUpdate = true;
                                });
                              },
                              child: const Center(child: Text("Forgot M-pin Code?",style: TextStyle(color: Colors.blueAccent),)))
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(
                    height: 60,
                  ),
                  InkWell(

                    onTap: () async {
                      setState(() {
                        isLoaded = true;
                      });
                      if (_first.text.isNotEmpty &&
                          _second.text.isNotEmpty &&
                          _third.text.isNotEmpty &&
                          _fourth.text.isNotEmpty) {
                        SharedPreferences sharedPreferences =
                        await SharedPreferences.getInstance();
                        String getCode = _first.text +
                            _second.text +
                            _third.text +
                            _fourth.text;

                        if(!isUpdate) {
                          if(widget.isUpdate != null){
                            sharedPreferences.setBool(ServiceConstant.isAuthenticate, true);
                          }
                          if (widget.loginResponse != null) {
                            sharedPreferences.setString(
                                ServiceConstant.authenticate, getCode);
                            await context.read<LoginProvider>().getUser(
                                context, widget
                                .loginResponse!.user_type!,
                                widget.loginResponse!
                                    .is_multi!,
                                widget.loginResponse!.is_admin!);
                          }else if(widget.loginResponse == null && widget.isLogin){
                            sharedPreferences.setString(
                                ServiceConstant.authenticate, getCode);
                            await context.read<LoginProvider>().getUser(
                                context, widget
                                .userType!, widget.isMulti! ? "1" : "0",
                                widget.isAdmin! ? "1" : "0");
                          }
                          else {
                            String? shareCode = sharedPreferences.getString(
                                ServiceConstant.authenticate);
                            if (getCode == shareCode) {
                              await context.read<LoginProvider>().getUser(
                                  context, widget
                                  .userType!, widget.isMulti! ? "1" : "0",
                                  widget.isAdmin! ? "1" : "0");
                            } else {
                              setState(() {
                                isLoaded = false;
                              });
                              ToastUtils.showToast(
                                  "Please Enter Valid 2FA code", fToast);
                            }
                          }
                        }else{
                          sharedPreferences.setString(
                              ServiceConstant.authenticate, getCode);
                          ToastUtils.showToast(
                              "Your M-pin code is updated successfully", fToast);
                          await context.read<LoginProvider>().getUser(
                              context, widget
                              .userType!, widget.isMulti! ? "1" : "0",
                              widget.isAdmin! ? "1" : "0");
                        }
                      } else {
                        setState(() {
                          isLoaded = false;
                        });
                        ToastUtils.showToast("Please Enter M-pin code", fToast);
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
