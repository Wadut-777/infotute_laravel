import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/workShop/TeacherWorkshopResponse.dart';
import 'package:infotute_app/models/Teacher/lms/workShop/WorkShopDetailResponse.dart';


class TeacherWorkshopProvider extends ChangeNotifier{
  ValidationItem _title = ValidationItem(null, null);
  ValidationItem _discription = ValidationItem(null, null);

  String _titleText = "";
  String _descriptionText = "";



  ValidationItem get title => _title;
  ValidationItem get description => _discription;


  String get titleText => _titleText;
  String get descriptionText => _descriptionText;


  DateTime selectedDate = DateTime.now();
  TeacherRepository teacherRepository = TeacherRepository();

  TeacherWorkshopResponse? _workshopResponse;
  WorkShopDetailResponse? _workshopDetailResponse;

  TeacherWorkshopResponse? get workshopResponse => _workshopResponse;
  WorkShopDetailResponse? get workshopDetailResponse => _workshopDetailResponse;

  bool get isValid {
    if (title.value != null && description.value != null ) {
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
      _discription = ValidationItem(null, "Field Required");
    }
    else {
      _discription = ValidationItem(value, null);
    }
    notifyListeners();
  }


  Future<TeacherWorkshopResponse?> getLmsWorkshop(String section_id,subject_id,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getLmsWorkshop(section_id, subject_id,context);

    if(!result['isError']){
      TeacherWorkshopResponse response = result['value'];

      if (response != null) {
        _workshopResponse = response;
      }
    }
    else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _workshopResponse;
  }

  Future<WorkShopDetailResponse?> getWorkshopDetail(String section_id,subject_id,id,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getWorkshopDetail(section_id, subject_id, id,context);

    if(!result['isError']){
      WorkShopDetailResponse response = result['value'];

      if (response != null) {
        _workshopDetailResponse = response;
      }
    }
    else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _workshopDetailResponse;
  }

  Future<void> createWorkshop(String section_id,subject_id,Map<String,dynamic> requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createWorkshop(section_id,subject_id,requestBody,context);


    if(!result["isError"]){
      Map? response = result["value"];

      if(response != null){
        // _studentVisitResponse = response;
        ToastUtils.showToast(response['message'].toString(), fToast);
        Navigator.of(context).pop(true);
      }
    }else{
      print("else value>>${result.toString()}");
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<void> editWorkshop(String section_id,subject_id,id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.editWorkshop(section_id, subject_id, id, requestBody,context);

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }


  Future<Map> deleteWorkshop(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteWorkshop(section_id,subject_id,id,context);

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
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