// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';
import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';
import 'package:infotute_app/provider/staff/HRMS/HrmsTeacher/staffHrmsTeacherProvider.dart';
import 'package:provider/provider.dart';
import '../../../../../constant/color/colorConstant.dart';
import '../../../../../constant/images/imageConstant.dart';
import '../../../../../constant/loader/customLoader.dart';
import '../../../../../constant/route/customRoute.dart';
import 'HrmsTeacherDetailsScreen.dart';

class StaffHrmsTeacherScreen extends StatefulWidget {
  const StaffHrmsTeacherScreen({super.key});

  @override
  State<StaffHrmsTeacherScreen> createState() => _StaffHrmsTeacherScreenState();
}

class _StaffHrmsTeacherScreenState extends State<StaffHrmsTeacherScreen> {
  late FToast fToast;
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchHrmsTeacher();
    super.initState();
  }

  void fetchHrmsTeacher() async {
    TeacherStaffListResponse? response = await context
        .read<StaffHrmsTeacherProvider>()
        .getHrmsTeacherList(context, fToast);
    setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StaffHrmsTeacherProvider>();

    return Expanded(
      child: Consumer<StaffHrmsTeacherProvider>(
        builder: (BuildContext context, value, Widget? child) {
          final teacherStaffList = value.teacherStaffListResponse;

          return teacherStaffList != null &&
                  teacherStaffList.toString().isNotEmpty
              ? teacherStaffList.userList != null &&
                      teacherStaffList.userList.isNotEmpty
                  ? ListView.separated(
                      itemBuilder: (context, index) {
                        return GestureDetector(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        HrmsTeacherDetailsScreen(
                                          userList:
                                              teacherStaffList.userList[index],
                                        )));
                          },
                          child: Card(
                            margin: EdgeInsets.only(left: 10, right: 10),
                            color: ColorConstant.cardbg,
                            shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15)),
                            child: ListTile(
                              // isThreeLine: true,
                              // minLeadingWidth: -10,
                              contentPadding: EdgeInsets.all(10),

                              leading: Container(
                                height: 60,
                                width: 60,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(30),
                                  // shape: BoxShape.circle,
                                  border:
                                      Border.all(color: Colors.white, width: 1),
                                ),
                                child: ClipRRect(
                                  borderRadius: BorderRadius.circular(50),
                                  child: teacherStaffList
                                                  .userList[index].image !=
                                              null &&
                                          teacherStaffList.userList[index].image
                                              .toString()
                                              .isNotEmpty
                                      ? Image.network(
                                          teacherStaffList
                                              .userList[index].image,
                                          fit: BoxFit.cover,
                                          errorBuilder: (BuildContext context,
                                              Object exception,
                                              StackTrace? stackTrace) {
                                            return Image.asset(
                                              ImageConstant
                                                  .student_photo, // Replace with your actual asset image path
                                              fit: BoxFit.cover,
                                            );
                                          },
                                        )
                                      : Image.asset(
                                          ImageConstant
                                              .student_photo, // Replace with your actual asset image path
                                          fit: BoxFit.cover,
                                        ),
                                ),
                              ),

                              title: Text(
                                teacherStaffList.userList[index].name,
                                style: const TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w600,
                                    color: Colors.black),
                              ),
                              subtitle: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  SizedBox(height: 5),
                                  Text(
                                    "UserId: ${teacherStaffList.userList[index].uniqueId}",
                                    style: const TextStyle(
                                        fontSize: 14, color: Colors.black54),
                                  ),
                                  SizedBox(height: 5),
                                  Text(
                                    "${teacherStaffList.userList[index].designation}",
                                    style: const TextStyle(
                                        fontSize: 14, color: Colors.black54),
                                  ),
                                ],
                              ),
                              // ignore: sort_child_properties_last
                              // backgroundImage: (teacherStaffList
                              //         .userList[index]
                              //         .image
                              //         .isNotEmpty)
                              //     ? AssetImage(teacherStaffList
                              //         .userList[index].image)
                              //     : AssetImage(teacherStaffList
                              //         .userList[index].image)
                            ),
                          ),
                        );
                      },
                      separatorBuilder: (context, i) {
                        return SizedBox(height: 20);
                      },
                      itemCount: 10)
                  : const Center(
                      child: Text("No Active User"),
                    )
              : CustomLoader();
        },
      ),
    );
  }
}
