// ignore_for_file: prefer_const_constructors

import 'dart:math';
import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/badges/badgeScreen.dart';
import 'package:infotute_app/Ui/studentFlow/certificates/certificateScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/financeInformationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/MyComplains/myComplainScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/SchoolCalendar/schoolCalendarScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/attendance_record/attendanceRecordScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/leaves/StudentleavesScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/lmsScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/result/resultScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/mailScreen.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/scheduleScreen.dart';
import 'package:infotute_app/Ui/studentFlow/visit/visitRequestScreen.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/studentHome.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../constant/images/imageConstant.dart';
import '../../../constant/service_constant.dart';
import '../../notification/notificationScreen.dart';
import '../../studentFlow/gridScreen/library_information/libraryInformationScreen.dart';
import 'package:badges/badges.dart' as badge;

class StudentHomeScreen extends StatefulWidget {
  StudentHomeScreen({Key? key, required this.index}) : super(key: key);
  // Students students;
  int index;

  @override
  State<StudentHomeScreen> createState() => _StudentHomeScreenState();
}

class _StudentHomeScreenState extends State<StudentHomeScreen> {
  List<Students>? students;
  Students? _selectedStudent;

  late FToast fToast;
  late List<Widget> gridScreen;
  ParentResponse? parentResponse;

