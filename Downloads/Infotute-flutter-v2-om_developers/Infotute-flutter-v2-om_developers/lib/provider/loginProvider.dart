// ignore_for_file: prefer_const_constructors, use_build_context_synchronously

import 'dart:developer';
import 'dart:io';

import 'package:device_info_plus/device_info_plus.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/staffDashboard2.dart';
import 'package:infotute_app/Ui/StaffFlow/home/staffHomeScreen2.dart';
import 'package:infotute_app/Ui/StaffFlow/staffAdminDashboard.dart';
import 'package:infotute_app/Ui/authentication/Authentication.dart';
import 'package:infotute_app/Ui/login/loginAsScreen.dart';
import 'package:infotute_app/Ui/parent/parentDashboard.dart';
import 'package:infotute_app/Ui/teachers%20flow/dashboard.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/regex_constants.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/LoginResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

class LoginProvider extends ChangeNotifier {
  ValidationItem _userName = ValidationItem(null, null);
  ValidationItem _password = ValidationItem(null, null);
  AnimationController? buttonController;

  String _nameText = "";

  String _passwordText = "";
  LoginResponse? _loginResponse;

//Getters
  ValidationItem get userName => _userName;

  ValidationItem get password => _password;

  String get nameText => _nameText;

  String get passwordText => _passwordText;

  LoginResponse? get loginResponse => _loginResponse;

  bool _isPasswordShow = true;

  bool get isPasswordShow => _isPasswordShow;

  ApiRepository apiRepository = ApiRepository();

  bool get isValid {
    if (_userName.value != null && _password.value != null) {
      return true;
    } else {
      return false;
    }
  }

  Map<String, dynamic> loginData = {};

  //Setters

  void changeStatusOfPassword() {
    _isPasswordShow = !_isPasswordShow;
    print("password>>$_isPasswordShow");
    notifyListeners();
  }

