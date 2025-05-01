// ignore_for_file: use_build_context_synchronously

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/OrganizationSettingResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../constant/service_constant.dart';

class OrganizationSettingProvider extends ChangeNotifier {
  ApiRepository apiRepository = ApiRepository();

  OrganizationSettingResponse? _organizationSettingResponse;

  OrganizationSettingResponse? get organizationSettingResponse =>
      _organizationSettingResponse;

  Future<OrganizationSettingResponse?> getOrganizationSetting(
      FToast fToast, BuildContext context) async {
    Map result = await apiRepository.getOrganizationSetting(context);

    log("organization result provider>>.${result['value'].toString()}");

    if (!result["isError"]) {
      OrganizationSettingResponse response = result['value'];
      log("getOrganizationSetting provider Response>>$response");

      if (response != null) {
        _organizationSettingResponse = response;
      }

      SharedPreferences sharedPreferences =
      await SharedPreferences.getInstance();
      sharedPreferences.setString(ServiceConstant.organizationSettings, jsonEncode(response));

    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await apiRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        log("result['value']>>${result['value']}");
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _organizationSettingResponse;
  }
}
