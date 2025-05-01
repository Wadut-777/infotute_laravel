import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/Assignment/studentList/AssignmentStudentListResponse.dart';
import 'package:infotute_app/models/Teacher/lms/LmsClassesResponse.dart';
import 'package:infotute_app/models/Teacher/lms/discussion/TeacherDiscussionResponse.dart';
import 'package:infotute_app/models/Teacher/lms/subject/TeacherSubjectsResponse.dart';
import 'package:infotute_app/models/fileType/FileTypeResponse.dart';
import 'package:infotute_app/models/grade/GradeListResponse.dart';
import 'package:infotute_app/models/searching/SearchingResponse.dart';



class TeacherLmsProvider extends ChangeNotifier {
  TeacherRepository teacherRepository = TeacherRepository();
  ApiRepository apiRepository = ApiRepository();

  LmsClassesResponse? _lmsClassesResponse;
  TeacherSubjectsResponse? _subjectsResponse;
  TeacherDiscussionResponse? _discussionResponse;
  AssignmentStudentListResponse? _studentListResponse;
  GradeListResponse? _gradeResponse;
  List<UserList>? _searchingResponse;
  FileTypeResponse? _fileTypeResponse;

LmsClassesResponse? get lmsClassesResponse => _lmsClassesResponse;
  TeacherSubjectsResponse? get subjectsResponse => _subjectsResponse;
  TeacherDiscussionResponse? get discussionResponse => _discussionResponse;
  AssignmentStudentListResponse? get studentListResponse => _studentListResponse;
  GradeListResponse? get gradeResponse => _gradeResponse;
  List<UserList>? get searchingResponse => _searchingResponse;
  FileTypeResponse? get fileTypeResponse => _fileTypeResponse;



  Future<LmsClassesResponse?> getLmsClasses(FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getLmsClasses(context);

    if (!result["isError"]) {
      LmsClassesResponse response = result['value'];

      if (response != null) {
        _lmsClassesResponse = response;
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
    return _lmsClassesResponse;
  }



  Future<TeacherSubjectsResponse?> getLmsSubjects(String sub_id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getLmsSubjects(sub_id,context);

    if (!result["isError"]) {
      TeacherSubjectsResponse? response = result["value"];

      if (response != null) {
        _subjectsResponse = response;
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
    return _subjectsResponse;
  }

  Future<TeacherDiscussionResponse?> getLmsDiscussion(String section_id,subject_id,FToast fToast,BuildContext context) async{
    Map result = await  teacherRepository.getLmsDiscussion(section_id,subject_id ,context);

    if(!result['isError']){
      TeacherDiscussionResponse response = result['value'];

      if (response != null) {
        _discussionResponse = response;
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
    return _discussionResponse;
  }

  Future<Map> createPost(message,section_id,subject_id,attachFile, FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createPost(message,section_id,subject_id,attachFile ,context);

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

  Future<void> postComment(String section_id,subject_id,post_id,comment,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.postComment(section_id, subject_id, post_id, comment ,context);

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

  Future<AssignmentStudentListResponse?> getAssignmentStudentList(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getAssignmentStudentList(section_id, subject_id, id ,context);

    if(!result['isError']){
      AssignmentStudentListResponse response = result['value'];
      if (response != null) {
        _studentListResponse = response;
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
    return _studentListResponse;
  }


  Future<AssignmentStudentListResponse?> getHomeworkStudentList(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getHomeworkStudentList(section_id, subject_id, id ,context);

    if(!result['isError']){
      AssignmentStudentListResponse response = result['value'];

      if (response != null) {
        _studentListResponse = response;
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
    return _studentListResponse;
  }

  Future<AssignmentStudentListResponse?> getQuizStudentList(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getQuizStudentList(section_id, subject_id, id ,context);

    if(!result['isError']){
      AssignmentStudentListResponse response = result['value'];

      if (response != null) {
        _studentListResponse = response;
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
    return _studentListResponse;
  }

  Future<AssignmentStudentListResponse?> getWorkshopStudentList(String section_id,subject_id,id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getWorkshopStudentList(section_id, subject_id, id ,context);

    if(!result['isError']){
      AssignmentStudentListResponse response = result['value'];

      if (response != null) {
        _studentListResponse = response;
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
    return _studentListResponse;
  }


  Future<GradeListResponse?> getGradeList(BuildContext context,FToast fToast) async{
    Map result = await  apiRepository.getGradeList(context);

    if (!result["isError"]) {
      GradeListResponse? response = result["value"];

      if (response != null) {
        _gradeResponse = response;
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
    return _gradeResponse;
  }

  Future<void> changeStatus(String name,id,status,fToast,context) async{
    Map result = await teacherRepository.changeStatus(name, id, status ,context);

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

  Future<List<UserList?>> getSearching(String searchValue,BuildContext context,FToast fToast) async{
    Map result = await apiRepository.getSearching(searchValue,context);
    print("result inn getSearching provider >>>${result.toString()}");

    if (!result["isError"]) {
      print("object");
      SearchingResponse? response = result["value"];

      if (response != null) {
        _searchingResponse = response.userList;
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
    return _searchingResponse!.toList();
  }

  Future<FileTypeResponse?> getFileType(BuildContext context,FToast fToast) async{
    Map result = await apiRepository.getFileType(context);
    print("getFileType result in provider>>${result.toString()}");

    if (!result["isError"]) {
      FileTypeResponse? response = result["value"];

      if (response != null) {
        _fileTypeResponse = response;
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
    return _fileTypeResponse;
  }
}