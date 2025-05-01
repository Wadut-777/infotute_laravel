import 'dart:developer';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:android_path_provider/android_path_provider.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_downloader/flutter_downloader.dart';
import 'package:open_file_plus/open_file_plus.dart';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import '../../../../constant/images/imageConstant.dart';
import 'package:syncfusion_flutter_pdfviewer/pdfviewer.dart';

class AttachmentView extends StatefulWidget {
  const AttachmentView(
      {super.key,
      required this.attachPath,
      required this.attachType,
      required this.downloadable});

  final String attachPath;
  final String attachType;
  final String downloadable;

  @override
  State<AttachmentView> createState() => _AttachmentViewState();
}

class _AttachmentViewState extends State<AttachmentView> {
  late String _localPath;
  late bool _permissionReady;

  @override
  void initState() {
    _permissionReady = false;
    super.initState();
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 70,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    IconButton(
                      onPressed: () {
                        Navigator.of(context).pop(true);
                      },
                      icon: const Icon(
                        Icons.arrow_back_ios_new,
                        color: Colors.white,
                      ),
                    ),
                    if (widget.downloadable == "yes")
                      IconButton(
                          onPressed: () async {
                            print("onpressed");
                            _permissionReady = await _checkPermission();
                            log("_permissionReady $_permissionReady");
                            if (_permissionReady) {
                              await _prepareSaveDir(
                                widget.attachPath,
                              );
                            }
                            log("_permissionReady222 $_permissionReady");
                            // _downloadFile(widget.url);
                          },
                          icon: Icon(
                            Icons.download_sharp,
                            color: Colors.white,
                          ))
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),
          Expanded(
            child: widget.attachType == "img"
                ? Image.network(widget.attachPath)
                : SfPdfViewer.network(
                    widget.attachPath,
                  ),
          ),
        ],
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
    _downloadFile(url);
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

  void _downloadFile(String url) async {
    try {
      /* SharedPreferences preferences = await SharedPreferences.getInstance();
      String? token = preferences.getString(ServiceConstant.token);

      Map<String, String> header = {"Authorization": "Bearer $token"};
*/
      Uri uri = Uri.parse(url);
      String fileName = uri.pathSegments.last; //'invoice.pdf';
      Directory? dir;
      if (Platform.isIOS) {
        if (kDebugMode) {
          print("ios");
        }
        dir = await getApplicationDocumentsDirectory();
      } else {
        dir = Directory(_localPath);
        log("dirddd ${dir.path}");
        /*var status = await Permission.storage.status;
        if (status != PermissionStatus.granted) {
          status = await Permission.storage.request();
        }
        if (status.isGranted) {
          const downloadsFolderPath = '/storage/emulated/0/Download/';
          dir = Directory(downloadsFolderPath);
        }*/
      }
      String path = dir.path;

      final response = await http.get(uri);
      log("PATH::: $path");
      final filePath = '${dir.path}/$fileName';
      log("PATH::: $filePath");

      File file = File(filePath);
      await file.writeAsBytes(response.bodyBytes);
      bool fileExists = await File(filePath).exists();
      print('File saved: $fileExists');
      // if (fileExists) {
      const snackBar = SnackBar(content: Text('File downloaded successfully!'));
      ScaffoldMessenger.of(context).showSnackBar(snackBar);

      OpenFile.open(filePath);

      await FlutterDownloader.loadTasks();

      // String path = dir!.path;
      //
      // log("path attach file  $path");
      //
      // final response = await http.get(uri);
      // final filePath = '${dir.path}$fileName';
      // log("filepath name ${filePath}");
      // File file = File(filePath);
      // await file.writeAsBytes(response.bodyBytes);
      //
      // await FlutterDownloader.loadTasks();

      if (Platform.isIOS) {
        // Check if the file exists in the documents directory
        String filePath = '${dir.path}/$fileName';
        bool fileExists = await File(filePath).exists();
        if (fileExists) {
          const snackBar =
          SnackBar(content: Text('File downloaded successfully!'));
          ScaffoldMessenger.of(context).showSnackBar(snackBar);

          OpenFile.open(filePath);
        } else {
          const snackBar = SnackBar(content: Text('Please try again'));
          ScaffoldMessenger.of(context).showSnackBar(snackBar);
        }
      } else {
        String filePath = '${dir.path}/$fileName';
        bool fileExists = await File(filePath).exists();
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
    } catch (e, stackTrace) {
      print('Error downloading file: $e');
      print('Stack trace: $stackTrace');
    }
  }
}
