import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:http/http.dart';
import 'package:infotute_app/constant/network/networkAvailablity.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../models/staff/Home/Revenues Models/CashPayment.dart';
import '../../../service_constant.dart';
import '../staffrepository.dart';
import 'package:dio/dio.dart' as d;


class HomeRevenueRepositery {
  String? baseUrl;
  d.Dio dio = d.Dio(
      d.BaseOptions(
        receiveDataWhenStatusError: true,
        connectTimeout: const Duration(seconds: 20), // 20 seconds
        receiveTimeout: const Duration(seconds: 20), // 20 seconds
      )
  );

  Future<int> getUrl() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    baseUrl = sharedPreferences.getString(ServiceConstant.baseUrl);
    return await isNetworkAvailable(true);
    return 0;
  }

  Future<Map> getCashPaymentData(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/admin-finance-details/cash/$date/");
        print("getCashPaymentData url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-finance-details/cash/$date/", options: d.Options(headers: header));
        print("getCashPaymentData response body>>${result.data}");

        if (result.statusCode == 200) {
          CashPaymentResponse cashPaymentResponse =
              CashPaymentResponse.fromJson(result.data);
          return resultInApi(cashPaymentResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getCashPaymentData(date, context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.message.toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> refreshExpiredToken(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? refToken = preferences.getString(ServiceConstant.refreshToken);
        Uri url = Uri.parse("$baseUrl/infotute/refreshtoken/");
        print("getAdminDashBoard url>>$url");

        result = await dio.post(
          "$baseUrl/infotute/refreshtoken/",
          data: {
            "refresh": refToken,
          },
        );
        print("refreshToken statusCode>>${result.statusCode}");

        print("refreshToken response body>>${result.data}");

        if (result.statusCode == 200) {
          preferences.setString(ServiceConstant.token, result.data['access']);

          return result.data;
        } else if (result.statusCode == 203) {
          return resultInApi(result.data['detail'], true);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            refreshExpiredToken(context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.message.toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getOnlinePaymentData(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/admin-finance-details/online/$date/");
        print("getOnlinePaymentData url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-finance-details/online/$date/", options: d.Options(headers: header));
        print("getOnlinePaymentData response body>>${result.data}");

        if (result.statusCode == 200) {
          CashPaymentResponse cashPaymentResponse =
              CashPaymentResponse.fromJson(result.data);
          return resultInApi(cashPaymentResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getOnlinePaymentData(date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.message.toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getCreditCardPaymentData(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/admin-finance-details/credit_card/$date/");
        print("getCreditCardPaymentData url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-finance-details/credit_card/$date/", options: d.Options(headers: header));
        print("getCreditCardPaymentData response body>>${result.data}");

        if (result.statusCode == 200) {
          CashPaymentResponse cashPaymentResponse =
              CashPaymentResponse.fromJson(result.data);
          return resultInApi(cashPaymentResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getCreditCardPaymentData(date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.message.toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getDebitCardPaymentData(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/admin-finance-details/debit_card/$date/");
        print("getDebitCardPaymentData url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-finance-details/debit_card/$date/",options: d.Options(headers: header));
        print("getDebitCardPaymentData response body>>${result.data}");

        if (result.statusCode == 200) {
          CashPaymentResponse cashPaymentResponse =
              CashPaymentResponse.fromJson(result.data);
          return resultInApi(cashPaymentResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getDebitCardPaymentData(date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.message.toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getUpiPaymentData(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/admin-finance-details/upi/$date/");
        print("getUpiPaymentData url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-finance-details/upi/$date/", options: d.Options(headers: header));
        print("getUpiPaymentData response body>>${result.data}");

        if (result.statusCode == 200) {
          CashPaymentResponse cashPaymentResponse =
              CashPaymentResponse.fromJson(result.data);
          return resultInApi(cashPaymentResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getUpiPaymentData(date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.message.toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  showDialogConnectTimeOut(BuildContext context, VoidCallback onRetryPress) {
    return showDialog(
        context: context,
        builder: (context) {
          return AlertDialog(
            title: const Text(
                "Whoops..! \n\nSlow or no internet connection detected. Please check and retry."),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(context);
                },
                child: const Text("NO"),
              ),
              TextButton(
                onPressed: onRetryPress,
                child: const Text("Retry"),
              ),
            ],
          );
        });
  }
}
