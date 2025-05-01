import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/constant/data/studentRepository.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentBookRequestResponse.dart';
import 'package:infotute_app/models/student/StudentLibraryResponse.dart';

class StudentLibraryProvider extends ChangeNotifier{
  StudentRepository studentRepository = StudentRepository();

  StudentLibraryResponse? _libraryResponse;
  StudentBookRequestResponse? _bookRequestResponse;

  StudentLibraryResponse? get libraryResponse => _libraryResponse;
  StudentBookRequestResponse? get bookRequestResponse => _bookRequestResponse;


  Future<StudentLibraryResponse?> getLibraryInfo(String uniq_id,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getLibraryInfo(uniq_id,context);

    print("getLibraryInfo in provider>>${result.toString()}");
    if (!result["isError"]) {
      StudentLibraryResponse? response = result["value"];

      if (response != null) {
        _libraryResponse = response;
        print("getLibraryInfo user type>>${_libraryResponse!.issued_book}");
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

    return _libraryResponse;
  }


  Future<StudentBookRequestResponse?> getBookRequest(String uniq_id,FToast fToast,BuildContext context) async{
    Map result = await studentRepository.getBookRequest(uniq_id,context);

    print("getBookRequest in provider>>${result.toString()}");
    if (!result["isError"]) {
      StudentBookRequestResponse? response = result["value"];

      if (response != null) {
        _bookRequestResponse = response;
        print("getBookRequest user type>>${_bookRequestResponse!.bookWishList}");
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

    return _bookRequestResponse;
  }

}