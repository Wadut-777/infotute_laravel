// ignore_for_file: use_build_context_synchronously

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkClassesResponse.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkAttendanceResponse.dart';

class TeacherMarkAttendanceProvider extends ChangeNotifier {
  TeacherRepository teacherRepository = TeacherRepository();

  MarkClassesResponse? _markClassesResponse;
  MarkAttendanceResponse? _markAttendanceResponse;

  MarkClassesResponse? get markClassesResponse => _markClassesResponse;
  MarkAttendanceResponse? get markAttendanceResponse => _markAttendanceResponse;
  int? selectedRadio;

  setSelectedRadio(int val) {
    selectedRadio = val;
    notifyListeners();
  }

  Future<MarkClassesResponse?> getMarkClasses(
      FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getMarkClasses(context);

    if (!result["isError"]) {
      MarkClassesResponse response = result['value'];

      if (response != null) {
        _markClassesResponse = response;
      }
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
    return _markClassesResponse;
  }

  Future<MarkAttendanceResponse?> getMarkAttendance(
      String sectionId, finalDate, FToast fToast, BuildContext context) async {
    Map result =
        await teacherRepository.getMarkAttendance(sectionId, finalDate,context);
    print("getMarkAttendance Result ??${result.toString()}");

    if (!result["isError"]) {
      MarkAttendanceResponse response = result['value'];
      print(
          "getMarkAttendance provider Response>>${response.attendanceStatus}");

      if (response != null) {
        _markAttendanceResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _markAttendanceResponse;
  }

  Future<void> markAttendance(String sectionId, finalDate, Map requestBody,
      FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.markAttendance(
        sectionId, finalDate, requestBody,context);

    if (!result["isError"]) {
      Map? response = result["value"];

      print("response in provider markAttendance>>${response!['message']}");
      if (response != null) {
        ToastUtils.showToast(response['message'].toString(), fToast);
      }
    } else {
      if (kDebugMode) {
        print("else value>>${result.toString()}");
      }
      if (result['value'] == "Given token not valid for any token type") {
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }
}
