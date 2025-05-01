// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/Regularize/regularize.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../provider/teacher/Approval/teacherApprovalProvider.dart';

class RegularizeScreen extends StatefulWidget {
  const RegularizeScreen({Key? key}) : super(key: key);

  @override
  State<RegularizeScreen> createState() => _RegularizeScreenState();
}

class _RegularizeScreenState extends State<RegularizeScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchRegularization();

    super.initState();
  }

  Future<RegularizationResponse?> fetchRegularization() async {
    RegularizationResponse? response = await context
        .read<TeacherApprovalProvider>()
        .getRegularization(context, fToast);
    setState(() {});

    return response;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      backgroundColor: Colors.white,
      // appBar: AppBar(
      //   backgroundColor: Colors.white,
      //   iconTheme: IconThemeData(color: Theme.of(context).primaryColor),
      //   elevation: 0,
      // ),
      body: Center(
        child: Column(
          // mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Container(
              padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
              height: statusBarHeight + 120,
              width: double.infinity,
              decoration: BoxDecoration(
                image: DecorationImage(
                    image: AssetImage(
                      ImageConstant.studentBg,
                    ),
                    fit: BoxFit.cover),
              ),
              child: Column(
                // mainAxisAlignment: MainAxisAlignment.spaceBetween,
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
                  SizedBox(height: 10),
                  Padding(
                    padding: const EdgeInsets.only(left: 20),
                    child: Text(
                      "Regularize",
                      style: TextStyle(fontSize: 20, color: Colors.white),
                    ),
                  ),
                ],
              ),
            ),
            Consumer<TeacherApprovalProvider>(
              builder: (context, value, child) {
                var regulation = value.regularizationResponse;
                return regulation != null && regulation.toString().isNotEmpty
                    ? regulation.regularization != null &&
                            regulation.regularization.isNotEmpty
                        ? Expanded(
                            child: ListView.separated(
                                itemBuilder: (context, index) {
                                  // var data = DateFormat(
                                  //     'dd/MM/yyyy'); /*.parse(
                                  //     "${regulation.regularization[index]['date_from']}");*/
                                  // data.format(DateFormat().parse("${regulation.regularization[index]['date_from']}"));
                                  // print("dartaa ${data}");
                                  return Card(
                                    margin:
                                        EdgeInsets.only(left: 10, right: 10),
                                    color: Colors.grey.shade300,
                                    shape: RoundedRectangleBorder(
                                        borderRadius:
                                            BorderRadius.circular(15)),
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
                                          border: Border.all(
                                              color: Colors.white, width: 1),
                                        ),
                                        child: ClipRRect(
                                          borderRadius:
                                              BorderRadius.circular(50),
                                          child: regulation.regularization[
                                                          index]['image'] !=
                                                      null &&
                                                  regulation
                                                      .regularization[index]
                                                          ['image']
                                                      .toString()
                                                      .isNotEmpty
                                              ? Image.network(
                                                  regulation
                                                          .regularization[index]
                                                      ['image'],
                                                  fit: BoxFit.cover,
                                                  errorBuilder: (BuildContext
                                                          context,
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
                                        "${regulation.regularization[index]['name']}",
                                        style: const TextStyle(
                                            fontSize: 16,
                                            fontWeight: FontWeight.w600,
                                            color: Colors.black),
                                      ),
                                      subtitle: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          SizedBox(height: 3),
                                          Text(
                                            "UserId: ${regulation.regularization[index]['unique_id']}",
                                            style: const TextStyle(
                                                fontSize: 14,
                                                color: Colors.black54),
                                          ),
                                          SizedBox(height: 3),
                                          Text(
                                            "Designation: ${regulation.regularization[index]['user_type']}",
                                            style: const TextStyle(
                                                fontSize: 14,
                                                color: Colors.black54),
                                          ),
                                          SizedBox(height: 20),
                                          Container(
                                            height: 20,
                                            alignment: Alignment.center,
                                            width: 200,
                                            // width: 150,
                                            decoration: BoxDecoration(
                                              color: Colors.blue,
                                              borderRadius:
                                                  BorderRadius.circular(20),
                                            ),
                                            child: Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment.center,
                                              children: [
                                                Text(
                                                  "Valid from: ${regulation.regularization[index]['date_from']} - ${regulation.regularization[index]['date_till']}",
                                                  style: TextStyle(
                                                      fontSize: 10,
                                                      color: Colors.white),
                                                ),
                                              ],
                                            ),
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
                                  );
                                },
                                separatorBuilder: (context, index) {
                                  return SizedBox(height: 10);
                                },
                                itemCount: regulation.regularization.length),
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
                                    Text(
                                      "No regularize available",
                                      style: TextStyle(
                                          fontSize: 14,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.black),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          )
                    : CustomLoader();
              },
            ),
            /* Image.asset(
              ImageConstant.no_content,
              fit: BoxFit.cover,
              height: 150,
            ),
            const SizedBox(
              height: 10,
            ),
            const Text(
              "No Content Available",
              style: TextStyle(
                  fontWeight: FontWeight.w500,
                  fontSize: 18,
                  color: Colors.black),
            )*/
          ],
        ),
      ),
    );
  }
}
