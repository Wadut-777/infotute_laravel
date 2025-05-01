// ignore_for_file: use_build_context_synchronously

import 'dart:convert';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/changePassword/changePasswordScreen.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/MultiUserResponse.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/service_constant.dart';

class TeacherProvider extends ChangeNotifier {
  TeacherResponse? _teacherResponse;
  MultiUserResponse? _multiUserResponse;

  TeacherResponse? get teacherResponse => _teacherResponse;
  MultiUserResponse? get multiUserResponse => _multiUserResponse;

  TeacherRepository teacherRepository = TeacherRepository();

  Future<List<MultiUserResponse>?> getMultiUser(
      FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getMultiUser(context);
    print("getMultiUser result in provider>>${result.toString()}");

    if (!result["isError"]) {
      List<MultiUserResponse>? response = result['value'];

      if (response != null) {
        List<MultiUserResponse> multiUserResponses = response;
        return multiUserResponses;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        // ToastUtils.showToast(result['value'].toString(), fToast);
      }
    }
    notifyListeners();

    return null;
  }

  Future<TeacherResponse?> getTeacherInfo(
      FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getTeacherInfo(context);

    if (!result["isError"]) {
      TeacherResponse? response = result["value"];

      // if password change is equal to 1 force change password screen should be there
      if(response!.passwordChange == "1"){
        ToastUtils.showToast("Change your password", fToast);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => ChangePasswordScreen(isOtp: false,mobileNo: "",)));
      }
      if (response != null) {
        _teacherResponse = response;
      }
      SharedPreferences sharedPreferences =
      await SharedPreferences.getInstance();
      sharedPreferences.setString(ServiceConstant.teacherInfo, jsonEncode(response));

    } else {
      if (result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'].toString(), fToast);
      }
    }
    notifyListeners();

    return _teacherResponse;
  }

  Future<Map> teacherImageUpload(
      String profile, File image, FToast fToast, BuildContext context) async {
    var result = await teacherRepository.teacherImageUpload(profile, image,context);
    print("result of teacherImageUpload>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      // Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }
}
