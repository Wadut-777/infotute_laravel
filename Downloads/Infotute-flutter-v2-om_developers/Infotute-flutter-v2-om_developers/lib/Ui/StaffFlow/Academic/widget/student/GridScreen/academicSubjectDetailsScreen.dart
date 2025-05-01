import 'package:flutter/material.dart';

// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/student/GridScreen/AcademicFinanceScreen/Finance.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/student/GridScreen/Attendance/AcademicAttendance.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/student/GridScreen/AcademicClassSchedule/academicClassSchedule.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/student/GridScreen/AcademicLibrary/academicLibraryScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/student/GridScreen/resultsScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Hrms/Widget/StaffHrmsTeacherScreens/Widget/libarayInformationDisplay.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/result/resultScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherHome.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../../models/adminClasses/AdminClassesResponse.dart';
import 'AcademicSubjects/academicSubjectsStudentScreen.dart';

class AcdaemicStudentsDetailsScreen extends StatefulWidget {
  AcdaemicStudentsDetailsScreen(
      {super.key, required this.studentList, this.classDetails});
  StudentList studentList;
  List? classDetails;

  @override
  State<AcdaemicStudentsDetailsScreen> createState() =>
      _AcdaemicStudentsDetailsScreenState();
}

class _AcdaemicStudentsDetailsScreenState
    extends State<AcdaemicStudentsDetailsScreen> {
  late List<Widget> gridScreen;
  // Students? _selectedStudent;

  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchClasses();
    gridScreen = [
      AcademicSubjectsStudentScreen(studentList: widget.studentList),
      AcademicStudentsClassScheduleScreen(studentList: widget.studentList),
      AcademicLibrarySubjectScreen(studentList: widget.studentList),
      AcademicAttendanceRecordScreen(studentList: widget.studentList),
      AcademicResultScreen(studentList: widget.studentList),
      AcademicFinanceScreen(studentList: widget.studentList),

      // ClassScheduleScreen(userList: widget.userList),
      // HrmsStaffTeacherLibarayInfoScreen(userList: widget.userList),
      // HrmsAttendanceScreen(userList: widget.userList),
    ];
    super.initState();
  }

  Future<void> fetchClasses() async {
    AdminClassesResponse? response = await context
        .read<TeacherCalendarProvider>()
        .getAdminClasses(context, fToast);
    // if (response != null) {
    //   dropdownClass = response.classes!;
    //   setState(() {});
    // }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: NestedScrollView(
        headerSliverBuilder: (BuildContext context, bool innerBoxIsScrolled) {
          return [
            SliverAppBar(
              toolbarHeight: 250.0,
              floating: false,

              automaticallyImplyLeading: false,
              // automaticallyImplyLeading: false,
              pinned: true,
              elevation: 0,

              flexibleSpace: FlexibleSpaceBar(
                centerTitle: true,
                /*title: Text("Collapsing Toolbar",
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 16.0,
                        )),*/
                background: Stack(
                  alignment: Alignment.bottomRight,
                  children: [
                    Image.asset(
                      ImageConstant.studentBg,
                      fit: BoxFit.cover,
                      height: 300,
                      width: double.infinity,
                    ),
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 10),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          SizedBox(height: 20),
                          Text(
                            widget.studentList.studentName!,
                            style: const TextStyle(
                                fontWeight: FontWeight.w700,
                                fontSize: 20,
                                color: Colors.white),
                          ),
                          const SizedBox(
                            height: 5,
                          ),
                          Text(
                            "students",
                            style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w500,
                                color: Colors.white),
                          ),
                          const SizedBox(
                            height: 15,
                          ),
                          Card(
                            elevation: 5,
                            shadowColor: Colors.black54,
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(25),
                            ),
                            color: Colors.blue
                                .shade400, //Theme.of(context).primaryColor,
                            child: Padding(
                              padding: const EdgeInsets.symmetric(
                                  vertical: 15, horizontal: 20),
                              child: Row(
                                children: [
                                  Container(
                                    height: 80,
                                    width: 80,
                                    decoration: BoxDecoration(
                                      borderRadius: BorderRadius.circular(40),
                                      // color: Colors.grey,
                                      border: Border.all(
                                          color: Colors.white, width: 2),
                                      image: widget.studentList.studentImage!
                                                  .isNotEmpty &&
                                              widget.studentList
                                                      .studentImage! !=
                                                  null
                                          ? DecorationImage(
                                              image: NetworkImage(widget
                                                  .studentList.studentImage!
                                                  .toString()),
                                              fit: BoxFit.cover,
                                              alignment: Alignment.center)
                                          : DecorationImage(
                                              image: AssetImage(
                                                  ImageConstant.teacher),
                                              fit: BoxFit.cover,
                                              alignment: Alignment.centerLeft),
                                    ),
                                  ),
                                  const SizedBox(
                                    width: 10,
                                  ),
                                  Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceAround,
                                        children: [
                                          Row(
                                            children: [
                                              SizedBox(
                                                height: 12,
                                                child: Image.asset(
                                                  ImageConstant.phone,
                                                  fit: BoxFit.cover,
                                                ),
                                              ),
                                              const SizedBox(
                                                width: 5,
                                              ),
                                              Text(
                                                '${widget.studentList.studentPhone}',
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 10,
                                                    color: Colors.white),
                                              ),
                                            ],
                                          ),
                                          const SizedBox(width: 5),
                                          Row(
                                            children: [
                                              Text(
                                                "UID: ",
                                                style: TextStyle(
                                                    fontSize: 12,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(width: 3),
                                              Text(
                                                "${widget.studentList.studentUniqueId}",
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 10,
                                                    color: Colors.white),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      Row(
                                        children: [
                                          SizedBox(
                                            height: 12,
                                            child: Image.asset(
                                              ImageConstant.mail,
                                              fit: BoxFit.cover,
                                            ),
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Text(
                                            '${widget.studentList.studentEmail}',
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 10,
                                                color: Colors.white),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(height: 15),
                                      Row(
                                        children: [
                                          Text(
                                            'Class: ',
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 10,
                                                color: Colors.black),
                                          ),
                                          const SizedBox(width: 5),
                                          Text(
                                            className,
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 10,
                                                color: Colors.white),
                                          ),
                                          const SizedBox(width: 20),
                                          Text(
                                            'Class: ',
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 10,
                                                color: Colors.black),
                                          ),
                                          const SizedBox(width: 5),
                                          Text(
                                            sessionName,
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 10,
                                                color: Colors.white),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ];
        },
        body: GridView.builder(
          padding: const EdgeInsets.symmetric(vertical: 20),
          shrinkWrap: true,
          // physics: NeverScrollableScrollPhysics(),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2,
            childAspectRatio: 1 / 5,
            crossAxisSpacing: 20,
            mainAxisSpacing: 20,
            mainAxisExtent: 200,
          ),
          itemCount: academicSubjectList.length,
          itemBuilder: (context, index) {
            return InkWell(
              onTap: () {
                // Navigator.push(context,
                //     CustomRoute(builder: (context) => ClassScheduleScreen()));
                Navigator.push(context,
                    CustomRoute(builder: (context) => gridScreen[index]));
              },
              child: Container(
                decoration: BoxDecoration(
                  color: getRandomColor(),
                  borderRadius: BorderRadius.circular(25),
                ),
                child: Padding(
                  padding: const EdgeInsets.all(4.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.center,
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Image.asset(
                        academicSubjectList[index].image,
                        fit: BoxFit.cover,
                        height: 100,
                      ),
                      const SizedBox(
                        height: 5,
                      ),
                      Text(
                        academicSubjectList[index].name,
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w400,
                            color: Colors.black),
                        textAlign: TextAlign.center,
                      )
                    ],
                  ),
                ),
              ),
            );
          },
        ),
      ),
    );
  }
}
