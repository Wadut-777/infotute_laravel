// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
// import 'package:infotute_app/Ui/StaffFlow/calendar/staffCalendarScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/home/staffHomeScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/schedule/staffScheduleScreen.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/mailScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/staff/Home/adminDashboardResponse.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:infotute_app/provider/staff/staffProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;

import '../../provider/staff/Home/homeProvider.dart';
import 'calendar/calendar/staffCalendarScreen.dart';

class StaffDashboard extends StatefulWidget {
  const StaffDashboard({Key? key}) : super(key: key);

  @override
  State<StaffDashboard> createState() => _StaffDashboardState();
}

class _StaffDashboardState extends State<StaffDashboard> {
  late FToast fToast;
  DateTime? _lastTappedTime;
  int _selectedIndex = 2;
  late List<Widget> screen;
  AdminDashboardResponse? staffResponse;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());

  @override
  void initState() {
    log("StaffDashboard....");
    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo();
    screen = [
      StaffScheduleScreen(),
      NotificationScreen(isShow: false),
      StaffHomeScreen(),
      StaffCalendarScreen(),
      MailScreen(isShow: false),
      // MyAccount(),
    ];
    super.initState();
  }

  void fetchTeacherInfo() async {
    staffResponse = await context
        .read<StaffHomeProvider>()
        .getAdminDashboard(fToast, context, finalDate);
    setState(() {});
    // return staffResponse;

    // setState(() {});
  }
/*  @override
  void dispose() {
    // TODO: implement dispose
    super.dispose();
    log("Dispose ADmin");
    fetchTeacherInfo();
  }*/

  @override
  Widget build(BuildContext context) {
    return WillPopScope(
      onWillPop: () async {
        if (_selectedIndex == 2) {
          final currentTime = DateTime.now();
          if (_lastTappedTime != null &&
              currentTime.difference(_lastTappedTime!) <=
                  const Duration(seconds: 1)) {
            Fluttertoast.showToast(
              msg: 'Tap again to exit',
              toastLength: Toast.LENGTH_SHORT,
              gravity: ToastGravity.BOTTOM,
              backgroundColor: Colors.black54,
              textColor: Colors.white,
            );
            if (Platform.isAndroid) {
              SystemNavigator.pop();
            } else if (Platform.isIOS) {
              exit(0);
            }
          }
          _lastTappedTime = currentTime;
        } else {
          setState(() {
            _selectedIndex = 2;
          });
        }
        return false;
      },
      child: Scaffold(
        body: screen[_selectedIndex],
        bottomNavigationBar: Container(
            decoration: const BoxDecoration(
                borderRadius: BorderRadius.only(
                    topRight: Radius.circular(10),
                    topLeft: Radius.circular(10))),
            // padding: EdgeInsets.symmetric(vertical: 5),
            child: staffResponse != null && staffResponse.toString().isNotEmpty
                ? BottomNavigationBar(
                    currentIndex: _selectedIndex,
                    backgroundColor: Colors.white,
                    showSelectedLabels: false,
                    showUnselectedLabels: false,
                    type: BottomNavigationBarType.fixed,
                    onTap: (value) {
                      if (value == 2 && _selectedIndex == 2) {
                        final currentTime = DateTime.now();
                        if (_lastTappedTime != null &&
                            currentTime.difference(_lastTappedTime!) <=
                                const Duration(seconds: 1)) {
                          if (Platform.isAndroid) {
                            SystemNavigator.pop();
                          } else if (Platform.isIOS) {
                            exit(0);
                          }
                        }
                        _lastTappedTime = currentTime;
                      } else {
                        setState(() {
                          _selectedIndex = value;
                        });
                      }
                    },
                    elevation: 2,
                    items: [
                        BottomNavigationBarItem(
                          icon: Image.asset(
                            ImageConstant.schedule,
                            height: 30,
                          ),
                          label: "",
                        ),
                        // BottomNavigationBarItem(
                        //     icon: Image.asset(
                        //       ImageConstant.notification,
                        //       height: 30,
                        //     ),
                        //     label: ""),
                        BottomNavigationBarItem(
                            icon: staffResponse!.pushNotificationCount !=
                                        null &&
                                    staffResponse!.pushNotificationCount != "0"
                                ? badge.Badge(
                                    // Use the value of push_notification_count from the parentResponse to set the badge count
                                    badgeContent: Text(
                                      staffResponse!.pushNotificationCount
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
                                    position: badge.BadgePosition.topEnd(
                                        top: -8, end: -8),
                                    child: Image.asset(
                                        ImageConstant.notification,
                                        height: 30),
                                  )
                                : Image.asset(
                                    ImageConstant.notification,
                                    height: 30,
                                  ),
                            label: ""),
                        BottomNavigationBarItem(
                            icon: Image.asset(
                              ImageConstant.home,
                              height: 30,
                            ),
                            label: ""),
                        BottomNavigationBarItem(
                            icon: Image.asset(
                              ImageConstant.event,
                              height: 30,
                            ),
                            label: ""),
                        BottomNavigationBarItem(
                            icon: staffResponse!.smsMailCount != null &&
                                    staffResponse!.smsMailCount != "0"
                                ? badge.Badge(
                                    // Use the value of push_notification_count from the parentResponse to set the badge count
                                    badgeContent: Text(
                                      staffResponse!.smsMailCount.toString() ??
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
                                    position: badge.BadgePosition.topEnd(
                                        top: -8, end: -8),
                                    child: Image.asset(ImageConstant.inbox,
                                        height: 30),
                                  )
                                : Image.asset(
                                    ImageConstant.inbox,
                                    height: 30,
                                  ),
                            label: ""),
                        // BottomNavigationBarItem(
                        //     icon: Image.asset(
                        //       ImageConstant.inbox,
                        //       height: 30,
                        //     ),
                        //     label: ""),
                      ])
                : Center(
                    child: CustomLoader(),
                  )),
      ),
    );
  }

  @override
  void dispose() {
    // TODO: implement dispose
    super.dispose();
    log("Dispose Admin");
    // fetchTeacherInfo();
  }
}
