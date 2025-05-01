// ignore_for_file: prefer_const_constructors

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/AllocationScreen/allocation_screen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Assignment/TeacherAssignmentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Discussion/TeacherDiscussionScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/MarkAndGrade/teacherMarkAndGradeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/chapter/TeacherFlipChapterScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/homework/teacherHomeworkScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/quiz/teacherQuizScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/student/TeacherLmsStudentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/workshop/teacherWorkshopScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherLms.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../../constant/service_constant.dart';
import '../../../../models/Teacher/TeacherResponse.dart';
import '../../../../models/Teacher/lms/subject/TeacherSubjectsResponse.dart';
import '../../ElectiveScreen/ElectiveMilRequestsScreen.dart';

class SubjectDetailScreen extends StatefulWidget {
  SubjectDetailScreen(
      {Key? key,
      required this.subjects,
      required this.teacherName,
      required this.sectionId,
      required this.electiveName,
      required this.class_id})
      : super(key: key);
  String sectionId;
  String class_id;
  Subjects subjects;
  String teacherName;
  String electiveName;

  @override
  State<SubjectDetailScreen> createState() => _SubjectDetailScreenState();
}

class _SubjectDetailScreenState extends State<SubjectDetailScreen> {
  int selectedIndex = -1;
  String status = '';
  TeacherResponse? teacherResponse;

