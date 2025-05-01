import 'dart:developer';
import 'dart:io';

import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:infotute_app/constant/network/networkAvailablity.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/student/ClassScheduleResponse.dart';
import 'package:infotute_app/models/CreateStudentVisitResponse.dart';
import 'package:infotute_app/models/student/StudentBookRequestResponse.dart';
import 'package:infotute_app/models/student/StudentCalendarEventResponse.dart';
import 'package:infotute_app/models/student/StudentCalendarHolidayResponse.dart';
import 'package:infotute_app/models/student/StudentCalendarNoticeResponse.dart';
import 'package:infotute_app/models/student/StudentCertificateResponse.dart';
import 'package:infotute_app/models/student/StudentComplainCategoryResponse.dart';
import 'package:infotute_app/models/student/StudentComplainResponse.dart';
import 'package:infotute_app/models/student/StudentComplainSearchResponse.dart';
import 'package:infotute_app/models/student/StudentDashboardResponse.dart';
import 'package:infotute_app/models/student/StudentFeesPaymentRequestResponse.dart';
import 'package:infotute_app/models/student/StudentFinanceSummeryResponse.dart';
import 'package:infotute_app/models/student/StudentLibraryResponse.dart';
import 'package:infotute_app/models/student/StudentFinanaceDetailResponse.dart';
import 'package:infotute_app/models/student/StudentFinanceResponse.dart';
import 'package:infotute_app/models/student/StudentInboxResponse.dart';
import 'package:infotute_app/models/student/StudentLms/DiscussionCommentResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/AssignmentDetailResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/FlipClassChapterResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/FlipClassLectureResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/HomeworkDetailResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/WorkshopDetailResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentElectiveSubjectResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsAssignmentResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsDiscussionResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsHomeworkResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsQuizResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsSubjectResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsWorkshopResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentMilSubjectResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentlmsFlipResponse.dart';
import 'package:infotute_app/models/student/StudentResultResponse.dart';
import 'package:infotute_app/models/student/StudentSentResponse.dart';
import 'package:infotute_app/models/student/StudentVisitRequestResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../models/student/studetnsLeaveDataResponse.dart';
import 'package:dio/dio.dart' as d;

import 'teacherRepository.dart';

class StudentRepository {
  String? baseUrl;
  d.Dio dio = d.Dio(d.BaseOptions(
    receiveDataWhenStatusError: true,
    connectTimeout: const Duration(seconds: 20), // 20 seconds
    receiveTimeout: const Duration(seconds: 20), // 20 seconds
  ));

