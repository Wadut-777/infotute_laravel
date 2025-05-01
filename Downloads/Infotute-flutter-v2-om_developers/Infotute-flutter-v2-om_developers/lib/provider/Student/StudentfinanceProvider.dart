// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentFeesPaymentRequestResponse.dart';
import 'package:infotute_app/models/student/StudentFinanaceDetailResponse.dart';
import 'package:infotute_app/models/student/StudentFinanceResponse.dart';
import 'package:infotute_app/models/student/StudentFinanceSummeryResponse.dart';

class StudentFinanceProvider extends ChangeNotifier {
  StudentRepository studentRepository = StudentRepository();

  StudentFinanceResponse? _financeResponse;
  StudentFinanceDetailResponse? _financeDetailResponse;
  StudentFinanceSummeryResponse? _summeryResponse;
  StudentFeesPaymentRequestResponse? _paymentRequestResponse;

  StudentFinanceResponse? get financeResponse => _financeResponse;
  StudentFinanceDetailResponse? get financeDetailResponse =>
      _financeDetailResponse;
  StudentFinanceSummeryResponse? get summeryResponse => _summeryResponse;
  StudentFeesPaymentRequestResponse? get paymentRequestResponse =>
      _paymentRequestResponse;

  Future<StudentFinanceResponse?> getFeesInvoice(
      String stud_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getFeesInvoice(stud_id,context);

    if (kDebugMode) {
      print("getFeesInvoice  result in provider>>>${result.toString()}");
    }

    if (!result['isError']) {
      StudentFinanceResponse response = result['value'];
      if (kDebugMode) {
        print("getFeesInvoice provider Response>>${response.title}");
      }

      if (response != null) {
        _financeResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _financeResponse;
  }

  Future<StudentFinanceDetailResponse?> getFeesDetail(
      String stud_id, fees_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getFeesDetail(stud_id, fees_id,context);
    if (kDebugMode) {
      print("get FeesDetail result in provider>>${result.toString()}");
    }

    if (!result['isError']) {
      StudentFinanceDetailResponse response = result['value'];
      if (kDebugMode) {
        print("getFeesDetail provider Response>>${response.title}");
      }

      if (response != null) {
        _financeDetailResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _financeDetailResponse;
  }

  Future<StudentFinanceSummeryResponse?> getFinanceSummery(
      String uniq_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getFinanceSummery(uniq_id,context);
    print("get getFinanceSummery result in provider>>${result.toString()}");

    if (!result['isError']) {
      StudentFinanceSummeryResponse response = result['value'];
      print("getFinanceSummery provider Response>>${response}");

      if (response != null) {
        _summeryResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _summeryResponse;
  }

  Future<StudentFeesPaymentRequestResponse?> getPaymentRequest(
      String invoice_id,
      String webUrl,
      FToast fToast,
      BuildContext context) async {
    Map result = await studentRepository.getPaymentRequest(invoice_id, webUrl,context);

    log("get getPaymentRequest ${result['value']}");
    print("get getPaymentRequest result in provider>>${result.toString()}");
    StudentFeesPaymentRequestResponse? response;

    if (!result['isError']) {
      response = result['value'];
      print("getPaymentRequest provider Response>>${response!.status}");
      ToastUtils.showToast("${response.status}", fToast);
      if (response != null) {
        _paymentRequestResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _paymentRequestResponse;
  }

  Future<String?> sendFurl(
      String furl,
      FToast fToast,
      BuildContext context) async {
    Map result = await studentRepository.sendFurl(furl,context);

    if (!result['isError']) {

    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return "";
  }

  Future<StudentFeesPaymentRequestResponse?> getPaymentRequestMulti(
      String invoice_id,
      String webUrl,
      FToast fToast,
      BuildContext context) async {
    Map result = await studentRepository.getPaymentRequestMulti(invoice_id, webUrl,context);

    log("get getPaymentRequest ${result['value']}");
    print("get getPaymentRequest result in provider>>${result.toString()}");
    StudentFeesPaymentRequestResponse? response;

    if (!result['isError']) {
      response = result['value'];
      print("getPaymentRequest provider Response>>${response!.status}");
      ToastUtils.showToast("${response.status}", fToast);
      if (response != null) {
        _paymentRequestResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _paymentRequestResponse;
  }

  Future<StudentFeesPaymentRequestResponse?> getPaymentRequestRange(
      String rangeId,
      String studId,
      String webUrl,
      FToast fToast,
      BuildContext context) async {
    Map result = await studentRepository.getPaymentRequestRange(rangeId,studId,webUrl,context);

    log("get getPaymentRequest ${result['value']}");
    print("get getPaymentRequest result in provider>>${result.toString()}");
    StudentFeesPaymentRequestResponse? response;

    if (!result['isError']) {
      response = result['value'];
      print("getPaymentRequest provider Response>>${response!.status}");
      ToastUtils.showToast("${response.status}", fToast);
      if (response != null) {
        _paymentRequestResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _paymentRequestResponse;
  }
}
