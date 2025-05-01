// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/home/staffHomeScreen2.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/staffCalendarScreen.dart';
// import 'package:infotute_app/Ui/StaffFlow/calendar/staffCalendarScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/home/staffHomeScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/schedule/staffScheduleScreen.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/mailScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:provider/provider.dart';

import '../../../models/staff/StaffResponse.dart';
import '../../../provider/staff/staffProvider.dart';
import 'HomeGridScreen/staffCalendar2.dart';
import 'package:badges/badges.dart' as badge;

import 'HomeGridScreen/staffScheduleScreen.dart';

class StaffDashboard2 extends StatefulWidget {
  StaffDashboard2({Key? key, this.switchUser}) : super(key: key);
  bool? switchUser;
  @override
  State<StaffDashboard2> createState() => _StaffDashboard2State();
}

class _StaffDashboard2State extends State<StaffDashboard2> {
  late FToast fToast;
  DateTime? _lastTappedTime;
  int _selectedIndex = 2;
  late List<Widget> screen;
  StaffResponse? staffResponse;

  @override
  void initState() {
    log("USER SWTICH VLAUE ${widget.switchUser}");
    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo();
    screen = [
      StaffScheduleScreen2(),
      NotificationScreen(isShow: false),
      StaffHomeScreen2(switchUser: widget.switchUser),
      StaffCalendarScreen2(),

      MailScreen(isShow: false),
      // MyAccount(),
    ];
    super.initState();
  }

  void fetchTeacherInfo() async {
    staffResponse =
        await context.read<StaffProvider>().getStaffInfo(fToast, context);

    setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    return WillPopScope(
      onWillPop: () async {
        if (widget.switchUser == true) {
          log("message switchUser switchUser");
          Navigator.of(context).pop(true);
          setState(() {
            widget.switchUser = false;
          });
        } else {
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
        }
        return false;
      },
      child: Scaffold(
        body: screen[_selectedIndex],
        bottomNavigationBar: Container(
          decoration: const BoxDecoration(
              borderRadius: BorderRadius.only(
                  topRight: Radius.circular(10), topLeft: Radius.circular(10))),
          // padding: EdgeInsets.symmetric(vertical: 5),
          child: staffResponse != null && staffResponse.toString().isNotEmpty
              ? BottomNavigationBar(
                  currentIndex: _selectedIndex,
                  backgroundColor: Colors.white,
                  showSelectedLabels: false,
                  showUnselectedLabels: false,
                  type: BottomNavigationBarType.fixed,
                  onTap: (value) {
                    if(value == 0){
                      return;
                    }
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
                          icon: staffResponse!.staff!.pushNotificationCount !=
                                      null &&
                                  staffResponse!.staff!.pushNotificationCount !=
                                      "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    staffResponse!.staff!.pushNotificationCount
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
                                  child: Image.asset(ImageConstant.notification,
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
                          icon: staffResponse!.staff!.smsMailCount != null &&
                                  staffResponse!.staff!.smsMailCount != "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    staffResponse!.staff!.smsMailCount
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
                ),
        ),
      ),
    );
  }
}