  void changeName(String value) {
    _nameText = value;

    RegExp regExp = RegExp(RegxConstants.OnlyCharacters);

    if (value.isEmpty) {
      _userName = ValidationItem(null, "Please Enter Name");
    }
    /* else if (!regExp.hasMatch(value.trim())) {
      _userName = ValidationItem(null, "Please Enter Valid Name");
    }*/
    else {
      _userName = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changePassword(String value) {
    _passwordText = value;
    RegExp regExpForUpperLower =
        RegExp(RegxConstants.RegexForUpperLowerLetters);
    RegExp regExpForNumber = RegExp(RegxConstants.RegexForNumber);
    RegExp regExpForSpecialChar =
        RegExp(RegxConstants.RegexForSpecialCharacter);
    if (value.isEmpty) {
      _password = ValidationItem(null, "Please enter password");
    } else if (value.length < 4) {
      _password =
          ValidationItem(null, "Password must contain at least 4 characters");
    } else {
      _password = ValidationItem(value, null);
    }
    notifyListeners();
  }

  Future<void> login(BuildContext context, FToast fToast, String userName,
      String password) async {
    Map? result = await apiRepository.login(userName, password, context);

    print("login result in provider>>${result.toString()}");
    if (!result!["isError"]) {
      LoginResponse? response = result["value"];

      if (response != null) {
        _loginResponse = response;
        print("loginResponse user type>>${_loginResponse!.user_type}");
        SharedPreferences sharedPreferences =
            await SharedPreferences.getInstance();
        sharedPreferences.setBool(ServiceConstant.login, true);
        sharedPreferences.setString(ServiceConstant.username, userName);
        sharedPreferences.setString(ServiceConstant.password, password);
        sharedPreferences.setString(
            ServiceConstant.userType, loginResponse!.user_type!);
        sharedPreferences.setString(
            ServiceConstant.token, loginResponse!.access!);
        sharedPreferences.setString(
            ServiceConstant.refreshToken, loginResponse!.refresh!);

        ToastUtils.showToast("Login Successful", fToast);
        DeviceInfoPlugin deviceInfo = DeviceInfoPlugin();

        if (Platform.isAndroid) {
          AndroidDeviceInfo androidInfo = await deviceInfo.androidInfo;
          apiRepository.saveDeviceToken(
              "${androidInfo.brand} ${androidInfo.model}", context);
        } else {
          final iosInfo = await deviceInfo.iosInfo;
          apiRepository.saveDeviceToken(
              "${iosInfo.name} ${iosInfo.model}", context);
        }

        showPopup(context, sharedPreferences, null, false, false);
      }
    } else {
      ToastUtils.showToast(result['value'], fToast);
    }
    notifyListeners();
  }

  Future<void> getUser(BuildContext context, String userType, String isMulti,
      String isAdmin) async {
    _userName = ValidationItem(null, null);
    _password = ValidationItem(null, null);
    _nameText = "";
    _passwordText = "";
    if (userType == 'parent') {
      if (isMulti.toString() == "0") {
        SharedPreferences sharedPreferences =
            await SharedPreferences.getInstance();
        sharedPreferences.setBool(ServiceConstant.multi, true);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => const ParentDashboard()));
      } else {
        Navigator.pushReplacement(
            context, CustomRoute(builder: (context) => LoginAsScreen()));
      }
    } else if (userType == 'teacher') {
      if (isMulti.toString() == "0") {
        SharedPreferences sharedPreferences =
            await SharedPreferences.getInstance();
        sharedPreferences.setBool(ServiceConstant.multi, true);
        Navigator.pushReplacement(
            context, CustomRoute(builder: (context) => TeacherDashboard()));
      } else {
        Navigator.pushReplacement(
            context, CustomRoute(builder: (context) => LoginAsScreen()));
      }
    } else if (userType == "staff") {
      if (isAdmin.toString() == "1") {
        log("StaffDashboard");
        Navigator.pushReplacement(
            context, CustomRoute(builder: (context) => StaffDashboard()));
      } else {
        log("StaffDashboard222");
        SharedPreferences sharedPreferences =
            await SharedPreferences.getInstance();
        sharedPreferences.setBool(ServiceConstant.admin, true);

        Navigator.pushReplacement(
            context, CustomRoute(builder: (context) => StaffDashboard2()));
      }
    }
  }

  showPopup(BuildContext context, SharedPreferences sharedPreferences,
      String? userType, bool isAdmin, bool isMulti) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text("Do you want to set 2FA pin ?"),
        actions: [
          TextButton(
              onPressed: () {
                sharedPreferences.setBool(
                    ServiceConstant.isAuthenticate, false);
                Navigator.pop(context, true);
                if (loginResponse != null) {
                  getUser(context, loginResponse!.user_type!,
                      loginResponse!.is_multi!, loginResponse!.is_admin!);
                } else {
                  getUser(context, userType!, isMulti ? "1" : "0",
                      isAdmin ? "1" : "0");
                }
              },
              child: Text(
                "No",
                style: TextStyle(
                    fontWeight: FontWeight.w500,
                    fontSize: 18,
                    color: Theme.of(context).primaryColor.withOpacity(0.5)),
              )),
          TextButton(
              onPressed: () {
                sharedPreferences.setBool(ServiceConstant.isAuthenticate, true);
                Navigator.pushReplacement(
                    context,
                    CustomRoute(
                        builder: (context) => Authenticate(
                              isLogin: true,
                              loginResponse: loginResponse,
                              userType: null,
                              isAdmin: null,
                              isMulti: null,
                              isUpdate: null,
                            )));
              },
              child: Text(
                "YES",
                style: TextStyle(
                    fontWeight: FontWeight.w500,
                    fontSize: 18,
                    color: Theme.of(context).primaryColor.withOpacity(0.5)),
              )),
        ],
      ),
    );
  }
}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}
