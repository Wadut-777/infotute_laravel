// ignore_for_file: prefer_const_literals_to_create_immutables, prefer_const_constructors

import 'dart:developer';
import 'dart:io';
import 'package:auto_size_text/auto_size_text.dart';
import 'package:badges/badges.dart' as badges;

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/detailLectureScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/lms/Assignment/studentList/AssignmentStudentListResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

import '../../student/sendNotification/sendNotification.dart';

class AssignmentStudentListScreen extends StatefulWidget {
  AssignmentStudentListScreen(
      {Key? key,
      required this.section_id,
      required this.subject_id,
      required this.subjectName,
      required this.title,
      required this.id,
      required this.name})
      : super(key: key);
  String section_id;
  String subject_id;
  String subjectName;
  String title;
  String id;
  String name;

  @override
  State<AssignmentStudentListScreen> createState() =>
      _AssignmentStudentListScreenState();
}

class _AssignmentStudentListScreenState
    extends State<AssignmentStudentListScreen> {
  bool submitted = true;
  bool pending = false;
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    if (widget.name == 'Assignment') {
      fetchStudentList();
    } else if (widget.name == 'Quiz') {
      fetchQuizStudentList();
    } else if (widget.name == 'Homework') {
      fetchHomeworkStudentList();
    } else if (widget.name == 'Workshop') {
      fetchWorkshopStudentList();
    }
    fetchStudentList().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          dataList =
              response.pendingList!.map((item) => item.toJson()).toList() ?? [];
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

  Future<AssignmentStudentListResponse?> fetchStudentList() async {
    AssignmentStudentListResponse? studentList = await context
        .read<TeacherLmsProvider>()
        .getAssignmentStudentList(
            widget.section_id, widget.subject_id, widget.id, fToast, context);
    return studentList;
  }

  Future<AssignmentStudentListResponse?> fetchHomeworkStudentList() async {
    AssignmentStudentListResponse? studentList = await context
        .read<TeacherLmsProvider>()
        .getHomeworkStudentList(
            widget.section_id, widget.subject_id, widget.id, fToast, context);
    return studentList;
  }

  Future<AssignmentStudentListResponse?> fetchQuizStudentList() async {
    AssignmentStudentListResponse? studentList = await context
        .read<TeacherLmsProvider>()
        .getQuizStudentList(
            widget.section_id, widget.subject_id, widget.id, fToast, context);
    return studentList;
  }

  Future<AssignmentStudentListResponse?> fetchWorkshopStudentList() async {
    AssignmentStudentListResponse? studentList = await context
        .read<TeacherLmsProvider>()
        .getWorkshopStudentList(
            widget.section_id, widget.subject_id, widget.id, fToast, context);
    return studentList;
  }

  List dataList = [];

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherLmsProvider>();

    return Container(
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight + 5, 10, 5),
          child: Column(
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
                ],
              ),
              const SizedBox(
                height: 8,
              ),
              Padding(
                padding: const EdgeInsets.only(left: 12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Student List",
                      style: TextStyle(
                          fontWeight: FontWeight.w400,
                          fontSize: 26,
                          color: Colors.white),
                    ),
                    const SizedBox(
                      height: 8,
                    ),
                    Text(
                      "Subject: ${widget.subjectName}",
                      style: const TextStyle(fontSize: 18, color: Colors.white),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 40),
              Center(
                  child: Text(
                widget.title,
                style: const TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.w600,
                    color: Colors.black),
              )),
              const SizedBox(
                height: 20,
              ),
              provider.studentListResponse != null &&
                      provider.studentListResponse.toString().isNotEmpty
                  ? Expanded(
                      flex: 1,
                      child: Column(
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              provider.studentListResponse!.submittedList!
                                      .isNotEmpty
                                  ? badges.Badge(
                                      position: badges.BadgePosition.custom(
                                        top: -10,
                                        end: 0,
                                        start: 0,
                                      ),
                                      badgeAnimation:
                                          const badges.BadgeAnimation.rotation(
                                        animationDuration: Duration(seconds: 1),
                                        colorChangeAnimationDuration:
                                            Duration(seconds: 1),
                                        loopAnimation: false,
                                        curve: Curves.fastOutSlowIn,
                                        colorChangeAnimationCurve:
                                            Curves.easeInCubic,
                                      ),
                                      badgeStyle: badges.BadgeStyle(
                                        shape: badges.BadgeShape.circle,
                                        badgeColor: Colors.green,
                                        padding: const EdgeInsets.all(5),
                                        borderRadius: BorderRadius.circular(4),
                                        elevation: 0,
                                      ),
                                      badgeContent: Center(
                                        child: Text(
                                          provider.studentListResponse!
                                              .submittedList!.length
                                              .toString(),
                                          style: const TextStyle(
                                              color: Colors.black,
                                              fontSize: 12),
                                        ),
                                      ),
                                      child: ElevatedButton(
                                        onPressed: () {
                                          setState(() {
                                            submitted = true;
                                            pending = false;
                                          });
                                        },
                                        style: ElevatedButton.styleFrom(
                                            shape: RoundedRectangleBorder(
                                              borderRadius:
                                                  BorderRadius.circular(10),
                                            ),
                                            backgroundColor: submitted
                                                ? Theme.of(context).primaryColor
                                                : Colors.white,
                                            minimumSize: Size(
                                                MediaQuery.of(context)
                                                        .size
                                                        .width *
                                                    1 /
                                                    2.2,
                                                40)),
                                        child: const Text(
                                          "Submitted",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black),
                                        ),
                                      ),
                                    )
                                  : ElevatedButton(
                                      onPressed: () {
                                        setState(() {
                                          submitted = true;
                                          pending = false;
                                        });
                                      },
                                      style: ElevatedButton.styleFrom(
                                          shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(10),
                                          ),
                                          backgroundColor: submitted
                                              ? Theme.of(context).primaryColor
                                              : Colors.white,
                                          minimumSize: Size(
                                              MediaQuery.of(context)
                                                      .size
                                                      .width *
                                                  1 /
                                                  2.2,
                                              40)),
                                      child: const Text(
                                        "Submitted",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                    ),
                              provider.studentListResponse!.pendingList!
                                      .isNotEmpty
                                  ? badges.Badge(
                                      position: badges.BadgePosition.custom(
                                        top: -10,
                                        end: 0,
                                        start: 0,
                                      ),
                                      badgeAnimation:
                                          const badges.BadgeAnimation.rotation(
                                        animationDuration: Duration(seconds: 1),
                                        colorChangeAnimationDuration:
                                            Duration(seconds: 1),
                                        loopAnimation: false,
                                        curve: Curves.fastOutSlowIn,
                                        colorChangeAnimationCurve:
                                            Curves.easeInCubic,
                                      ),
                                      badgeStyle: badges.BadgeStyle(
                                        shape: badges.BadgeShape.circle,
                                        badgeColor: Colors.red,
                                        padding: const EdgeInsets.all(5),
                                        borderRadius: BorderRadius.circular(4),
                                        elevation: 0,
                                      ),
                                      badgeContent: Center(
                                        child: Text(
                                          provider.studentListResponse!
                                              .pendingList!.length
                                              .toString(),
                                          style: const TextStyle(
                                              color: Colors.black,
                                              fontSize: 12),
                                        ),
                                      ),
                                      child: ElevatedButton(
                                        onPressed: () {
                                          setState(() {
                                            submitted = false;
                                            pending = true;
                                          });
                                        },
                                        style: ElevatedButton.styleFrom(
                                            shape: RoundedRectangleBorder(
                                              borderRadius:
                                                  BorderRadius.circular(10),
                                            ),
                                            backgroundColor: pending
                                                ? Theme.of(context).primaryColor
                                                : Colors.white,
                                            minimumSize: Size(
                                                MediaQuery.of(context)
                                                        .size
                                                        .width *
                                                    1 /
                                                    2.2,
                                                40)),
                                        child: const Text(
                                          "Pending",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black),
                                        ),
                                      ),
                                    )
                                  : ElevatedButton(
                                      onPressed: () {
                                        setState(() {
                                          submitted = false;
                                          pending = true;
                                        });
                                      },
                                      style: ElevatedButton.styleFrom(
                                          shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(10),
                                          ),
                                          backgroundColor: pending
                                              ? Theme.of(context).primaryColor
                                              : Colors.white,
                                          minimumSize: Size(
                                              MediaQuery.of(context)
                                                      .size
                                                      .width *
                                                  1 /
                                                  2.2,
                                              40)),
                                      child: const Text(
                                        "Pending",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                    ),
                            ],
                          ),
                          SizedBox(height: 10),
                          submitted
                              ? Container()
                              : Align(
                                  alignment: Alignment.topRight,
                                  child: ElevatedButton(
                                    onPressed: () async {
                                      await showDialog(
                                        context: context,
                                        builder: (BuildContext context) {
                                          return SendNotificationScreen(
                                            isAll: true,
                                            // sectionId: "9095",
                                            // studentId: ["9095"],
                                            studentId: dataList
                                                .map((student) =>
                                                    student['student_unique_id']
                                                        .toString())
                                                .toList(),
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
                          submitted
                              ? Expanded(
                                  child: provider.studentListResponse!
                                                  .submittedList !=
                                              null &&
                                          provider.studentListResponse!
                                              .submittedList!.isNotEmpty
                                      ? ListView.separated(
                                          shrinkWrap: true,
                                          itemCount: provider
                                              .studentListResponse!
                                              .submittedList!
                                              .length,
                                          itemBuilder: (context, index) {
                                            final submittedData = provider
                                                .studentListResponse!
                                                .submittedList![index];
                                            return Stack(
                                              fit: StackFit.loose,
                                              alignment: Alignment.topRight,
                                              children: [
                                                Card(
                                                  color: Colors.white,
                                                  shape: RoundedRectangleBorder(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            15),
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets
                                                            .fromLTRB(
                                                        10, 15, 8, 15),
                                                    child: Row(
                                                      children: [
                                                        Container(
                                                          height: 60,
                                                          width: 60,
                                                          decoration: BoxDecoration(
                                                              borderRadius:
                                                                  BorderRadius.circular(
                                                                      30),
                                                              image: submittedData
                                                                              .studentImage !=
                                                                          null &&
                                                                      submittedData
                                                                          .studentImage!
                                                                          .isNotEmpty
                                                                  ? DecorationImage(
                                                                      image: NetworkImage(submittedData
                                                                          .studentImage
                                                                          .toString()),
                                                                      fit: BoxFit
                                                                          .cover)
                                                                  : DecorationImage(
                                                                      image:
                                                                          AssetImage(ImageConstant.student),
                                                                      fit: BoxFit.cover)),
                                                        ),
                                                        const SizedBox(
                                                          width: 10,
                                                        ),
                                                        Column(
                                                          crossAxisAlignment:
                                                              CrossAxisAlignment
                                                                  .start,
                                                          children: [
                                                            Text(
                                                              submittedData
                                                                  .studentName
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontSize: 18,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                            ),
                                                            const SizedBox(
                                                              height: 5,
                                                            ),
                                                            Text(
                                                              FormatedDate.getDetailsDate(
                                                                  submittedData
                                                                      .submittedAt
                                                                      .toString()),
                                                              style: const TextStyle(
                                                                  fontSize: 14,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                            )
                                                          ],
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ),
                                                Positioned(
                                                  top: 3,
                                                  right: 3,
                                                  child: Shimmer(
                                                    color: Colors.white,
                                                    child: Container(
                                                      decoration: BoxDecoration(
                                                          color:
                                                              Theme.of(context)
                                                                  .primaryColor,
                                                          borderRadius:
                                                              const BorderRadius
                                                                      .only(
                                                                  topRight: Radius
                                                                      .circular(
                                                                          15),
                                                                  topLeft: Radius
                                                                      .circular(
                                                                          5),
                                                                  bottomLeft: Radius
                                                                      .circular(
                                                                          5))),
                                                      padding: const EdgeInsets
                                                              .symmetric(
                                                          vertical: 2,
                                                          horizontal: 20),
                                                      child: submittedData
                                                                  .maxScore ==
                                                              '0'
                                                          ? const Text(
                                                              "N/A Marks",
                                                              style: TextStyle(
                                                                  fontSize: 12,
                                                                  color: Colors
                                                                      .white,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500),
                                                            )
                                                          : Text(
                                                              "${submittedData.markObtained}/${submittedData.maxScore}",
                                                              style: const TextStyle(
                                                                  fontSize: 12,
                                                                  color: Colors
                                                                      .white,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500),
                                                            ),
                                                    ),
                                                  ),
                                                ),
                                                Positioned(
                                                  bottom: 10,
                                                  right: 15,
                                                  child: ElevatedButton(
                                                    onPressed: () {
                                                      if (submittedData
                                                              .answerType ==
                                                          'word') {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder: (context) =>
                                                                    DetailLectureScreen(
                                                                        data: submittedData
                                                                            .studentAnswer
                                                                            .toString())));
                                                      } else {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder: (context) => AttachmentFileScreen(
                                                                    url: submittedData
                                                                        .studentAnswer
                                                                        .toString(),
                                                                    isShow:
                                                                        true)));
                                                      }
                                                    },
                                                    style: ElevatedButton
                                                        .styleFrom(
                                                            backgroundColor:
                                                                Theme.of(
                                                                        context)
                                                                    .primaryColor,
                                                            shape:
                                                                RoundedRectangleBorder(
                                                              borderRadius:
                                                                  BorderRadius
                                                                      .circular(
                                                                          20),
                                                            ),
                                                            padding:
                                                                const EdgeInsets
                                                                        .symmetric(
                                                                    horizontal:
                                                                        20,
                                                                    vertical:
                                                                        10)),
                                                    child: const Text(
                                                      "VIEW",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 14,
                                                          color: Colors.white),
                                                    ),
                                                  ),
                                                ),
                                              ],
                                            );
                                          },
                                          separatorBuilder:
                                              (BuildContext context,
                                                  int index) {
                                            return const SizedBox(
                                              height: 15,
                                            );
                                          },
                                        )
                                      : Center(
                                          child: Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.center,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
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
                              : Expanded(
                                  child: provider.studentListResponse!
                                                  .pendingList !=
                                              null &&
                                          provider.studentListResponse!
                                              .pendingList!.isNotEmpty
                                      ? ListView.separated(
                                          shrinkWrap: true,
                                          itemCount: provider
                                              .studentListResponse!
                                              .pendingList!
                                              .length,
                                          itemBuilder: (context, index) {
                                            final pendingData = provider
                                                .studentListResponse!
                                                .pendingList![index];
                                            return Stack(
                                              fit: StackFit.loose,
                                              alignment: Alignment.topRight,
                                              children: [
                                                Card(
                                                  color: Colors.white,
                                                  shape: RoundedRectangleBorder(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            15),
                                                  ),
                                                  child: Padding(
                                                    padding: EdgeInsets.only(
                                                        top: 20, left: 20),
                                                    child: Column(
                                                      children: [
                                                        Row(
                                                          children: [
                                                            Container(
                                                              height: 60,
                                                              width: 60,
                                                              decoration: BoxDecoration(
                                                                  borderRadius:
                                                                      BorderRadius
                                                                          .circular(
                                                                              30),
                                                                  image: pendingData.studentImage != null &&
                                                                          pendingData
                                                                              .studentImage!
                                                                              .isNotEmpty
                                                                      ? DecorationImage(
                                                                          image: NetworkImage(pendingData
                                                                              .studentImage
                                                                              .toString()),
                                                                          fit: BoxFit
                                                                              .cover)
                                                                      : DecorationImage(
                                                                          image:
                                                                              AssetImage(ImageConstant.student),
                                                                          fit: BoxFit.cover)),
                                                            ),
                                                            const SizedBox(
                                                                width: 10),
                                                            Expanded(
                                                              child:
                                                                  AutoSizeText(
                                                                pendingData
                                                                    .studentName
                                                                    .toString(),
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        18,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .black),
                                                                maxLines: 1,
                                                              ),
                                                            ),
                                                          ],
                                                        ),
                                                        Align(
                                                          alignment: Alignment
                                                              .bottomRight,
                                                          child: TextButton(
                                                              onPressed:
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
                                                                          pendingData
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
                                                                style:
                                                                    TextStyle(
                                                                  color: Theme.of(
                                                                          context)
                                                                      .primaryColor,
                                                                  fontSize: 12,
                                                                ),
                                                              )),
                                                        )
                                                      ],
                                                    ),
                                                  ),
                                                ),
                                                Positioned(
                                                  top: 3,
                                                  right: 3,
                                                  child: Shimmer(
                                                    color: Colors.white,
                                                    child: Container(
                                                      decoration: BoxDecoration(
                                                          color: ColorConstant
                                                              .btnColor,
                                                          borderRadius: const BorderRadius
                                                                  .only(
                                                              topRight: Radius
                                                                  .circular(15),
                                                              topLeft: Radius
                                                                  .circular(5),
                                                              bottomLeft: Radius
                                                                  .circular(
                                                                      5))),
                                                      padding: const EdgeInsets
                                                              .symmetric(
                                                          vertical: 2,
                                                          horizontal: 20),
                                                      child: const Text(
                                                        "Not Attempted",
                                                        style: TextStyle(
                                                            fontSize: 12,
                                                            color: Colors.white,
                                                            fontWeight:
                                                                FontWeight
                                                                    .w500),
                                                      ),
                                                    ),
                                                  ),
                                                ),
                                              ],
                                            );
                                          },
                                          separatorBuilder:
                                              (BuildContext context,
                                                  int index) {
                                            return const SizedBox(
                                              height: 15,
                                            );
                                          },
                                        )
                                      : Center(
                                          child: Column(
                                            mainAxisAlignment:
                                                MainAxisAlignment.center,
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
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
                        ],
                      ),
                    )
                  : Center(
                      child: CustomLoader(),
                    ),
            ],
          ),
        ),
      ),
    );
  }
}
