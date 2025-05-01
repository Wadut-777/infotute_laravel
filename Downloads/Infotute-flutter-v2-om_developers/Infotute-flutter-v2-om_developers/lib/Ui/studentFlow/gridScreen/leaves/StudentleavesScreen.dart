// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/leaves/AttachmentView.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/leave/requestLeave/leaveRequestScreen.dart';
import 'package:infotute_app/constant/button/customBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Teacher/Approvals/leave/LeaveApproveResponse.dart';
import 'package:infotute_app/models/student/studetnsLeaveDataResponse.dart';
import 'package:infotute_app/provider/Student/studentAttendanceProvider.dart';
import 'package:infotute_app/provider/teacher/Approval/teacherApprovalProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';
import 'package:super_banners/super_banners.dart';

import '../../../../constant/route/customRoute.dart';
import '../../../../models/ParentResponse.dart';
import '../../../../models/Students.dart';

class StudentLeaveScreen extends StatefulWidget {
  StudentLeaveScreen({Key? key, required this.parentResponse,required this.index}) : super(key: key);
  ParentResponse? parentResponse;
  int index;

  @override
  State<StudentLeaveScreen> createState() => _StudentLeaveScreenState();
}

class _StudentLeaveScreenState extends State<StudentLeaveScreen> {
  String selectedButton = 'all';
  late FToast fToast;
  List<Map<dynamic, dynamic>> dataList = [];
  bool refresh = true;
  List<Students>? students;
  Students? _selectedStudent;

