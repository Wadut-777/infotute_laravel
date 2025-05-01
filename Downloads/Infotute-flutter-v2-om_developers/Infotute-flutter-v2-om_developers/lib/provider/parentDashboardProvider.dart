// ignore_for_file: use_build_context_synchronously

import 'dart:convert';
import 'dart:io';

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ParentDashboardProvider extends ChangeNotifier {
  ParentResponse? _parentResponse;

  ParentResponse? get parentResponse => _parentResponse;
  ApiRepository apiRepository = ApiRepository();

  int currentIndex = 0;

  void setCurrentIndex(int index) {
    currentIndex = index;
    notifyListeners();
  }

  Future<ParentResponse?> getParentInfo(
      FToast fToast, BuildContext context) async {
    print("parent INfo..");
    Map result = await apiRepository.getParentInfo(context);

    if (kDebugMode) {
      print("getParentInfo in provider>>${result.toString()}");
    }
    if (!result["isError"]) {
      ParentResponse? response = result["value"];

      if (response != null) {
        _parentResponse = response;
        SharedPreferences sharedPreferences =
            await SharedPreferences.getInstance();
        bool multi = response.students!.length > 1 ? true : false;

        sharedPreferences.setBool(ServiceConstant.multiStudent, multi);
        sharedPreferences.setString(ServiceConstant.parentInfo, jsonEncode(response));

        print("parentResponse user type>>${_parentResponse!.parents}");

        // ToastUtils.showToast(result['value'], fToast);
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await apiRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return _parentResponse;
  }

  Future<Map> parentImageUpload(
      String profile, File image, FToast fToast, BuildContext context) async {
    Map result = await apiRepository.parentImageUpload(profile, image,context);
    print("result of parentImageUpload>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      // Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await apiRepository.refreshExpiredToken(context);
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
