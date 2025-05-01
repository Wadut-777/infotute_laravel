// ignore_for_file: use_build_context_synchronously

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';

class TeacherUploadProvider extends ChangeNotifier {
  ValidationItem _title = ValidationItem(null, null);

  TeacherRepository teacherRepository = TeacherRepository();

  Future<Map> getUploadData(
      String user, BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.getUploadData(user,context);

    if (kDebugMode) {
      print("getUploadData in provider>>${result.toString()}");
    }

    if (!result["isError"]) {
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<void> uploadData(
      user, profileImage, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.uploadData(user, profileImage,context);
    print("uploaddata in provider result>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<void> updateDetails(String uniqId, Map requestBody, FToast fToast,
      BuildContext context) async {
    Map result = await teacherRepository.updateDetails(uniqId, requestBody,context);
    print("updateDetails result in provider ??${result.toString()}");

    if (!result['isError']) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }
}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}
