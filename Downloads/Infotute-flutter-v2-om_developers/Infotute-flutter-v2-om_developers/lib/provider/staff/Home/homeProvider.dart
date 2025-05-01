// ignore_for_file: use_build_context_synchronously

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/models/staff/Home/adminDashboardResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../Ui/login/loginScreen.dart';
import '../../../constant/data/staff/HomeRevenueRepositery/HomeRevenueRepositery.dart';
import '../../../constant/data/staff/staffrepository.dart';
import '../../../constant/route/customRoute.dart';
import '../../../constant/service_constant.dart';
import '../../../constant/toast.dart';
import '../../../models/staff/Home/Revenues Models/CashPayment.dart';

class StaffHomeProvider extends ChangeNotifier {
  StaffRepository staffRepository = StaffRepository();
  HomeRevenueRepositery homeRevenueRepositery = HomeRevenueRepositery();

  AdminDashboardResponse? _adminDashboardResponse;
  CashPaymentResponse? _cashPaymentResponse;

  AdminDashboardResponse? get adminDashboardResponse => _adminDashboardResponse;
  CashPaymentResponse? get cashPaymentResponse => _cashPaymentResponse;

  Future<AdminDashboardResponse?> getAdminDashboard(
      FToast fToast, BuildContext context, String date) async {
    Map result = await staffRepository.getAdminDashBoard(date,context);
    print("getAdminDashboard result in provider>>${result.toString()}");
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();

    if (!result["isError"]) {
      AdminDashboardResponse? response = result["value"];

      if (response != null) {
        _adminDashboardResponse = response;
      }
      sharedPreferences.setString(ServiceConstant.staff2Info, jsonEncode(response));
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getAdminDashboard${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        log("message $result");
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _adminDashboardResponse;
  }

  Future<CashPaymentResponse?> getCashPaymentData(
      FToast fToast, BuildContext context, String date) async {
    Map result = await homeRevenueRepositery.getCashPaymentData(date,context);
    print("getCashPaymentData result in provider>>${result.toString()}");

    if (!result["isError"]) {
      CashPaymentResponse? response = result["value"];

      if (response != null) {
        _cashPaymentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getCashPaymentData${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _cashPaymentResponse;
  }

  Future<CashPaymentResponse?> getOnlinePaymentData(
      FToast fToast, BuildContext context, String date) async {
    Map result = await homeRevenueRepositery.getOnlinePaymentData(date,context);
    print("getOnlinePaymentData result in provider>>${result.toString()}");

    if (!result["isError"]) {
      CashPaymentResponse? response = result["value"];

      if (response != null) {
        _cashPaymentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getOnlinePaymentData${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _cashPaymentResponse;
  }

  Future<CashPaymentResponse?> getCreditCardPaymentData(
      FToast fToast, BuildContext context, String date) async {
    Map result = await homeRevenueRepositery.getCreditCardPaymentData(date,context);
    print("getCreditCardPaymentData result in provider>>${result.toString()}");

    if (!result["isError"]) {
      CashPaymentResponse? response = result["value"];

      if (response != null) {
        _cashPaymentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getCreditCardPaymentData ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _cashPaymentResponse;
  }

  Future<CashPaymentResponse?> getDebitCardPaymentData(
      FToast fToast, BuildContext context, String date) async {
    Map result = await homeRevenueRepositery.getDebitCardPaymentData(date,context);
    print("getDebitCardPaymentData result in provider>>${result.toString()}");

    if (!result["isError"]) {
      CashPaymentResponse? response = result["value"];

      if (response != null) {
        _cashPaymentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getDebitCardPaymentData ${result['access']}");
        /* Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _cashPaymentResponse;
  }

  Future<CashPaymentResponse?> getUpiPaymentData(
      FToast fToast, BuildContext context, String date) async {
    Map result = await homeRevenueRepositery.getUpiPaymentData(date,context);
    print("getDebitCardPaymentData result in provider>>${result.toString()}");

    if (!result["isError"]) {
      CashPaymentResponse? response = result["value"];

      if (response != null) {
        _cashPaymentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Map result = await staffRepository.refreshToken(context);
        log("REFF getUpiPaymentData ${result['access']}");
        /*Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));*/
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _cashPaymentResponse;
  }
}
