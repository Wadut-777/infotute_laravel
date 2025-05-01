// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/chooseElectiveScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/subjectDetailScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/ratingBar/starDisplay.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsSubjectResponse.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../../../../constant/route/customRoute.dart';
import '../../../../../../../models/Teacher/lms/student/StudentSubjectResponse.dart';

class AcademicSubjectsStudentScreen extends StatefulWidget {
  AcademicSubjectsStudentScreen({super.key, required this.studentList});
  StudentList studentList;

  @override
  State<AcademicSubjectsStudentScreen> createState() =>
      _AcademicSubjectsStudentScreenState();
}

class _AcademicSubjectsStudentScreenState
    extends State<AcademicSubjectsStudentScreen> {
  late FToast fToast;
  late bool isMulti;
  Subjects? _selectedStudent;
  StudentLmsSubjectResponse? studentLmsSubjectResponse;
  List<Subjects>? subjects;
  // List<Students>? students;
  // ParentResponse? parentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    getData();
    getAcademicSubjectList();
    getAcademicSubjectList().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          studentLmsSubjectResponse = response;
          subjects = studentLmsSubjectResponse!.subjects;
          if(subjects!.isNotEmpty) {
            _selectedStudent = subjects![0];
          }
          // _updateGridScreen();
        });
      }
    });
    setState(() {});
    super.initState();
  }

  Future<StudentLmsSubjectResponse?> getAcademicSubjectList() async {
    StudentLmsSubjectResponse? response = await context
        .read<StaffAcademicProvider>()
        .getAcademicSubjectList(
            widget.studentList.studentUniqueId, fToast, context);
    return response;
  }

  void getData() async {
    SharedPreferences preferences = await SharedPreferences.getInstance();
    /*setState(() {
      isMulti = preferences.getBool(ServiceConstant.multi)!;
    });*/
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xffD7EBF5),
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Color(0xff023751)),
      ),
      body: _selectedStudent != null && _selectedStudent.toString().isNotEmpty
          ? Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  decoration: BoxDecoration(
                      color: Theme.of(context).primaryColor,
                      image: DecorationImage(
                        image: AssetImage(ImageConstant.studentBg),
                      )),
                  // padding: const EdgeInsets.symmetric(vertical: 10),
                  child: Padding(
                    padding: const EdgeInsets.fromLTRB(10, 0, 15, 10),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Padding(
                          padding: const EdgeInsets.symmetric(
                              vertical: 15, horizontal: 8),
                          child: Row(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            mainAxisAlignment: MainAxisAlignment.start,
                            children: [
                              Container(
                                height: 80,
                                width: 80,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(40),
                                  // color: Colors.grey,
                                  border:
                                      Border.all(color: Colors.white, width: 2),
                                  image: widget.studentList.studentImage
                                              .toString()
                                              .isNotEmpty &&
                                          widget.studentList.studentImage !=
                                              null
                                      ? DecorationImage(
                                          image: NetworkImage(widget
                                              .studentList.studentImage
                                              .toString()),
                                          fit: BoxFit.cover)
                                      : DecorationImage(
                                          image:
                                              AssetImage(ImageConstant.student),
                                          fit: BoxFit.cover),
                                ),
                              ),
                              const SizedBox(
                                width: 10,
                              ),
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    "${widget.studentList.studentName.toString()} ",
                                    style: const TextStyle(
                                        fontSize: 20,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.white70),
                                  ),
                                  const SizedBox(height: 10),
                                  Row(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.center,
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    children: [
                                      const Text(
                                        "Class:",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 12,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(
                                        width: 5,
                                      ),
                                      Text(
                                        className,
                                        style: const TextStyle(
                                            fontSize: 14,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.white),
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      const Text(
                                        "Section:",
                                        style: TextStyle(
                                            fontSize: 12,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(width: 5),
                                      Text(
                                        sessionName,
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 14,
                                            color: Colors.white),
                                      ),
                                    ],
                                  ),
                                  const SizedBox(height: 5),
                                ],
                              ),
                            ],
                          ),
                        ),
                        Text(
                          "Subjects",
                          style: TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.w500,
                              color: ColorConstant.btnColor),
                        ),
                      ],
                    ),
                  ),
                ),
                FutureBuilder(
                  future: context
                      .read<StaffAcademicProvider>()
                      .getAcademicSubjectList(
                          widget.studentList.studentUniqueId, fToast, context),
                  builder: (context, snapshot) {
                    if (snapshot.connectionState == ConnectionState.waiting) {
                      // display a loader while data is being fetched
                      return Center(
                        child: CustomLoader(),
                      );
                    } else if (snapshot.hasError) {
                      print("Error: ${snapshot.error}");
                      // handle error
                      return Center(
                        child: Text(''),
                      );
                    } else {
                      final subjects = snapshot.data!.subjects;
                      if (subjects != null && subjects.isNotEmpty) {
                        return Expanded(
                          child: ListView.separated(
                            padding: const EdgeInsets.symmetric(
                                vertical: 45, horizontal: 10),
                            shrinkWrap: true,
                            itemCount: subjects.length,
                            itemBuilder: (context, index) {
                              return InkWell(
                                onTap: () {
                                  // Navigator.push(
                                  //     context,
                                  //     CustomRoute(
                                  //         builder: (context) => SubjectDetailScreen(
                                  //               subjects: subjects[index],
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
                                            borderRadius:
                                                BorderRadius.circular(15),
                                            child: Container(
                                              // height : 100,
                                              width: double.infinity,
                                              decoration: BoxDecoration(
                                                color: Colors.white,
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                              ),
                                              padding:
                                                  const EdgeInsets.fromLTRB(
                                                      15, 15, 15, 3),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Row(
                                                    children: [
                                                      subjects[index]
                                                                  .subject_type ==
                                                              'Elective'
                                                          ? Container(
                                                              height: 30,
                                                              width: 30,
                                                              color: const Color(
                                                                  0xffF76B3B),
                                                              child:
                                                                  const Center(
                                                                child: Text(
                                                                  "E",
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
                                                          : subjects[index]
                                                                      .subject_type ==
                                                                  'MIL'
                                                              ? Container(
                                                                  height: 30,
                                                                  width: 30,
                                                                  color: const Color(
                                                                      0xff005911),
                                                                  child:
                                                                      const Center(
                                                                    child: Text(
                                                                      "M",
                                                                      style: TextStyle(
                                                                          color: Colors
                                                                              .white,
                                                                          fontSize:
                                                                              18,
                                                                          fontWeight:
                                                                              FontWeight.w700),
                                                                    ),
                                                                  ),
                                                                )
                                                              : Container(
                                                                  height: 30,
                                                                  width: 30,
                                                                  color: Theme.of(
                                                                          context)
                                                                      .primaryColor,
                                                                  child:
                                                                      const Center(
                                                                    child: Text(
                                                                      "C",
                                                                      style: TextStyle(
                                                                          color: Colors
                                                                              .white,
                                                                          fontSize:
                                                                              18,
                                                                          fontWeight:
                                                                              FontWeight.w700),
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
                                                        ImageConstant
                                                            .library_icon,
                                                        fit: BoxFit.cover,
                                                        height: 30,
                                                      ),
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    height: 10,
                                                  ),
                                                  Text(
                                                    subjects[index]
                                                        .name
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 20,
                                                        fontWeight:
                                                            FontWeight.w700,
                                                        color: Colors.black),
                                                    maxLines: 2,
                                                    softWrap: true,
                                                    overflow:
                                                        TextOverflow.ellipsis,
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
                                                            color: Theme.of(
                                                                    context)
                                                                .primaryColor),
                                                      ),
                                                      Text(
                                                        subjects[index]
                                                            .teacher
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 18,
                                                            color:
                                                                Colors.black),
                                                      ),
                                                    ],
                                                  ),
                                                  Padding(
                                                    padding:
                                                        const EdgeInsets.only(
                                                            right: 8.0),
                                                    child: Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment.end,
                                                      children: [
                                                        const StarDisplay(
                                                          value: 2,
                                                        ),
                                                        SizedBox(
                                                          width: MediaQuery.of(
                                                                      context)
                                                                  .size
                                                                  .width /
                                                              3.5,
                                                        ),
                                                        /* Chip(
                                                          label: const Text(
                                                            "View",
                                                            style: TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .white),
                                                          ),
                                                          backgroundColor:
                                                              Theme.of(context)
                                                                  .primaryColor,
                                                        )*/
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
                                                  bottomLeft:
                                                      Radius.circular(15),
                                                  bottomRight:
                                                      Radius.circular(15)),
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
                                                      fontWeight:
                                                          FontWeight.w400,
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
                                                Text(
                                                  "Submission date 26/11/2022",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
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
                                          borderRadius:
                                              BorderRadius.circular(50),
                                          border: Border.all(
                                            color: Colors.black54,
                                            width: 1,
                                          ),
                                        ),
                                        child: ClipRRect(
                                          borderRadius:
                                              BorderRadius.circular(50),
                                          child: subjects[index]
                                                      .subject_image
                                                      .toString()
                                                      .isNotEmpty &&
                                                  subjects[index]
                                                          .subject_image !=
                                                      null
                                              ? Image.network(
                                                  subjects[index]
                                                      .subject_image
                                                      .toString(),
                                                  fit: BoxFit.cover,
                                                  errorBuilder: (BuildContext
                                                          context,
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
                            separatorBuilder:
                                (BuildContext context, int index) {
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
                        );
                      } else {
                        return Expanded(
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
                        );
                      }
                    }
                  },
                ),
              ],
            )
          : Center(child: Center(child: Text("No Subjects"),)),
    );
  }
}
