// ignore_for_file: prefer_const_constructors

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Approval/reconsiliation/staffReconciliationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/widget/Leave/leaveScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/widget/identity/identityImageScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/widget/reconciliation/reconciliationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/widget/regularization/regularizationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/visitors/visitorScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/Approvals/ApproveCountResponse.dart';
import 'package:infotute_app/models/permissionCheck/PermissionCheckResponse.dart';
import 'package:infotute_app/models/staff/Approval/StaffApprovalCountResponse.dart';
import 'package:infotute_app/provider/staff/Approval/staffApprovalProvider.dart';
import 'package:infotute_app/provider/teacher/Approval/teacherApprovalProvider.dart';
import 'package:provider/provider.dart';

class StaffApprovalScreen extends StatefulWidget {
  StaffApprovalScreen({Key? key, required this.name}) : super(key: key);

  String name;
  @override
  State<StaffApprovalScreen> createState() => _StaffApprovalScreenState();
}

class _StaffApprovalScreenState extends State<StaffApprovalScreen> {
  late FToast fToast;
  PermissionCheckResponse? permissionCheckResponse;
  StaffApprovalCountResponse? approveCountResponse;
  List<String?> modulesToShow = [];

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchPermissionsAndApproveCount();
    super.initState();
  }

  Future<void> fetchPermissionsAndApproveCount() async {
    await checkPermission(); // Call the permission check API
    // Now, check the permission status for modules with status == 1
    if (permissionCheckResponse != null) {
      // Assuming the permissionCheckResponse contains a list of modules and their status.
      // Replace 'YOUR_MODULE_LIST' with the actual list of modules in your PermissionCheckResponse class.

      modulesToShow = permissionCheckResponse!.rolePermissionList!
          .where((module) => module.status == "1")
          .map((module) => module.moduleName)
          .toList();

      /*    // Filter the modulesToShow list based on module names you want to display
      List<String> modulesToDisplay = ["identity", "regularization", "leave", "visitor", "reconciliation"];
      modulesToShow.retainWhere((module) => modulesToDisplay.contains(module.moduleName));*/

      setState(() {});
      // Now you can display the modules based on their status.
      // If the modulesToShow list is empty, it means there are no modules with status == 1.
      // Otherwise, you can display the modules as needed.

      if (modulesToShow.isNotEmpty) {
        // Display the modules with status == 1
        print("Modules with status == 1: ${modulesToShow}");

        // Now, call the getApproveCountList API
        await fetchApproveCountList();
      } else {
        // No modules with status == 1, handle this scenario
        print("No modules with status == 1 found.");
      }
    }
  }

  Future<void> checkPermission() async {
    permissionCheckResponse = await context
        .read<TeacherApprovalProvider>()
        .checkPermission(context, fToast);
  }

  Future<void> fetchApproveCountList() async {
    approveCountResponse = await context
        .read<StaffApprovalProvider>()
        .getApproveCountList(context, fToast);
    if (approveCountResponse != null) {
      // Here you have access to the data from the getApproveCountList API.
      // You can display this data as needed.
      print("Approve Count Response: $approveCountResponse");
    } else {
      // Handle the scenario when approveCountResponse is null (API call failed).
      print("Failed to fetch approval count list.");
    }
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
                  ],
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Approvals",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 20),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),
          Consumer<StaffApprovalProvider>(
            builder: (BuildContext context, value, Widget? child) {
              return value.staffApprovalCountResponse != null &&
                      value.staffApprovalCountResponse.toString().isNotEmpty
                  ? Expanded(
                      child: Padding(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 10, vertical: 20),
                        child: SingleChildScrollView(
                          child: Column(
                            children: [
                              modulesToShow.contains("identity")
                                  ? InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    IdentityImageScreen()));
                                      },
                                      child: Card(
                                        color: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(25)),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.fromLTRB(
                                                  40, 20, 15, 10),
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant
                                                        .indentityApproval,
                                                    height: 50,
                                                    color: Colors.black54,
                                                  ),
                                                  SizedBox(
                                                    width: 18,
                                                  ),
                                                  Text(
                                                    "Identity Approvals",
                                                    style:
                                                        TextStyle(fontSize: 25),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 10, 15),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .approved
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.green,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "APPROVED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color:
                                                                  Colors.green,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .rejected
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.red,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "REJECTED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors.red,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .blueAccent),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .pending
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors
                                                                .blueAccent,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "PENDING",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors
                                                                  .blueAccent,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    )
                                  : Container(),
                              SizedBox(
                                height: 20,
                              ),
                              modulesToShow.contains("regularization")
                                  ? InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    RegularizationScreen()));
                                      },
                                      child: Card(
                                        color: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(25)),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.fromLTRB(
                                                  40, 20, 15, 10),
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant
                                                        .regularization,
                                                    height: 50,
                                                    color: Colors.black54,
                                                  ),
                                                  SizedBox(
                                                    width: 18,
                                                  ),
                                                  Text(
                                                    "Regularisation",
                                                    style:
                                                        TextStyle(fontSize: 25),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 10, 15),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          '',
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.green,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "APPROVED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color:
                                                                  Colors.green,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 20),
                                                        child: Text(
                                                          '',
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.red,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "REJECTED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors.red,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .blueAccent),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          '',
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors
                                                                .blueAccent,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "PENDING",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors
                                                                  .blueAccent,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    )
                                  : Container(),
                              SizedBox(
                                height: 20,
                              ),
                              modulesToShow.contains("leave-student")
                                  ? InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    LeaveScreen()));
                                      },
                                      child: Card(
                                        color: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(25)),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.fromLTRB(
                                                  40, 20, 15, 10),
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.leaveRequest,
                                                    height: 50,
                                                    color: Colors.black54,
                                                  ),
                                                  SizedBox(
                                                    width: 18,
                                                  ),
                                                  Text(
                                                    "Leave Approvals",
                                                    style:
                                                        TextStyle(fontSize: 25),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 10, 15),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .leaveCount!
                                                              .approved
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.green,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "APPROVED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color:
                                                                  Colors.green,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .leaveCount!
                                                              .rejected
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.red,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "REJECTED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors.red,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .blueAccent),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .leaveCount!
                                                              .pending
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors
                                                                .blueAccent,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "PENDING",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors
                                                                  .blueAccent,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    )
                                  : Container(),
                              /*SizedBox(
                                height: 20,
                              ),*/
                              modulesToShow.contains("teacher/staff")
                                  ? InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    VisitorScreen()));
                                      },
                                      child: Card(
                                        color: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(25)),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.fromLTRB(
                                                  40, 20, 15, 10),
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.visitors,
                                                    height: 50,
                                                    color: Colors.black54,
                                                  ),
                                                  SizedBox(
                                                    width: 18,
                                                  ),
                                                  Text(
                                                    "Visitors ss",
                                                    style:
                                                        TextStyle(fontSize: 25),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 10, 15),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .myVisitorCount!
                                                              .approved
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.green,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "APPROVED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color:
                                                                  Colors.green,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .rejected
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.red,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "REJECTED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors.red,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .blueAccent),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .pending
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors
                                                                .blueAccent,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "PENDING",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors
                                                                  .blueAccent,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    )
                                  : Container(),
                              SizedBox(
                                height: 20,
                              ),
                              modulesToShow.contains("visitor")
                                  ? InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    VisitorScreen()));
                                      },
                                      child: Card(
                                        color: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(25)),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.fromLTRB(
                                                  40, 20, 15, 10),
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.visitors,
                                                    height: 50,
                                                    color: Colors.black54,
                                                  ),
                                                  SizedBox(
                                                    width: 18,
                                                  ),
                                                  Text(
                                                    "Visitors Approvals",
                                                    style:
                                                        TextStyle(fontSize: 25),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 10, 15),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .myVisitorCount!
                                                              .approved
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.green,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "APPROVED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color:
                                                                  Colors.green,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .rejected
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.red,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "REJECTED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors.red,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .blueAccent),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .identityCount!
                                                              .pending
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors
                                                                .blueAccent,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "PENDING",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors
                                                                  .blueAccent,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    )
                                  : Container(),
                              SizedBox(
                                height: 20,
                              ),
                              modulesToShow.contains("reconciliation")
                                  ? InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffReconciliationScreen(
                                                      name: widget.name,
                                                    )));
                                      },
                                      child: Card(
                                        color: ColorConstant.cardbg,
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                                BorderRadius.circular(25)),
                                        child: Column(
                                          children: [
                                            Padding(
                                              padding: EdgeInsets.fromLTRB(
                                                  40, 20, 15, 10),
                                              child: Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.reconsilation,
                                                    height: 50,
                                                    color: Colors.black54,
                                                  ),
                                                  SizedBox(
                                                    width: 18,
                                                  ),
                                                  Text(
                                                    "Reconciliation ",
                                                    style:
                                                        TextStyle(fontSize: 25),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 10, 15),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .reconciliationCount!
                                                              .approved
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.green,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "APPROVED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color:
                                                                  Colors.green,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .reconciliationCount!
                                                              .rejected
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors.red,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color:
                                                                    Colors.red,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "REJECTED",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors.red,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    children: [
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .blueAccent),
                                                            borderRadius: BorderRadius.only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        8),
                                                                topRight: Radius
                                                                    .circular(
                                                                        8))),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 10,
                                                                horizontal: 20),
                                                        child: Text(
                                                          value
                                                              .staffApprovalCountResponse!
                                                              .reconciliationCount!
                                                              .pending
                                                              .toString(),
                                                          style: TextStyle(
                                                            fontSize: 15,
                                                            color: Colors
                                                                .blueAccent,
                                                            fontWeight:
                                                                FontWeight.w700,
                                                          ),
                                                        ),
                                                      ),
                                                      Container(
                                                        decoration: BoxDecoration(
                                                            border: Border.all(
                                                                color: Colors
                                                                    .green,
                                                                width: 2),
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        8)),
                                                        padding: EdgeInsets
                                                            .symmetric(
                                                                vertical: 8,
                                                                horizontal: 12),
                                                        child: Text(
                                                          "PENDING",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              color: Colors
                                                                  .blueAccent,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700),
                                                        ),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    )
                                  : Container(),
                            ],
                          ),
                        ),
                      ),
                    )
                  : CustomLoader();
            },
          ),
        ],
      ),
    );
  }
}

