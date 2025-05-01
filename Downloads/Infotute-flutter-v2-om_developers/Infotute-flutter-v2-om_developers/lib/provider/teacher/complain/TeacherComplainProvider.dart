import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/Complain/ComplainSearchResponse.dart';
import 'package:infotute_app/models/Teacher/Complain/MyComplainResponse.dart';

class TeacherComplainProvider extends ChangeNotifier{
  TeacherRepository teacherRepository = TeacherRepository();

  ValidationItem _title = ValidationItem(null, null);
  ValidationItem _description = ValidationItem(null, null);

  String _titleText = "";
  String _descriptionText = "";

  ValidationItem get title => _title;
  ValidationItem get description => _description;

  String get titleText => _titleText;
  String get descriptionText => _descriptionText;

  MyComplainResponse? _complainResponse;
  ComplainSearchResponse? _searchResponse;

  MyComplainResponse? get complainResponse => _complainResponse;
  ComplainSearchResponse? get searchResponse => _searchResponse;


  bool get isValid {
    if (_title.value != null && _description.value != null) {
      return true;
    } else {
      return false;
    }
  }

  void changeTitle(String value) {
    _titleText = value;


    if (value.isEmpty) {
      _title = ValidationItem(null, "Field Required");
    }
    else {
      _title = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changeDescription(String value) {
    _descriptionText = value;


    if (value.isEmpty) {
      _description = ValidationItem(null, "Field Required");
    }
    else {
      _description = ValidationItem(value, null);
    }
    notifyListeners();
  }



  Future<MyComplainResponse?> getMyComplain(BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getMyComplain(context);
    print("getMyComplain Result provider>>${result.toString()}");

    if (!result["isError"]) {
      MyComplainResponse? response = result["value"];

      if (response != null) {
        _complainResponse = response;
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return _complainResponse;
  }

  Future<MyComplainResponse?> getAssignedComplain(BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getAssignComplain(context);
    print("getAssignedComplain Result provider>>${result.toString()}");

    if (!result["isError"]) {
      MyComplainResponse? response = result["value"];

      if (response != null) {
        _complainResponse = response;
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return _complainResponse;
  }

  Future<MyComplainResponse?> getComplainManager(BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getComplainManger(context);
    print("getComplainManager Result provider>>${result.toString()}");

    if (!result["isError"]) {
      MyComplainResponse? response = result["value"];

      if (response != null) {
        _complainResponse = response;
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return _complainResponse;
  }

  Future<Map<String,dynamic>?> getComplainActions(BuildContext context,String id,FToast fToast) async{
    Map result = await teacherRepository.getComplainActions(context,id);
    print("getComplainManager Result provider>>${result.toString()}");

    if (!result["isError"]) {
      Map? response = result["value"];
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }

  Future<String?> changeComplainStatus(BuildContext context,String user, String complainId, String complainStatus, String feedbackDesc, File? file,FToast fToast) async{
    Map result = await teacherRepository.changeComplainStatus(context,user,complainId,complainStatus,feedbackDesc,file);
    print("getComplainManager Result provider>>${result.toString()}");

    if (!result["isError"]) {
      String response = result["value"];

      Navigator.pop(context);
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }

  Future<String?> postComplainAction(BuildContext context, String complainId, String actionDesc, File? file,FToast fToast) async{
    Map result = await teacherRepository.postComplainAction(context,complainId,actionDesc,file);
    print("getComplainManager Result provider>>${result.toString()}");

    if (!result["isError"]) {
      String response = result["value"];
      Navigator.pop(context);
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();

    return result["value"];
  }

  Future<Map> assignComplainUser(String id,userId,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.assignComplainUser(id,userId,context);
    print("result of assignComplainUser>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value']['message'], fToast);
      Navigator.of(context).pop(true);

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<Map> createComplain(cat_id,title,desc,File? attach,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createComplain(context,cat_id, title, desc,attach);
    print("result of createComplin>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<ComplainSearchResponse?> getSearchComplain(String searchValue,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getSearchComplain(searchValue,context);
    print("result in getSearchComplain provider>>>${result.toString()}");

    if (!result["isError"]) {
      ComplainSearchResponse response = result['value'];
      print("getSearchComplain provider Response>>${response.allComplainList}");

      if (response != null) {
        _searchResponse = response;
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _searchResponse;

  }

}


class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}