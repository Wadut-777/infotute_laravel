import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/TaskSchedule/TeacherTaskScheduleResponse.dart';
import 'package:infotute_app/models/student/ClassScheduleResponse.dart';
import 'package:intl/intl.dart';

class ClassScheduleProvider extends ChangeNotifier{
  ClassScheduleResponse? _scheduleResponse;
  TeacherTaskScheduleResponse? _taskScheduleResponse;

  ClassScheduleResponse? get scheduleResponse => _scheduleResponse;
  TeacherTaskScheduleResponse? get taskScheduleResponse => _taskScheduleResponse;

  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());

  StudentRepository studentRepository = StudentRepository();
  TeacherRepository teacherRepository = TeacherRepository();

  void changeDate(BuildContext context) async{
   DateTime? pickDate = await showDatePicker(
        context: context,
        initialDate: DateTime.now(),
        firstDate: DateTime(1995),
        lastDate: DateTime(2100),
       /* builder: (BuildContext context, Widget? child) {
          return Theme(
            data: ThemeData.dark().copyWith(
              colorScheme: ColorScheme.dark(
                primary: Color(0xff03D5BF),
                onPrimary: Colors.white,
                surface: Color(0xff03D5BF),
                onSurface: Colors.black,

              ),
              dialogBackgroundColor: Colors.white,
            ),
            child: child!,
          );
        }*/
    );
   if(pickDate != null ){
     finalDate = DateFormat("yyyy-MM-dd").format(pickDate);
   }
   notifyListeners();
  }

  Future<ClassScheduleResponse?> getClassSchedule(String stud_id,finalDate, FToast fToast,BuildContext context) async{
    print("getClassSchedule...");
    Map result = await  studentRepository.getClassSchedule(stud_id, finalDate,context);
    print("result in provider of classSchedule>>${result.toString()}");
    if (!result["isError"]) {
      ClassScheduleResponse response = result['value'];
      print("ClassSchedule provider Response>>${response.class_teacher}");

      if (response != null) {
        // _isSearchSubmitted = true;
        _scheduleResponse = response;
      }
    }
    else {
      if(result['value'] == "Given token not valid for any token type"){
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _scheduleResponse;
  }

  Future<TeacherTaskScheduleResponse?> getTaskSchedule(String date,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getTaskSchedule(date,context);

    if (!result["isError"]) {
      TeacherTaskScheduleResponse response = result['value'];

      if (response != null) {
        _taskScheduleResponse = response;
      }
    }
    else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _taskScheduleResponse;

  }

}