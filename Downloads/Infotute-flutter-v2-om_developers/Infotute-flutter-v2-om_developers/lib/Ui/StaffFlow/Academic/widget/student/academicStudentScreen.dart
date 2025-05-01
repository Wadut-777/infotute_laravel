// ignore_for_file: prefer_const_constructors

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../constant/data/staff/staffrepository.dart';
import '../../../../../constant/route/customRoute.dart';
import 'GridScreen/academicSubjectDetailsScreen.dart';

class AcademicStudentScreen extends StatefulWidget {
  AcademicStudentScreen(
      {Key? key, required this.sessionName, required this.className})
      : super(key: key);
  String sessionName;
  String className;

  @override
  State<AcademicStudentScreen> createState() => _AcademicStudentScreenState();
}

class _AcademicStudentScreenState extends State<AcademicStudentScreen> {
  @override
  Widget build(BuildContext context) {
    log("class name ${className}");
    log("session name ${sessionName}");
    log("AcademicStudentScreen");

    return Consumer<StaffAcademicProvider>(
      builder: (BuildContext context, value, Widget? child) {
        final student = value.studentSubjectResponse;
        return student != null && student.toString().isNotEmpty
            ? student.studentList != null && student.studentList!.isNotEmpty
                ? Expanded(
                    child: ListView.separated(
                      shrinkWrap: true,
                      padding: EdgeInsets.symmetric(horizontal: 10),
                      itemCount: student.studentList!.length,
                      itemBuilder: (context, index) {
                        final studentData = student.studentList![index];

                        return GestureDetector(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        AcdaemicStudentsDetailsScreen(
                                          studentList:
                                              student.studentList![index],
                                        )));
                          },
                          child: Card(
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                            child: Padding(
                              padding:
                                  const EdgeInsets.fromLTRB(15, 16, 10, 15),
                              child: Row(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Container(
                                    height: 60,
                                    width: 60,
                                    decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(30),
                                        image:
                                            studentData.studentImage != null &&
                                                    studentData.studentImage
                                                        .toString()
                                                        .isNotEmpty
                                                ? DecorationImage(
                                                    image: NetworkImage(
                                                        studentData.studentImage
                                                            .toString()),
                                                    fit: BoxFit.cover)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.student),
                                                    fit: BoxFit.cover)),
                                  ),
                                  SizedBox(
                                    width: 15,
                                  ),
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          studentData.studentName.toString(),
                                          style: TextStyle(
                                              fontSize: 18,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black),
                                        ),
                                        SizedBox(
                                          height: 8,
                                        ),
                                        Text(
                                          "Unique Id: ${studentData.studentUniqueId.toString()}",
                                          style: TextStyle(
                                              fontSize: 18,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black),
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        );
                      },
                      separatorBuilder: (BuildContext context, int index) {
                        return SizedBox(
                          height: 10,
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
                              "No Student Available",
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
