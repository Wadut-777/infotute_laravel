// ignore_for_file: prefer_const_constructors

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/widget/scheduleAlert.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/widget/scheduleNotification.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../notification/notificationScreen.dart';

class ScheduleScreen extends StatefulWidget {
  ScheduleScreen({Key? key}) : super(key: key);
  // Students students;

  @override
  State<ScheduleScreen> createState() => _ScheduleScreenState();
}

class _ScheduleScreenState extends State<ScheduleScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;
  late FToast fToast;
  late bool isMulti;
  ParentResponse? parentResponse;
  List<Students>? students;
  Students? _selectedStudent;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());

  @override
  void initState() {
    _tabController = TabController(length: 2, vsync: this);
    fToast = FToast();
    fToast.init(context);
    getData();
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          students = parentResponse!.students;
          _selectedStudent = students![0];
        });
      }
    });
    setState(() {});
    super.initState();
  }

  void getData() async {
    SharedPreferences preferences = await SharedPreferences.getInstance();
    setState(() {
      isMulti = preferences.getBool(ServiceConstant.multi)!;
    });
  }

  Future<ParentResponse?> fetchParentInfo() async {
    ParentResponse? response = await context
        .read<ParentDashboardProvider>()
        .getParentInfo(fToast, context);
    return response;
  }

  @override
  Widget build(BuildContext context) {
    // final  provider = context.watch<ClassScheduleProvider>();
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
      body: _selectedStudent != null && _selectedStudent.toString().isNotEmpty
          ? Column(
              children: [
                Container(
                  height: 200,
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
                      Stack(
                        fit: StackFit.loose,
                        clipBehavior: Clip.none,
                        alignment: Alignment.topLeft,
                        children: [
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
                              child: Center(
                                child: Column(
                                  // crossAxisAlignment: CrossAxisAlignment.center,

                                  children: [
                                    Padding(
                                      padding: const EdgeInsets.only(left: 40),
                                      child: AutoSizeText(
                                        "${_selectedStudent!.details!.student_first_name.toString()} ${_selectedStudent!.details!.student_last_name.toString()}",
                                        style: const TextStyle(
                                            fontSize: 20,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.white),
                                      ),
                                    ),
                                    const SizedBox(
                                      height: 10,
                                    ),
                                    Row(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        const SizedBox(
                                          width: 40,
                                        ),
                                        const Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              "Class:",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w400,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            SizedBox(
                                              height: 5,
                                            ),
                                            Text(
                                              "Section:",
                                              style: TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          width: 8,
                                        ),
                                        Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              _selectedStudent!
                                                  .class_details!.name
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  fontWeight: FontWeight.w400,
                                                  color: Colors.white),
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            Text(
                                              _selectedStudent!
                                                  .section_details!.name
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w400,
                                                  fontSize: 14,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                    const SizedBox(
                                      height: 10,
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          ),
                          Positioned(
                            top: -15,
                            left: 20,
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Container(
                                  height: 80,
                                  width: 80,
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(40),
                                    // color: Colors.grey,
                                    border: Border.all(
                                        color: Colors.white, width: 2),
                                    image: _selectedStudent!
                                                .details!.student_photo
                                                .toString()
                                                .isNotEmpty &&
                                            _selectedStudent!
                                                    .details!.student_photo !=
                                                null
                                        ? DecorationImage(
                                            image: NetworkImage(
                                                _selectedStudent!
                                                    .details!.student_photo
                                                    .toString()),
                                            fit: BoxFit.cover,
                                            alignment: Alignment.center)
                                        : DecorationImage(
                                            image: AssetImage(
                                                ImageConstant.student),
                                            fit: BoxFit.cover),
                                  ),
                                ),
                                const SizedBox(
                                  height: 10,
                                ),
                                Chip(
                                  label: Text(
                                    _selectedStudent!.unique_id.toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w400,
                                        fontSize: 16,
                                        color: Colors.white),
                                  ),
                                  backgroundColor:
                                      Theme.of(context).primaryColor,
                                ),
                              ],
                            ),
                          ),
                          if (parentResponse!.students!.length > 1)
                            Positioned(
                              top: -5,
                              right: 10,
                              child: PopupMenuButton<Students>(
                                enabled: true,
                                offset: const Offset(0, -15),
                                onSelected: (student) {
                                  setState(() {
                                    _selectedStudent = student;
                                  });
                                },
                                color: Colors.transparent,
                                itemBuilder: (context) {
                                  return students!.map((student) {
                                    return PopupMenuItem<Students>(
                                      enabled: true,
                                      value: student,
                                      padding: EdgeInsets.zero,
                                      child: Column(
                                        children: [
                                          Container(
                                            color:
                                                Theme.of(context).primaryColor,
                                            child: Row(
                                              children: [
                                                Padding(
                                                  padding: const EdgeInsets
                                                          .symmetric(
                                                      vertical: 5,
                                                      horizontal: 8),
                                                  child: Container(
                                                    height: 25,
                                                    width: 25,
                                                    decoration: BoxDecoration(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                              12),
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
                                                              fit: BoxFit.cover,
                                                              alignment: Alignment
                                                                  .center)
                                                          : DecorationImage(
                                                              image: AssetImage(
                                                                  ImageConstant.student.toString()),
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
                                                        fontSize: 16,
                                                        color: Colors.black),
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
                                                color: Colors.white, width: 1),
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
                                                    alignment: Alignment.center)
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
                            ),
                        ],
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
                        .read<ClassScheduleProvider>()
                        .getClassSchedule(
                            _selectedStudent!.unique_id.toString(),
                            finalDate.toString(),
                            fToast,
                            context),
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
                        final classTeacher = snapshot.data!.class_teacher;
                        final periods = snapshot.data!.periods;

                        return Expanded(
                          child: Column(
                            children: [
                              Material(
                                elevation: 3,
                                shadowColor: Colors.black54,
                                child: Container(
                                  padding: const EdgeInsets.all(10),
                                  child: Row(
                                    children: [
                                      Container(
                                        height: 60,
                                        width: 60,
                                        decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(30),
                                            image: classTeacher!.image
                                                        .toString()
                                                        .isNotEmpty &&
                                                    classTeacher.image != null
                                                ? DecorationImage(
                                                    image: NetworkImage(
                                                        classTeacher.image
                                                            .toString()),
                                                    fit: BoxFit.cover,
                                                    alignment: Alignment.center)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.teacher),
                                                    fit: BoxFit.cover)),
                                      ),
                                      const SizedBox(
                                        width: 5,
                                      ),
                                      Expanded(
                                        flex: 3,
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              "Class Teacher:",
                                              style: TextStyle(
                                                color: Theme.of(context)
                                                    .primaryColor,
                                              ),
                                            ),
                                            Text(
                                              classTeacher.name.toString(),
                                              style: const TextStyle(
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                      ),
                                      Expanded(
                                        flex: 3,
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            InkWell(
                                              onTap: () {
                                                _makingPhoneCall(classTeacher
                                                    .mobile
                                                    .toString());
                                              },
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.phone,
                                                    fit: BoxFit.cover,
                                                    height: 20,
                                                  ),
                                                  Text(
                                                    classTeacher.mobile
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 12,
                                                        color: Colors.black),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            InkWell(
                                              onTap: () {
                                                _sendingMails(classTeacher.email
                                                    .toString());
                                              },
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.mail,
                                                    fit: BoxFit.cover,
                                                    height: 20,
                                                  ),
                                                  Expanded(
                                                    child: Text(
                                                      classTeacher.email
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 12,
                                                          color: Colors.black),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      )
                                    ],
                                  ),
                                ),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              periods != null && periods.isNotEmpty
                                  ? SizedBox(
                                      height: 135,
                                      child: ListView.separated(
                                        padding: EdgeInsets.symmetric(
                                            horizontal: 10),
                                        shrinkWrap: true,
                                        scrollDirection: Axis.horizontal,
                                        itemCount: periods.length,
                                        itemBuilder: (context, index) {
                                          return Container(
                                            width: 160,
                                            decoration: BoxDecoration(
                                              color: Colors
                                                  .deepOrangeAccent.shade200,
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
                                                        alignment:
                                                            Alignment.center,
                                                        height: 20,
                                                        // width: 30,
                                                        decoration: BoxDecoration(
                                                            color: Colors.white,
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        5)),
                                                        child: Text(
                                                          periods[index]
                                                              .subjectCategory!
                                                              .categoryShortCode
                                                              .toString(),
                                                          style: TextStyle(
                                                              fontSize: 12,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              color: Colors
                                                                  .deepPurpleAccent),
                                                          textAlign:
                                                              TextAlign.center,
                                                        ),
                                                      ),
                                                      SizedBox(width: 20),
                                                      Text(
                                                        periods[index]
                                                            .name
                                                            .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 16,
                                                            color:
                                                                Colors.white54),
                                                      ),
                                                    ],
                                                  ),
                                                  SizedBox(height: 5),
                                                  Text(
                                                    periods[index]
                                                        .subject
                                                        .toString(),
                                                    style: TextStyle(
                                                        fontSize: 15,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.white),
                                                    textAlign: TextAlign.center,
                                                  ),
                                                  SizedBox(height: 15),
                                                  // Spacer(),
                                                  Text(
                                                    periods[index]
                                                        .teacher
                                                        .toString(),
                                                    style: TextStyle(
                                                        fontSize: 12,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.white),
                                                    textAlign: TextAlign.center,
                                                    softWrap: true,
                                                    maxLines: 1,
                                                    overflow:
                                                        TextOverflow.ellipsis,
                                                  ),
                                                  SizedBox(height: 10),
                                                  MySeparator(),
                                                  SizedBox(height: 8),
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
                                                            color: Colors.white,
                                                            size: 18,
                                                          ),
                                                          SizedBox(width: 5),
                                                          Text(
                                                            periods[index]
                                                                .startTime
                                                                .toString(),
                                                            style: TextStyle(
                                                                color: Colors
                                                                    .white,
                                                                fontSize: 12),
                                                          )
                                                        ],
                                                      ),
                                                      Row(
                                                        children: [
                                                          Icon(
                                                            Icons
                                                                .watch_later_outlined,
                                                            color: Colors.white,
                                                            size: 18,
                                                          ),
                                                          SizedBox(width: 5),
                                                          Text(
                                                            periods[index]
                                                                .endTime
                                                                .toString(),
                                                            style: TextStyle(
                                                                color: Colors
                                                                    .white,
                                                                fontSize: 12),
                                                          )
                                                        ],
                                                      ),
                                                      SizedBox(height: 8),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ),
                                          );
                                        },
                                        separatorBuilder:
                                            (BuildContext context, int index) {
                                          return SizedBox(width: 12);
                                        },
                                      ),
                                    )
                                  : Column(
                                      children: [
                                        const SizedBox(
                                          height: 20,
                                        ),
                                        Text(
                                          "No Classes Available Due to ${snapshot.data!.holiday.toString()}",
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
                                height: 10,
                              ),
                              Container(
                                decoration: const BoxDecoration(
                                    color: Color(0xffC5E0EB),
                                    border: Border.symmetric(
                                        horizontal:
                                            BorderSide(color: Colors.black))),
                                child: TabBar(
                                  controller: _tabController,
                                  indicatorSize: TabBarIndicatorSize.tab,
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
                              ),
                            ],
                          ),
                        );
                      }
                    }),
              ],
            )
          : Center(child: CustomLoader()),
    );
  }

  _makingPhoneCall(String phone) async {
    var url = Uri.parse("tel:$phone");
    if (await canLaunchUrl(url)) {
      await launchUrl(url);
    } else {
      throw 'Could not launch $url';
    }
  }

  _sendingMails(String mail) async {
    var url = Uri.parse("mailto:$mail");
    if (await canLaunchUrl(url)) {
      await launchUrl(url);
    } else {
      throw 'Could not launch $url';
    }
  }
}
