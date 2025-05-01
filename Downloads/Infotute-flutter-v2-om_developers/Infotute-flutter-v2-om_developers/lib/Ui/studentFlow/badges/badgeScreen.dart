import 'dart:developer';
import 'dart:io';

import 'package:android_path_provider/android_path_provider.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'package:flutter/material.dart';
import 'package:flutter_downloader/flutter_downloader.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:open_file_plus/open_file_plus.dart';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:http/http.dart' as http;
import '../../../constant/service_constant.dart';
import '../../../models/student/StudentCertificateResponse.dart';
import '../../../provider/Student/studentMailInboxProvider.dart';

class BadgeScreen extends StatefulWidget {
  const BadgeScreen({Key? key, this.studentId}) : super(key: key);

  final String? studentId;

  @override
  State<BadgeScreen> createState() => _BadgeScreenState();
}

class _BadgeScreenState extends State<BadgeScreen> {
  late FToast fToast;
  StudentCertificateResponse? studentCertificateResponse;
  List<Entries> certificateEntry = [];
  late bool _permissionReady;
  late String _localPath;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    _permissionReady = false;
    getData();
    setState(() {});
    super.initState();
  }

  void getData() {
    context
        .read<StudentMailInboxProvider>()
        .getCertificates(fToast, widget.studentId!, context)
        .then((response) {
      setState(() {
        studentCertificateResponse = response!;
        if (studentCertificateResponse!.entries!.isNotEmpty) {
          certificateEntry = studentCertificateResponse!.entries!
              .where((element) => element.type == "badges")
              .toList();
        }
      });
    });
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black),
        title: const Text(
          'Badges',
        ),
      ),
      body: studentCertificateResponse == null
          ? const CircularProgressIndicator()
          : studentCertificateResponse!.entries!.isNotEmpty
              ? ListView.builder(
                  itemCount: certificateEntry.length,
                  itemBuilder: (context, index) {
                    return Column(
                      crossAxisAlignment: CrossAxisAlignment.end,
                      children: [
                        if (certificateEntry[index].downloadable! == "1")
                          IconButton(
                              onPressed: () async {
                                _permissionReady = await _checkPermission();
                                log("_permissionReady $_permissionReady");
                                if (_permissionReady) {
                                  await _prepareSaveDir(
                                      certificateEntry[index].fileUrl!,
                                      "Certificate");
                                }
                              },
                              icon: const Icon(Icons.download)),
                        Card(
                            child: Padding(
                          padding: const EdgeInsets.all(20.0),
                          child: Image.network(certificateEntry[index].fileUrl!,
                              fit: BoxFit.fill),
                        )),
                      ],
                    );
                  },
                )
              : Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Image.asset(
                        ImageConstant.no_content,
                        fit: BoxFit.cover,
                        height: 150,
                      ),
                      const SizedBox(height: 10),
                      const Text(
                        "No Badges available to display",
                        style: TextStyle(
                            fontWeight: FontWeight.w500,
                            fontSize: 18,
                            color: Colors.black),
                      )
                    ],
                  ),
                ),
    );
  }

  Future<void> _downloadFile(String url, String id) async {
    print("download url>>$url");
    print("iDD>>$id");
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
          "${uri.pathSegments.last.split('.').first}-$id.${uri.pathSegments.last.split('.').last}";
      log("filll $fileName"); //'invoice.pdf';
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
      /* setState(() {
        isLoadingIndicator = false;
      });*/
    } catch (e, stackTrace) {
      print('Error downloading file: $e');
      print('Stack trace: $stackTrace');
    }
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

  Future<void> _prepareSaveDir(url, invoice) async {
    log("_prepareSaveDir,,,,");
    _localPath = (await _getSavedDir())!;
    final savedDir = Directory(_localPath);
    log("_localPath $_localPath");
    await _downloadFile(url, invoice.toString());
    if (!savedDir.existsSync()) {
      log("savedDirexistsSync $_localPath");

      await savedDir.create();
      // _downloadFile(url, invoice.toString());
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

/*@override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black),
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Image.asset(ImageConstant.no_content,fit: BoxFit.cover,height: 150,),
            const SizedBox(height: 10,),
            const Text("No Badges Available",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),)
          ],
        ),
      ),
    );
  }*/
}
