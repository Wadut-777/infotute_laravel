import 'dart:convert';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/leave/requestLeave/leaveRequestScreen.dart';
import 'package:infotute_app/constant/button/customBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/leave/management/LeaveManagementResponse.dart';
import 'package:infotute_app/provider/teacher/leave/teacherLeaveProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shimmer_animation/shimmer_animation.dart';
import 'package:badges/badges.dart' as badge;

import '../../../../constant/service_constant.dart';
import '../../../../models/Teacher/TeacherResponse.dart';
import '../../../../models/staff/StaffResponse.dart';

class LeaveViewScreen extends StatefulWidget {
  LeaveViewScreen({Key? key, required this.leaveId, this.leaveTypeName, required bool isStaff})
      : super(key: key);
  String leaveId;
  String? leaveTypeName;
  bool isStaff = false;
  @override
  State<LeaveViewScreen> createState() => _LeaveViewScreenState();
}

class _LeaveViewScreenState extends State<LeaveViewScreen> {
  String selectedButton = 'all';
  late FToast fToast;
  List<Map<String, dynamic>> dataList = [];
  TeacherResponse? teacherResponse;
  bool load = true;
  StaffResponse? staffResponse;


  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    // fetchLeaveView();
    fetchLeaveView().then((leaveData) {
      dataList =
          leaveData?.allList?.map((item) => item.toJson()).toList() ?? [];
      setState(() {});
    });
    super.initState();
  }

  @override
  void didChangeDependencies() {
    print('LeaveViewScreen didChangeDependencies');
    if (refresh == true) {
      fetchLeaveView().then((leaveData) {
        dataList =
            leaveData?.allList?.map((item) => item.toJson()).toList() ?? [];
        setState(() {});
      });
      refresh = false;
    } else {}
    setState(() {});

    // OK
    super.didChangeDependencies();
  }

  Future<LeaveManagementResponse?> fetchLeaveView() async {
    LeaveManagementResponse? leaveResponse = await context
        .read<TeacherLeaveProvider>()
        .getLeaveView(widget.leaveId, context, fToast);
    return leaveResponse;
  }

  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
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
    final provider = context.watch<TeacherLeaveProvider>();
    if (load) {
      if (widget.isStaff) {
        fetStaffInfo().then((value) {
          staffResponse = value;
        });
      } else {
        fetTeacherInfo().then((value) {
          teacherResponse = value;
        });
      }
      load = false;
    }
    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 0),
          child: provider.leaveManagementResponse != null &&
                  provider.leaveManagementResponse.toString().isNotEmpty
              ? Column(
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
                        widget.isStaff
                            ? IconButton(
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
                        ) : IconButton(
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
                    Padding(
                      padding: const EdgeInsets.only(left: 15, top: 25),
                      child: Text(
                        // widget.leaveTypeName.toString(),

                        widget.leaveTypeName.toString(),
                        style: const TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.w500,
                            fontSize: 22),
                      ),
                    ),
                    const SizedBox(
                      height: 40,
                    ),
                    Padding(
                      padding: const EdgeInsets.only(top: 15),
                      child: Container(
                        decoration: BoxDecoration(
                          border: Border.all(color: Colors.black26),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Padding(
                          padding: const EdgeInsets.symmetric(
                              vertical: 5, horizontal: 8),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              CustomBadgeButton(
                                text: "All",
                                badgeValue: provider
                                    .leaveManagementResponse!.allList!.length
                                    .toString(),
                                onPressed: () {
                                  handleButtonPressed(
                                    'all',
                                    provider.leaveManagementResponse!.allList!
                                        .map((item) => item.toJson())
                                        .toList(),
                                  );
                                  setState(() {
                                    selectedButton =
                                        'all'; // Update selected button status
                                  });
                                  setState(() {});
                                },
                                selected: selectedButton == 'all',
                              ),
                              CustomBadgeButton(
                                text: "Pending",
                                badgeValue: provider.leaveManagementResponse!
                                    .leavePendingList!.length
                                    .toString(),
                                onPressed: () {
                                  handleButtonPressed(
                                    'pending',
                                    provider.leaveManagementResponse!
                                        .leavePendingList!
                                        .map((item) => item.toJson())
                                        .toList(),
                                  );
                                  setState(() {
                                    selectedButton =
                                        'pending'; // Update selected button status
                                  });
                                  setState(() {});
                                },
                                selected: selectedButton == 'pending',
                              ),
                              CustomBadgeButton(
                                text: "ApprovedList",
                                badgeValue: provider.leaveManagementResponse!
                                    .leaveApprovedList!.length
                                    .toString(),
                                onPressed: () {
                                  handleButtonPressed(
                                    'all',
                                    provider.leaveManagementResponse!
                                        .leaveApprovedList!
                                        .map((item) => item.toJson())
                                        .toList(),
                                  );
                                  setState(() {
                                    selectedButton =
                                        'approved'; // Update selected button status
                                  });
                                  setState(() {});
                                },
                                selected: selectedButton == 'approved',
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                    // const SizedBox(height: 10,),
                    dataList.isNotEmpty && dataList.isNotEmpty
                        ? Expanded(
                            child: ListView.separated(
                              padding: const EdgeInsets.symmetric(vertical: 15),
                              itemCount: dataList.length,
                              shrinkWrap: true,
                              itemBuilder: (context, index) {
                                final leave = dataList[index];
                                return Stack(
                                  children: [
                                    Card(
                                      shape: RoundedRectangleBorder(
                                        borderRadius: BorderRadius.circular(15),
                                      ),
                                      color: Colors.grey.shade400,
                                      child: Padding(
                                        padding: const EdgeInsets.fromLTRB(
                                            10, 12, 0, 10),
                                        child: Column(
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceBetween,
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Row(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                const Text(
                                                  "Reason:",
                                                  style: TextStyle(
                                                      fontSize: 16,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      color: Colors.black),
                                                ),
                                                const SizedBox(
                                                  width: 3,
                                                ),
                                                Expanded(
                                                  child: AutoSizeText(
                                                    leave['reason'],
                                                    style: const TextStyle(
                                                        fontSize: 16,
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        color: Colors.black),
                                                    maxLines: 2,
                                                    maxFontSize: 16,
                                                    minFontSize: 14,
                                                  ),
                                                ),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 25,
                                            ),
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                leave['attachment'] != null &&
                                                        leave['attachment']
                                                            .toString()
                                                            .isNotEmpty
                                                    ? InkWell(
                                                        onTap: () {
                                                          Navigator.push(
                                                              context,
                                                              CustomRoute(
                                                                  builder: (context) => AttachmentFileScreen(
                                                                      url: leave[
                                                                          'attachment'],
                                                                      isShow:
                                                                          true)));
                                                        },
                                                        child: Card(
                                                          color: Colors.white,
                                                          shape: RoundedRectangleBorder(
                                                              borderRadius:
                                                                  BorderRadius
                                                                      .circular(
                                                                          8)),
                                                          child: Padding(
                                                              padding:
                                                                  const EdgeInsets
                                                                      .all(8),
                                                              child:
                                                                  Image.asset(
                                                                ImageConstant
                                                                    .file_attach,
                                                                height: 20,
                                                                color: const Color(
                                                                    0xffADD4DF),
                                                              )
                                                              // Icon(Icons.attach_file,color: Color(0xffADD4DF),),
                                                              ),
                                                        ),
                                                      )
                                                    : Container(),
                                                Card(
                                                  shape: RoundedRectangleBorder(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                              10)),
                                                  color: Theme.of(context)
                                                      .primaryColor,
                                                  child: Padding(
                                                    padding: const EdgeInsets
                                                            .symmetric(
                                                        horizontal: 10,
                                                        vertical: 3),
                                                    child: Row(
                                                      children: [
                                                        const Text(
                                                          "Valid from:",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              fontSize: 12,
                                                              color:
                                                                  Colors.white),
                                                        ),
                                                        Text(
                                                          "${FormatedDate.getOnlyDate(leave['date_from'])} - ${FormatedDate.getOnlyDate(leave['date_till'])}",
                                                          style:
                                                              const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 10,
                                                                  color: Colors
                                                                      .white),
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ),
                                              ],
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    Positioned(
                                      top: 15,
                                      right: 3,
                                      child: Shimmer(
                                        color: Colors.white,
                                        child: Container(
                                          padding: const EdgeInsets.symmetric(
                                              horizontal: 20, vertical: 6),
                                          decoration: const BoxDecoration(
                                            borderRadius: BorderRadius.only(
                                              topLeft: Radius.circular(15),
                                              bottomLeft: Radius.circular(15),
                                            ),
                                            color: Color(0xffADD4DF),
                                          ),
                                          child: Text(
                                            leave['status'],
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 14,
                                                color: Colors.white),
                                          ),
                                        ),
                                      ),
                                    ),
                                  ],
                                );
                              },
                              separatorBuilder:
                                  (BuildContext context, int index) {
                                return const SizedBox(
                                  height: 15,
                                );
                              },
                            ),
                          )
                        : const Expanded(
                          child: Center(
                              child: Text(
                                "No Leaves Available",
                                style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.black),
                              ),
                            ),
                        ),
                  ],
                )
              : CustomLoader(),
        ),
        floatingActionButton: FloatingActionButton(
          backgroundColor: const Color(0xff0086C8),
          onPressed: () async {
            await showDialog(
              context: context,
              builder: (BuildContext context) {
                return LeaveRequestScreen(
                  leaveType:
                  widget.leaveTypeName.toString(),
                  leaveId: widget.leaveId,
                );
              },
            );
          },
          child: const Icon(
            Icons.add,
            color: Colors.black,
            size: 30,
          ),
        ),
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }

    setState(() {});
  }
}
