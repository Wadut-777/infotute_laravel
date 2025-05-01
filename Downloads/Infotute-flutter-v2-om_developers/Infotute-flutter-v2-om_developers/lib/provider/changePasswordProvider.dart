import 'package:flutter/cupertino.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/changePassword/changePasswordScreen.dart';
import 'package:infotute_app/constant/data/api_repository.dart';
import 'package:infotute_app/constant/regex_constants.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:provider/provider.dart';

import '../Ui/otp/otpScreen.dart';
import '../constant/route/customRoute.dart';
import 'logoutProvider.dart';

class ChangePasswordProvider extends ChangeNotifier {
  ValidationItem _password = ValidationItem(null, null);
  ValidationItem _confirmPassword = ValidationItem(null, null);

  String _passwordText = "";
  String _confirmPasswordText = "";

  ValidationItem get password => _password;
  ValidationItem get confirmPassword => _confirmPassword;

  String get passwordText => _passwordText;
  String get confirmPasswordText => _confirmPasswordText;

  bool _isPasswordShow = true;

  bool get isPasswordShow => _isPasswordShow;
  ApiRepository apiRepository = ApiRepository();

  // ChangePasswordResponse changePasswordResponse = ChangePasswordResponse();

  bool get isValid {
    if (_password.value != null && _confirmPassword.value != null) {
      return true;
    } else {
      return false;
    }
  }

  void changeStatusOfPassword() {
    _isPasswordShow = !_isPasswordShow;
    print("password>>$_isPasswordShow");
    notifyListeners();
  }

  void changeNewPassword(String value) {
    _passwordText = value;
    RegExp regExpForUpperLower =
        RegExp(RegxConstants.RegexForUpperLowerLetters);
    RegExp regExpForNumber = RegExp(RegxConstants.RegexForNumber);
    RegExp regExpForSpecialChar =
        RegExp(RegxConstants.RegexForSpecialCharacter);

    if (value.isEmpty) {
      _password = ValidationItem(null, "Please enter password");
    } else if (value.length < 4) {
      _password =
          ValidationItem(null, "Password must contain at least 4 characters");
    } else if (!regExpForUpperLower.hasMatch(value)) {
      _password = ValidationItem(null,
          "Password must contain at least 1 uppercase and 1 lowercase character.");
    } else if (!regExpForSpecialChar.hasMatch(value)) {
      _password = ValidationItem(
          null, "Password must contain a special character ie !@#\$.");
    } else {
      _password = ValidationItem(value, null);
    }
    notifyListeners();
  }

  void changeConfirmPassword(String value) {
    _confirmPasswordText = value;

    if (value.isEmpty) {
      _confirmPassword = ValidationItem(null, "Please enter Confirm password");
    } else if (value != _password.value) {
      _confirmPassword =
          ValidationItem(null, "Confirm password is not matched");
    } else {
      _confirmPassword = ValidationItem(value, null);
    }
    notifyListeners();
  }

  Future<void> changePassword(
      FToast fToast, BuildContext context, String password, confirmPass) async {
    String result = await apiRepository.changePassword(password, confirmPass,context);

    if (result != null) {
      print("result in provider >>${result}");

      ToastUtils.showToast(result.toString(), fToast);

      Future.delayed(Duration(seconds: 2), () {
        context.read<LogoutProvider>().logout(fToast, context);
      });

      // print("result in provider >>${result.toString()}");
    } else {
      print("result in else provider>>>${result.toString()}");
      ToastUtils.showToast(result.toString(), fToast);
    }
    notifyListeners();
  }

  Future<bool> forgotPassword(
      FToast fToast, BuildContext context,String webUrl, String mobileNo) async {
    Map result = await apiRepository.forgotPassword(mobileNo,webUrl,context);

    if (!result["isError"]) {
     return true;
    } else {
      print("result in else provider>>>${result.toString()}");
      ToastUtils.showToast(result["value"].toString(), fToast);
      return false;
    }
    notifyListeners();
  }

  Future<void> otpVerify(
      FToast fToast, BuildContext context, String mobileNo,String otp) async {
    Map result = await apiRepository.otpVerify(mobileNo,otp,context);

    if (!result["isError"]) {
      Navigator.pushReplacement(
          context,
          CustomRoute(
              builder: (context) => ChangePasswordScreen(isOtp: true,mobileNo: mobileNo,)));
    } else {
      print("result in else provider>>>${result.toString()}");
      ToastUtils.showToast(result.toString(), fToast);
    }
    notifyListeners();
  }
}

class ValidationItem {
  final String? value;
  final String? error;

  ValidationItem(this.value, this.error);
}
