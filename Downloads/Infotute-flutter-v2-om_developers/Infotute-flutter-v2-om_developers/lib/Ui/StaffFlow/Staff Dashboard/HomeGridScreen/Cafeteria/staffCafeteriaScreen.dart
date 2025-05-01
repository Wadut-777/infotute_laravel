// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:convert';
import 'dart:developer';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/HomeGridScreen/Cafeteria/Widget/staffCafeteriaDetailsScreen.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/staff/Staff%20Dashboard/StaffCafeteria.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../../../constant/loader/customLoader.dart';
import '../../../../../constant/service_constant.dart';
import '../../../../../models/staff/StaffResponse.dart';

class StaffCafeteriaScreen extends StatefulWidget {
  const StaffCafeteriaScreen({Key? key}) : super(key: key);

  @override
  State<StaffCafeteriaScreen> createState() => _StaffCafeteriaScreenState();
}

class _StaffCafeteriaScreenState extends State<StaffCafeteriaScreen> {
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  StaffResponse? staffResponse;

  @override
  void initState() {
    log("StaffCafeteriaScreen");
    fToast = FToast();
    fToast.init(context);
    fetchCafeteriaList();
    fetStaffInfo().then((value) {
      setState(() {
        staffResponse = value;
      });
    });
    super.initState();
  }

  Future<StaffCafeteria?> fetchCafeteriaList() async {
    StaffCafeteria? staffCafeteriaResponse = await context
        .read<StaffAcademicProvider>()
        .getStaffCafeteria(finalDate, fToast, context);
    return staffCafeteriaResponse;
  }
  Future<StaffResponse?> fetStaffInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    StaffResponse? response = StaffResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.staff2Info)!));
    return response;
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
                                builder: (context) =>
                                    NotificationScreen(isShow: true)));
                      },
                      icon: staffResponse != null && staffResponse!.staff!
                          .pushNotificationCount! !=
                          null &&
                          staffResponse!.staff!
                              .pushNotificationCount! !=
                              "0"
                          ? badge.Badge(
                        // Use the value of push_notification_count from the parentResponse to set the badge count
                        badgeContent: Text(
                          staffResponse!.staff!
                              .pushNotificationCount
                              .toString() ??
                              '',
                          style: TextStyle(
                              color: Colors.white,
                              fontSize: 10,
                              fontWeight: FontWeight.w500),
                        ),
                        badgeStyle: badge.BadgeStyle(
                          shape: badge.BadgeShape.circle,
                          badgeColor: Colors.red,
                          // padding: const EdgeInsets.all(5),
                          borderRadius: BorderRadius.circular(4),
                          elevation: 0,
                        ),
                        position:
                        badge.BadgePosition.topEnd(top: -8, end: -8),
                        child: Icon(
                          Icons.notifications_none_outlined,
                          color: Colors.white,
                          size: 30,
                        ),
                      )
                          : const Icon(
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
            "Cafeteria",
            style: TextStyle(fontWeight: FontWeight.w400, fontSize: 30),
          ),
          Consumer<StaffAcademicProvider>(
            builder: (BuildContext context, value, Widget? child) {
              final staffCafeteria = value.staffCafeteria;

              return staffCafeteria!.cafeteriaList.isNotEmpty
                  ? staffCafeteria.cafeteriaList.length != 0
                      ? Expanded(
                          child: ListView.separated(
                              itemBuilder: (context, i) {
                                return GestureDetector(
                                  onTap: () {
                                    Navigator.push(
                                      context,
                                      CustomRoute(
                                        builder: (context) =>
                                            StaffCafeteriaDetailsScreen(
                                          cafeteriaList:
                                              staffCafeteria.cafeteriaList[i],
                                        ),
                                      ),
                                    );
                                  },
                                  child: Container(
                                    margin:
                                        EdgeInsets.only(left: 30, right: 30),
                                    decoration: BoxDecoration(
                                        color: Colors.red.withOpacity(0.1),
                                        borderRadius:
                                            BorderRadius.circular(20)),
                                    height: 200,
                                    width: double.infinity,
                                    child: Column(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        Icon(Icons.local_cafe_outlined),
                                        Text(
                                          staffCafeteria
                                              .cafeteriaList[i].cafeName,
                                          style: TextStyle(
                                              fontSize: 18,
                                              fontWeight: FontWeight.w500),
                                        ),
                                      ],
                                    ),
                                  ),
                                );
                              },
                              separatorBuilder: (context, index) {
                                return SizedBox(height: 20);
                              },
                              itemCount: staffCafeteria.cafeteriaList.length))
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