  @override
  void initState() {
    log("subjectDetailsScreen ${widget.subjects.id}");
    status = 'flipClass';
    selectedIndex = 1;
    fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    super.initState();
  }

  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Color(0xff023751)),
        actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) =>
                          NotificationScreen(isShow: true)));
            },
            icon: teacherResponse != null && teacherResponse!.teacher!
                .pushNotificationCount !=
                null &&
                teacherResponse!.teacher!
                    .pushNotificationCount !=
                    "0"
                ? badge.Badge(
              // Use the value of push_notification_count from the parentResponse to set the badge count
              badgeContent: Text(
                teacherResponse!.teacher!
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
          const SizedBox(
            width: 10,
          ),
        ],
      ),
      body: NestedScrollView(
        headerSliverBuilder: (BuildContext context, bool innerBoxIsScrolled) {
          return <Widget>[
            SliverAppBar(
              expandedHeight: 180.0,
              floating: false,
              automaticallyImplyLeading: false,
              pinned: false,
              flexibleSpace: FlexibleSpaceBar(
                centerTitle: true,
                background: Stack(children: [
                  Image.asset(
                    ImageConstant.studentBg,
                    fit: BoxFit.cover,
                    height: 150,
                    width: double.infinity,
                  ),
                  Padding(
                    padding: const EdgeInsets.fromLTRB(15, 10, 10, 10),
                    child: Row(
                      // mainAxisSize: MainAxisSize.min,
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Expanded(
                          flex: 3,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                widget.subjects.name.toString(),
                                style: const TextStyle(
                                    fontSize: 20,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 20,
                              ),
                              Row(
                                children: [
                                  Text(
                                    "Teacher :",
                                    style: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: ColorConstant.btnColor),
                                  ),
                                  Text(
                                    widget.teacherName.toString(),
                                    style: const TextStyle(
                                        fontSize: 14,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.white),
                                    maxLines: 2,
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                            ],
                          ),
                        ),
                        // SizedBox(width: 5,),
                        Container(
                          height: 100,
                          width: 100,
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(50),
                            color: Colors.grey,
                            image: DecorationImage(
                                image: NetworkImage(
                                    widget.subjects.image.toString()),
                                fit: BoxFit.cover),
                          ),
                        ),
                      ],
                    ),
                  ),
                  widget.electiveName == "Core"
                      ? Container()
                      :GestureDetector(
                    onTap: () {
                      Navigator.push(
                          context,
                          CustomRoute(
                              builder: (context) => AllocationScreen(section_id: widget.sectionId, subject_id:  widget.subjects.id.toString())));
                    },
                    child: Align(
                      alignment: Alignment.centerRight,
                      child: Padding(
                        padding:
                        const EdgeInsets.fromLTRB(15, 120, 200, 10),
                        child: Container(
                          alignment: Alignment.center,
                          height: 35,
                          width: 150,
                          decoration: BoxDecoration(
                              color: Colors.amber.shade600,
                              borderRadius: BorderRadius.circular(20)),
                          child: Text(
                            "Allocation",
                            style: TextStyle(fontWeight: FontWeight.bold),
                          ),
                        ),
                      ),
                    ),
                  ),
                  widget.electiveName == "Core"
                      ? Container()
                      : GestureDetector(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        ElectiveMilRequestsScreen(
                                          teacherName:
                                              widget.teacherName.toString(),
                                          subjectID:
                                              widget.subjects.id.toString(),
                                          sectionId: widget.sectionId,
                                        )));
                          },
                          child: Align(
                            alignment: Alignment.centerRight,
                            child: Padding(
                              padding:
                                  const EdgeInsets.fromLTRB(15, 120, 10, 10),
                              child: Container(
                                alignment: Alignment.center,
                                height: 35,
                                width: 160,
                                decoration: BoxDecoration(
                                    color: Colors.amber.shade600,
                                    borderRadius: BorderRadius.circular(20)),
                                child: Text(
                                  "Elective/MIL Requests",
                                  style: TextStyle(fontWeight: FontWeight.bold),
                                ),
                              ),
                            ),
                          ),
                        )
                ]),
              ),
            ),
            SliverPersistentHeader(
              delegate: _SliverHeaderDelegate(
                minHeight: 150,
                maxHeight: 150,
                child: Padding(
                  padding: const EdgeInsets.all(10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        height: 130,
                        width: double.infinity,
                        color: const Color(0xffD5F1F7),
                        padding: const EdgeInsets.symmetric(
                            horizontal: 20, vertical: 25),
                        child: Center(
                          child: ListView.separated(
                            // physics: NeverScrollableScrollPhysics(),
                            shrinkWrap: true,
                            scrollDirection: Axis.horizontal,
                            itemCount: teacherLmsList.length,
                            itemBuilder: (context, index) {
                              return InkWell(
                                onTap: () {
                                  setState(() {
                                    selectedIndex = index;
                                    status = teacherLmsList[index].status;
                                  });
                                },
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Image.asset(
                                      teacherLmsList[index].image.toString(),
                                      fit: BoxFit.cover,
                                      height: 50,
                                    ),
                                    const SizedBox(
                                      height: 5,
                                    ),
                                    Text(
                                      teacherLmsList[index].name,
                                      style: TextStyle(
                                          fontWeight: FontWeight.w500,
                                          fontSize: 16,
                                          color: selectedIndex == index
                                              ? Theme.of(context).primaryColor
                                              : Colors.grey),
                                    ),
                                  ],
                                ),
                              );
                            },
                            separatorBuilder:
                                (BuildContext context, int index) {
                              return const SizedBox(
                                width: 20,
                              );
                            },
                          ),
                        ),
                      ),
                      // const SizedBox(height: 10,),
                      //this place to open listView to onclick screen to status wise like studentLmsList[index].status =='flip' that was second index screen that screen open in this place
                    ],
                  ),
                ),
              ),
              pinned: true,
            ),
          ];
        },
        body: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 10),
          child: getData(status),
        ),
      ),
      // body: Column(
      //   children: [
      //     Stack(
      //       children: [
      //         Container(
      //           color: Theme.of(context).primaryColor,
      //           // padding: const EdgeInsets.symmetric(vertical: 10),
      //           child: Image.asset(
      //             ImageConstant.studentBg,
      //             fit: BoxFit.cover,
      //             height: 150,
      //             width: double.infinity,
      //           ),
      //         ),
      //         Positioned(
      //           child: Padding(
      //             padding: const EdgeInsets.fromLTRB(15, 10, 10, 10),
      //             child: Row(
      //               // mainAxisSize: MainAxisSize.min,
      //               mainAxisAlignment: MainAxisAlignment.spaceBetween,
      //               crossAxisAlignment: CrossAxisAlignment.start,
      //               children: [
      //                 Flexible(
      //                   flex: 3,
      //                   child: Column(
      //                     crossAxisAlignment: CrossAxisAlignment.start,
      //                     children: [
      //                       Text(
      //                         widget.subjects.name.toString(),
      //                         style: const TextStyle(
      //                             fontSize: 20,
      //                             fontWeight: FontWeight.w500,
      //                             color: Colors.white),
      //                       ),
      //                       const SizedBox(
      //                         height: 20,
      //                       ),
      //                       Row(
      //                         children: [
      //                           Text(
      //                             "Teacher :",
      //                             style: TextStyle(
      //                                 fontSize: 16,
      //                                 fontWeight: FontWeight.w500,
      //                                 color: ColorConstant.btnColor),
      //                           ),
      //                           Text(
      //                             widget.teacherName.toString(),
      //                             style: const TextStyle(
      //                                 fontSize: 14,
      //                                 fontWeight: FontWeight.w500,
      //                                 color: Colors.white),
      //                             maxLines: 2,
      //                           ),
      //                         ],
      //                       ),
      //                       const SizedBox(
      //                         height: 15,
      //                       ),
      //                     ],
      //                   ),
      //                 ),
      //                 // SizedBox(width: 5,),
      //                 Column(
      //                   mainAxisAlignment: MainAxisAlignment.start,
      //                   children: [
      //                     Container(
      //                       height: 100,
      //                       width: 100,
      //                       decoration: BoxDecoration(
      //                         borderRadius: BorderRadius.circular(50),
      //                         color: Colors.grey,
      //                         image: DecorationImage(
      //                             image: NetworkImage(
      //                                 widget.subjects.image.toString()),
      //                             fit: BoxFit.cover),
      //                       ),
      //                     ),
      //                   ],
      //                 ),
      //               ],
      //             ),
      //           ),
      //         ),
      //       ],
      //     ),
      //     Expanded(
      //       child: Padding(
      //         padding: const EdgeInsets.all(10),
      //         child: Column(
      //           crossAxisAlignment: CrossAxisAlignment.start,
      //           children: [
      //             Container(
      //               height: 130,
      //               width: double.infinity,
      //               color: const Color(0xffD5F1F7),
      //               padding: const EdgeInsets.symmetric(
      //                   horizontal: 20, vertical: 25),
      //               child: Center(
      //                 child: ListView.separated(
      //                   // physics: NeverScrollableScrollPhysics(),
      //                   shrinkWrap: true,
      //                   scrollDirection: Axis.horizontal,
      //                   itemCount: teacherLmsList.length,
      //                   itemBuilder: (context, index) {
      //                     return InkWell(
      //                       onTap: () {
      //                         setState(() {
      //                           selectedIndex = index;
      //                           status = teacherLmsList[index].status;
      //                         });
      //                       },
      //                       child: Column(
      //                         crossAxisAlignment: CrossAxisAlignment.center,
      //                         children: [
      //                           Image.asset(
      //                             teacherLmsList[index].image.toString(),
      //                             fit: BoxFit.cover,
      //                             height: 50,
      //                           ),
      //                           const SizedBox(
      //                             height: 5,
      //                           ),
      //                           Text(
      //                             teacherLmsList[index].name,
      //                             style: TextStyle(
      //                                 fontWeight: FontWeight.w500,
      //                                 fontSize: 16,
      //                                 color: selectedIndex == index
      //                                     ? Theme.of(context).primaryColor
      //                                     : Colors.grey),
      //                           ),
      //                         ],
      //                       ),
      //                     );
      //                   },
      //                   separatorBuilder: (BuildContext context, int index) {
      //                     return const SizedBox(
      //                       width: 20,
      //                     );
      //                   },
      //                 ),
      //               ),
      //             ),
      //             // const SizedBox(height: 10,),
      //             //this place to open listView to onclick screen to status wise like studentLmsList[index].status =='flip' that was second index screen that screen open in this place
      //             getData(status),
      //           ],
      //         ),
      //       ),
      //     ),
      //   ],
      // ),
    );
  }

  Widget getData(String status) {
    if (status == 'discussion') {
      return TeacherDiscussionScreen(
        sectionId: widget.sectionId.toString(),
        subjectId: widget.subjects.id.toString(),
      );
    } else if (status == 'flipClass') {
      return TeacherFlipChapterScreen(
        section_id: widget.sectionId.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'assignment') {
      return TeacherAssignment(
        section_id: widget.sectionId.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'hw') {
      return TeacherHomeworkScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'quiz') {
      return TeacherQuizScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
        class_id: widget.class_id,
      );
    } else if (status == 'workshop') {
      return TeacherWorkshopScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'students') {
      return TeacherLmsStudentScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'mark&grade') {
      return TeacherMarkAndGradeScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
        subject_name: widget.subjects.name.toString(),
        isCoScholastic: false,
      );
    } else {
      return Container();
    }
  }
}

