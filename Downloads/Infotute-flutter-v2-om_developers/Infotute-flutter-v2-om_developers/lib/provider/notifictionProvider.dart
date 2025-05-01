

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/PushNotificationResponse.dart';

class NotificationProvider extends ChangeNotifier{
  PushNotificationResponse? _notificationResponse;

  PushNotificationResponse? get notificationResponse  => _notificationResponse;
  ApiRepository apiRepository = ApiRepository();

  String _searchText = "";

  String get searchText => _searchText;

  bool _isSearchSubmitted = false;

  bool get isSearchSubmitted => _isSearchSubmitted;

  void searchTextChange(String value) {
    _searchText = value;
    notifyListeners();
  }

  void searctTextSubmit(value) {
    _isSearchSubmitted =value;
    notifyListeners();
  }



  Future<PushNotificationResponse?> getNotification(FToast fToast,int page,BuildContext context) async{
    print("getNotification..");
    Map result = await apiRepository.getNotification(page,context);
    print("getNotification in provider>>${result.toString()}");

    if (!result["isError"]) {
      PushNotificationResponse response = result['value'];
      print("getNotification provider Response>>${response.inbox}");

      if (response != null) {
        // _notificationResponse = response;
        if (page == 1) {
          _notificationResponse = response;
        } else {
          // Append the new data to the existing list
          _notificationResponse!.inbox!.addAll(response.inbox!);
          // _inboxResponse!.page = response.page;
          // _inboxResponse!.totalPages = response.totalPages;
        }
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await apiRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _notificationResponse;
  }

  Future<Map?> sentReadAt(FToast fToast,String type,String id,Map dateBody,BuildContext context) async{
    print("getNotification..");
    Map result = await apiRepository.sentReadAt(type,id,dateBody,context);
    print("getNotification in provider>>${result.toString()}");

    if (!result["isError"]) {

      if (result['value'] != null) {
        // ToastUtils.showToast(result['value']["message"], fToast);
      }
    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await apiRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result["value"];
  }

  Future<PushNotificationResponse?> getSearchNotification(String value,FToast fToast,BuildContext context) async {
    print("getSearchNotification..");
    Map? result = await apiRepository.getSearchNotification(value,context);

    print("result of getSearchNotification>>>${result!.toString()}");

    if (!result["isError"]) {
      PushNotificationResponse response = result['value'];
      print("getSearchNotification provider Response>>${response.inbox}");

      if (response != null) {
        // _isSearchSubmitted = true;
        _notificationResponse = response;
      }
    }
    else {
      if(result['value'] == "Given token not valid for any token type"){
        await apiRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
          print("else>>>>>");
          ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _notificationResponse;
  }
}