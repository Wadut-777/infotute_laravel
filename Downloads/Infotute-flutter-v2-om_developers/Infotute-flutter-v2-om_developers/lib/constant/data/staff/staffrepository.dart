import 'dart:convert';
import 'dart:developer';

import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:http/http.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/models/staff/Academic/subjects/AcademicSubjectResponse.dart';
import 'package:infotute_app/models/staff/Academic/teacher/AcademicTeacherResponse.dart';
import 'package:infotute_app/models/staff/Approval/Reconciliation/StaffReconciliationResponse.dart';
import 'package:infotute_app/models/staff/Approval/ReconciliationDeatils/ReconciliationDetailsResponse.dart';
import 'package:infotute_app/models/staff/Approval/StaffApprovalCountResponse.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsStaff/hrmsStaffList.dart';
import 'package:infotute_app/models/staff/Home/adminDashboardResponse.dart';
import 'package:infotute_app/models/staff/Schedule/staffScedhuleResponse.dart';
import 'package:infotute_app/models/staff/Staff%20Dashboard/StaffCafeteria.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:infotute_app/models/staff/activeUser/ActiveUserResponse.dart';
import 'package:infotute_app/models/student/ClassScheduleResponse.dart';
import 'package:infotute_app/models/student/StudentFinanceResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';
import '../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherMytaskschedule.dart';
import '../../../models/student/StudentLms/StudentLmsSubjectResponse.dart';
import '../../network/networkAvailablity.dart';
import 'package:dio/dio.dart' as d;


String sessionName = '';
String className = '';

class StaffRepository {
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

