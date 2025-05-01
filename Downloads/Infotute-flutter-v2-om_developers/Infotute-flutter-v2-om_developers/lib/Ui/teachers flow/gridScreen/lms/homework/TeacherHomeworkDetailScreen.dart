import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Assignment/StudentList/assignmentStudentListScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/provider/teacher/lms/homework/teacherHomeworkProvider.dart';
import 'package:provider/provider.dart';



class TeacherHomeworkDetailScreen extends StatefulWidget {
   TeacherHomeworkDetailScreen({Key? key,required this.section_id,required this.subject_id,required this.subjectName,required this.id}) : super(key: key);
  String section_id;
  String subject_id;
  String subjectName;
  String id;

  @override
  State<TeacherHomeworkDetailScreen> createState() => _TeacherHomeworkDetailScreenState();
}

class _TeacherHomeworkDetailScreenState extends State<TeacherHomeworkDetailScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding:
          EdgeInsets.symmetric(horizontal: 10, vertical: statusBarHeight),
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
                              builder: (context) => NotificationScreen(
                                isShow: true,
                              )));
                    },
                    icon: const Icon(
                      Icons.notifications_none_outlined,
                      color: Colors.white,
                      size: 30,
                    ),
                  ),
                ],
              ),
              const SizedBox(
                height: 8,
              ),
              const Padding(
                padding: EdgeInsets.only(left: 15,top: 15),
                child: Text(
                  "Homework Details",
                  style: TextStyle(
                      fontSize: 25,
                      fontWeight: FontWeight.w500,
                      color: Colors.white),
                ),
              ),
              const SizedBox(
                height: 30,
              ),
              FutureBuilder(
                  future: context
                      .read<TeacherHomeworkProvider>()
                      .getHomeworkDetail(
                      widget.section_id, widget.subject_id, widget.id, fToast,context),
                  builder: (context, snapshot) {
                    if (snapshot.connectionState == ConnectionState.waiting) {
                      return  Expanded(
                        child: Center(
                          child: CustomLoader(),
                        ),
                      );
                    } else if (snapshot.hasError) {
                      print("Error: ${snapshot.error}");
                      return Center(
                        child: Text(''),
                      );
                    } else {
                      final detailData = snapshot.data!.homework;
                      DateTime endDate = DateTime.parse(detailData!.endDate.toString());
                      return Expanded(
                        child: SingleChildScrollView(
                          child: Padding(
                            padding: const EdgeInsets.only(top: 30,left: 8,right: 8),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Text(
                                  detailData.title.toString(),
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w700,
                                      fontSize: 20,
                                      color: Colors.black),
                                ),
                                const SizedBox(
                                  height: 20,
                                ),
                                const Padding(
                                  padding:
                                  EdgeInsets.symmetric(horizontal: 12),
                                  child: MySeparator(
                                    color: Colors.grey,
                                  ),
                                ),
                                const SizedBox(
                                  height: 20,
                                ),
                                Card(
                                  elevation: 3,
                                  shadowColor: Colors.black,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(15),
                                  ),
                                  child: Padding(
                                    padding: const EdgeInsets.symmetric(
                                        horizontal: 10, vertical: 20),
                                    child: Column(
                                      crossAxisAlignment:
                                      CrossAxisAlignment.start,
                                      children: [
                                        const Center(
                                            child: Text(
                                              "Description",
                                              style: TextStyle(
                                                  fontSize: 18,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.black),
                                            )),
                                        const SizedBox(
                                          height: 8,
                                        ),
                                        Text(detailData.description
                                            .toString()),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Max Score:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.maxScore
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Available Date:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.startDate
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Due Date:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.endDate
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Available Time:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.startTime
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Due Time:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.endTime
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Submit After Due:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.enableSubmitAfterEnd
                                                  .toString() ==
                                                  '0'
                                                  ? "False"
                                                  : "True",
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Assessment Name:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.assessmentName
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Grade Scale Type:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              detailData.gradeScale!.type
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          crossAxisAlignment: CrossAxisAlignment.start,
                                          children: [
                                            const Text(
                                              "Grade Scale Name:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Expanded(
                                              child: Text(
                                                detailData.gradeScale!.name
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    fontWeight:
                                                    FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        detailData.submitDetail!
                                            .fileSize !=
                                            null &&
                                            detailData.submitDetail!
                                                .fileSize
                                                .toString()
                                                .isNotEmpty
                                            ? Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "File Type:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color:
                                                  Colors.black),
                                            ),
                                            Flexible(
                                              flex: 3,
                                              child: Text(
                                                detailData
                                                    .submitDetail!
                                                    .fileType
                                                    .toString().replaceAll(RegExp(r'[\[\]""]'), ''),
                                                style:
                                                const TextStyle(
                                                    fontSize: 16,
                                                    fontWeight:
                                                    FontWeight
                                                        .w400,
                                                    color: Colors
                                                        .black),
                                              ),
                                            ),
                                            const Text(
                                              "File Size:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color:
                                                  Colors.black),
                                            ),
                                            Text(
                                              detailData
                                                  .submitDetail!
                                                  .fileSize
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color:
                                                  Colors.black),
                                            ),
                                          ],
                                        )
                                            : Container(),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        detailData.submitDetail!
                                            .wordLimit !=
                                            null &&
                                            detailData.submitDetail!
                                                .wordLimit
                                                .toString()
                                                .isNotEmpty
                                            ? Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "Word Limit:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color:
                                                  Colors.black),
                                            ),
                                            Text(
                                              detailData
                                                  .submitDetail!
                                                  .wordLimit
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color:
                                                  Colors.black),
                                            ),
                                          ],
                                        )
                                            : Container(),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        detailData.submitDetail!
                                            .maxAttachment !=
                                            null &&
                                            detailData.submitDetail!
                                                .maxAttachment
                                                .toString()
                                                .isNotEmpty
                                            ? Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment
                                              .spaceBetween,
                                          children: [
                                            const Text(
                                              "MaxAttachment:",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color:
                                                  Colors.black),
                                            ),
                                            Text(
                                              detailData
                                                  .submitDetail!
                                                  .maxAttachment
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w400,
                                                  color:
                                                  Colors.black),
                                            ),
                                          ],
                                        )
                                            : Container(),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        detailData.attachment != null &&
                                            detailData
                                                .attachment!.isNotEmpty
                                            ? ListView.separated(
                                          shrinkWrap: true,
                                          physics:
                                          const NeverScrollableScrollPhysics(),
                                          itemCount: detailData
                                              .attachment!.length,
                                          itemBuilder:
                                              (context, item) {
                                            return ElevatedButton(
                                              onPressed: () {
                                                Navigator.push(
                                                    context,
                                                    CustomRoute(
                                                        builder: (context) => AttachmentFileScreen(
                                                            url: detailData
                                                                .attachment![
                                                            item]
                                                                .url
                                                                .toString(),
                                                            isShow:
                                                            true)));
                                              },
                                              style: ElevatedButton
                                                  .styleFrom(
                                                backgroundColor:
                                                const Color(0xffA4D3E2),
                                                minimumSize: const Size(
                                                    double.infinity,
                                                    50),
                                              ),
                                              child: const Text(
                                                "ATTACHMENT",
                                                style: TextStyle(
                                                    fontWeight:
                                                    FontWeight
                                                        .w500,
                                                    fontSize: 18,
                                                    color:
                                                    Colors.black),
                                              ),
                                            );
                                          },
                                          separatorBuilder:
                                              (BuildContext context,
                                              int index) {
                                            return const SizedBox(
                                              height: 10,
                                            );
                                          },
                                        )
                                            : Container(),
                                      ],
                                    ),
                                  ),
                                ),
                                const SizedBox(
                                  height: 25,
                                ),
                                Padding(
                                  padding: const EdgeInsets.symmetric(horizontal: 15),
                                  child: InkWell(
                                    onTap: (){
                                      Navigator.push(context, CustomRoute(builder: (context)=>AssignmentStudentListScreen(section_id: widget.section_id, subject_id: widget.subject_id, id: widget.id, subjectName: widget.subjectName, title: detailData.title.toString(), name: 'Homework',)));
                                    },
                                    child: Container(
                                      height: 50,
                                      decoration: BoxDecoration(
                                        color: ColorConstant.btnColor,
                                        borderRadius: BorderRadius.circular(25),
                                      ),
                                      child: const Center(
                                        child: Text("Student List",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black
                                        ),),
                                      ),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      );
                    }
                  }),
            ],
          ),
        ),
      ),
    );
  }
}
