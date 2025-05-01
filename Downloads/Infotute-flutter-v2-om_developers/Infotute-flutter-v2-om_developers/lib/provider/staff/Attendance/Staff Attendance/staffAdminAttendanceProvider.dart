// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/staff/adminStaffAttendance.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';

import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/staff/Attendance/Students%20Attendance/StudentAdminAttendanceResponse.dart';
import 'package:infotute_app/models/staff/Attendance/Students%20Attendance/StudentAttendanceFullDetailsResponse.dart';

import '../../../../models/staff/Attendance/Staff Attendance/StaffAttendanceFullDetailsResponse.dart';
import '../../../../models/staff/Attendance/Teacher Attendance/TeacherAttendanceFullDetailsResponse.dart';

class StaffAdminAttendanceProvider extends ChangeNotifier {
  AdminStaffAttendanceRepositery adminStaffAttendanceRepositery =
      AdminStaffAttendanceRepositery();

  StaffRepository staffRepository = StaffRepository();
  StaffAttendanceFullDetailsResponse? _staffAttendanceFullDetailsResponse;
  TeacherAttendanceFullDetailsResponse? _teacherAttendanceFullDetailsResponse;
  StudentsAttendanceFullDetailsResponse? _studentsAttendanceFullDetailsResponse;
  StudentAdminAttendanceResponse? _studentAdminAttendanceResponse;

  StaffAttendanceFullDetailsResponse?
      get staffRestaffAttendanceFullDetailsResponse =>
          _staffAttendanceFullDetailsResponse;
  TeacherAttendanceFullDetailsResponse?
      get teacherAttendanceFullDetailsResponse =>
          _teacherAttendanceFullDetailsResponse;
  StudentsAttendanceFullDetailsResponse?
      get studentsAttendanceFullDetailsResponse =>
          _studentsAttendanceFullDetailsResponse;

  StudentAdminAttendanceResponse? get studentAdminAttendanceResponse =>
      _studentAdminAttendanceResponse;

  Future<StaffAttendanceFullDetailsResponse?> getAdminStaffAttendance(
      String date, FToast fToast, BuildContext context) async {
    Map result =
        await adminStaffAttendanceRepositery.getAdminStaffAttendance(date,context);
    print("getStaffInfo result in provider aaya >>${result.toString()}");

    if (!result["isError"]) {
      StaffAttendanceFullDetailsResponse? response = result["value"];

      if (response != null) {
        _staffAttendanceFullDetailsResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAdminStaffAttendance ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _staffAttendanceFullDetailsResponse;
  }

  Future<void> postAdminStaffMarkAttendance(
      finalDate, Map requestBody, FToast fToast, BuildContext context) async {
    Map result = await adminStaffAttendanceRepositery.postAdminStaffAttendance(
        finalDate, requestBody,context);

    if (!result["isError"]) {
      Map? response = result["value"];

      print("response in provider markAttendance>>${response!['message']}");
      if (response != null) {
        ToastUtils.showToast(response['message'].toString(), fToast);
        Navigator.of(context).pop(true);
      }
    } else {
      log("else value>>${result.toString()}");

      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF postAdminStaffMarkAttendance ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<TeacherAttendanceFullDetailsResponse?> getAdminTeacherMarkAttendance(
      String date, FToast fToast, BuildContext context) async {
    Map result =
        await adminStaffAttendanceRepositery.getAdminTeacherAttendance(date,context);
    print(
        "getAdminTeacherMarkAttendance result in provider>>${result.toString()}");

    if (!result["isError"]) {
      TeacherAttendanceFullDetailsResponse? response = result["value"];

      if (response != null) {
        _teacherAttendanceFullDetailsResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAdminTeacherMarkAttendance ${result['access']}");
        /*  Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _teacherAttendanceFullDetailsResponse;
  }

  Future<void> postAdminTeacherMarkAttendance(
      finalDate, Map requestBody, FToast fToast, BuildContext context) async {
    Map result = await adminStaffAttendanceRepositery
        .postAdminTeacherAttendance(finalDate, requestBody,context);

    if (!result["isError"]) {
      Map? response = result["value"];

      print("response in provider markAttendance>>${response!['message']}");
      if (response != null) {
        ToastUtils.showToast(response['message'].toString(), fToast);
        Navigator.of(context).pop(true);
      }
    } else {
      log("else value>>${result.toString()}");

      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF postAdminTeacherMarkAttendance ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<StudentsAttendanceFullDetailsResponse?> getStudentsAdminClasses(
      String date, FToast fToast, BuildContext context) async {
    Map result =
        await adminStaffAttendanceRepositery.getStudentsAdminClasses(date,context);
    print("getStudentsAdminClasses result in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentsAttendanceFullDetailsResponse? response = result["value"];

      if (response != null) {
        _studentsAttendanceFullDetailsResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getStudentsAdminClasses ${result['access']}");
        /*  Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentsAttendanceFullDetailsResponse;
  }

  Future<StudentAdminAttendanceResponse?> getStudentAdminAttendance(
      String uniq_id, String date, FToast fToast, BuildContext context) async {
    Map result = await adminStaffAttendanceRepositery
        .getStudentsAdminAttendance(uniq_id, date,context);
    print("getStudentsAdminClasses result in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentAdminAttendanceResponse? response = result["value"];

      if (response != null) {
        _studentAdminAttendanceResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getStudentAdminAttendance ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentAdminAttendanceResponse;
  }

  Future<void> postStudentAdminAttendance(String uniqueId, String finalDate,
      Map requestBody, FToast fToast, BuildContext context) async {
    Map result = await adminStaffAttendanceRepositery
        .postStudentsAdminAttendance(uniqueId, finalDate, requestBody,context);

    if (!result["isError"]) {
      Map? response = result["value"];

      print("response in provider markAttendance>>${response!['message']}");
      if (response != null) {
        ToastUtils.showToast(response['message'].toString(), fToast);
        Navigator.of(context).pop(true);
      }
    } else {
      log("else value>>${result.toString()}");

      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF postStudentAdminAttendance ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }
}
