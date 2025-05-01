// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/searching/SearchingResponse.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsTeacher/hrmsTeacherMytaskschedule.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../../../constant/color/colorConstant.dart';
import '../../../../../../constant/images/imageConstant.dart';
import '../../../../../../constant/loader/customLoader.dart';
import '../../../../../../constant/seprator/mySeprator.dart';
import '../../../../../../model/teacherHome.dart';
import '../../../../../../provider/staff/HRMS/HrmsTeacher/staffHrmsTeacherProvider.dart';

class ClassScheduleScreen extends StatefulWidget {
  ClassScheduleScreen({super.key, required this.userList});
  TeacherStafffUserList userList;

  @override
  State<ClassScheduleScreen> createState() => _ClassScheduleScreenState();
}

class _ClassScheduleScreenState extends State<ClassScheduleScreen> {
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  late FToast fToast;

  HrmsTeacherMyTaskScheduleResponse? hrmsTeacherMyTaskScheduleResponse;
  List teacherDataList = [];
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo();
    fetchHrmsTeacher();
    fetchTeacherInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          hrmsTeacherMyTaskScheduleResponse = response;
        });
      }
    });
    setState(() {});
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

  Future<HrmsTeacherMyTaskScheduleResponse?> fetchTeacherInfo() async {
    HrmsTeacherMyTaskScheduleResponse? response = await context
        .read<StaffHrmsTeacherProvider>()
        .getHrmsTeacherMyTaskSchedule(
            context, fToast, finalDate, widget.userList.uniqueId);
    return response;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: hrmsTeacherMyTaskScheduleResponse != null &&
              hrmsTeacherMyTaskScheduleResponse.toString().isNotEmpty
          ? Column(
              children: [
                Container(
                  height: 180,
                  decoration: BoxDecoration(
                    image: DecorationImage(
                        image: AssetImage(ImageConstant.studentBg),
                        fit: BoxFit.cover),
                  ),
                  padding: const EdgeInsets.symmetric(horizontal: 15),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.end,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Card(
                        elevation: 5,
                        shadowColor: Colors.black54,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        ),
                        color: Colors
                            .blue.shade400, //Theme.of(context).primaryColor,
                        child: Padding(
                          padding: const EdgeInsets.symmetric(
                              vertical: 15, horizontal: 15),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Container(
                                height: 70,
                                width: 70,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(35),
                                  // color: Colors.grey,
                                  border:
                                      Border.all(color: Colors.white, width: 2),
                                  image: widget.userList.image
                                              .toString()
                                              .isNotEmpty &&
                                          widget.userList.image != null
                                      ? DecorationImage(
                                          image: NetworkImage(
                                              widget.userList.image.toString()),
                                          fit: BoxFit.cover,
                                          alignment: Alignment.center)
                                      : DecorationImage(
                                          image:
                                              AssetImage(ImageConstant.teacher),
                                          fit: BoxFit.cover),
                                ),
                              ),
                              const SizedBox(
                                width: 8,
                              ),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    AutoSizeText(
                                      widget.userList.name,
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.white),
                                      maxLines: 1,
                                      minFontSize: 16,
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceBetween,
                                      children: [
                                        Row(
                                          mainAxisAlignment:
                                              MainAxisAlignment.center,
                                          children: [
                                            const Text(
                                              "UId:",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w400,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            Text(
                                              widget.userList.uniqueId
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  fontWeight: FontWeight.w400,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                        /*  const SizedBox(
                                        width: 8,
                                      ),*/
                                        Row(
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceBetween,
                                          children: [
                                            Image.asset(
                                              ImageConstant.phone,
                                              height: 20,
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            Text(
                                              (teacherDataList.isNotEmpty)
                                                  ? '${teacherDataList[0].userPhone}'
                                                  : '',
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w400,
                                                  fontSize: 14,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                      TextButton(
                        style: TextButton.styleFrom(padding: EdgeInsets.zero),
                        onPressed: () async {
                          // context.read<ClassScheduleProvider>().changeDate(context);
                          DateTime? pickDate = await showDatePicker(
                              context: context,
                              initialDate: DateTime.now(),
                              firstDate: DateTime(1995),
                              lastDate: DateTime(2100),
                              builder: (BuildContext context, Widget? child) {
                                return Theme(
                                  data: ThemeData.dark().copyWith(
                                    colorScheme:
                                    const ColorScheme.dark(
                                      primary: Color(0xff0086C8),
                                      onPrimary: Colors.white,
                                      surface: Colors.white,
                                      onSurface: Colors.black,
                                    ),
                                    dialogBackgroundColor:
                                    Colors.white,
                                  ),
                                  child: child!,
                                );
                              });
                          if (pickDate != null) {
                            setState(() {
                              finalDate =
                                  DateFormat("yyyy-MM-dd").format(pickDate);
                            });
                          }
                        },
                        child: Row(
                          children: [
                            Text(
                              finalDate,
                              style: const TextStyle(
                                  color: Colors.white, fontSize: 16),
                            ),
                            const SizedBox(
                              width: 3,
                            ),
                            const Icon(
                              Icons.calendar_today_outlined,
                              color: Colors.white,
                              size: 20,
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
                FutureBuilder(
                    future: context
                        .read<StaffHrmsTeacherProvider>()
                        .getHrmsTeacherMyTaskSchedule(context, fToast,
                            finalDate, widget.userList.uniqueId),
                    builder: (context, snapshot) {
                      if (snapshot.connectionState == ConnectionState.waiting) {
                        // display a loader while data is being fetched
                        return Center(
                          child: CustomLoader(),
                        );
                      } else if (snapshot.hasError) {
                        // handle error
                        print("Error: ${snapshot.error}");
                        return Center(
                          child: Text(''),
                        );
                      } else {
                        final teacherData = snapshot.data!.todayClasses;

                        return Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const SizedBox(
                                height: 15,
                              ),
                              teacherData != null && teacherData.isNotEmpty
                                  ? SizedBox(
                                      height: 160,
                                      child: ListView.separated(
                                        padding: EdgeInsets.symmetric(
                                            horizontal: 10),
                                        shrinkWrap: true,
                                        scrollDirection: Axis.horizontal,
                                        itemCount: teacherData.length,
                                        itemBuilder: (context, index) {
                                          return Container(
                                            width: 170,
                                            height: 150,
                                            decoration: BoxDecoration(
                                              color: ColorConstant.cardbg,
                                              borderRadius:
                                                  BorderRadius.circular(15),
                                            ),
                                            child: Padding(
                                              padding:
                                                  const EdgeInsets.all(8.0),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.center,
                                                children: [
                                                  Row(
                                                    children: [
                                                      Container(
                                                        height: 20,
                                                        width: 2,
                                                        color: Colors.yellow,
                                                      ),
                                                      SizedBox(width: 20),
                                                      Align(
                                                        alignment:
                                                            Alignment.center,
                                                        child: Text(
                                                          teacherData[index]
                                                              .periodName
                                                              .toString(),
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w400,
                                                              fontSize: 16,
                                                              color: Colors
                                                                  .black54),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  SizedBox(
                                                    height: 5,
                                                  ),
                                                  Text(
                                                    teacherData[index]
                                                        .name
                                                        .toString(),
                                                    style: TextStyle(
                                                        fontSize: 15,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.black),
                                                    textAlign: TextAlign.center,
                                                  ),
                                                  SizedBox(
                                                    height: 8,
                                                  ),
                                                  Spacer(),
                                                  Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Row(
                                                        children: [
                                                          Text(
                                                            "Class: $className",
                                                            style: TextStyle(
                                                                fontSize: 10,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                            textAlign: TextAlign
                                                                .center,
                                                            softWrap: true,
                                                            maxLines: 1,
                                                            overflow:
                                                                TextOverflow
                                                                    .ellipsis,
                                                          ),
                                                          Text(
                                                            teacherData[index]
                                                                .todayClassClass,
                                                            style: TextStyle(
                                                                fontSize: 10,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                color: Colors
                                                                    .grey),
                                                            textAlign: TextAlign
                                                                .center,
                                                            softWrap: true,
                                                            maxLines: 1,
                                                            overflow:
                                                                TextOverflow
                                                                    .ellipsis,
                                                          ),
                                                        ],
                                                      ),
                                                      Row(
                                                        children: [
                                                          Text(
                                                            "Section: $sessionName",
                                                            style: TextStyle(
                                                                fontSize: 10,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                            textAlign: TextAlign
                                                                .center,
                                                            softWrap: true,
                                                            maxLines: 1,
                                                            overflow:
                                                                TextOverflow
                                                                    .ellipsis,
                                                          ),
                                                          Text(
                                                            teacherData[index]
                                                                .sectionCode
                                                                .toString(),
                                                            style: TextStyle(
                                                                fontSize: 10,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                            textAlign: TextAlign
                                                                .center,
                                                            softWrap: true,
                                                            maxLines: 1,
                                                            overflow:
                                                                TextOverflow
                                                                    .ellipsis,
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                  SizedBox(
                                                    height: 10,
                                                  ),
                                                  MySeparator(),
                                                  SizedBox(
                                                    height: 10,
                                                  ),
                                                  Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Row(
                                                        children: [
                                                          Icon(
                                                            Icons
                                                                .watch_later_outlined,
                                                            color: Colors.green,
                                                            size: 18,
                                                          ),
                                                          Text(
                                                            FormatedDate.getTime(
                                                                teacherData[
                                                                        index]
                                                                    .startTime
                                                                    .toString()),
                                                            style: TextStyle(
                                                                color: Colors
                                                                    .green,
                                                                fontSize: 12),
                                                          )
                                                        ],
                                                      ),
                                                      Row(
                                                        children: [
                                                          Icon(
                                                            Icons
                                                                .watch_later_outlined,
                                                            color: Colors.red,
                                                            size: 18,
                                                          ),
                                                          Text(
                                                            FormatedDate.getTime(
                                                                teacherData[
                                                                        index]
                                                                    .endTime
                                                                    .toString()),
                                                            style: TextStyle(
                                                                color:
                                                                    Colors.red,
                                                                fontSize: 12),
                                                          )
                                                        ],
                                                      ),
                                                      SizedBox(
                                                        height: 8,
                                                      ),
                                                    ],
                                                  ),
                                                  SizedBox(
                                                    height: 5,
                                                  ),
                                                ],
                                              ),
                                            ),
                                          );
                                        },
                                        separatorBuilder:
                                            (BuildContext context, int index) {
                                          return Row(
                                            children: [
                                              SizedBox(
                                                width: 12,
                                              ),
                                              Container(
                                                width: 1,
                                                height: 160,
                                                color: Colors.black54,
                                              ),
                                              SizedBox(
                                                width: 12,
                                              ),
                                            ],
                                          );
                                        },
                                      ),
                                    )
                                  : Column(
                                      children: [
                                        const SizedBox(
                                          height: 20,
                                        ),
                                        Text(
                                          "No Classes Available Due to ${snapshot.data!.holiday}",
                                          style: const TextStyle(
                                              fontSize: 18,
                                              color: Colors.black),
                                          textAlign: TextAlign.center,
                                        ),
                                        const SizedBox(
                                          height: 20,
                                        ),
                                      ],
                                    ),
                              const SizedBox(
                                height: 15,
                              ),
                              /*Container(
                                  decoration: const BoxDecoration(
                                      color: Color(0xffC5E0EB),
                                      border: Border.symmetric(
                                          horizontal:
                                              BorderSide(color: Colors.black))),
                                  child: TabBar(
                                    controller: _tabController,
                                    indicator: BoxDecoration(
                                        color: Theme.of(context).primaryColor),
                                    tabs: const [
                                      Tab(
                                        child: Text(
                                          "Notification",
                                          style: TextStyle(color: Colors.black),
                                        ),
                                      ),
                                      Tab(
                                        child: Text(
                                          "Alert",
                                          style: TextStyle(color: Colors.black),
                                        ),
                                      )
                                    ],
                                  ),
                                ),
                                Expanded(
                                  child: TabBarView(
                                    controller: _tabController,
                                    children: const [
                                      ScheduleNotification(),
                                      ScheduleAlert(),
                                    ],
                                  ),
                                ),*/
                            ],
                          ),
                        );
                      }
                    }),
              ],
            )
          : Center(child: CustomLoader()),
      // ),
    );
  }
}
