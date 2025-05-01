// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Hrms/Widget/StaffHrmsTeacherScreens/Widget/libarayInformationDisplay.dart';
import 'package:infotute_app/models/searching/SearchingResponse.dart';
// import 'package:infotute_app/models/searching/SearchingResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../constant/color/colorConstant.dart';
import '../../../../../constant/images/imageConstant.dart';
import '../../../../../constant/route/customRoute.dart';
import '../../../../../model/teacherHome.dart';

import '../../../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';
import 'Widget/attendanceScreen.dart';
import 'Widget/classScheduleScreen.dart';
import 'Widget/subjectScreen.dart';

class HrmsTeacherDetailsScreen extends StatefulWidget {
  HrmsTeacherDetailsScreen({super.key, required this.userList});
  TeacherStafffUserList userList;

  @override
  State<HrmsTeacherDetailsScreen> createState() =>
      _HrmsTeacherDetailsScreenState();
}

class _HrmsTeacherDetailsScreenState extends State<HrmsTeacherDetailsScreen> {
  late List<Widget> gridScreen;

  late FToast fToast;

  List teacherDataList = [];
  @override
  void initState() {
    log("NAME ${widget.userList.name}");

    fToast = FToast();
    fToast.init(context);
    fetchHrmsTeacher();

    gridScreen = [
      Center(),
      // SubjectScreen(),
      ClassScheduleScreen(userList: widget.userList),
      HrmsStaffTeacherLibarayInfoScreen(userList: widget.userList),
      HrmsAttendanceScreen(userList: widget.userList),
    ];
    super.initState();
  }

  Future<List<UserList?>> fetchHrmsTeacher() async {
    List<UserList?> response = await context
        .read<TeacherLmsProvider>()
        .getSearching(widget.userList.uniqueId, context, fToast);
    teacherDataList = response;

    // log("teacherDataList ${response[0]!.userEmail}");
    setState(() {});
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: NestedScrollView(
        headerSliverBuilder: (BuildContext context, bool innerBoxIsScrolled) {
          return [
            SliverAppBar(
              toolbarHeight: 260.0,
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
                      padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 10),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            crossAxisAlignment: CrossAxisAlignment.start,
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
                          SizedBox(height: 10),
                          Text(
                            widget.userList.name,
                            style: const TextStyle(
                                fontWeight: FontWeight.w700,
                                fontSize: 20,
                                color: Colors.white),
                          ),
                          const SizedBox(
                            height: 5,
                          ),
                          Text(
                            widget.userList.userType.toString().split(".")[1],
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
                                      image: widget.userList.image.isNotEmpty &&
                                              widget.userList.image != null
                                          ? DecorationImage(
                                              image: NetworkImage(widget
                                                  .userList.image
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
                                                (teacherDataList.isNotEmpty)
                                                    ? '${teacherDataList[0].userPhone}'
                                                    : '',
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 10,
                                                    color: Colors.white),
                                              ),
                                            ],
                                          ),
                                          SizedBox(width: 20),
                                          Row(
                                            children: [
                                              Text(
                                                "UID: ",
                                                style: TextStyle(
                                                    fontSize: 12,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              SizedBox(width: 5),
                                              Text(
                                                widget.userList.uniqueId,
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 10,
                                                    color: Colors.white),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                      const SizedBox(height: 15),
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
                                            (teacherDataList.isNotEmpty)
                                                ? '${teacherDataList[0].userEmail}'
                                                : '',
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
