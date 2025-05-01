// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:dio/dio.dart';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/provider/teacher/lms/student/TeacherLmsStudentProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../../../constant/data/teacherRepository.dart';
import '../../../../../../constant/route/customRoute.dart';
import '../../../../../../constant/service_constant.dart';
import '../../../../../../constant/toast.dart';
import '../../../../../../models/permissionCheck/PermissionCheckResponse.dart';
import '../../../../../login/loginScreen.dart';

class SendNotificationScreen extends StatefulWidget {
  SendNotificationScreen(
      {Key? key, required this.isAll, this.studentId, this.sectionId})
      : super(key: key);
  bool isAll;
  List<String>? studentId;
  String? sectionId;

  @override
  State<SendNotificationScreen> createState() => _SendNotificationScreenState();
}

class _SendNotificationScreenState extends State<SendNotificationScreen> {
  TextEditingController subjectController = TextEditingController();
  TextEditingController messageController = TextEditingController();
  TeacherRepository teacherRepository = TeacherRepository();

  PermissionCheckResponse? _permissionCheckResponse;
  late FToast fToast;

  bool mail = false;
  bool sms = false;
  bool push = false;
  bool isEmailShow = false;
  bool isSmsShow = false;
  bool isPushShow = false;
  File? file;

  String? fileName;
  String filePath = '';
  String? userType;
  bool isLoadingCreate = false;

  @override
  void initState() {
    log("All Studetns ${widget.studentId}");
    log("Particular Studetns ${widget.sectionId}");

    fToast = FToast();
    fToast.init(context);
    super.initState();
    getUserAndCheckPermission();
    // selectedRadio = widget.selectedRadio; // Initialize with the selected value
  }

