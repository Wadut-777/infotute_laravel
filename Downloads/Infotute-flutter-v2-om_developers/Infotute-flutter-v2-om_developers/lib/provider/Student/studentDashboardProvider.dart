import 'dart:convert';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentDashboardResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/service_constant.dart';



class StudentDashboardProvider extends ChangeNotifier{
  StudentRepository studentRepository = StudentRepository();

  StudentDashboardResponse? _dashboardResponse;
  StudentDashboardResponse? get dashboardResponse => _dashboardResponse;

  Future<StudentDashboardResponse?> getStudentInfo(String token,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getStudentDashboardInfo(token,context);
    print("result in provider of studentDashboard>>${result.toString()}");
    SharedPreferences sharedPreferences =
    await SharedPreferences.getInstance();
    if (!result["isError"]) {
      StudentDashboardResponse? response = result["value"];

      if (response != null) {
        _dashboardResponse = response;
      }
      sharedPreferences.setString(ServiceConstant.studentInfo, jsonEncode(response));


    } else {
      ToastUtils.showToast(result['value'], fToast);
      if(result['value'] == "Given token not valid for any token type"){
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return _dashboardResponse;
  }
}