import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/leave/LeaveListResponse.dart';
import 'package:infotute_app/models/Teacher/leave/management/LeaveManagementResponse.dart';



class TeacherLeaveProvider extends ChangeNotifier{

  TeacherRepository teacherRepository = TeacherRepository();

  LeaveListResponse? _leaveListResponse;
  LeaveManagementResponse? _leaveManagementResponse;

  LeaveListResponse? get leaveListResponse => _leaveListResponse;
  LeaveManagementResponse? get leaveManagementResponse => _leaveManagementResponse;


  Future<LeaveListResponse?> getLeaveList(BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getLeaveList(context);

    if(!result['isError']){
      LeaveListResponse response = result['value'];

      if (response != null) {
        _leaveListResponse = response;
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
    return _leaveListResponse;
  }

  Future<LeaveManagementResponse?> getLeaveView(String id,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getLeaveView(id,context);

    if(!result['isError']){
      LeaveManagementResponse response = result['value'];

      if (response != null) {
        _leaveManagementResponse = response;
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
    return _leaveManagementResponse;
  }

  Future<void>  leaveRequest(Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.leaveRequest(requestBody,context);
    print("leaveRequest in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider leaveRequest>>${response}");
      if(response != null && response.isNotEmpty){

        ToastUtils.showToast(response.toString(), fToast);
        Navigator.of(context).pop(true);
      }
    }else{
      print("else value>>${result.toString()}");
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }
}