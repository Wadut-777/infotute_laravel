/*
import 'dart:math';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/drawer/myDrawer.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/approvalScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/staffCalendarScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/chekin/checkInScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Attendance/TeacherAttendanceScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/complainScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/leave/teacherLeaveScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/teacherLmsScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/upload/uploadScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/academicAttendanceScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/regularize/regularizeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/visitors/visitorScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';

import 'package:infotute_app/model/teacherHome.dart';
import 'package:infotute_app/provider/teacher/teacherProvider.dart';
import 'package:provider/provider.dart';

class HomeScreen extends StatefulWidget {
  HomeScreen({required this.accessToken});
  String accessToken;

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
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

  late FToast fToast;
  late List<Widget> gridScreen;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    gridScreen = [
      const TeacherLmsScreen(),
      const TeacherCalendarScreen(),
      const TeacherComplainScreen(),
      const UploadScreen(),
      const TeacherAttendanceScreen(),
      const TeacherLeaveScreen(),
    ];
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
        future: context
            .read<TeacherProvider>()
            .getTeacherInfo(fToast, context),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            // display a loader while data is being fetched
            return  Center(
              child: CustomLoader(),
            );
          } else if (snapshot.hasError) {
            // handle error
            return Center(
              child: Text('Error: ${snapshot.error}'),
            );
          } else {
            final teacherData = snapshot.data!.teacher;
            return Scaffold(
              appBar: AppBar(
                backgroundColor:
                    const Color(0xff0E7DC0), //Theme.of(context).primaryColor,
                elevation: 0,
                iconTheme: const IconThemeData(color: Color(0xff023751)),
                actions: [
                  IconButton(
                    onPressed: () {
                      Navigator.push(
                          context,
                          CustomRoute(
                              builder: (context) =>
                                  NotificationScreen(isShow: true)));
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
              drawer: MyDrawer(
                name: teacherData!.details!.teacher_first_name.toString(),
                email: teacherData.details!.teacher_email.toString(),
                photo: teacherData.details!.teacher_photo.toString(), user: 'teacher',
              ),
              body: Column(
                children: [

                  Expanded(
                    child: Stack(
                      children: [
                        Container(
                          color: Theme.of(context).primaryColor,
                          padding: const EdgeInsets.symmetric(vertical: 10),
                          child: Image.asset(
                            ImageConstant.studentBg,
                            fit: BoxFit.cover,
                            height: 300,
                          ),
                        ),
                        Positioned(
                          child: Padding(
                            padding: const EdgeInsets.fromLTRB(10, 0, 15, 10),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                const SizedBox(
                                  height: 5,
                                ),
                                Padding(
                                  padding: const EdgeInsets.only(left: 8.0),
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        "${teacherData.details!.teacher_first_name.toString()} ${teacherData.details!.teacher_last_name.toString()}",
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w700,
                                            fontSize: 20,
                                            color: Colors.white),
                                      ),
                                      const SizedBox(
                                        height: 5,
                                      ),
                                      Text(
                                        teacherData.details!.teacher_designation
                                            .toString(),
                                        style: const TextStyle(
                                            fontSize: 16,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.white),
                                      ),
                                    ],
                                  ),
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
                                            borderRadius:
                                                BorderRadius.circular(40),
                                            // color: Colors.grey,
                                            border: Border.all(
                                                color: Colors.white, width: 2),
                                            image: teacherData
                                                        .details!.teacher_photo
                                                        .toString()
                                                        .isNotEmpty &&
                                                    teacherData.details!
                                                            .teacher_photo !=
                                                        null
                                                ? DecorationImage(
                                                    image: NetworkImage(
                                                        teacherData.details!
                                                            .teacher_photo
                                                            .toString()),
                                                    fit: BoxFit.cover,
                                                    alignment: Alignment.center)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.teacher),
                                                    fit: BoxFit.cover,
                                                    alignment:
                                                        Alignment.centerLeft),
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
                                                      teacherData.details!.teacher_phone.toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 10,
                                                          color: Colors.white),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(
                                                  width: 20,
                                                ),
                                                Row(
                                                  children: [
                                                    const Text(
                                                      "UID:",
                                                      style: TextStyle(
                                                          fontSize: 12,
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          color: Colors.black),
                                                    ),
                                                    const SizedBox(
                                                      width: 5,
                                                    ),
                                                     Text(
                                                      teacherData.unique_id.toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 10,
                                                          color: Colors.white),
                                                    ),
                                                  ],
                                                ),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 15,
                                            ),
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
                                                  teacherData.details!.teacher_email.toString(),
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
                                const SizedBox(
                                  height: 15,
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
                                                    const ApprovalScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.approvals,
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
                                                    const VisitorScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.visitors,
                                        height: 50,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    const RegularizeScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.regularization,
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
                                                    const CheckInScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.checkIn,
                                        height: 50,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                     AttendanceScreen(name: "${teacherData.details!.teacher_first_name.toString()} ${teacherData.details!.teacher_last_name.toString()}", image: teacherData.details!.teacher_photo.toString(),)));
                                      },
                                      child: Image.asset(
                                        ImageConstant.markAttendance,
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
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Flexible(
                                        child: Text(
                                      "Approvals",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Visitors",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Regularize",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Check In",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Mark Attendanc",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                  ],
                                ),
                                // SizedBox(height: 20,),
                                Expanded(
                                  flex : 1,
                                  // height: MediaQuery.of(context).size.height * 1 / 2.9,
                                  child: GridView.builder(
                                    padding:
                                        const EdgeInsets.symmetric(vertical: 40),
                                    shrinkWrap: true,
                                    // physics: NeverScrollableScrollPhysics(),
                                    gridDelegate:
                                        const SliverGridDelegateWithFixedCrossAxisCount(
                                            crossAxisCount: 2,
                                            childAspectRatio: 1 / 5,
                                            crossAxisSpacing: 20,
                                            mainAxisSpacing: 20,
                                            mainAxisExtent: 200),
                                    itemCount: homeModelList.length,
                                    itemBuilder: (context, index) {
                                      return InkWell(
                                        onTap: (){
                                          Navigator.push(
                                              context,
                                              CustomRoute(
                                                  builder: (context) => gridScreen[index]));
                                        },
                                        child: Container(
                                          decoration: BoxDecoration(
                                            color: getRandomColor(),
                                            borderRadius: BorderRadius.circular(25),
                                          ),
                                          child: Padding(
                                            padding: const EdgeInsets.all(4.0),
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.center,
                                              mainAxisAlignment:
                                                  MainAxisAlignment.center,
                                              children: [
                                                Image.asset(
                                                  homeModelList[index].image,
                                                  fit: BoxFit.cover,
                                                  height: 100,
                                                ),
                                                const SizedBox(
                                                  height: 5,
                                                ),
                                                Text(
                                                  homeModelList[index].name,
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
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            );
          }
        });
  }
}
*/
