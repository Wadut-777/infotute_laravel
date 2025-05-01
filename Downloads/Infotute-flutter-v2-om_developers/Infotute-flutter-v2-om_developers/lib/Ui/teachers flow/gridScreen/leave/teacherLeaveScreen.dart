import 'dart:convert';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/leave/leaveViewScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/leave/LeaveListResponse.dart';
import 'package:infotute_app/provider/teacher/leave/teacherLeaveProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';
import '../../../../constant/service_constant.dart';
import '../../../../models/Teacher/TeacherResponse.dart';

class TeacherLeaveScreen extends StatefulWidget {
  const TeacherLeaveScreen({Key? key}) : super(key: key);

  @override
  State<TeacherLeaveScreen> createState() => _TeacherLeaveScreenState();
}

class _TeacherLeaveScreenState extends State<TeacherLeaveScreen> {
  late FToast fToast;
  TeacherResponse? teacherResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchLeaveList();
    fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    super.initState();
  }

  Future<LeaveListResponse?> fetchLeaveList() async {
    LeaveListResponse? listResponse = await context
        .read<TeacherLeaveProvider>()
        .getLeaveList(context, fToast);
    return listResponse;
  }
  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherLeaveProvider>();

    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 0),
          child: Column(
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
                padding: EdgeInsets.only(left: 15, top: 25),
                child: Text(
                  "My Applied Leaves",
                  style: TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.w500,
                      fontSize: 22),
                ),
              ),
              const SizedBox(
                height: 30,
              ),
              provider.leaveListResponse != null &&
                      provider.leaveListResponse.toString().isNotEmpty
                  ? provider.leaveListResponse!.leaveManagementList != null &&
                          provider.leaveListResponse!.leaveManagementList!
                              .isNotEmpty
                      ? Expanded(
                        child: ListView.separated(
                            itemCount: provider
                                .leaveListResponse!.leaveManagementList!.length,
                            shrinkWrap: true,
                            itemBuilder: (context, index) {
                              final leaveList = provider
                                  .leaveListResponse!.leaveManagementList![index];
                              return InkWell(
                                onTap: () {
                                  Navigator.push(
                                      context,
                                      CustomRoute(
                                          builder: (context) => LeaveViewScreen(
                                                leaveId: leaveList.id.toString(),
                                                 leaveTypeName: leaveList.leaveType
                                                    .toString(),
                                            isStaff: false,
                                              )));
                                },
                                child: Card(
                                  color: Colors.grey.shade400,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(15),
                                  ),
                                  child: Padding(
                                    padding: const EdgeInsets.all(10),
                                    child: Column(
                                      children: [
                                        Row(
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceBetween,
                                          children: [
                                            Text(
                                              leaveList.leaveType.toString(),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              "Apply",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 16,
                                                  color: Colors.green.shade900),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceEvenly,
                                          children: [
                                            Card(
                                              elevation: 0,
                                              shape: RoundedRectangleBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(10)),
                                              color: const Color(0xffD5F1F7),
                                              child: Padding(
                                                padding: const EdgeInsets.all(10),
                                                child: Column(
                                                  children: [
                                                    Text(
                                                      leaveList.leaveAssigned
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 16,
                                                          color: Colors.black54),
                                                    ),
                                                    const Text(
                                                      "Assigned",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 14,
                                                          color: Colors.black54),
                                                    )
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Card(
                                              elevation: 0,
                                              shape: RoundedRectangleBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(10)),
                                              color: const Color(0xffFFB63D),
                                              child: Padding(
                                                padding: const EdgeInsets.all(10),
                                                child: Column(
                                                  children: [
                                                    Text(
                                                      leaveList.leavePending
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 16,
                                                          color: Colors.black54),
                                                    ),
                                                    const Text(
                                                      "Applied",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 14,
                                                          color: Colors.black54),
                                                    )
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Card(
                                              elevation: 0,
                                              shape: RoundedRectangleBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(10)),
                                              color: const Color(0xff7FBB49),
                                              child: Padding(
                                                padding: const EdgeInsets.all(10),
                                                child: Column(
                                                  children: [
                                                    Text(
                                                      leaveList.leaveAvailable
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 16,
                                                          color: Colors.black54),
                                                    ),
                                                    const Text(
                                                      "Remaining",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          fontSize: 14,
                                                          color: Colors.black54),
                                                    )
                                                  ],
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Text(
                                          "Valid From: ${DateFormat("dd-MM-yyyy").format( DateFormat("yyyy-MM-dd").parse(leaveList.validFrom!))} To ${DateFormat("dd-MM-yyyy").format( DateFormat("yyyy-MM-dd").parse(leaveList.validTill!))}",
                                          style: const TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black45),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              );
                            },
                            separatorBuilder: (BuildContext context, int index) {
                              return const SizedBox(
                                height: 15,
                              );
                            },
                          ),
                      )
                      : const Center(
                          child: Text("No Leave available"),
                        )
                  : Expanded(child: CustomLoader()),
            ],
          ),
        ),
      ),
    );
  }
}
