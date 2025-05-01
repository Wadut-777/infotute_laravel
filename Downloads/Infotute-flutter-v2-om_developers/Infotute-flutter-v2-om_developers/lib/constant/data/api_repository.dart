import 'dart:convert';
import 'dart:developer';
import 'dart:io';

import 'package:device_info_plus/device_info_plus.dart';
import 'package:dio/dio.dart' as d;
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:http/http.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ChangePasswordResponse.dart';
import 'package:infotute_app/models/GetCodeResponse.dart';
import 'package:infotute_app/models/LoggedInDevicesResponse.dart';
import 'package:infotute_app/models/LoginResponse.dart';
import 'package:infotute_app/models/OrganizationSettingResponse.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/PushNotificationResponse.dart';
import 'package:infotute_app/models/adminClasses/AdminClassesResponse.dart';
import 'package:infotute_app/models/fileType/FileTypeResponse.dart';
import 'package:infotute_app/models/grade/GradeListResponse.dart';
import 'package:infotute_app/models/searching/SearchingResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../Ui/login/loginScreen.dart';
import '../network/networkAvailablity.dart';
import '../route/customRoute.dart';

class ApiRepository {
  String? baseUrl;
  d.Dio dio = d.Dio(d.BaseOptions(
    receiveDataWhenStatusError: true,
    connectTimeout: const Duration(seconds: 20), // 20 seconds
    receiveTimeout: const Duration(seconds: 20), // 20 seconds
  ));

