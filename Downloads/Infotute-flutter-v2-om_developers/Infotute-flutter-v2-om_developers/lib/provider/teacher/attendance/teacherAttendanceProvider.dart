import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';

class TeacherAttendanceProvider extends ChangeNotifier{
  TeacherRepository teacherRepository = TeacherRepository();

  Future<Map?> getAttendance(String date,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getAttendance(date,context);

    print("getAttendance in provider>>${result.toString()}");

    if (!result["isError"]) {

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: false)));
      }
      else{
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    notifyListeners();
    return result;  
  }
  Future<Map?> getOverAllAttendance(String uniqueId,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getOverAllAttendance(uniqueId,context);

    if (!result["isError"]) {

    } else {
      if(result['value'] == "Given token not valid for any token type"){
        await teacherRepository.refreshExpiredToken(context);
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