// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/models/staff/Academic/subjects/AcademicSubjectResponse.dart';
import 'package:infotute_app/models/staff/Academic/teacher/AcademicTeacherResponse.dart';
import 'package:infotute_app/models/staff/Schedule/staffScedhuleResponse.dart';
import 'package:infotute_app/models/staff/Staff%20Dashboard/StaffCafeteria.dart';
import 'package:infotute_app/models/student/ClassScheduleResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsSubjectResponse.dart';

import '../../../models/student/StudentFinanceResponse.dart';

class StaffAcademicProvider extends ChangeNotifier {
  StaffRepository staffRepository = StaffRepository();

  AcademicSubjectResponse? _academicSubjectResponse;
  StudentSubjectResponse? _studentSubjectResponse;
  AcademicTeacherResponse? _academicTeacherResponse;
  StudentLmsSubjectResponse? _studentLmsSubjectResponse;
  ClassScheduleResponse? _classScheduleResponse;
  StudentFinanceResponse? _financeResponse;
  StaffScheduleResponse? _staffScheduleResponse;
  StaffCafeteria? _staffCafeteria;

  AcademicSubjectResponse? get academicSubjectResponse =>
      _academicSubjectResponse;
  StudentSubjectResponse? get studentSubjectResponse => _studentSubjectResponse;
  AcademicTeacherResponse? get academicTeacherResponse =>
      _academicTeacherResponse;
  StudentLmsSubjectResponse? get studentLmsSubjectResponse =>
      _studentLmsSubjectResponse;
  StudentFinanceResponse? get financeResponse => _financeResponse;
  StaffScheduleResponse? get staffScheduleResponse => _staffScheduleResponse;
  StaffCafeteria? get staffCafeteria => _staffCafeteria;

  Future<AcademicSubjectResponse?> getAcademicSubject(
      subjectId, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getAcademicSubject(subjectId,context);
    print("getAcademicSubject result in provider>>${result.toString()}");

    if (!result["isError"]) {
      AcademicSubjectResponse? response = result["value"];

      if (response != null) {
        _academicSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcademicSubject ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _academicSubjectResponse;
  }

  Future<StudentSubjectResponse?> getAcademicStudent(
      sectionId, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getAcademicStudent(sectionId,context);
    print("getAcademicStudent result in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentSubjectResponse? response = result["value"];

      if (response != null) {
        _studentSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcademicStudent ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentSubjectResponse;
  }

  Future<AcademicTeacherResponse?> getAcademicTeacher(
      subjectId, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getAcademicTeacher(subjectId,context);
    print("getAcademicTeacher result in provider>>${result.toString()}");

    if (!result["isError"]) {
      AcademicTeacherResponse? response = result["value"];

      if (response != null) {
        _academicTeacherResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcademicTeacher ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _academicTeacherResponse;
  }

  Future<StudentLmsSubjectResponse?> getAcademicSubjectList(
      subjectId, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getAcademicSubjectList(subjectId,context);
    print("getAcademicSubjectList result in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentLmsSubjectResponse? response = result["value"];

      if (response != null) {
        _studentLmsSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcademicSubjectList ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _studentLmsSubjectResponse;
  }

  Future<ClassScheduleResponse?> getAcademicStudentClassScheduleList(
      String subjectId,
      String date,
      FToast fToast,
      BuildContext context) async {
    Map result = await staffRepository.getAcademicStudentClassScheduleList(
        subjectId, date,context);
    print("getAcademicSubjectList result in provider>>${result.toString()}");

    if (!result["isError"]) {
      ClassScheduleResponse? response = result["value"];

      if (response != null) {
        _classScheduleResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcademicStudentClassScheduleList ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _classScheduleResponse;
  }

  Future<Map?> getAcademicStudentAttendanceProvider(
      String uniq_id, date, FToast fToast, BuildContext context) async {
    Map result =
        await staffRepository.getAcademicStudentAttendance(uniq_id, date,context);

    print("getAcademicStudentAttendance in provider>>${result.toString()}");

    if (!result["isError"]) {
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcademicStudentAttendanceProvider ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<StudentFinanceResponse?> getAcadeamicFeesInvoiceProvider(
      String stud_id, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getAcadeamicFeesInvoice(stud_id,context);

    log("getFeesInvoice  result in provider>>>${result.toString()}");

    if (!result['isError']) {
      StudentFinanceResponse response = result['value'];

      log("getFeesInvoice provider Response>>${response.title}");

      if (response != null) {
        _financeResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAcadeamicFeesInvoiceProvider ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _financeResponse;
  }

  Future<StaffScheduleResponse?> staffScheduleTimeTable(
      String studId, String date, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.staffScheduleTimeTable(studId, date,context);

    log("staffScheduleTimeTable  result in provider>>>${result.toString()}");

    if (!result['isError']) {
      StaffScheduleResponse response = result['value'];

      log("staffScheduleTimeTable provider Response>> ID ${response.sectionId}");

      if (response != null) {
        _staffScheduleResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF staffScheduleTimeTable ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _staffScheduleResponse;
  }

  Future<StaffCafeteria?> getStaffCafeteria(
      String date, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.staffCafeteria(date,context);

    log("staffScheduleTimeTable  result in provider>>>${result.toString()}");

    if (!result['isError']) {
      StaffCafeteria response = result['value'];

      log("staffScheduleTimeTable provider Response>> ID ${response.cafeteriaList}");

      if (response != null) {
        _staffCafeteria = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getStaffCafeteria ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _staffCafeteria;
  }
}
