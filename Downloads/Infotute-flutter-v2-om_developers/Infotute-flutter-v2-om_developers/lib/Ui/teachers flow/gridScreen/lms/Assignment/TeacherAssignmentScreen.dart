import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Assignment/teacherAssignmentDetail.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Assignment/widget/createAssignment.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/status/selectStatusScreen.dart';
import 'package:infotute_app/models/Teacher/lms/Assignment/TeacherAssignmentResponse.dart';
import 'package:infotute_app/provider/teacher/lms/assignment/teacherAssignmentProvider.dart';
import 'package:provider/provider.dart';

// var loading = false;

class TeacherAssignment extends StatefulWidget {
  TeacherAssignment(
      {Key? key, required this.section_id, required this.subject_id})
      : super(key: key);
  String section_id;
  String subject_id;

  @override
  State<TeacherAssignment> createState() => _TeacherAssignmentState();
}

class _TeacherAssignmentState extends State<TeacherAssignment> {
  late FToast fToast;
  DateTime currentDate = DateTime.now();
  String selectedRadio = '';
  bool switchValue = false;

  @override
  void initState() {
    setState(() {
      print("setStatae");
    });
    fToast = FToast();
    fToast.init(context);
    fetchAssignmentData();
    super.initState();
  }

  Future<TeacherAssignmentResponse?> fetchAssignmentData() async {
    TeacherAssignmentResponse? assignmentResponse = await context
        .read<TeacherAssignmentProvider>()
        .getLmsAssignment(
            widget.section_id, widget.subject_id, fToast, context);
    return assignmentResponse;
  }

  @override
  void didChangeDependencies() {
    log('TeacherAssignment didChangeDependencies');
    log("REFRESH $refresh");
    if (refresh == true) {
      context.read<TeacherAssignmentProvider>().getLmsAssignment(
          widget.section_id, widget.subject_id, fToast, context); // oK
      refresh = false;
    } else {}
    super.didChangeDependencies();
  }

