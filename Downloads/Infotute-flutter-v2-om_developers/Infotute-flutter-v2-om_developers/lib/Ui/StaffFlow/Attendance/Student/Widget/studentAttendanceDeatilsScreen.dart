// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/models/staff/Attendance/Students%20Attendance/StudentAdminAttendanceResponse.dart';
import 'package:infotute_app/models/staff/Home/adminDashboardResponse.dart';
import 'package:infotute_app/provider/staff/Home/homeProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../../constant/button/AttendanceBadgeButton.dart';
import '../../../../../constant/loader/customLoader.dart';
import '../../../../../models/staff/Attendance/Students Attendance/StudentAttendanceFullDetailsResponse.dart';
import '../../../../../provider/staff/Attendance/Staff Attendance/staffAdminAttendanceProvider.dart';

class StudentAttendanceDetailsScreen extends StatefulWidget {
  StudentAttendanceDetailsScreen({super.key, required this.classs});

  Class classs;

  @override
  State<StudentAttendanceDetailsScreen> createState() =>
      _StudentAttendanceDetailsScreenState();
}

class _StudentAttendanceDetailsScreenState
    extends State<StudentAttendanceDetailsScreen> {
  AdminDashboardResponse? adminDashboardResponse;
  String selectedButton = 'unassigned';
  List<StudentAdminAttendanceUser> dataList = [];
  late String selectedRadio;

  bool isLoading = false;
  bool isLoadAfterError = false;
  StudentAdminAttendanceResponse? studentAdminAttendanceResponse;
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  int selectedType = 0; // unassigned, Leave, etc...

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    selectedRadio = "";
    fetchAdminResponse();
    log("data in studentAttendanceDeatilsScreen ${widget.classs.classId}");
    super.initState();
  }

  fetchAdminResponse() async {
    StudentAdminAttendanceResponse? response = await context
        .read<StaffAdminAttendanceProvider>()
        .getStudentAdminAttendance(
            widget.classs.classId, finalDate, fToast, context).then((value) {
              if(value != null) {
                studentAdminAttendanceResponse = value;
                dataList = value.attendanceStatus[selectedType].users;
              }else{
                isLoadAfterError = true;
              }
      setState(() {});
    });
    setState(() {});
    return response;
  }

  @override
  void didChangeDependencies() {
    log('StudentAttendanceDetailsScreen didChangeDependencies');
    log('refresh $refresh');

    if (refresh) {
      context
          .read<StaffAdminAttendanceProvider>()
          .getStudentAdminAttendance(
              widget.classs.classId, finalDate, fToast, context)
          .then((value) {
        studentAdminAttendanceResponse = value!;
        dataList = value!.attendanceStatus[selectedType].users;
        setState(() {});
      });
      refresh = false;
    } else {}
    super.didChangeDependencies();
  }

  setSelectedRadio(String val) {
    setState(() {
      selectedRadio = val;
    });
  }

  @override
  Widget build(BuildContext context) {
    var provider = context.watch<StaffHomeProvider>();
    final statusBarHeight = MediaQuery.of(context).padding.top;

    log("PRRR ${provider.adminDashboardResponse!.selfDetails.name}");
    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 150,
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
                            ),
                    ),
                  ],
                ),
                Padding(
                  padding: EdgeInsets.only(left: 15, top: 10),
                  child: Text(
                    "Hello",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
                SizedBox(height: 10),
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    provider.adminDashboardResponse!.selfDetails.name,
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 10),
          studentAdminAttendanceResponse != null &&
                  studentAdminAttendanceResponse.toString().isNotEmpty
              ? (studentAdminAttendanceResponse!
              .attendanceStatus[selectedType].users.isEmpty
              ? Expanded(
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
                      const Text(
                        "No Data Available",
                        style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                    ],
                  ),
                ),
              ))
              : Expanded(
            child: Column(
              children: [
                SizedBox(
                  height: 50,
                  child: ListView.separated(
                    padding: const EdgeInsets.symmetric(horizontal: 15),
                    shrinkWrap: true,
                    scrollDirection: Axis.horizontal,
                    itemCount: studentAdminAttendanceResponse!
                        .attendanceStatus.length,
                    itemBuilder: (context, index) {
                      final attendanceData =
                      studentAdminAttendanceResponse!
                          .attendanceStatus[index];
                      return AttendanceBadgeButton(
                        code: attendanceData.code.toString(),
                        text: attendanceData.name.toString(),
                        badgeValue:
                        attendanceData.users.length.toString(),
                        onPressed: () {
                          setState(() {
                            selectedType = index;
                          });
                          handleButtonPressed(
                            attendanceData.name.toString(),
                            attendanceData.users!,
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
                                    studentAdminAttendanceResponse =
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
                                dataList: dataList,
                                selectedRadio: selectedRadio,
                                onRadioSelected: setSelectedRadio,
                                studentId: dataList
                                    .map((student) =>
                                    student.uniqueId.toString())
                                    .toList(),
                                finalDate: finalDate,
                                staffAttendanceFullDetailsResponse:
                                studentAdminAttendanceResponse!,
                                isAll: true,
                                section_id: widget.classs.classId,
                                index: 0,
                                selectedType: selectedType,
                              );
                            },
                          ).then((value){
                            setState(() {

                            });
                          });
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
                    studentAdminAttendanceResponse!
                        .attendanceStatus[0].holiday
                        .toString()
                        .isEmpty
                    ? Expanded(
                  child: ListView.separated(
                    shrinkWrap: true,
                    itemCount: dataList.length,
                    itemBuilder: (context, index) {
                      StudentAdminAttendanceUser item =
                      dataList[index];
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
                                       /* Row(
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
                                        ),*/
                                      ],
                                    ),
                                  ),
                                ),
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
                                                dataList:
                                                dataList,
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
                                                studentAdminAttendanceResponse!,
                                                isAll: false,
                                                section_id:
                                                widget
                                                    .classs
                                                    .classId,
                                                index: index,
                                                selectedType:
                                                selectedType,
                                                // section_id: item
                                                //     .uniqueId
                                                //     .toString(),
                                              );
                                            },
                                          ).then((value) {
                                            setState(() {});
                                          });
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
          ))
              : (isLoadAfterError ? Container() :CustomLoader())
        ],
      ),
    );
  }

  void handleButtonPressed(
      String status, List<StudentAdminAttendanceUser> listData) {
    dataList = listData;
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
  List dataList;
  String section_id;
  StudentAdminAttendanceResponse staffAttendanceFullDetailsResponse;
  int index;
  int selectedType;

  StaffRadioDialog(
      {required this.selectedRadio,
      required this.onRadioSelected,
      required this.section_id,
      required this.dataList,
      this.id,
      required this.finalDate,
      required this.staffAttendanceFullDetailsResponse,
      this.studentId,
      required this.index,
      required this.selectedType,
      required this.isAll});

  @override
  _StaffRadioDialogState createState() => _StaffRadioDialogState();
}