/*  Expanded(
            child: ListView.separated(
              itemCount: modulesToShow.length,
              shrinkWrap: true,
              padding: EdgeInsets.symmetric(horizontal: 15, vertical: 10),
              itemBuilder: (context, index) {
                return Card(
                  color: ColorConstant.cardbg,
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(25)),
                  child: Column(
                    children: [
                      Padding(
                        padding: EdgeInsets.fromLTRB(40, 20, 15, 10),
                        child: Row(
                          children: [
                            Image.asset(
                              ImageConstant.leaveRequest,
                              height: 50,
                              color: Colors.black54,
                            ),
                            SizedBox(
                              width: 18,
                            ),
                            Text(
                              "${modulesToShow[index].moduleName} Approvals",
                              style: TextStyle(fontSize: 22),
                            ),
                          ],
                        ),
                      ),
                      if (approveCountResponse != null) ...[
                        Padding(
                          padding: const EdgeInsets.fromLTRB(10, 10, 10, 15),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Container(
                                    decoration: BoxDecoration(
                                        border: Border.all(color: Colors.green),
                                        borderRadius: BorderRadius.only(topLeft: Radius.circular(8),topRight: Radius.circular(8))
                                    ),
                                    padding: EdgeInsets.symmetric(vertical: 10,horizontal: 20),
                                    child: Text(approveCountResponse!.studentLeaveCount!.approved.toString(),style: TextStyle(fontSize: 15,color: Colors.green,fontWeight: FontWeight.w700,),),
                                  ),
                                  Container(
                                    decoration: BoxDecoration(
                                        border: Border.all(color: Colors.green,width: 2),
                                        borderRadius: BorderRadius.circular(8)
                                    ),
                                    padding: EdgeInsets.symmetric(vertical: 10,horizontal: 15),
                                    child: Text("APPROVED",style: TextStyle(fontSize: 15,color: Colors.green,fontWeight: FontWeight.w700),),
                                  ),
                                ],
                              ),
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Container(
                                      // Your container for "Rejected" count goes here
                                      ),
                                  Container(
                                      // Your container for "REJECTED" status goes here
                                      ),
                                ],
                              ),
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Container(
                                      // Your container for "Pending" count goes here
                                      ),
                                  Container(
                                      // Your container for "PENDING" status goes here
                                      ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ] else ...[
                        // Display a message when no modules are available with status 1
                        Center(
                          child: Text('No modules with status 1 found.'),
                        ),
                      ],

                      */