class _SliverHeaderDelegate extends SliverPersistentHeaderDelegate {
  final double minHeight;
  final double maxHeight;
  final Widget child;

  _SliverHeaderDelegate({
    required this.minHeight,
    required this.maxHeight,
    required this.child,
  });

  @override
  double get minExtent => minHeight;

  @override
  double get maxExtent => maxHeight;

  @override
  Widget build(
      BuildContext context, double shrinkOffset, bool overlapsContent) {
    return SizedBox.expand(child: child);
  }

  @override
  bool shouldRebuild(_SliverHeaderDelegate oldDelegate) {
    return maxHeight != oldDelegate.maxHeight ||
        minHeight != oldDelegate.minHeight ||
        child != oldDelegate.child;
  }
}

/*
import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Assignment/TeacherAssignmentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Discussion/TeacherDiscussionScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/MarkAndGrade/teacherMarkAndGradeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/chapter/TeacherFlipChapterScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/homework/teacherHomeworkScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/quiz/teacherQuizScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/student/TeacherLmsStudentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/workshop/teacherWorkshopScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherLms.dart';

import '../../../../models/Teacher/lms/subject/TeacherSubjectsResponse.dart';

class SubjectDetailScreen extends StatefulWidget {
  SubjectDetailScreen(
      {Key? key,
      required this.subjects,
      required this.teacherName,
      required this.sectionId,
      required this.class_id})
      : super(key: key);
  String sectionId;
  String class_id;
  Subjects subjects;
  String teacherName;

  @override
  State<SubjectDetailScreen> createState() => _SubjectDetailScreenState();
}

class _SubjectDetailScreenState extends State<SubjectDetailScreen> {
  int selectedIndex = -1;
  String status = '';

  @override
  void initState() {
    status = 'flipClass';
    selectedIndex = 1;
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Color(0xff023751)),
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
      body: NestedScrollView(
        headerSliverBuilder: (BuildContext context, bool innerBoxIsScrolled) {
          return <Widget>[
            SliverAppBar(
              Height: 180.0,
              floating: false,
              automaticallyImplyLeading: false,
              pinned: false,
              flexibleSpace: FlexibleSpaceBar(
                centerTitle: true,
                background: Stack(
                  children: [
                    Image.asset(
                      ImageConstant.studentBg,
                      fit: BoxFit.cover,
                      height: 1800,
                      width: double.infinity,
                    ),
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 15),
                      child: Row(
                        // mainAxisSize: MainAxisSize.min,
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                widget.subjects.name.toString(),
                                style: const TextStyle(
                                    fontSize: 20,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                              Row(
                                children: [
                                  Text(
                                    "Teacher :",
                                    style: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: ColorConstant.btnColor),
                                  ),
                                  Text(
                                    widget.teacherName.toString(),
                                    style: const TextStyle(
                                        fontSize: 14,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.white),
                                    maxLines: 2,
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                            ],
                          ),
                          // SizedBox(width: 5,),
                          Container(
                            height: 100,
                            width: 100,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(50),
                              color: Colors.grey,
                              image: DecorationImage(
                                  image: NetworkImage(
                                      widget.subjects.image.toString()),
                                  fit: BoxFit.cover),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            ),
            SliverPersistentHeader(
              delegate: _SliverHeaderDelegate(
                minHeight: 130,
                maxHeight: 130,
                child: Container(
                  height: 130,
                  width: double.infinity,
                  color: const Color(0xffD5F1F7),
                  padding:
                      const EdgeInsets.symmetric(horizontal: 20, vertical: 25),
                  child: Center(
                    child: ListView.separated(
                      // physics: NeverScrollableScrollPhysics(),
                      shrinkWrap: true,
                      scrollDirection: Axis.horizontal,
                      itemCount: teacherLmsList.length,
                      itemBuilder: (context, index) {
                        return InkWell(
                          onTap: () {
                            setState(() {
                              selectedIndex = index;
                              status = teacherLmsList[index].status;
                            });
                          },
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              Image.asset(
                                teacherLmsList[index].image.toString(),
                                fit: BoxFit.cover,
                                height: 50,
                              ),
                              const SizedBox(
                                height: 5,
                              ),
                              Text(
                                teacherLmsList[index].name,
                                style: TextStyle(
                                    fontWeight: FontWeight.w500,
                                    fontSize: 16,
                                    color: selectedIndex == index
                                        ? Theme.of(context).primaryColor
                                        : Colors.grey),
                              ),
                            ],
                          ),
                        );
                      },
                      separatorBuilder: (BuildContext context, int index) {
                        return const SizedBox(
                          width: 20,
                        );
                      },
                    ),
                  ),
                ),
              ),
              pinned: true,
            )
          ];
        },
        body: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 10),
          child: getData(status),
        ),
      ),
    );
  }

  Widget getData(String status) {
    if (status == 'discussion') {
      return TeacherDiscussionScreen(
        sectionId: widget.sectionId.toString(),
        subjectId: widget.subjects.id.toString(),
      );
    } else if (status == 'flipClass') {
      return TeacherFlipChapterScreen(
        section_id: widget.sectionId.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'assignment') {
      return TeacherAssignment(
        section_id: widget.sectionId.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'hw') {
      return TeacherHomeworkScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'quiz') {
      return TeacherQuizScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
        class_id: widget.class_id,
      );
    } else if (status == 'workshop') {
      return TeacherWorkshopScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'students') {
      return TeacherLmsStudentScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'mark&grade') {
      return TeacherMarkAndGradeScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else {
      return Container();
    }
  }
}

class _SliverHeaderDelegate extends SliverPersistentHeaderDelegate {
  final double minHeight;
  final double maxHeight;
  final Widget child;

  _SliverHeaderDelegate({
    required this.minHeight,
    required this.maxHeight,
    required this.child,
  });

  @override
  double get minExtent => minHeight;

  @override
  double get maxExtent => maxHeight;

  @override
  Widget build(
      BuildContext context, double shrinkOffset, bool overlapsContent) {
    return SizedBox.expand(child: child);
  }

  @override
  bool shouldRebuild(_SliverHeaderDelegate oldDelegate) {
    return maxHeight != oldDelegate.maxHeight ||
        minHeight != oldDelegate.minHeight ||
        child != oldDelegate.child;
  }
}
*/
