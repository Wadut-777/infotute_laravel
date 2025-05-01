import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/visitor/TeacherVisitorResponse.dart';

class TeacherVisitorProvider extends ChangeNotifier{

  TeacherRepository teacherRepository = TeacherRepository();

  TeacherVisitorResponse? _visitorResponse;
  TeacherVisitorResponse? get visitorResponse =>_visitorResponse;


  Future<TeacherVisitorResponse?> getVisitor(FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.getVisitors(context);

    if (!result["isError"]) {
      TeacherVisitorResponse? response = result["value"];

      if (response != null) {
        _visitorResponse = response;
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
    return _visitorResponse;
  }

  Future<void> requestVisit(String uniq_id,Map requestBody,FToast fToast,BuildContext context) async{
    Map result = await teacherRepository.requestVisit(uniq_id, requestBody,context);
    print("requestVisit result in provider ??${result.toString()}");


    if(!result['isError']){
      ToastUtils.showToast(result['value'], fToast);
      Navigator.of(context).pop(true);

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
  }


}