// ignore_for_file: use_build_context_synchronously

import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../constant/route/customRoute.dart';

class LogoutProvider extends ChangeNotifier {
  ApiRepository apiRepository = ApiRepository();

  void logout(FToast fToast, BuildContext context) async {
    String result = await apiRepository.logOut(context);

    if (result != null) {
      print("result in provider >>${result}");

      ToastUtils.showToast(result.toString(), fToast);

      Future.delayed(const Duration(seconds: 2), () async {
        // CircularProgressIndicator();
        // Navigator.of(context).pop(true);
        SharedPreferences pref = await SharedPreferences.getInstance();
        pref.remove(ServiceConstant.token);
        pref.remove(ServiceConstant.refreshToken);
        pref.setBool(ServiceConstant.login, false);
        pref.remove(ServiceConstant.username);
        pref.remove(ServiceConstant.password);
        pref.remove(ServiceConstant.userType);
        pref.remove(ServiceConstant.multi);
        pref.remove(ServiceConstant.admin);
        pref.remove(ServiceConstant.authenticate);

        // setState(() {});
        Navigator.pushAndRemoveUntil(
            context,
            CustomRoute(
                builder: (context) => LoginScreen(
                      isLogin: true,
                    )),
            (route) => false);
      });
    } else {
      print("result in else provider>>>${result.toString()}");
      ToastUtils.showToast(result.toString(), fToast);
    }
    notifyListeners();
  }
}
