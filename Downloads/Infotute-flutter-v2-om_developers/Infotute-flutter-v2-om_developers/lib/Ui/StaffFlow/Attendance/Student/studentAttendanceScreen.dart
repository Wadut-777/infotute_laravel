// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Attendance/Student/Widget/studentAttendanceDeatilsScreen.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/staff/Attendance/Students%20Attendance/StudentAttendanceFullDetailsResponse.dart';
import 'package:infotute_app/provider/staff/Attendance/Staff%20Attendance/staffAdminAttendanceProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../constant/images/imageConstant.dart';

class StudentAttendanceScreen extends StatefulWidget {
  const StudentAttendanceScreen({super.key});

  @override
  State<StudentAttendanceScreen> createState() =>
      _StudentAttendanceScreenState();
}

class _StudentAttendanceScreenState extends State<StudentAttendanceScreen> {
  String selectedButton = 'unassigned';
  List dataList = [];
  late String selectedRadio;
  // MarkAttendanceResponse? markAttendanceResponse;
  bool isLoading = false;
  StudentsAttendanceFullDetailsResponse? studentsAttendanceFullDetailsResponse;

  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  late FToast fToast;

  @override
  void initState() {
    // fetchAdminResponse();
    fToast = FToast();
    fToast.init(context);

    selectedRadio = "";
    super.initState();
    fetchAdminResponse();
  }

  fetchAdminResponse() async {
    StudentsAttendanceFullDetailsResponse? response = await context
        .read<StaffAdminAttendanceProvider>()
        .getStudentsAdminClasses(finalDate, fToast, context);
    setState(() {});
    return response;
  }

  @override
  void didChangeDependencies() {
    print('StudentAttendanceScreen didChangeDependencies');
    // fetchAdminResponse();
    context
        .read<StaffAdminAttendanceProvider>()
        .getStudentsAdminClasses(finalDate, fToast, context);
    dataList;

    setState(() {});

    // OK
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              Colors.white,
              Colors.white,
              Colors.white,
              Colors.blue.shade100,
            ],
          ),
        ),
        child: Column(
          children: [
            Container(
              alignment: Alignment.bottomLeft,
              padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
              height: statusBarHeight + 120,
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
                              ),
                      ),
                    ],
                  ),
                  const Padding(
                    padding: EdgeInsets.only(left: 15),
                    child: Text(
                      "Student Attendance",
                      style: TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.w500,
                          fontSize: 20),
                    ),
                  ),
                ],
              ),
            ),
            // SizedBox(height: 10),
            Consumer<StaffAdminAttendanceProvider>(
                builder: (context, value, child) {
              final studentsResponse =
                  value.studentsAttendanceFullDetailsResponse;

              return studentsResponse != null &&
                      studentsResponse.toString().isNotEmpty
                  ? studentsResponse.classes != null &&
                          studentsResponse.classes.isNotEmpty
                      ? Expanded(
                          child: ListView.builder(
                            shrinkWrap: true,
                            itemCount: studentsResponse.classes.length,
                            itemBuilder: (context, index) {
                              var studentsData =
                                  studentsResponse.classes[index];

                              return GestureDetector(
                                onTap: () {
                                  Navigator.push(
                                      context,
                                      CustomRoute(
                                          builder: (context) =>
                                              StudentAttendanceDetailsScreen(
                                                  classs: studentsData)));
                                },
                                child: Container(
                                  margin: EdgeInsets.only(
                                      left: 20, right: 20, top: 10),
                                  padding: EdgeInsets.all(20),
                                  width: double.infinity,
                                  decoration: BoxDecoration(
                                    color:
                                        Colors.blue.shade100.withOpacity(0.4),
                                    borderRadius: BorderRadius.circular(10),
                                  ),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Align(
                                        alignment: Alignment.topCenter,
                                        child: Text(
                                          studentsData.className,
                                          style: TextStyle(
                                            fontSize: 16,
                                            color: Colors.blueAccent,
                                            fontWeight: FontWeight.bold,
                                          ),
                                        ),
                                      ),
                                      Container(
                                        height: 120,
                                        child: ListView.builder(
                                          itemCount: value
                                              .studentsAttendanceFullDetailsResponse!
                                              .classes[index]
                                              .sections
                                              .length,
                                          itemBuilder: (context, i) {
                                            return Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                SizedBox(height: 10),
                                                Text(
                                                  studentsData.sections[i].name,
                                                  style: TextStyle(
                                                    fontSize: 16,
                                                    // letterSpacing: 1,
                                                    color: Colors.blueAccent,
                                                    fontWeight: FontWeight.w600,
                                                  ),
                                                ),
                                                SizedBox(height: 10),
                                                Row(
                                                  mainAxisAlignment:
                                                      MainAxisAlignment
                                                          .spaceAround,
                                                  children: [
                                                    Text(
                                                      "Present - ${studentsData.sections[i].present}",
                                                      style: TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                            FontWeight.bold,
                                                      ),
                                                    ),
                                                    Text(
                                                      "Absent -${studentsData.sections[i].absent} ",
                                                      style: TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                            FontWeight.bold,
                                                      ),
                                                    ),
                                                    Text(
                                                      "Other -${studentsData.sections[i].other} ",
                                                      style: TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                            FontWeight.bold,
                                                      ),
                                                    ),
                                                  ],
                                                ),

                                                // : Container(),
                                              ],
                                            );
                                          },
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              );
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
                                    "No Data Available",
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
                  : CustomLoader();
            })
          ],
        ),
      ),
    );
  }
}
