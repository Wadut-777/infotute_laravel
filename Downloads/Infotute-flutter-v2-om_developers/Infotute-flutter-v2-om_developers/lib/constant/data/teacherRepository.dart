// ignore_for_file: avoid_print, non_constant_identifier_names

import 'dart:convert';
import 'dart:developer';
import 'dart:io';
import 'package:dio/dio.dart' as d;
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:http/http.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/MultiUserResponse.dart';
import 'package:infotute_app/models/Teacher/Approvals/ApproveCountResponse.dart';
import 'package:infotute_app/models/Teacher/Approvals/identity/IdentityImageResponse.dart';
import 'package:infotute_app/models/Teacher/Approvals/leave/LeaveApproveResponse.dart';
import 'package:infotute_app/models/Teacher/Complain/ComplainSearchResponse.dart';
import 'package:infotute_app/models/Teacher/Complain/MyComplainResponse.dart';
import 'package:infotute_app/models/Teacher/ElectiveMil/electiveMilResponse.dart';
import 'package:infotute_app/models/Teacher/Regularize/regularize.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:infotute_app/models/Teacher/TaskSchedule/TeacherTaskScheduleResponse.dart';
import 'package:infotute_app/models/Teacher/calendar/event/EventCategoryResponse.dart';
import 'package:infotute_app/models/Teacher/checkIn/attendanceInOut/AttendanceInOutResponse.dart';
import 'package:infotute_app/models/Teacher/leave/LeaveListResponse.dart';
import 'package:infotute_app/models/Teacher/leave/management/LeaveManagementResponse.dart';
import 'package:infotute_app/models/Teacher/lms/Assignment/AssignmentDetailResponse.dart';
import 'package:infotute_app/models/Teacher/lms/Assignment/TeacherAssignmentResponse.dart';
import 'package:infotute_app/models/Teacher/lms/Assignment/studentList/AssignmentStudentListResponse.dart';
import 'package:infotute_app/models/Teacher/lms/LmsClassesResponse.dart';
import 'package:infotute_app/models/Teacher/lms/discussion/TeacherDiscussionResponse.dart';
import 'package:infotute_app/models/Teacher/lms/flip/chapter/TeacherChapterResponse.dart';
import 'package:infotute_app/models/Teacher/lms/flip/contentLecture/TeacherContentLectureresponse.dart';
import 'package:infotute_app/models/Teacher/lms/flip/lecture/TeacherLectureResponse.dart';
import 'package:infotute_app/models/Teacher/lms/homework/HomeworkDetailResponse.dart';
import 'package:infotute_app/models/Teacher/lms/homework/TeacherHomeworkResponse.dart';
import 'package:infotute_app/models/Teacher/lms/markAndGrade/studentMarkList/MarkListResponse.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/QuizDetailResponse.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/TeacherQuizResponse.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/category/QuizCategoryResponse.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/models/Teacher/lms/subject/TeacherSubjectsResponse.dart';
import 'package:infotute_app/models/Teacher/lms/workShop/TeacherWorkshopResponse.dart';
import 'package:infotute_app/models/Teacher/lms/workShop/WorkShopDetailResponse.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkClassesResponse.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkAttendanceResponse.dart';
import 'package:infotute_app/models/Teacher/visitor/TeacherVisitorResponse.dart';
import 'package:infotute_app/models/permissionCheck/PermissionCheckResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:mime/mime.dart';
import 'package:http_parser/http_parser.dart';

import '../../Ui/login/loginScreen.dart';
import '../network/networkAvailablity.dart';
import '../route/customRoute.dart';

bool isLoaded = false;

class TeacherRepository {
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

