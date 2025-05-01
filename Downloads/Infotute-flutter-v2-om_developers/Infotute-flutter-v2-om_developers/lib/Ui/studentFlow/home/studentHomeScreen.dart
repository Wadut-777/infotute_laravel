// ignore_for_file: prefer_final_fields, prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:math';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/financeInformationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/MyComplains/myComplainScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/SchoolCalendar/schoolCalendarScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/attendance_record/attendanceRecordScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/lmsScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/studentHome.dart';
import 'package:infotute_app/models/student/StudentDashboardResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/studentDashboardProvider.dart';
import 'package:provider/provider.dart';

import '../../teachers flow/dashboard.dart';

class StudentHomeScreen extends StatefulWidget {
  StudentHomeScreen({Key? key, required this.accessToken}) : super(key: key);
  String accessToken;

  @override
  State<StudentHomeScreen> createState() => _StudentHomeScreenState();
}

class _StudentHomeScreenState extends State<StudentHomeScreen> {
  late FToast fToast;
  late List<Widget> gridScreen;
  Students? _selectedStudent;
  StudentDashboardResponse? studentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchStudentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          studentResponse = response;
          // students = parentResponse!.students;
          _selectedStudent = studentResponse!.details as Students?;
          _updateGridScreen();
        });
      }
    });
    _updateGridScreen();
    fetchStudentInfo();
    super.initState();
  }

  List<Color> _alreadyUsedColors = [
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

  Future<StudentDashboardResponse?> fetchStudentInfo() async {
    StudentDashboardResponse? response = await context
        .read<StudentDashboardProvider>()
        .getStudentInfo(widget.accessToken, fToast, context);
    // print("fetchStudentInfo ${response!.details!.detail}");
    return response;
  }

  @override
  void didChangeDependencies() {
    // TODO: implement didChangeDependencies

    super.didChangeDependencies();
  }

  void _updateGridScreen() {
    setState(() {
      gridScreen = [
        LMSScreen(
            // students: _selectedStudent ?? Students()
            ),
        AttendanceRecordScreen(
          students: _selectedStudent ?? Students(),
        ),

        FinanceInformationScreen(
            // students: _selectedStudent ?? Students(),
            ),
        // LibraryInformationScreen(),
        // BusTrackScreen(),
        const MyComplainScreen(),
        SchoolCalendarScreen(
            // students: _selectedStudent ?? Students(),
            ),
      ];
    });
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
        appBar: AppBar(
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
        body: /* _selectedStudent != null && _selectedStudent.toString().isNotEmpty
          ? */
            Column(
          children: [
            Stack(
              children: [
                Container(
                  color: Theme.of(context).primaryColor,
                  // padding: const EdgeInsets.symmetric(vertical: 10),
                  child: Image.asset(
                    ImageConstant.studentBg,
                    fit: BoxFit.cover,
                    height: 280,
                    width: double.infinity,
                  ),
                ),
                Positioned(
                  child: Padding(
                    padding: EdgeInsets.fromLTRB(10, statusBarHeight, 15, 10),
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
                              color: Colors.blue
                                  .shade400, //Theme.of(context).primaryColor,
                              child: Padding(
                                padding: const EdgeInsets.symmetric(
                                    vertical: 15, horizontal: 20),
                                child: Center(
                                  child: Column(
                                    // crossAxisAlignment: CrossAxisAlignment.center,

                                    children: [
                                      Text(
                                        "",
                                        /*_selectedStudent!
                                            .details!.student_first_name
                                            .toString(),*/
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
                                          SizedBox(
                                            width: 40,
                                          ),
                                          Column(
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
                                          SizedBox(
                                            width: 8,
                                          ),
                                          Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                "class sss",
                                                style: TextStyle(
                                                    fontSize: 14,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.white),
                                              ),
                                              SizedBox(
                                                height: 5,
                                              ),
                                              Text(
                                                "Section",
                                                style: TextStyle(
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
                              top: -20,
                              left: 10,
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
                                      image: /*_selectedStudent!.details!
                                        .student_photo
                                        .toString() !=
                                        null &&
                                        _selectedStudent!
                                            .details!.student_photo
                                            .toString()
                                            .isNotEmpty
                                        ? DecorationImage(
                                        image: NetworkImage(
                                            _selectedStudent!.details!
                                                .student_photo
                                                .toString()),
                                        fit: BoxFit.cover,
                                        alignment: Alignment.center)
                                        :*/
                                          DecorationImage(
                                              image: AssetImage(ImageConstant
                                                  .student
                                                  .toString()),
                                              fit: BoxFit.cover),
                                    ),
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                  Chip(
                                    label: const Text(
                                      "2595",
                                      style: TextStyle(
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
                            Positioned(
                              top: -20,
                              right: 10,
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  InkWell(
                                    onTap: (){
                                      Navigator.pushReplacement(
                                        context,
                                        CustomRoute(
                                            builder: (context) =>
                                                TeacherDashboard()),
                                      );
                                    },
                                    child: Column(
                                      children: [
                                        Image.asset(ImageConstant.switch_acc_icon,height: 40,width: 40,),
                                        Text("Switch",style: TextStyle(color: Colors.white),)
                                      ],
                                    ),
                                  )
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                          // mainAxisSize: MainAxisSize.min,
                          children: [
                            InkWell(
                              onTap: () {
                                // Navigator.push(context, CustomRoute(builder: (context) => const BadgeScreen()));
                              },
                              child: Image.asset(
                                ImageConstant.badges,
                                height: 50,
                                color: Colors.white,
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                // Navigator.push(context, CustomRoute(builder: (context) => const CertificateScreen()));
                              },
                              child: Image.asset(
                                ImageConstant.certificate,
                                height: 50,
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                // Navigator.push(context, CustomRoute(builder: (context) => VisitRequestScreen(students: _selectedStudent!,)));
                              },
                              child: Image.asset(
                                ImageConstant.visitors,
                                height: 50,
                                color: Colors.white,
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                // Navigator.push(context, CustomRoute(builder: (context) => MailScreen(isShow: true,)));
                              },
                              child: Image.asset(
                                ImageConstant.mail_icon,
                                height: 50,
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                // Navigator.push(context, CustomRoute(builder: (context) => ScheduleScreen()));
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
                          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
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
                              "Visit Requests",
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
                ),
              ],
            ),
            Expanded(
              child: GridView.builder(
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
            ),
          ],
        )
        // : Center(child: CustomLoader()),
        );
  }
}
