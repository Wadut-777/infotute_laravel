// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/provider/staff/HRMS/HrmsStaff/staffHrmStaffProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../constant/color/colorConstant.dart';
import '../../../../../constant/images/imageConstant.dart';
import '../../../../../constant/loader/customLoader.dart';
import '../../../../../constant/ratingBar/starDisplay.dart';
import '../../../../../constant/route/customRoute.dart';
import '../../../../../models/staff/HRMS/HrmsStaff/hrmsStaffList.dart';
import '../../../../../provider/staff/Academic/staffAcademicProvider.dart';
import '../StaffHrmsTeacherScreens/HrmsTeacherDetailsScreen.dart';
import 'HrmsStaffDetailsScreen.dart';

class StaffHrmsStaffScreen extends StatefulWidget {
  const StaffHrmsStaffScreen({super.key});

  @override
  State<StaffHrmsStaffScreen> createState() => _StaffHrmsStaffScreenState();
}

class _StaffHrmsStaffScreenState extends State<StaffHrmsStaffScreen> {
  late FToast fToast;
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchHrmsTeacher();
    super.initState();
  }

  void fetchHrmsTeacher() async {
    HrmsStaffListResponse? response = await context
        .read<StaffHrmsStaffProvider>()
        .getHrmsStaffList(context, fToast);
    setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Consumer<StaffHrmsStaffProvider>(
        builder: (BuildContext context, value, Widget? child) {
          final staffList = value.hrmsStaffListResponse;

          return staffList != null && staffList.toString().isNotEmpty
              ? staffList.userList != null && staffList.userList.isNotEmpty
                  ? ListView.separated(
                      itemBuilder: (context, index) {
                        return GestureDetector(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        HrmsStaffDetailsScreen(
                                          userList: staffList.userList[index],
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
                                height: 50,
                                width: 50,
                                decoration: BoxDecoration(
                                  // borderRadius: BorderRadius.circular(30),
                                  shape: BoxShape.circle,
                                  border:
                                      Border.all(color: Colors.white, width: 1),
                                ),
                                child: ClipRRect(
                                  borderRadius: BorderRadius.circular(50),
                                  child: staffList.userList[index].image !=
                                              null &&
                                          staffList.userList[index].image
                                              .toString()
                                              .isNotEmpty
                                      ? Image.network(
                                          staffList.userList[index].image,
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
                                staffList.userList[index].name,
                                style: const TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w600,
                                    color: Colors.black),
                              ),
                              subtitle: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  SizedBox(height: 3),
                                  Text(
                                    "UserId: ${staffList.userList[index].uniqueId}",
                                    style: const TextStyle(
                                        fontSize: 14, color: Colors.black54),
                                  ),
                                  SizedBox(height: 3),
                                  Text(
                                    "Designation: ${staffList.userList[index].designation}",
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
                      itemCount: staffList.userList.length)
                  : const Center(
                      child: Text("No Active User"),
                    )
              : CustomLoader();
        },
      ),
    );
  }
}