class _StaffRadioDialogState extends State<StaffRadioDialog> {
  late String selectedRadio;
  late String selectedRadioName;
  late String selectedRadioCode;
  late String selectedRadioColor;
  late FToast fToast;
  bool isLoading = false;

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
                          selectedRadioName = status.name.toString();
                          selectedRadioCode = status.code.toString();
                          selectedRadioColor = status.color.toString();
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
                    setState(() {
                      isLoading = true;
                    });

                    if (selectedRadio.toString().isNotEmpty &&
                        selectedRadio != null) {

                      Map requestBody = {
                        "attendance_status_id": selectedRadio.toString(),
                        "unique_id": widget.isAll
                            ? widget.studentId.toString()
                            : widget.id, // uniq_id,
                      };

                      log("requestBody of radio >>${requestBody.toString()}");

                      setState(() {
                        context
                            .read<StaffAdminAttendanceProvider>()
                            .postStudentAdminAttendance(
                                widget.section_id,
                                widget.finalDate,
                                requestBody,
                                fToast,
                                context);
                      });
                    }
                    for(StudentAdminAttendanceStatus status in  widget.staffAttendanceFullDetailsResponse.attendanceStatus!){
                      if(status.name == selectedRadioName){
                        if(!widget.isAll) {
                          setState(() {
                            widget.dataList[widget.index].statusName = selectedRadioName;
                            widget.dataList[widget.index].statusCode = selectedRadioCode;
                            widget.dataList[widget.index].statusColor = selectedRadioColor;
                            status.users!.add(widget.dataList[widget.index]);
                            widget.dataList.removeAt(widget.index);
                          });
                        }
                        break;
                      }
                    }
                    setState(() {
                      isLoading = false;
                    });
                    setState(() {});
                  },
                  child: Container(
                    height: 50,
                    decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(25),
                        color: ColorConstant.btnColor),
                    child: Center(
                        child: isLoading ? const CircularProgressIndicator() : const Text(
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
