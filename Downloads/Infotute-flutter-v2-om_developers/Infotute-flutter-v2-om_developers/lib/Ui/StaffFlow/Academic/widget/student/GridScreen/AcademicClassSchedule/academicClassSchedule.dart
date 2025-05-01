// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/widget/scheduleAlert.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/widget/scheduleNotification.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/models/student/ClassScheduleResponse.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsSubjectResponse.dart';

import '../../../../../../notification/notificationScreen.dart';

class AcademicStudentsClassScheduleScreen extends StatefulWidget {
  AcademicStudentsClassScheduleScreen({Key? key, required this.studentList})
      : super(key: key);
  // Students students;
  StudentList studentList;

  @override
  State<AcademicStudentsClassScheduleScreen> createState() =>
      _AcademicStudentsClassScheduleScreenState();
}

class _AcademicStudentsClassScheduleScreenState
    extends State<AcademicStudentsClassScheduleScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;
  late FToast fToast;
  late bool isMulti;
  // ParentResponse? parentResponse;
  List<ClassScheduleResponse>? subjects;
  Students? _selectedStudent;
  ClassScheduleResponse? classScheduleResponse;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());

  @override
  void initState() {
    _tabController = TabController(length: 2, vsync: this);
    fToast = FToast();
    fToast.init(context);
    // getData();
    getAcademicSubjectList();

    setState(() {});
    super.initState();
  }

  // void getData() async {
  //   SharedPreferences preferences = await SharedPreferences.getInstance();
  //   setState(() {
  //     isMulti = preferences.getBool(ServiceConstant.multi)!;
  //   });
  // }

  getAcademicSubjectList() async {
    ClassScheduleResponse? response = await context
        .read<StaffAcademicProvider>()
        .getAcademicStudentClassScheduleList(
            widget.studentList.studentUniqueId!, finalDate, fToast, context);
    return response;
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
        body: /*_selectedStudent != null && _selectedStudent.toString().isNotEmpty
          ? */
            Column(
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
                        color: Colors
                            .blue.shade400, //Theme.of(context).primaryColor,
                        child: Padding(
                          padding: const EdgeInsets.symmetric(
                              vertical: 15, horizontal: 20),
                          child: Center(
                            child: Column(
                              // crossAxisAlignment: CrossAxisAlignment.center,

                              children: [
                                Padding(
                                  padding: const EdgeInsets.only(left: 30),
                                  child: Text(
                                    "${widget.studentList.studentName.toString()}",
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
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    const SizedBox(width: 40),
                                    Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          "Class: ",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 12,
                                              color: Colors.black),
                                        ),
                                        SizedBox(
                                          height: 5,
                                        ),
                                        Text(
                                          "Section: ",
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
                                          className,
                                          style: const TextStyle(
                                              fontSize: 14,
                                              fontWeight: FontWeight.w400,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(
                                          height: 5,
                                        ),
                                        Text(
                                          sessionName,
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
                        top: -30,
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
                                border:
                                    Border.all(color: Colors.white, width: 2),
                                image: widget.studentList.studentImage
                                            .toString()
                                            .isNotEmpty &&
                                        widget.studentList.studentImage != null
                                    ? DecorationImage(
                                        image: NetworkImage(widget
                                            .studentList.studentImage
                                            .toString()),
                                        fit: BoxFit.cover,
                                        alignment: Alignment.center)
                                    : DecorationImage(
                                        image:
                                            AssetImage(ImageConstant.student),
                                        fit: BoxFit.cover),
                              ),
                            ),
                            const SizedBox(
                              height: 10,
                            ),
                            Chip(
                              label: Text(
                                widget.studentList.studentUniqueId.toString(),
                                style: const TextStyle(
                                    fontWeight: FontWeight.w400,
                                    fontSize: 16,
                                    color: Colors.white),
                              ),
                              backgroundColor: Theme.of(context).primaryColor,
                            ),
                          ],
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
                          finalDate = DateFormat("yyyy-MM-dd").format(pickDate);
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
            /*_selectedStudent != null && _selectedStudent.toString().isNotEmpty
                ? */
            FutureBuilder(
                future: context
                    .read<StaffAcademicProvider>()
                    .getAcademicStudentClassScheduleList(
                        widget.studentList.studentUniqueId.toString(),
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
                    return Center(child: CustomLoader());
                  }
                  if (snapshot.data != null) {
                    // else {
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
                                        borderRadius: BorderRadius.circular(30),
                                        image: classTeacher!.image
                                                    .toString()
                                                    .isNotEmpty &&
                                                classTeacher.image != null
                                            ? DecorationImage(
                                                image: NetworkImage(classTeacher
                                                    .image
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
                                            color:
                                                Theme.of(context).primaryColor,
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
                                            _makingPhoneCall(
                                                classTeacher.mobile.toString());
                                          },
                                          child: Row(
                                            children: [
                                              Image.asset(
                                                ImageConstant.phone,
                                                fit: BoxFit.cover,
                                                height: 20,
                                              ),
                                              Text(
                                                classTeacher.mobile.toString(),
                                                style: const TextStyle(
                                                    fontSize: 12,
                                                    color: Colors.black),
                                              ),
                                            ],
                                          ),
                                        ),
                                        const SizedBox(height: 5),
                                        InkWell(
                                          onTap: () {
                                            _sendingMails(
                                                classTeacher.email.toString());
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
                                                  classTeacher.email.toString(),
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
                              ? Expanded(
                                  child: ListView.separated(
                                    padding:
                                        EdgeInsets.symmetric(horizontal: 10),
                                    shrinkWrap: true,
                                    // scrollDirection: Axis.horizontal,
                                    itemCount: periods.length,
                                    itemBuilder: (context, index) {
                                      return Container(
                                        height: 130,
                                        decoration: BoxDecoration(
                                          color: Colors.deepOrangeAccent,
                                          borderRadius:
                                              BorderRadius.circular(15),
                                        ),
                                        child: Padding(
                                          padding: const EdgeInsets.all(8.0),
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.center,
                                            children: [
                                              Text(
                                                periods[index].name.toString(),
                                                style: TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 16,
                                                    color: Colors.white54),
                                              ),
                                              SizedBox(height: 10),
                                              Text(
                                                periods[index]
                                                    .subject
                                                    .toString(),
                                                style: TextStyle(
                                                    fontSize: 15,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.white),
                                                textAlign: TextAlign.center,
                                              ),
                                              SizedBox(
                                                height: 8,
                                              ),
                                              Spacer(),
                                              Text(
                                                periods[index]
                                                    .teacher
                                                    .toString(),
                                                style: TextStyle(
                                                    fontSize: 12,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.white),
                                                textAlign: TextAlign.center,
                                                softWrap: true,
                                                maxLines: 1,
                                                overflow: TextOverflow.ellipsis,
                                              ),
                                              SizedBox(
                                                height: 10,
                                              ),
                                              MySeparator(),
                                              SizedBox(
                                                height: 8,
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
                                                        color: Colors.white,
                                                        size: 18,
                                                      ),
                                                      Text(
                                                        periods[index]
                                                            .startTime
                                                            .toString(),
                                                        style: TextStyle(
                                                            color: Colors.white,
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
                                                      Text(
                                                        periods[index]
                                                            .endTime
                                                            .toString(),
                                                        style: TextStyle(
                                                            color: Colors.white,
                                                            fontSize: 12),
                                                      )
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ],
                                          ),
                                        ),
                                      );
                                    },
                                    separatorBuilder:
                                        (BuildContext context, int index) {
                                      return SizedBox(
                                        height: 12,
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
                                      "No Classes Available Due to ${snapshot.data!.holiday.toString()}",
                                      style: const TextStyle(
                                          fontSize: 18, color: Colors.black),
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
                        ],
                      ),
                    );
                    // }
                  } else {
                    return CustomLoader();
                  }
                })
            // : Center(child: CustomLoader()),
          ],
        )
        // : Center(child: CustomLoader()),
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
