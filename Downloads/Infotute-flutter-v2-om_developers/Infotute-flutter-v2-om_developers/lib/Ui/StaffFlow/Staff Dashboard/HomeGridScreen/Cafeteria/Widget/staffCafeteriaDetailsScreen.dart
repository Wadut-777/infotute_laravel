// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/staff/Staff%20Dashboard/StaffCafeteria.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../../../constant/loader/customLoader.dart';

class StaffCafeteriaDetailsScreen extends StatefulWidget {
  StaffCafeteriaDetailsScreen({Key? key, required this.cafeteriaList})
      : super(key: key);
  CafeteriaList cafeteriaList;
  @override
  State<StaffCafeteriaDetailsScreen> createState() =>
      _StaffCafeteriaDetailsScreenState();
}

class _StaffCafeteriaDetailsScreenState
    extends State<StaffCafeteriaDetailsScreen> {
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());

  @override
  void initState() {
    log("StaffCafeteriaDetailsScreen ${widget.cafeteriaList.cafeName}");
    fToast = FToast();
    fToast.init(context);
    fetchCafeteriaList();
    super.initState();
  }

  Future<StaffCafeteria?> fetchCafeteriaList() async {
    StaffCafeteria? staffCafeteriaResponse = await context
        .read<StaffAcademicProvider>()
        .getStaffCafeteria(finalDate, fToast, context);
    return staffCafeteriaResponse;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: Column(
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          Container(
            alignment: Alignment.center,
            padding: EdgeInsets.all(10),
            // padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 135,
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
                SizedBox(height: 10),
                Padding(
                  padding: const EdgeInsets.only(left: 20),
                  child: Text(
                    "Cafeteria",
                    style: TextStyle(
                        fontWeight: FontWeight.w400,
                        fontSize: 26,
                        color: Colors.white),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 20),
          Text(
            widget.cafeteriaList.cafeName,
            style: TextStyle(fontWeight: FontWeight.w400, fontSize: 30),
          ),
          Consumer<StaffAcademicProvider>(
            builder: (BuildContext context, value, Widget? child) {
              final staffCafeteria = value.staffCafeteria;

              return staffCafeteria!.cafeteriaList.isNotEmpty
                  ? staffCafeteria.cafeteriaList.length != 0
                      ? Expanded(
                          child: GridView.builder(
                          itemBuilder: (context, i) {
                            return Container(
                              margin: EdgeInsets.only(left: 10, right: 10),
                              decoration: BoxDecoration(
                                  color: Colors.red.withOpacity(0.1),
                                  borderRadius: BorderRadius.circular(20)),
                              height: 200,
                              width: double.infinity,
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Icon(Icons.local_cafe_outlined),
                                  Text(
                                    staffCafeteria.cafeteriaList[i].cafeName,
                                    style: TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w500),
                                  ),
                                ],
                              ),
                            );
                          },
                          /*separatorBuilder: (context, index) {
                                return SizedBox(height: 20);
                              },*/
                          itemCount: staffCafeteria.cafeteriaList.length,
                          gridDelegate:
                              SliverGridDelegateWithFixedCrossAxisCount(
                                  crossAxisCount: 2),
                        ))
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
                                    "No Cafeteria Available",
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
          ),
        ],
      ),
    );
  }
}
