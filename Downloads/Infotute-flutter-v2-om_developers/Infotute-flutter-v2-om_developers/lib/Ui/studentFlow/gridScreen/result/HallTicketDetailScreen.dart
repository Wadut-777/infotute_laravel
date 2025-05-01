import 'dart:developer';
import 'dart:io';

import 'package:android_path_provider/android_path_provider.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_downloader/flutter_downloader.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:open_file_plus/open_file_plus.dart';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:http/http.dart' as http;

import '../../../../constant/images/imageConstant.dart';
import '../../../../constant/loader/customLoader.dart';
import '../../../../constant/service_constant.dart';
import '../../../../models/Students.dart';
import '../../../../provider/Student/studentResultProvider.dart';

class HallTicketDetailScreen extends StatefulWidget {
  HallTicketDetailScreen({super.key, required this.gradeId,required this.students});

  String gradeId;
  // pass students here
  Students students;

  @override
  State<HallTicketDetailScreen> createState() => _HallTicketDetailScreenState();
}

class _HallTicketDetailScreenState extends State<HallTicketDetailScreen> {
  late FToast fToast;
  List<dynamic>? detail;
  late String _localPath;
  bool _permissionReady = false;

  @override
  void initState() {
    // TODO: implement initState
    fToast = FToast();
    fToast.init(context);
    getHallTicketDetails();
    super.initState();
  }