  final List<Color> _alreadyUsedColors = [
    const Color(0xffD4E5EC),
    const Color(0xffF7E0D4),
    const Color(0xffD7F4F9),
    const Color(0xffF9E2D6),
  ];
  Color getRandomColor() {
    Random random = Random();
    int randomIndex = random.nextInt(_alreadyUsedColors.length);
    return _alreadyUsedColors[randomIndex];
  }

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);

    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          students = parentResponse!.students;
          _selectedStudent = students![widget.index];
          _updateGridScreen();
        });
      }
    });
    setState(() {});
    super.initState();
  }

  void _updateGridScreen() async{
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    sharedPreferences.setString(ServiceConstant.selectedStudentSectionId, _selectedStudent!.section_details!.id!);

    setState(() {
      gridScreen = [
        LMSScreen(
            // students: _selectedStudent ?? Students()
            ),
        AttendanceRecordScreen(
          students: _selectedStudent ?? Students(),
        ),
        // CalendarPage(),
        FinanceInformationScreen(
            // students: _selectedStudent ?? Students(),
            ),
        LibraryInformationScreen(
          student: _selectedStudent ?? Students(),
        ),
        // BusTrackScreen(),
        const MyComplainScreen(),
        SchoolCalendarScreen(
            // students: _selectedStudent ?? Students(),
            ),
        ResultScreen(
          parentResponse: parentResponse,
          index: widget.index
        ),
        VisitRequestScreen(students: _selectedStudent ?? Students()),
        StudentLeaveScreen(
            parentResponse: parentResponse,
            index: widget.index
        ),
        // StudentCafeteriaScreen(),
      ];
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
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      appBar: parentResponse != null && parentResponse.toString().isNotEmpty
          ? AppBar(
              flexibleSpace: Image.asset(
                ImageConstant.studentBg,
                fit: BoxFit.fill,
              ), //Theme.of(context).primaryColor,
              elevation: 0,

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
                  icon: parentResponse!.parents!.pushNotificationCount !=
                              null &&
                          parentResponse!.parents!.pushNotificationCount != "0"
                      ? badge.Badge(
                          // Use the value of push_notification_count from the parentResponse to set the badge count
                          badgeContent: Text(
                            parentResponse!.parents!.pushNotificationCount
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
                      : Icon(
                          Icons.notifications_none_outlined,
                          color: Colors.white,
                          size: 30,
                        ),
                ),
                const SizedBox(
                  width: 10,
                ),
              ],
            )
          : AppBar(
              flexibleSpace: Image.asset(
                ImageConstant.studentBg,
                fit: BoxFit.fill,
              ), //Theme.of(context).primaryColor,
              elevation: 0,
            ),
      body: _selectedStudent != null && _selectedStudent.toString().isNotEmpty
          ? NestedScrollView(
              headerSliverBuilder:
                  (BuildContext context, bool innerBoxIsScrolled) {
                return <Widget>[
                  SliverAppBar(
                    expandedHeight: 180.0,
                    floating: false,
                    automaticallyImplyLeading: false,
                    pinned: false,
                    flexibleSpace: FlexibleSpaceBar(
                      centerTitle: true,
                      /*title: Text("Collapsing Toolbar",
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 16.0,
                      )),*/
                      background: Stack(
                        clipBehavior: Clip.none,
                        children: [
                          Image.asset(
                            ImageConstant.studentBg,
                            fit: BoxFit.cover,
                            height: 250,
                            width: double.infinity,
                          ),
                          Positioned(
                            child: Column(
                              children: [
                                SizedBox(
                                  height: 40,
                                ),
                                Stack(
                                  // fit: StackFit.loose,
                                  clipBehavior: Clip.none,
                                  alignment: Alignment.topCenter,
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
                                              AutoSizeText(
                                                "${_selectedStudent?.details!.student_first_name.toString() ?? ''} ${_selectedStudent?.details!.student_last_name.toString()}",
                                                style: const TextStyle(
                                                    fontSize: 20,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.white),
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
                                                        CrossAxisAlignment
                                                            .start,
                                                    children: [
                                                      Text(
                                                        "Class:",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 12,
                                                            color:
                                                                Colors.black),
                                                      ),
                                                      SizedBox(
                                                        height: 5,
                                                      ),
                                                      Text(
                                                        "Section:",
                                                        style: TextStyle(
                                                            fontSize: 12,
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            color:
                                                                Colors.black),
                                                      ),
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    width: 8,
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .start,
                                                    children: [
                                                      Text(
                                                        _selectedStudent
                                                                ?.class_details
                                                                ?.name
                                                                .toString() ??
                                                            '',
                                                        style: const TextStyle(
                                                            fontSize: 14,
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Text(
                                                        _selectedStudent!
                                                            .section_details!
                                                            .code
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 14,
                                                            color:
                                                                Colors.white),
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
                                      top: -30,
                                      left: 10,
                                      child: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.center,
                                        children: [
                                          Container(
                                            height: 80,
                                            width: 80,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(40),
                                              // color: Colors.grey,
                                              border: Border.all(
                                                  color: Colors.white,
                                                  width: 2),
                                              image: _selectedStudent!.details!
                                                              .student_photo
                                                              .toString() !=
                                                          null &&
                                                      _selectedStudent!.details!
                                                          .student_photo
                                                          .toString()
                                                          .isNotEmpty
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
                                          const SizedBox(
                                            height: 10,
                                          ),
                                          Chip(
                                            label: Text(
                                              _selectedStudent!.unique_id
                                                  .toString(),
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
                                        top: -10,
                                        right: 10,
                                        child: PopupMenuButton<Students>(
                                          offset: const Offset(0, -15),
                                          onSelected: (student) {
                                            setState(() {
                                              _selectedStudent = student;
                                              _updateGridScreen();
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
                                                            padding:
                                                                const EdgeInsets
                                                                        .symmetric(
                                                                    vertical: 5,
                                                                    horizontal:
                                                                        8),
                                                            child: Container(
                                                              height: 30,
                                                              width: 30,
                                                              decoration:
                                                                  BoxDecoration(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            15),
                                                                border: Border.all(
                                                                    color: Colors
                                                                        .white,
                                                                    width: 1),
                                                                image: student.details!.student_photo.toString() !=
                                                                            null &&
                                                                        student.details!.student_photo.toString().isNotEmpty ==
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
                                                                        image: AssetImage(ImageConstant
                                                                            .student
                                                                            .toString()),
                                                                        fit: BoxFit
                                                                            .cover),
                                                              ),
                                                            ),
                                                          ),
                                                          Expanded(
                                                            child: Text(
                                                              "${student.details!.student_first_name.toString()[0]} ${student.details!.student_last_name.toString()[0]}",
                                                              style: const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 18,
                                                                  color: Colors
                                                                      .white),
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
                                              color: Theme.of(context)
                                                  .primaryColor,
                                              borderRadius:
                                                  BorderRadius.circular(5),
                                            ),
                                            child: Row(
                                              children: [
                                                Padding(
                                                  padding:
                                                      const EdgeInsets.all(5),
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
                                                      image: _selectedStudent
                                                                      ?.details!
                                                                      .student_photo
                                                                      .toString() !=
                                                                  null &&
                                                              _selectedStudent
                                                                      ?.details!
                                                                      .student_photo
                                                                      .toString()
                                                                      .isNotEmpty ==
                                                                  true
                                                          ? DecorationImage(
                                                              image: NetworkImage(_selectedStudent!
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
                                                    "${_selectedStudent?.details!.student_first_name.toString()[0] ?? ''} ${_selectedStudent?.details!.student_last_name.toString()[0] ?? ''}",
                                                    style: const TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 16,
                                                        color: Colors.white),
                                                  ),
                                                ),
                                                Container(
                                                  width: 2,
                                                  color:
                                                      const Color(0xffe5e5e5),
                                                ),
                                                const Icon(
                                                    Icons.keyboard_arrow_down,
                                                    color: Colors.white),
                                              ],
                                            ),
                                          ),
                                        ),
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
                  SliverPersistentHeader(
                    delegate: _SliverHeaderDelegate(
                      minHeight: 100,
                      maxHeight: 100,
                      child: Stack(
                        children: [
                          Image.asset(
                            ImageConstant.studentBg,
                            fit: BoxFit.cover,
                            // height: 300,
                            width: double.infinity,
                          ),
                          Positioned(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                SizedBox(
                                  height: 5,
                                ),
                                Row(
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceEvenly,
                                  // mainAxisSize: MainAxisSize.min,
                                  children: [
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    BadgeScreen(studentId: _selectedStudent!.unique_id!,)));
                                      },
                                      child: Image.asset(
                                        ImageConstant.badges,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                      CertificateScreen(studentId: _selectedStudent!.unique_id!,)));
                                      },
                                      child: Image.asset(
                                        ImageConstant.certificate,
                                        height: 50,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    VisitRequestScreen(
                                                      students:
                                                          _selectedStudent!,
                                                    )));
                                      },
                                      child: Image.asset(
                                        ImageConstant.visitors,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    MailScreen(
                                                      isShow: true,
                                                    )));
                                      },
                                      child: Image.asset(
                                        ImageConstant.mail_icon,
                                        height: 50,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    ScheduleScreen(
                                                        // students: _selectedStudent!,
                                                        )));
                                      },
                                      child: Image.asset(
                                        ImageConstant.schedule_icon,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),
                                  ],
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                const Row(
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceEvenly,
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Flexible(
                                        child: Text(
                                      "Badges",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Certificate",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "My Visit",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Message",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Schedule",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                  ],
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    pinned: true,
                  ),
                ];
              },
              body: GridView.builder(
                padding:
                    const EdgeInsets.symmetric(vertical: 20, horizontal: 10),
                shrinkWrap: true,
                // physics: NeverScrollableScrollPhysics(),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: 2,
                    childAspectRatio: 1 / 5,
                    crossAxisSpacing: 20,
                    mainAxisSpacing: 20,
                    mainAxisExtent: 200),
                itemCount: studentModelList.length,
                itemBuilder: (context, index) {
                  return InkWell(
                    onTap: () {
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
                              studentModelList[index].image,
                              fit: BoxFit.cover,
                              height: 100,
                            ),
                            const SizedBox(
                              height: 5,
                            ),
                            Text(
                              studentModelList[index].name,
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
            )
          : Center(child: CustomLoader()),
    );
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
