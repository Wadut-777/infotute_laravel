// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/result/ExamResultScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/result/Widget/resultScreenDetails.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/studentResultProvider.dart';
import 'package:provider/provider.dart';

import '../../../../models/ParentResponse.dart';

class ResultScreen extends StatefulWidget {
  ResultScreen({Key? key, required this.index,required this.parentResponse}) : super(key: key);
  int index;
  ParentResponse? parentResponse;

  @override
  State<ResultScreen> createState() => _ResultScreenState();
}

class _ResultScreenState extends State<ResultScreen> {
  late FToast fToast;
  List<Students>? students;
  Students? _selectedStudent;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    students = widget.parentResponse!.students;
    _selectedStudent = students![widget.index];
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: Column(
        children: [
          Container(
            // width: double.infinity,
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 130,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.start,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                IconButton(
                  onPressed: () {
                    Navigator.of(context).pop(true);
                  },
                  icon: Icon(
                    Icons.arrow_back_sharp,
                    color: Colors.white,
                  ),
                ),
                SizedBox(height: 10),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Padding(
                      padding: const EdgeInsets.only(left: 15),
                      child: Text(
                        "Exams",
                        style: TextStyle(fontSize: 20, color: Colors.white),
                      ),
                    ),
                    if (widget.parentResponse!.students!.length > 1)
                      PopupMenuButton<Students>(
                        offset: const Offset(0, -15),
                        onSelected: (student) {
                          setState(() {
                            _selectedStudent = student;
                            // _updateGridScreen();
                          });
                        },
                        color: Colors.transparent,
                        //Theme.of(context).primaryColor,
                        itemBuilder: (context) {
                          return students!.map((student) {
                            return PopupMenuItem<Students>(
                              value: student,
                              padding: EdgeInsets.zero,
                              child: Column(
                                children: [
                                  Container(
                                    color: Theme.of(context)
                                        .primaryColor,
                                    child: Row(
                                      children: [
                                        Padding(
                                          padding: const EdgeInsets
                                              .symmetric(
                                              vertical: 5,
                                              horizontal: 8),
                                          child: Container(
                                            height: 30,
                                            width: 30,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                              BorderRadius
                                                  .circular(15),
                                              border: Border.all(
                                                  color: Colors.white,
                                                  width: 1),
                                              image: student.details!
                                                  .student_photo
                                                  .toString() !=
                                                  null &&
                                                  student.details!
                                                      .student_photo
                                                      .toString()
                                                      .isNotEmpty ==
                                                      true
                                                  ? DecorationImage(
                                                  image: NetworkImage(student
                                                      .details!
                                                      .student_photo
                                                      .toString()),
                                                  fit: BoxFit
                                                      .cover,
                                                  alignment:
                                                  Alignment
                                                      .center)
                                                  : DecorationImage(
                                                  image:
                                                  AssetImage(ImageConstant.student.toString()),
                                                  fit: BoxFit.cover),
                                            ),
                                          ),
                                        ),
                                        Expanded(
                                          child: Text(
                                            "${student.details!.student_first_name.toString()[0]} ${student.details!.student_last_name.toString()[0]}",
                                            style: const TextStyle(
                                                fontWeight:
                                                FontWeight.w400,
                                                fontSize: 18,
                                                color: Colors.white),
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                  const SizedBox(
                                    height: 3,
                                  ),
                                ],
                              ),
                            );
                          }).toList();
                        },
                        child: Container(
                          height: 35,
                          width: 100,
                          decoration: BoxDecoration(
                            color: Theme.of(context).primaryColor,
                            borderRadius: BorderRadius.circular(5),
                          ),
                          child: Row(
                            children: [
                              Padding(
                                padding: const EdgeInsets.all(5),
                                child: Container(
                                  height: 25,
                                  width: 25,
                                  decoration: BoxDecoration(
                                    borderRadius:
                                    BorderRadius.circular(12),
                                    border: Border.all(
                                        color: Colors.white,
                                        width: 1),
                                    image: _selectedStudent?.details!
                                        .student_photo
                                        .toString() !=
                                        null &&
                                        _selectedStudent?.details!
                                            .student_photo
                                            .toString()
                                            .isNotEmpty ==
                                            true
                                        ? DecorationImage(
                                        image: NetworkImage(
                                            _selectedStudent!
                                                .details!
                                                .student_photo
                                                .toString()),
                                        fit: BoxFit.cover,
                                        alignment:
                                        Alignment.center)
                                        : DecorationImage(
                                        image: AssetImage(
                                            ImageConstant.student
                                                .toString()),
                                        fit: BoxFit.cover),
                                  ),
                                ),
                              ),
                              Expanded(
                                child: Text(
                                  "${_selectedStudent?.details!.student_first_name.toString()[0] ?? ''} ${_selectedStudent?.details!.student_last_name.toString()[0] ?? ''}",
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w400,
                                      fontSize: 16,
                                      color: Colors.white),
                                ),
                              ),
                              Container(
                                width: 2,
                                color: const Color(0xffe5e5e5),
                              ),
                              const Icon(Icons.keyboard_arrow_down,
                                  color: Colors.white),
                            ],
                          ),
                        ),
                      ),
                  ],
                )
              ],
            ),
          ),
          SizedBox(height: 20),
          Container(
            height: 100,
            width: 280,
            decoration: BoxDecoration(
              color: Colors.lightBlueAccent.withOpacity(0.3),
              borderRadius: BorderRadius.circular(30),
            ),
            child: IntrinsicHeight(
              child: Row(
                children: [
                  SizedBox(width: 20),
                  Icon(
                    Icons.calendar_today_outlined,
                    color: Colors.grey,
                    size: 40,
                  ),
                  SizedBox(width: 10),
                  VerticalDivider(),
                  SizedBox(width: 20),
                  Text(
                    "Exam Schedule",
                    style: TextStyle(fontSize: 22, color: Colors.black),
                  ),
                ],
              ),
            ),
          ),
          SizedBox(height: 20),
          InkWell(
            onTap: (){
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => ExamResultScreen(students: _selectedStudent!, type: "HallTicket",)));
            },
            child: Container(
              height: 100,
              width: 280,
              decoration: BoxDecoration(
                color: Colors.lightBlueAccent.withOpacity(0.3),
                borderRadius: BorderRadius.circular(30),
              ),
              child: IntrinsicHeight(
                child: Row(
                  children: [
                    SizedBox(width: 20),
                    Icon(
                      Icons.sticky_note_2_outlined,
                      color: Colors.grey,
                      size: 40,
                    ),
                    SizedBox(width: 10),
                    VerticalDivider(),
                    SizedBox(width: 20),
                    Text(
                      "Hall Ticket",
                      style: TextStyle(fontSize: 22, color: Colors.black),
                    ),
                  ],
                ),
              ),
            ),
          ),
          SizedBox(height: 20),
          GestureDetector(
            onTap: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => ExamResultScreen(students: _selectedStudent!,type: "ExamResults",)));
            },
            child: Container(
              height: 100,
              width: 280,
              decoration: BoxDecoration(
                color: Colors.lightBlueAccent.withOpacity(0.3),
                borderRadius: BorderRadius.circular(30),
              ),
              child: IntrinsicHeight(
                child: Row(
                  children: [
                    SizedBox(width: 20),
                    Icon(
                      Icons.copy,
                      color: Colors.grey,
                      size: 40,
                    ),
                    SizedBox(width: 10),
                    VerticalDivider(),
                    SizedBox(width: 20),
                    Text(
                      "Exam Results",
                      style: TextStyle(fontSize: 22, color: Colors.black),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
