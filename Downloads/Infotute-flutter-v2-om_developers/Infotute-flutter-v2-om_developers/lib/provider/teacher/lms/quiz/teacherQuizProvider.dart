import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/QuizDetailResponse.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/TeacherQuizResponse.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/category/QuizCategoryResponse.dart';


class TeacherQuizProvider extends ChangeNotifier{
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

  TeacherQuizResponse? _quizResponse;
  QuizDetailResponse? _quizDetailResponse;
  QuizCategoryResponse? _quizCategoryResponse;

  TeacherQuizResponse? get quizResponse => _quizResponse;
  QuizDetailResponse? get quizDetailResponse => _quizDetailResponse;
  QuizCategoryResponse? get quizCategoryResponse => _quizCategoryResponse;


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


  Future<TeacherQuizResponse?> getLmsQuiz(String section_id,subject_id,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getLmsQuiz(section_id, subject_id,context);
    print("getLmsQuiz result>>${result.toString()}");

    if(!result['isError']){
      TeacherQuizResponse response = result['value'];

      if (response != null) {
        _quizResponse = response;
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
    return _quizResponse;
  }

  Future<QuizDetailResponse?> getQuizDetail(String section_id,subject_id,id,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getQuizDetail(section_id, subject_id, id,context);
    print("getQuizDetail result>>${result.toString()}");

    if(!result['isError']){
      QuizDetailResponse response = result['value'];

      if (response != null) {
        _quizDetailResponse = response;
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
    return _quizDetailResponse;
  }

  Future<void> publishQuiz(String section_id,subject_id,id,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.publishQuiz(section_id,subject_id,id,context);

    print("publishQuiz in provider >>${result.toString()}");

    if(!result["isError"]){
      Map? response = result["value"];

      print("response in provider publishQuiz>>${response!['message']}");
      if(response != null){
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

  Future<QuizCategoryResponse?> getQuizCategory(String class_id,subject_id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getQuizCategory(class_id, subject_id,context);

    if(!result['isError']){
      QuizCategoryResponse response = result['value'];

      if (response != null) {
        _quizCategoryResponse = response;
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
    return _quizCategoryResponse;
  }

  Future<void> createQuiz(String section_id,subject_id,Map<String,dynamic> requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createQuiz(section_id,subject_id,requestBody,context);

    print("createQuiz in provider >>${result.toString()}");

    if(!result["isError"]){
      Map? response = result["value"];

      print("response in provider createQuiz>>${response!['message']}");
      if(response != null){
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

  Future<void> editQuiz(String section_id,subject_id,id,Map requestBody,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.editQuiz(section_id,subject_id,id,requestBody,context);

    print("editQuiz in provider >>${result.toString()}");

    if(!result["isError"]){
      Map? response = result["value"];

      if (kDebugMode) {
        print("response in provider editQuiz>>${response!['message']}");
      }
      if(response != null){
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

  Future<Map> deleteQuiz(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteQuiz(section_id,subject_id,id,context);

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