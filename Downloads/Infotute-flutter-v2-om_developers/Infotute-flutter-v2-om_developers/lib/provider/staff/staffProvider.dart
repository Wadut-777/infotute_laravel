// ignore_for_file: use_build_context_synchronously

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:infotute_app/models/staff/activeUser/ActiveUserResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/service_constant.dart';

class StaffProvider extends ChangeNotifier {
  StaffRepository staffRepository = StaffRepository();

  StaffResponse? _staffResponse;
  ActiveUserResponse? _activeUserResponse;

  StaffResponse? get staffResponse => _staffResponse;
  ActiveUserResponse? get activeUserResponse => _activeUserResponse;

  Future<StaffResponse?> getStaffInfo(
      FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getStaffInfo(context);
    print("getStaffInfo result in provider>>${result.toString()}");
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    if (!result["isError"]) {
      StaffResponse? response = result["value"];

      if (response != null) {
        _staffResponse = response;
      }
      sharedPreferences.setString(ServiceConstant.staff2Info, jsonEncode(response));
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getStaffInfo ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _staffResponse;
  }

  Future<ActiveUserResponse?> getActiveUser(
      FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getActiveUser(context);
    print("getActiveUser result in provider>>${result.toString()}");

    if (!result["isError"]) {
      ActiveUserResponse? response = result["value"];

      if (response != null) {
        _activeUserResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getActiveUser ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _activeUserResponse;
  }
}