  getHallTicketDetails() async {
    context
        .read<StudentResultProvider>()
        .getHallTicketDetails(widget.students.unique_id!, widget.gradeId, fToast, context)
        .then((value) {
      setState(() {
        detail = value!["admit_list"];
      });
    });
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        title: const Text(
          "Hall Ticket",
          style: TextStyle(color: Colors.white),
        ),
      ),
      body: detail == null
          ? const CustomLoader()
          : detail!.isNotEmpty
              ? Padding(
                  padding: EdgeInsets.only(top: 20),
                  child: ListView.builder(
                      shrinkWrap: true,
                      itemCount: detail!.length,
                      itemBuilder: (context, index) {
                        return Padding(
                          padding: const EdgeInsets.all(8.0),
                          child: Card(
                            child: Padding(
                              padding: const EdgeInsets.all(8.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Row(
                                    mainAxisAlignment:
                                        MainAxisAlignment.spaceBetween,
                                    children: [
                                      Expanded(
                                          child: Center(
                                              child: Text(
                                        detail![index]["exam_name"],
                                        style: const TextStyle(
                                            fontSize: 16,
                                            color: Colors.black,
                                            fontWeight: FontWeight.bold),
                                      ))),
                                      InkWell(
                                        onTap: () async {
                                          if (detail![index]["downloadable"] == "1") {
                                            print("onpressed");
                                            _permissionReady =
                                            await _checkPermission();
                                            log("_permissionReady $_permissionReady");
                                            if (_permissionReady) {
                                              await _prepareSaveDir(detail![index]["admit_url"]);
                                            }
                                            log("_permissionReady222 $_permissionReady");
                                          }
                                        },
                                        child: Padding(
                                          padding: const EdgeInsets.only(
                                              right: 10.0),
                                          child: Icon(Icons.download,
                                              size: 30,
                                              color: detail![index]
                                                          ["downloadable"] ==
                                                      "1"
                                                  ? Colors.black
                                                  : Colors.grey),
                                        ),
                                      ),
                                    ],
                                  ),
                                  Padding(
                                    padding: const EdgeInsets.only(top: 8.0),
                                    child: Image.network(
                                        detail![index]["admit_url"]),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        );
                      }),
                )
              : const Center(
                  child: Text(
                    "No Hall Ticket Available",
                    style: TextStyle(fontSize: 25),
                  ),
                ),
    );
  }

  Future<bool> _checkPermission() async {
    if (Platform.isIOS) {
      return true;
    }

    if (Platform.isAndroid) {
      final info = await DeviceInfoPlugin().androidInfo;
      if (info.version.sdkInt > 28) {
        return true;
      }

      final status = await Permission.storage.status;
      if (status == PermissionStatus.granted) {
        return true;
      }

      final result = await Permission.storage.request();
      return result == PermissionStatus.granted;
    }

    throw StateError('unknown platform');
  }

  Future<void> _prepareSaveDir(url) async {
    log("_prepareSaveDir,,,,");
    _localPath = (await _getSavedDir())!;
    final savedDir = Directory(_localPath);
    log("_localPath $_localPath");
    await _downloadFile(url);
    if (!savedDir.existsSync()) {
      log("savedDirexistsSync $_localPath");

      await savedDir.create();
      // _downloadFile(url, invoice.toString());
    }
  }

  Future<void> _downloadFile(String url) async {
    print("download url>>$url");
    final deviceInfo = await DeviceInfoPlugin().androidInfo;
    if (Platform.isAndroid && deviceInfo.version.sdkInt! < 33) {
      await _getStoragePermission();
    }
    if (Platform.isIOS) {
      await _getStoragePermission();
    }
    try {
      SharedPreferences preferences = await SharedPreferences.getInstance();
      String? token = preferences.getString(ServiceConstant.token);

      Map<String, String> header = {"Authorization": "Bearer $token"};

      Uri uri = Uri.parse(url);

      String fileName =
          "${uri.pathSegments.last.split('.').first}-.${uri.pathSegments.last.split('.').last}";
      log("filll $fileName");
      Directory? dir;
      if (Platform.isIOS) {
        print("ios");
        dir = await getApplicationDocumentsDirectory();
      } else {
        dir = Directory(_localPath);
        log("dir.path ${dir.path}");
      }
      var dir2 = await getExternalStorageDirectory();
      String path = dir.path;

      final response = await http.get(uri, headers: header);
      log("PATH::: $path");
      final filePath = '${dir.path}/$fileName';
      log("PATH:::filePath $filePath");

      File file = File(filePath);
      // await file.writeAsBytes(response.bodyBytes);

      bool fileExists = await File(filePath).exists();
      print('File saved: $fileExists');
      if (fileExists) {
        const snackBar =
        SnackBar(content: Text('File downloaded successfully!'));
        ScaffoldMessenger.of(context).showSnackBar(snackBar);
        OpenFile.open(filePath);
      }
      // } else {
      //   const snackBar = SnackBar(content: Text('Please try again'));
      //   ScaffoldMessenger.of(context).showSnackBar(snackBar);
      // }
      else {
        await FlutterDownloader.loadTasks();
        try {
          final taskId = await FlutterDownloader.enqueue(
            url: url,
            savedDir: path,
            fileName: fileName,
            headers: header,
            // headers: requestHeaders,
            showNotification: true,
            // show download progress in status bar (for Android)
            openFileFromNotification:
            true, // click on notification to open downloaded file (for Android)
          );
          OpenFile.open(filePath);
        } catch (e) {
          log("catch $e");
        }
        // log("TaskID ${taskId}");

        if (Platform.isIOS) {
          // Check if the file exists in the documents directory
          String filePath = '${dir.path}/$fileName';
          bool fileExists = await File(filePath).exists();
          print('File saved: $fileExists');
          if (fileExists) {
            const snackBar =
            SnackBar(content: Text('File downloaded successfully!'));
            ScaffoldMessenger.of(context).showSnackBar(snackBar);

            OpenFile.open(filePath);
          } else {
            const snackBar = SnackBar(content: Text('Please try again'));
            ScaffoldMessenger.of(context).showSnackBar(snackBar);
          }
        }
      }
    } catch (e, stackTrace) {
      print('Error downloading file: $e');
      print('Stack trace: $stackTrace');
    }
  }


  Future<String?> _getSavedDir() async {
    log("_getSavedDir");

    String? externalStorageDirPath;

    if (Platform.isAndroid) {
      log("Platform.isAndroid");
      try {
        externalStorageDirPath = await AndroidPathProvider.downloadsPath;
        // Create the infotute directory within the downloads directory
        Directory infotuteDirectory =
        Directory('$externalStorageDirPath/infotute-docs');
        if (!infotuteDirectory.existsSync()) {
          infotuteDirectory.createSync();
        }

        // assign the path of the infotute directory
        externalStorageDirPath = infotuteDirectory.path;
      } catch (err, st) {
        print('failed to get downloads path: $err, $st');

        final directory = await getExternalStorageDirectory();
        externalStorageDirPath = directory?.path;
      }
    } else if (Platform.isIOS) {
      // var dir = (await _dirsOnIOS)[0]; // temporary
      // var dir = (await _dirsOnIOS)[1]; // applicationSupport
      // var dir = (await _dirsOnIOS)[2]; // library
      var dir = (await _dirsOnIOS)[3]; // applicationDocuments
      // var dir = (await _dirsOnIOS)[4]; // downloads

      dir ??= await getApplicationDocumentsDirectory();
      externalStorageDirPath = dir.absolute.path;
    }

    return externalStorageDirPath;
  }

  Future<List<Directory?>> get _dirsOnIOS async {
    final temporary = await getTemporaryDirectory();
    final applicationSupport = await getApplicationSupportDirectory();
    final library = await getLibraryDirectory();
    final applicationDocuments = await getApplicationDocumentsDirectory();
    final downloads = await getDownloadsDirectory();

    final dirs = [
      temporary,
      applicationSupport,
      library,
      applicationDocuments,
      downloads
    ];

    return dirs;
  }

  Future _getStoragePermission() async {
    if (await Permission.storage.request().isGranted) {
    } else if (await Permission.storage.request().isPermanentlyDenied) {
      await openAppSettings();
    } else if (await Permission.storage.request().isDenied) {}
  }
}
