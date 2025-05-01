import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/LoggedInDevicesResponse.dart';

class SettingsProvider extends ChangeNotifier{
  ApiRepository apiRepository = ApiRepository();

  LoggedInDevicesResponse? _devicesResponse;
  LoggedInDevicesResponse? get devicesResponse => _devicesResponse;


  Future<LoggedInDevicesResponse?> getLoggedInDevices(FToast fToast,BuildContext context) async{
    Map result = await apiRepository.getLoggedInDevices(context);

    if (kDebugMode) {
      print("getLoggedInDevices result provider>>.${result.toString()}");
    }

    if (!result["isError"]) {
      LoggedInDevicesResponse response = result['value'];
      if (kDebugMode) {
        print("getLoggedInDevices provider Response>>$response");
      }

      if (response != null) {
        _devicesResponse = response;
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await apiRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _devicesResponse;
  }
}