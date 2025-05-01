// ignore_for_file: prefer_const_constructors, unrelated_type_equality_checks, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:badges/badges.dart' as badge;
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/studentCalendarProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:intl/intl.dart';
import 'package:month_year_picker/month_year_picker.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

class SchoolCalendarScreen extends StatefulWidget {
  SchoolCalendarScreen({Key? key}) : super(key: key);
  static String routeName = 'SchoolCalendarScreen';
  // Students? students;

  @override
  State<SchoolCalendarScreen> createState() => _SchoolCalendarScreenState();
}

class _SchoolCalendarScreenState extends State<SchoolCalendarScreen> {
  bool event = true;
  bool notice = false;
  bool holiday = false;
  bool isShow = false;
  late bool isMulti;
  Students? _selectedStudent;
  List<Students>? students;
  ParentResponse? parentResponse;
  String finalDate = DateFormat("MM/yyyy").format(DateTime.now());
  late FToast fToast;
  int _openIndex = -1;
  DateTime? _selected;

  @override
  void initState() {
    // print("student in school calendar>>${widget.students!.unique_id}");
    fToast = FToast();
    fToast.init(context);
    getData();
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          students = parentResponse!.students;
          _selectedStudent = students![0];
          // _updateGridScreen();
        });
      }
    });
    setState(() {});

    super.initState();
  }

  Future<ParentResponse?> fetchParentInfo() async {
    ParentResponse? response = await context
        .read<ParentDashboardProvider>()
        .getParentInfo(fToast, context);
    return response;
  }

  void getData() async {
    SharedPreferences preferences = await SharedPreferences.getInstance();
    if(preferences.getBool(ServiceConstant.multi) != null) {
      setState(() {
        isMulti = preferences.getBool(ServiceConstant.multi)!;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // leading: GestureDetector(
        //   onTap: () {
        //     Navigator.pushAndRemoveUntil(
        //         context,
        //         MaterialPageRoute(builder: (context) => HomeScreen()),
        //         (route) => false);
        //   },
        //   child: Icon(Icons.arrow_back),
        // ),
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
            icon: parentResponse != null &&
                parentResponse!.parents!.pushNotificationCount != null &&
                parentResponse!.parents!.pushNotificationCount != "0"
                ? badge.Badge(
              // Use the value of push_notification_count from the parentResponse to set the badge count
              badgeContent: Text(
                parentResponse!.parents!.pushNotificationCount
                    .toString() ??
                    '',
                style: const TextStyle(
                    color: Colors.white,
                    fontSize: 10,
                    fontWeight: FontWeight.w500),
              ),
              badgeStyle: badge.BadgeStyle(
                shape: badge.BadgeShape.circle,
                badgeColor: Colors.red,
                borderRadius: BorderRadius.circular(4),
                elevation: 0,
              ),
              position: badge.BadgePosition.topEnd(top: -8, end: -8),
              child: const Icon(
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
      body: Column(
        children: [
          Stack(
            // alignment: Alignment.topCenter,
            children: [
              Container(
                color: Theme.of(context).primaryColor,
                // padding: const EdgeInsets.symmetric(vertical: 10),
                child: Image.asset(
                  ImageConstant.studentBg,
                  fit: BoxFit.cover,
                  height: 200,
                  width: double.infinity,
                ),
              ),
              Positioned(
                child: Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 35,
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            event
                                ? "Events"
                                : notice
                                    ? "Notice"
                                    : "Holidays",
                            style: const TextStyle(
                                fontWeight: FontWeight.w700,
                                fontSize: 25,
                                color: Colors.white),
                          ),
                          /*  isMulti
                              ? PopupMenuButton<Students>(
                                  offset: const Offset(0, -15),
                                  onSelected: (student) {
                                    setState(() {
                                      _selectedStudent = student;
                                      // _updateGridScreen();
                                    });
                                  },
                                  color: Colors
                                      .transparent, //Theme.of(context).primaryColor,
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
                                )
                              : CustomLoader(),*/
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          InkWell(
                            onTap: () {
                              setState(() {
                                notice = true;
                                event = false;
                                holiday = false;
                              });
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.notice_icon,
                                  fit: BoxFit.cover,
                                  height: 50,
                                  color: Colors.white,
                                ),
                                const Text(
                                  "Notice",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ),
                          InkWell(
                            onTap: () {
                              setState(() {
                                notice = false;
                                event = true;
                                holiday = false;
                              });
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.event_icon,
                                  fit: BoxFit.cover,
                                  height: 50,
                                  color: Colors.white,
                                ),
                                const Text(
                                  "Events",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ),
                          InkWell(
                            onTap: () {
                              setState(() {
                                notice = false;
                                event = false;
                                holiday = true;
                              });
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.holidays_icon,
                                  fit: BoxFit.cover,
                                  height: 50,
                                  color: Colors.white,
                                ),
                                const Text(
                                  "Holidays",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      Row(
                        children: [
                          TextButton(
                            onPressed: () async {
                              // _openDatePicker(context);
                              final selected = await showMonthYearPicker(
                                context: context,
                                initialDate: _selected ?? DateTime.now(),
                                firstDate: DateTime(2019),
                                lastDate: DateTime(2030),
                                // locale: localeObj,
                              );
                              if (selected != null) {
                                setState(() {
                                  _selected = selected;
                                  finalDate =
                                      DateFormat("MM/yyyy").format(_selected!);
                                });
                              }
                              print("selected Date>>${finalDate}");
                            },
                            child: Row(
                              children: [
                                Text(
                                  finalDate,
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w400,
                                      fontSize: 16,
                                      color: Colors.white),
                                ),
                                const Icon(
                                  Icons.calendar_today_outlined,
                                  size: 25,
                                  color: Colors.white,
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
          if (event)
            FutureBuilder(
              future: context
                  .read<StudentCalendarProvider>()
                  .getCalendarEvents(finalDate, fToast, context),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  // display a loader while data is being fetched
                  return Center(
                    child: CustomLoader(),
                  );
                } else if (snapshot.hasError) {
                  // handle error
                  return const Center(
                    child: Text(''),
                  );
                } else {
                  final calendarData = snapshot.data!.calendar;

                  if (snapshot.data!.calendar!.isNotEmpty &&
                      snapshot.data!.calendar != null) {
                    return Expanded(
                      child: ListView.separated(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 10, vertical: 15),
                          itemBuilder: (context, index) {
                            return Container(
                              width: double.infinity,
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 15, vertical: 25),
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(15),
                                color: const Color(0xffDEEEF7),
                              ),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    "${FormatedDate.getMonthDate(calendarData[index].events![0].start_date.toString())} - ${FormatedDate.getMonthDate(calendarData[index].events![0].end_date.toString())}",
                                    style: TextStyle(
                                        fontSize: 20,
                                        fontWeight: FontWeight.w500,
                                        color: Theme.of(context).primaryColor),
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                  Row(
                                    children: [
                                      const Icon(
                                        Icons.watch_later_outlined,
                                        color: Colors.green,
                                        size: 15,
                                      ),
                                      const SizedBox(
                                        width: 3,
                                      ),
                                      Text(
                                        FormatedDate.getTime(calendarData[index]
                                            .events![0]
                                            .start_time
                                            .toString()),
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      const Icon(
                                        Icons.watch_later_outlined,
                                        color: Colors.red,
                                        size: 15,
                                      ),
                                      const SizedBox(
                                        width: 3,
                                      ),
                                      Text(
                                        FormatedDate.getTime(calendarData[index]
                                            .events![0]
                                            .end_time
                                            .toString()),
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                    ],
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                  Text(
                                    calendarData[index]
                                        .events![0]
                                        .title
                                        .toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 18,
                                        color: Colors.black),
                                  ),
                                  const SizedBox(
                                    height: 8,
                                  ),
                                  Row(
                                    children: [
                                      const Icon(
                                        Icons.circle,
                                        size: 10,
                                        color: Colors.red,
                                      ),
                                      const SizedBox(
                                        width: 5,
                                      ),
                                      Expanded(
                                        child: Text(
                                          calendarData[index]
                                              .events![0]
                                              .description
                                              .toString(),
                                          style: const TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w400,
                                              color: Colors.grey),
                                        ),
                                      ),
                                    ],
                                  ),
                                ],
                              ),
                            );
                          },
                          separatorBuilder: (context, item) {
                            return const SizedBox(
                              height: 15,
                            );
                          },
                          itemCount: calendarData!.length),
                    );
                  } else {
                    return SizedBox(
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
                              "No Event Available",
                              style: TextStyle(
                                  fontSize: 14,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.grey),
                            ),
                          ],
                        ),
                      ),
                    );
                  }
                }
              },
            ),
          if (notice)
            FutureBuilder(
              future: context
                  .read<StudentCalendarProvider>()
                  .getCalendarNotices(finalDate, fToast, context),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  // display a loader while data is being fetched
                  return Center(
                    child: CustomLoader(),
                  );
                } else if (snapshot.hasError) {
                  // handle error
                  return Center(
                    child: Text('Error: ${snapshot.error}'),
                  );
                } else {
                  log("notice parent....");
                  final noticeData = snapshot.data!.calendar;

                  if (snapshot.data!.calendar!.isNotEmpty &&
                      snapshot.data!.calendar != null) {
                    log("plusss ${noticeData!.length}, ${noticeData[0].notices!.length}");

                    return Expanded(
                      child: ListView.separated(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 10, vertical: 15),
                        itemCount: noticeData.length,
                        itemBuilder: (context, index) {
                          /*List? calendarData = noticeData[index].notices;
                          log("calendarData ${calendarData![index].start_date}");
                          log("plusss dggdg ${noticeData[index].notices!.length}");*/

                          return Container(
                            width: double.infinity,
                            // padding: const EdgeInsets.fromLTRB(15, 25, 0, 15),
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(15),
                              color: const Color(0xffDEEEF7),
                            ),
                            child: ListView.separated(
                              physics: NeverScrollableScrollPhysics(),
                              itemCount: noticeData[index].notices!.length,
                              shrinkWrap: true,
                              itemBuilder: (context, i) {
                                return Padding(
                                  padding:
                                      const EdgeInsets.fromLTRB(15, 25, 0, 15),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        "${FormatedDate.getMonthDate(noticeData[index].notices![i].start_date.toString())} - ${FormatedDate.getMonthDate(noticeData[index].notices![i].end_date.toString())}",
                                        style: TextStyle(
                                            fontSize: 20,
                                            fontWeight: FontWeight.w500,
                                            color:
                                                Theme.of(context).primaryColor),
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Text(
                                        noticeData[index]
                                            .notices![i]
                                            .title
                                            .toString(),
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 18,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Row(
                                        children: [
                                          const Icon(
                                            Icons.circle,
                                            size: 10,
                                            color: Colors.red,
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Expanded(
                                            child: Text(
                                              noticeData[index]
                                                  .notices![i]
                                                  .description
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight: FontWeight.w400,
                                                  color: Colors.grey),
                                              maxLines: 3,
                                              softWrap: true,
                                              overflow: TextOverflow.ellipsis,
                                            ),
                                          ),
                                        ],
                                      ),
                                      noticeData[index]
                                                  .notices![i]
                                                  .attachment!
                                                  .isNotEmpty &&
                                              noticeData[index]
                                                      .notices![i]
                                                      .attachment !=
                                                  null
                                          ? Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment.end,
                                              children: [
                                                InkWell(
                                                  onTap: () {
                                                    setState(() {
                                                      _openIndex =
                                                          (_openIndex == index)
                                                              ? -1
                                                              : index;
                                                      isShow = !isShow;
                                                    });
                                                  },
                                                  child: Container(
                                                    padding: const EdgeInsets
                                                            .symmetric(
                                                        horizontal: 10,
                                                        vertical: 10),
                                                    decoration: BoxDecoration(
                                                      borderRadius:
                                                          const BorderRadius
                                                              .only(
                                                        topLeft:
                                                            Radius.circular(15),
                                                        bottomLeft:
                                                            Radius.circular(15),
                                                      ),
                                                      color: Theme.of(context)
                                                          .primaryColor,
                                                    ),
                                                    child: Text(
                                                      (_openIndex == index)
                                                          ? "Show Less"
                                                          : "Show More",
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 14,
                                                          color: Colors.white),
                                                    ),
                                                  ),
                                                ),
                                              ],
                                            )
                                          : Container(),
                                      const SizedBox(
                                        height: 5,
                                      ),
                                      if (_openIndex == index)
                                        Center(
                                          child: ElevatedButton(
                                            onPressed: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          AttachmentFileScreen(
                                                            url: noticeData[
                                                                    index]
                                                                .notices![i]
                                                                .attachment
                                                                .toString(),
                                                            isShow: true,
                                                          )));
                                            },
                                            style: ElevatedButton.styleFrom(
                                                backgroundColor:
                                                    const Color(0xffA4D3E2),
                                                minimumSize: Size(
                                                    MediaQuery.of(context)
                                                            .size
                                                            .width /
                                                        1.5,
                                                    40)),
                                            child: const Text("ATTACHMENT"),
                                          ),
                                        ),
                                      /* Row(
                                      children: [
                                        const Text(
                                          "Publish To:",
                                          style: TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w400,
                                              color: Colors.black),
                                        ),
                                        const SizedBox(
                                          width: 2,
                                        ),
                                        Text(
                                          noticeData[index]
                                              .notices![0]
                                              .published_to
                                              .toString()
                                              .replaceAll(
                                                  RegExp(r'[\[\]""]'), ''),
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 14,
                                              color: Colors.black),
                                        ),
                                      ],
                                    ),*/
                                    ],
                                  ),
                                );
                              },
                              separatorBuilder:
                                  (BuildContext context, int index) {
                                return Column(
                                  children: [
                                    SizedBox(height: 10),
                                    MySeparator(
                                      color: Colors.grey,
                                    ),
                                    SizedBox(height: 15),
                                  ],
                                );
                              },
                            ),
                          );
                        },
                        separatorBuilder: (context, item) {
                          return const SizedBox(
                            height: 15,
                          );
                        },
                      ),
                    );
                  } else {
                    return Expanded(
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
                                "No Notice Available",
                                style: TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.grey),
                              ),
                            ],
                          ),
                        ),
                      ),
                    );
                  }
                }
              },
            ),
          if (holiday)
            FutureBuilder(
              future: context
                  .read<StudentCalendarProvider>()
                  .getCalendarHolidays(finalDate, fToast, context),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  // display a loader while data is being fetched
                  return Expanded(
                    child: Center(
                      child: CustomLoader(),
                    ),
                  );
                } else if (snapshot.hasError) {
                  // handle error
                  print("Error: ${snapshot.error}");
                  return Center(
                    child: Text(''),
                  );
                } else {
                  final holidayData = snapshot.data!.calendar;

                  if (snapshot.data!.calendar!.isNotEmpty &&
                      snapshot.data!.calendar != null) {
                    return Expanded(
                      child: ListView.separated(
                          shrinkWrap: true,
                          padding: const EdgeInsets.symmetric(
                              horizontal: 10, vertical: 15),
                          itemBuilder: (context, index) {
                            return Container(
                              width: double.infinity,
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 15, vertical: 25),
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(15),
                                color: const Color(0xffDEEEF7),
                              ),
                              child: ListView.separated(
                                itemCount: holidayData[index].holidays!.length,
                                shrinkWrap: true,
                                physics: NeverScrollableScrollPhysics(),
                                itemBuilder: (context, i) {
                                  return Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        "${FormatedDate.getMonthDate(holidayData[index].holidays![i].start_date.toString())} - ${FormatedDate.getMonthDate(holidayData[index].holidays![i].end_date.toString())}",
                                        style: TextStyle(
                                            fontSize: 20,
                                            fontWeight: FontWeight.w500,
                                            color:
                                                Theme.of(context).primaryColor),
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Text(
                                        holidayData[index]
                                            .holidays![i]
                                            .title
                                            .toString(),
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 18,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Row(
                                        children: [
                                          const Icon(
                                            Icons.circle,
                                            size: 10,
                                            color: Colors.red,
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Text(
                                            holidayData[index]
                                                .holidays![i]
                                                .description
                                                .toString(),
                                            style: const TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                                color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                    ],
                                  );
                                },
                                separatorBuilder: (context, i) {
                                  return Column(
                                    children: [
                                      SizedBox(height: 10),
                                      MySeparator(
                                        color: Colors.grey,
                                      ),
                                      SizedBox(height: 15),
                                    ],
                                  );
                                },
                              ),
                            );
                          },
                          separatorBuilder: (context, item) {
                            return const MySeparator(
                              color: Colors.grey,
                            );
                          },
                          itemCount: holidayData!.length),
                    );
                  } else {
                    return Expanded(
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
                                "No Holiday Available",
                                style: TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.grey),
                              ),
                            ],
                          ),
                        ),
                      ),
                    );
                  }
                }
              },
            ),
        ],
      ),
    );
  }
}