  // List<dynamic> dataList = [];

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    students = widget.parentResponse!.students;
    _selectedStudent = students![widget.index];
    super.initState();
  }

  Future<StudentLeaveRequestResponse?> fetchLeaveApproveData() async {
    StudentLeaveRequestResponse? response = await context
        .read<StudentAttendanceProvider>()
        .studentLeaveData(fToast, context, _selectedStudent!.unique_id!);
    return response;
  }

  @override
  void didChangeDependencies() {
    // TODO: implement didChangeDependencies
    if (refresh) {
      fetchLeaveApproveData().then(
        (response) {
          if (response != null && response.toString().isNotEmpty) {
            setState(() {
              dataList =
                  response.allList.map((item) => item.toJson()).toList() ?? [];
              log("StudentLeaveScreen Data $dataList");
              refresh = false;
              // isLoading = false;
              // print("IsLOADING>>${isLoading}");
              // staffAttendanceFullDetailsResponse =
              //     response;
            });
          }
          // dataList = leaveData!.allList.map((item) => item.toJson()).toList();
          // setState(() {});
        },
      );
    }
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<StudentAttendanceProvider>();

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
                  children: [
                    IconButton(
                      onPressed: () {
                        Navigator.of(context).pop(true);
                      },
                      icon: const Icon(
                        Icons.arrow_back_ios_new,
                        color: Colors.white,
                      ),
                    ),
                  ],
                ),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Padding(
                      padding: EdgeInsets.only(left: 15),
                      child: Text(
                        "Leaves",
                        style: TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.w500,
                            fontSize: 22),
                      ),
                    ),

                    if (widget.parentResponse!.students!.length > 1)
                      PopupMenuButton<Students>(
                        offset: const Offset(0, -15),
                        onSelected: (student) {
                          setState(() {
                            _selectedStudent = student;
                            fetchLeaveApproveData().then(
                                  (response) {
                                if (response != null && response.toString().isNotEmpty) {
                                  setState(() {
                                    dataList =
                                        response.allList.map((item) => item.toJson()).toList() ?? [];
                                    log("StudentLeaveScreen Data $dataList");
                                    refresh = false;
                                  });
                                }
                              },
                            );;
                            // _updateGridScreen();
                          });
                        },
                        color: Colors.transparent,
                        //Theme.of(context).primaryColor,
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
                                          padding: const EdgeInsets
                                              .symmetric(
                                              vertical: 5,
                                              horizontal: 8),
                                          child: Container(
                                            height: 30,
                                            width: 30,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                              BorderRadius
                                                  .circular(15),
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
                                                  fit: BoxFit
                                                      .cover,
                                                  alignment:
                                                  Alignment
                                                      .center)
                                                  : DecorationImage(
                                                  image:
                                                  AssetImage(ImageConstant.student.toString()),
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
                                                fontSize: 18,
                                                color: Colors.white),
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
                                        color: Colors.white,
                                        width: 1),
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
                                        alignment:
                                        Alignment.center)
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
                  ],
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),
          provider.studentLeaveRequestResponse != null &&
                  provider.studentLeaveRequestResponse.toString().isNotEmpty
              ? Expanded(
                  child: Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 10),
                    child: Column(
                      children: [
                        Container(
                          height: 65,
                          width: double.infinity,
                          decoration: BoxDecoration(
                            border: Border.all(
                              color: Colors.black38,
                            ),
                            borderRadius: BorderRadius.circular(10),
                          ),
                          padding: const EdgeInsets.all(10),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              CustomBadgeButton(
                                text: "All",
                                badgeValue: provider
                                    .studentLeaveRequestResponse!.allList.length
                                    .toString(),
                                onPressed: () {
                                  handleButtonPressed(
                                    'all',
                                    provider
                                        .studentLeaveRequestResponse!.allList
                                        .map((item) => item.toJson())
                                        .toList(),
                                  );
                                  setState(() {
                                    selectedButton =
                                        'all'; // Update selected button status
                                  });
                                },
                                selected: selectedButton == 'all',
                              ),
                              CustomBadgeButton(
                                text: "Pending",
                                badgeValue: provider
                                    .studentLeaveRequestResponse!
                                    .leavePendingList
                                    .length
                                    .toString(),
                                onPressed: () {
                                  handleButtonPressed(
                                      'pending',
                                      provider.studentLeaveRequestResponse!
                                          .leavePendingList
                                          .map((item) => item.toJson())
                                          .toList());
                                  setState(() {
                                    selectedButton =
                                        'pending'; // Update selected button status
                                  });
                                },
                                selected: selectedButton == 'pending',
                              ),
                              CustomBadgeButton(
                                text: "Approved List",
                                badgeValue: provider
                                    .studentLeaveRequestResponse!
                                    .leaveApprovedList
                                    .length
                                    .toString(),
                                onPressed: () {
                                  handleButtonPressed(
                                      'approved',
                                      provider.studentLeaveRequestResponse!
                                          .leaveApprovedList
                                          .map((item) => item.toJson())
                                          .toList());
                                  setState(() {
                                    selectedButton =
                                        'approved'; // Update selected button status
                                  });
                                },
                                selected: selectedButton == 'approve',
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        Expanded(
                          child: dataList.isNotEmpty && dataList.isNotEmpty
                              ? ListView.separated(
                                  padding: EdgeInsets.zero,
                                  // physics: NeverScrollableScrollPhysics(),
                                  shrinkWrap: true,
                                  itemCount: dataList.length,
                                  itemBuilder: (context, index) {
                                    final item = dataList[index];
                                    final appliedDate = item['applied_date']
                                        .toString()
                                        .replaceAll('T', " ");
                                    final approvedDate = item['approved_date']
                                        .toString()
                                        .replaceAll('T', " ");

                                    return InkWell(
                                      onTap: () {},
                                      child: Stack(
                                        children: [
                                          Container(
                                            decoration: BoxDecoration(
                                              color: item["status"] == "pending"
                                                  ? const Color(0xffD6D6D6)
                                                  : (item["status"] ==
                                                          "cancelled"
                                                      ? const Color(0xffFFCBCA)
                                                      : (item["status"] ==
                                                              "approved"
                                                          ? const Color(
                                                              0xffD1FFBD)
                                                          : Colors.white)),
                                              borderRadius:
                                                  BorderRadius.circular(15),
                                            ),
                                            padding: const EdgeInsets.fromLTRB(
                                                10, 0, 0, 15),
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const SizedBox(
                                                  width: 3,
                                                ),
                                                Row(
                                                  children: [
                                                    const SizedBox(
                                                      width: 10,
                                                    ),
                                                    Column(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      children: [
                                                        const SizedBox(
                                                          height: 10,
                                                        ),
                                                        Row(
                                                          children: [
                                                            const Text(
                                                              "Reason: ",
                                                              style: TextStyle(
                                                                  fontSize: 16,
                                                                  color: Colors
                                                                      .black,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500),
                                                            ),
                                                            Text(
                                                              item['reason'],
                                                              style: const TextStyle(
                                                                  fontSize: 16,
                                                                  color: Colors
                                                                      .black54),
                                                            ),
                                                          ],
                                                        ),
                                                      ],
                                                    ),
                                                  ],
                                                ),
                                                Padding(
                                                  padding:
                                                      const EdgeInsets.only(
                                                          left: 10.0, top: 3),
                                                  child: Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Center(
                                                          child: Text(
                                                        "${FormatedDate.getOnlyDate(item['date_from'])} - ${FormatedDate.getOnlyDate(item['date_till'])}",
                                                        style: const TextStyle(
                                                            fontSize: 13,
                                                            color: Colors.black,
                                                            fontWeight:
                                                                FontWeight
                                                                    .bold),
                                                      )),
                                                      if (item["attachment"] != "")
                                                        Padding(
                                                          padding:
                                                          const EdgeInsets.only(
                                                              left: 10.0,bottom: 10,right: 30),
                                                          child: InkWell(
                                                            onTap: () {
                                                              String extension = item[
                                                              "attachment"]
                                                                  .substring(item[
                                                              "attachment"]
                                                                  .lastIndexOf(
                                                                  "."));
                                                              if (extension ==
                                                                  ".pdf") {
                                                                // open pdf
                                                                Navigator.push(
                                                                    context,
                                                                    CustomRoute(
                                                                        builder:
                                                                            (context) =>
                                                                            AttachmentView(
                                                                              attachPath:
                                                                              item["attachment"],
                                                                              attachType:
                                                                              "pdf",
                                                                              downloadable: "no",
                                                                            )));
                                                              } else if (extension ==
                                                                  ".jpg" ||
                                                                  extension ==
                                                                      ".jpeg" ||
                                                                  extension ==
                                                                      ".png") {
                                                                // open image view
                                                                Navigator.push(
                                                                    context,
                                                                    CustomRoute(
                                                                        builder:
                                                                            (context) =>
                                                                            AttachmentView(
                                                                              attachPath:
                                                                              item["attachment"],
                                                                              attachType:
                                                                              "img",
                                                                              downloadable: "no",
                                                                            )));
                                                              } else {
                                                                Fluttertoast.showToast(
                                                                    msg:
                                                                    "Not valid file");
                                                              }
                                                            },
                                                            child: Container(
                                                                padding:
                                                                EdgeInsets.all(5),
                                                                decoration:
                                                                BoxDecoration(
                                                                  color: Colors.white,
                                                                  borderRadius:
                                                                  BorderRadius
                                                                      .circular(
                                                                      5),
                                                                ),
                                                                height: 30,
                                                                width: 30,
                                                                child: Image.asset(
                                                                    ImageConstant
                                                                        .file_attach)),
                                                          ),
                                                        ),
                                                    ],
                                                  ),
                                                ),
                                                SizedBox(height: 5),
                                                  Padding(
                                                  padding:
                                                      const EdgeInsets.only(
                                                          left: 10.0),
                                                  child: Row(
                                                    children: [
                                                       if(item["assigned_to"]["name"] != "") ...[
                                                        CircleAvatar(
                                                            radius: 30,
                                                            backgroundColor: Colors.black,
                                                            child: ClipOval(
                                                              child: Image.network(
                                                                item["assigned_to"]["photo"],
                                                                fit: BoxFit.cover,
                                                                height: 60,  // Ensure the height is large enough to cover the circle area
                                                                width: 60,   // Ensure the width is large enough to cover the circle area
                                                              ),
                                                            ),
                                                        ),
                                                        Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .only(
                                                                  left: 8.0),
                                                          child: Column(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .start,
                                                            crossAxisAlignment:
                                                                CrossAxisAlignment
                                                                    .start,
                                                            children: [
                                                              const  Text("Approver : ", style: TextStyle(fontWeight: FontWeight.bold),),
                                                              Text(item[
                                                                      "assigned_to"]
                                                                  ["name"]),
                                                              Text(item[
                                                                      "assigned_to"]
                                                                  [
                                                                  "designation"]),
                                                            ],
                                                          ),
                                                        ),
                                                      ],
                                                      if (item["status"] ==
                                                          "pending")
                                                        Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .only(
                                                                  left: 30,
                                                                  right: 15.0),
                                                          child: InkWell(
                                                            onTap: () async {
                                                              Map? response = await context
                                                                  .read<
                                                                      StudentAttendanceProvider>()
                                                                  .studentLeaveCancel(
                                                                      fToast,
                                                                      context,
                                                                      _selectedStudent!.unique_id!,
                                                                      item["id"],
                                                                      {
                                                                    "status":
                                                                        "cancelled"
                                                                  }).then(
                                                                      (value) {
                                                                setState(() {
                                                                  refresh =
                                                                      true;
                                                                });
                                                              });
                                                            },
                                                            child: Container(
                                                              height: 40,
                                                              width: 40,
                                                              decoration:
                                                                  BoxDecoration(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            40),
                                                                color:
                                                                    Colors.red,
                                                              ),
                                                              child: Center(
                                                                  child: Icon(
                                                                Icons.close,
                                                                color: Colors
                                                                    .white,
                                                              )),
                                                            ),
                                                          ),
                                                        ),
                                                    ],
                                                  ),
                                                )
                                              ],
                                            ),
                                          ),
                                          Positioned(
                                            top: 0,
                                            right: 0,
                                            child: CornerBanner(
                                              bannerPosition:
                                                  CornerBannerPosition.topRight,
                                              bannerColor: item["status"] ==
                                                      "pending"
                                                  ? const Color(0xFF0086C8)
                                                  : (item["status"] ==
                                                          "cancelled"
                                                      ? Colors.red
                                                      : (item["status"] ==
                                                              "approved"
                                                          ? Colors.lightGreen
                                                          : const Color(
                                                              0xFF0086C8))),
                                              child: Text(
                                                item["status"],
                                                style: TextStyle(
                                                    color: Colors.white,
                                                    fontSize: 10),
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                    );
                                  },
                                  separatorBuilder:
                                      (BuildContext context, int index) {
                                    return const SizedBox(
                                      height: 10,
                                    );
                                  },
                                )
                              : const Center(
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
                    ),
                  ),
                )
              : CustomLoader(),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          await showDialog(
            context: context,
            builder: (BuildContext context) {
              return LeaveRequestScreen(
                leaveType: "",
                leaveId: _selectedStudent!.unique_id!,
              ); // Change leave screen from here
            },
          );
        },
        backgroundColor: const Color(0xff0086C8),
        child: const Icon(
          Icons.add,
          color: Colors.black,
          size: 30,
        ),
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (kDebugMode) {
      print("handle..");
    }
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }
    setState(() {});
  }
}
