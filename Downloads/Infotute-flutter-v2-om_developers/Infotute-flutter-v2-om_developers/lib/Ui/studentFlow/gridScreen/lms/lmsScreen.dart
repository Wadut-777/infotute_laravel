// ignore_for_file: prefer_const_constructors

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/chooseElectiveScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/subjectDetailScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/ratingBar/starDisplay.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../../constant/route/customRoute.dart';

class LMSScreen extends StatefulWidget {
  LMSScreen({Key? key}) : super(key: key);
  static String routeName = 'lmsScreen';
  // Students students;

  @override
  State<LMSScreen> createState() => _LMSScreenState();
}

class _LMSScreenState extends State<LMSScreen> {
  late FToast fToast;
  bool isMulti = false;
  Students? _selectedStudent;
  List<Students>? students;
  ParentResponse? parentResponse;

  @override
  void initState() {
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
    setState(() {
      isMulti = preferences.getBool(ServiceConstant.multiStudent)!;
    });
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      backgroundColor: const Color(0xffD7EBF5),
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
            icon: parentResponse != null && parentResponse!.parents!.pushNotificationCount !=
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
      ),
      body: _selectedStudent != null && _selectedStudent.toString().isNotEmpty
          ? Column(
              children: [
                Stack(
                  alignment: Alignment.topCenter,
                  children: [
                    Container(
                      color: Theme.of(context).primaryColor,
                      // padding: const EdgeInsets.symmetric(vertical: 10),
                      child: Image.asset(
                        ImageConstant.studentBg,
                        fit: BoxFit.cover,
                        height: 220,
                        width: double.infinity,
                      ),
                    ),
                    Positioned(
                      top: 0,
                      left: 0,
                      right: 0,
                      child: Padding(
                        padding: const EdgeInsets.fromLTRB(10, 10, 15, 10),
                        child: Column(
                          // crossAxisAlignment: CrossAxisAlignment.center,
                          children: [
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
                                  color: Colors.blue.shade400,
                                  child: Padding(
                                    padding: const EdgeInsets.symmetric(
                                        vertical: 15, horizontal: 8),
                                    child: Row(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      mainAxisAlignment:
                                          MainAxisAlignment.start,
                                      children: [
                                        Container(
                                          height: 80,
                                          width: 80,
                                          decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(40),
                                            // color: Colors.grey,
                                            border: Border.all(
                                                color: Colors.white, width: 2),
                                            image: _selectedStudent!
                                                        .details!.student_photo
                                                        .toString()
                                                        .isNotEmpty &&
                                                    _selectedStudent!.details!
                                                            .student_photo !=
                                                        null
                                                ? DecorationImage(
                                                    image: NetworkImage(
                                                        _selectedStudent!
                                                            .details!
                                                            .student_photo
                                                            .toString()),
                                                    fit: BoxFit.cover)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.student),
                                                    fit: BoxFit.cover),
                                          ),
                                        ),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              const Text(
                                                "Helloo",
                                                style: TextStyle(
                                                    fontSize: 20,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.white70),
                                              ),
                                              const SizedBox(height: 8),
                                              Text(
                                                "${_selectedStudent!.details!.student_first_name.toString()} ${_selectedStudent!.details!.student_last_name.toString()}",
                                                style: const TextStyle(
                                                    fontSize: 20,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.white70),
                                              ),
                                              const SizedBox(
                                                height: 8,
                                              ),
                                              Row(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.center,
                                                mainAxisAlignment:
                                                    MainAxisAlignment.start,
                                                children: [
                                                  const Text(
                                                    "Class:",
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 12,
                                                        color: Colors.white),
                                                  ),
                                                  const SizedBox(
                                                    width: 5,
                                                  ),
                                                  Flexible(
                                                    child: Text(
                                                      _selectedStudent!
                                                          .class_details!.name
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 12,
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          color: Colors.white),
                                                    ),
                                                  ),
                                                  const SizedBox(
                                                    width: 10,
                                                  ),
                                                  const Text(
                                                    "Section:",
                                                    style: TextStyle(
                                                        fontSize: 12,
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        color: Colors.white),
                                                  ),
                                                  const SizedBox(
                                                    width: 5,
                                                  ),
                                                  Text(
                                                    _selectedStudent!
                                                        .section_details!.name
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 12,
                                                        color: Colors.white),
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
                                isMulti
                                    ? Positioned(
                                        top: -10,
                                        right: 10,
                                        child: PopupMenuButton<Students>(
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
                                      )
                                    : Container(),
                              ],
                            ),
                            /* const SizedBox(
                        height: 5,
                      ),*/
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              crossAxisAlignment: CrossAxisAlignment.end,
                              children: [
                                Text(
                                  "Your Subjects",
                                  style: TextStyle(
                                      fontSize: 18,
                                      fontWeight: FontWeight.w500,
                                      color: ColorConstant.btnColor),
                                ),
                                Column(
                                  children: [
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    ChooseElectiveScreen(
                                                      uniq_id: _selectedStudent!
                                                          .unique_id
                                                          .toString(),
                                                    )));
                                      },
                                      child: Image.asset(
                                        ImageConstant.elective_subject,
                                        fit: BoxFit.cover,
                                      ),
                                    ),
                                    const SizedBox(
                                      height: 5,
                                    ),
                                    Text(
                                      "Choose Elective",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w500,
                                          fontSize: 18,
                                          color: ColorConstant.btnColor),
                                    )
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
                FutureBuilder(
                  future: context
                      .read<StudentLmsSubjectProvider>()
                      .getLmsSubjects(_selectedStudent!.unique_id.toString(),
                          fToast, context),
                  builder: (context, snapshot) {
                    if (snapshot.connectionState == ConnectionState.waiting) {
                      // display a loader while data is being fetched
                      return Center(
                        child: CustomLoader(),
                      );
                    } else if (snapshot.hasError) {
                      print("Error: ${snapshot.error}");
                      // handle error
                      return Center(
                        child: Text(''),
                      );
                    } else {
                      final subjects = snapshot.data!.subjects;
                      if (subjects != null && subjects.isNotEmpty) {
                        return Expanded(
                          child: ListView.separated(
                            padding: const EdgeInsets.symmetric(
                                vertical: 45, horizontal: 10),
                            shrinkWrap: true,
                            itemCount: subjects.length,
                            itemBuilder: (context, index) {
                              return InkWell(
                                onTap: () {
                                  Navigator.push(
                                      context,
                                      CustomRoute(
                                          builder: (context) =>
                                              SubjectDetailScreen(
                                                subjects: subjects[index],
                                                students: _selectedStudent!,
                                              )));
                                },
                                child: Stack(
                                  // fit: StackFit.loose,
                                  clipBehavior: Clip.none,
                                  // alignment: Alignment.topRight,
                                  children: [
                                    Container(
                                      decoration: BoxDecoration(
                                        color: const Color(0xffE8BBC8),
                                        borderRadius: BorderRadius.circular(15),
                                      ),
                                      child: Column(
                                        children: [
                                          Material(
                                            elevation: 3,
                                            shadowColor: Colors.black54,
                                            borderRadius:
                                                BorderRadius.circular(15),
                                            child: Container(
                                              // height : 100,
                                              width: double.infinity,
                                              decoration: BoxDecoration(
                                                color: Colors.white,
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                              ),
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      15, 15, 15, 3),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Row(
                                                    children: [
                                                      subjects[index]
                                                                  .subject_type ==
                                                              'Elective'
                                                          ? Container(
                                                              height: 30,
                                                              width: 30,
                                                              color: const Color(
                                                                  0xffF76B3B),
                                                              child:
                                                                  const Center(
                                                                child: Text(
                                                                  "E",
                                                                  style: TextStyle(
                                                                      color: Colors
                                                                          .white,
                                                                      fontSize:
                                                                          18,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w700),
                                                                ),
                                                              ),
                                                            )
                                                          : subjects[index]
                                                                      .subject_type ==
                                                                  'MIL'
                                                              ? Container(
                                                                  height: 30,
                                                                  width: 30,
                                                                  color: const Color(
                                                                      0xff005911),
                                                                  child:
                                                                      const Center(
                                                                    child: Text(
                                                                      "M",
                                                                      style: TextStyle(
                                                                          color: Colors
                                                                              .white,
                                                                          fontSize:
                                                                              18,
                                                                          fontWeight:
                                                                              FontWeight.w700),
                                                                    ),
                                                                  ),
                                                                )
                                                              : Container(
                                                                  height: 30,
                                                                  width: 30,
                                                                  color: Theme.of(
                                                                          context)
                                                                      .primaryColor,
                                                                  child:
                                                                      const Center(
                                                                    child: Text(
                                                                      "C",
                                                                      style: TextStyle(
                                                                          color: Colors
                                                                              .white,
                                                                          fontSize:
                                                                              18,
                                                                          fontWeight:
                                                                              FontWeight.w700),
                                                                    ),
                                                                  ),
                                                                ),
                                                      const SizedBox(
                                                        width: 10,
                                                      ),
                                                      Image.asset(
                                                        ImageConstant.openBook,
                                                        fit: BoxFit.cover,
                                                        height: 30,
                                                      ),
                                                      const SizedBox(
                                                        width: 10,
                                                      ),
                                                      Image.asset(
                                                        ImageConstant
                                                            .library_icon,
                                                        fit: BoxFit.cover,
                                                        height: 30,
                                                      ),
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    height: 10,
                                                  ),
                                                  Text(
                                                    subjects[index]
                                                        .name
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 20,
                                                        fontWeight:
                                                            FontWeight.w700,
                                                        color: Colors.black),
                                                    maxLines: 2,
                                                    softWrap: true,
                                                    overflow:
                                                        TextOverflow.ellipsis,
                                                  ),
                                                  const SizedBox(
                                                    height: 10,
                                                  ),
                                                  Row(
                                                    children: [
                                                      Text(
                                                        "Teacher :",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 18,
                                                            color: Theme.of(
                                                                    context)
                                                                .primaryColor),
                                                      ),
                                                      Text(
                                                        subjects[index]
                                                            .teacher
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 18,
                                                            color:
                                                                Colors.black),
                                                      ),
                                                    ],
                                                  ),
                                                  Padding(
                                                    padding:
                                                        const EdgeInsets.only(
                                                            right: 8.0),
                                                    child: Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment.end,
                                                      children: [
                                                        const StarDisplay(
                                                          value: 2,
                                                        ),
                                                        SizedBox(
                                                          width: MediaQuery.of(
                                                                      context)
                                                                  .size
                                                                  .width /
                                                              3.5,
                                                        ),
                                                        Chip(
                                                          label: const Text(
                                                            "View",
                                                            style: TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .white),
                                                          ),
                                                          backgroundColor:
                                                              Theme.of(context)
                                                                  .primaryColor,
                                                        )
                                                      ],
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                          Container(
                                            // height: 40,
                                            width: double.infinity,
                                            decoration: const BoxDecoration(
                                              color: Color(0xffE8BBC8),
                                              borderRadius: BorderRadius.only(
                                                  bottomLeft:
                                                      Radius.circular(15),
                                                  bottomRight:
                                                      Radius.circular(15)),
                                            ),
                                            padding: const EdgeInsets.symmetric(
                                                vertical: 14, horizontal: 10),
                                            child: Row(
                                              children: [
                                                Image.asset(
                                                  ImageConstant.assignment_icon,
                                                  fit: BoxFit.cover,
                                                  height: 15,
                                                ),
                                                const SizedBox(
                                                  width: 8,
                                                ),
                                                const Text(
                                                  "Assignment (3/2)",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      fontSize: 12,
                                                      color: Color(0xffEA1233)),
                                                ),
                                                const SizedBox(
                                                  width: 15,
                                                ),
                                                Image.asset(
                                                  ImageConstant.calendar_icon,
                                                  fit: BoxFit.cover,
                                                  height: 15,
                                                ),
                                                const SizedBox(
                                                  width: 8,
                                                ),
                                                const Text(
                                                  "Submission date 26/11/2022",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      fontSize: 12,
                                                      color: Color(0xffEA1233)),
                                                ),
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                    Positioned(
                                      top: -25,
                                      right: 10,
                                      child: Container(
                                        height: 100,
                                        width: 100,
                                        decoration: BoxDecoration(
                                          borderRadius:
                                              BorderRadius.circular(50),
                                          border: Border.all(
                                            color: Colors.black54,
                                            width: 1,
                                          ),
                                        ),
                                        child: ClipRRect(
                                          borderRadius:
                                              BorderRadius.circular(50),
                                          child: subjects[index]
                                                      .subject_image
                                                      .toString()
                                                      .isNotEmpty &&
                                                  subjects[index]
                                                          .subject_image !=
                                                      null
                                              ? Image.network(
                                                  subjects[index]
                                                      .subject_image
                                                      .toString(),
                                                  fit: BoxFit.cover,
                                                  errorBuilder: (BuildContext
                                                          context,
                                                      Object exception,
                                                      StackTrace? stackTrace) {
                                                    return Image.asset(
                                                      ImageConstant
                                                          .match_icon, // Replace with your actual asset image path
                                                      fit: BoxFit.cover,
                                                    );
                                                  },
                                                )
                                              : Image.asset(
                                                  ImageConstant
                                                      .match_icon, // Replace with your actual asset image path
                                                  fit: BoxFit.cover,
                                                ),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              );
                            },
                            separatorBuilder:
                                (BuildContext context, int index) {
                              return const Column(
                                children: [
                                  SizedBox(
                                    height: 2,
                                  ),
                                  Divider(),
                                  SizedBox(
                                    height: 20,
                                  ),
                                ],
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
                                    "No Subjects Available",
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
            )
          : Center(child: CustomLoader()),
    );
  }
}
