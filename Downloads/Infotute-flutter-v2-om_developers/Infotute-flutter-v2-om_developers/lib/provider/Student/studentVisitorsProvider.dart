// ignore_for_file: use_build_context_synchronously, avoid_print

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/CreateStudentVisitResponse.dart';
import 'package:infotute_app/models/student/StudentVisitRequestResponse.dart';
import 'package:intl/intl.dart';

class StudentVisitorsProvider extends ChangeNotifier {
  ValidationItem _comingFrom = ValidationItem(null, null);
  ValidationItem _representing = ValidationItem(null, null);
  /* ValidationItem _visitDate = ValidationItem(null, null);
  ValidationItem _visitTime = ValidationItem(null, null);
  ValidationItem _alongWith = ValidationItem(null, null);*/

  String _comingFromText = "";
  String _represtingText = "";
  String _formattedDate = "";
  String _formattedTime = '';

  ValidationItem get comingFrom => _comingFrom;
  ValidationItem get representing => _representing;
  /*ValidationItem get visitDate => _visitDate;
  ValidationItem get visitTime => _visitTime;
  ValidationItem get alongWith => _alongWith;*/

  String get comingFromText => _comingFromText;
  String get represtingText => _represtingText;
  String get dateformate => _formattedDate;
  String get timeformate => _formattedTime;

  StudentVisitRequestResponse? _requestResponse;
  CreateStudentVisitResponse? _studentVisitResponse;

  StudentVisitRequestResponse? get studentVisitors => _requestResponse;
  CreateStudentVisitResponse? get studentVisitResponse => _studentVisitResponse;

  DateTime selectedDate = DateTime.now();

  StudentRepository studentRepository = StudentRepository();

  bool get isValid {
    if (_comingFrom.value != null && _representing.value != null) {
      return true;
    } else {
      return false;
    }
  }

  void changeComingFrom(String value) {
    _comingFromText = value;

    if (value.isEmpty) {
      _comingFrom = ValidationItem(null, "Field Required");
    } else {
      _comingFrom = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changeRepresenting(String value) {
    _represtingText = value;

    if (value.isEmpty) {
      _representing = ValidationItem(null, "Field Required");
    } else {
      _representing = ValidationItem(value, null);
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
      _formattedDate = DateFormat('yyyy-MM-dd').format(selectedDate);
    }
    notifyListeners();
  }

  Future<void> selectTime(BuildContext context) async {
    TimeOfDay? pickedTime = await showTimePicker(
      initialTime: TimeOfDay.now(),
      context: context,
      /*builder: (context, childWidget) {
          return MediaQuery(
              data: MediaQuery.of(context).copyWith(
                // Using 24-Hour format
                  alwaysUse24HourFormat: true),
              // If you want 12-Hour format, just change alwaysUse24HourFormat to false or remove all the builder argument
              child: childWidget!);
        }*/
    );
    if (pickedTime != null) {
      print("pick time??${pickedTime.format(context)}"); //output 10:51 PM
      DateTime parsedTime =
          DateFormat.Hm().parse(pickedTime.format(context).toString());

      print("parsed-time${parsedTime}"); //output 1970-01-01 22:53:00.000

      _formattedTime = DateFormat('HH:mm:ss').format(parsedTime);
      print(_formattedTime); //output 14:59:00

      /*  _formattedTime = pickedTime.format(context);
      print(_formattedTime);*/
    } else {
      print("Time is not selected");
    }
    notifyListeners();
  }

  Future<StudentVisitRequestResponse?> getStudentVisitors(
      FToast fToast, BuildContext context) async {
    print("getStudentVisitors..");
    Map result = await studentRepository.getStudentVisitors(context);

    print("getStudentVisitors in provider>>${result.toString()}");
    if (!result["isError"]) {
      StudentVisitRequestResponse? response = result["value"];

      if (response != null) {
        _requestResponse = response;
        print("parentRespnse user type>>${_requestResponse!.visitors_list}");

        // ToastUtils.showToast(result['value'], fToast);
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
    return _requestResponse;
  }

  Future<void> createStudentVisitor(String id, coming_from, represnting,
      along_With, date_time, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.createStudentVisitor(
        id, coming_from, represnting, along_With, date_time,context);

    print("createStudentVisitor in provider >>${result.toString()}");

    if (!result["isError"]) {
      CreateStudentVisitResponse? response = result["value"];

      print("response in provider createVisitor>>${response!.message}");
      if (response != null) {
        _studentVisitResponse = response;
        ToastUtils.showToast(response.message.toString(), fToast);
        Navigator.of(context).pop(true);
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
}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}
