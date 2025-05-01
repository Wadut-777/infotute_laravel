// ignore_for_file: use_build_context_synchronously, non_constant_identifier_names

import 'package:flutter/cupertino.dart';
import 'package:flutter/foundation.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentLms/DiscussionCommentResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/AssignmentDetailResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/FlipClassChapterResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/FlipClassLectureResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/HomeworkDetailResponse.dart';
import 'package:infotute_app/models/student/StudentLms/LmsDetail/WorkshopDetailResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentElectiveSubjectResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsAssignmentResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsDiscussionResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsHomeworkResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsQuizResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsSubjectResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsWorkshopResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentMilSubjectResponse.dart';
import 'package:infotute_app/models/student/StudentLms/StudentlmsFlipResponse.dart';

import '../../constant/route/customRoute.dart';

class StudentLmsSubjectProvider extends ChangeNotifier {
  StudentLmsSubjectResponse? _lmsSubjectResponse;
  StudentMilSubjectResponse? _milSubjectResponse;
  StudentElectiveSubjectResponse? _electiveSubjectResponse;
  StudentLmsDiscussionResponse? _discussionResponse;
  StudentLmsFlipResponse? _flipResponse;
  StudentLmsAssignmentResponse? _assignmentResponse;
  StudentLmsHomeworkResponse? _homeworkResponse;
  StudentLmsQuizResponse? _quizResponse;
  StudentLmsWorkshopResponse? _workshopResponse;
  AssignmentDetailResponse? _assignmentDetailResponse;
  HomeworkDetailResponse? _homeworkDetailResponse;
  DiscussionCommentResponse? _commentResponse;
  WorkshopDetailResponse? _workshopDetailResponse;
  FlipClassChapterResponse? _flipChapterResponse;
  FlipClassLectureResponse? _flipClassLectureResponse;

  StudentLmsSubjectResponse? get lmsSubjectResponse => _lmsSubjectResponse;
  StudentMilSubjectResponse? get milSubjectResponse => _milSubjectResponse;
  StudentElectiveSubjectResponse? get electiveSubjectResponse =>
      _electiveSubjectResponse;
  StudentLmsDiscussionResponse? get discussionResponse => _discussionResponse;
  StudentLmsFlipResponse? get flipResponse => _flipResponse;
  StudentLmsAssignmentResponse? get assignmentResponse => _assignmentResponse;
  StudentLmsHomeworkResponse? get homeworkResponse => _homeworkResponse;
  StudentLmsQuizResponse? get quizResponse => _quizResponse;
  StudentLmsWorkshopResponse? get workshopResponse => _workshopResponse;
  AssignmentDetailResponse? get assignmentDetailResponse =>
      _assignmentDetailResponse;
  HomeworkDetailResponse? get homeworkDetailResponse => _homeworkDetailResponse;
  DiscussionCommentResponse? get commentResponse => _commentResponse;
  WorkshopDetailResponse? get workshopDetailResponse => _workshopDetailResponse;
  FlipClassChapterResponse? get flipChapterResponse => _flipChapterResponse;
  FlipClassLectureResponse? get flipClassLectureResponse =>
      _flipClassLectureResponse;

  StudentRepository studentRepository = StudentRepository();

