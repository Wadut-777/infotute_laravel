// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/provider/teacher/leave/teacherLeaveProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../../constant/service_constant.dart';
import '../../../../../provider/Student/studentAttendanceProvider.dart';

class LeaveRequestScreen extends StatefulWidget {
  LeaveRequestScreen({Key? key, required this.leaveType, required this.leaveId})
      : super(key: key);
  String leaveType;
  String leaveId;

  @override
  State<LeaveRequestScreen> createState() => _LeaveRequestScreenState();
}

class _LeaveRequestScreenState extends State<LeaveRequestScreen> {
  late FToast fToast;
  DateTime? selectedFromDate;
  DateTime? selectedTillDate;
  TextEditingController reasonController = TextEditingController();
  TextEditingController fromController = TextEditingController();
  TextEditingController tillController = TextEditingController();
  bool halfDay = false;
  File? file;
  String? fileName;
  String filePath = '';
  String? userType;
  @override
  initState() {
    super.initState();
    fToast = FToast();
    fToast.init(context);
    getUser();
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

  @override
  Widget build(BuildContext context) {
    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Container(
        height: MediaQuery.of(context).size.height * 1 / 1.4,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
          color: Colors.white,
        ),
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if(userType == "teacher" || userType == "staff") ...[
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text("Leave Type"),
                      IconButton(
                        padding: EdgeInsets.zero,
                        onPressed: () {
                          Navigator.of(context).pop(true);
                        },
                        icon: const Icon(
                          Icons.close,
                        ),
                      ),
                    ],
                  ),
                  Text(
                    widget.leaveType,
                    style: const TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.grey),
                  ),
                  const SizedBox(
                    height: 10,
                  ),
                ],
                const Text("Reason"),
                TextFormField(
                  controller: reasonController,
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
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      mainAxisSize: MainAxisSize.min,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text("Date From"),
                        SizedBox(
                          width: 120,
                          child: TextFormField(
                            controller: fromController,
                            readOnly: true,
                            decoration: InputDecoration(
                              fillColor: ColorConstant.textbg,
                              filled: true,
                              enabledBorder: const OutlineInputBorder(
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                borderSide: BorderSide(color: Colors.white),
                              ),
                              focusedBorder: const OutlineInputBorder(
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                borderSide: BorderSide(color: Colors.white),
                              ),
                              hintText: "YYYY-MM-DD",
                              hintStyle: TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w500,
                                  color: Theme.of(context).primaryColor),
                            ),
                            onTap: () {
                              showDatePicker(
                                context: context,
                                initialDate: selectedFromDate ?? DateTime.now(),
                                firstDate: DateTime(1900),
                                lastDate: DateTime(2030),
                              ).then((DateTime? value) {
                                if (value != null) {
                                  // Update the selectedDate and the text field value
                                  setState(() {
                                    selectedFromDate = value;
                                    fromController.text =
                                        DateFormat('yyyy-MM-dd').format(value);
                                  });
                                }
                              });
                            },
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(width: 10),
                    Column(
                      mainAxisSize: MainAxisSize.min,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text("Date Till"),
                        SizedBox(
                          width: 120,
                          child: TextFormField(
                            controller: tillController,
                            readOnly: true,
                            decoration: InputDecoration(
                              fillColor: ColorConstant.textbg,
                              filled: true,
                              enabledBorder: const OutlineInputBorder(
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                borderSide: BorderSide(color: Colors.white),
                              ),
                              focusedBorder: const OutlineInputBorder(
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                borderSide: BorderSide(color: Colors.white),
                              ),
                              hintText: "YYYY-MM-DD",
                              hintStyle: TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w500,
                                  color: Theme.of(context).primaryColor),
                            ),
                            onTap: () {
                              showDatePicker(
                                context: context,
                                initialDate: selectedTillDate ?? DateTime.now(),
                                firstDate: DateTime(1900),
                                lastDate: DateTime(2030),
                              ).then((DateTime? value) {
                                if (value != null) {
                                  // Update the selectedDate and the text field value
                                  setState(() {
                                    selectedTillDate = value;
                                    tillController.text =
                                        DateFormat('yyyy-MM-dd').format(value);
                                  });
                                }
                              });
                            },
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                CheckboxListTile(
                  value: halfDay,
                  controlAffinity: ListTileControlAffinity.leading,
                  title: const Text("Half Day"),
                  onChanged: (value) {
                    setState(() {
                      halfDay = value!;
                    });
                  },
                ),
                const SizedBox(
                  height: 15,
                ),
                ElevatedButton(
                  onPressed: () {
                    _pickImageDialog(context);
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor:
                        Theme.of(context).primaryColor.withOpacity(0.5),
                    minimumSize: const Size(double.infinity, 50),
                  ),
                  child: const Text(
                    "CHOOSE ATTACHMENT FILE",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        color: Colors.white,
                        fontSize: 16),
                  ),
                ),
                const SizedBox(height: 10),
                fileName != null && fileName!.isNotEmpty
                    ? Row(
                        children: [
                          Expanded(child: AutoSizeText(fileName.toString())),
                          GestureDetector(
                            onTap: () {
                              setState(() {
                                filePath.isEmpty;
                                filePath = '';
                                fileName = '';
                                file!.path.isEmpty;
                              });
                            },
                            child: Icon(Icons.cancel_outlined),
                          ),
                        ],
                      )
                    : Container(),
                const SizedBox(
                  height: 20,
                ),
                Center(
                  child: ElevatedButton(
                    onPressed: () {
                      log("LLL ${widget.leaveId}");
                      loading = true;


                      if (reasonController.text.toString().isNotEmpty &&
                          fromController.text.toString().isNotEmpty &&
                          tillController.text.toString().isNotEmpty) {
                        if(userType == "parent" || userType == "student") {
                          Map requestBody = {
                            "date_from": fromController.text.toString(),
                            "date_till": tillController.text.toString(),
                            "halfday": halfDay ? "1" : "0",
                            "reason": reasonController.text.toString(),
                            "attachment": file
                          };
                          print("request data >>${requestBody}");
                          context.read<StudentAttendanceProvider>().leaveRequest(
                              widget.leaveId, requestBody, fToast, context);
                        }else{
                          Map requestBody = {
                            "date_from": fromController.text.toString(),
                            "date_till": tillController.text.toString(),
                            "halfday": halfDay ? "1" : "0",
                            "l_m": widget.leaveId,
                            "reason": reasonController.text.toString(),
                            "attachment": file
                          };
                          context
                              .read<TeacherLeaveProvider>()
                              .leaveRequest(requestBody, fToast, context);

                        }
                        refresh = true;
                        loading = false;

                        setState(() {});
                      } else {
                        ToastUtils.showToast(
                            "Please Fill all detail",
                            fToast);
                      }
                    },
                    style: ElevatedButton.styleFrom(
                        backgroundColor: ColorConstant.btnColor,
                        minimumSize: const Size(double.infinity, 50),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        )),
                    child: const Text(
                      "Request Leave",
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

  void getUser() async{
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    bool? getCode = sharedPreferences.getBool(ServiceConstant.getCode);
    setState(() {
      userType = sharedPreferences.getString(ServiceConstant.userType);
    });
  }
}
