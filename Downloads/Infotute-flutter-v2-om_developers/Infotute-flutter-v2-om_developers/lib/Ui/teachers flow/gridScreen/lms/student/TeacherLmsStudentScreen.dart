// ignore_for_file: prefer_const_constructors

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/student/sendNotification/sendNotification.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/provider/teacher/lms/student/TeacherLmsStudentProvider.dart';
import 'package:provider/provider.dart';
import 'package:url_launcher/url_launcher.dart';

class TeacherLmsStudentScreen extends StatefulWidget {
  TeacherLmsStudentScreen(
      {Key? key, required this.section_id, required this.subject_id})
      : super(key: key);
  String section_id;
  String subject_id;

  @override
  State<TeacherLmsStudentScreen> createState() =>
      _TeacherLmsStudentScreenState();
}

class _TeacherLmsStudentScreenState extends State<TeacherLmsStudentScreen> {
  late FToast fToast;
  List dataList = [];

  @override
  initState() {
    fToast = FToast();
    fToast.init(context);
    fetchStudentData().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          dataList =
              response.studentList!.map((item) => item.toJson()).toList() ?? [];
          log("TEAVCC $dataList");
          // isLoading = false;
          // print("IsLOADING>>${isLoading}");
          // staffAttendanceFullDetailsResponse =
          //     response;
        });
      }
    });
    super.initState();
  }

  Future<StudentSubjectResponse?> fetchStudentData() async {
    StudentSubjectResponse? studentSubjectResponse = await context
        .read<TeacherLmsStudentProvider>()
        .getLmsStudent(widget.section_id, widget.subject_id, fToast, context);
    return studentSubjectResponse;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherLmsStudentProvider>();

    return provider.studentSubjectResponse != null &&
            provider.studentSubjectResponse.toString().isNotEmpty
        ? provider.studentSubjectResponse!.studentList != null &&
                provider.studentSubjectResponse!.studentList!.isNotEmpty
            ? Column(
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.end,
                    children: [
                      ElevatedButton(
                        onPressed: () async {
                          await showDialog(
                            context: context,
                            builder: (BuildContext context) {
                              return SendNotificationScreen(
                                isAll: true,
                                studentId: dataList
                                    .map((student) =>
                                        student['student_unique_id'].toString())
                                    .toList(),
                                sectionId: widget.section_id,
                              );
                            },
                          );
                        },
                        style: ElevatedButton.styleFrom(
                            backgroundColor: ColorConstant.cardbg,
                            shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15)),
                            padding: EdgeInsets.symmetric(
                                horizontal: 12, vertical: 6)),
                        child: Text(
                          "Send To All",
                          style: TextStyle(
                              fontWeight: FontWeight.w500,
                              fontSize: 18,
                              color: Theme.of(context).primaryColor),
                        ),
                      ),
                    ],
                  ),
                  Expanded(
                    child: ListView.separated(
                      shrinkWrap: true,
                      itemCount:
                          provider.studentSubjectResponse!.studentList!.length,
                      itemBuilder: (context, index) {
                        final studentData = provider
                            .studentSubjectResponse!.studentList![index];

                        return Card(
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: Padding(
                            padding: const EdgeInsets.fromLTRB(15, 16, 10, 5),
                            child: Row(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Container(
                                  height: 40,
                                  width: 40,
                                  decoration: BoxDecoration(
                                      borderRadius: BorderRadius.circular(30),
                                      image: studentData.studentImage != null &&
                                              studentData.studentImage
                                                  .toString()
                                                  .isNotEmpty
                                          ? DecorationImage(
                                              image: NetworkImage(studentData
                                                  .studentImage
                                                  .toString()),
                                              fit: BoxFit.cover)
                                          : DecorationImage(
                                              image: AssetImage(
                                                  ImageConstant.student),
                                              fit: BoxFit.cover)),
                                ),
                                SizedBox(
                                  width: 5,
                                ),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        studentData.studentName.toString(),
                                        style: TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                      TextButton(
                                        onPressed: () {
                                          _makingPhoneCall(studentData
                                              .studentPhone
                                              .toString());
                                        },
                                        child: Row(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.center,
                                          mainAxisAlignment:
                                              MainAxisAlignment.start,
                                          children: [
                                            Image.asset(
                                              ImageConstant.phone,
                                              fit: BoxFit.cover,
                                              height: 15,
                                            ),
                                            Text(
                                              studentData.studentPhone
                                                  .toString(),
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 12,
                                                  color: Colors.black54),
                                            )
                                          ],
                                        ),
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.end,
                                        children: [
                                          TextButton(
                                              onPressed: () async {
                                                await showDialog(
                                                  context: context,
                                                  builder:
                                                      (BuildContext context) {
                                                    return SendNotificationScreen(
                                                      isAll: false,
                                                      sectionId: studentData
                                                          .studentUniqueId,
                                                      // studentId: dataList
                                                      //     .map((student) =>
                                                      //     student['student_unique_id']
                                                      //         .toString())
                                                      //     .toList(),
                                                    );
                                                  },
                                                );
                                              },
                                              child: Text(
                                                "Send Notification",
                                                style: TextStyle(
                                                  color: Theme.of(context)
                                                      .primaryColor,
                                                  fontSize: 10,
                                                ),
                                              ))
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                      separatorBuilder: (BuildContext context, int index) {
                        return SizedBox(
                          height: 10,
                        );
                      },
                    ),
                  ),
                ],
              )
            : SizedBox(
                height: double.infinity,
                width: double.infinity,
                child: Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    crossAxisAlignment: CrossAxisAlignment.center,
                    children: [
                      Image.asset(
                        ImageConstant.no_content,
                        height: 150,
                      ),
                      const Text(
                        "No Student Available",
                        style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                    ],
                  ),
                ),
              )
        : Center(
            child: CustomLoader(),
          );
  }

  _makingPhoneCall(String phone) async {
    var url = Uri.parse("tel:$phone");
    if (await canLaunchUrl(url)) {
      await launchUrl(url);
    } else {
      throw 'Could not launch $url';
    }
  }
}