  Future<Map> getMultiUser(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          // "Content-Type": "application/json",
          "Authorization": "Bearer $token"
        };
        result = await dio.get("$baseUrl/infotute/multiuser/",
            options: d.Options(headers: header));
        if (result.statusCode == 200) {
          List<dynamic> body = result.data;
          List<MultiUserResponse> multiUserResponses =
              body.map((item) => MultiUserResponse.fromJson(item)).toList();
          return resultInApi(multiUserResponses, false);
        } else {
          // Map body = jsonDecode(result.data);
          print("response of multiUser>>${result.data['detail']}");
          return resultInApi(result.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           getMultiUser(context);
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
      }  on d.DioException catch (e) {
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

  Future<Map> getTeacherInfo(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {
          // "Content-Type": "application/json",
          "Authorization": "Bearer $token"
        };

        Uri url = Uri.parse("$baseUrl/infotute/teacherdashboard/");
        result = await get(url, headers: header);
        /*result = await dio.get("$baseUrl/infotute/teacherdashboard/",
            options: d.Options(headers: header));*/
        if (result.statusCode == 200) {
          Map body = jsonDecode(result.body);
          TeacherResponse teacherResponse =
              TeacherResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(teacherResponse, false);
        } else {
          Map body = jsonDecode(result.body);
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getTeacherInfo(context);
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

  Future<Map> teacherImageUpload(
      String profile, File image, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        log("IMAGE teacherImageUpload  ${image}");

        Map<String, String> header = {
          "Authorization": "Bearer $token",
        };
        Uri url = Uri.parse("$baseUrl/infotute/photos/$profile/");
        print("teacherImageUpload>>url>>$url");

        var fileStream = ByteStream(image.openRead());
        var fileLength = await image.length();
        var multipartFile = MultipartFile(
          'image',
          fileStream,
          fileLength,
          filename: image.path.split('/').last,
        );

        var request = MultipartRequest('POST', url);
        request.headers.addAll(header);
        request.fields['value'] = image.path;
        request.files.add(multipartFile);

        var response = await request.send();
        print("Response of teacherImageUpload>>.${response.statusCode}");

        if (response.statusCode == 200) {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var data = jsonDecode(responseString);

          return resultInApi(data['message'], false);
        } else {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var body = jsonDecode(responseString);
          print("body in else>>${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            teacherImageUpload(profile, image, context);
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

  Future<Map> getTaskSchedule(String date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/mytaskschedule/$date/");
        print("getTaskSchedule url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/mytaskschedule/$date/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          TeacherTaskScheduleResponse taskScheduleResponse =
              TeacherTaskScheduleResponse.fromJson(response.data);
          return resultInApi(taskScheduleResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getTaskSchedule(date, context);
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

  Future<Map> getVisitors(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/my-visitors/?page=1");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/my-visitors/?page=1",
            options: d.Options(headers: header));
        log("getVisitors URL $url");
        log("getVisitors Body ${response.data}");
        log("getVisitors StautsCode ${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          TeacherVisitorResponse visitorResponse =
              TeacherVisitorResponse.fromJson(response.data);
          return resultInApi(visitorResponse, false);
        } else if (response.statusCode == 500) {
          return resultInApi("Something went wrong", true);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getVisitors(context);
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

  Future<Map> requestVisit(
      String visitId, Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/visitors/$visitId/");
        print("requestVisit url>>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put("$baseUrl/infotute/visitors/$visitId/",
            data: requestBody, options: d.Options(headers: header));
        print("requestVisit response>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          log("updated DATA ${response.data}");
          return resultInApi(response.data['message'], false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           requestVisit(visitId, requestBody, context);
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

  Future<Map> getMarkClasses(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/myclasses/class_teacher/");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/myclasses/class_teacher/",
            options: d.Options(headers: header));
        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          MarkClassesResponse markClassesResponse =
              MarkClassesResponse.fromJson(response.data);
          return resultInApi(markClassesResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getMarkClasses(context);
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

  Future<Map> getMarkAttendance(
      String sectionId, finalDate, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/my-student-attendance/$sectionId/$finalDate/day/");
        if (kDebugMode) {
          print("getMarkAttendance url>>$url");
        }
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/my-student-attendance/$sectionId/$finalDate/day/",
            options: d.Options(headers: header));

        print("getMarkAttendance response body>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          MarkAttendanceResponse markAttendanceResponse =
              MarkAttendanceResponse.fromJson(
                  response.data as Map<String, dynamic>);
          return resultInApi(markAttendanceResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getMarkAttendance(sectionId, finalDate, context);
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

  Future<Map> markAttendance(String sectionId, finalDate, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/my-student-attendance/$sectionId/$finalDate/day/");
        print("markAttendance url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/my-student-attendance/$sectionId/$finalDate/day/",
            options: d.Options(headers: header),
            data: requestBody);
        print("markAttendance response body>>${response.data}");

        if (response.statusCode == 201) {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
           markAttendance(sectionId, finalDate, requestBody, context);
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

  Future<Map> getMyComplain(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        isLoaded = true;
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/complains/");
        print("getMyComplain url>> $url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/complains/",
            options: d.Options(headers: header));
        print("getMyComplain response body>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          MyComplainResponse complainResponse =
              MyComplainResponse.fromJson(response.data);
          isLoaded = false;
          return resultInApi(complainResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getMyComplain(context);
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

  Future<Map> getAssignComplain(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/complain-user-assign-list/");
        print("getAssignComplain url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/complain-user-assign-list/",
            options: d.Options(headers: header));

        print("getAssignComplain response body>>${response.data}");
        log("status getAssignComplain ${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          MyComplainResponse complainResponse =
              MyComplainResponse.fromJson(response.data);
          return resultInApi(complainResponse, false);
        } else if (response.statusCode == 500) {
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
            getAssignComplain(context);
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

  Future<Map> getComplainManger(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        isLoaded = true;
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/complain-manager-view/");
        print("getComplainManger url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/complain-manager-view/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getComplainManger response body>>${response.data}");
        }

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          MyComplainResponse complainResponse = MyComplainResponse.fromJson(
              response.data as Map<String, dynamic>);
          isLoaded = false;

          return resultInApi(complainResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          isLoaded = false;
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getComplainManger(context);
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

  Future<Map> getComplainActions(BuildContext context, String id) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/complain_actions/$id",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getComplainManger response body>>${response.data}");
        }

        if (response.statusCode == 200) {

          return resultInApi(response.data, false);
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
            getComplainActions(context, id);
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

  Future<Map> assignComplainUser(
      String id, userId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        isLoaded = true;

        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/complain-user-assign/$id/");
        print("assignComplainUser url>>$url");
        /*response = await patch(url, headers: header, body: {
          "unique_id": userId,
        });*/
        response =
            await dio.patch("$baseUrl/infotute/complain-user-assign/$id/",
                data: {
                  "unique_id": userId,
                },
                options: d.Options(headers: header));
        print("assignComplainUser response body>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);

          isLoaded = false;

          print("assignComplainUser body>>$response.data");
          if (response.data['status'] == "error") {
            return resultInApi(response.data['message'], true);
          } else {
            return resultInApi(response.data, false);
          }
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            assignComplainUser(id, userId, context);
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

  Future<Map> createComplain(
      BuildContext context, cat_id, title, desc, File? attach) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;

    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/create_complains/");

        d.FormData? formData;
        if (attach != null) {
          formData = d.FormData.fromMap({
            "complain_category_id": cat_id,
            "title": title,
            "description": desc,
            "attachment": await d.MultipartFile.fromFile(attach.path,
                filename: attach.path.split('/').last),
          });
        } else {
          formData = d.FormData.fromMap({
            "complain_category_id": cat_id,
            "title": title,
            "description": desc,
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
                await createComplain(context, cat_id, title, desc,
                    attach); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/create_complains/",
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
            createComplain(context, cat_id, title, desc, attach);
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
                  await createComplain(context, cat_id, title, desc,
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
      String msg = "";
      if (internetCheck == 1) {
        msg = "Slow internet connection";
        createComplain(context, cat_id, title, desc, attach);
      } else {
        msg = "Internet not available";
      }
      return resultInApi(msg, true);
    }
  }

  Future<Map> changeComplainStatus(BuildContext context, String user, String complainId, String complainStatus, String feedbackDesc, File? file) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
    GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;

    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        d.FormData? formData;
        if (file != null) {
          formData = d.FormData.fromMap({
            "complain_status": complainStatus,
            "description": feedbackDesc,
            "file": await d.MultipartFile.fromFile(file.path,
                filename: file.path.split('/').last),
          });
        } else {
          formData = d.FormData.fromMap({
            "complain_status": complainStatus,
            "description": feedbackDesc,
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
                await changeComplainStatus(context, user, complainId, complainStatus, feedbackDesc, file); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.put(
          "$baseUrl/infotute/complain-change-status/$user/$complainId/",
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
            changeComplainStatus(context, user, complainId, complainStatus, feedbackDesc, file);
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
                  await changeComplainStatus(context, user, complainId, complainStatus, feedbackDesc, file); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "";
      if (internetCheck == 1) {
        msg = "Slow internet connection";
        changeComplainStatus(context, user, complainId, complainStatus, feedbackDesc, file);
      } else {
        msg = "Internet not available";
      }
      return resultInApi(msg, true);
    }
  }

  Future<Map> postComplainAction(BuildContext context, String complainId, String actionDesc, File? file) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
    GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;

    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        d.FormData? formData;
        if (file != null) {
          formData = d.FormData.fromMap({
            "description": actionDesc,
            "file": await d.MultipartFile.fromFile(file.path,
                filename: file.path.split('/').last),
          });
        } else {
          formData = d.FormData.fromMap({
            "description": actionDesc,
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
                await postComplainAction(context,  complainId, actionDesc, file); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/complain_actions/$complainId/",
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
            postComplainAction(context, complainId, actionDesc, file);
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
                  await postComplainAction(context,  complainId, actionDesc, file); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "";
      if (internetCheck == 1) {
        msg = "Slow internet connection";
        postComplainAction(context, complainId, actionDesc, file);
      } else {
        msg = "Internet not available";
      }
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
        print("search complain url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/complain-search/$searchValue/",
            options: d.Options(headers: header));
        print("search complain Code>>${response.statusCode}");

        print("search complainss response>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          ComplainSearchResponse searchResponse =
              ComplainSearchResponse.fromJson(response.data);
          return resultInApi(searchResponse, false);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else if (response.statusCode == 500) {
          return resultInApi("Internal Server Error", true);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getSearchComplain(searchValue, context);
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

  Future<Map> getLmsClasses(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/myclasses/");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/myclasses/",
            options: d.Options(headers: header));
        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          LmsClassesResponse lmsClassesResponse =
              LmsClassesResponse.fromJson(response.data);
          return resultInApi(lmsClassesResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsClasses(context);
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

  Future<Map> getLmsSubjects(String sub_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/mysubjects/$sub_id/");
        print("getLmsSubjects url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/mysubjects/$sub_id/",
            options: d.Options(headers: header));
        print("getLmsSubjects response body>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          TeacherSubjectsResponse subjectsResponse =
              TeacherSubjectsResponse.fromJson(response.data);
          return resultInApi(subjectsResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsSubjects(sub_id, context);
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
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/posts/$subject_id/");
        print("getLmsDiscussion url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/posts/$subject_id/",
            options: d.Options(headers: header));
        print("getLmsDiscussion Reasponse body>>>${response.data}");
        print("getLmsDiscussion Reasponse Status>>>${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          TeacherDiscussionResponse discussionResponse =
              TeacherDiscussionResponse.fromJson(response.data);
          return resultInApi(discussionResponse, false);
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
            getLmsDiscussion(section_id, subject_id, context);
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

  Future<Map> createPost(
      message, section_id, subject_id, attachFile, BuildContext context) async {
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
            "$baseUrl/infotute/mysubjects/$section_id/posts/$subject_id/");
        print("createPost Url>>$url");

        d.FormData formData;
        if (attachFile == null) {
          formData = d.FormData.fromMap({"post_message": message});
        } else {
          formData = d.FormData.fromMap({
            "file_title": await d.MultipartFile.fromFile(attachFile.path,
                filename: attachFile.path.split('/').last),
            "post_message": message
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
                await createPost(message, section_id, subject_id, attachFile,
                    context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/mysubjects/$section_id/posts/$subject_id/",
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
            createPost(message, section_id, subject_id, attachFile, context);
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
                  await createPost(message, section_id, subject_id, attachFile,
                      context); // Retry the operation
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

  Future<Map> postComment(String section_id, subject_id, post_id, comment,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/$subject_id/comment-post/$post_id/");
        if (kDebugMode) {
          print("createComment Url>>$url");
        }
        // response = await post(url, headers: header, body: {"comment": comment});
        response = await dio.post(
            "$baseUrl/infotute/mysubjects/$section_id/$subject_id/comment-post/$post_id/",
            data: {"comment": comment},
            options: d.Options(headers: header));
        if (response.statusCode == 200) {
          Map body = response.data;
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else if (response.statusCode == 401) {
            Navigator.pushAndRemoveUntil(
                context,
                CustomRoute(
                    builder: (context) => LoginScreen(
                          isLogin: true,
                        )),
                (route) => false);
            return resultInApi(response.data['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            postComment(section_id, subject_id, post_id, comment, context);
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
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/",
            options: d.Options(headers: header));

        log("getLmsAssignment Url>>$url");
        log("getLmsAssignment StatusCode>>${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          TeacherAssignmentResponse assignmentResponse =
              TeacherAssignmentResponse.fromJson(response.data);
          return resultInApi(assignmentResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsAssignment(section_id, subject_id, context);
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
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/$id/",
            options: d.Options(headers: header));

        log("getAssignmentDetail Url>>$url");
        log("getAssignmentDetail StatusCode>>${response.statusCode}");
        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          AssignmentDetailResponse detailResponse =
              AssignmentDetailResponse.fromJson(response.data);
          return resultInApi(detailResponse, false);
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
            getAssignmentDetail(section_id, subject_id, id, context);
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


  Future<Map> createAssignment(String section_id, subject_id, Map<String,dynamic> requestBody,
      BuildContext context) async {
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
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/");
        print("createContent url>>$url");

        var request = MultipartRequest('POST', url);
        request.headers.addAll(header);

        if (requestBody.containsKey('attachment')) {
          String filePath = requestBody['attachment'];
          var file = await MultipartFile.fromPath('attachment', filePath,
              contentType: MediaType.parse(
                  lookupMimeType(filePath) ?? 'application/octet-stream'));
          request.files.add(file);
          requestBody.remove('attachment');
        }
        requestBody.forEach((key, value) {
          request.fields[key] = value.toString();
        });

        var response = await request.send();
        if (response.statusCode == 201) {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var data = jsonDecode(responseString);
          return resultInApi(data['message'], false);
        } else {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var body = jsonDecode(responseString);
          return resultInApi(body['message'], true);
        }

      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createAssignment(section_id, subject_id, requestBody, context);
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
                  await createAssignment(section_id, subject_id, requestBody,
                      context); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "";
      if (internetCheck == 1) {
        msg = "Slow internet connection";
        createAssignment(section_id, subject_id, requestBody, context);
      } else {
        msg = "Internet not available";
      }
      return resultInApi(msg, true);
    }
  }

  Future<Map> editAssignment(String section_id, subject_id, id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/$id/");
        if (kDebugMode) {
          print("editAssignment url>>$url");
        }
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/$id/",
            data: requestBody,
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("editAssignment response>>${response.data}");
        }

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          print("editAssignment body>>$response.data");

          return resultInApi(response.data['message'], false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            editAssignment(section_id, subject_id, id, requestBody, context);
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

  Future<Map> deleteAssignment(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/$id/");
        if (kDebugMode) {
          print("deleteAssignment url>>$url");
        }
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/assignment/$subject_id/$id/",
            options: d.Options(headers: header));
        print("deleteAssignment response>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          print("deleteAssignment body>>$response.data");

          return resultInApi(response.data['message'], false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteAssignment(section_id, subject_id, id, context);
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

  Future<Map> getAssignmentStudentList(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/assignment-student-list/$section_id/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/assignment-student-list/$section_id/$subject_id/$id/",
            options: d.Options(headers: header));
        log("getAssignmentStudentList Url>>$url");
        log("getAssignmentStudentList StatusCode>>${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          AssignmentStudentListResponse studentListResponse =
              AssignmentStudentListResponse.fromJson(response.data);
          return resultInApi(studentListResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAssignmentStudentList(section_id, subject_id, id, context);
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
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/",
            options: d.Options(headers: header));

        log("getLmsHomework Url>>$url");
        log("getLmsHomework StatusCode>>${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          TeacherHomeworkResponse homeworkResponse =
              TeacherHomeworkResponse.fromJson(response.data);
          return resultInApi(homeworkResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsHomework(section_id, subject_id, context);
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

  Future<Map> getHomeworkDetail(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/$id/",
            options: d.Options(headers: header));
        log("getHomeworkDetail Url>>$url");
        log("getHomeworkDetail StatusCode>>${response.statusCode}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.data);
          HomeworkDetailResponse detailResponse =
              HomeworkDetailResponse.fromJson(response.data);
          return resultInApi(detailResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getHomeworkDetail(section_id, subject_id, id, context);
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

  Future<Map> createHomework(String section_id, subject_id,
      Map<String, dynamic> requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/");
        print("createHomework url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/",
            options: d.Options(headers: header),
            data: requestBody);

        print("createHomework response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          if (kDebugMode) {
            print("createHomework body>>$body");
          }
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body, false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createHomework(section_id, subject_id, requestBody, context);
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

  Future<Map> editHomework(String section_id, subject_id, id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/$id/");
        print("editHomework url>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/$id/",
            options: d.Options(headers: header),
            data: requestBody);
        print("editHomework response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          print("editHomework body>>$body");

          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            editHomework(section_id, subject_id, id, requestBody, context);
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

  Future<Map> deleteHomework(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/$id/");
        print("deleteHomework url>>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/homework/$subject_id/$id/",
            options: d.Options(headers: header));

        print("deleteHomework Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteHomework(section_id, subject_id, id, context);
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

  Future<Map> getHomeworkStudentList(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/homework-student-list/$section_id/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/homework-student-list/$section_id/$subject_id/$id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;
          AssignmentStudentListResponse studentListResponse =
              AssignmentStudentListResponse.fromJson(
                  body as Map<String, dynamic>);
          return resultInApi(studentListResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getHomeworkStudentList(section_id, subject_id, id, context);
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
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/",
            options: d.Options(headers: header));
        log("getLmsQuiz url $url");
        if (response.statusCode == 200) {
          Map body = response.data;
          TeacherQuizResponse quizResponse =
              TeacherQuizResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(quizResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsQuiz(section_id, subject_id, context);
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

  Future<Map> getQuizDetail(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;
          QuizDetailResponse detailResponse =
              QuizDetailResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(detailResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getQuizDetail(section_id, subject_id, id, context);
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

  Future<Map> publishQuiz(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/");
        // response =
        //     await put(url, headers: header, body: {"publish": "publish"});

        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            publishQuiz(section_id, subject_id, id, context);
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

  Future<Map> getQuizStudentList(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/quiz-student-list/$section_id/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/quiz-student-list/$section_id/$subject_id/$id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;
          AssignmentStudentListResponse studentListResponse =
              AssignmentStudentListResponse.fromJson(
                  body as Map<String, dynamic>);
          return resultInApi(studentListResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getQuizStudentList(section_id, subject_id, id, context);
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

  Future<Map> getQuizCategory(
      String class_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/question-bank-category/$class_id/$subject_id/");
        print("getQuizCategory url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/question-bank-category/$class_id/$subject_id/",
            options: d.Options(headers: header));

        print("getQuizCategory response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          QuizCategoryResponse quizCategoryResponse =
              QuizCategoryResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(quizCategoryResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getQuizCategory(class_id, subject_id, context);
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

  Future<Map> createQuiz(String section_id, subject_id,
      Map<String, dynamic> requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/");
        print("createQuiz url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/",
            options: d.Options(headers: header));

        print("createQuiz response>>${response.data}");

        if (response.statusCode == 201) {
          Map body = response.data;

          print("createQuiz body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body, false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createQuiz(section_id, subject_id, requestBody, context);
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

  Future<Map> editQuiz(String section_id, subject_id, id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/");
        print("editQuiz url>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            editQuiz(section_id, subject_id, id, requestBody, context);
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

  Future<Map> deleteQuiz(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/");
        print("deleteQuiz url>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/quiz/$subject_id/$id/",
            options: d.Options(headers: header));

        print("deleteQuiz response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          print("deleteQuiz body>>$body");

          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteQuiz(section_id, subject_id, id, context);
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
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/");
        print("workshop url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/",
            options: d.Options(headers: header));
        print("workshop response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          print("body????$body");
          TeacherWorkshopResponse workshopResponse =
              TeacherWorkshopResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(workshopResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsWorkshop(section_id, subject_id, context);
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

  Future<Map> getWorkshopDetail(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/$id/");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/$id/",
            options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;
          WorkShopDetailResponse detailResponse =
              WorkShopDetailResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(detailResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getWorkshopDetail(section_id, subject_id, id, context);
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

  Future<Map> createWorkshop(String section_id, subject_id,
      Map<String, dynamic> requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/");
        print("createWorkshop url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/",
            data: requestBody,
            options: d.Options(headers: header));
        print("createWorkshop response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          print("createHomework body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body, false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createWorkshop(section_id, subject_id, requestBody, context);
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

  Future<Map> editWorkshop(String section_id, subject_id, id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/$id/");
        print("editWorkshop url>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/$id/",
            data: requestBody,
            options: d.Options(headers: header));

        print("editWorkshop response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          print("editWorkshop body>>$body");

          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            editWorkshop(section_id, subject_id, id, requestBody, context);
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

  Future<Map> deleteWorkshop(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/$id/");
        print("deleteWorkshop url>>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/workshop/$subject_id/$id/",
            options: d.Options(headers: header));

        print("deleteWorkshop Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteWorkshop(section_id, subject_id, id, context);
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

  Future<Map> getWorkshopStudentList(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/workshop-student-list/$section_id/$subject_id/$id/");
        print("getWorkshopStudentList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/workshop-student-list/$section_id/$subject_id/$id/",
            options: d.Options(headers: header));

        print("getWorkshopStudentList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          AssignmentStudentListResponse studentListResponse =
              AssignmentStudentListResponse.fromJson(
                  body as Map<String, dynamic>);
          return resultInApi(studentListResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getWorkshopStudentList(section_id, subject_id, id, context);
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
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/");
        print("getFlipChapter Teacher url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/",
            options: d.Options(headers: header));

        print("getFlipChapter response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          TeacherChapterResponse chapterResponse =
              TeacherChapterResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(chapterResponse, false);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFlipChapter(section_id, subject_id, context);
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

  Future<Map> createChapter(String section_id, subject_id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/");
        print("createChapter url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/",
            options: d.Options(headers: header),
            data: requestBody);

        print("createChapter response>>${response.data}");
        log("Status Code createChapter ${response.statusCode}");
        if (response.statusCode == 201) {
          Map body = response.data;

          print("createChapter body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else if (response.statusCode == 500) {
          return resultInApi("Something went wrong", true);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createChapter(section_id, subject_id, requestBody, context);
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

  Future<Map> editChapter(String section_id, subject_id, id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/$id/");
        print("editChapter url>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/$id/",
            options: d.Options(headers: header),
            data: requestBody);

        print("editChapter response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          print("editChapter body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            editChapter(section_id, subject_id, id, requestBody, context);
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

  Future<Map> deleteChapter(
      String section_id, subject_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/$id/");
        print("deleteChapter url>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/chapter/$subject_id/$id/",
            options: d.Options(headers: header));

        print("deleteChapter response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          print("deleteChapter body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteChapter(section_id, subject_id, id, context);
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

  Future<Map> getFlipLecture(
      String section_id, chapter_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/");
        print("getFlipLecture url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/",
            options: d.Options(headers: header));

        print("getFlipLecture response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          TeacherLectureResponse lectureResponse =
              TeacherLectureResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(lectureResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFlipLecture(section_id, chapter_id, context);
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

  Future<Map> createLecture(String section_id, chapter_id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/");
        print("createLecture url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/",
            options: d.Options(headers: header),
            data: requestBody);

        print("createLecture response>>${response.data}");

        if (response.statusCode == 201) {
          Map body = response.data;

          print("createLecture body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createLecture(section_id, chapter_id, requestBody, context);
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

  Future<Map> editLecture(String section_id, chapter_id, id, Map requestBody,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/$id/");
        print("editLecture url>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/$id/",
            options: d.Options(headers: header),
            data: requestBody);

        print("editLecture response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          print("editLecture body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            editLecture(section_id, chapter_id, id, requestBody, context);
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

  Future<Map> deleteLecture(
      String section_id, chapter_id, id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/$id/");
        print("deleteLecture url>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecture/$chapter_id/$id/",
            options: d.Options(headers: header));

        print("deleteLecture response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          print("deleteLecture body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteLecture(section_id, chapter_id, id, context);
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

  Future<Map> getFlipContentLecture(
      String section_id, lecture_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/");
        print("getFlipContentLecture url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/",
            options: d.Options(headers: header));

        print("getFlipContentLecture response>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = response.data;
          TeacherContentLectureResponse contentLectureResponse =
              TeacherContentLectureResponse.fromJson(response.data);
          return resultInApi(contentLectureResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFlipContentLecture(section_id, lecture_id, context);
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

  Future<Map> createContent(String section_id, lecture_id, Map requestBody,
      BuildContext context) async {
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
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/");
        print("createContent url>>$url");

        var request = MultipartRequest('POST', url);
        request.headers.addAll(header);

        if (requestBody.containsKey('file')) {
          String filePath = requestBody['file'];
          var file = await MultipartFile.fromPath('file', filePath,
              contentType: MediaType.parse(
                  lookupMimeType(filePath) ?? 'application/octet-stream'));
          request.files.add(file);
          requestBody.remove('file');
        }
        requestBody.forEach((key, value) {
          request.fields[key] = value.toString();
        });

        var response = await request.send();
        if (response.statusCode == 201) {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var data = jsonDecode(responseString);
          return resultInApi(data['message'], false);
        } else {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var body = jsonDecode(responseString);
          return resultInApi(body['message'], true);
        }


      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createContent(section_id, lecture_id, requestBody, context);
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
                  await createContent(section_id, lecture_id, requestBody,
                      context); // Retry the operation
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

  Future<Map> editContent(String section_id, lecture_id, id, Map requestBody,
      BuildContext context) async {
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
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/$id/");
        print("editContent url>>$url");

        if (!requestBody.containsKey('type')) {
          requestBody['type'] = "";
        }
        if (!requestBody.containsKey('title')) {
          requestBody['title'] = "";
        }
        if (!requestBody.containsKey('text')) {
          requestBody['text'] = "";
        }
        if (!requestBody.containsKey('link')) {
          requestBody['link'] = "";
        }
        if (!requestBody.containsKey('file')) {
          requestBody['file'] = "";
        }

        d.FormData? formData = d.FormData.fromMap({
          "file": requestBody['file'] == ""
              ? ""
              : await d.MultipartFile.fromFile(requestBody['file'].path,
                  filename: requestBody['file'].path.split('/').last),
          "type": requestBody['type'],
          "title": requestBody['title'],
          "text": requestBody['text'],
          "link": requestBody['link'],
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
                await editContent(section_id, lecture_id, id, requestBody,
                    context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.put(
          "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/$id/",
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
            editContent(section_id, lecture_id, id, requestBody, context);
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
                  await editContent(section_id, lecture_id, id, requestBody,
                      context); // Retry the operation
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

  Future<Map> changeStatus(
      String name, id, status, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/update_status/$name/$id/");
        print("changeStatus Url>>$url");
        // response = await put(url, headers: header, body: {"status": status});
        response = await dio.put("$baseUrl/infotute/update_status/$name/$id/",
            data: {"status": status}, options: d.Options(headers: header));

        if (response.statusCode == 200) {
          Map body = response.data;
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            changeStatus(name, id, status, context);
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

  Future<Map> deleteContent(
      String section_id, lecture_id, id, type, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/$id/");
        print("deleteContent url>>$url");
        // response = await delete(url, headers: header, body: {"type": type});
        response = await dio.delete(
            "$baseUrl/infotute/mysubjects/$section_id/flipclass/lecturecontent/$lecture_id/$id/",
            options: d.Options(headers: header),
            data: {"type": type});

        print("deleteContent response>>${response.data}");
        print("deleteContent Status Code>>${response.statusCode}");

        if (response.statusCode == 200) {
          Map body = response.data;

          print("deleteContent body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteContent(section_id, lecture_id, id, type, context);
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

  Future<Map> getLmsStudent(
      String section_id, subject_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/students-subject-wise/$section_id/$subject_id/");
        print("getLmsStudent Url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/students-subject-wise/$section_id/$subject_id/",
            options: d.Options(headers: header));

        print("getLmsStudent response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          StudentSubjectResponse studentSubjectResponse =
              StudentSubjectResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(studentSubjectResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLmsStudent(section_id, subject_id, context);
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

  Future<Map> getAllStudentList(String section_id,String subject_id,int page, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/students-subject-assigned/$section_id/$subject_id/");
        print("getLmsStudent Url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/students-subject-assigned/$section_id/$subject_id/?page=$page",
            options: d.Options(headers: header));

        print("getLmsStudent response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          StudentSubjectResponse studentSubjectResponse =
              StudentSubjectResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(studentSubjectResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAllStudentList(section_id, subject_id, page, context);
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

  Future<Map> assignRemoveAllocate(
      String unique_id,
      String section_id,
      String subject_id,
      String type,
      String status,
      BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/admin-students/$section_id/");
        print("getLmsStudent Url>>$url");
        // response = await get(url, headers: header);
        response = await dio.post(
            "$baseUrl/infotute/teacher_elective_mil_view/",
            options: d.Options(headers: header),
            data: {
              "unique_id"  : unique_id,
              "section_id" : section_id,
              "subject_id" : subject_id,
              "type"       : type,
              "status"     : status,
            });

        print("getLmsStudent response>>${response.data}");

        if (response.statusCode == 201) {
          return resultInApi(response.data, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            assignRemoveAllocate(unique_id, section_id, subject_id, type, status, context);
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

  Future<Map> sendPushNotificationStudent(Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/sms_push/push/");
        print("sendPushNotificationStudent url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post("$baseUrl/infotute/sms_push/push/",
            options: d.Options(headers: header), data: requestBody);
        print("sendPushNotificationStudent response body>>${response.data}");

        if (response.statusCode == 201) {
          Map body = response.data;
          return resultInApi(body, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            sendPushNotificationStudent(requestBody, context);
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

  Future<Map> sendSmsNotificationStudent(
      Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/sms_push/sent_sms/");
        print("sendPushNotificationStudent url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post("$baseUrl/infotute/sms_push/sent_sms/",
            options: d.Options(headers: header), data: requestBody);
        print("sendPushNotificationStudent response body>>${response.data}");

        if (response.statusCode == 201) {
          Map body = response.data;
          return resultInApi(body, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            sendSmsNotificationStudent(requestBody, context);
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

  Future<Map> sendEmailNotificationStudent(
      Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        // d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/sentmail/");

        d.FormData? formData;
        if (requestBody["file"] != null) {
          formData = d.FormData.fromMap({
            "file": await d.MultipartFile.fromFile(requestBody['file'].path,
                filename: requestBody['file'].path.split('/').last),
            "type": requestBody['type'],
            "email_to": requestBody['email_to'],
            "message": requestBody['message'],
            "subject": requestBody['subject'],
          });
        } else {
          formData = d.FormData.fromMap({
            "type": requestBody['type'],
            "email_to": requestBody['email_to'],
            "message": requestBody['message'],
            "subject": requestBody['subject'],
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
                await sendEmailNotificationStudent(
                    requestBody, context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/sentmail/",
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
            sendEmailNotificationStudent(requestBody, context);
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
                  await sendEmailNotificationStudent(
                      requestBody, context); // Retry the operation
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

  Future<Map> getGradeList(String section_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/grade-periods-list/$section_id/");
        print("GetGradeList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/grade-periods-list/$section_id/",
            options: d.Options(headers: header));
        print("GetGradeList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getGradeList(section_id, context);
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
  Future<Map> getSkillsList(String section_id,String gpId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/skill_view/$section_id/$gpId");
        print("GetGradeList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/skill_view/$section_id/$gpId",
            options: d.Options(headers: header));
        print("GetGradeList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getSkillsList(section_id,gpId, context);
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
  Future<Map> getElementList(String section_id,String gpId,String skillId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/skill_view/$section_id/$gpId/$skillId");
        print("GetGradeList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/skill_view/$section_id/$gpId/$skillId",
            options: d.Options(headers: header));
        print("GetGradeList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getElementList(section_id,gpId,skillId, context);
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
  Future<Map> getStudentListFromElement(String section_id,String gpId,String skillId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/skill_student_view/$section_id/$gpId/$skillId");
        print("GetGradeList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/skill_student_view/$section_id/$gpId/$skillId",
            options: d.Options(headers: header));
        print("GetGradeList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getStudentListFromElement(section_id,gpId,skillId, context);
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

  Future<Map> getRemarkList(String skillId,BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.get(
            "$baseUrl/infotute/remark_view/$skillId",
            options: d.Options(headers: header));
        print("GetGradeList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getRemarkList(skillId, context);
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

  Future<Map> getTestList(String section_id, String subject_id,
      String grade_period_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/assessment-list/$section_id/$subject_id/$grade_period_id/");
        print("GetGradeList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/assessment-list/$section_id/$subject_id/$grade_period_id/",
            options: d.Options(headers: header));
        print("GetGradeList response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;

          return resultInApi(body, false);
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getTestList(section_id, subject_id, grade_period_id, context);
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

  Future<Map> getMarkList(
      String section_id, subject_id, grade_id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/student-marks-list/$section_id/$subject_id/$grade_id/list/");
        print("getMarkList url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/student-marks-list/$section_id/$subject_id/$grade_id/list/",
            options: d.Options(headers: header));

        print("getMarkList response>>${response.data}");

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);

          List<dynamic> body = response.data;
          List<MarkListResponse> markListResponse =
              body.map((item) => MarkListResponse.fromJson(item)).toList();
          return resultInApi(markListResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getMarkList(section_id, subject_id, grade_id, context);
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

  Future<Map> insertMark(
      String uniqueId, examId, Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/update-student-grade/$uniqueId/$examId/");
        print("insertMark url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/update-student-grade/$uniqueId/$examId/",
            data: requestBody,
            options: d.Options(headers: header));

        print("insertMark response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            Map body = response.data;
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            insertMark(uniqueId, examId, requestBody, context);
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

  Future<Map> insertMarkCoScholistic(
      String section_id,String gpId,String skillId,Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/skill_student_view/$section_id/$gpId/$skillId/");
        print("insertMark url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/skill_student_view/$section_id/$gpId/$skillId/",
            data: requestBody,
            options: d.Options(headers: header));

        print("insertMark response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            Map body = response.data;
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            insertMarkCoScholistic(section_id,gpId,skillId,requestBody,context);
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

  Future<Map> deleteStudMarks(
      String uniqueId, examId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/delete-student-grade/$uniqueId/$examId/");
        print("insertMark url>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/delete-student-grade/$uniqueId/$examId/",
            options: d.Options(headers: header));

        print("insertMark response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            Map body = response.data;
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          print("body>>.${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteStudMarks(uniqueId, examId, context);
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

  Future<Map> getEventCategory(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/event-categories/");
        print("getEventcategory url>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/event-categories/",
            options: d.Options(headers: header));

        print("getEventcategory response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          EventCategoryResponse eventCategoryResponse =
              EventCategoryResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(eventCategoryResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getEventCategory(context);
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

  Future<Map> createEvent(Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/school-calendar-events/");
        print("createEvent url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post("$baseUrl/infotute/school-calendar-events/",
            options: d.Options(headers: header), data: requestBody);
        print("createEvent response>>${response.data}");

        if (response.statusCode == 201) {
          Map body = response.data;

          print("createEvent body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createEvent(requestBody, context);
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

  Future<Map> deleteEvent(String id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/school-calendar-events/$id/");
        print("deleteEvent url>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/school-calendar-events/$id/",
            options: d.Options(headers: header));

        print("deleteEvent response>>${response.data}");
        if (response.statusCode == 200) {
          Map body = response.data;

          print("deleteEvent body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteEvent(id, context);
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

  Future<Map> createNotice(Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/school-calendar-notices/");
        print("createNotice url>>$url");
        var request = MultipartRequest('POST', url);
        request.headers.addAll(header);

        if (requestBody.containsKey('attachment')) {
          String filePath = requestBody['attachment'];
          var file = await MultipartFile.fromPath('attachment', filePath,
              contentType: MediaType.parse(
                  lookupMimeType(filePath) ?? 'application/octet-stream'));
          request.files.add(file);
          requestBody.remove('attachment');
        }
        requestBody.forEach((key, value) {
          request.fields[key] = value.toString();
        });

        var response = await request.send();
        if (response.statusCode == 201) {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var data = jsonDecode(responseString);
          return resultInApi(data['message'], false);
        } else {
          var responseData = await response.stream.toBytes();
          var responseString = String.fromCharCodes(responseData);
          var body = jsonDecode(responseString);
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createNotice(requestBody, context);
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

  Future<Map> deleteNotice(String id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/school-calendar-notices/$id/");
        print("deleteNotice url>>$url");
        // response = await delete(url, headers: header);
        response = await dio.delete(
            "$baseUrl/infotute/school-calendar-notices/$id/",
            options: d.Options(headers: header));

        print("deleteNotice response>>${response.data}");
        if (response.statusCode == 200) {
          Map body = response.data;

          print("deleteNotice body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            deleteNotice(id, context);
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

  Future<Map> createHoliday(Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url =
            Uri.parse("$baseUrl/infotute/school-calendar-holidays-create/");
        print("createHoliday url>>$url");
        // response = await post(url, headers: header, body: requestBody);
        response = await dio.post(
            "$baseUrl/infotute/school-calendar-holidays-create/",
            data: requestBody,
            options: d.Options(headers: header));

        print("createHoliday response>>${response.data}");

        if (response.statusCode == 201) {
          Map body = response.data;

          print("createHoliday body>>$body");
          if (body['status'] == "error") {
            return resultInApi(body['message'], true);
          } else {
            return resultInApi(body['message'], false);
          }
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            createHoliday(requestBody, context);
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

  Future<Map> getAttendance(String date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/my-attendance/$date/");
        print("getAttendance url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/my-attendance/$date/",
            options: d.Options(headers: header));

        print("getAttendance teacher Response body>>>${response.data}");

        print("getAttendance teacher Response status>>>${response.statusCode}");
        if (response.statusCode == 200) {
          Map body = response.data;
          return resultInApi(body, false);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAttendance(date, context);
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

  Future<Map> getOverAllAttendance(String uniqueId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        response = await dio.get("$baseUrl/infotute/overall-attendance/$uniqueId/day/",
            options: d.Options(headers: header));
        if (response.statusCode == 200) {
          Map body = response.data;
          return resultInApi(body, false);
        } else if (response.statusCode == 401) {
          Navigator.pushAndRemoveUntil(
              context,
              CustomRoute(
                  builder: (context) => LoginScreen(
                    isLogin: true,
                  )),
                  (route) => false);
          return resultInApi(response.data['message'], true);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getOverAllAttendance(uniqueId, context);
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

  Future<Map> getUploadData(String user, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/photos/$user/");
        print("getUploadData url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/photos/$user/",
            options: d.Options(headers: header));
        print("getUploadData Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          return resultInApi(body, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getUploadData(user, context);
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

  Future<Map> uploadData(
      String user, File profileImage, BuildContext context) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/photos/$user/");
        print("uploadData>>url>>$url");

        d.FormData? formData = d.FormData.fromMap({
          "value": await d.MultipartFile.fromFile(profileImage.path,
              filename: profileImage.path.split('/').last),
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
                await uploadData(
                    user, profileImage, context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/photos/$user/",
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
            uploadData(user, profileImage, context);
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
                  await uploadData(
                      user, profileImage, context); // Retry the operation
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

  Future<Map> updateDetails(
      String uniqueID, Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url =
            Uri.parse("$baseUrl/infotute/update-student-details/$uniqueID/");
        print("updateDetails url>>>$url");
        // response = await put(url, headers: header, body: requestBody);
        response = await dio.put(
            "$baseUrl/infotute/update-student-details/$uniqueID/",
            data: requestBody,
            options: d.Options(headers: header));
        print("updateDetails response>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            updateDetails(uniqueID, requestBody, context);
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

  Future<Map> getLeaveList(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/leave-management/");
        print("getLeaveList url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/leave-management/",
            options: d.Options(headers: header));

        print("getLeaveList Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          LeaveListResponse leaveListResponse =
              LeaveListResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(leaveListResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLeaveList(context);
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

  Future<Map> getLeaveView(String id, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/leave-management/$id/");
        print("getLeaveView url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/leave-management/$id/",
            options: d.Options(headers: header));
        print("getLeaveView Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          LeaveManagementResponse leaveManagementResponse =
              LeaveManagementResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(leaveManagementResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLeaveView(id, context);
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

  Future<Map> leaveRequest(Map requestBody, BuildContext context) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        d.FormData? formData;
        if (requestBody["attachment"] != null) {
          formData = d.FormData.fromMap({
            "attachment": await d.MultipartFile.fromFile(
                requestBody['attachment'].path,
                filename: requestBody['attachment'].path.split('/').last),
            "date_from": requestBody['date_from'],
            "date_till": requestBody['date_till'],
            "halfday": requestBody['halfday'],
            "l_m": requestBody['l_m'],
            "reason": requestBody['reason'],
          });
        } else {
          formData = d.FormData.fromMap({
            "date_from": requestBody['date_from'],
            "date_till": requestBody['date_till'],
            "halfday": requestBody['halfday'],
            "l_m": requestBody['l_m'],
            "reason": requestBody['reason'],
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
                await leaveRequest(requestBody, context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/leave-request/",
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
            leaveRequest(requestBody, context);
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
                      requestBody, context); // Retry the operation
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

  Future<Map> checkPermission(BuildContext context, String permission) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url =
            Uri.parse("$baseUrl/infotute/roles-permissions-check/permission/");
        print("checkPermission url>>>$url");
        response = await dio.post(
            "$baseUrl/infotute/roles-permissions-check/permission/",
            options: d.Options(headers: header),
            data: {"permission_role_list": permission});
        print("checkPermission Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          PermissionCheckResponse permissionCheckResponse =
              PermissionCheckResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(permissionCheckResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            checkPermission(context, permission);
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

  Future<Map> getApprovalCountList(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/approve-count-list/");
        print("getApprovalCountList url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/approve-count-list/",
            options: d.Options(headers: header));
        print("getApprovalCountList Response body>>>${response.data}");
        if (response.statusCode == 200) {
          Map body = response.data;
          ApproveCountResponse approveCountResponse =
              ApproveCountResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(approveCountResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getApprovalCountList(context);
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

  Future<Map> getIdentityImage(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/face_recognition_view/");
        print("getIdentityImage url>>>$url");
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/face_recognition_view/?user_type=other",
            options: d.Options(headers: header));

        print("getIdentityImage Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          IdentityImageResponse imageResponse =
              IdentityImageResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(imageResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['detail'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getIdentityImage(context);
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

  Future<Map> postVerificationPhoto(File image, BuildContext context) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/face_recognition_view/");

        d.FormData? formData = d.FormData.fromMap({
          "image_name": await d.MultipartFile.fromFile(image.path,
              filename: image.path.split('/').last),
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
                await postVerificationPhoto(
                    image, context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/face_recognition_view/",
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
            postVerificationPhoto(image, context);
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
                  await postVerificationPhoto(
                      image, context); // Retry the operation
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

  Future<Map> identityImageStatus(String id, BuildContext context,bool isApprove) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/face_recognition_view/$id/");
        print("identityImageStatus url>>>$url");
        response = await dio.put("$baseUrl/infotute/face_recognition_view/$id/",
            options: d.Options(headers: header),
            data: {
              "status": isApprove ? "approved" : "rejected",
            });
        print("identityImageStatus Response body>>>${response.data}");
        print("identityImageStatus Response ststus>>>${response.statusCode}");

        if (response.statusCode == 200) {
          Map body = response.data;
          return resultInApi(body['message'], false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            identityImageStatus(id, context,isApprove);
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

  Future<Map> getLeaveApprove(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.get(
            "$baseUrl/infotute/student-leave-request-view/",
            options: d.Options(headers: header));

        print("getLeaveApprove Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          LeaveApproveResponse leaveApproveResponse =
              LeaveApproveResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(leaveApproveResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLeaveApprove(context);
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

  Future<Map> acceptLeaveRequestForStdNew(BuildContext context, String userId,
      String leaveRequestId, Map leaveStatus) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        response = await dio.put(
            "$baseUrl/infotute/student-leave-request/$userId/$leaveRequestId/",
            options: d.Options(headers: header),
            data: leaveStatus);

        print("getLeaveApprove Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          return resultInApi(body, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            acceptLeaveRequestForStdNew(context, userId, leaveRequestId, leaveStatus);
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

  Future<Map> getAttendanceInOut(String date, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/attendance-in-out/$date/");
        print("getAttendanceInOut url>>>$url");
        response = await dio.get("$baseUrl/infotute/attendance-in-out/$date/",
            options: d.Options(headers: header));
        print("getAttendanceInOut Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          AttendanceInOutResponse inOutResponse =
              AttendanceInOutResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(inOutResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAttendanceInOut(date, context);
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

  Future<Map> selfAttendance(String status, image, BuildContext context) async {
    print("status???$status");
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/my-attendance/");
        print("self-attendance>>url>>$url");

        d.FormData? formData = d.FormData.fromMap({
          "image": await d.MultipartFile.fromFile(image.path,
              filename: image.path.split('/').last),
          "status": status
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
                await selfAttendance(
                    status, image, context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        d.Response response = await dio.post(
          "$baseUrl/infotute/my-attendance/",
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
            selfAttendance(status, image, context);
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
                  await selfAttendance(
                      status, image, context); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "";
      if (internetCheck == 1) {
        msg = "Slow internet connection";
        selfAttendance(status, image, context);
      } else {
        msg = "Internet not available";
      }
      return resultInApi(msg, true);
    }
  }

  Future<Map> getRegularization(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/regularization/");
        print("getRegularization url>>>$url");
        response = await dio.get("$baseUrl/infotute/regularization/",
            options: d.Options(headers: header));
        print("getRegularization Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          RegularizationResponse regularizationResponse =
              RegularizationResponse.fromJson(body as Map<String, dynamic>);
          return resultInApi(regularizationResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getRegularization(context);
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

  Future<Map> getElectiveMilData(
      String classId, String sectionId, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse(
            "$baseUrl/infotute/elective-mil-subjects/mil/$classId/$sectionId/");
        print("getElectiveMilData url>>>$url");
        response = await dio.get(
            "$baseUrl/infotute/elective-mil-subjects/mil/$classId/$sectionId/",
            options: d.Options(headers: header));

        print("getElectiveMilData Response body>>>${response.data}");

        if (response.statusCode == 200) {
          Map body = response.data;
          ElectiveMilModel regularizationResponse =
              ElectiveMilModel.fromJson(body as Map<String, dynamic>);
          return resultInApi(regularizationResponse, false);
        } else {
          Map body = response.data;
          return resultInApi(body['message'], true);
        }
      }  on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getElectiveMilData(classId, sectionId, context);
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

class ProgressDialog extends StatefulWidget {
  final Function() onRetry;
  final bool showRetryButton;

  const ProgressDialog(
      {Key? key, required this.onRetry, required this.showRetryButton})
      : super(key: key);

  @override
  ProgressDialogState createState() => ProgressDialogState();
}

class ProgressDialogState extends State<ProgressDialog> {
  double _progress = 0;

  void updateProgress(double progress) {
    setState(() {
      _progress = progress;
    });
  }

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      title: Text('Uploading...'),
      content: Column(
        mainAxisSize: MainAxisSize.min,
        children: <Widget>[
          Text('Please wait'),
          SizedBox(height: 20),
          if (!widget.showRetryButton) ...[
            CircularProgressIndicator(),
            SizedBox(height: 10),
            Text('Progress: ${_progress.toStringAsFixed(2)}%'),
            SizedBox(height: 10),
          ],
          if (widget.showRetryButton)
            ElevatedButton(
              onPressed: widget.onRetry,
              child: Text('Retry'),
            ),
        ],
      ),
    );
  }
}
