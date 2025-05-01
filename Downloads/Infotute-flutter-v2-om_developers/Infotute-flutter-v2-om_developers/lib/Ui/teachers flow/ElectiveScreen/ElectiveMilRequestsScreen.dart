// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:convert';
import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../constant/images/imageConstant.dart';
import '../../../constant/loader/customLoader.dart';
import '../../../constant/route/customRoute.dart';
import '../../../constant/service_constant.dart';
import '../../../models/Teacher/ElectiveMil/electiveMilResponse.dart';
import '../../../models/Teacher/TeacherResponse.dart';
import '../../../provider/teacher/Approval/teacherApprovalProvider.dart';
import '../../notification/notificationScreen.dart';

class ElectiveMilRequestsScreen extends StatefulWidget {
  ElectiveMilRequestsScreen({
    super.key,
    required this.subjectID,
    required this.teacherName,
    required this.sectionId,
  });
  String teacherName;
  String sectionId;
  String subjectID;

  @override
  State<ElectiveMilRequestsScreen> createState() =>
      _ElectiveMilRequestsScreenState();
}

class _ElectiveMilRequestsScreenState extends State<ElectiveMilRequestsScreen> {
  late FToast fToast;
  TeacherResponse? teacherResponse;

  @override
  void initState() {
    // TODO: implement initState
    super.initState();
    fToast = FToast();
    fToast.init(context);
    fetchGetElective();
    fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    log("ElectiveMilScreens");
    log("sectionID ${widget.sectionId}");
    log("classId ${widget.subjectID}");

  }
  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }
  Future<ElectiveMilModel?> fetchGetElective() async {
    ElectiveMilModel? response = await context
        .read<TeacherApprovalProvider>()
        .getElectiveMilData(
            widget.sectionId, widget.subjectID, context, fToast);
    setState(() {});

    return response;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: double.infinity,
              height: 180,
              decoration: BoxDecoration(
                color: Colors.red,
                image: DecorationImage(
                    image: AssetImage(ImageConstant.studentBg),
                    fit: BoxFit.cover),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      IconButton(
                        onPressed: () {
                          Navigator.of(context).pop();
                        },
                        icon: Icon(
                          Icons.arrow_back_rounded,
                          color: Colors.white,
                        ),
                      ),
                      Spacer(),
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
                            style: const TextStyle(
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
                    ],
                  ),
                  Padding(
                    padding: const EdgeInsets.only(left: 20),
                    child: Text(
                      "Hello",
                      style: TextStyle(fontSize: 22, color: Colors.white),
                    ),
                  ),
                  SizedBox(height: 10),
                  Padding(
                    padding: const EdgeInsets.only(left: 20),
                    child: Text(
                      widget.teacherName,
                      style: TextStyle(fontSize: 22, color: Colors.white),
                    ),
                  )
                ],
              ),
            ),
            FutureBuilder(
              future: context
                  .read<TeacherApprovalProvider>()
                  .getElectiveMilData(
                      widget.sectionId, widget.subjectID, context, fToast),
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
                  final studentList = snapshot.data!.studentList;
                  if (studentList != null && studentList.isNotEmpty) {
                    return Expanded(
                      child: ListView.separated(
                        padding: const EdgeInsets.symmetric(
                            vertical: 45, horizontal: 10),
                        shrinkWrap: true,
                        itemCount: studentList.length,
                        itemBuilder: (context, index) {
                          return InkWell(
                            onTap: () {},
                            child: Container(
                              color: Colors.red,
                            ),
                          );
                        },
                        separatorBuilder: (BuildContext context, int index) {
                          return const Column(
                            children: [
                              SizedBox(
                                height: 5,
                              ),
                              Divider(),
                              SizedBox(
                                height: 35,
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
                              SizedBox(height: 10),
                              const Text(
                                "No Students Available",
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
      ),
    );
  }
}
