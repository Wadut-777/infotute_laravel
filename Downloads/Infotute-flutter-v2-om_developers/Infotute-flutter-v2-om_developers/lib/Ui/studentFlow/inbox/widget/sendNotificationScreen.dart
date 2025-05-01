// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/widget/StudentScreen.dart';

import 'package:infotute_app/constant/button/AttendanceBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkClassesResponse.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkAttendanceResponse.dart';
import 'package:infotute_app/provider/teacher/markAttendance/TeacherMarkAttendanceProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../../../constant/service_constant.dart';
import '../../../../models/Teacher/TeacherResponse.dart';
import '../../../../models/Teacher/lms/student/StudentSubjectResponse.dart';
import '../../../../provider/staff/Academic/staffAcademicProvider.dart';
import '../../../../provider/teacher/lms/student/TeacherLmsStudentProvider.dart';
import '../../../../provider/teacher/teacherProvider.dart';
import '../../../teachers flow/gridScreen/lms/student/sendNotification/sendNotification.dart';

class InboxDetailsScreen extends StatefulWidget {
  InboxDetailsScreen({Key? key}) : super(key: key);
  // String image;
  // String name;

  @override
  State<InboxDetailsScreen> createState() => _InboxDetailsScreenState();
}

class _InboxDetailsScreenState extends State<InboxDetailsScreen> {
  TeacherMarkAttendanceProvider provider = TeacherMarkAttendanceProvider();
  late FToast fToast;
  List<Classes> dropdownClass = [];
  Classes? selectedClass;
  Sections? selectedSession;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  String selectedButton = 'unassigned';
  List<Map<String, dynamic>> dataList = [];
  late String selectedRadio;
  MarkAttendanceResponse? markAttendanceResponse;
  bool isLoading = false;
  Details teacherDetails = Details();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetTeacherInfo().then((value) {
      teacherDetails = value!.teacher!.details!;
      fetchClasses();
    });
    // fetchInitialData();