  setSelectedRadio(String val) {
    selectedRadio = val;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherAssignmentProvider>();

    return provider.assignmentResponse != null &&
            provider.assignmentResponse.toString().isNotEmpty
        ? provider.assignmentResponse!.assignments != null &&
                provider.assignmentResponse!.assignments!.isNotEmpty
            ? Stack(
                children: [
                  Column(
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.end,
                        children: [
                          const Text("Edit"),
                          Switch(
                            value: switchValue,
                            onChanged: (value) {
                              setState(() {
                                switchValue = value;
                              });
                            },
                          ),
                        ],
                      ),
                      Expanded(
                        child: ListView.separated(
                          shrinkWrap: true,
                          // physics: NeverScrollableScrollPhysics(),
                          itemCount:
                              provider.assignmentResponse!.assignments!.length,
                          itemBuilder: (context, index) {
                            final assignmentData =
                                provider.assignmentResponse!.assignments;

                            return InkWell(
                                onTap: () {
                                  Navigator.push(
                                      context,
                                      CustomRoute(
                                          builder: (context) =>
                                              TeacherAssignmentDetail(
                                                section_id: widget.section_id,
                                                subject_id: widget.subject_id,
                                                id: assignmentData[index]
                                                    .id
                                                    .toString(),
                                                subjectName: provider
                                                    .assignmentResponse!.subject
                                                    .toString(),
                                              )));
                                },
                                child: Stack(
                                  children: [
                                    Material(
                                      elevation: 3,
                                      borderRadius: BorderRadius.circular(15),
                                      child: Container(
                                        decoration: BoxDecoration(
                                          borderRadius:
                                              BorderRadius.circular(15),
                                          color: Colors.white,
                                        ),
                                        // padding: EdgeInsets.all(10),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Padding(
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      10, 10, 0, 10),
                                              child: Row(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.center,
                                                children: [
                                                  Column(
                                                    children: [
                                                      Container(
                                                        height: 60,
                                                        width: 60,
                                                        decoration:
                                                            BoxDecoration(
                                                          borderRadius:
                                                              BorderRadius
                                                                  .circular(30),
                                                          image: DecorationImage(
                                                              image: AssetImage(
                                                                  ImageConstant
                                                                      .flipClass),
                                                              fit:
                                                                  BoxFit.cover),
                                                        ),
                                                      ),
                                                      const SizedBox(
                                                        height: 10,
                                                      ),
                                                      InkWell(
                                                        onTap: () {
                                                          showDialog(
                                                              context: context,
                                                              builder:
                                                                  (BuildContext
                                                                      context) {
                                                                return SelectStatus(
                                                                  section_id: widget
                                                                      .section_id,
                                                                  subject_id: widget
                                                                      .subject_id,
                                                                  selectedRadio:
                                                                      assignmentData[
                                                                              index]
                                                                          .status
                                                                          .toString(),
                                                                  onRadioSelected:
                                                                      setSelectedRadio,
                                                                  name:
                                                                      'assignment',
                                                                  id: assignmentData[
                                                                          index]
                                                                      .id
                                                                      .toString(),
                                                                );
                                                              });
                                                          setState(() {});
                                                        },
                                                        child: Container(
                                                          height: 40,
                                                          width: 70,
                                                          decoration:
                                                              BoxDecoration(
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        15),
                                                            color: assignmentData![
                                                                            index]
                                                                        .status
                                                                        .toString() ==
                                                                    'draft'
                                                                ? ColorConstant
                                                                    .btnColor
                                                                : Theme.of(
                                                                        context)
                                                                    .primaryColor,
                                                          ),
                                                          child: Center(
                                                            child: Text(
                                                              assignmentData[index]
                                                                  .status
                                                                  .toString()
                                                                  .replaceFirst(
                                                                      assignmentData[index]
                                                                              .status
                                                                              .toString()[
                                                                          0],
                                                                      assignmentData[
                                                                              index]
                                                                          .status
                                                                          .toString()[
                                                                              0]
                                                                          .toUpperCase()),
                                                              style: const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 16,
                                                                  color: Colors
                                                                      .white),
                                                            ),
                                                          ),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    width: 15,
                                                  ),
                                                  Expanded(
                                                    // flex: 2,
                                                    child: Column(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Text(
                                                          assignmentData[index]
                                                              .title
                                                              .toString(),
                                                          style:
                                                              const TextStyle(
                                                                  fontSize: 16,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                          // maxLines: 1,
                                                          // overflow: TextOverflow.ellipsis,
                                                          // softWrap: false,
                                                        ),
                                                        const SizedBox(
                                                          height: 10,
                                                        ),
                                                        Text(
                                                          assignmentData[index]
                                                              .description
                                                              .toString(),
                                                          style:
                                                              const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 16,
                                                                  color: Colors
                                                                      .grey),
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Container(
                                              width: double.infinity,
                                              // height: 30,
                                              decoration: const BoxDecoration(
                                                borderRadius: BorderRadius.only(
                                                  bottomRight:
                                                      Radius.circular(15),
                                                  bottomLeft:
                                                      Radius.circular(15),
                                                ),
                                                color: Color(0xffF9B2BE),
                                              ),
                                              padding:
                                                  const EdgeInsets.symmetric(
                                                      vertical: 15,
                                                      horizontal: 10),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Row(
                                                    children: [
                                                      Image.asset(
                                                        ImageConstant.clock,
                                                        height: 25,
                                                        color: Colors.black,
                                                      ),
                                                      SizedBox(width: 10),
                                                      Column(
                                                        children: [
                                                          Text(
                                                            "Start Date: ${FormatedDate.getDate(assignmentData[index].startDate.toString())}",
                                                            style: const TextStyle(
                                                                fontSize: 12,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w600,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                          const SizedBox(
                                                            height: 8,
                                                          ),
                                                          Text(
                                                            FormatedDate.getTime(
                                                                assignmentData[
                                                                        index]
                                                                    .startTime
                                                                    .toString()),
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w600,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          )
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                  Row(
                                                    children: [
                                                      Image.asset(
                                                        ImageConstant.clock,
                                                        height: 25,
                                                        color:
                                                            Colors.red.shade900,
                                                      ),
                                                      SizedBox(width: 10),
                                                      Column(
                                                        children: [
                                                          Text(
                                                            "Due Date: ${FormatedDate.getDate(assignmentData[index].endDate.toString())}",
                                                            style: const TextStyle(
                                                                fontSize: 12,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w600,
                                                                color:
                                                                    Colors.red),
                                                          ),
                                                          const SizedBox(
                                                            height: 8,
                                                          ),
                                                          Text(
                                                            FormatedDate.getTime(
                                                                assignmentData[
                                                                        index]
                                                                    .endTime
                                                                    .toString()),
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w600,
                                                                fontSize: 12,
                                                                color:
                                                                    Colors.red),
                                                          )
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    Positioned(
                                      top: 15,
                                      right: 0,
                                      child: Column(
                                        children: [
                                          switchValue
                                              ? Row(
                                                  children: [
                                                    InkWell(
                                                        onTap: () async {
                                                          await showDialog(
                                                            context: context,
                                                            builder:
                                                                (BuildContext
                                                                    context) {
                                                              return CreateAssignment(
                                                                section_id: widget
                                                                    .section_id,
                                                                subject_id: widget
                                                                    .subject_id,
                                                                isEditing: true,
                                                                preFilledDetails:
                                                                    assignmentData[
                                                                        index],
                                                                dialogContext:
                                                                    context,
                                                              );
                                                            },
                                                          ).then((value) {
                                                            setState(() {
                                                              refresh = true;
                                                            });
                                                          });
                                                        },
                                                        child: Image.asset(
                                                          ImageConstant
                                                              .chapter_edit,
                                                          fit: BoxFit.cover,
                                                          height: 35,
                                                        )),
                                                    const SizedBox(
                                                      width: 10,
                                                    ),
                                                    InkWell(
                                                        onTap: () {
                                                          showDialog(
                                                              context: context,
                                                              builder:
                                                                  (context) {
                                                                return AlertDialog(
                                                                  title: const Text(
                                                                      "Are you sure you want to delete?"),
                                                                  actions: [
                                                                    TextButton(
                                                                      onPressed:
                                                                          () {
                                                                        Navigator.of(context)
                                                                            .pop(true);
                                                                      },
                                                                      child: const Text(
                                                                          "NO"),
                                                                    ),
                                                                    TextButton(
                                                                      onPressed:
                                                                          () {
                                                                        context.read<TeacherAssignmentProvider>().deleteAssignment(
                                                                            widget.section_id,
                                                                            widget.subject_id,
                                                                            assignmentData[index].id.toString(),
                                                                            fToast,
                                                                            context);
                                                                        setState(
                                                                            () {});
                                                                        refresh =
                                                                            true;
                                                                        Navigator.pop(
                                                                            context);
                                                                      },
                                                                      child: const Text(
                                                                          "Yes"),
                                                                    ),
                                                                  ],
                                                                );
                                                              });
                                                        },
                                                        child: Image.asset(
                                                          ImageConstant
                                                              .chapter_delete,
                                                          fit: BoxFit.cover,
                                                          height: 35,
                                                        )),
                                                  ],
                                                )
                                              : Container(),
                                          const SizedBox(
                                            height: 8,
                                          ),
                                          Container(
                                            padding: const EdgeInsets.symmetric(
                                                horizontal: 15, vertical: 5),
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  const BorderRadius.only(
                                                topLeft: Radius.circular(15),
                                                bottomLeft: Radius.circular(15),
                                              ),
                                              color: Theme.of(context)
                                                  .primaryColor,
                                            ),
                                            child: const Text(
                                              "View",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 14,
                                                  color: Colors.white),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ],
                                ));
                          },
                          separatorBuilder: (BuildContext context, int index) {
                            return const SizedBox(
                              height: 20,
                            );
                          },
                        ),
                      ),
                    ],
                  ),
                  Positioned(
                    bottom: 10,
                    right: 10,
                    child: InkWell(
                      onTap: () async {
                        await showDialog(
                          context: context,
                          builder: (BuildContext context) {
                            return CreateAssignment(
                              section_id: widget.section_id,
                              subject_id: widget.subject_id,
                              isEditing: false,
                              dialogContext: context,
                            );
                          },
                        ).then((value) {
                          setState(() {
                            refresh = true;
                          });
                        });
                      },
                      child: Container(
                          height: 50,
                          width: 50,
                          decoration: BoxDecoration(
                            color: Theme.of(context).primaryColor,
                            borderRadius: BorderRadius.circular(25),
                          ),
                          child: Image.asset(ImageConstant.add_icon)),
                    ),
                  ),
                ],
              )
            : SizedBox(
                height: double.infinity,
                width: double.infinity,
                child: Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    crossAxisAlignment: CrossAxisAlignment.center,
                    children: [
                      Spacer(),
                      Image.asset(
                        ImageConstant.no_content,
                        height: 150,
                      ),
                      const Text(
                        "No Assignment Available",
                        style: TextStyle(
                            fontSize: 14,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      Spacer(),
                      Align(
                        alignment: AlignmentDirectional.topEnd,
                        child: InkWell(
                          onTap: () async {
                            await showDialog(
                              context: context,
                              builder: (BuildContext context) {
                                return CreateAssignment(
                                  section_id: widget.section_id,
                                  subject_id: widget.subject_id,
                                  isEditing: false,
                                  dialogContext: context,
                                );
                              },
                            ).then((value) {
                              setState(() {
                                refresh = true;
                              });
                            });
                          },
                          child: Container(
                              height: 50,
                              width: 50,
                              decoration: BoxDecoration(
                                color: Theme.of(context).primaryColor,
                                borderRadius: BorderRadius.circular(25),
                              ),
                              child: Image.asset(ImageConstant.add_icon)),
                        ),
                      ),
                    ],
                  ),
                ),
              )
        : Center(
            child: CustomLoader(),
          );
  }
}
