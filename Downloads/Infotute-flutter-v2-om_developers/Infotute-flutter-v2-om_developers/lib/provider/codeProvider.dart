// ignore_for_file: use_build_context_synchronously

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/GetCodeResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

class CodeProvider extends ChangeNotifier {
  ApiRepository apiRepository = ApiRepository();

  GetCodeResponse? _getCodeResponse;
  GetCodeResponse? get getCodeResponse => _getCodeResponse;

  Future<void> getCode(BuildContext context, FToast fToast, String code) async {
    Map result = await apiRepository.getInstituteCode(code,context);
    // ToastUtils.showToast(result.toString(), fToast);
    print("code result in provider>>${result.toString()}");
    if (!result["isError"]) {
      GetCodeResponse? response = result["value"];

      if (response != null) {
        if(response.institute!.code != "" ) {
          _getCodeResponse = response;
          print(
              "getResponse code>>${_getCodeResponse!.institute!.code
                  .toString()}");
          SharedPreferences sharedPreferences =
          await SharedPreferences.getInstance();
          sharedPreferences.setString(ServiceConstant.baseUrl,
              getCodeResponse!.institute!.url.toString());
          // sharedPreferences.setString(ServiceConstant.baseUrl, "http://api.testing1.infotute.com");
          sharedPreferences.setBool(ServiceConstant.getCode, true);
          sharedPreferences.setString(ServiceConstant.getLogo,
              getCodeResponse!.institute!.logo.toString());
          /*String file = await ServiceConstant.downloadAndSaveImage(context, "logo",getCodeResponse!.institute!.logo.toString());
        sharedPreferences.setString(ServiceConstant.getLogo, file);
*/ // static const String url = getCodeResponse!.institute!.url;
          ToastUtils.showToast("Successful", fToast);
          Navigator.push(
              context,
              CustomRoute(
                  builder: (context) =>
                      LoginScreen(
                        isLogin: false,
                      )));
        }else{
          ToastUtils.showToast("Enter valid institute code", fToast);
        }
      }
    } else {
      // ToastUtils.showToast("provider", fToast);
      ToastUtils.showToast(result['value'], fToast);
      /*  Flushbar(
        message: result["value"] ?? "",
        duration: Duration(seconds: 2),
      ).show(context);*/
    }
    notifyListeners();
  }

  void saveDeviceToken(
      String deviceName, FToast fToast, BuildContext context) async {
    String result = await apiRepository.saveDeviceToken(deviceName,context);

    if (result != null) {
      print("result in provider >>${result}");

      ToastUtils.showToast(result.toString(), fToast);
    } else {
      print("result in else provider>>>${result.toString()}");
      ToastUtils.showToast(result.toString(), fToast);
    }
    notifyListeners();
  }
}
