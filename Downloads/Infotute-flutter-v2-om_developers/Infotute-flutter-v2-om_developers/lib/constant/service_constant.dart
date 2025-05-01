import 'dart:io';

import 'package:android_path_provider/android_path_provider.dart';
import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:http/http.dart';
import 'package:path_provider/path_provider.dart';

class ServiceConstant {
  static const String baseUrl = "baseUrl";
  static const String login = "isLogin";
  static const String username = "username";
  static const String password = "password";
  static const String userType = "userType";
  static const String getCode = "getCode";
  static const String getLogo = "getLogo";
  static const String token = "accessToken";
  static const String refreshToken = "refreshToken";
  static const String multi = "isMulti";
  static const String multiStudent = "multiStudent";
  static const String admin = "isAdmin";
  static const String staffToken = "isStaffToken";
  static const String fcmToken = "isFcmToken";
  static String fcmTokenValue = "fcmTokenValue";
  static const String authenticate = "authenticate";
  static const String isAuthenticate = "isAuthenticate";
  static const String multitoken = "multiToken";
  static const String leaveDate = "leaveDate";
  static const String organizationSettings = "organizationSettings";
  static const String teacherInfo = "teacherInfo";
  static const String parentInfo = "parentInfo";
  static const String studentInfo = "studentInfo";
  static const String staff2Info = "staff2Info";
  static const String selectedStudentSectionId = "selectedStudentSectionId";
  static const String studentUniqueId = "studentUniqueId";

  static Future<String> downloadAndSaveImage(BuildContext context,String imgName,String imgUrl) async {
    String filePathFinal = "";
    try {
      // Simulating image download
      Response response = await get(Uri.parse(imgUrl));
      await Future.delayed(const Duration(seconds: 2));
      String externalStorageDirPath = await AndroidPathProvider.downloadsPath;
      Directory appDirectory = Directory('$externalStorageDirPath/infotute-docs/image');
      if (!appDirectory.existsSync()) {
        appDirectory.createSync();
      }
      String filePath = '${appDirectory.path}/$imgName.jpg';
      File imageFile = File(filePath);
      await imageFile.writeAsBytes(response.bodyBytes);
      ScaffoldMessenger.of(context)
          .showSnackBar(const SnackBar(content: Text('Image downloaded successfully')));
      filePathFinal = imageFile.path;
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Failed to download image')));
    }
    return filePathFinal;
  }
}
