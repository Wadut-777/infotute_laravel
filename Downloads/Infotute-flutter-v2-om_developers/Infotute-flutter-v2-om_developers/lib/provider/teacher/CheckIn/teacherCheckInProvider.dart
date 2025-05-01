import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/checkIn/attendanceInOut/AttendanceInOutResponse.dart';

class TeacherCheckInProvider extends ChangeNotifier{
  TeacherRepository teacherRepository = TeacherRepository();

  AttendanceInOutResponse? _attendanceInOutResponse;
  AttendanceInOutResponse? get attendanceInOutResponse => _attendanceInOutResponse;

  Future<AttendanceInOutResponse?> getAttendanceInOut(String date,BuildContext context,FToast fToast) async{
    Map result = await teacherRepository.getAttendanceInOut(date,context);

    print("getAttendanceInOut result in provider >>>${result.toString()}");

    if(!result['isError']){
      AttendanceInOutResponse response = result['value'];

      if (response != null) {
        _attendanceInOutResponse = response;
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
    return _attendanceInOutResponse;
  }

  Future<Map> selfAttendance(status,image, FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.selfAttendance(status,image,context);
    print("selfAttendance in provider result>>${result.toString()}");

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