  selectFile() async {
    final result = await FilePicker.platform.pickFiles();
    if (result != null) {
      setState(() {
        filePath = result.files.single.path!;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
    }
  }

  Future<void> _pickImageDialog(BuildContext context) async {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: Text("Choose Image Source"),
          content: SingleChildScrollView(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: <Widget>[
                GestureDetector(
                  child: Column(
                    children: [
                      Icon(
                        Icons.photo,
                        size: 30,
                      ),
                      Text("Gallery"),
                    ],
                  ),
                  onTap: () async {
                    await _pickImage(ImageSource.gallery);
                    Navigator.of(context).pop();
                  },
                ),
                SizedBox(height: 10),
                GestureDetector(
                  child: Column(
                    children: [
                      Icon(
                        Icons.camera_alt_outlined,
                        size: 30,
                      ),
                      Text("Camera"),
                    ],
                  ),
                  onTap: () async {
                    await _pickImage(ImageSource.camera);
                    Navigator.of(context).pop();
                  },
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Future<void> _pickImage(ImageSource source) async {
    final ImagePicker _picker = ImagePicker();
    final XFile? image = await _picker.pickImage(source: source);
    if (image != null) {
      setState(() {
        filePath = image.path;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
      imageLoad = true;
      setState(() {});
    }
  }

  getUserAndCheckPermission() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    setState(() {
      userType = sharedPreferences.getString(ServiceConstant.userType);
    });

    if (userType != "teacher") {
      await checkPermission("sms-send-$userType", "sms").then((value) async{
        await checkPermission("email-send-$userType", "email").then((value) async {
          await checkPermission("push-send-$userType", "push").then((value) {
            if(!isSmsShow && !isEmailShow && !isPushShow){
              ToastUtils.showToast("Unauthorised access", fToast);
              Navigator.pop(context);
            }
          });
        });
      });
    } else {
      await checkPermission("sms-send", "sms").then((value) async {
        await checkPermission("email-send", "email").then((value) async{
          await checkPermission("push-send", "push").then((value) {
            if(!isSmsShow && !isEmailShow && !isPushShow){
              ToastUtils.showToast("Unauthorised access", fToast);
              Navigator.pop(context);
            }
          });
        });
      });
    }
  }

  Future<PermissionCheckResponse?> checkPermission(
      String permission, String type) async {
    Map result = await teacherRepository.checkPermission(context, permission);

    print("checkPermission result in provider >>>${result.toString()}");

    if (!result['isError']) {
      PermissionCheckResponse response = result['value'];

      if (response != null) {
        _permissionCheckResponse = response;
      }

      if (response.rolePermissionList![0].status == "0") {
        if (type == "sms") {
          isSmsShow = false;
        } else if (type == "email") {
          isEmailShow = false;
        } else if (type == "push") {
          isPushShow = false;
        }
      } else {
        if (type == "sms") {
          isSmsShow = true;
        } else if (type == "email") {
          isEmailShow = true;
        } else if (type == "push") {
          isPushShow = true;
        }
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    setState(() {});
    return _permissionCheckResponse;
  }

  @override
  Widget build(BuildContext context) {
    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Container(
        height: MediaQuery.of(context).size.height * 1 / 1.9,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
          color: Colors.white,
        ),
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text("Subject"),
                TextFormField(
                  controller: subjectController,
                  decoration: InputDecoration(
                    fillColor: ColorConstant.textbg,
                    filled: true,
                    enabledBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                    focusedBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                  ),
                  onChanged: (value) {},
                ),
                const SizedBox(
                  height: 10,
                ),
                const Text("Message"),
                TextFormField(
                  controller: messageController,
                  decoration: InputDecoration(
                    fillColor: ColorConstant.textbg,
                    filled: true,
                    enabledBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                    focusedBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                  ),
                  maxLines: 2,
                  onChanged: (value) {},
                ),
                const SizedBox(
                  height: 15,
                ),
                mail
                    ? ElevatedButton(
                        onPressed: () {
                          _pickImageDialog(context);
                        },
                        // ignore: sort_child_properties_last
                        child: Text(
                          "CHOOSE ATTACHMENT FILE",
                          style: TextStyle(fontWeight: FontWeight.w500),
                        ),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Theme.of(context).primaryColor,
                          minimumSize: Size(double.infinity, 40),
                        ),
                      )
                    : Container(),
                fileName.toString().isNotEmpty && fileName != null
                    ? Text(fileName.toString())
                    : Container(),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    // mail
                    if (isEmailShow)
                      Row(
                        children: [
                          Checkbox(
                            value: mail,
                            onChanged: (value) {
                              setState(() {
                                mail = value!;
                              });
                            },
                          ),
                          const Text(
                            "Mail",
                            style: TextStyle(fontSize: 16),
                          ),
                        ],
                      ),
                    // sms
                    if (isSmsShow)
                      Row(
                        children: [
                          Checkbox(
                            value: sms,
                            onChanged: (value) {
                              setState(() {
                                sms = value!;
                              });
                            },
                          ),
                          const Text(
                            "SMS",
                            style: TextStyle(fontSize: 16),
                          ),
                        ],
                      ),
                    // push
                    if (isPushShow)
                      Row(
                        children: [
                          Checkbox(
                            value: push,
                            onChanged: (value) {
                              setState(() {
                                push = value!;
                              });
                            },
                          ),
                          const Text(
                            "Push",
                            style: TextStyle(fontSize: 16),
                          ),
                        ],
                      ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                const SizedBox(
                  height: 20,
                ),
                Center(
                  child: ElevatedButton(
                    onPressed: () {
                      isLoadingCreate = true;
                      if (mail || sms || push) {
                        if (messageController.text.isNotEmpty) {

                          // in mail subject is required
                          if (subjectController.text.isNotEmpty) {
                            if(mail){
                              // make below with formdata
                              Map requestBody = {
                                "type": widget.isAll ? "section" : "individual",
                                "email_to": widget.sectionId, // uniq_id,
                                "message": messageController.text.toString(),
                                "subject": subjectController.text.toString(),
                                "file": file
                              };
                              log("send noti requestBody of radio >>${requestBody.toString()}");

                              context
                                  .read<TeacherLmsStudentProvider>()
                                  .sendEmailNotificationStudent(
                                  requestBody, fToast, context).then((value) => isLoadingCreate = false);
                            }


                          } else {
                            ToastUtils.showToast(
                                "Subject field is required", fToast);
                          }
                          if(sms){
                            // make below with formdata
                            Map requestBody = {
                              "type": widget.isAll ? "section" : "individual",
                              "sms_to": widget.sectionId, // uniq_id,
                              "message": messageController.text.toString(),
                            };
                            log("send noti requestBody of radio >>${requestBody.toString()}");

                            context
                                .read<TeacherLmsStudentProvider>()
                                .sendSmsNotificationStudent(
                                requestBody, fToast, context).then((value) => isLoadingCreate = false);
                          }

                          if(push){
                            Map requestBody = {
                              "type": widget.isAll ? "section" : "individual",
                              "sms_to": widget.sectionId, // uniq_id,
                              "message": messageController.text.toString(),
                            };
                            log("send noti requestBody of radio >>${requestBody.toString()}");

                            context
                                .read<TeacherLmsStudentProvider>()
                                .sendPushNotificationStudent(
                                requestBody, fToast, context).then((value) => isLoadingCreate = false);
                          }

                        } else {
                          ToastUtils.showToast(
                              "Message field is required", fToast);
                        }
                      }
                    },
                    style: ElevatedButton.styleFrom(
                        backgroundColor: (messageController.text.isNotEmpty)
                            ? ColorConstant.btnColor
                            : Color(0xffF6B324).withOpacity(0.6),
                        minimumSize: const Size(double.infinity, 50),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        )),
                    child: isLoadingCreate ? const CircularProgressIndicator(color: Colors.white,): const Text(
                      "Send",
                      style: TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 18,
                          color: Colors.black),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
