import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/button/customBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Teacher/Approvals/leave/LeaveApproveResponse.dart';
import 'package:infotute_app/provider/teacher/Approval/teacherApprovalProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

class LeaveScreen extends StatefulWidget {
  const LeaveScreen({Key? key}) : super(key: key);

  @override
  State<LeaveScreen> createState() => _LeaveScreenState();
}

class _LeaveScreenState extends State<LeaveScreen> {
  String selectedButton = 'all';
  late FToast fToast;
  List<Map<dynamic, dynamic>>? dataList;
  LeaveApproveResponse? leaveApproveResponse;
  bool isLoading = false;
  // List<dynamic> dataList = [];

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchLeaveApproveData().then((leaveData) {
      leaveApproveResponse = leaveData;
      isLoading = false;
      dataList =
          leaveData?.allList?.map((item) => item.toJson()).toList() ?? [];
      setState(() {});
    });
    super.initState();
  }

  Future<LeaveApproveResponse?> fetchLeaveApproveData() async {
    setState(() {
      isLoading = true;
    });
    LeaveApproveResponse? response = await context
        .read<TeacherApprovalProvider>()
        .getLeaveApprove(context, fToast);
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherApprovalProvider>();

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
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Leave Requests",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),
          isLoading
              ? CustomLoader()
              : leaveApproveResponse != null ? Expanded(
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
                          badgeValue: leaveApproveResponse!.allList!.length
                              .toString(),
                          onPressed: () {
                            handleButtonPressed(
                              'all',
                              leaveApproveResponse!.allList!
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
                          badgeValue: leaveApproveResponse!
                              .leavePendingList!.length
                              .toString(),
                          onPressed: () {
                            handleButtonPressed(
                                'pending',
                                leaveApproveResponse!
                                    .leavePendingList!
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
                          badgeValue: leaveApproveResponse!
                              .leaveApprovedList!.length
                              .toString(),
                          onPressed: () {
                            handleButtonPressed(
                                'approved',
                                leaveApproveResponse!
                                    .leaveApprovedList!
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
                    child: dataList!.isNotEmpty && dataList!.isNotEmpty
                        ? ListView.separated(
                      padding: EdgeInsets.zero,
                      // physics: NeverScrollableScrollPhysics(),
                      shrinkWrap: true,
                      itemCount: dataList!.length,
                      itemBuilder: (context, index) {
                        final item = dataList![index];
                        String? appliedDate = "", approvedDate = "";
                        if (item['applied_date'] != null) {
                          appliedDate = item['applied_date']
                              .toString()
                              .replaceAll('T', " ");
                        }
                        if (item['approved_date'] != null) {
                          approvedDate = item['approved_date']
                              .toString()
                              .replaceAll('T', " ");
                        }

                        return InkWell(
                          onTap: () {
                            showAcceptRejectDialog(item);
                          },
                          child: Container(
                            decoration: BoxDecoration(
                              color: item["status"] == "pending"
                                  ? const Color(0xffD6D6D6)
                                  : (item["status"] == "cancelled"
                                  ? const Color(0xffFFCBCA)
                                  : (item["status"] ==
                                  "approved"
                                  ? const Color(0xffD1FFBD)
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
                              MainAxisAlignment.spaceBetween,
                              children: [
                                Row(
                                  mainAxisAlignment:
                                  MainAxisAlignment.end,
                                  children: [
                                    Shimmer(
                                      color: Colors.white,
                                      child: Container(
                                        padding: const EdgeInsets
                                            .symmetric(
                                            horizontal: 25,
                                            vertical: 8),
                                        decoration: BoxDecoration(
                                          borderRadius:
                                          BorderRadius.only(
                                            topRight:
                                            Radius.circular(15),
                                            bottomLeft:
                                            Radius.circular(15),
                                          ),
                                          color: item['status'] ==
                                              'approved'
                                              ? Theme.of(context)
                                              .primaryColor
                                              .withOpacity(0.5)
                                              : const Color(
                                              0xffF6A632),
                                        ),
                                        child: Text(
                                          item['status'].toString(),
                                          style: TextStyle(
                                              fontWeight:
                                              FontWeight.w500,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                                Center(
                                  child: Text(
                                    "Applied No: ${(appliedDate != "" ? FormatedDate.getDateTime(appliedDate) : "")}",
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 16,
                                        color: Colors.black),
                                  ),
                                ),
                                const SizedBox(
                                  width: 3,
                                ),
                                const Divider(
                                  thickness: 2,
                                ),
                                const SizedBox(
                                  width: 3,
                                ),
                                Row(
                                  children: [
                                    Container(
                                      height: 60,
                                      width: 60,
                                      decoration: BoxDecoration(
                                        borderRadius:
                                        BorderRadius.circular(
                                            30),
                                        border: Border.all(
                                            color: Colors.white,
                                            width: 1),
                                      ),
                                      child: ClipRRect(
                                        borderRadius:
                                        BorderRadius.circular(
                                            30),
                                        child: item['profile_image'] !=
                                            null &&
                                            item['profile_image']
                                                .toString()
                                                .isNotEmpty
                                            ? Image.network(
                                          item['profile_image']
                                              .toString(),
                                          fit: BoxFit.cover,
                                          errorBuilder:
                                              (BuildContext
                                          context,
                                              Object
                                              exception,
                                              StackTrace?
                                              stackTrace) {
                                            return Image
                                                .asset(
                                              ImageConstant
                                                  .student_photo,
                                              // Replace with your actual asset image path
                                              fit: BoxFit
                                                  .cover,
                                            );
                                          },
                                        )
                                            : Image.asset(
                                          ImageConstant
                                              .student_photo,
                                          // Replace with your actual asset image path
                                          fit: BoxFit.cover,
                                        ),
                                      ),
                                    ),
                                    const SizedBox(
                                      width: 15,
                                    ),
                                    Column(
                                      crossAxisAlignment:
                                      CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          item['user_name']
                                              .toString(),
                                          style: const TextStyle(
                                              fontSize: 18,
                                              fontWeight:
                                              FontWeight.w600,
                                              color: Colors.black),
                                        ),
                                        const SizedBox(
                                          height: 6,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "Designation: ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  color:
                                                  Colors.black,
                                                  fontWeight:
                                                  FontWeight
                                                      .w500),
                                            ),
                                            Text(
                                              item['designation'] ??
                                                  "",
                                              style:
                                              const TextStyle(
                                                  fontSize: 16,
                                                  color: Colors
                                                      .black54),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 6,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "Unique Id: ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  color:
                                                  Colors.black,
                                                  fontWeight:
                                                  FontWeight
                                                      .w500),
                                            ),
                                            Text(
                                              item[
                                              'user_unique_id'],
                                              style:
                                              const TextStyle(
                                                  fontSize: 16,
                                                  color: Colors
                                                      .black54),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 6,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "Reason: ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  color:
                                                  Colors.black,
                                                  fontWeight:
                                                  FontWeight
                                                      .w500),
                                            ),
                                            Text(
                                              item['reason'],
                                              style:
                                              const TextStyle(
                                                  fontSize: 16,
                                                  color: Colors
                                                      .black54),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                                Row(
                                  mainAxisAlignment:
                                  MainAxisAlignment.end,
                                  children: [
                                    Container(
                                      height: 20,
                                      width: 200,
                                      decoration: BoxDecoration(
                                        borderRadius:
                                        BorderRadius.circular(
                                            10),
                                        color: Theme.of(context)
                                            .primaryColor,
                                      ),
                                      child: Center(
                                          child: Text(
                                            "Valid From:  ${FormatedDate.getOnlyDate(item['date_from'])}  ${FormatedDate.getOnlyDate(item['date_till'])}",
                                            style: const TextStyle(
                                                fontSize: 10,
                                                color: Colors.white),
                                          )),
                                    ),
                                  ],
                                ),
                                item['status'] == 'approved'
                                    ? Column(
                                  children: [
                                    const SizedBox(
                                      width: 3,
                                    ),
                                    const Divider(
                                      thickness: 2,
                                    ),
                                    const SizedBox(
                                      width: 3,
                                    ),
                                    Center(
                                      child: Text(
                                        approvedDate.isNotEmpty &&
                                            approvedDate !=
                                                null
                                            ? "Approved No: ${FormatedDate.getDateTime(approvedDate)}"
                                            : "Approved No: ",
                                        style:
                                        const TextStyle(
                                            fontWeight:
                                            FontWeight
                                                .w500,
                                            fontSize: 16,
                                            color: Colors
                                                .black),
                                      ),
                                    ),
                                  ],
                                )
                                    : Container(),
                              ],
                            ),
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
          ) : const Center(child: Text("Unauthorized",style: TextStyle(fontSize: 18),),),
        ],
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (kDebugMode) {
      print("aahandle..");
    }
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }

    setState(() {});
  }

  void showAcceptRejectDialog(Map item) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return Dialog(
          backgroundColor: Colors.transparent,
          insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          child: Container(
            height: MediaQuery.of(context).size.height * 1 / 1.4,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(20),
              color: Colors.white,
            ),
            child: SingleChildScrollView(
              child: Column(
                // mainAxisSize: MainAxisSize.max,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Container(
                    decoration: BoxDecoration(
                      borderRadius: const BorderRadius.only(
                        topLeft: Radius.circular(20),
                        topRight: Radius.circular(20),
                      ),
                      color: Theme.of(context).primaryColor,
                    ),
                    padding: const EdgeInsets.all(10),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.end,
                      crossAxisAlignment: CrossAxisAlignment.center,
                      children: [
                        const Text(
                          'Leave Details',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 22,
                            color: Colors.white,
                          ),
                        ),
                        const SizedBox(
                          width: 45,
                        ),
                        // Spacer(),
                        IconButton(
                          padding: EdgeInsets.zero,
                          onPressed: () {
                            Navigator.of(context).pop(true);
                          },
                          icon: const Icon(
                            Icons.close,
                            color: Colors.white,
                          ),
                        ),
                      ],
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.only(left: 20.0, top: 15),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          "User Unique Id",
                          style: TextStyle(
                              fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          item["user_unique_id"],
                          style: const TextStyle(
                              fontSize: 15, fontWeight: FontWeight.normal),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        const Text(
                          "Username",
                          style: TextStyle(
                              fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          item["user_name"],
                          style: const TextStyle(
                              fontSize: 15, fontWeight: FontWeight.normal),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        const Text(
                          "Reason",
                          style: TextStyle(
                              fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          item["reason"],
                          style: const TextStyle(
                              fontSize: 15, fontWeight: FontWeight.normal),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        const Text(
                          "Date From",
                          style: TextStyle(
                              fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          item["date_from"],
                          style: const TextStyle(
                              fontSize: 15, fontWeight: FontWeight.normal),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        const Text(
                          "Date Till",
                          style: TextStyle(
                              fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          item["date_till"],
                          style: const TextStyle(
                              fontSize: 15, fontWeight: FontWeight.normal),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        const Text(
                          "Status",
                          style: TextStyle(
                              fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          item["status"],
                          style: const TextStyle(
                              fontSize: 15, fontWeight: FontWeight.normal),
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        if (item['status'] != "cancelled") ...[
                          Padding(
                            padding: const EdgeInsets.only(top: 10),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                ElevatedButton(
                                    onPressed: () async {
                                      await context
                                          .read<TeacherApprovalProvider>()
                                          .acceptLeaveRequestForStdNew(
                                              context,
                                              fToast,
                                              item["user_unique_id"],
                                              item["id"], {
                                        "status": "approved"
                                      }).then((value) {
                                        fetchLeaveApproveData()
                                            .then((leaveData) {
                                          dataList = leaveData?.allList
                                                  ?.map((item) => item.toJson())
                                                  .toList() ??
                                              [];
                                          setState(() {});
                                        });
                                      });
                                    },
                                    style: ButtonStyle(
                                        backgroundColor:
                                            MaterialStateProperty.all<Color>(
                                                Colors.green)),
                                    child: const Text(
                                      "Accept",
                                      style: TextStyle(color: Colors.white),
                                    ))
                              ],
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.only(top: 10),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                ElevatedButton(
                                    onPressed: () async {
                                      await context
                                          .read<TeacherApprovalProvider>()
                                          .acceptLeaveRequestForStdNew(
                                              context,
                                              fToast,
                                              item["user_unique_id"],
                                              item["id"], {
                                        "status": "rejected"
                                      }).then((value) {
                                        fetchLeaveApproveData()
                                            .then((leaveData) {
                                          dataList = leaveData?.allList
                                                  ?.map((item) => item.toJson())
                                                  .toList() ??
                                              [];
                                          setState(() {});
                                        });
                                      });
                                    },
                                    style: ButtonStyle(
                                        backgroundColor:
                                            MaterialStateProperty.all<Color>(
                                                Colors.red)),
                                    child: const Text(
                                      "Reject",
                                      style: TextStyle(color: Colors.white),
                                    ))
                              ],
                            ),
                          )
                        ]
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ),
        );
      },
    );
  }
}
