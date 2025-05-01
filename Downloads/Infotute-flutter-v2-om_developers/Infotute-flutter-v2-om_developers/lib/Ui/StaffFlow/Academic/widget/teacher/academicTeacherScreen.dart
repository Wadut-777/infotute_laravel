// ignore_for_file: prefer_const_constructors

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/teacher/academicTeacherDetailsScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

class AcademicTeacherScreen extends StatefulWidget {
  const AcademicTeacherScreen({Key? key}) : super(key: key);

  @override
  State<AcademicTeacherScreen> createState() => _AcademicTeacherScreenState();
}

class _AcademicTeacherScreenState extends State<AcademicTeacherScreen> {
  @override
  Widget build(BuildContext context) {
    return Consumer<StaffAcademicProvider>(
      builder: (BuildContext context, value, Widget? child) {
        final teacher = value.academicTeacherResponse;
        return teacher != null && teacher.toString().isNotEmpty
            ? teacher.teacherList != null && teacher.teacherList!.isNotEmpty
                ? Expanded(
                    child: ListView.separated(
                      shrinkWrap: true,
                      padding: EdgeInsets.symmetric(horizontal: 10),
                      itemCount: teacher.teacherList!.length,
                      itemBuilder: (context, index) {
                        final teacherData = teacher.teacherList![index];

                        log("${teacher.teacherList![index].teacherUniqueId}");
                        return GestureDetector(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        AcademicTeacherDetailsScreen(
                                          userList: teacher.teacherList![index],
                                        )));
                          },
                          child: Card(
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                            child: Padding(
                              padding: const EdgeInsets.fromLTRB(0, 0, 10, 15),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  teacherData.teacherStatus
                                          .toString()
                                          .isNotEmpty
                                      ? Shimmer(
                                          color: Colors.white,
                                          child: Container(
                                            padding: const EdgeInsets.symmetric(
                                                horizontal: 25, vertical: 8),
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  const BorderRadius.only(
                                                topLeft: Radius.circular(10),
                                                bottomRight:
                                                    Radius.circular(15),
                                              ),
                                              color: Theme.of(context)
                                                  .primaryColor,
                                            ),
                                            child: Text(
                                              teacherData.teacherStatus
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w400,
                                                  fontSize: 14,
                                                  color: Colors.white),
                                            ),
                                          ),
                                        )
                                      : Container(),
                                  Padding(
                                    padding:
                                        const EdgeInsets.fromLTRB(15, 15, 0, 0),
                                    child: Row(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Container(
                                          height: 60,
                                          width: 60,
                                          decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(30),
                                              image: teacherData.teacherImage !=
                                                          null &&
                                                      teacherData.teacherImage
                                                          .toString()
                                                          .isNotEmpty
                                                  ? DecorationImage(
                                                      image: NetworkImage(
                                                          teacherData
                                                              .teacherImage
                                                              .toString()),
                                                      fit: BoxFit.cover)
                                                  : DecorationImage(
                                                      image: AssetImage(
                                                          ImageConstant
                                                              .student),
                                                      fit: BoxFit.cover)),
                                        ),
                                        SizedBox(width: 15),
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                teacherData.teacherName
                                                    .toString(),
                                                style: TextStyle(
                                                    fontSize: 18,
                                                    fontWeight: FontWeight.w600,
                                                    color: Colors.black),
                                              ),
                                              SizedBox(
                                                height: 8,
                                              ),
                                              Text(
                                                "Designation: ${teacherData.teacherDesignation.toString()}",
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.black),
                                              ),
                                              SizedBox(
                                                height: 8,
                                              ),
                                              Text(
                                                "Unique Id: ${teacherData.teacherUniqueId.toString()}",
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.black),
                                              ),
                                            ],
                                          ),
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