/*   Padding(
                        padding: const EdgeInsets.fromLTRB(10,10,10,15),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Container(
                                  decoration: BoxDecoration(
                                      border: Border.all(color: Colors.green),
                                      borderRadius: BorderRadius.only(topLeft: Radius.circular(8),topRight: Radius.circular(8))
                                  ),
                                  padding: EdgeInsets.symmetric(vertical: 10,horizontal: 20),
                                  child: Text("7",style: TextStyle(fontSize: 15,color: Colors.green,fontWeight: FontWeight.w700,),),
                                ),
                                Container(
                                  decoration: BoxDecoration(
                                      border: Border.all(color: Colors.green,width: 2),
                                      borderRadius: BorderRadius.circular(8)
                                  ),
                                  padding: EdgeInsets.symmetric(vertical: 10,horizontal: 15),
                                  child: Text("APPROVED",style: TextStyle(fontSize: 15,color: Colors.green,fontWeight: FontWeight.w700),),
                                ),
                              ],
                            ),
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Container(
                                  decoration: BoxDecoration(
                                      border: Border.all(color: Colors.red),
                                      borderRadius: BorderRadius.only(topLeft: Radius.circular(8),topRight: Radius.circular(8))
                                  ),
                                  padding: EdgeInsets.symmetric(vertical: 8,horizontal: 20),
                                  child: Text("0",style: TextStyle(fontSize: 15,color: Colors.red,fontWeight: FontWeight.w700,),),
                                ),
                                Container(
                                  decoration: BoxDecoration(
                                      border: Border.all(color: Colors.red,width: 2),
                                      borderRadius: BorderRadius.circular(8)
                                  ),
                                  padding: EdgeInsets.symmetric(vertical: 8,horizontal: 15),
                                  child: Text("REJECTED",style: TextStyle(fontSize: 15,color: Colors.red,fontWeight: FontWeight.w700),),
                                ),
                              ],
                            ),
                            Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Container(
                                  decoration: BoxDecoration(
                                      border: Border.all(color: Colors.blueAccent),
                                      borderRadius: BorderRadius.only(topLeft: Radius.circular(8),topRight: Radius.circular(8))
                                  ),
                                  padding: EdgeInsets.symmetric(vertical: 10,horizontal: 20),
                                  child: Text("8",style: TextStyle(fontSize: 15,color: Colors.blueAccent,fontWeight: FontWeight.w700,),),
                                ),
                                Container(
                                  decoration: BoxDecoration(
                                      border: Border.all(color: Colors.green,width: 2),
                                      borderRadius: BorderRadius.circular(8)
                                  ),
                                  padding: EdgeInsets.symmetric(vertical: 8,horizontal: 15),
                                  child: Text("PENDING",style: TextStyle(fontSize: 15,color: Colors.blueAccent,fontWeight: FontWeight.w700),),
                                ),
                              ],
                            )
                          ],
                        ),
                      ),*/ /*
                    ],
                  ),
                );
              },
              separatorBuilder: (BuildContext context, int index) {
                return SizedBox(
                  height: 15,
                );
              },
            ),
          )*/

/*Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Display permission data if available
          if (modulesToShow.isNotEmpty) ...[
            for (var module in modulesToShow)
              ListTile(
                title: Text(module.moduleName.toString()),
                subtitle: Text('Status: ${module.status}'),
              ),
          ] else ...[
            // Display a message when no modules are available with status 1
            Center(
              child: Text('No modules with status 1 found.'),
            ),
          ],

          // Display approval count data if available
          if (approveCountResponse != null) ...[
            ListTile(
              title: Text('My Visitor Count'),
              subtitle: Text('Total: ${approveCountResponse!.myVisitorCount!.total.toString()}'),
            ),
            ListTile(
              title: Text('Student Leave Count'),
              subtitle: Text('Total: ${approveCountResponse!.studentLeaveCount!.total}'),
            ),
            // Add more ListTile widgets for other approval count data if needed
          ] else ...[
            // Display a message when approval count data is not available
            Center(
              child: Text('Approval count data not available.'),
            ),
          ],
        ],
      ),*/