  //CODE
  Future<Map> getInstituteCode(String code, BuildContext context) async {
    if (kDebugMode) {
      print("Code>>>$code");
    }
    int internetCheck = await isNetworkAvailable(false);
    if (internetCheck == 0) {
      try {
        d.Response result;
        result = await dio.get("http://code.infotute.com/institute/code/$code");
        if (result.statusCode == 200) {
          GetCodeResponse getCodeResponse =
              GetCodeResponse.fromJson(result.data);
          return resultInApi(getCodeResponse, false);
        } else {
          Map body = jsonDecode(result.data);
          return resultInApi(body['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getInstituteCode(code, context);
          });
          return resultInApi("Connection TimeOut", true);
        }
        else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<int> getUrl() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    baseUrl = sharedPreferences.getString(ServiceConstant.baseUrl);
    return await isNetworkAvailable(true);
    return 0;
  }

  Future<String?> getUrl1() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    return sharedPreferences.getString(ServiceConstant.baseUrl);
  }

  //login
  Future<Map?> login(
      String userName, String password, BuildContext context) async {
    // int internetCheck = await getUrl();
    String? baseUrl = await getUrl1();
    try {
      isLoaded = true;
      Response result;
      Uri url = Uri.parse("${baseUrl.toString()}/infotute/login/");
      if (kDebugMode) {
        print("Login Url>>$url");
      }

      result =
          await post(url, body: {"username": userName, "password": password});
      log("status code ${result.statusCode}");
      if (result.statusCode != 200) {
        isLoaded = false;
        log("catche31351554");
        Map body = jsonDecode(result.body);
        return resultInApi(body['detail'], true);
      } else {
        isLoaded = false;
        log("Elseeee");
        Map body = jsonDecode(result.body);
        LoginResponse response =
            LoginResponse.fromJson(body as Map<String, dynamic>);
        return resultInApi(response, false);
      }
    } catch (e) {
      log("catche");
      isLoaded = false;
      if (e is d.DioError) {
        return resultInApi(e.response!.data["message"].toString(), true);
      }
      return resultInApi(e.toString(), true);
    }
  }

  Future<Map> getParentInfo(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Map<String, String> header = {"Authorization": "Bearer $token"};

        result = await dio.get("$baseUrl/infotute/dashboard/",
            options: d.Options(headers: header));
        log(" parent INfo.statusCode. ${result.statusCode}");
        log(" parent INfo body.. ${result.data}");

        if (result.statusCode == 200) {
          ParentResponse parentResponse = ParentResponse.fromJson(result.data);
          return resultInApi(parentResponse, false);
        } else if (result.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        }else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getParentInfo(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> parentImageUpload(
      String profile, File image, BuildContext context) async {
    int internetCheck = await getUrl();
    GlobalKey<ProgressDialogState> _progressDialogKey =
        GlobalKey<ProgressDialogState>();
    bool showRetryButton = false;
    if (internetCheck == 0) {
      try {
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        d.FormData formData = d.FormData.fromMap({
          'image': await d.MultipartFile.fromFile(image.path,
              filename: image.path.split('/').last),
        });

        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (BuildContext context) {
            return ProgressDialog(
              key: _progressDialogKey,
              onRetry: () async {
                Navigator.pop(context); // Close the dialog
                await parentImageUpload(
                    profile, image, context); // Retry the operation
              },
              showRetryButton: showRetryButton,
            );
          },
        );

        var response = await dio.post(
          "$baseUrl/infotute/parent-image-upload/$profile/",
          data: formData,
          options: d.Options(headers: header),
          onSendProgress: (int sent, int total) {
            double progressPercent = sent / total * 100;
            if (_progressDialogKey.currentState != null) {
              _progressDialogKey.currentState!.updateProgress(progressPercent);
            }
          },
        );
        Navigator.of(context).pop(); // Close the progress dialog

        print("Response of parentImageUpload>>.${response.statusCode}");

        if (response.statusCode == 200) {
          var data = response.data;
          print("image data>>$data");
          var imageUrl = data['url'];
          return resultInApi(data['message'], false, imageUrl: imageUrl);
        } else if (response.statusCode == 203) {
          return resultInApi("Something went wrong", true);
        } else {
          var body = response.data;
          print("body in else>>${body.toString()}");
          return resultInApi(body['message'], true);
        }
      }on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            parentImageUpload(profile,image,context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          Navigator.pop(context); // Close the dialog
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (BuildContext context) {
              return ProgressDialog(
                key: _progressDialogKey,
                onRetry: () async {
                  Navigator.pop(context); // Close the dialog
                  await parentImageUpload(
                      profile, image, context); // Retry the operation
                },
                showRetryButton: true, // Show retry button
              );
            },
          );
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<String> changePassword(
      String password, confirmPassword, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        result = await dio.patch("$baseUrl/infotute/changepassword/",
            data: {"password": password, "password2": confirmPassword},
            options: d.Options(headers: header));

        if (result.statusCode != 200) {
          return result.data['message'];
        } else {
          ChangePasswordResponse response =
              ChangePasswordResponse.fromJson(result.data);
          return response.message.toString();
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            changePassword(password,confirmPassword,context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> forgotPassword(
      String mobileNo, String paymentUrl, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        result = await dio.get("$paymentUrl/android-generate-otp/$mobileNo");

        if (result.statusCode != 200) {
          return resultInApi(result.data['message'], true);
        } else {
          return resultInApi(result.data['message'], false);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            forgotPassword(mobileNo,paymentUrl,context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> otpVerify(
      String mobileNo, String otp, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        result = await dio.post("$baseUrl/infotute/verifyotp/",
            data: {"mobile": mobileNo, "otp": otp});

        if (result.statusCode == 200) {
          preferences.setString(ServiceConstant.token, result.data['token']);
          return resultInApi(result.data['message'], false);
        } else {
          return resultInApi(result.data['message'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            otpVerify(mobileNo,otp,context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  logOut(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        String? rToken = preferences.getString(ServiceConstant.refreshToken);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        Uri url = Uri.parse("$baseUrl/infotute/logout/");
        log("LOGOUT url $url");

        result =
            await post(url, headers: header, body: {"refresh_token": rToken});

        // result = await dio.post("$baseUrl/infotute/logout/",data:{"refresh_token": rToken},options: d.Options(headers: header));
        log("STATUS CODE LOGOUT ${result.statusCode}");

        if (result.statusCode != 200) {
          Map body = jsonDecode(result.body);
          return body['detail'];
        } else if (result.statusCode == 401) {
          Map body = jsonDecode(result.body);

          Navigator.pushAndRemoveUntil(
              context,
              CustomRoute(
                  builder: (context) => LoginScreen(
                        isLogin: true,
                      )),
              (route) => false);
          return resultInApi(body['message'], true);
        } else {
          Map body = jsonDecode(result.body);
          ChangePasswordResponse response =
              ChangePasswordResponse.fromJson(body as Map<String, dynamic>);
          return response.message.toString();
        }
      } catch (e) {
        if (e is d.DioError) {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
        return resultInApi(e.toString(), true);
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  saveDeviceToken(String deviceName, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      log("saveDeviceToken fcmTokenValue ${ServiceConstant.fcmTokenValue}");
      log("saveDeviceToken refreshToken ${ServiceConstant.refreshToken}");
      log("saveDeviceToken device name $deviceName");
      try {
        Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        String? refreshToken =
            preferences.getString(ServiceConstant.refreshToken);
        String? fcmToken = preferences.getString(ServiceConstant.fcmToken);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        DeviceInfoPlugin deviceInfo = DeviceInfoPlugin();
        AndroidDeviceInfo androidInfo = await deviceInfo.androidInfo;
        Uri url = Uri.parse("$baseUrl/infotute/save-device-token/");
        log("saveDeviceToken Url ${url}");
        log("saveDeviceToken fcmToken ${fcmToken}");
        log("saveDeviceToken deviceName ${androidInfo.model}");
        log("saveDeviceToken refreshToken ${refreshToken}");

        response = await post(
          url,
          headers: header,
          body: {
            "registration_id": fcmToken,
            "device_model": androidInfo.model,
            "refresh_token": refreshToken,
          },
        );

        log("saveDeviceToken Status code ${response.statusCode}");

        log("saveDeviceToken Body ${response.body}");

        if (response.statusCode == 201) {
          Map body = jsonDecode(response.body);
          return resultInApi(body, false);
        } else if (response.statusCode == 401) {
          Navigator.pushAndRemoveUntil(
              context,
              CustomRoute(
                  builder: (context) => LoginScreen(
                        isLogin: true,
                      )),
              (route) => false);
          return resultInApi(jsonDecode(response.body)['message'], true);
        } else {
          Map body = jsonDecode(response.body);
          return resultInApi(body['message'], true);
        }
      } catch (e) {
        log("eroorrorr :$e");
        if (e is d.DioError) {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
        return resultInApi(e.toString(), true);
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> refreshToken(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      log("saveDeviceToken accesstoken ${ServiceConstant.token}");
      log("saveDeviceToken refreshToken ${ServiceConstant.refreshToken}");
      try {
        Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);
        Uri url = Uri.parse("$baseUrl/infotute/verifytoken/");
        response = await post(
          url,
          body: {
            "token": token,
          },
        );

        log("saveDeviceToken Status code ${response.statusCode}");

        log("saveDeviceToken Body ${response.body}");

        if (response.statusCode == 200) {
          Map body = jsonDecode(response.body);
          return resultInApi(body, false);
        } else if (response.statusCode == 401) {
          Map responseData = jsonDecode(response.body);
          return resultInApi(responseData["code"], true);
        } else if (response.statusCode == 400) {
          return resultInApi(jsonDecode(response.body)['message'], true);
        } else {
          Map body = jsonDecode(response.body);
          return resultInApi(body['message'], true);
        }
      } catch (e) {
        log("eroorrorr :$e");
        if (e is d.DioError) {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
        return resultInApi(e.toString(), true);
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> refreshExpiredToken(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? refToken = preferences.getString(ServiceConstant.refreshToken);
        Uri url = Uri.parse("$baseUrl/infotute/refreshtoken/");
        print("getAdminDashBoard url>>$url");

        result = await dio.post(
          "$baseUrl/infotute/refreshtoken/",
          data: {
            "refresh": refToken,
          },
        );
        print("refreshToken statusCode>>${result.statusCode}");

        print("refreshToken response body>>${result.data}");

        if (result.statusCode == 200) {
          preferences.setString(ServiceConstant.token, result.data['access']);
          return resultInApi(result.data, false);
        } else if (result.statusCode == 203) {
          return resultInApi(result.data['detail'], true);
        } else {
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            refreshExpiredToken(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getNotification(int page, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        result = await dio.get(
            "$baseUrl/infotute/push_notification_inbox/?page=$page",
            options: d.Options(headers: header));

        if (result.statusCode == 200) {
          // Map body = jsonDecode(result.data);
          PushNotificationResponse notificationResponse =
              PushNotificationResponse.fromJson(result.data);
          return resultInApi(notificationResponse, false);
        } else {
          // Map body = jsonDecode(result.data);
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getNotification(page,context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> sentReadAt(
      String type, String id, Map dateBody, BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response result;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};

        result = await dio.post("$baseUrl/infotute/read_at/$type/$id/",
            data: dateBody, options: d.Options(headers: header));

        if (result.statusCode == 200) {
          return resultInApi(result.data, false);
        } else {
          // Map body = jsonDecode(result.data);
          return resultInApi(result.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            sentReadAt(type,id,dateBody,context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map?> getSearchNotification(
      String searchText, BuildContext context) async {
    if (searchText != null && searchText.isNotEmpty) {
      int internetCheck = await getUrl();
      if (internetCheck == 0) {
        try {
          d.Response response;
          SharedPreferences preferences = await SharedPreferences.getInstance();
          String? token = preferences.getString(ServiceConstant.token);

          Map<String, String> header = {"Authorization": "Bearer $token"};

          Uri url =
              Uri.parse("$baseUrl/infotute/push-inbox-searching/$searchText/");
          print("notification url>>${url}");
          // response = await get(url, headers: header);
          response = await dio.get(
              "$baseUrl/infotute/push-inbox-searching/$searchText/",
              options: d.Options(headers: header));
          if (response.statusCode == 200) {
            print("success");
            // Map body = jsonDecode(response.data);
            PushNotificationResponse notificationResponse =
                PushNotificationResponse.fromJson(response.data);
            return resultInApi(notificationResponse, false);
          } else if (response.statusCode == 500) {
            return resultInApi("Something went wrong", true);
          } else {
            // Map body = jsonDecode(response.body);
            return resultInApi(response.data['detail'], true);
          }
        } on d.DioException catch (e) {
          if (e.type == d.DioExceptionType.connectionTimeout ||
              e.type == d.DioExceptionType.receiveTimeout ||
              e.type == d.DioExceptionType.unknown) {
            showDialogConnectTimeOut(context, () {
              Navigator.pop(context);
              getSearchNotification(searchText,context);
            });
            return resultInApi("Connection TimeOut", true);
          } else if (e.response!.statusCode == 401) {
            return resultInApi(e.message.toString(), true);
          } else {
            return resultInApi(e.response!.data["message"].toString(), true);
          }
        }
      } else {
        String msg = "Internet not available";
        return resultInApi(msg, true);
      }
    }
  }

  Future<Map> getOrganizationSetting(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/organisation-settings/");
        response = await get(url, headers: header);

        if (response.statusCode == 200) {
          Map body = jsonDecode(response.body);
          OrganizationSettingResponse settingResponse =
              OrganizationSettingResponse.fromJson(
                  body as Map<String, dynamic>);
          return resultInApi(settingResponse, false);
        } else {
          Map body = jsonDecode(response.body);
          print("orgnazation body>>${body}");
          return resultInApi(body['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getOrganizationSetting(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getLoggedInDevices(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        String? fcmToken = preferences.getString(ServiceConstant.fcmToken);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/login_devices/?fcm=$fcmToken");
        if (kDebugMode) {
          print("getLoggedInDevices url>>$url");
        }
        // response = await get(url, headers: header);
        response = await dio.get(
            "$baseUrl/infotute/login_devices/?fcm=$fcmToken",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getLoggedInDevices response body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          LoggedInDevicesResponse devicesResponse =
              LoggedInDevicesResponse.fromJson(response.data);
          return resultInApi(devicesResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getLoggedInDevices(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getGradeList(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/grades/");
        if (kDebugMode) {
          print("getGradeList url>>$url");
        }
        // response = await get(url, headers: header);

        response = await dio.get("$baseUrl/infotute/grades/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getGradeList response body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          GradeListResponse gradeListResponse =
              GradeListResponse.fromJson(response.data);
          return resultInApi(gradeListResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getGradeList(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getSearching(String searchValue, BuildContext context) async {
    if (searchValue != null && searchValue.isNotEmpty) {
      int internetCheck = await getUrl();
      if (internetCheck == 0) {
        try {
          d.Response response;
          SharedPreferences preferences = await SharedPreferences.getInstance();
          String? token = preferences.getString(ServiceConstant.token);

          Map<String, String> header = {"Authorization": "Bearer $token"};

          Uri url = Uri.parse("$baseUrl/infotute/adminsearching/$searchValue/");
          if (kDebugMode) {
            print("getSearching url>>$url");
          }
          // response = await get(url, headers: header);
          response = await dio.get(
              "$baseUrl/infotute/adminsearching/$searchValue/",
              options: d.Options(headers: header));
          if (kDebugMode) {
            print("getSearching response body>>>${response.data}");
          }
          log("status getSearching ${response.statusCode}");

          if (response.statusCode == 200) {
            // Map body = jsonDecode(response.body);
            SearchingResponse searchingResponse =
                SearchingResponse.fromJson(response.data);
            return resultInApi(searchingResponse, false);
          } else if (response.statusCode == 500) {
            return resultInApi("write full name", true);
          } else {
            return resultInApi(response.data['message'], true);
          }
        } on d.DioException catch (e) {
          if (e.type == d.DioExceptionType.connectionTimeout ||
              e.type == d.DioExceptionType.receiveTimeout ||
              e.type == d.DioExceptionType.unknown) {
            showDialogConnectTimeOut(context, () {
              Navigator.pop(context);
              getSearching(searchValue,context);
            });
            return resultInApi("Connection TimeOut", true);
          } else if (e.response!.statusCode == 401) {
            return resultInApi(e.message.toString(), true);
          } else {
            return resultInApi(e.response!.data["message"].toString(), true);
          }
        }
      } else {
        String msg = "Internet not available";
        return resultInApi(msg, true);
      }
    } else {
      return resultInApi("search value can not be blank", true);
    }
  }

  Future<Map> getFileType(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/filetypes/");
        if (kDebugMode) {
          print("getFileType url>>$url");
        }
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/filetypes/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getFileType response body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          // Map body = jsonDecode(response.body);
          FileTypeResponse fileTypeResponse =
              FileTypeResponse.fromJson(response.data);
          return resultInApi(fileTypeResponse, false);
        } else {
          // Map body = jsonDecode(response.body);
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getFileType(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  Future<Map> getAdminClasses(BuildContext context) async {
    int internetCheck = await getUrl();
    if (internetCheck == 0) {
      try {
        d.Response response;
        SharedPreferences preferences = await SharedPreferences.getInstance();
        String? token = preferences.getString(ServiceConstant.token);

        Map<String, String> header = {"Authorization": "Bearer $token"};
        Uri url = Uri.parse("$baseUrl/infotute/adminclasses/");
        if (kDebugMode) {
          print("getAdminClasses url>>$url");
        }
        // response = await get(url, headers: header);
        response = await dio.get("$baseUrl/infotute/adminclasses/",
            options: d.Options(headers: header));
        if (kDebugMode) {
          print("getAdminClasses response body>>>${response.data}");
        }

        if (response.statusCode == 200) {
          AdminClassesResponse adminClassesResponse =
              AdminClassesResponse.fromJson(response.data);
          return resultInApi(adminClassesResponse, false);
        } else {
          return resultInApi(response.data['detail'], true);
        }
      } on d.DioException catch (e) {
        if (e.type == d.DioExceptionType.connectionTimeout ||
            e.type == d.DioExceptionType.receiveTimeout ||
            e.type == d.DioExceptionType.unknown) {
          showDialogConnectTimeOut(context, () {
            Navigator.pop(context);
            getAdminClasses(context);
          });
          return resultInApi("Connection TimeOut", true);
        } else if (e.response!.statusCode == 401) {
          return resultInApi(e.message.toString(), true);
        } else {
          return resultInApi(e.response!.data["message"].toString(), true);
        }
      }
    } else {
      String msg = "Internet not available";
      return resultInApi(msg, true);
    }
  }

  showDialogConnectTimeOut(BuildContext context, VoidCallback onRetryPress) {
    return showDialog(
        context: context,
        builder: (context) {
          return AlertDialog(
            title: const Text(
                "Whoops..! \n\nSlow or no internet connection detected. Please check and retry."),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(context);
                },
                child: const Text("NO"),
              ),
              TextButton(
                onPressed: onRetryPress,
                child: const Text("Retry"),
              ),
            ],
          );
        });
  }
}

resultInApi(var value, var isError, {String? imageUrl}) {
  Map<String, dynamic> map = {
    "isError": isError,
    "value": value,
    "imageUrl": imageUrl,
  };
  return map;
}
