// ignore_for_file: sort_child_properties_last, prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:provider/provider.dart';

import '../../../constant/color/colorConstant.dart';
import '../../../constant/images/imageConstant.dart';
import '../../../models/Teacher/lms/LmsClassesResponse.dart';
import '../../../provider/staff/Academic/staffAcademicProvider.dart';
import '../Academic/widget/student/academicStudentScreen.dart';
import '../Academic/widget/subject/academicSubjectScreen.dart';
import 'Widget/StaffHrmsStaffScreens/staffHrmsStaffScreen.dart';
import 'Widget/StaffHrmsTeacherScreens/staffHrmsTeacherScreen.dart';

class StaffHrmsScreen extends StatefulWidget {
  const StaffHrmsScreen({super.key});

  @override
  State<StaffHrmsScreen> createState() => _StaffHrmsScreenState();
}

class _StaffHrmsScreenState extends State<StaffHrmsScreen> {
  late FToast fToast;
  List<Classes> dropdownClass = [];
  Classes? selectedClass;
  Sections? selectedSession;
  bool subject = false;
  bool student = false;
  bool teacher = false;

  // bool teacher = false;
  bool staff = false;
  String status = '';

  @override
  initState() {
    fToast = FToast();
    fToast.init(context);
    // fetchClasses();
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
                              )),
                  ],
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "HRMS",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 20),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 10),
          /*  selectedClass != null && selectedSession != null
              ?*/
          Expanded(
            child: Column(
              children: [
                Padding(
                    // used padding just for demo purpose to separate from the appbar and the main content
                    padding: EdgeInsets.all(10),
                    child: Container(
                      alignment: Alignment.topCenter,
                      child: Container(
                          height: 60,
                          padding: EdgeInsets.all(3.5),
                          width: MediaQuery.of(context).size.width * 0.9,
                          decoration: BoxDecoration(
                            // color: Colors.blue,
                            border: Border.all(color: Colors.grey),
                            borderRadius: BorderRadius.all(Radius.circular(15)),
                          ),
                          child: Row(
                            children: <Widget>[
                              Expanded(
                                  child: InkWell(
                                      onTap: () {
                                        setState(() {
                                          teacher = false;
                                        });
                                      },
                                      child: Container(
                                        alignment: Alignment.center,
                                        decoration: BoxDecoration(
                                            color: (teacher == true)
                                                ? Colors.transparent
                                                : Theme.of(context)
                                                    .primaryColor,
                                            borderRadius: BorderRadius.all(
                                              Radius.circular(12),
                                            )),
                                        child: Text("Teacher",
                                            style: TextStyle(
                                              color: (teacher == true)
                                                  ? Colors.black
                                                  : Colors.white,
                                              fontSize: 17,
                                            )),
                                      ))),
                              SizedBox(width: 10),
                              Padding(
                                  padding: EdgeInsets.symmetric(vertical: 5),
                                  child:
                                      Container(color: Colors.grey, width: 2)),
                              SizedBox(width: 10),
                              Expanded(
                                  child: InkWell(
                                      onTap: () {
                                        setState(() {
                                          teacher = true;
                                        });
                                      },
                                      child: Container(
                                        alignment: Alignment.center,
                                        decoration: BoxDecoration(
                                            color: (teacher == true)
                                                ? Theme.of(context).primaryColor
                                                : Colors.transparent,
                                            borderRadius: BorderRadius.all(
                                              Radius.circular(12),
                                            )),
                                        child: Text("Staff",
                                            style: TextStyle(
                                                color: (teacher == true)
                                                    ? Colors.white
                                                    : Colors.black,
                                                fontSize: 17)),
                                      )))
                            ],
                          )),
                    )),

                // Card(
                //   color: Colors.white,
                //   child: Padding(
                //     padding: const EdgeInsets.all(10),
                //     child: Row(
                //       mainAxisAlignment: MainAxisAlignment.spaceBetween,
                //       children: [
                //
                //         ElevatedButton(
                //           onPressed: () {
                //             setState(() {
                //               subject = true;
                //               student = false;
                //
                //               status = 'subject';
                //               context
                //                   .read<StaffAcademicProvider>()
                //                   .getAcademicSubject(
                //                       selectedSession!.id.toString(),
                //                       fToast,
                //                       context);
                //             });
                //           },
                //           child: Text(
                //             "Subjects",
                //             style: TextStyle(
                //                 color: subject ? Colors.white : Colors.black54,
                //                 fontWeight: FontWeight.w500),
                //           ),
                //           style: ElevatedButton.styleFrom(
                //               backgroundColor: subject
                //                   ? Theme.of(context).primaryColor
                //                   : ColorConstant.cardbg,
                //               fixedSize: Size(100, 50)),
                //         ),
                //         ElevatedButton(
                //           onPressed: () {
                //             setState(() {
                //               subject = false;
                //               student = true;
                //
                //               status = 'student';
                //               context
                //                   .read<StaffAcademicProvider>()
                //                   .getAcademicStudent(
                //                       selectedSession!.id.toString(),
                //                       fToast,
                //                       context);
                //             });
                //           },
                //           child: Text(
                //             "Students",
                //             style: TextStyle(
                //                 color: student ? Colors.white : Colors.black54,
                //                 fontWeight: FontWeight.w500),
                //           ),
                //           style: ElevatedButton.styleFrom(
                //               backgroundColor: student
                //                   ? Theme.of(context).primaryColor
                //                   : ColorConstant.cardbg,
                //               fixedSize: Size(100, 50)),
                //         ),
                //       ],
                //     ),
                //   ),
                // ),
                // ToggleButtons(
                //   children: [
                //     Text("afa"),
                //     Text("afa"),
                //   ],
                //   isSelected: [true, false],
                // ),
                // SizedBox(height: 10),
                getData(),
              ],
            ),
          )
          // : Center(
          //     child: Padding(
          //       padding: EdgeInsets.only(
          //           top: MediaQuery.of(context).size.height * 1 / 3),
          //       child: const Text(
          //         "Select Your option from above",
          //         style: TextStyle(
          //             fontWeight: FontWeight.w700,
          //             fontSize: 18,
          //             color: Colors.black54),
          //       ),
          //     ),
          //   ),
        ],
      ),
    );
  }

  Widget getData() {
    if (teacher != true) {
      return const StaffHrmsTeacherScreen();
    } else {
      return const StaffHrmsStaffScreen();
    }
  }
}