    selectedRadio = "";
    super.initState();
  }

  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  void fetchClasses() async {
    MarkClassesResponse? response =
        await provider.getMarkClasses(fToast, context);

    // Check if categories are available
    if (response != null) {
      dropdownClass = response.classes!;
      setState(() {});
    }
  }

  Future<StudentSubjectResponse?> fetchStudentData() async {
    StudentSubjectResponse? studentSubjectResponse = await context
        .read<StaffAcademicProvider>()
        .getAcademicStudent(selectedSession!.id.toString(), fToast, context);
    return studentSubjectResponse;
  }

  @override
  void didChangeDependencies() {
    log('InboxDetailsScreen didChangeDependencies');
    log('Ref $refresh');

    // OK
    super.didChangeDependencies();
  }

  // Future<MarkAttendanceResponse?> fetchAttendanceInfo() async {
  //   MarkAttendanceResponse? response = await context
  //       .read<TeacherMarkAttendanceProvider>()
  //       .getMarkAttendance(
  //           selectedSession!.id.toString(), finalDate, fToast, context);
  //   return response;
  // }

  setSelectedRadio(String val) {
    setState(() {
      selectedRadio = val;
    });
  }

  @override
  Widget build(BuildContext context) {
    final studentProvider = context.watch<TeacherLmsStudentProvider>();

    final provider = context.watch<TeacherMarkAttendanceProvider>();

    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ),
        elevation: 0,
        actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => NotificationScreen(
                            isShow: true,
                          )));
            },
            icon: const Icon(
              Icons.notifications_none_outlined,
              color: Colors.white,
              size: 30,
            ),
          ),
          const SizedBox(
            width: 10,
          ),
        ],
      ),
      body: Column(
        children: [
          Container(
            height: 180,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                image: AssetImage(
                  ImageConstant.studentBg,
                ),
                fit: BoxFit.cover,
              ),
            ),
            child: Padding(
              padding: const EdgeInsets.fromLTRB(15, 0, 0, 10),
              child: Column(
                children: [
                  Row(
                    children: [
                      Container(
                        height: 70,
                        width: 70,
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(35),
                          // color: Colors.grey,
                          border: Border.all(color: Colors.white, width: 2),
                          /* image: widget.image != null &&
                                widget.image.isNotEmpty
                            ? DecorationImage(
                                image: NetworkImage(widget.image),
                                fit: BoxFit.cover)
                            : */
                          image: teacherDetails.teacherPhoto != null &&
                              teacherDetails.teacherPhoto
                                  .toString()
                                  .isNotEmpty
                              ? DecorationImage(
                              image: NetworkImage(teacherDetails
                                  .teacherPhoto
                                  .toString()),
                              fit: BoxFit.cover)
                              : DecorationImage(
                              image: AssetImage(ImageConstant.teacher),
                              fit: BoxFit.cover,
                              alignment: Alignment.centerLeft),
                        ),
                      ),
                      const SizedBox(
                        width: 10,
                      ),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            "Hello",
                            style: TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.white),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          Text(
                            "${teacherDetails.teacherFirstName.toString()} ${teacherDetails.teacherLastName.toString()}",
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.white),
                          ),
                        ],
                      ),
                    ],
                  ),
                  const SizedBox(
                    height: 15,
                  ),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      Container(
                        width: 160,
                        height: 40,
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(10),
                        ),
                        padding: const EdgeInsets.symmetric(horizontal: 10),
                        child: DropdownButton<Classes>(
                            underline: Container(),
                            isExpanded: true,
                            value: selectedClass,
                            hint: Center(
                                child: Text(
                              selectedClass != null
                                  ? selectedClass!.className.toString()
                                  : 'Class',
                              style: const TextStyle(color: Color(0xffF2AE2C)),
                            )),
                            style: const TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.w400,
                                color: Color(0xffF2AE2C)),
                            items: dropdownClass.map((Classes classes) {
                              return DropdownMenuItem<Classes>(
                                value: classes,
                                child: Text(classes.className.toString()),
                              );
                            }).toList(),
                            onChanged: (Classes? newValue) {
                              if (newValue != null) {
                                selectedClass = newValue;
                                selectedSession = null;
                                setState(() {});
                              }
                            }),
                      ),
                      const SizedBox(width: 15),
                      Container(
                        width: 130,
                        height: 40,
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(10),
                        ),
                        padding: const EdgeInsets.symmetric(horizontal: 10),
                        child: IgnorePointer(
                          ignoring: selectedClass == null,
                          child: DropdownButton<Sections>(
                              underline: Container(),
                              isExpanded: true,
                              value: selectedSession,
                              hint: const Center(
                                  child: Text(
                                'Section',
                                style: TextStyle(color: Color(0xffF2AE2C)),
                              )),
                              style: const TextStyle(
                                  fontSize: 14,
                                  fontWeight: FontWeight.w400,
                                  color: Color(0xffF2AE2C)),
                              items: selectedClass?.sections
                                      ?.map((Sections section) {
                                    return DropdownMenuItem<Sections>(
                                      value: section,
                                      child: Text(section.code.toString()),
                                    );
                                  }).toList() ??
                                  [],
                              onChanged: (Sections? newValue) {
                                setState(() {
                                  selectedSession = newValue;
                                  // context.read<TeacherMarkAttendanceProvider>().getMarkAttendance(selectedSession!.id.toString(),finalDate,fToast,context);
                                  isLoading = true;
                                  print("isLoading??${isLoading}");
                                  fetchStudentData().then((response) {
                                    if (response != null &&
                                        response.toString().isNotEmpty) {
                                      setState(() {
                                        dataList = response.studentList!
                                                .map((item) => item.toJson())
                                                .toList() ??
                                            [];
                                        log("InboxDetailsScreen <><> ${dataList}");
                                        isLoading = false;
                                        print("IsLOADING>>${isLoading}");
                                        // staffAttendanceFullDetailsResponse =
                                        //     response;
                                      });
                                    }
                                  });
                                });
                              }),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
          isLoading != true
              ? selectedClass != null && selectedSession != null
                  ? Expanded(
                      child: FutureBuilder(
                        future: context
                            .read<StaffAcademicProvider>()
                            .getAcademicStudent(selectedSession!.id.toString(),
                                fToast, context),
                        builder: (context, snapshot) {
                          // log("aaaaa ${snapshot.data!.studentList![0].studentName}");
                          if (snapshot.hasError) {
                            log("Error.....");
                            return Center(
                              child: CustomLoader(),
                            );
                          } else if (snapshot.hasData) {
                            return Column(
                              children: [
                                Align(
                                  alignment: Alignment.centerRight,
                                  child: ElevatedButton(
                                    onPressed: () async {
                                      await showDialog(
                                        context: context,
                                        builder: (BuildContext context) {
                                          return SendNotificationScreen(
                                            isAll: true,
                                            studentId: dataList
                                                .map((student) =>
                                                    student['student_unique_id']
                                                        .toString())
                                                .toList(),
                                            sectionId: selectedSession!.id,
                                          );
                                        },
                                      );
                                    },
                                    style: ElevatedButton.styleFrom(
                                        backgroundColor: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(15)),
                                        padding: EdgeInsets.symmetric(
                                            horizontal: 12, vertical: 6)),
                                    child: Text(
                                      "Send To All",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w500,
                                          fontSize: 18,
                                          color:
                                              Theme.of(context).primaryColor),
                                    ),
                                  ),
                                ),
                                Expanded(
                                  child: ListView.separated(
                                    shrinkWrap: true,
                                    itemCount:
                                        snapshot.data!.studentList!.length,
                                    itemBuilder: (context, index) {
                                      final studentData =
                                          snapshot.data!.studentList![index];

                                      // log("${snapshot.data.studentList}");
                                      return Card(
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(10),
                                        ),
                                        child: Padding(
                                          padding: const EdgeInsets.fromLTRB(
                                              15, 16, 10, 5),
                                          child: Row(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Container(
                                                height: 60,
                                                width: 60,
                                                decoration: BoxDecoration(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            30),
                                                    image: studentData.studentImage !=
                                                                null &&
                                                            studentData.studentImage
                                                                .toString()
                                                                .isNotEmpty
                                                        ? DecorationImage(
                                                            image: NetworkImage(
                                                                studentData
                                                                    .studentImage
                                                                    .toString()),
                                                            fit: BoxFit.cover)
                                                        : DecorationImage(
                                                            image: AssetImage(
                                                                ImageConstant
                                                                    .student),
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
                                                      studentData.studentName
                                                          .toString(),
                                                      style: TextStyle(
                                                          fontSize: 18,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.black),
                                                    ),
                                                    InkWell(
                                                      onTap: () {
                                                        _makingPhoneCall(
                                                            studentData
                                                                .studentPhone
                                                                .toString());
                                                      },
                                                      child: Padding(
                                                        padding: const EdgeInsets.only(top: 8.0),
                                                        child: Row(
                                                          crossAxisAlignment:
                                                              CrossAxisAlignment
                                                                  .center,
                                                          mainAxisAlignment:
                                                              MainAxisAlignment
                                                                  .start,
                                                          children: [
                                                            Image.asset(
                                                              ImageConstant.phone,
                                                              fit: BoxFit.cover,
                                                              height: 15,
                                                            ),
                                                            Text(
                                                              studentData
                                                                  .studentPhone
                                                                  .toString(),
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  fontSize: 12,
                                                                  color: Colors
                                                                      .black54),
                                                            )
                                                          ],
                                                        ),
                                                      ),
                                                    ),
                                                    Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment.end,
                                                      children: [
                                                        InkWell(
                                                            onTap:
                                                                () async {
                                                              await showDialog(
                                                                context:
                                                                    context,
                                                                builder:
                                                                    (BuildContext
                                                                        context) {
                                                                  return SendNotificationScreen(
                                                                    isAll:
                                                                        false,
                                                                    sectionId:
                                                                        studentData
                                                                            .studentUniqueId,
                                                                  );
                                                                },
                                                              );
                                                            },
                                                            child: Text(
                                                              "Send Notification",
                                                              style: TextStyle(
                                                                color: Theme.of(
                                                                        context)
                                                                    .primaryColor,
                                                                fontSize: 13,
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
                                    separatorBuilder:
                                        (BuildContext context, int index) {
                                      return SizedBox(
                                        height: 10,
                                      );
                                    },
                                  ),
                                ),
                              ],
                            );
                          } else {
                            log("EEEE0E");
                            return CustomLoader();
                          }
                        },
                      ),
                    )
                  : Expanded(
                      child: SizedBox(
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
                      ),
                    )
              : Center(child: CustomLoader()),
        ],
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (status == "unassigned") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList =
          listData.where((item) => item['status_name'] == status).toList();
    }

    setState(() {});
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

class RadioDialog extends StatefulWidget {
  final String selectedRadio;
  final ValueChanged<String> onRadioSelected;
  String? id;
  List<String>? studentId;
  bool isAll;
  String finalDate;
  String section_id;
  MarkAttendanceResponse markAttendanceResponse;

  RadioDialog(
      {required this.selectedRadio,
      required this.onRadioSelected,
      required this.section_id,
      this.id,
      required this.finalDate,
      required this.markAttendanceResponse,
      this.studentId,
      required this.isAll});

  @override
  _RadioDialogState createState() => _RadioDialogState();
}

class _RadioDialogState extends State<RadioDialog> {
  late String selectedRadio;
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();

    selectedRadio = widget.selectedRadio; // Initialize with the selected value
  }

  @override
  Widget build(BuildContext context) {
    return Dialog(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
      child: StatefulBuilder(
        builder: (BuildContext context, StateSetter setState) {
          final filteredList = widget.markAttendanceResponse.attendanceStatus!
              .where((status) => status.name != "unassigned")
              .toList();
          return Padding(
            padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 15),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text(
                  "Mark Attendance",
                  style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w600,
                      color: Colors.black),
                ),
                const SizedBox(
                  height: 20,
                ),
                ListView.builder(
                  shrinkWrap: true,
                  itemCount: filteredList.length,
                  itemBuilder: (BuildContext context, int index) {
                    final status = filteredList[index];

                    return RadioListTile<String>(
                      title: Text(status.name.toString()),
                      value: status.id.toString(),
                      groupValue: selectedRadio,
                      onChanged: (String? value) {
                        setState(() {
                          selectedRadio = value!;
                        });
                      },
                    );
                  },
                ),
                const SizedBox(
                  height: 25,
                ),
                InkWell(
                  onTap: () {
                    // print("studentId>>${jsonEncode((widget.studentId.toString()))}");
                    if (selectedRadio.toString().isNotEmpty &&
                        selectedRadio != null) {
                      /* String uniq_id = widget.isAll
                          ? jsonEncode(widget.studentId)
                          : jsonEncode(widget.id);*/

                      Map requestBody = {
                        "attendance_status_id": selectedRadio.toString(),
                        "unique_id": widget.isAll
                            ? widget.studentId.toString()
                            : widget.id, // uniq_id,
                      };

                      log("requestBody of radio >>${requestBody.toString()}");

                      context
                          .read<TeacherMarkAttendanceProvider>()
                          .markAttendance(widget.section_id, widget.finalDate,
                              requestBody, fToast, context);
                      refresh = true;
                      setState(() {});
                    }
                  },
                  child: Container(
                    height: 50,
                    decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(25),
                        color: ColorConstant.btnColor),
                    child: const Center(
                        child: Text(
                      "Assign",
                      style: TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 18,
                          color: Colors.black),
                    )),
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}
