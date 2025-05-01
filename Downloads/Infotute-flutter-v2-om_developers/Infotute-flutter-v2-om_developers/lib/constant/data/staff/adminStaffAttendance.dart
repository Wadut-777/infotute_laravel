import 'dart:convert';
import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:http/http.dart';
import 'package:infotute_app/constant/network/networkAvailablity.dart';
import 'package:infotute_app/models/staff/Attendance/Staff%20Attendance/StaffAttendanceFullDetailsResponse.dart';
import 'package:infotute_app/models/staff/Attendance/Students%20Attendance/StudentAttendanceFullDetailsResponse.dart';
import 'package:infotute_app/models/staff/Attendance/Teacher%20Attendance/TeacherAttendanceFullDetailsResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../models/staff/Attendance/Students Attendance/StudentAdminAttendanceResponse.dart';
import '../../service_constant.dart';
import 'package:dio/dio.dart' as d;

class AdminStaffAttendanceRepositery {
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
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getAdminStaffAttendance(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/admin-staff-attendance/$date/");
        print("getAdminStaffAttendance url>>>${url}");
        response = await dio.get("$baseUrl/infotute/admin-staff-attendance/$date/", options: d.Options(headers: header));
        print("getAdminStaffAttendance Response body>>>${response.data}");
        if (response.statusCode == 200) {
          StaffAttendanceFullDetailsResponse
              staffAttendanceFullDetailsResponse =
              StaffAttendanceFullDetailsResponse.fromJson(
                  response.data);
          return resultInApi(staffAttendanceFullDetailsResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAdminStaffAttendance(date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> postAdminStaffAttendance(
      String finalDate, Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/admin-staff-attendance/$finalDate/");
        print("postAdminStaffAttendance url>>$url");
        response = await dio.post("$baseUrl/infotute/admin-staff-attendance/$finalDate/", options: d.Options(headers: header), data: requestBody);
        print("postAdminStaffAttendance response body>>${response.data}");

        if (response.statusCode == 201) {
          return resultInApi(response.data, false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            postAdminStaffAttendance(finalDate,requestBody,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getAdminTeacherAttendance(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url =
            Uri.parse("$baseUrl/infotute/admin-teacher-attendance/$date/");
        print("getAdminTeacherAttendance url>>>${url}");
        response = await dio.get("$baseUrl/infotute/admin-teacher-attendance/$date/",  options: d.Options(headers: header));
        print("getAdminTeacherAttendance Response body>>>${response.data}");
        log("REsss ${response.statusCode}");

        if (response.statusCode == 200) {
          TeacherAttendanceFullDetailsResponse teacherAttendanceFullResponse =
              TeacherAttendanceFullDetailsResponse.fromJson(
                  response.data);
          log("AFSF $teacherAttendanceFullResponse");
          return resultInApi(teacherAttendanceFullResponse, false);
        } else {
          log("EELSEE ");
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAdminTeacherAttendance(date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> postAdminTeacherAttendance(
      String finalDate, Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/admin-teacher-attendance/$finalDate/");
        print("postAdminStaffAttendance url>>$url");
        response = await dio.post("$baseUrl/infotute/admin-teacher-attendance/$finalDate/", options: d.Options(headers: header), data: requestBody);
        print("postAdminStaffAttendance response body>>${response.data}");

        if (response.statusCode == 201) {
          return resultInApi(response.data, false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            postAdminTeacherAttendance(finalDate,requestBody,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getStudentsAdminClasses(String finalDate,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/adminclasses/$finalDate/");
        print("getStudentsAdminClasses url>>$url");
        response = await dio.get("$baseUrl/infotute/adminclasses/$finalDate/", options: d.Options(headers: header));

        print("getStudentsAdminClasses response body>>${response.data}");

        if (response.statusCode == 200) {
          StudentsAttendanceFullDetailsResponse subjectResponse =
              StudentsAttendanceFullDetailsResponse.fromJson(
                  response.data);
          return resultInApi(subjectResponse, false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStudentsAdminClasses(finalDate,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getStudentsAdminAttendance(String uniq_id, String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/admin-student-attendance/$uniq_id/$date/day/");
        print("getStudentsAdminAttendance url>>>$url");
        response = await dio.get("$baseUrl/infotute/admin-student-attendance/$uniq_id/$date/day/",  options: d.Options(headers: header));
        print("getStudentsAdminAttendance Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentAdminAttendanceResponse attendanceResponse =
              StudentAdminAttendanceResponse.fromJson(
                  response.data);
          return resultInApi(attendanceResponse, false);
        } else if (response.statusCode == 500) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStudentsAdminAttendance(uniq_id,date,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> postStudentsAdminAttendance(
      String uniqueID, String finalDate, Map requestBody,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/admin-student-attendance/$uniqueID/$finalDate/day/");
        print("postStudentsAdminAttendance url>>$url");
        response = await dio.post("$baseUrl/infotute/admin-student-attendance/$uniqueID/$finalDate/day/", options: d.Options(headers: header), data: requestBody);
        print("postStudentsAdminAttendance response body>>${response.data}");

        if (response.statusCode == 201) {
          return resultInApi(response.data, false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            postStudentsAdminAttendance(uniqueID,finalDate,requestBody,context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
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

resultInApi(var value, var isError) {
  Map<String, dynamic> map = {"isError": isError, "value": value};
  return map;
}
