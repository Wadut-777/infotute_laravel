// ignore_for_file: use_build_context_synchronously

import 'dart:io';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/Approvals/ApproveCountResponse.dart';
import 'package:infotute_app/models/Teacher/Approvals/identity/IdentityImageResponse.dart';
import 'package:infotute_app/models/Teacher/Approvals/leave/LeaveApproveResponse.dart';
import 'package:infotute_app/models/Teacher/ElectiveMil/electiveMilResponse.dart';
import 'package:infotute_app/models/Teacher/Regularize/regularize.dart';
import 'package:infotute_app/models/permissionCheck/PermissionCheckResponse.dart';

class TeacherApprovalProvider extends ChangeNotifier {
  TeacherRepository teacherRepository = TeacherRepository();

  PermissionCheckResponse? _permissionCheckResponse;
  ApproveCountResponse? _approveCountResponse;
  IdentityImageResponse? _identityImageResponse;
  LeaveApproveResponse? _leaveApproveResponse;
  RegularizationResponse? _regularizationResponse;
  ElectiveMilModel? _electiveMilModel;

  ElectiveMilModel? get electiveMilModel => _electiveMilModel;
  PermissionCheckResponse? get permissionCheckResponse =>
      _permissionCheckResponse;
  ApproveCountResponse? get approveCountResponse => _approveCountResponse;
  IdentityImageResponse? get identityImageResponse => _identityImageResponse;
  LeaveApproveResponse? get leaveApproveResponse => _leaveApproveResponse;
  RegularizationResponse? get regularizationResponse => _regularizationResponse;

  Future<PermissionCheckResponse?> checkPermission(
      BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.checkPermission(context,"[identity,regularization,leave-student,teacher/staff,visitor,reconciliation]");

    print("checkPermission result in provider >>>${result.toString()}");

    if (!result['isError']) {
      PermissionCheckResponse response = result['value'];

      if (response != null) {
        _permissionCheckResponse = response;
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
    return _permissionCheckResponse;
  }

  Future<ApproveCountResponse?> getApproveCountList(
      BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.getApprovalCountList(context);
    print("getApproveCountList result in provider >>>${result.toString()}");

    if (!result['isError']) {
      ApproveCountResponse response = result['value'];

      if (response != null) {
        _approveCountResponse = response;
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
    return _approveCountResponse;
  }

  Future<IdentityImageResponse?> getIdentityImage(
      BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.getIdentityImage(context);
    print("getIdentityImage result in provider >>>${result.toString()}");

    if (!result['isError']) {
      IdentityImageResponse response = result['value'];

      if (response != null) {
        _identityImageResponse = response;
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
    return _identityImageResponse;
  }

  void postVerificationPhoto(image, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.postVerificationPhoto(image,context);
    print("postVerificationPhoto data ${result}");
    /* if (result != null) {
      print("postVerificationPhoto in provider >>${result}");

      ToastUtils.showToast(result.toString(), fToast);

      Future.delayed(Duration(seconds: 2), () {
        Navigator.of(context).pop(true);
      });

      // print("result in provider >>${result.toString()}");
    } else {
      print("result in else provider>>>${result.toString()}");
      ToastUtils.showToast(result.toString(), fToast);
    }*/
    if (!result["isError"]) {
      Map? response = result["value"];

      print(
          "response in provider postVerificationPhoto>>${response!['message']}");
      if (response != null) {
        ToastUtils.showToast(response['message'].toString(), fToast);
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

  void identityImageStatus(
      String id, BuildContext context, FToast fToast, bool isApprove) async {
    Map result = await teacherRepository.identityImageStatus(id,context, isApprove);
    print("identityImageStatus result in provider >>>${result.toString()}");

    if (!result['isError']) {
      // IdentityImageResponse response = result['value'];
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

  Future<LeaveApproveResponse?> getLeaveApprove(
      BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.getLeaveApprove(context);
    print("getLeaveApprove result in provider >>>${result.toString()}");

    if (!result['isError']) {
      LeaveApproveResponse response = result['value'];

      if (response != null) {
        _leaveApproveResponse = response;
      }
    } else {
      _leaveApproveResponse = null;
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _leaveApproveResponse;
  }

  Future<Map?> acceptLeaveRequestForStdNew(
      BuildContext context, FToast fToast,String userId,String leaveRequestId, Map leaveStatus) async {
    Map result = await teacherRepository.acceptLeaveRequestForStdNew(context,userId,leaveRequestId,leaveStatus);
    print("getLeaveApprove result in provider >>>${result.toString()}");
    Map response = {};
    if (!result['isError']) {
      response = result['value'];
      ToastUtils.showToast(result['value']['message'], fToast);
      Navigator.pop(context);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return response;
  }

  Future<RegularizationResponse?> getRegularization(
      BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.getRegularization(context);
    print("getRegularization result in provider >>>${result.toString()}");

    if (!result['isError']) {
      RegularizationResponse response = result['value'];

      if (response != null) {
        _regularizationResponse = response;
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
    return _regularizationResponse;
  }

  Future<ElectiveMilModel?> getElectiveMilData(String classId, String sectionId,
      BuildContext context, FToast fToast) async {
    Map result = await teacherRepository.getElectiveMilData(classId, sectionId,context);
    print("getElectiveMilData result in provider >>>${result.toString()}");

    if (!result['isError']) {
      ElectiveMilModel response = result['value'];

      if (response != null) {
        _electiveMilModel = response;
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
    return _electiveMilModel;
  }
}
