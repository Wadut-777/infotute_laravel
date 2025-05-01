// ignore_for_file: use_build_context_synchronously

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentCalendarEventResponse.dart';
import 'package:infotute_app/models/student/StudentCalendarHolidayResponse.dart';
import 'package:infotute_app/models/student/StudentCalendarNoticeResponse.dart';

class StudentCalendarProvider extends ChangeNotifier {
  StudentCalendarEventResponse? _eventResponse;
  StudentCalendarNoticeResponse? _noticeResponse;
  StudentCalendarHolidayResponse? _holidayResponse;

  StudentCalendarEventResponse? get eventResponse => _eventResponse;
  StudentCalendarNoticeResponse? get noticeResponse => _noticeResponse;
  StudentCalendarHolidayResponse? get holidayResponse => _holidayResponse;

  StudentRepository studentRepository = StudentRepository();

  Future<StudentCalendarEventResponse?> getCalendarEvents(
      String date, FToast fToast, BuildContext context) async {
    print("getEvents..");
    Map result = await studentRepository.getCalendarEvents(date,context);
    if (kDebugMode) {
      print("getCalendarEvents in provider>>${result.toString()}");
    }

    if (!result["isError"]) {
      StudentCalendarEventResponse response = result['value'];
      if (kDebugMode) {
        print("getCalendarEvents provider Response>>${response.calendar}");
      }

      if (response != null) {
        _eventResponse = response;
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
    return _eventResponse;
  }

  Future<StudentCalendarNoticeResponse?> getCalendarNotices(
      String date, FToast fToast, BuildContext context) async {
    print("getnotices..");
    Map result = await studentRepository.getCalendarNotices(date,context);
    print("getCalendarNotices in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentCalendarNoticeResponse response = result['value'];
      print("getCalendarNotices provider Response>>${response.calendar}");

      if (response != null) {
        _noticeResponse = response;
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
    return _noticeResponse;
  }

  Future<StudentCalendarHolidayResponse?> getCalendarHolidays(
      String date, FToast fToast, BuildContext context) async {
    print("getHolidays..");
    Map result = await studentRepository.getCalendarHolidays(date,context);
    print("getcalendarHolidays in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentCalendarHolidayResponse response = result['value'];
      if (kDebugMode) {
        print("getcalendarHolidays provider Response>>${response.calendar}");
      }

      if (response != null) {
        _holidayResponse = response;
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
    return _holidayResponse;
  }
}