  Future<StudentLmsSubjectResponse?> getLmsSubjects(
      String stud_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsSubjects(stud_id,context);

    print("getLmsStudent result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentLmsSubjectResponse response = result['value'];
      print("getLmsSubjects provider Response>>${response.subjects}");

      if (response != null) {
        _lmsSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _lmsSubjectResponse;
  }

  Future<StudentMilSubjectResponse?> getMilSubjects(
      String uniq_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getMilSubjects(uniq_id,context);

    print("getMilSubjects result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentMilSubjectResponse response = result['value'];
      print("getMilSubjects provider Response>>${response.subjects}");

      if (response != null) {
        _milSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _milSubjectResponse;
  }

  Future<void> requestMilSubject(
      String uniq_id, id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.requestMilSubject(uniq_id, id,context);
    print("requestMilSubject result in provider ??${result.toString()}");

    if (!result['isError']) {
      ToastUtils.showToast(result['value'], fToast);
      // Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<StudentElectiveSubjectResponse?> getElectiveSubjects(
      String uniq_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getElectiveSubjects(uniq_id,context);

    print("getElectiveSubjects result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentElectiveSubjectResponse response = result['value'];
      print("getElectiveSubjects provider Response>>${response.subjects}");

      if (response != null) {
        _electiveSubjectResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _electiveSubjectResponse;
  }

  Future<void> requestElectiveSubject(
      String uniq_id, id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.requestElectiveSubject(uniq_id, id,context);
    print("requestElectiveSubject result in provider ??${result.toString()}");

    if (!result['isError']) {
      ToastUtils.showToast(result['value'], fToast);
      // Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
  }

  Future<StudentLmsDiscussionResponse?> getLmsDiscussion(
      String uniq_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsDiscussion(uniq_id, subject_id,context);

    print("getLmsDiscussion result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentLmsDiscussionResponse response = result['value'];
      print("getLmsDiscussion provider Response>>${response.posts}");

      if (response != null) {
        _discussionResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _discussionResponse;
  }

  Future<DiscussionCommentResponse?> postDiscussionComment(String uniq_id,
      subject_id, post_id, comment, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.postDiscussionComment(
        uniq_id, subject_id, post_id, comment,context);
    print("postDiscussionComment result in provider ??${result.toString()}");
    if (!result['isError']) {
      DiscussionCommentResponse response = result['value'];
      print("postDiscussionComment provider Response>>${response.message}");
      ToastUtils.showToast(response.message.toString(), fToast);
      Navigator.of(context).pop(true);

      if (response != null) {
        _commentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _commentResponse;
  }

  Future<StudentLmsFlipResponse?> getLmsFlipClass(
      String uniq_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsFlipClass(uniq_id, subject_id,context);

    print("getLmsFlipClass result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentLmsFlipResponse response = result['value'];
      print("getLmsFlipClass provider Response>>${response.subject}");

      if (response != null) {
        _flipResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _flipResponse;
  }

  Future<StudentLmsAssignmentResponse?> getLmsAssignment(
      String uniq_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsAssignment(uniq_id, subject_id,context);

    if (kDebugMode) {
      print("getLmsAssignment result in provider ??${result.toString()}");
    }
    if (!result['isError']) {
      StudentLmsAssignmentResponse response = result['value'];
      print("getLmsAssignment provider Response>>${response.subject}");

      if (response != null) {
        _assignmentResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _assignmentResponse;
  }

  Future<StudentLmsHomeworkResponse?> getLmsHomework(
      String uniq_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsHomework(uniq_id, subject_id,context);

    print("getLmsHomework result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentLmsHomeworkResponse response = result['value'];
      print("getLmsHomework provider Response>>${response.subject}");

      if (response != null) {
        _homeworkResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _homeworkResponse;
  }

  Future<StudentLmsQuizResponse?> getLmsQuiz(
      String uniq_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsQuiz(uniq_id, subject_id,context);

    print("getLmsQuiz result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentLmsQuizResponse response = result['value'];
      print("getLmsQuiz provider Response>>${response.subject}");

      if (response != null) {
        _quizResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _quizResponse;
  }

  Future<StudentLmsWorkshopResponse?> getLmsWorkshop(
      String uniq_id, subject_id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getLmsWorkshop(uniq_id, subject_id,context);

    print("getLmsWorkshop result in provider ??${result.toString()}");
    if (!result['isError']) {
      StudentLmsWorkshopResponse response = result['value'];
      print("getLmsWorkshop provider Response>>${response.subject}");

      if (response != null) {
        _workshopResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _workshopResponse;
  }

  Future<AssignmentDetailResponse?> getAssignmentDetail(String uniq_id,
      subject_id, id, FToast fToast, BuildContext context) async {
    Map result =
        await studentRepository.getAssignmentDetail(uniq_id, subject_id, id,context);

    print("getAssignmentDetail result in provider ??${result.toString()}");
    if (!result['isError']) {
      AssignmentDetailResponse response = result['value'];
      print("getAssignmentDetail provider Response>>${response.subject}");

      if (response != null) {
        _assignmentDetailResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _assignmentDetailResponse;
  }

  Future<Map> assignmentAttempt(
      String uniq_id, id, file, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.assignmentAttempt(context,uniq_id, id, file);
    print("result of assignmentAttempt>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<HomeworkDetailResponse?> getHomeworkDetail(String uniq_id, subject_id,
      id, FToast fToast, BuildContext context) async {
    Map result =
        await studentRepository.getHomeworkDetail(uniq_id, subject_id, id,context);

    print("getHomeworkDetail result in provider ??${result.toString()}");
    if (!result['isError']) {
      HomeworkDetailResponse response = result['value'];
      print("getHomeworkDetail provider Response>>${response.subject}");

      if (response != null) {
        _homeworkDetailResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _homeworkDetailResponse;
  }

  Future<Map> homeworkAttempt(
      String uniq_id, id, file, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.homeworkAttempt(context,uniq_id, id, file);
    print("result of homeworkAttempt>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<WorkshopDetailResponse?> getWorkshopDetail(String uniq_id, subject_id,
      id, FToast fToast, BuildContext context) async {
    Map result =
        await studentRepository.getWorkshopDetail(uniq_id, subject_id, id,context);

    print("getWorkshopDetail result in provider ??${result.toString()}");
    if (!result['isError']) {
      WorkshopDetailResponse response = result['value'];
      print("getWorkshopDetail provider Response>>${response.subject}");

      if (response != null) {
        _workshopDetailResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _workshopDetailResponse;
  }

  Future<Map> workshopAttempt(
      uniq_id, id, file, text, FToast fToast, BuildContext context) async {
    Map result =
        await studentRepository.workShopAttempt(context,uniq_id, id, file, text);
    print("result of workshopAttempt>>${result.toString()}");

    if (!result["isError"]) {
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;
  }

  Future<FlipClassChapterResponse?> getFlipChapter(String uniq_id, subject_id,
      id, FToast fToast, BuildContext context) async {
    Map result =
        await studentRepository.getFlipChapter(uniq_id, subject_id, id,context);

    print("getFlipChapter result in provider ??${result.toString()}");
    if (!result['isError']) {
      FlipClassChapterResponse response = result['value'];
      print("getFlipChapter provider Response>>${response.subject}");

      if (response != null) {
        _flipChapterResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _flipChapterResponse;
  }

  Future<FlipClassLectureResponse?> getFlipLecture(
      String uniq_id, id, FToast fToast, BuildContext context) async {
    Map result = await studentRepository.getFlipLectures(uniq_id, id,context);

    print("getFlipLecture result in provider ??${result.toString()}");
    if (!result['isError']) {
      FlipClassLectureResponse response = result['value'];
      print("getFlipLecture provider Response>>${response.subject}");

      if (response != null) {
        _flipClassLectureResponse = response;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await studentRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return _flipClassLectureResponse;
  }
}
