import 'dart:developer';
import 'dart:io';

import 'package:android_path_provider/android_path_provider.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_downloader/flutter_downloader.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:http/http.dart' as http;
import 'package:open_file_plus/open_file_plus.dart';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:webview_flutter/webview_flutter.dart';

class AttachmentFileScreen extends StatefulWidget {
  final String url;
  bool isShow;

  AttachmentFileScreen({required this.url, required this.isShow});

  @override
  _AttachmentFileScreenState createState() => _AttachmentFileScreenState();
}

class _AttachmentFileScreenState extends State<AttachmentFileScreen> {
  late final WebViewController _controller;
  bool isLoading = true;
  late String _localPath;
  late bool _permissionReady;

  @override
  void initState() {
    _permissionReady = false;

    /*late final PlatformWebViewControllerCreationParams params;
    if (WebViewPlatform.instance is WebKitWebViewPlatform) {
      params = WebKitWebViewControllerCreationParams(
        allowsInlineMediaPlayback: true,
        mediaTypesRequiringUserAction: const <PlaybackMediaTypes>{},
      );
    } else {
      params = const PlatformWebViewControllerCreationParams();
    }

    final WebViewController controller =
    WebViewController.fromPlatformCreationParams(params);
//ios
    controller..setJavaScriptMode(JavaScriptMode.unrestricted)..setNavigationDelegate(NavigationDelegate(
      onProgress: (int progress) {
        debugPrint('WebView is loading (progress : $progress%)');
      },
      onPageStarted: (String url) {
        debugPrint('Page started loading: $url');
        setState(() {
          isLoading = true; // Start loading, show the loader
        });
        // CircularProgressIndicator();

      },
      onPageFinished: (String url) {
        setState(() {
          isLoading = false; // Finished loading, hide the loader
        });
        debugPrint('Page finished loading: $url');
      },
      onWebResourceError: (WebResourceError error) {
        debugPrint('''
Page resource error:
  code: ${error.errorCode}
  description: ${error.description}
  errorType: ${error.errorType}
  isForMainFrame: ${error.isForMainFrame}
          ''');
      },
    ))..loadRequest(Uri.parse(widget.url));
//Android
    if (controller.platform is AndroidWebViewController) {
      AndroidWebViewController.enableDebugging(true);
      (controller.platform as AndroidWebViewController)
          .setMediaPlaybackRequiresUserGesture(false);
    }
    _controller = controller;
*/
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      /*appBar: AppBar(
        title: Text('Attachment'),
      ),*/
      body: Padding(
        padding:
            EdgeInsets.symmetric(vertical: statusBarHeight, horizontal: 10),
        child: Column(
          children: [
            Row(
              // mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                IconButton(
                    onPressed: () {
                      Navigator.of(context).pop(true);
                    },
                    padding: EdgeInsets.zero,
                    icon: Platform.isAndroid
                        ? Icon(
                            Icons.arrow_back,
                            size: 25,
                            color: Theme.of(context).primaryColor,
                          )
                        : Icon(
                            Icons.arrow_back_ios_new,
                            size: 25,
                            color: Theme.of(context).primaryColor,
                          )),
                const SizedBox(
                  width: 30,
                ),
                Text(
                  widget.isShow ? "Attachment" : "",
                  style: TextStyle(
                      fontWeight: FontWeight.w500,
                      fontSize: 20,
                      color: Theme.of(context).primaryColor),
                ),
                const Spacer(),
                IconButton(
                    onPressed: () async {
                      print("onpressed");
                      _permissionReady = await _checkPermission();
                      log("_permissionReady $_permissionReady");
                      if (_permissionReady) {
                        await _prepareSaveDir(
                          widget.url,
                        );
                      }
                      log("_permissionReady222 $_permissionReady");
                      // _downloadFile(widget.url);
                    },
                    icon: Icon(
                      Icons.download_sharp,
                      color: Theme.of(context).primaryColor,
                    ))
              ],
            ),
            const SizedBox(
              height: 10,
            ),
            Expanded(
                child: Stack(
              children: [
                WebView(
                  initialUrl: widget.url,
                  javascriptMode: JavascriptMode.unrestricted,
                  onPageStarted: (value) {
                    setState(() {
                      isLoading = true; // Start loading, show the loader
                    });
                  },
                  onPageFinished: (value) {
                    setState(() {
                      isLoading = false; // Finished loading, hide the loader
                    });
                  },
                ),
                if (isLoading) // Show loader if isLoading is true
                  Center(
                    child: CustomLoader(),
                  ),
              ],
            ))
            /* Expanded(child: Stack(children:[
              WebViewWidget(controller: _controller),
              if (isLoading) // Show loader if isLoading is true
                Center(
                  child: CircularProgressIndicator(),
                ),
              ],

            ),
      ),*/
          ],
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
