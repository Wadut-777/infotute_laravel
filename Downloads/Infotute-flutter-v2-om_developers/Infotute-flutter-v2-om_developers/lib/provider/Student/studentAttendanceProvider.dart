// ignore_for_file: use_build_context_synchronously

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentAttendaceRespponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/service_constant.dart';
import '../../models/student/studetnsLeaveDataResponse.dart';

class StudentAttendanceProvider extends ChangeNotifier {
  StudentRepository studentRepository = StudentRepository();

  StudentAttendanceResponse? _attendanceResponse;
  StudentAttendanceResponse? get attendanceResponse => _attendanceResponse;

  StudentLeaveRequestResponse? _studentLeaveRequestResponse;

  StudentLeaveRequestResponse? get studentLeaveRequestResponse =>
      _studentLeaveRequestResponse;

  Future<Map?> getAttendance(
      String uniq_id, date, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getAttendance(uniq_id, date,context);

    if (kDebugMode) {
      print("getAttendance in provider>>${result.toString()}");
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

  Future<void> leaveRequest(
      String id, Map requestBody, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.leaveRequest(context,id, requestBody);
    SharedPreferences preferences = await SharedPreferences.getInstance();
    print("leaveRequest in provider >>${result.toString()}");

    if (!result["isError"]) {
      String? response = result["value"];

      print("response in provider leaveRequest>>${response}");
      if (response != null && response.isNotEmpty) {
        ToastUtils.showToast(response.toString(), fToast);
        requestBody["unique_id"] = id;
        List<dynamic> leaveInfo = [];
        if(preferences.getString(ServiceConstant.leaveDate) != null) {
          leaveInfo = jsonDecode(
              preferences.getString(
                  ServiceConstant.leaveDate)!);
        }
        requestBody["attachment"] = null;
        leaveInfo.add(requestBody);
        preferences.setString(ServiceConstant.leaveDate, jsonEncode(leaveInfo));
        Navigator.of(context).pop(true);
      }
    } else {
      print("else value>>${result.toString()}");
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  // Future<StudentLeaveRequestResponse?> studentLeaveData(
  //     String id, FToast fToast, BuildContext context) async {
  //   Map result = await studentRepository.getStudentLeaveData(id);
  //   print("studentLeaveData in provider >>${result.toString()}");
  //
  //   if (!result["isError"]) {
  //     StudentLeaveRequestResponse response = result["value"];
  //
  //     print("response in provider leaveRequest>>${response}");
  //     if (response != null && response.isNotEmpty) {
  //       ToastUtils.showToast(response.toString(), fToast);
  //       Navigator.of(context).pop(true);
  //     }
  //   } else {
  //     print("else value>>${result.toString()}");
  //     if (result['value'] == "Given token not valid for any token type") {
  //       Navigator.pushReplacement(context,
  //           CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
  //     } else {
  //       ToastUtils.showToast(result['value'], fToast);
  //     }
  //   }
  //   notifyListeners();
  // }

  Future<StudentLeaveRequestResponse?> studentLeaveData(
      FToast fToast, BuildContext context, String id) async {
    Map result = await studentRepository.getStudentLeaveData(id,context);
    print("studentLeaveData result in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentLeaveRequestResponse? response = result["value"];

      if (response != null) {
        _studentLeaveRequestResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        // Map result = await staffRepository.refreshToken();
        // log("REFF getAdminDashboard${result['access']}");
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        log("message $result");
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentLeaveRequestResponse;
  }

  Future<Map> studentLeaveCancel(
      FToast fToast, BuildContext context,String userId, String unique_id, Map leaveStatus) async {
    Map result = await studentRepository.studentLeaveCancel(userId,unique_id,leaveStatus,context);
    print("studentLeaveData result in provider>>${result.toString()}");

    if (!result["isError"]) {
    /*  StudentLeaveRequestResponse? response = result["value"];

      if (response != null) {
        _studentLeaveRequestResponse = response;
      }*/
      if(result["value"]["status"] == "success"){
        Fluttertoast.showToast(msg: result["value"]["message"].toString());
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        // Map result = await staffRepository.refreshToken();
        // log("REFF getAdminDashboard${result['access']}");
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        log("message $result");
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result["value"];
  }
}
