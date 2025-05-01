import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/subject/Widget/staffAcademicSubjectDetails.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/ratingBar/starDisplay.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:provider/provider.dart';

// import '../../../../studentFlow/gridScreen/lms/widget/subjectDetailScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/subjectDetailScreen.dart';

class AcademicSubjectScreen extends StatefulWidget {
  AcademicSubjectScreen({Key? key, required this.sessionID}) : super(key: key);
  String sessionID;

  @override
  State<AcademicSubjectScreen> createState() => _AcademicSubjectScreenState();
}

class _AcademicSubjectScreenState extends State<AcademicSubjectScreen> {
  @override
  Widget build(BuildContext context) {
    return Consumer<StaffAcademicProvider>(
      builder: (BuildContext context, value, Widget? child) {
        final subject = value.academicSubjectResponse;
        return subject != null && subject.toString().isNotEmpty
            ? subject.subjects != null && subject.subjects!.isNotEmpty
                ? Expanded(
                    child: ListView.separated(
                      padding: const EdgeInsets.symmetric(
                          vertical: 45, horizontal: 10),
                      shrinkWrap: true,
                      itemCount: subject.subjects!.length,
                      itemBuilder: (context, index) {
                        final subjects = subject.subjects![index];
                        return InkWell(
                          onTap: () {
                            log("SUBBJEE ${subjects.teacher}");
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        StaffAcademicSubjectDetailScreen(
                                          subjects: subjects,
                                          // teacherName:
                                          //     "${teacherDetails.teacherFirstName.toString()} ${teacherDetails.teacherLastName.toString()}",
                                          sectionId:
                                              widget.sessionID.toString(),
                                          class_id: subjects.id.toString(),
                                        )));
                            /*Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) => SubjectDetailScreen(
                                      subjects: subjectData,
                                      teacherName:
                                      "${teacherDetails.teacherFirstName.toString()} ${teacherDetails.teacherLastName.toString()}",
                                      sectionId:
                                      selectedSession!.id.toString(),
                                      class_id: provider
                                          .subjectsResponse!.classId
                                          .toString(),
                                    )));*/

                            // Navigator.push(
                            //     context,
                            //     CustomRoute(
                            //         builder: (context) => SubjectDetailScreen(
                            //               subjects: subjects, students: null,
                            //               // students: subjects!,
                            //             )));
                            // Navigator.push(
                            //     context,
                            //     CustomRoute(
                            //         builder: (context) =>
                            //             SubjectDetailScreen(
                            //               subjects: value.academicSubjectResponse!!,
                            //               students: _selectedStudent!,
                            //             )));
                          },
                          child: Stack(
                            // fit: StackFit.loose,
                            clipBehavior: Clip.none,
                            // alignment: Alignment.topRight,
                            children: [
                              Container(
                                decoration: BoxDecoration(
                                  color: const Color(0xffE8BBC8),
                                  borderRadius: BorderRadius.circular(15),
                                ),
                                child: Column(
                                  children: [
                                    Material(
                                      elevation: 3,
                                      shadowColor: Colors.black54,
                                      borderRadius: BorderRadius.circular(15),
                                      child: Container(
                                        // height : 100,
                                        width: double.infinity,
                                        decoration: BoxDecoration(
                                          color: Colors.white,
                                          borderRadius:
                                              BorderRadius.circular(15),
                                        ),
                                        padding: const EdgeInsets.fromLTRB(
                                            15, 15, 15, 3),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Row(
                                              children: [
                                                subjects.subjectType ==
                                                        'Elective'
                                                    ? Container(
                                                        height: 30,
                                                        width: 30,
                                                        color: const Color(
                                                            0xffF76B3B),
                                                        child: const Center(
                                                          child: Text(
                                                            "E",
                                                            style: TextStyle(
                                                                color: Colors
                                                                    .white,
                                                                fontSize: 18,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w700),
                                                          ),
                                                        ),
                                                      )
                                                    : subjects.subjectType ==
                                                            'MIL'
                                                        ? Container(
                                                            height: 30,
                                                            width: 30,
                                                            color: const Color(
                                                                0xff005911),
                                                            child: const Center(
                                                              child: Text(
                                                                "M",
                                                                style: TextStyle(
                                                                    color: Colors
                                                                        .white,
                                                                    fontSize:
                                                                        18,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w700),
                                                              ),
                                                            ),
                                                          )
                                                        : Container(
                                                            height: 30,
                                                            width: 30,
                                                            color: Theme.of(
                                                                    context)
                                                                .primaryColor,
                                                            child: const Center(
                                                              child: Text(
                                                                "C",
                                                                style: TextStyle(
                                                                    color: Colors
                                                                        .white,
                                                                    fontSize:
                                                                        18,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w700),
                                                              ),
                                                            ),
                                                          ),
                                                const SizedBox(
                                                  width: 10,
                                                ),
                                                Image.asset(
                                                  ImageConstant.openBook,
                                                  fit: BoxFit.cover,
                                                  height: 30,
                                                ),
                                                const SizedBox(
                                                  width: 10,
                                                ),
                                                Image.asset(
                                                  ImageConstant.library_icon,
                                                  fit: BoxFit.cover,
                                                  height: 30,
                                                ),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 10,
                                            ),
                                            Text(
                                              subjects.name.toString(),
                                              style: const TextStyle(
                                                  fontSize: 20,
                                                  fontWeight: FontWeight.w700,
                                                  color: Colors.black),
                                              maxLines: 2,
                                              softWrap: true,
                                              overflow: TextOverflow.ellipsis,
                                            ),
                                            const SizedBox(
                                              height: 10,
                                            ),
                                            Row(
                                              children: [
                                                Text(
                                                  "Teacher :",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      fontSize: 18,
                                                      color: Theme.of(context)
                                                          .primaryColor),
                                                ),
                                                Text(
                                                  subjects.teacher.toString(),
                                                  style: const TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      fontSize: 18,
                                                      color: Colors.black),
                                                ),
                                              ],
                                            ),
                                            Padding(
                                              padding: const EdgeInsets.only(
                                                  right: 8.0),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment.end,
                                                children: [
                                                  const StarDisplay(
                                                    value: 2,
                                                  ),
                                                  SizedBox(
                                                    width:
                                                        MediaQuery.of(context)
                                                                .size
                                                                .width /
                                                            3.5,
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    Container(
                                      // height: 40,
                                      width: double.infinity,
                                      decoration: const BoxDecoration(
                                        color: Color(0xffE8BBC8),
                                        borderRadius: BorderRadius.only(
                                            bottomLeft: Radius.circular(15),
                                            bottomRight: Radius.circular(15)),
                                      ),
                                      padding: const EdgeInsets.symmetric(
                                          vertical: 14, horizontal: 10),
                                      child: Row(
                                        children: [
                                          Image.asset(
                                            ImageConstant.assignment_icon,
                                            fit: BoxFit.cover,
                                            height: 15,
                                          ),
                                          const SizedBox(
                                            width: 8,
                                          ),
                                          const Text(
                                            "Assignment (3/2)",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 12,
                                                color: Color(0xffEA1233)),
                                          ),
                                          const SizedBox(
                                            width: 15,
                                          ),
                                          Image.asset(
                                            ImageConstant.calendar_icon,
                                            fit: BoxFit.cover,
                                            height: 15,
                                          ),
                                          const SizedBox(
                                            width: 8,
                                          ),
                                          const Text(
                                            "Submission date 26/11/2022",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 12,
                                                color: Color(0xffEA1233)),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                              Positioned(
                                top: -40,
                                right: 10,
                                child: Container(
                                  height: 100,
                                  width: 100,
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(50),
                                    border: Border.all(
                                      color: Colors.black54,
                                      width: 1,
                                    ),
                                  ),
                                  child: ClipRRect(
                                    borderRadius: BorderRadius.circular(50),
                                    child: subjects.subjectImage
                                                .toString()
                                                .isNotEmpty &&
                                            subjects.subjectImage != null
                                        ? Image.network(
                                            subjects.subjectImage.toString(),
                                            fit: BoxFit.cover,
                                            errorBuilder: (BuildContext context,
                                                Object exception,
                                                StackTrace? stackTrace) {
                                              return Image.asset(
                                                ImageConstant
                                                    .match_icon, // Replace with your actual asset image path
                                                fit: BoxFit.cover,
                                              );
                                            },
                                          )
                                        : Image.asset(
                                            ImageConstant
                                                .match_icon, // Replace with your actual asset image path
                                            fit: BoxFit.cover,
                                          ),
                                  ),
                                ),
                              ),
                            ],
                          ),
                        );
                      },
                      separatorBuilder: (BuildContext context, int index) {
                        return const Column(
                          children: [
                            SizedBox(
                              height: 5,
                            ),
                            Divider(),
                            SizedBox(
                              height: 35,
                            ),
                          ],
                        );
                      },
                    ),
                  )
                : Expanded(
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
                              "No Subjects Available",
                              style: TextStyle(
                                  fontSize: 14,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.grey),
                            ),
                          ],
                        ),
                      ),
                    ),
                  )
            : CustomLoader();
      },
    );
  }
}
