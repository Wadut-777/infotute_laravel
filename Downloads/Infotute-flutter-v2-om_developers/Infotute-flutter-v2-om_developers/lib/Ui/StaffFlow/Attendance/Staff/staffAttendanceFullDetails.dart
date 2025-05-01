// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/attendanceScreen.dart';
import 'package:infotute_app/constant/button/AttendanceBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../constant/loader/customLoader.dart';
import '../../../../models/Teacher/markAttendance/MarkAttendanceResponse.dart';
import '../../../../models/staff/Attendance/Staff Attendance/StaffAttendanceFullDetailsResponse.dart';
import '../../../../provider/staff/Attendance/Staff Attendance/staffAdminAttendanceProvider.dart';

class StaffAttendanceFullDetails extends StatefulWidget {
  StaffAttendanceFullDetails({super.key, required this.name});
  String name;

  @override
  State<StaffAttendanceFullDetails> createState() =>
      _StaffAttendanceFullDetailsState();
}

class _StaffAttendanceFullDetailsState
    extends State<StaffAttendanceFullDetails> {
  // Classes? selectedClass;
  // Sections? selectedSession;

  String selectedButton = 'unassigned';
  List dataList = [];
  late String selectedRadio;
  // MarkAttendanceResponse? markAttendanceResponse;
  bool isLoading = false;
  StaffAttendanceFullDetailsResponse? staffAttendanceFullDetailsResponse;

  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  late FToast fToast;

  @override
  void initState() {
    // fetchAdminResponse();
    fToast = FToast();
    fToast.init(context);

    selectedRadio = "";
    super.initState();
    fetchAdminResponse();
  }

  @override
  void didChangeDependencies() {
    print('StaffAttendanceFullDetails didChangeDependencies');
    print('refresh $refresh');

    // fetchAdminResponse();
    if (refresh == true) {
      context
          .read<StaffAdminAttendanceProvider>()
          .getAdminStaffAttendance(finalDate, fToast, context)
          .then((value) => dataList = value!.attendanceStatus[0].users
              .map((item) => item.toJson())
              .toList());
      // dataList;
      refresh = false;
    } else {}

    setState(() {});

    // OK
    super.didChangeDependencies();
  }

  fetchAdminResponse() async {
    StaffAttendanceFullDetailsResponse? response = await context
        .read<StaffAdminAttendanceProvider>()
        .getAdminStaffAttendance(finalDate, fToast, context);
    setState(() {});
    return response;
  }

  setSelectedRadio(String val) {
    setState(() {
      selectedRadio = val;
    });
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StaffAdminAttendanceProvider>();

    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 135,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Hello",
                    style: TextStyle(
                        letterSpacing: 1,
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
                SizedBox(height: 10),
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    widget.name,
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        letterSpacing: 1,
                        fontSize: 24),
                  ),
                ),
              ],
            ),
          ),

          // FutureBuilder(
          //   future: context
          //       .read<StaffAdminAttendanceProvider>()
          //       .getAdminStaffAttendance(finalDate, fToast, context),
          //   builder: (context, snapshot) {
          //     log("DATA STAFF ${snapshot.data!.attendanceStatus[0].name}");
          //     return Container();
          //   },
          // ),
          // Consumer<StaffAdminAttendanceProvider>(
          //   builder: (BuildContext context, value, Widget? child) {
          //     var data = value
          //         .staffRestaffAttendanceFullDetailsResponse!.attendanceStatus;
          //
          //     log("staffRestaffAttendanceFullDetailsResponse IN SCREN ${data[0].name}");
          //
          //     return Container(
          //       height: 50,
          //       child: Padding(
          //         padding: const EdgeInsets.only(left: 10, top: 10),
          //         child: ListView.builder(
          //           scrollDirection: Axis.horizontal,
          //           itemBuilder: (context, index) {
          //             return Container(
          //               alignment: Alignment.center,
          //               height: 40,
          //               width: 60,
          //               decoration: BoxDecoration(
          //                 color: Colors.red,
          //                 borderRadius: BorderRadius.circular(10),
          //               ),
          //               child: Column(
          //                 children: [
          //                   Text(data[index].code),
          //                   Text(data[index].name)
          //                   // : Container(),
          //                 ],
          //               ),
          //             );
          //           },
          //           itemCount: 3,
          //         ),
          //       ),
          //     );
          //   },
          // ),
          const SizedBox(height: 10),
          provider.staffRestaffAttendanceFullDetailsResponse != null &&
                  provider.staffRestaffAttendanceFullDetailsResponse
                      .toString()
                      .isNotEmpty
              ? Expanded(
                  child: Column(
                    children: [
                      SizedBox(
                        height: 50,
                        child: ListView.separated(
                          padding: const EdgeInsets.symmetric(horizontal: 15),
                          shrinkWrap: true,
                          scrollDirection: Axis.horizontal,
                          itemCount: provider
                              .staffRestaffAttendanceFullDetailsResponse!
                              .attendanceStatus
                              .length,
                          itemBuilder: (context, index) {
                            final attendanceData = provider
                                .staffRestaffAttendanceFullDetailsResponse!
                                .attendanceStatus[index];

                            // log("ATTESTAFF ${attendanceData.name}");
                            return AttendanceBadgeButton(
                              code: attendanceData.code.toString(),
                              text: attendanceData.name.toString(),
                              badgeValue:
                                  attendanceData.users.length.toString(),
                              onPressed: () {
                                handleButtonPressed(
                                  attendanceData.name.toString(),
                                  attendanceData.users
                                      .map((item) => item.toJson())
                                      .toList(),
                                );
                              },
                              color: attendanceData.color.toString(),
                              selected: selectedButton ==
                                  attendanceData.name.toString(),
                            );
                          },
                          separatorBuilder: (BuildContext context, int index) {
                            return const SizedBox(
                              width: 20,
                            );
                          },
                        ),
                      ),
                      const SizedBox(height: 15),
                      Padding(
                        padding: const EdgeInsets.only(left: 10, top: 10),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            TextButton(
                              style: TextButton.styleFrom(
                                  padding: EdgeInsets.zero),
                              onPressed: () async {
                                // context.read<ClassScheduleProvider>().changeDate(context);
                                DateTime? pickDate = await showDatePicker(
                                  context: context,
                                  initialDate: DateTime.now(),
                                  firstDate: DateTime(1995),
                                  lastDate: DateTime(2100),
                                  /*builder:
                                        (BuildContext context, Widget? child) {
                                      return Theme(
                                        data: ThemeData.dark().copyWith(
                                          colorScheme: const ColorScheme.dark(
                                            primary: Color(0xff03D5BF),
                                            onPrimary: Colors.red,
                                            surface: Color(0xff03D5BF),
                                            onSurface: Colors.black,
                                          ),
                                          dialogBackgroundColor: Colors.white,
                                        ),
                                        child: child!,
                                      );
                                    }*/
                                );
                                if (pickDate != null) {
                                  setState(() {
                                    isLoading = true;
                                    finalDate = DateFormat("yyyy-MM-dd")
                                        .format(pickDate);

                                    fetchAdminResponse().then((response) {
                                      if (response != null &&
                                          response.toString().isNotEmpty) {
                                        setState(() {
                                          dataList = response
                                                  .attendanceStatus![0].users!
                                                  .map((item) => item.toJson())
                                                  .toList() ??
                                              [];
                                          isLoading = false;
                                          print("IsLOADING>>${isLoading}");
                                          staffAttendanceFullDetailsResponse =
                                              response;
                                        });
                                      }
                                    });
                                  });
                                }
                              },
                              child: Row(
                                children: [
                                  Text(
                                    finalDate,
                                    style: const TextStyle(
                                        color: Colors.grey, fontSize: 16),
                                  ),
                                  const SizedBox(width: 5),
                                  const Icon(
                                    Icons.calendar_today_outlined,
                                    color: Colors.blueAccent,
                                    size: 20,
                                  ),
                                ],
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                showDialog(
                                  context: context,
                                  builder: (BuildContext context) {
                                    return StaffRadioDialog(
                                      selectedRadio: selectedRadio,
                                      onRadioSelected: setSelectedRadio,
                                      studentId: dataList
                                          .map((student) =>
                                              student['unique_id'].toString())
                                          .toList(),
                                      finalDate: finalDate,
                                      staffAttendanceFullDetailsResponse: provider
                                          .staffRestaffAttendanceFullDetailsResponse!,
                                      isAll: true,
                                    );
                                  },
                                );
                              },
                              child: Container(
                                decoration: BoxDecoration(
                                  color: ColorConstant.btnColor,
                                  borderRadius: BorderRadius.only(
                                    bottomLeft: Radius.circular(20),
                                    topLeft: Radius.circular(20),
                                  ),
                                ),
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 15, vertical: 8),
                                child: const Text(
                                  "Mark To All",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w600,
                                      color: Colors.black),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                      isLoading != true
                          ? dataList != null &&
                                  dataList.isNotEmpty &&
                                  provider
                                      .staffRestaffAttendanceFullDetailsResponse!
                                      .attendanceStatus[0]
                                      .holiday
                                      .toString()
                                      .isEmpty
                              ? Expanded(
                                  child: ListView.separated(
                                    shrinkWrap: true,
                                    itemCount: dataList.length,
                                    itemBuilder: (context, index) {
                                      User item =
                                          User.fromJson(dataList[index]);
                                      return InkWell(
                                        onTap: () {
                                          /*  Navigator.push(
                      context,
                      CustomRoute(
                          builder: (context) =>
                              StudentScreen(
                                users: item,
                              )));*/
                                        },
                                        child: Card(
                                          margin: EdgeInsets.only(
                                              left: 5, right: 5),
                                          child: Padding(
                                            padding: EdgeInsets.all(10),
                                            child: Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Flexible(
                                                  child: ListTile(
                                                    title: Text(
                                                      item.name.toString(),
                                                      style: const TextStyle(
                                                          fontSize: 18,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.black),
                                                    ),
                                                    leading: Container(
                                                      height: 50,
                                                      width: 50,
                                                      decoration: BoxDecoration(
                                                          borderRadius:
                                                              BorderRadius.circular(
                                                                  40),
                                                          image: item.image !=
                                                                      null &&
                                                                  item.image
                                                                      .toString()
                                                                      .isNotEmpty
                                                              ? DecorationImage(
                                                                  image: NetworkImage(item
                                                                      .image
                                                                      .toString()),
                                                                  fit: BoxFit
                                                                      .cover)
                                                              : DecorationImage(
                                                                  image: AssetImage(
                                                                      ImageConstant.student),
                                                                  fit: BoxFit.cover)),
                                                    ),
                                                    subtitle: Column(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      children: [
                                                        SizedBox(height: 5),
                                                        Text(
                                                          "UniqueId: ${item.uniqueId}",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w400,
                                                              fontSize: 14,
                                                              color: Theme.of(
                                                                      context)
                                                                  .primaryColor
                                                                  .withOpacity(
                                                                      0.8)),
                                                        ),
                                                        SizedBox(height: 5),
                                                        Row(
                                                          children: [
                                                            AutoSizeText(
                                                              maxLines: 2,
                                                              "Roll No: ${item.uniqueId}",
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 14,
                                                                  color: Theme.of(
                                                                          context)
                                                                      .primaryColor
                                                                      .withOpacity(
                                                                          0.8)),
                                                            ),
                                                            SizedBox(width: 10),
                                                            AutoSizeText(
                                                              maxLines: 2,
                                                              "Adm. No: ${item.uniqueId}",
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 14,
                                                                  color: Theme.of(
                                                                          context)
                                                                      .primaryColor
                                                                      .withOpacity(
                                                                          0.8)),
                                                            ),
                                                          ],
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ),
                                                /*Container(
                                    height: 50,
                                    width: 50,
                                    decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(40),
                                        image: item.image != null &&
                                                item.image.toString().isNotEmpty
                                            ? DecorationImage(
                                                image: NetworkImage(
                                                    item.image.toString()),
                                                fit: BoxFit.cover)
                                            : DecorationImage(
                                                image: AssetImage(
                                                    ImageConstant.student),
                                                fit: BoxFit.cover)),
                                  ),
                                  const SizedBox(width: 10),
                                  Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    mainAxisAlignment:
                                        MainAxisAlignment.spaceEvenly,
                                    children: [
                                      Text(
                                        item.name.toString(),
                                        style: const TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(height: 8),
                                      Text(
                                        "UniqueId: ${item.uniqueId}",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 16,
                                            color:
                                                Theme.of(context).primaryColor),
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Text(
                                        "Roll No: ${item.uniqueId}",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 16,
                                            color:
                                                Theme.of(context).primaryColor),
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Text(
                                        "Admission No: ${item.uniqueId}",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 16,
                                            color:
                                                Theme.of(context).primaryColor),
                                      ),
                                    ],
                                  ),*/
                                                Column(
                                                  children: [
                                                    InkWell(
                                                        onTap: () {
                                                          showDialog(
                                                            context: context,
                                                            builder:
                                                                (BuildContext
                                                                    context) {
                                                              return StaffRadioDialog(
                                                                selectedRadio:
                                                                    selectedRadio,
                                                                onRadioSelected:
                                                                    setSelectedRadio,
                                                                id: item
                                                                    .uniqueId
                                                                    .toString(),
                                                                finalDate:
                                                                    finalDate,
                                                                staffAttendanceFullDetailsResponse:
                                                                    provider
                                                                        .staffRestaffAttendanceFullDetailsResponse!,
                                                                isAll: false,
                                                                section_id: item
                                                                    .uniqueId
                                                                    .toString(),
                                                              );
                                                            },
                                                          );
                                                        },
                                                        child: Image.asset(
                                                          ImageConstant
                                                              .attendance_logo,
                                                          fit: BoxFit.cover,
                                                          height: 30,
                                                        )),
                                                    const SizedBox(height: 5),
                                                    CircleAvatar(
                                                      backgroundColor: Color(
                                                          int.parse(item
                                                              .statusColor
                                                              .toString()
                                                              .replaceAll('#',
                                                                  '0xff'))),
                                                      child: Text(
                                                        item.statusCode
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 14,
                                                            color: Colors.black,
                                                            fontWeight:
                                                                FontWeight
                                                                    .w500),
                                                      ),
                                                    )
                                                    // Container(
                                                    //
                                                    //   decoration: BoxDecoration(
                                                    //     color: Color(int.parse(item.statusColor
                                                    //         .toString()
                                                    //         .replaceAll('#', '0xff'))),
                                                    //     shape: BoxShape.circle,
                                                    //   ),
                                                    //   height: 40,
                                                    //   width: 40,

                                                    // )
                                                  ],
                                                ),
                                              ],
                                            ),
                                          ),
                                        ),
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
                              : Padding(
                                  padding: EdgeInsets.only(
                                      top: MediaQuery.of(context).size.height *
                                          1 /
                                          4),
                                  child: Center(
                                    child: Text(
                                      "No Students Available",
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.grey),
                                    ),
                                  ),
                                )
                          : CustomLoader(),
                    ],
                  ),
                )
              : CustomLoader(),

          /* : CustomLoader(),*/ /*
          Expanded(
            child: FutureBuilder(
              future: context
                  .read<StaffAdminAttendanceProvider>()
                  .getAdminStaffAttendance(finalDate, fToast, context),
              builder: (context, snapshot) {
                log("DATA STAFF ${snapshot.data!.attendanceStatus[0].name}");

                return ListView.builder(
                  itemCount: snapshot.data!.attendanceStatus.length,
                  itemBuilder: (context, index) {
                    var data = snapshot.data!.attendanceStatus[index];
                    return Card(
                      margin: EdgeInsets.all(20),
                      child: Container(
                        width: double.infinity,
                        child: Row(
                          children: [
                            CircleAvatar(radius: 40),
                            Column(
                              children: [
                                Text(data.name),
                              ],
                            )
                          ],
                        ),
                      ),
                    );
                  },
                );
              },
            ),
          ),*/
        ],
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (status == "unassigned") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList =
          listData.where((item) => item['status_name'] == status).toList();
    }

    setState(() {});
  }
}

