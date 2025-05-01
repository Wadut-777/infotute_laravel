// ignore_for_file: use_build_context_synchronously, non_constant_identifier_names

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';

class TeacherLmsStudentProvider extends ChangeNotifier {
  TeacherRepository teacherRepository = TeacherRepository();

  StudentSubjectResponse? _studentSubjectResponse;
  StudentSubjectResponse? get studentSubjectResponse => _studentSubjectResponse;

  Future<void> sendPushNotificationStudent(
      Map requestBody, FToast fToast, BuildContext context) async {
    Map result =
        await teacherRepository.sendPushNotificationStudent(requestBody,context);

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
        // Map result = await staffRepository.refreshToken();
        // log("REFF postAdminStaffMarkAttendance ${result['access']}");
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<void> sendSmsNotificationStudent(
      Map requestBody, FToast fToast, BuildContext context) async {
    Map result =
    await teacherRepository.sendSmsNotificationStudent(requestBody,context);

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
        // Map result = await staffRepository.refreshToken();
        // log("REFF postAdminStaffMarkAttendance ${result['access']}");
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<void> sendEmailNotificationStudent(
      Map requestBody, FToast fToast, BuildContext context) async {
    Map result =
    await teacherRepository.sendEmailNotificationStudent(requestBody,context);

    if (!result["isError"]) {
      // Map? response = result["value"];
      String response = result["value"];
      print("response in provider markAttendance>>${response}");
      if (response != null) {
        ToastUtils.showToast(result["value"].toString(), fToast);
        Navigator.of(context).pop(true);
      }
    } else {
      log("else value>>${result.toString()}");

      if (result['value'] == "Given token not valid for any token type") {
        // Map result = await staffRepository.refreshToken();
        // log("REFF postAdminStaffMarkAttendance ${result['access']}");
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<StudentSubjectResponse?> getLmsStudent(String section_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getLmsStudent(section_id, subject_id,context);
    print("getLmsStudent result>>${result.toString()}");
    if (!result['isError']) {
      StudentSubjectResponse response = result['value'];

      if (response != null) {
        _studentSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentSubjectResponse;
  }

  Future<StudentSubjectResponse?> getAllStudentList(String section_id,String subject_id,int page, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getAllStudentList(section_id,subject_id,page,context);
    print("getLmsStudent result>>${result.toString()}");
    if (!result['isError']) {
      StudentSubjectResponse response = result['value'];

      if (response != null) {
        if (page == 1) {
          _studentSubjectResponse = response;
        } else {
          // Append the new data to the existing list
          _studentSubjectResponse!.studentList!.addAll(response.studentList!);
          // _inboxResponse!.page = response.page;
          // _inboxResponse!.totalPages = response.totalPages;
        }
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentSubjectResponse;
  }

  Future<Map?> assignRemoveAllocate(String unique_id,String section_id,String subject_id, String type,String status, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.assignRemoveAllocate(unique_id,section_id,subject_id,type,status,context);
    print("getLmsStudent result>>${result.toString()}");
    if (!result['isError']) {
      ToastUtils.showToast(result['value']['message'], fToast);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result['value'];
  }
}
