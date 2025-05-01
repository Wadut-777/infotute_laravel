// ignore_for_file: use_build_context_synchronously

import 'dart:developer';
import 'dart:io';

import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentComplainCategoryResponse.dart';
import 'package:infotute_app/models/student/StudentComplainResponse.dart';
import 'package:infotute_app/models/student/StudentComplainSearchResponse.dart';
import 'package:infotute_app/models/student/StudentCreateComplainResponse.dart';

class StudentComplainProvider extends ChangeNotifier {
  ValidationItem _title = ValidationItem(null, null);
  ValidationItem _description = ValidationItem(null, null);
  ValidationItem _category = ValidationItem(null, null);

  String _titleText = "";
  String _descriptionText = "";

  ValidationItem get title => _title;
  ValidationItem get description => _description;
  ValidationItem get category => _category;

  String get titleText => _titleText;
  String get descriptionText => _descriptionText;

  StudentRepository studentRepository = StudentRepository();

  StudentComplainResponse? _complainResponse;
  StudentComplainCategoryResponse? _categoryResponse;
  StudentCreateComplainResponse? _createComplainResponse;
  StudentComplainSearchResponse? _searchResponse;

  StudentComplainResponse? get complainResponse => _complainResponse;
  StudentComplainCategoryResponse? get categoryResponse => _categoryResponse;
  StudentCreateComplainResponse? get createComplainResponse =>
      _createComplainResponse;
  StudentComplainSearchResponse? get searchResponse => _searchResponse;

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
    } else {
      _title = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changeDescription(String value) {
    _descriptionText = value;

    if (value.isEmpty) {
      _description = ValidationItem(null, "Field Required");
    } else {
      _description = ValidationItem(value, null);
    }
    notifyListeners();
  }

  Future<StudentComplainResponse?> getStudentComplain(
      String uniq_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getStudentComplain(uniq_id,context);
    print("result in getStudentComplain provider>>>${result.toString()}");

    if (!result["isError"]) {
      StudentComplainResponse response = result['value'];
      print("getStudentComplain provider Response>>${response.pending}");

      if (response != null) {
        _complainResponse = response;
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
    return _complainResponse;
  }

  Future<StudentComplainCategoryResponse?> getComplainCategory(
      FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getComplainCategory(context);
    print("complainCategory Result ??${result.toString()}");

    if (!result["isError"]) {
      StudentComplainCategoryResponse response = result['value'];
      print("getComplainCategory provider Response>>${response.categories}");

      if (response != null) {
        _categoryResponse = response;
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
    return _categoryResponse;
  }

  /* Future<Map> createComplain(String uniq_id, cat_id, title, desc, File? attach,
      FToast fToast, BuildContext context) async {
    Map result; */ /* = await studentRepository.createComplain(
        uniq_id, cat_id, title, desc, attach!);*/ /*
    // if (attach != null) {
    // If an attachment is provided, include it in the request
    result = await studentRepository.createComplain(
        uniq_id, cat_id, title, desc, attach!);
    */ /*} else {
      // Handle the case where no attachment is provided
      result = await studentRepository.createComplainWithoutAttachment(
          uniq_id, cat_id, title, desc);
    }*/ /*

    if (result['value'] ==
        "PathNotFoundException: Cannot retrieve length of file, path = '' (OS Error: No such file or directory, errno = 2)") {
      await studentRepository.createComplainWithoutAttachment(
          uniq_id, cat_id, title, desc);
      Navigator.pop(context);
    }

    print("result of createComplin>>${result.toString()}");

    if (!result["isError"]) {
      log("ERRPR IN STUDENT");
      print("ERRPR IN  createComplin>>${result['value']}");

      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      log("else IN STUDENT");

      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        log("else else IN STUDENT");
        if (result['value'] ==
            "PathNotFoundException: Cannot retrieve length of file, path = '' (OS Error: No such file or directory, errno = 2)") {
          await studentRepository.createComplainWithoutAttachment(
              uniq_id, cat_id, title, desc);
        } else {
          ToastUtils.showToast(result['value'], fToast);
        }
      }
    }
    notifyListeners();
    return result;
  }*/
  Future<Map> createComplain(String uniq_id, cat_id, title, desc, attach,
      FToast fToast, BuildContext context) async {
    Map result = await studentRepository.createComplain(context,
        uniq_id, cat_id, title, desc, attach);
    print("result of createComplin>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<Map> createComplainWithoutAttachment(String uniq_id, cat_id, title,
      desc, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.createComplainWithoutAttachment(
        context,uniq_id, cat_id, title, desc);
    print("result of createComplin>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

/*
  Future<Map> createComplainWithoutAttachment(String uniq_id, cat_id, title,
      desc, FToast fToast, BuildContext context) async {
    Map result; */
/* = await studentRepository.createComplain(
        uniq_id, cat_id, title, desc, attach!);*/ /*

    // if (attach != null) {
    // If an attachment is provided, include it in the request
    result = await studentRepository.createComplainWithoutAttachment(
        uniq_id, cat_id, title, desc);
    */
/*} else {
      // Handle the case where no attachment is provided
      result = await studentRepository.createComplainWithoutAttachment(
          uniq_id, cat_id, title, desc);
    }*/ /*


    if (result['value'] ==
        "PathNotFoundException: Cannot retrieve length of file, path = '' (OS Error: No such file or directory, errno = 2)") {
      await studentRepository.createComplainWithoutAttachment(
          uniq_id, cat_id, title, desc);
      Navigator.pop(context);
    }

    print("result of createComplin>>${result.toString()}");

    if (!result["isError"]) {
      log("ERRPR IN STUDENT");
      print("ERRPR IN  createComplin>>${result['value']}");

      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      log("else IN STUDENT");

      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        log("else else IN STUDENT");
        if (result['value'] ==
            "PathNotFoundException: Cannot retrieve length of file, path = '' (OS Error: No such file or directory, errno = 2)") {
          await studentRepository.createComplainWithoutAttachment(
              uniq_id, cat_id, title, desc);
        } else {
          ToastUtils.showToast(result['value'], fToast);
        }
      }
    }
    notifyListeners();
    return result;
  }
*/

  Future<StudentComplainSearchResponse?> getSearchComplain(
      String searchValue, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getSearchComplain(searchValue,context);
    print("result in getSearchComplain provider>>>${result.toString()}");

    if (!result["isError"]) {
      StudentComplainSearchResponse response = result['value'];
      print("getSearchComplain provider Response>>${response.allComplainList}");

      if (response != null) {
        _searchResponse = response;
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
    return _searchResponse;
  }
}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}
