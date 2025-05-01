import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentCertificateResponse.dart';
import 'package:infotute_app/models/student/StudentInboxResponse.dart';
import 'package:infotute_app/models/student/StudentSentResponse.dart';

class StudentMailInboxProvider extends ChangeNotifier {
  List<StudentInboxResponse> _loadedMails = [];
  int _offset = 0;
  int _limit = 10;
  int _totalCount = 0;

  List<StudentInboxResponse> get loadedMails => _loadedMails;

  int get offset => _offset;

  int get totalCount => _totalCount;

  StudentInboxResponse? _inboxResponse;
  StudentSentResponse? _sentResponse;

  StudentInboxResponse? get inboxResponse => _inboxResponse;

  StudentSentResponse? get sentResponse => _sentResponse;

  StudentRepository studentRepository = StudentRepository();

  String _searchText = "";

  String get searchText => _searchText;

  bool _isSearchSubmitted = false;

  bool get isSearchSubmitted => _isSearchSubmitted;

  void searchTextChange(String value) {
    _searchText = value;
    notifyListeners();
  }

  void searchTextSubmit(value) {
    _isSearchSubmitted = value;
    notifyListeners();
  }

  Future<StudentInboxResponse?> getInboxMail(
      FToast fToast, int page, BuildContext context) async {
    print("getInboxMail..");
    Map result = await studentRepository.getInboxMail(page, context);
    print("getInboxMail in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentInboxResponse response = result['value'];
      if (kDebugMode) {
        print("getInboxMail provider Response>>${response.inbox}");
      }

      if (response != null) {
        // _inboxResponse = response;
        if (page == 1) {
          _inboxResponse = response;
        } else {
          // Append the new data to the existing list
          _inboxResponse!.inbox!.addAll(response.inbox!);
          // _inboxResponse!.page = response.page;
          // _inboxResponse!.totalPages = response.totalPages;
        }
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _inboxResponse;
  }

  Future<StudentInboxResponse?> getSearchInboxMail(
      String value, FToast fToast, BuildContext context) async {
    print("getSearchInboxMail..");
    Map result = await studentRepository.getSearchInboxMail(value, context);

    if (kDebugMode) {
      print("result of search mail>>>${result.toString()}");
    }

    if (!result["isError"]) {
      StudentInboxResponse response = result['value'];
      print("getSearchInboxMail provider Response>>${response.inbox}");

      if (response != null) {
        // _isSearchSubmitted = true;
        _inboxResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _inboxResponse;
  }

  Future<StudentSentResponse?> getSentMail(
      FToast fToast, int page, BuildContext context) async {
    print("getInboxMail..");
    Map result = await studentRepository.getSentMail(page, context);
    print("getInboxMail in provider>>${result.toString()}");

    if (!result["isError"]) {
      StudentSentResponse response = result['value'];
      if (kDebugMode) {
        print("getInboxMail provider Response>>${response.inbox}");
      }

      if (response != null) {
        // _inboxResponse = response;
        if (page == 1) {
          _sentResponse = response;
        } else {
          // Append the new data to the existing list
          _sentResponse!.inbox!.addAll(response.inbox!);
          // _inboxResponse!.page = response.page;
          // _inboxResponse!.totalPages = response.totalPages;
        }
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _sentResponse;
  }

  Future<StudentSentResponse?> getSearchSentMail(
      String value, FToast fToast, BuildContext context) async {
    print("getSearchInboxMail..");
    Map result = await studentRepository.getSearchSentMail(value, context);

    if (kDebugMode) {
      print("result of search mail>>>${result.toString()}");
    }

    if (!result["isError"]) {
      StudentSentResponse response = result['value'];
      print("getSearchInboxMail provider Response>>${response.inbox}");

      if (response != null) {
        // _isSearchSubmitted = true;
        _sentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _sentResponse;
  }

  Future<StudentCertificateResponse?> getCertificates(
      FToast fToast, String studentId, BuildContext context) async {
    print("getInboxMail..");
    Map result = await studentRepository.getCertificates(studentId, context);
    print("getInboxMail in provider>>${result.toString()}");
    StudentCertificateResponse? response;
    if (!result["isError"]) {
      response = result['value'];
      if (kDebugMode) {
        print("getInboxMail provider Response>>${response!.entries}");
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    return response;
  }
}
