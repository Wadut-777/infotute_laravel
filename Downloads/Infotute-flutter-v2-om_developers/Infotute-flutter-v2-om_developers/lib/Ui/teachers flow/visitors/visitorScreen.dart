// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:convert';
import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/visitors/visitDetail/visitorDetailScreen.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/visitor/TeacherVisitorResponse.dart';
import 'package:infotute_app/provider/teacher/visitor/teacherVisitorProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shimmer_animation/shimmer_animation.dart';
import 'package:badges/badges.dart' as badge;
import '../../../constant/color/colorConstant.dart';
import '../../../constant/service_constant.dart';
import '../../../models/staff/StaffResponse.dart';

class VisitorScreen extends StatefulWidget {
  const VisitorScreen({Key? key}) : super(key: key);

  @override
  State<VisitorScreen> createState() => _VisitorScreenState();
}

class _VisitorScreenState extends State<VisitorScreen> {
  late FToast fToast;
  StaffResponse? staffResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchTeacherVisitor();
    fetStaffInfo().then((value) {
      staffResponse = value;
    });
    super.initState();
  }

  Future<TeacherVisitorResponse?> fetchTeacherVisitor() async {
    TeacherVisitorResponse? response = await context
        .read<TeacherVisitorProvider>()
        .getVisitor(fToast, context);
    setState(() {});

    return response;
  }

  @override
  void didChangeDependencies() {
    log('VisitorScreen didChangeDependencies');
    log('refresh $refresh');

    // if (refresh == true) {
    context.read<TeacherVisitorProvider>().getVisitor(fToast, context);
    // refresh = false;
    // } else {}
    super.didChangeDependencies();
  }

  Future<StaffResponse?> fetStaffInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    StaffResponse? response = StaffResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.staff2Info)!));
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 120,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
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
                                builder: (context) =>
                                    NotificationScreen(isShow: true)));
                      },
                      icon: staffResponse != null && staffResponse!.staff!
                          .pushNotificationCount! !=
                          null &&
                          staffResponse!.staff!
                              .pushNotificationCount! !=
                              "0"
                          ? badge.Badge(
                        // Use the value of push_notification_count from the parentResponse to set the badge count
                        badgeContent: Text(
                          staffResponse!.staff!
                              .pushNotificationCount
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
                          // padding: const EdgeInsets.all(5),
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
                          : const Icon(
                        Icons.notifications_none_outlined,
                        color: Colors.white,
                        size: 30,
                      ),
                    ),
                  ],
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "My Visitors",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 20),
                  ),
                ),
              ],
            ),
          ),
          FutureBuilder(
              future: context
                  .read<TeacherVisitorProvider>()
                  .getVisitor(fToast, context),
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
                    child: Text('No visits available'),
                  );
                } else {
                  if (snapshot.data != null) {
                    final visitorData = snapshot.data!.visitorsList;
                    log("VFFF $visitorData");
                    if (visitorData!.isNotEmpty && visitorData.length != 0) {
                      return Expanded(
                        child: ListView.separated(
                          padding: const EdgeInsets.symmetric(vertical: 40),
                          shrinkWrap: true,
                          itemCount: visitorData.length,
                          itemBuilder: (context, index) {
                            final visitor = visitorData[index];

                            return InkWell(
                              onTap: () async {
                                await showDialog(
                                    context: context,
                                    builder: (BuildContext context) {
                                      return VisitorDetailScreen(
                                          visitor: visitor);
                                    }).then((value) {
                                      setState(() {

                                      });
                                });
                              },
                              child: Stack(
                                children: [
                                  Container(
                                    decoration: BoxDecoration(
                                      color: Colors.grey.shade400,
                                      borderRadius: BorderRadius.circular(15),
                                    ),
                                    padding: const EdgeInsets.fromLTRB(
                                        10, 25, 8, 15),
                                    child: Column(
                                      children: [
                                        Row(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.center,
                                          children: [
                                            Container(
                                              height: 60,
                                              width: 60,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(30),
                                                border: Border.all(
                                                    color: Colors.white,
                                                    width: 1),
                                                image: visitor.image != null &&
                                                        visitor.image
                                                            .toString()
                                                            .isNotEmpty
                                                    ? DecorationImage(
                                                        image: NetworkImage(
                                                            visitor.image
                                                                .toString()),
                                                        fit: BoxFit.cover,
                                                        alignment:
                                                            Alignment.center)
                                                    : DecorationImage(
                                                        image: AssetImage(
                                                            ImageConstant
                                                                .teacher)),
                                              ),
                                            ),
                                            const SizedBox(
                                              width: 5,
                                            ),
                                            Expanded(
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Row(
                                                    children: [
                                                      const Text(
                                                        "Visitor No:",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w600,
                                                            fontSize: 18,
                                                            color:
                                                                Colors.black),
                                                      ),
                                                      const SizedBox(
                                                        width: 3,
                                                      ),
                                                      Text(
                                                        visitor.visitorNumber
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 16,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color:
                                                                Colors.black),
                                                      )
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    height: 15,
                                                  ),
                                                  Row(
                                                    children: [
                                                      const AutoSizeText(
                                                        "Visitor Name:",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w600,
                                                            fontSize: 18,
                                                            color:
                                                                Colors.black),
                                                      ),
                                                      const SizedBox(
                                                        width: 3,
                                                      ),
                                                      Expanded(
                                                        child: AutoSizeText(
                                                          visitor.name
                                                              .toString(),
                                                          style:
                                                              const TextStyle(
                                                                  fontSize: 16,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                          maxLines: 1,
                                                        ),
                                                      )
                                                    ],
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
                                          mainAxisAlignment:
                                              MainAxisAlignment.end,
                                          children: [
                                            Container(
                                              decoration: BoxDecoration(
                                                color: Theme.of(context)
                                                    .primaryColor,
                                                borderRadius:
                                                    BorderRadius.circular(10),
                                              ),
                                              padding:
                                                  const EdgeInsets.symmetric(
                                                      horizontal: 10,
                                                      vertical: 5),
                                              child: Row(
                                                children: [
                                                  const Text(
                                                    "Visit Time:",
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 10,
                                                        color: Colors.white),
                                                  ),
                                                  const SizedBox(
                                                    width: 5,
                                                  ),
                                                  Text(
                                                    visitor.visitTime != null &&
                                                            visitor.visitTime
                                                                .toString()
                                                                .isNotEmpty
                                                        ? FormatedDate
                                                            .getFullDate(visitor
                                                                .visitTime
                                                                .toString())
                                                        : "",
                                                    style: const TextStyle(
                                                        fontSize: 10,
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        color: Colors.white),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                  ),
                                  Positioned(
                                    top: 10,
                                    right: 0,
                                    child: Shimmer(
                                      color: visitor.status == 'approved'
                                          ? const Color(0xff0CC541)
                                          : const Color(0xffF83E5C),
                                      child: Container(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 25, vertical: 8),
                                        decoration: const BoxDecoration(
                                          borderRadius: BorderRadius.only(
                                            topLeft: Radius.circular(15),
                                            bottomLeft: Radius.circular(15),
                                          ),
                                          color: Colors.white,
                                        ),
                                        child: Text(
                                          visitor.status.toString(),
                                          style: TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 14,
                                              color: visitor.status ==
                                                      'approved'
                                                  ? const Color(0xff0CC541)
                                                  : const Color(0xffF83E5C)),
                                        ),
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                            );
                          },
                          separatorBuilder: (context, item) {
                            return const SizedBox(
                              height: 20,
                            );
                          },
                        ),
                      );
                    } else {
                      return Column(
                        children: [
                          SizedBox(height: 50),
                          Center(
                            child: Text(
                              'No visits available',
                              style: TextStyle(fontWeight: FontWeight.bold),
                            ),
                          ),
                        ],
                      );
                    }
                  } else {
                    return CustomLoader();
                  }
                }
              }),
        ],
      ),
    );
  }

/*Future<void> createVisit(BuildContext context) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return const CreateVisit();
      },
    );
  }*/
}
