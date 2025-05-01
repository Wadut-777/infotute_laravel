import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/calendar/event/EventCategoryResponse.dart';
import 'package:infotute_app/models/adminClasses/AdminClassesResponse.dart';
import 'package:intl/intl.dart';

class TeacherCalendarProvider extends ChangeNotifier{

  ValidationItem _title = ValidationItem(null, null);
  ValidationItem _discription = ValidationItem(null, null);

  String _titleText = "";
  String _descriptionText = "";
  String _availableDate = "";
  String _availableTime = '';
  String _dueDate = "";
  String _dueTime = '';

  ValidationItem get title => _title;
  ValidationItem get description => _discription;


  String get titleText => _titleText;
  String get descriptionText => _descriptionText;
  String  get availableDate => _availableDate;
  String  get availableTime => _availableTime;
  String  get dueDate => _dueDate;
  String  get dueTime => _dueTime;

  DateTime selectedDate = DateTime.now();
  TeacherRepository teacherRepository = TeacherRepository();
  ApiRepository apiRepository = ApiRepository();

  EventCategoryResponse? _eventCategoryResponse;
  AdminClassesResponse? _adminClassesResponse;

  EventCategoryResponse? get eventCategoryResponse => _eventCategoryResponse;
  AdminClassesResponse? get adminClassesResponse => _adminClassesResponse;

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

  Future<void> selectDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
        context: context,
        initialDate: selectedDate,
        firstDate: DateTime(2023),
        lastDate: DateTime(2101));
    if (picked != null && picked != selectedDate) {
      // date = true;
      selectedDate = picked;
      _availableDate = DateFormat('yyyy-MM-dd').format(selectedDate);
    }
    notifyListeners();
  }

  Future<void> selectDueDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
        context: context,
        initialDate: selectedDate,
        firstDate: DateTime(2023),
        lastDate: DateTime(2101));
    if (picked != null && picked != selectedDate) {
      // date = true;
      selectedDate = picked;
      _dueDate = DateFormat('yyyy-MM-dd').format(selectedDate);
    }
    notifyListeners();
  }

  Future<void> selectTime(BuildContext context) async{
    TimeOfDay? pickedTime =  await showTimePicker(initialTime: TimeOfDay.now(),context: context,
    );
    if(pickedTime != null ){
      print("pick time??${pickedTime.format(context)}");   //output 10:51 PM
      DateTime parsedTime = DateFormat.Hm().parse(pickedTime.format(context).toString());
      print("parsed-time$parsedTime"); //output 1970-01-01 22:53:00.000

      _availableTime = DateFormat('HH:mm:ss').format(parsedTime);
      if (kDebugMode) {
        print(_availableTime);
      } //output 14:59:00

    }else{
      if (kDebugMode) {
        print("Time is not selected");
      }
    }
    notifyListeners();
  }

  Future<void> selectDueTime(BuildContext context) async{
    TimeOfDay? pickedTime =  await showTimePicker(initialTime: TimeOfDay.now(),context: context,
    );
    if(pickedTime != null ){
      if (kDebugMode) {
        print("pick time??${pickedTime.format(context)}");
      }   //output 10:51 PM
      DateTime parsedTime = DateFormat.Hm().parse(pickedTime.format(context).toString());
      if (kDebugMode) {
        print("parsed-time$parsedTime");
      } //output 1970-01-01 22:53:00.000

      _dueTime = DateFormat('HH:mm:ss').format(parsedTime);
      if (kDebugMode) {
        print(_dueTime);
      } //output 14:59:00

    }else{
      if (kDebugMode) {
        print("Time is not selected");
      }
    }
    notifyListeners();
  }

  Future<EventCategoryResponse?> getEventCategory(FToast fToast,BuildContext context) async{
  Map result = await teacherRepository.getEventCategory(context);

  if(!result['isError']){
    EventCategoryResponse response = result['value'];

    if (response != null) {
      _eventCategoryResponse = response;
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
  return _eventCategoryResponse;
}

  Future<void>  createEvent(Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createEvent(requestBody,context);
    if (kDebugMode) {
      print("createEvent in provider >>${result.toString()}");
    }

    if(!result["isError"]){
      String? response = result["value"];

      if (kDebugMode) {
        print("response in provider createEvent>>$response");
      }
      if(response != null && response.isNotEmpty){

        ToastUtils.showToast(response.toString(), fToast);
        Navigator.of(context).pop(true);
      }
    }else{
      if (kDebugMode) {
        print("else value>>${result.toString()}");
      }
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<void>  deleteEvent(String id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteEvent(id,context);
    print("deleteEvent in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider deleteEvent>>$response");
      if(response != null && response.isNotEmpty){
        ToastUtils.showToast(response.toString(), fToast);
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

  Future<void>  createNotice(Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createNotice(requestBody,context);
    if (kDebugMode) {
      print("createNotice in provider >>${result.toString()}");
    }

    if(!result["isError"]){
      String? response = result["value"];

      if (kDebugMode) {
        print("response in provider createNotice>>$response");
      }
      if(response != null && response.isNotEmpty){

        ToastUtils.showToast(response.toString(), fToast);
        Navigator.of(context).pop(true);
      }
    }else{
      if (kDebugMode) {
        print("else value>>${result.toString()}");
      }
      if(result['value'] == "Given token not valid for any token type"){
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<void>  deleteNotice(String id,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.deleteNotice(id,context);
    print("deleteNotice in provider >>${result.toString()}");

    if(!result["isError"]){
      String? response = result["value"];

      print("response in provider deleteNotice>>$response");
      if(response != null && response.isNotEmpty){
        ToastUtils.showToast(response.toString(), fToast);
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

  Future<void>  createHoliday(Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.createHoliday(requestBody,context);

    if (kDebugMode) {
      print("createHoliday in provider >>${result.toString()}");
    }

    if(!result["isError"]){
      String? response = result["value"];

      if (kDebugMode) {
        print("response in provider createHoliday>>$response");
      }
      if(response != null && response.isNotEmpty){

        ToastUtils.showToast(response.toString(), fToast);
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

  Future<AdminClassesResponse?> getAdminClasses(BuildContext context,FToast fToast) async{
    Map result = await apiRepository.getAdminClasses(context);

    if(!result['isError']){
      AdminClassesResponse response = result['value'];

      if (response != null) {
        _adminClassesResponse = response;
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
    return _adminClassesResponse;
  }

}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}