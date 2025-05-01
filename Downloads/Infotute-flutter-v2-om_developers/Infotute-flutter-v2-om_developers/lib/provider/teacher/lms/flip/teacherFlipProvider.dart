import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/flip/chapter/TeacherChapterResponse.dart';
import 'package:infotute_app/models/Teacher/lms/flip/contentLecture/TeacherContentLectureresponse.dart';
import 'package:infotute_app/models/Teacher/lms/flip/lecture/TeacherLectureResponse.dart';

class TeacherFlipProvider extends ChangeNotifier{
  ValidationItem _cTitle = ValidationItem(null, null);
  ValidationItem _cDiscription = ValidationItem(null, null);

  String _cTitleText = "";
  String _cDescriptionText = "";

  ValidationItem get cTitle => _cTitle;
  ValidationItem get cDescription => _cDiscription;

  String get cTitleText => _cTitleText;
  String get cDescriptionText => _cDescriptionText;

  TeacherRepository teacherRepository = TeacherRepository();

  TeacherChapterResponse? _chapterResponse;
  TeacherLectureResponse? _lectureResponse;
  TeacherContentLectureResponse? _contentLectureResponse;

  TeacherChapterResponse? get chapterResponse => _chapterResponse;
  TeacherLectureResponse? get lectureResponse => _lectureResponse;
  TeacherContentLectureResponse? get contentLectureResponse => _contentLectureResponse;

  bool get isValid {
    if (cTitle.value != null ) {
      return true;
    } else {
      return false;
    }
  }

  void changeTitle(String value) {
    _cTitleText = value;

    if (value.isEmpty) {
      _cTitle = ValidationItem(null, "Field Required");
    }
    else {
      _cTitle = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changeDescription(String value) {
    _cDescriptionText = value;

    if (value.isEmpty) {
      _cDiscription = ValidationItem(null, "Field Required");
    }
    else {
      _cDiscription = ValidationItem(value, null);
    }
    notifyListeners();
  }


  Future<TeacherChapterResponse?> getFlipChapter(String section_id,subject_id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getFlipChapter(section_id, subject_id,context);

    if(!result['isError']){
      TeacherChapterResponse response = result['value'];

      if (response != null) {
        _chapterResponse = response;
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
    return _chapterResponse;
  }

  Future<void>  createChapter(String section_id,subject_id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createChapter(section_id, subject_id, requestBody,context);
    print("createChapter in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider createChapter>>${response}");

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

  Future<void>  editChapter(String section_id,subject_id,id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.editChapter(section_id, subject_id,id, requestBody,context);
    print("editChapter in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider editChapter>>$response");

      if(response != null && response.isNotEmpty){
        ToastUtils.showToast(response.toString(), fToast);
        Navigator.of(context).pop(true);
      }
    }else{
      if (kDebugMode) {
        print("else value>>${result.toString()}");
      }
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

  Future<void>  deleteChapter(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteChapter(section_id, subject_id, id,context);
    print("deleteChapter in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider deleteChapter>>${response}");

      if(response != null && response.isNotEmpty){
        Fluttertoast.showToast(msg: response.toString());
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

  Future<TeacherLectureResponse?> getFlipLecture(String section_id,chapter_id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getFlipLecture(section_id, chapter_id,context);

    if(!result['isError']){
      TeacherLectureResponse response = result['value'];

      if (response != null) {
        _lectureResponse = response;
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
    return _lectureResponse;
  }

  Future<void>  createLecture(String section_id,chapter_id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createLecture(section_id, chapter_id, requestBody,context);
    print("createLecture in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider createLecture>>$response");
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

  Future<void>  editLecture(String section_id,chapter_id,id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.editLecture(section_id, chapter_id, id, requestBody,context);
    print("editLecture in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider editLecture>>$response");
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

  Future<void>  deleteLecture(String section_id,chapter_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteLecture(section_id, chapter_id, id,context);
    print("deleteLecture in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider deleteLecture>>$response");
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

  Future<TeacherContentLectureResponse?> getFlipContentLecture(String section_id,lecture_id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getFlipContentLecture(section_id, lecture_id,context);

    if(!result['isError']){
      TeacherContentLectureResponse response = result['value'];

      if (response != null) {
        _contentLectureResponse = response;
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
    return _contentLectureResponse;
  }

  Future<void>  createContent(String section_id,lecture_id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createContent(section_id, lecture_id, requestBody,context);
    print("createContent in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider createContent>>$response");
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

  Future<void>  editContent(String section_id,lecture_id,id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.editContent(section_id, lecture_id, id, requestBody,context);
    print("editContent in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider editContent>>$response");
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

  Future<void>  deleteContent(String section_id,lecture_id,id,type,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteContent(section_id, lecture_id, id,type,context);
    print("deleteContent in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider deleteContent>>$response");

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

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}

