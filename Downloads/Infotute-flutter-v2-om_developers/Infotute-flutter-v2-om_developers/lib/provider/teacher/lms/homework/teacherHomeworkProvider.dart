// ignore_for_file: use_build_context_synchronously

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/homework/HomeworkDetailResponse.dart';
import 'package:infotute_app/models/Teacher/lms/homework/TeacherHomeworkResponse.dart';
import 'package:intl/intl.dart';

class TeacherHomeworkProvider extends ChangeNotifier {
  ValidationItem _title = ValidationItem(null, null);
  ValidationItem _discription = ValidationItem(null, null);

  String _titleText = "";
  String _descriptionText = "";
  String _availableDate = "";
  String _availableTime = '';
  String _dueDate = "";
  String _dueTime = '';

  ValidationItem get title => _title;
  ValidationItem get description => _discription;

  String get titleText => _titleText;
  String get descriptionText => _descriptionText;
  String get availableDate => _availableDate;
  String get availableTime => _availableTime;
  String get dueDate => _dueDate;
  String get dueTime => _dueTime;

  DateTime selectedDate = DateTime.now();
  TeacherRepository teacherRepository = TeacherRepository();

  TeacherHomeworkResponse? _homeworkResponse;
  HomeworkDetailResponse? _homeworkDetailResponse;

  TeacherHomeworkResponse? get homeworkResponse => _homeworkResponse;
  HomeworkDetailResponse? get homeworkDetailResponse => _homeworkDetailResponse;

  bool get isValid {
    if (title.value != null && description.value != null) {
      return true;
    } else {
      return false;
    }
  }

  void changeTitle(String value) {
    _titleText = value;

    if (value.isEmpty) {
      _title = ValidationItem(null, "Field Required");
    } else {
      _title = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changeDescription(String value) {
    _descriptionText = value;

    if (value.isEmpty) {
      _discription = ValidationItem(null, "Field Required");
    } else {
      _discription = ValidationItem(value, null);
    }
    notifyListeners();
  }

  Future<void> selectDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
        context: context,
        initialDate: selectedDate,
        firstDate: DateTime(2023),
        lastDate: DateTime(2101));
    if (picked != null && picked != selectedDate) {
      // date = true;
      selectedDate = picked;
      _availableDate = DateFormat('yyyy-MM-dd').format(selectedDate);
    }
    notifyListeners();
  }

  Future<void> selectDueDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
        context: context,
        initialDate: selectedDate,
        firstDate: DateTime(2023),
        lastDate: DateTime(2101));
    if (picked != null && picked != selectedDate) {
      // date = true;
      selectedDate = picked;
      _dueDate = DateFormat('yyyy-MM-dd').format(selectedDate);
    }
    notifyListeners();
  }

  Future<void> selectTime(BuildContext context) async {
    TimeOfDay? pickedTime = await showTimePicker(
      initialTime: TimeOfDay.now(),
      context: context,
    );
    if (pickedTime != null) {
      print("pick time??${pickedTime.format(context)}"); //output 10:51 PM
      DateTime parsedTime =
          DateFormat.Hm().parse(pickedTime.format(context).toString());
      print("parsed-time$parsedTime"); //output 1970-01-01 22:53:00.000

      _availableTime = DateFormat('HH:mm:ss').format(parsedTime);
      print(_availableTime); //output 14:59:00
    } else {
      print("Time is not selected");
    }
    notifyListeners();
  }

  Future<void> selectDueTime(BuildContext context) async {
    TimeOfDay? pickedTime = await showTimePicker(
      initialTime: TimeOfDay.now(),
      context: context,
    );
    if (pickedTime != null) {
      print("pick time??${pickedTime.format(context)}"); //output 10:51 PM
      DateTime parsedTime =
          DateFormat.Hm().parse(pickedTime.format(context).toString());
      print("parsed-time${parsedTime}"); //output 1970-01-01 22:53:00.000

      _dueTime = DateFormat('HH:mm:ss').format(parsedTime);
      print(_dueTime); //output 14:59:00
    } else {
      if (kDebugMode) {
        print("Time is not selected");
      }
    }
    notifyListeners();
  }

  Future<TeacherHomeworkResponse?> getLmsHomework(String section_id, subject_id,
      FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getLmsHomework(section_id, subject_id,context);
    print("homework result>>${result.toString()}");
    if (!result['isError']) {
      TeacherHomeworkResponse response = result['value'];

      if (response != null) {
        _homeworkResponse = response;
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
    return _homeworkResponse;
  }

  Future<HomeworkDetailResponse?> getHomeworkDetail(String section_id,
      subject_id, id, FToast fToast, BuildContext context) async {
    Map result =
        await teacherRepository.getHomeworkDetail(section_id, subject_id, id,context);

    if (!result['isError']) {
      HomeworkDetailResponse response = result['value'];

      if (response != null) {
        _homeworkDetailResponse = response;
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
    return _homeworkDetailResponse;
  }

  Future<void> createHomework(
      String section_id,
      subject_id,
      Map<String, dynamic> requestBody,
      FToast fToast,
      BuildContext context) async {
    Map result = await teacherRepository.createHomework(
        section_id, subject_id, requestBody,context);

    print("createHomework in provider >>${result.toString()}");

    if (!result["isError"]) {
      Map? response = result["value"];

      print("response in provider createHomework>>${response!['message']}");
      if (response != null) {
        // _studentVisitResponse = response;
        Navigator.of(context).pop(true);
        ToastUtils.showToast(response['message'].toString(), fToast);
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

  Future<void> editHomework(String section_id, subject_id, id, Map requestBody,
      FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.editHomework(
        section_id, subject_id, id, requestBody,context);

    print("resule>>$result");
    if (!result["isError"]) {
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

  Future<Map> deleteHomework(String section_id, subject_id, id, FToast fToast,
      BuildContext context) async {
    Map result =
        await teacherRepository.deleteHomework(section_id, subject_id, id,context);
    print("delete deleteHomework result provider>>${result.toString()}");

    if (!result["isError"]) {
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
    return result;
  }
}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}