  Future<Map> refreshToken(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? refToken = preferences.getString(ServiceConstant.refreshToken);

        // Map<String, String> header = {"Authorization": "Bearer $token"};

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
            refreshToken(context);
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

  Future<Map> getAdminDashBoard(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/admindashboard/$date/");
        print("getAdminDashBoard url>>${url}");

        result = await dio.get("$baseUrl/infotute/admindashboard/$date/", options: d.Options(headers: header));
        print("getAdminDashBoard statusCode>>${result.statusCode}");

        print("getAdminDashBoard response body>>${result.data}");

        if (result.statusCode == 200) {
          AdminDashboardResponse adminDashboardResponse =
              AdminDashboardResponse.fromJson(result.data);
          return resultInApi(adminDashboardResponse, false);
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
            getAdminDashBoard(date,context);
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

  Future<Map> getStaffInfo(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/staffdashboard/");
        print("getStaffInfo url>>${url}");
        result = await dio.get("$baseUrl/infotute/staffdashboard/",options: d.Options(headers: header));
        print("getStaffInfo response body>>${result.data}");

        if (result.statusCode == 200) {
          StaffResponse staffResponse =
              StaffResponse.fromJson(result.data);
          return resultInApi(staffResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStaffInfo(context);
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

  Future<Map> getActiveUser(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/admin-online-status-details/");
        print("getActiveUser url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-online-status-details/", options: d.Options(headers: header));
        print("getActiveUser response body>>${result.data}");

        if (result.statusCode == 200) {
          ActiveUserResponse activeUserResponse =
              ActiveUserResponse.fromJson(result.data);
          return resultInApi(activeUserResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getActiveUser(context);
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

  Future<Map> getAcademicSubject(String subjectId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/admin-subjects/$subjectId/");

        print("getAcademicSubject url>>${subjectId}");
        result = await dio.get("$baseUrl/infotute/admin-subjects/$subjectId/", options: d.Options(headers: header));
        print("getAcademicSubject response body>>${result.data}");

        if (result.statusCode == 200) {
          log("Admin Subjects ${result.data}");
          AcademicSubjectResponse subjectResponse =
              AcademicSubjectResponse.fromJson(result.data);
          return resultInApi(subjectResponse, false);
        } else if (result.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAcademicSubject(subjectId, context);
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

  Future<Map> getAcademicStudent(String sectionId,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/admin-students/$sectionId/");
        print("getAcademicSStudent url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-students/$sectionId/", options: d.Options(headers: header));
        print("getAcademicSStudent response body>>${result.data}");

        if (result.statusCode == 200) {
          StudentSubjectResponse studentSubjectResponse =
              StudentSubjectResponse.fromJson(result.data);
          return resultInApi(studentSubjectResponse, false);
        } else if (result.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           getAcademicStudent(sectionId, context);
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

  Future<Map> getAcademicTeacher(String sectionId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/admin-teachers/$sectionId/");
        print("getAcademicTeacher url>>${url}");
        result = await dio.get("$baseUrl/infotute/admin-teachers/$sectionId/", options: d.Options(headers: header));
        print("getAcademicTeacher response body>>${result.data}");
        print("getAcademicTeacher response Status>>${result.statusCode}");

        if (result.statusCode == 200) {
          AcademicTeacherResponse teacherResponse =
              AcademicTeacherResponse.fromJson(result.data as Map<String, dynamic>);
          return resultInApi(teacherResponse, false);
        } else if (result.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAcademicTeacher(sectionId, context);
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

  Future<Map> getApprovalCountList(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/approve-count-list/");
        print("getApprovalCountList url>>>${url}");
        response = await dio.get("$baseUrl/infotute/approve-count-list/", options: d.Options(headers: header));
        print("getApprovalCountList Response body>>>${response.data}");
        if (response.statusCode == 200) {
          StaffApprovalCountResponse approveCountResponse =
              StaffApprovalCountResponse.fromJson(response.data);
          return resultInApi(approveCountResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getApprovalCountList(context);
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

  Future<Map> getReconciliation(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/collector-list/");
        print("getReconciliation url>>>${url}");
        response = await dio.get("$baseUrl/infotute/collector-list/", options: d.Options(headers: header));
        print("getReconciliation Response body>>>${response.data}");
        if (response.statusCode == 200) {
          StaffReconciliationResponse reconciliationResponse =
              StaffReconciliationResponse.fromJson(
                  response.data);
          return resultInApi(reconciliationResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getReconciliation(context);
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

  Future<Map> getReconciliationDetails(String id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/reconciliation/$id/");
        print("getReconciliationDetails url>>>${url}");
        response = await dio.get("$baseUrl/infotute/reconciliation/$id/", options: d.Options(headers: header));
        print("getReconciliationDetails Response body>>>${response.data}");
        if (response.statusCode == 200) {
          GetReconciliationDetailsResponse reconciliationResponse =
              GetReconciliationDetailsResponse.fromJson(
                  response.data);
          return resultInApi(reconciliationResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getReconciliationDetails(id, context);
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

  /// HRMS Teacher API's

  Future<Map> getHrmsTeacherList(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/teacher-staff-list/teacher/");
        print("getHrmsTeacherList url>>${url}");
        result = await dio.get("$baseUrl/infotute/teacher-staff-list/teacher/", options: d.Options(headers: header));
        print("getHrmsTeacherList response body>>${result.data}");

        if (result.statusCode == 200) {
          TeacherStaffListResponse teacherStaffListResponse =
              TeacherStaffListResponse.fromJson(result.data);
          return resultInApi(teacherStaffListResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getHrmsTeacherList(context);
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

  Future<Map> getTeacherMyScheduleTask(String date, String id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/mytaskschedule/$date/$id");
        print("getTeacherMyScheduleTask url>>${url}");
        result = await dio.get("$baseUrl/infotute/mytaskschedule/$date/$id", options: d.Options(headers: header));
        print("getTeacherMyScheduleTask response body>>${result.data}");

        if (result.statusCode == 200) {
          HrmsTeacherMyTaskScheduleResponse hrmsTeacherMyTaskScheduleResponse =
              HrmsTeacherMyTaskScheduleResponse.fromJson(
                  result.data);
          return resultInApi(hrmsTeacherMyTaskScheduleResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getTeacherMyScheduleTask(date,id,context);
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

  // Future<Map> getHrmsLibarayInfo(String uniq_id) async {
  //   int internetCheck = await getUrl();
  //   try {
  //     Response response;
  //     SharedPreferences preferences = await SharedPreferences.getInstance();
  //     String? token = preferences.getString(ServiceConstant.token);
  //
  //     Map<String, String> header = {"Authorization": "Bearer $token"};
  //
  //     Uri url = Uri.parse("$baseUrl/infotute/library/$uniq_id");
  //     print("getHrmsLibarayInfo url>>>$url");
  //     response = await get(url, headers: header);
  //     print("getHrmsLibarayInfo Response body>>>${response.body}");
  //
  //     if (response.statusCode == 200) {
  //       Map body = jsonDecode(response.body);
  //       HrmsTeacherMyTaskScheduleResponse hrmsTeacherMyTaskScheduleResponse =
  //           HrmsTeacherMyTaskScheduleResponse.fromJson(
  //               body as Map<String, dynamic>);
  //       return resultInApi(hrmsTeacherMyTaskScheduleResponse, false);
  //     } else {
  //       Map body = jsonDecode(response.body);
  //       print(" getHrmsLibarayInfo library body????${body.toString()}");
  //       return resultInApi(body['message'], true);
  //     }
  //   } catch (e) {
  //     return resultInApi(e.toString(), true);
  //   }
  // }

/*  Future<Map> getHrmsStaffTeacherAttendance(String date, String id) async {
    int internetCheck = await getUrl();
    try {
      Response result;
      SharedPreferences preferences = await SharedPreferences.getInstance();
      String? token = preferences.getString(ServiceConstant.token);

      Map<String, String> header = {"Authorization": "Bearer $token"};

      Uri url = Uri.parse("$baseUrl/infotute/my-attendance/$date/$id");
      print("getHrmsStaffTeacherAttendance url>>${url}");
      result = await get(url, headers: header);
      print("getHrmsStaffTeacherAttendance response body>>${result.body}");

      if (result.statusCode == 200) {
        Map body = jsonDecode(result.body);
        HrmsTeacherMyTaskScheduleResponse hrmsTeacherMyTaskScheduleResponse =
            HrmsTeacherMyTaskScheduleResponse.fromJson(
                body as Map<String, dynamic>);
        return resultInApi(hrmsTeacherMyTaskScheduleResponse, false);
      } else {
        Map body = jsonDecode(result.body);
        return resultInApi(body['detail'], true);
      }
    } catch (e) {
      return resultInApi(e.toString(), true);
    }
  }*/
  Future<Map> getHrmsStaffTeacherAttendance(String date, String id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/my-attendance/$date/$id");
        print("getHrmsStaffTeacherAttendance url>>>${url}");
        response = await dio.get("$baseUrl/infotute/my-attendance/$date/$id", options: d.Options(headers: header));
        print("getHrmsStaffTeacherAttendance Response body>>>${response.data}");

        if (response.statusCode == 200) {
          return resultInApi(response.data, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getHrmsStaffTeacherAttendance(date,id,context);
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

  /// HRMS Teacher API's

  /// HRMS STAFF API's
  Future<Map> getHrmsStaffList(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/teacher-staff-list/staff/");
        print("getHrmsStaffList url>>${url}");
        result = await dio.get("$baseUrl/infotute/teacher-staff-list/staff/", options: d.Options(headers: header));
        print("getHrmsStaffList response body>>${result.data}");

        if (result.statusCode == 200) {
          HrmsStaffListResponse teacherStaffListResponse =
              HrmsStaffListResponse.fromJson(result.data);
          return resultInApi(teacherStaffListResponse, false);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getHrmsStaffList(context);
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

  Future<Map> getHrmsStaffAttendance(String date, String id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/staff-attendance-view/$date/$id");
        print("getHrmsStaffAttendance url>>>${url}");
        response = await dio.get("$baseUrl/infotute/staff-attendance-view/$date/$id", options: d.Options(headers: header));
        print("getHrmsStaffAttendance Response body>>>${response.data}");

        if (response.statusCode == 200) {
          return resultInApi(response.data, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getHrmsStaffAttendance(date,id,context);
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
      String msg ="Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getAcademicSubjectList(String studId,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/subjects/$studId/");
        response = await dio.get("$baseUrl/infotute/subjects/$studId/",  options: d.Options(headers: header));

        log("getAcademicSubjectList StatusCode ${response.data}");
        if (response.statusCode == 200) {
          StudentLmsSubjectResponse lmsSubjectResponse =
              StudentLmsSubjectResponse.fromJson(response.data);
          return resultInApi(lmsSubjectResponse, false);
        } else if (response.statusCode == 500) {
          return resultInApi("Something went wrong", true);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAcademicSubjectList(studId,context);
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

  Future<Map> getAcademicStudentClassScheduleList(
      String studId, String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/classschedule/$studId/$date");
        response = await dio.get("$baseUrl/infotute/classschedule/$studId/$date",  options: d.Options(headers: header));
        log("getAcademicStudentClassScheduleList URL $url");

        if (response.statusCode == 200) {
          log("getAcademicStudentClassScheduleList ${response.data}");
          ClassScheduleResponse classScheduleResponse =
              ClassScheduleResponse.fromJson(response.data);
          return resultInApi(classScheduleResponse, false);
        } else if (response.statusCode == 500) {
          return resultInApi("Internal Server Error", true);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAcademicSubjectList(studId,context);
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

  Future<Map> getAcademicStudentAttendance(String uniq_id, date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/attendance/$uniq_id/$date/day/");
        print("getAcademicStudentAttendance url>>>$url");
        response = await dio.get("$baseUrl/infotute/attendance/$uniq_id/$date/day/",options: d.Options(headers: header));
        print("getAcademicStudentAttendance Response body>>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          /* StudentAttendanceResponse attendanceResponse =
        StudentAttendanceResponse.fromJson(body as Map<String, dynamic>);*/
          return resultInApi(response.data, false);
        } else if (response.statusCode == 500) {
          return resultInApi("Internal Server Error", true);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAcademicStudentAttendance(uniq_id,date,context);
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

  Future<Map> getAcadeamicFeesInvoice(String stud_id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/finance/$stud_id/");
        response = await dio.get("$baseUrl/infotute/finance/$stud_id/",options: d.Options(headers: header));

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          StudentFinanceResponse financeResponse =
              StudentFinanceResponse.fromJson(response.data as Map<String, dynamic>);
          return resultInApi(financeResponse, false);
        } else if (response.statusCode == 500) {
          return resultInApi("Internal Server Error", true);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAcadeamicFeesInvoice(stud_id,context);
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

  Future<Map> staffScheduleTimeTable(String studId, String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/adminclasstimetable/$studId/$date/");
        response = await dio.get("$baseUrl/infotute/adminclasstimetable/$studId/$date/",options: d.Options(headers: header));

        log("Staff Sceh $url");

        if (response.statusCode == 200) {
          log("Staff Sceh $response.data");
          StaffScheduleResponse staffScheduleResponse =
              StaffScheduleResponse.fromJson(response.data as Map<String, dynamic>);
          return resultInApi(staffScheduleResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            staffScheduleTimeTable(studId,date,context);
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

  Future<Map> staffCafeteria(String date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/cafeteria/$date/");
        response = await dio.get("$baseUrl/infotute/cafeteria/$date/", options: d.Options(headers: header));

        log("staffCafeteria $url");

        if (response.statusCode == 200) {
          log("staffCafeteria $response.data");
          StaffCafeteria staffCafeteria =
              StaffCafeteria.fromJson(response.data as Map<String, dynamic>);
          return resultInApi(staffCafeteria, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            staffCafeteria(date,context);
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
