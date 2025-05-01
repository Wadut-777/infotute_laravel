import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/markAndGrade/studentMarkList/MarkListResponse.dart';

class TeacherMarkAndGradeProvider extends ChangeNotifier {
  TeacherRepository teacherRepository = TeacherRepository();

  // MarkListResponse? _markListResponse;
  // MarkListResponse? get  markListResponse => _markListResponse;

  Future<Map?> getGradeList(
      String section_id, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getGradeList(section_id,context);

    if (kDebugMode) {
      print("getGradeList result inn provider>>${result.toString()}");
    }
    if (!result['isError']) {
      // Map response = result['value'];
      if (result['value'] != null) {
        return result;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        return result;
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<Map?> getSkillsList(
      String section_id,String gpId, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getSkillsList(section_id,gpId,context);

    if (kDebugMode) {
      print("getGradeList result inn provider>>${result.toString()}");
    }
    if (!result['isError']) {
      // Map response = result['value'];
      if (result['value'] != null) {
        return result;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        return result;
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<Map?> getElementList(
      String section_id,String gpId,String skillId, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getElementList(section_id,gpId,skillId,context);

    if (kDebugMode) {
      print("getGradeList result inn provider>>${result.toString()}");
    }
    if (!result['isError']) {
      // Map response = result['value'];
      if (result['value'] != null) {
        return result;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        return result;
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<Map?> getStudentListFromElement(
      String section_id,String gpId,String skillId, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getStudentListFromElement(section_id,gpId,skillId,context);

    if (kDebugMode) {
      print("getGradeList result inn provider>>${result.toString()}");
    }
    if (!result['isError']) {
      // Map response = result['value'];
      if (result['value'] != null) {
        return result;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        return result;
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<Map?> getRemarkList(String skillId, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getRemarkList(skillId,context);

    if (kDebugMode) {
      print("getGradeList result inn provider>>${result.toString()}");
    }
    if (!result['isError']) {
      // Map response = result['value'];
      if (result['value'] != null) {
        return result;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        return result;
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<Map?> getTestList(
      String section_id,String subject_id,String grade_period_id, FToast fToast, BuildContext context) async {
    Map result = await teacherRepository.getTestList(section_id,subject_id,grade_period_id,context);

    if (kDebugMode) {
      print("getGradeList result inn provider>>${result.toString()}");
    }
    if (!result['isError']) {
      // Map response = result['value'];
      if (result['value'] != null) {
        return result;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        return result;
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<List<MarkListResponse>?> getMarkList(String section_id, subject_id,
      grade_id, BuildContext context, FToast fToast) async {
    Map result =
        await teacherRepository.getMarkList(section_id, subject_id, grade_id,context);

    if (!result['isError']) {
      List<MarkListResponse> response = result['value'];

      if (response != null) {
        List<MarkListResponse> markListResponse = response;
        return markListResponse;
        // _markListResponse = response;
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
    return null;
  }

  Future<void> insertMark(String uniqueId, examId, Map requestBody,
      FToast fToast, BuildContext context) async {
    Map result =
        await teacherRepository.insertMark(uniqueId, examId, requestBody,context);
    if (kDebugMode) {
      print("insertMark result in provider>>${result.toString()}");
    }

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast,color: const Color(0xffD1FFBD));
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast,color: const Color(0xffFFCBCA));
      }
    }
    notifyListeners();
  }

  Future<void> insertMarkCoScholistic(String section_id,String gpId,String skillId, Map requestBody,
      FToast fToast, BuildContext context) async {
    Map result =
    await teacherRepository.insertMarkCoScholistic(section_id, gpId, skillId,requestBody,context);
    if (kDebugMode) {
      print("insertMark result in provider>>${result.toString()}");
    }

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast,color: const Color(0xffD1FFBD));
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast,color: const Color(0xffFFCBCA));
      }
    }
    notifyListeners();
  }

  Future<void> deleteStudMarks(String uniqueId, examId, FToast fToast, BuildContext context) async {
    Map result =
    await teacherRepository.deleteStudMarks(uniqueId, examId,context);
    if (kDebugMode) {
      print("insertMark result in provider>>${result.toString()}");
    }

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }
}
