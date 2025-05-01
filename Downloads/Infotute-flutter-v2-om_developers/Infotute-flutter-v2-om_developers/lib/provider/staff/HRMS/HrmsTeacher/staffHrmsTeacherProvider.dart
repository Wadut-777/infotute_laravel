// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsStaff/hrmsStaffList.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsTeacher/hrmsTeacherMytaskschedule.dart';

import '../../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherLibrary.dart';
import '../../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';

class StaffHrmsTeacherProvider extends ChangeNotifier {
  StaffRepository staffRepository = StaffRepository();

  TeacherStaffListResponse? _teacherStaffListResponse;
  HrmsStaffListResponse? _hrmsStaffListResponse;
  HrmsTeacherMyTaskScheduleResponse? _hrmsTeacherMyTaskScheduleResponse;
  HrmsTeacherLibraryResponse? _hrmsTeacherLibraryResponse;

  TeacherStaffListResponse? get teacherStaffListResponse =>
      _teacherStaffListResponse;
  HrmsTeacherMyTaskScheduleResponse? get hrmsTeacherMyTaskScheduleResponse =>
      _hrmsTeacherMyTaskScheduleResponse;

  HrmsStaffListResponse? get hrmsStaffListResponse => _hrmsStaffListResponse;
  HrmsTeacherLibraryResponse? get hrmsTeacherLibraryResponse =>
      _hrmsTeacherLibraryResponse;

  Future<TeacherStaffListResponse?> getHrmsTeacherList(
      BuildContext context, FToast fToast) async {
    Map result = await staffRepository.getHrmsTeacherList(context);
    print("getHrmsTeacherList result in provider >>>${result.toString()}");

    if (!result['isError']) {
      TeacherStaffListResponse response = result['value'];

      if (response != null) {
        _teacherStaffListResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getHrmsTeacherList ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _teacherStaffListResponse;
  }

  Future<HrmsStaffListResponse?> getHrmsStaffList(
      BuildContext context, FToast fToast) async {
    Map result = await staffRepository.getHrmsTeacherList(context);
    log("getHrmsStaffList result in provider >>>${result.toString()}");

    if (!result['isError']) {
      HrmsStaffListResponse response = result['value'];

      if (response != null) {
        _hrmsStaffListResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        /*Navigator.pushReplacement(
          context,
          CustomRoute(
            builder: (context) => LoginScreen(isLogin: false),
          ),
        );*/
        Map result = await staffRepository.refreshToken(context);
        log("REFF getHrmsStaffList ${result['access']}");
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _hrmsStaffListResponse;
  }

  Future<HrmsTeacherMyTaskScheduleResponse?> getHrmsTeacherMyTaskSchedule(
      BuildContext context, FToast fToast, String date, String id) async {
    Map result = await staffRepository.getTeacherMyScheduleTask(date, id,context);
    log("getHrmsTeacherMyTaskSchedule result in provider >>>${result.toString()}");

    if (!result['isError']) {
      HrmsTeacherMyTaskScheduleResponse response = result['value'];

      if (response != null) {
        _hrmsTeacherMyTaskScheduleResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        /* Navigator.pushReplacement(
          context,
          CustomRoute(
            builder: (context) => LoginScreen(isLogin: false),
          ),
        );*/
        Map result = await staffRepository.refreshToken(context);
        log("REFF getHrmsTeacherMyTaskSchedule ${result['access']}");
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _hrmsTeacherMyTaskScheduleResponse;
  }

  // Future<HrmsTeacherLibraryResponse?> getHrmsLibraryInfo(
  //     String uniq_id, FToast fToast, BuildContext context) async {
  //   Map result = await staffRepository.getHrmsLibarayInfo(uniq_id);
  //
  //   print("getLibraryInfo in provider> Staff Hrms ${result.toString()}");
  //   if (!result["isError"]) {
  //     HrmsTeacherLibraryResponse? response = result["value"];
  //
  //     if (response != null) {
  //       _hrmsTeacherLibraryResponse = response;
  //       print(
  //           "getLibraryInfo user type>>${_hrmsTeacherLibraryResponse!.issuedBook}");
  //     }
  //   } else {
  //     if (result['value'] == "Given token not valid for any token type") {
  //       Navigator.pushReplacement(context,
  //           CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
  //     } else {
  //       ToastUtils.showToast(result['value'], fToast);
  //     }
  //   }
  //   notifyListeners();
  //
  //   return _hrmsTeacherLibraryResponse;
  // }

  Future<Map?> getHrmsTeacherAttendance(
      String date, String id, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getHrmsStaffTeacherAttendance(date, id,context);

    print("getHrmsTeacherAttendance in provider>>${result.toString()}");

    if (!result["isError"]) {
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getHrmsTeacherAttendance ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }
}
