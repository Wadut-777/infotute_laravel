// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/staff/Approval/Reconciliation/StaffReconciliationResponse.dart';
import 'package:infotute_app/models/staff/Approval/StaffApprovalCountResponse.dart';

import '../../../models/staff/Approval/ReconciliationDeatils/ReconciliationDetailsResponse.dart';

class StaffApprovalProvider extends ChangeNotifier {
  StaffRepository staffRepository = StaffRepository();

  StaffApprovalCountResponse? _staffApprovalCountResponse;
  StaffReconciliationResponse? _staffReconciliationResponse;
  GetReconciliationDetailsResponse? _reconciliationDetailsResponse;
  StaffApprovalCountResponse? get staffApprovalCountResponse =>
      _staffApprovalCountResponse;
  StaffReconciliationResponse? get staffReconciliationResponse =>
      _staffReconciliationResponse;
  GetReconciliationDetailsResponse? get reconciliationDetailsResponse =>
      _reconciliationDetailsResponse;

  Future<StaffApprovalCountResponse?> getApproveCountList(
      BuildContext context, FToast fToast) async {
    Map result = await staffRepository.getApprovalCountList(context);
    print("getApproveCountList result in provider >>>${result.toString()}");

    if (!result['isError']) {
      StaffApprovalCountResponse response = result['value'];

      if (response != null) {
        _staffApprovalCountResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getApproveCountList ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _staffApprovalCountResponse;
  }

  Future<StaffReconciliationResponse?> getReconciliation(
      BuildContext context, FToast fToast) async {
    Map result = await staffRepository.getReconciliation(context);
    print("getReconciliation result in provider >>>${result.toString()}");

    if (!result['isError']) {
      StaffReconciliationResponse response = result['value'];

      if (response != null) {
        _staffReconciliationResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getReconciliation ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _staffReconciliationResponse;
  }

  Future<GetReconciliationDetailsResponse?> getReconciliationDetails(
      BuildContext context, FToast fToast, String id) async {
    Map result = await staffRepository.getReconciliationDetails(id,context);
    print("getReconciliation result in provider >>>${result.toString()}");

    if (!result['isError']) {
      GetReconciliationDetailsResponse response = result['value'];

      if (response != null) {
        _reconciliationDetailsResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getReconciliationDetails ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _reconciliationDetailsResponse;
  }
}
