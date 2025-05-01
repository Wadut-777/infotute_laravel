// ignore_for_file: prefer_const_constructors, sort_child_properties_last

import 'dart:convert';
import 'dart:developer';
import 'dart:io';
import 'package:badges/badges.dart' as badge;
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/student/academicStudentScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/subject/academicSubjectScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/teacher/academicTeacherScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/adminClasses/AdminClassesResponse.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../constant/service_constant.dart';
import '../../../models/staff/Home/adminDashboardResponse.dart';
import '../../../models/staff/StaffResponse.dart';
import '../../notification/notificationScreen.dart';

class AcademicScreen extends StatefulWidget {
  const AcademicScreen({Key? key}) : super(key: key);

  @override
  State<AcademicScreen> createState() => _AcademicScreenState();
}

class _AcademicScreenState extends State<AcademicScreen> {
  late FToast fToast;
  List<Classes> dropdownClass = [];
  Classes? selectedClass;
  Sections? selectedSession;
  bool subject = false;
  bool student = false;
  bool teacher = false;
  AdminDashboardResponse? staffResponse;
  String status = '';

  @override
  initState() {
    fToast = FToast();
    fToast.init(context);
    fetchClasses();
    fetStaffInfo().then((value) {
      setState(() {
        staffResponse = value;
      });
    });
    super.initState();
  }

