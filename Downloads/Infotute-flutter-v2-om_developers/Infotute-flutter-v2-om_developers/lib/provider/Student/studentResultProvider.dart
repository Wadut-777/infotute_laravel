import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentResultResponse.dart';

class StudentResultProvider extends ChangeNotifier{
  StudentRepository studentRepository = StudentRepository();

  StudentResultResponse? _resultResponse;
  StudentResultResponse? get resultResponse => _resultResponse;


  Future<StudentResultResponse?> getStudentResult(String uniq_id,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getStudentResult(uniq_id,context);

    print("getStudentResult in provider>>${result.toString()}");
    if (!result["isError"]) {
      StudentResultResponse? response = result["value"];

      if (response != null) {
        _resultResponse = response;
        print("getStudentResult user type>>${_resultResponse!.image}");

      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return _resultResponse;
  }

  Future<Map?> getGradePeriodList(String section_id,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getGradePeriodList(section_id,context);

    print("getStudentResult in provider>>${result.toString()}");
    if (!result["isError"]) {

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }
  Future<Map?> getGradePeriodListPrinciple(String section_id,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getGradePeriodListPrinciple(section_id,context);

    print("getStudentResult in provider>>${result.toString()}");
    if (!result["isError"]) {

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }
  Future<Map?> getAssessmentDetails(String studentUniqueId,String gradeId,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getAssessmentDetails(studentUniqueId,gradeId,context);

    print("getStudentResult in provider>>${result.toString()}");
    if (!result["isError"]) {

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }

  Future<Map?> getHallTicketDetails(String studentUniqueId,String gradeId,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getHallTicketDetails(studentUniqueId,gradeId,context);

    print("getStudentResult in provider>>${result.toString()}");
    if (!result["isError"]) {

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }


}