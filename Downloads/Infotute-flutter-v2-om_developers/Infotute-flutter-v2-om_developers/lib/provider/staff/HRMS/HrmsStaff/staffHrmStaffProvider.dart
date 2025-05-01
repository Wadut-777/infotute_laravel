// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsStaff/hrmsStaffList.dart';

import '../../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';

class StaffHrmsStaffProvider extends ChangeNotifier {
  StaffRepository staffRepository = StaffRepository();

  HrmsStaffListResponse? _hrmsStaffListResponse;

  HrmsStaffListResponse? get hrmsStaffListResponse => _hrmsStaffListResponse;

  Future<HrmsStaffListResponse?> getHrmsStaffList(
      BuildContext context, FToast fToast) async {
    Map result = await staffRepository.getHrmsStaffList(context);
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

  Future<Map?> getHrmsStaffAttendance(
      String date, String id, FToast fToast, BuildContext context) async {
    Map result = await staffRepository.getHrmsStaffAttendance(date, id,context);

    print("getHrmsStaffAttendance in provider>>${result.toString()}");

    if (!result["isError"]) {
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
        Map result = await staffRepository.refreshToken(context);
        log("REFF getHrmsStaffAttendance ${result['access']}");
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }
}