  Future<void> fetchClasses() async {
    AdminClassesResponse? response = await context
        .read<TeacherCalendarProvider>()
        .getAdminClasses(context, fToast);
    if (response != null) {
      dropdownClass = response.classes!;
      setState(() {});
    }
  }
  Future<AdminDashboardResponse?> fetStaffInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    AdminDashboardResponse? response = AdminDashboardResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.staff2Info)!));
    return response;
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
            height: statusBarHeight + 150,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              // mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    IconButton(
                        onPressed: () {
                          Navigator.of(context).pop(true);
                        },
                        padding: EdgeInsets.zero,
                        icon: Platform.isAndroid
                            ? const Icon(
                                Icons.arrow_back,
                                size: 25,
                                color: Colors.white,
                              )
                            : const Icon(
                                Icons.arrow_back_ios_new,
                                size: 25,
                                color: Colors.white,
                              )),
                    Spacer(),
                    IconButton(
                      onPressed: () {
                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) =>
                                    NotificationScreen(isShow: true)));
                      },
                      icon: staffResponse != null &&
                          staffResponse!
                              .pushNotificationCount!=
                              "0"
                          ? badge.Badge(
                        // Use the value of push_notification_count from the parentResponse to set the badge count
                        badgeContent: Text(
                          staffResponse!
                              .pushNotificationCount
                              .toString() ??
                              '',
                          style: TextStyle(
                              color: Colors.white,
                              fontSize: 10,
                              fontWeight: FontWeight.w500),
                        ),
                        badgeStyle: badge.BadgeStyle(
                          shape: badge.BadgeShape.circle,
                          badgeColor: Colors.red,
                          // padding: const EdgeInsets.all(5),
                          borderRadius: BorderRadius.circular(4),
                          elevation: 0,
                        ),
                        position:
                        badge.BadgePosition.topEnd(top: -8, end: -8),
                        child: Icon(
                          Icons.notifications_none_outlined,
                          color: Colors.white,
                          size: 30,
                        ),
                      )
                          : const Icon(
                        Icons.notifications_none_outlined,
                        color: Colors.white,
                        size: 30,
                      ),
                    ),
                  ],
                ),
                Spacer(),
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Row(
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
                                setState(() {
                                  className =
                                      selectedClass!.className.toString();
                                });
                              }

                              log("Select Ckass ${selectedClass!.className}");
                            }),
                      ),
                      const SizedBox(
                        width: 15,
                      ),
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
                                  subject = true;
                                  status = 'subject';
                                  context
                                      .read<StaffAcademicProvider>()
                                      .getAcademicSubject(
                                          selectedSession!.id.toString(),
                                          fToast,
                                          context);
                                  setState(() {
                                    sessionName =
                                        selectedSession!.name.toString();
                                  });
                                });
                                log("Select section ${selectedSession!.name}");
                              }),
                        ),
                      ),
                    ],
                  ),
                ),
                SizedBox(
                  height: 10,
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),
          selectedClass != null && selectedSession != null
              ? Expanded(
                  child: Column(
                    children: [
                      Card(
                        color: Colors.white,
                        child: Padding(
                          padding: const EdgeInsets.all(10),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              ElevatedButton(
                                onPressed: () {
                                  setState(() {
                                    subject = true;
                                    student = false;
                                    teacher = false;
                                    status = 'subject';
                                    context
                                        .read<StaffAcademicProvider>()
                                        .getAcademicSubject(
                                            selectedSession!.id.toString(),
                                            fToast,
                                            context);
                                  });
                                },
                                child: Text(
                                  "Subjects",
                                  style: TextStyle(
                                      color: subject
                                          ? Colors.white
                                          : Colors.black54,
                                      fontWeight: FontWeight.w500),
                                ),
                                style: ElevatedButton.styleFrom(
                                    backgroundColor: subject
                                        ? Theme.of(context).primaryColor
                                        : ColorConstant.cardbg,
                                    fixedSize: Size(105, 50),
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(0.0),
                                  ),tapTargetSize: MaterialTapTargetSize.shrinkWrap),

                              ),
                              ElevatedButton(
                                onPressed: () {
                                  setState(() {
                                    subject = false;
                                    student = true;
                                    teacher = false;
                                    status = 'student';
                                    context
                                        .read<StaffAcademicProvider>()
                                        .getAcademicStudent(
                                            selectedSession!.id.toString(),
                                            fToast,
                                            context);
                                  });
                                },
                                child: Text(
                                  "Students",
                                  style: TextStyle(
                                      color: student
                                          ? Colors.white
                                          : Colors.black54,
                                      fontWeight: FontWeight.w500),
                                ),
                                style: ElevatedButton.styleFrom(
                                    backgroundColor: student
                                        ? Theme.of(context).primaryColor
                                        : ColorConstant.cardbg,
                                    fixedSize: Size(105, 50), shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(0.0),
                                ),tapTargetSize: MaterialTapTargetSize.shrinkWrap),
                              ),
                              ElevatedButton(
                                onPressed: () {
                                  setState(() {
                                    subject = false;
                                    student = false;
                                    teacher = true;
                                    status = 'teacher';
                                    context
                                        .read<StaffAcademicProvider>()
                                        .getAcademicTeacher(selectedSession!.id,
                                            fToast, context);
                                  });
                                },
                                child: Text(
                                  "Teachers",
                                  style: TextStyle(
                                      color: teacher
                                          ? Colors.white
                                          : Colors.black54,
                                      fontWeight: FontWeight.w500),
                                ),
                                style: ElevatedButton.styleFrom(
                                    backgroundColor: teacher
                                        ? Theme.of(context).primaryColor
                                        : ColorConstant.cardbg,
                                    tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                    fixedSize: Size(110, 50), shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(0.0),
                                ),),
                              ),
                            ],
                          ),
                        ),
                      ),
                      SizedBox(height: 15),
                      getData(status),
                    ],
                  ),
                )
              : Center(
                  child: Padding(
                    padding: EdgeInsets.only(
                        top: MediaQuery.of(context).size.height * 1 / 3),
                    child: const Text(
                      "Select Your option from above",
                      style: TextStyle(
                          fontWeight: FontWeight.w700,
                          fontSize: 18,
                          color: Colors.black54),
                    ),
                  ),
                ),
        ],
      ),
    );
  }

  Widget getData(String status) {
    if (status == 'subject') {
      return AcademicSubjectScreen(sessionID: selectedSession!.id.toString());
    } else if (status == 'student') {
      return AcademicStudentScreen(
        sessionName: '${selectedSession!.name}',
        className: selectedClass!.className.toString(),
      );
    } else if (status == 'teacher') {
      return const AcademicTeacherScreen();
    } else {
      return Container();
    }
  }
}
