// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/teacher/Widget/academicAttendanceScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/teacher/Widget/subjectScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherHome.dart';
import 'package:infotute_app/models/staff/Academic/teacher/AcademicTeacherResponse.dart';
import 'Widget/classScheduleScreen.dart';
import 'Widget/libarayInformationDisplay.dart';

class AcademicTeacherDetailsScreen extends StatefulWidget {
  AcademicTeacherDetailsScreen({super.key, required this.userList});
  TeacherList userList;

  @override
  State<AcademicTeacherDetailsScreen> createState() =>
      _AcademicTeacherDetailsScreenState();
}

class _AcademicTeacherDetailsScreenState
    extends State<AcademicTeacherDetailsScreen> {
  late List<Widget> gridScreen;

  @override
  void initState() {
    log("NAME:::: ${widget.userList.teacherPhone}");
    gridScreen = [
      Center(),
      // SubjectScreen(),
      AcademicTeacherScheduleScreen(teacherList: widget.userList),
      AcademicTeacherLibarayInfoScreen(teacherList: widget.userList),
      AcademicAttendanceScreen(teacherList: widget.userList),
    ];
    super.initState();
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
                            widget.userList.teacherName.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w700,
                                fontSize: 20,
                                color: Colors.white),
                          ),
                          const SizedBox(
                            height: 5,
                          ),
                          Text(
                            widget.userList.teacherDesignation.toString(),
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
                                      image: widget.userList.teacherImage
                                                  .toString()
                                                  .isNotEmpty &&
                                              widget.userList.teacherImage !=
                                                  null
                                          ? DecorationImage(
                                              image: NetworkImage(widget
                                                  .userList.teacherImage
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
                                                widget.userList.teacherPhone
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 10,
                                                    color: Colors.white),
                                              ),
                                            ],
                                          ),
                                          const SizedBox(
                                            width: 20,
                                          ),
                                          Row(
                                            children: [
                                              Text(
                                                "UID: ",
                                                style: TextStyle(
                                                    fontSize: 12,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(
                                                width: 5,
                                              ),
                                              Text(
                                                widget.userList.teacherUniqueId
                                                    .toString(),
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
                                            widget.userList.teacherEmail
                                                .toString(),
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
          itemCount: staffHRMSTeacherList.length,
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
                        staffHRMSTeacherList[index].image,
                        fit: BoxFit.cover,
                        height: 100,
                      ),
                      const SizedBox(
                        height: 5,
                      ),
                      Text(
                        staffHRMSTeacherList[index].name,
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