class StaffRadioDialog extends StatefulWidget {
  final String selectedRadio;
  final ValueChanged<String> onRadioSelected;
  String? id;
  List<String>? studentId;
  bool isAll;
  String finalDate;
  String? section_id;
  StaffAttendanceFullDetailsResponse staffAttendanceFullDetailsResponse;

  StaffRadioDialog(
      {required this.selectedRadio,
      required this.onRadioSelected,
      this.section_id,
      this.id,
      required this.finalDate,
      required this.staffAttendanceFullDetailsResponse,
      this.studentId,
      required this.isAll});

  @override
  _StaffRadioDialogState createState() => _StaffRadioDialogState();
}

class _StaffRadioDialogState extends State<StaffRadioDialog> {
  late String selectedRadio;
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();

    selectedRadio = widget.selectedRadio; // Initialize with the selected value
  }

  @override
  Widget build(BuildContext context) {
    return Dialog(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
      child: StatefulBuilder(
        builder: (BuildContext context, StateSetter setState) {
          final filteredList = widget
              .staffAttendanceFullDetailsResponse.attendanceStatus
              .where((status) => status.name != "unassigned")
              .toList();
          return Padding(
            padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 15),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text(
                  "Mark Attendance",
                  style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w600,
                      color: Colors.black),
                ),
                const SizedBox(
                  height: 20,
                ),
                ListView.builder(
                  shrinkWrap: true,
                  itemCount: filteredList.length,
                  itemBuilder: (BuildContext context, int index) {
                    final status = filteredList[index];

                    return RadioListTile<String>(
                      title: Text(status.name.toString()),
                      value: status.id.toString(),
                      groupValue: selectedRadio,
                      onChanged: (String? value) {
                        setState(() {
                          selectedRadio = value!;
                        });
                      },
                    );
                  },
                ),
                const SizedBox(
                  height: 25,
                ),
                InkWell(
                  onTap: () {
                    // print("studentId>>${jsonEncode((widget.studentId.toString()))}");
                    if (selectedRadio.toString().isNotEmpty &&
                        selectedRadio != null) {
                      /* String uniq_id = widget.isAll
                          ? jsonEncode(widget.studentId)
                          : jsonEncode(widget.id);*/

                      Map requestBody = {
                        "attendance_status_id": selectedRadio.toString(),
                        "unique_id": widget.isAll
                            ? widget.studentId.toString()
                            : widget.id, // uniq_id,
                      };

                      log("requestBody of radio >>${requestBody.toString()}");

                      context
                          .read<StaffAdminAttendanceProvider>()
                          .postAdminStaffMarkAttendance(
                              /*widget.section_id,*/
                              widget.finalDate,
                              requestBody,
                              fToast,
                              context);
                      refresh = true;
                      setState(() {});
                    }
                  },
                  child: Container(
                    height: 50,
                    decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(25),
                        color: ColorConstant.btnColor),
                    child: const Center(
                        child: Text(
                      "Assign",
                      style: TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 18,
                          color: Colors.black),
                    )),
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}