  Future<int> getUrl() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    baseUrl = sharedPreferences.getString(ServiceConstant.baseUrl);
    return await isNetworkAvailable(true);
  }

  Future<Map> getStudentVisitors(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          // "Content-Type": "application/json",
          "Authorization": "Bearer $token"
        };

        Uri url = Uri.parse("$baseUrl/infotute/visitors/");
        log("getStudentVisitors url $url");

        response = await dio.get("$baseUrl/infotute/visitors/",
            options: d.Options(headers: header));
        log("ress ${response.data}");
        log("GET STUDENT DATA VISIT ${response.statusCode}");
        if (response.statusCode == 200) {
          StudentVisitRequestResponse visitRequestResponse =
              StudentVisitRequestResponse.fromJson(response.data);
          return resultInApi(visitRequestResponse, false);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else if (response.statusCode == 500) {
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
            getStudentVisitors(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> createStudentVisitor(String id, comingFrom, represnting,
      alongWith, date_time, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          // "Content-Type": "application/json",
          "Authorization": "Bearer $token"
        };
        response = await dio.post("$baseUrl/infotute/visitors/",
            options: d.Options(headers: header),
            data: {
              "meet_type_unique_id": id,
              "coming_from": comingFrom,
              "representing": represnting,
              "along_with_name": alongWith,
              "visit_time": date_time,
              // "meet_type_unique_id": "9785",
              // "coming_from": "Surat",
              // "representing": "Teacher",
              // "along_with_name": "1",
              // "visit_time": "2023-09-20 01:05:00",
            });

        log("createStudentVisitor DATA ${response.data}");
        if (response.statusCode == 200) {
          CreateStudentVisitResponse studentVisitResponse =
              CreateStudentVisitResponse.fromJson(response.data);
          if (studentVisitResponse.status == "error") {
            return resultInApi(studentVisitResponse.message, true);
          } else {
            return resultInApi(studentVisitResponse, false);
          }
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createStudentVisitor(
                id, comingFrom, represnting, alongWith, date_time, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getSentMail(int page, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/email_sms_sentbox/?page=$page",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentSentResponse studentSentResponse =
              StudentSentResponse.fromJson(response.data);
          return resultInApi(studentSentResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getSentMail(page, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getSearchSentMail(
      String searchValue, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.get(
            "$baseUrl/infotute/mail-sms-push-sent-searching/$searchValue/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentSentResponse studentInboxResponse =
              StudentSentResponse.fromJson(response.data);
          return resultInApi(studentInboxResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getSearchSentMail(searchValue, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getInboxMail(int page, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/email_sms_inbox/?page=$page",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentInboxResponse studentInboxResponse =
              StudentInboxResponse.fromJson(response.data);
          return resultInApi(studentInboxResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getInboxMail(page, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getCertificates(String studentId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/certificate-badges/$studentId",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentCertificateResponse studentInboxResponse =
              StudentCertificateResponse.fromJson(response.data);
          return resultInApi(studentInboxResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getCertificates(studentId, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getSearchInboxMail(
      String searchValue, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/mail-sms-inbox-searching/$searchValue/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentInboxResponse studentInboxResponse =
              StudentInboxResponse.fromJson(response.data);
          return resultInApi(studentInboxResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getSearchInboxMail(searchValue, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getClassSchedule(
      String stud_id, date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.get(
            "$baseUrl/infotute/classschedule/$stud_id/$date/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          ClassScheduleResponse scheduleResponse =
              ClassScheduleResponse.fromJson(response.data);
          return resultInApi(scheduleResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getClassSchedule(stud_id, date, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsSubjects(String stud_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get("$baseUrl/infotute/subjects/$stud_id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentLmsSubjectResponse lmsSubjectResponse =
              StudentLmsSubjectResponse.fromJson(response.data);
          return resultInApi(lmsSubjectResponse, false);
        } else if (response.statusCode == 500) {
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
            getLmsSubjects(stud_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getMilSubjects(String uniq_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/mil-subjects/$uniq_id/");
        if (kDebugMode) {
          print("getMilSubjects url>>>$url");
        }
        response = await dio.get("$baseUrl/infotute/mil-subjects/$uniq_id/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getMilsubjects Reasponse body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          StudentMilSubjectResponse milSubjectResponse =
              StudentMilSubjectResponse.fromJson(response.data);
          return resultInApi(milSubjectResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getMilSubjects(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> requestMilSubject(
      String uniq_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/mil-subjects/$uniq_id/$id/");
        if (kDebugMode) {
          print("requestMilSubject url>>>$url");
        }
        response = await dio.put("$baseUrl/infotute/mil-subjects/$uniq_id/$id/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("requestMilSubject Response body>>>${response.data}");
        }
        if (response.statusCode == 200) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            requestMilSubject(uniq_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getElectiveSubjects(String uniq_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/elective-subjects/$uniq_id/");
        if (kDebugMode) {
          print("getElectiveSubjects url>>>$url");
        }
        response = await dio.get(
            "$baseUrl/infotute/elective-subjects/$uniq_id/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getElectiveSubjects Reasponse body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          StudentElectiveSubjectResponse electiveSubjectResponse =
              StudentElectiveSubjectResponse.fromJson(response.data);
          return resultInApi(electiveSubjectResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getElectiveSubjects(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> requestElectiveSubject(
      String uniq_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url =
            Uri.parse("$baseUrl/infotute/elective-subjects/$uniq_id/$id/");
        if (kDebugMode) {
          print("requestElectiveSubject url>>>$url");
        }
        response = await dio.put(
            "$baseUrl/infotute/elective-subjects/$uniq_id/$id/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("requestElectiveSubject Response body>>>${response.data}");
        }
        if (response.statusCode == 200) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            requestElectiveSubject(uniq_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getFeesInvoice(String stud_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get("$baseUrl/infotute/finance/$stud_id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentFinanceResponse financeResponse =
              StudentFinanceResponse.fromJson(response.data);
          return resultInApi(financeResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFeesInvoice(stud_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getFeesDetail(
      String stud_id, fees_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/invoicedetails/$stud_id/$fees_id/");

        log("getFeesDetail URL $url");
        response = await dio.get(
            "$baseUrl/infotute/invoicedetails/$stud_id/$fees_id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          log("getFeesDetail DATA ${response.data}");
          StudentFinanceDetailResponse financeDetailResponse =
              StudentFinanceDetailResponse.fromJson(response.data);
          return resultInApi(financeDetailResponse, false);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else if (response.statusCode == 500) {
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
            getFeesDetail(stud_id, fees_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getFinanceSummery(String uniq_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/finance-summary/$uniq_id/");
        if (kDebugMode) {
          print("getFinanceSummery url>>>$url");
        }
        response = await dio.get("$baseUrl/infotute/finance-summary/$uniq_id/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getFinanceSummery Response body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          StudentFinanceSummeryResponse summeryResponse =
              StudentFinanceSummeryResponse.fromJson(response.data);
          return resultInApi(summeryResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFinanceSummery(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getCalendarEvents(String date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/school-calendar-events/$date/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentCalendarEventResponse eventResponse =
              StudentCalendarEventResponse.fromJson(response.data);
          return resultInApi(eventResponse, false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getCalendarEvents(date, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getCalendarNotices(String date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.get(
            "$baseUrl/infotute/school-calendar-notices/$date/",
            options: d.Options(headers: header));
        if (response.statusCode == 200) {
          StudentCalendarNoticeResponse noticeResponse =
              StudentCalendarNoticeResponse.fromJson(response.data);
          return resultInApi(noticeResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getCalendarNotices(date, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getCalendarHolidays(String date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/school-calendar-holidays/$date/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentCalendarHolidayResponse holidayResponse =
              StudentCalendarHolidayResponse.fromJson(response.data);
          return resultInApi(holidayResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getCalendarHolidays(date, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getStudentComplain(String uniq_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/complains/$uniq_id/");
        log("getStudentComplain $url");
        response = await dio.get("$baseUrl/infotute/complains/$uniq_id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentComplainResponse complainResponse =
              StudentComplainResponse.fromJson(response.data);
          return resultInApi(complainResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStudentComplain(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getComplainCategory(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.get("$baseUrl/infotute/complain_categories/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          StudentComplainCategoryResponse categoryResponse =
              StudentComplainCategoryResponse.fromJson(response.data);
          return resultInApi(categoryResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getComplainCategory(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> createComplain(BuildContext context, String uniq_id, cat_id,
      title, desc, File attach) async {
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/create_complains/$uniq_id/");

        log("create_complains Url ${url}");

        d.FormData formData = d.FormData.fromMap({
          "complain_category_id": cat_id,
          "title": title,
          "description": desc,
          "attachment": await d.MultipartFile.fromFile(attach.path,
              filename: attach.path.split('/').last),
        });

        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await createComplain(context, uniq_id, cat_id, title, desc,
                    attach); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        var response = await dio.post(
          "$baseUrl/infotute/create_complains/$uniq_id/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );
        Navigator.of(context).pop(); // Close the progress dialog

        if (response.statusCode == 201) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createComplain(context, uniq_id, cat_id, title, desc, attach);
          });
          return resultInApi("Connection TimeOut", true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await createComplain(context, uniq_id, cat_id, title, desc,
                      attach); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> createComplainWithoutAttachment(
      BuildContext context, String uniq_id, cat_id, title, desc) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/create_complains/$uniq_id/");

        log("create_complains Url ${url}");

        d.FormData formData = d.FormData.fromMap({
          "complain_category_id": cat_id,
          "title": title,
          "description": desc,
        });
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await createComplainWithoutAttachment(context, uniq_id, cat_id,
                    title, desc); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        var response = await dio.post(
          "$baseUrl/infotute/create_complains/$uniq_id/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );
        Navigator.of(context).pop(); // Close the progress dialog
        if (response.statusCode == 201) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createComplainWithoutAttachment(
                context, uniq_id, cat_id, title, desc); // Retry the operation
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await createComplainWithoutAttachment(context, uniq_id,
                      cat_id, title, desc); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getSearchComplain(
      String searchValue, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/complain-search/$searchValue/");
        if (kDebugMode) {
          print("search complain url>>>$url");
        }
        response = await dio.get(
            "$baseUrl/infotute/complain-search/$searchValue/",
            options: d.Options(headers: header));
        print("search complainsss status>>${response.statusCode}");

        if (kDebugMode) {
          print("search complainsss response>>${response.data}");
        }

        if (response.statusCode == 200) {
          StudentComplainSearchResponse searchResponse =
              StudentComplainSearchResponse.fromJson(response.data);
          return resultInApi(searchResponse, false);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else if (response.statusCode == 500) {
          return resultInApi("Not Found", true);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getSearchComplain(searchValue, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.response!.data["message"].toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getStudentDashboardInfo(
      String accessToken, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      if (kDebugMode) {
        print("Baseurl??$baseUrl");
      }
      try {
        d.Response response;
        Map<String, String> header = {"Authorization": "Bearer $accessToken"};

        log("studentDashboard Tokken $accessToken");
        Uri url = Uri.parse("$baseUrl/infotute/studentdashboard/");
        if (kDebugMode) {
          print("url of studentDashboard>>$url");
        }
        response = await dio.get("$baseUrl/infotute/studentdashboard/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("GetStudentDashboardInfo response>>>${response.data}");
        }

        if (response.statusCode == 200) {
          StudentDashboardResponse dashboardResponse =
              StudentDashboardResponse.fromJson(response.data);
          return resultInApi(dashboardResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStudentDashboardInfo(accessToken, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsDiscussion(
      String uniq_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/post/");
        print("getLmsDiscussion url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/post/",
            options: d.Options(headers: header));
        print("getLmsDiscussion sTidents Reasponse body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLmsDiscussionResponse discussionResponse =
              StudentLmsDiscussionResponse.fromJson(response.data);
          return resultInApi(discussionResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsDiscussion(uniq_id, subject_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> postDiscussionComment(String uniq_id, subject_id, post_id,
      comment, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/comment-post/$post_id/");
        print("postDiscussionComment url>>>$url");
        response = await dio.post(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/comment-post/$post_id/",
            options: d.Options(headers: header),
            data: {"comment": comment});
        print("postDiscussionComment Reasponse body>>>${response.data}");

        if (response.statusCode == 200) {
          if (response.data['status'] == "error") {
            return resultInApi(response.data['message'], true);
          } else {
            DiscussionCommentResponse commentResponse =
                DiscussionCommentResponse.fromJson(response.data);
            return resultInApi(commentResponse, false);
          }
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            postDiscussionComment(
                uniq_id, subject_id, post_id, comment, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsFlipClass(
      String uniq_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/flipclass/");
        print("getLmsFlipClass url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/flipclass/",
            options: d.Options(headers: header));
        print("getLmsFlipClass Reasponse body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLmsFlipResponse flipResponse =
              StudentLmsFlipResponse.fromJson(response.data);
          return resultInApi(flipResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsFlipClass(uniq_id, subject_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsAssignment(
      String uniq_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/assignment/");
        print("getLmsAssignment url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/assignment/",
            options: d.Options(headers: header));
        print("getLmsAssignment Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLmsAssignmentResponse assignmentResponse =
              StudentLmsAssignmentResponse.fromJson(response.data);
          return resultInApi(assignmentResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsAssignment(uniq_id, subject_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsHomework(
      String uniq_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/homework/");
        print("getLmsHomewroek url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/homework/",
            options: d.Options(headers: header));
        print("getLmsHomewroek Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLmsHomeworkResponse homeworkResponse =
              StudentLmsHomeworkResponse.fromJson(response.data);
          return resultInApi(homeworkResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsHomework(uniq_id, subject_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsQuiz(
      String uniq_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/quiz/");
        print("getLmsQuiz url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/quiz/",
            options: d.Options(headers: header));
        print("getLmsQuiz Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLmsQuizResponse quizResponse =
              StudentLmsQuizResponse.fromJson(response.data);
          return resultInApi(quizResponse, false);
        } else {
          print("else body>>>${response.data.toString()}");
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsQuiz(uniq_id, subject_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLmsWorkshop(
      String uniq_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/workshop/");
        print("getLmsWorkshop url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/workshop/",
            options: d.Options(headers: header));
        print("getLmsWorkshop Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLmsWorkshopResponse workshopResponse =
              StudentLmsWorkshopResponse.fromJson(response.data);
          return resultInApi(workshopResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsWorkshop(uniq_id, subject_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getFlipChapter(
      String uniq_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/chapter/$id");
        print("getFlipChapter url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/chapter/$id",
            options: d.Options(headers: header));
        print("getFlipChapter Response body>>>${response.data}");

        if (response.statusCode == 200) {
          FlipClassChapterResponse chapterResponse =
              FlipClassChapterResponse.fromJson(response.data);
          return resultInApi(chapterResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFlipChapter(uniq_id, subject_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getFlipLectures(String uniq_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/subject_details/$uniq_id/lecture/$id");
        print("getFlipLectures url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/lecture/$id",
            options: d.Options(headers: header));
        print("getFlipLectures Response body>>>${response.data}");

        if (response.statusCode == 200) {
          FlipClassLectureResponse lectureResponse =
              FlipClassLectureResponse.fromJson(response.data);
          return resultInApi(lectureResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFlipLectures(uniq_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getAssignmentDetail(
      String uniq_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/assignment/$id/");
        print("getAssignmentDetail url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/assignment/$id/",
            options: d.Options(headers: header));
        print("getAssignmentDetail Response body>>>${response.data}");

        if (response.statusCode == 200) {
          AssignmentDetailResponse assignmentDetailResponse =
              AssignmentDetailResponse.fromJson(response.data);
          return resultInApi(assignmentDetailResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAssignmentDetail(uniq_id, subject_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getHomeworkDetail(String uniq_id, subject_id, id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/homework/$id");
        print("getHomeworkDetail url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/homework/$id",
            options: d.Options(headers: header));
        print("getHomeworkDetail Response body>>>${response.data}");

        if (response.statusCode == 200) {
          HomeworkDetailResponse homeworkDetailResponse =
              HomeworkDetailResponse.fromJson(response.data);
          return resultInApi(homeworkDetailResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           getHomeworkDetail(uniq_id, subject_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getWorkshopDetail(String uniq_id, subject_id, id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/workshop/$id");
        print("getWorkshopDetail url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/subject_details/$uniq_id/$subject_id/workshop/$id",
            options: d.Options(headers: header));
        print("getWorkshopDetail Response body>>>${response.data}");

        if (response.statusCode == 200) {
          WorkshopDetailResponse workshopDetailResponse =
              WorkshopDetailResponse.fromJson(response.data);
          return resultInApi(workshopDetailResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getWorkshopDetail(uniq_id, subject_id, id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getStudentResult(String uniq_id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/transcript-image/$uniq_id");
        print("getStudentResult url>>>$url");
        response = await dio.get("$baseUrl/infotute/transcript-image/$uniq_id",
            options: d.Options(headers: header));
        print("getStudentResult Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentResultResponse resultResponse =
              StudentResultResponse.fromJson(response.data);
          return resultInApi(resultResponse, false);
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
           getStudentResult(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getGradePeriodList(String section_id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/grade-periods-list/$section_id/",
            options: d.Options(headers: header));
        print("getStudentResult Response body>>>${response.data}");

        if (response.statusCode == 200) {
          return resultInApi(response.data, false);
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
            getGradePeriodList(section_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getGradePeriodListPrinciple(String section_id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/grade-periods-list/$section_id/?user_type=academics/",
            options: d.Options(headers: header));
        print("getStudentResult Response body>>>${response.data}");

        if (response.statusCode == 200) {
          return resultInApi(response.data, false);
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
            getGradePeriodList(section_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getAssessmentDetails(
      String studentUniqueId, String gradeId,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/parent-student-marks-list/$studentUniqueId/$gradeId/list/",
            options: d.Options(headers: header));
        print("getStudentResult Response body>>>${response.data}");

        if (response.statusCode == 200) {
          return resultInApi(response.data, false);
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
            getAssessmentDetails(studentUniqueId, gradeId, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getHallTicketDetails(
      String studentUniqueId, String gradeId,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get(
            "$baseUrl/infotute/admit-image/$studentUniqueId/$gradeId/",
            options: d.Options(headers: header));
        print("getStudentResult Response body>>>${response.data}");

        if (response.statusCode == 200) {
          return resultInApi(response.data, false);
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
            getHallTicketDetails(studentUniqueId, gradeId, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getLibraryInfo(String uniq_id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/library/$uniq_id");
        print("getLibraryInfo url>>>$url");
        response = await dio.get("$baseUrl/infotute/library/$uniq_id",
            options: d.Options(headers: header));
        print("getLibraryInfo Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentLibraryResponse libraryResponse =
              StudentLibraryResponse.fromJson(response.data);
          return resultInApi(libraryResponse, false);
        } else {
          print("library body????${response.data.toString()}");
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           getLibraryInfo(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getBookRequest(String uniq_id,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/book-request/$uniq_id");
        print("getBookRequest url>>>$url");
        response = await dio.get("$baseUrl/infotute/book-request/$uniq_id",
            options: d.Options(headers: header));
        print("getBookRequest Response body>>>${response.data}");

        if (response.statusCode == 200) {
          StudentBookRequestResponse bookRequestResponse =
              StudentBookRequestResponse.fromJson(response.data);
          return resultInApi(bookRequestResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getBookRequest(uniq_id, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> assignmentAttempt(
      BuildContext context, String uniq_id, id, File file) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/assignmentattempt/$id/");

        log("assignmentAttempt Url $url");

        d.FormData formData = d.FormData.fromMap({
          "attachment": await d.MultipartFile.fromFile(file.path,
              filename: file.path.split('/').last),
        });

        double _progress = 0;

        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await assignmentAttempt(
                    context, uniq_id, id, file); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/subject_details/$uniq_id/assignmentattempt/$id/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );

        Navigator.of(context).pop(); // Close the progress dialog

        if (response.statusCode == 201) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      }on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           assignmentAttempt(context, uniq_id, id, file);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await assignmentAttempt(
                      context, uniq_id, id, file); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> homeworkAttempt(
      BuildContext context, String uniq_id, id, File file) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        d.FormData formData = d.FormData.fromMap({
          "attachment": await d.MultipartFile.fromFile(file.path,
              filename: file.path.split('/').last),
        });

        double _progress = 0;

        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await homeworkAttempt(
                    context, uniq_id, id, file); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/subject_details/$uniq_id/homeworkattempt/$id/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );

        Navigator.of(context).pop(); // Close the progress dialog

        if (response.statusCode == 201) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            homeworkAttempt(context, uniq_id, id, file);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await homeworkAttempt(
                      context, uniq_id, id, file); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> workShopAttempt(
      BuildContext context, uniq_id, id, file, text) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/subject_details/$uniq_id/workshopattempt/$id/");
        print("workShopAttempt url>>$url");

        d.FormData formData = d.FormData.fromMap({
          "attachment": file == null
              ? text
              : await d.MultipartFile.fromFile(file.path,
                  filename: file.path.split('/').last),
        });

        double _progress = 0;

        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await homeworkAttempt(
                    context, uniq_id, id, file); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/subject_details/$uniq_id/workshopattempt/$id/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );

        Navigator.of(context).pop(); // Close the progress dialog

        if (response.statusCode == 201) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            workShopAttempt(context, uniq_id, id, file, text);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await homeworkAttempt(
                      context, uniq_id, id, file); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getAttendance(String uniq_id, date,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/attendance/$uniq_id/$date/day/");
        print("getAttendance url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/attendance/$uniq_id/$date/day/",
            options: d.Options(headers: header));
        print("getAttendance Student Response body>>>${response.data}");

        print("getAttendance Student Response status>>>${response.statusCode}");
        if (response.statusCode == 200) {
          /* StudentAttendanceResponse attendanceResponse =
        StudentAttendanceResponse.fromJson( response.data);*/
          return resultInApi(response.data, false);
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
            getAttendance(uniq_id, date, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> leaveRequest(
      BuildContext context, String id, Map requestBody) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/student-leave-request/$id/");
        print("leaveRequest url>>$url");

        d.FormData formData;
        if (requestBody["attachment"] != null) {
          formData = d.FormData.fromMap({
            "attachment": await d.MultipartFile.fromFile(
                requestBody["attachment"].path,
                filename: requestBody["attachment"].path.split('/').last),
            "date_from": requestBody["date_from"],
            "date_till": requestBody["date_till"],
            "halfday": requestBody["halfday"],
            "reason": requestBody["reason"]
          });
        } else {
          formData = d.FormData.fromMap({
            "date_from": requestBody["date_from"],
            "date_till": requestBody["date_till"],
            "halfday": requestBody["halfday"],
            "reason": requestBody["reason"]
          });
        }

        double _progress = 0;

        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await leaveRequest(
                    context, id, requestBody); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/student-leave-request/$id/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );

        Navigator.of(context).pop(); // Close the progress dialog

        if (response.statusCode == 201) {
          return resultInApi(response.data['message'], false);
        } else {
          return resultInApi(response.data['message'], true);
        }
      }on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            leaveRequest(context, id, requestBody);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await leaveRequest(
                      context, id, requestBody); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getStudentLeaveData(String uniqueId,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          "Authorization": "Bearer $token",
        };

        Uri url =
            Uri.parse("$baseUrl/infotute/student-leave-request/$uniqueId/");
        print("getStudentLeaveData url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/student-leave-request/$uniqueId/",
            options: d.Options(headers: header));

        print("status Codess>>${response.statusCode}");

        if (response.statusCode == 200) {
          // print("status Code>>${response.statusCode}");
          print("body???${response.data}");

          print("body???${response.data}");
          StudentLeaveRequestResponse studentLeaveRequestResponse =
              StudentLeaveRequestResponse.fromJson(response.data);
          print("getStudentLeaveData in api>>$studentLeaveRequestResponse");

          return resultInApi(studentLeaveRequestResponse, false);
        } else {
          print("else body>>>${response.data.toString()}");
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStudentLeaveData(uniqueId, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> studentLeaveCancel(
      String userId, String uniqueId, Map leaveStatus,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          "Authorization": "Bearer $token",
        };
        response = await dio.put(
            "$baseUrl/infotute/student-leave-request/$userId/$uniqueId/",
            options: d.Options(headers: header),
            data: leaveStatus);

        print("status Codess>>${response.statusCode}");

        if (response.statusCode == 200) {
          print("body???${response.data}");

          print("body???${response.data}");

          return resultInApi(response.data, false);
        } else {
          print("else body>>>${response.data.toString()}");
          return resultInApi(response.data['detail'], true);
        }
      }on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            studentLeaveCancel(userId, uniqueId, leaveStatus, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getPaymentRequest(String invoice_id, paymentUrl,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          "Authorization": "Bearer $token",
          "Content-Type": "application/json",
          "Accept": "application/json"
        };

        Uri url = Uri.parse("$paymentUrl/payment-request-android/$invoice_id/");
        print("getPaymentRequest url>>>$url");
        response = await dio.get(
            "$paymentUrl/payment-request-android/$invoice_id/",
            options: d.Options(headers: header));

        // Convert the response body to a string with explicit encoding (UTF-8).
        // String responseBody = utf8.decode(response.data);

        if (response.statusCode == 200) {
          // print("status Code>>${response.statusCode}");
          print("body???${response.data}");
          // Map body = jsonDecode(responseBody);
          print("body???${response.data[0]}");
          StudentFeesPaymentRequestResponse paymentRequestResponse =
              StudentFeesPaymentRequestResponse.fromJson(response.data);
          print("paymentResponse in api>>${paymentRequestResponse.status}");

          return resultInApi(paymentRequestResponse, false);
        } else {
          // Map body = jsonDecode(responseBody);
          print("else body>>>${response.data.toString()}");
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getPaymentRequest(invoice_id, paymentUrl, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getPaymentRequestMulti(String invoice_id, paymentUrl,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          "Authorization": "Bearer $token",
          "Content-Type": "application/json",
          "Accept": "application/json"
        };

        Uri url = Uri.parse("$paymentUrl/payment-request-android-multi/$invoice_id/");
        print("getPaymentRequest url>>>$url");
        response = await dio.get(
            "$paymentUrl/payment-request-android-multi/$invoice_id/",
            options: d.Options(headers: header));

        // Convert the response body to a string with explicit encoding (UTF-8).
        // String responseBody = utf8.decode(response.data);

        if (response.statusCode == 200) {
          // print("status Code>>${response.statusCode}");
          print("body???${response.data}");
          // Map body = jsonDecode(responseBody);
          print("body???${response.data[0]}");
          StudentFeesPaymentRequestResponse paymentRequestResponse =
              StudentFeesPaymentRequestResponse.fromJson(response.data);
          print("paymentResponse in api>>${paymentRequestResponse.status}");

          return resultInApi(paymentRequestResponse, false);
        } else {
          // Map body = jsonDecode(responseBody);
          print("else body>>>${response.data.toString()}");
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getPaymentRequest(invoice_id, paymentUrl, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> getPaymentRequestRange(
      String rangeId, String studId, paymentUrl,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          "Authorization": "Bearer $token",
          "Content-Type": "application/json",
          "Accept": "application/json"
        };

        Uri url = Uri.parse(
            "$paymentUrl/payment-request-android-range/$rangeId/$studId/");
        print("getPaymentRequest url>>>$url");
        response = await dio.get(
            "$paymentUrl/payment-request-android-range/$rangeId/$studId/",
            options: d.Options(headers: header));

        // Convert the response body to a string with explicit encoding (UTF-8).
        // String responseBody = utf8.decode(response.data);

        if (response.statusCode == 200) {
          // print("status Code>>${response.statusCode}");
          print("body???${response.data}");
          // Map body = jsonDecode(responseBody);
          print("body???${response.data[0]}");
          StudentFeesPaymentRequestResponse paymentRequestResponse =
              StudentFeesPaymentRequestResponse.fromJson(response.data);
          print("paymentResponse in api>>${paymentRequestResponse.status}");

          return resultInApi(paymentRequestResponse, false);
        } else {
          // Map body = jsonDecode(responseBody);
          print("else body>>>${response.data.toString()}");
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           getPaymentRequestRange(rangeId, studId, paymentUrl, context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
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

  Future<Map> sendFurl(String furl,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          // "Authorization": "Bearer $token",
          "Content-Type": "application/json",
          "Accept": "application/json"
        };

        Uri url = Uri.parse(furl);
        print("getPaymentRequest url>>>$url");
        response = await dio.get(
            furl,
            options: d.Options(headers: header));

        // Convert the response body to a string with explicit encoding (UTF-8).
        // String responseBody = utf8.decode(response.data);

        if (response.statusCode == 200) {
          print("body???${response.data}");

          return resultInApi("", false);
        } else {
          // Map body = jsonDecode(responseBody);
          print("else body>>>${response.data.toString()}");
          return resultInApi("", true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          // showDialogConnectTimeOut(context, () {
          //   Navigator.pop(context);
          //   sendFurl(furl, context);
          // });
          return resultInApi("", false);
        } else if (e.response!.statusCode == 401) {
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
