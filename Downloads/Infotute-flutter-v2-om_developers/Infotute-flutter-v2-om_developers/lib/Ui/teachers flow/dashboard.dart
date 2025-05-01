// ignore_for_file: use_build_context_synchronously, prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/mailScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/TeacherCalendar.dart';
import 'package:infotute_app/Ui/teachers%20flow/homeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/schedule/scheduleScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:infotute_app/provider/teacher/teacherProvider.dart';
import 'package:new_version_plus/new_version_plus.dart';
import 'package:open_store/open_store.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;

class TeacherDashboard extends StatefulWidget {
  TeacherDashboard({Key? key}) : super(key: key);

  @override
  State<TeacherDashboard> createState() => _TeacherDashboardState();
}

class _TeacherDashboardState extends State<TeacherDashboard> {
  late FToast fToast;
  DateTime? _lastTappedTime;
  int _selectedIndex = 2;

  late List<Widget> screen;

  @override
  void initState() {
    log("teacher Dashboard <><>");
    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo();
    screen = [
      ScheduleScreen(),
      NotificationScreen(
        isShow: false,
      ),
      HomeScreen(),
      const TeacherCalendarScreen(),
      MailScreen(
        isShow: false,
      ),
      // MyAccount(),
    ];
    // _checkVersion();
    super.initState();
  }

  void fetchTeacherInfo() async {
    await context.read<TeacherProvider>().getTeacherInfo(fToast, context);
    setState(() {});
  }

  _checkVersion() async {
    final newVersionPlus = NewVersionPlus(
      androidId: 'com.infotute.android',
      iOSId: 'com.Infotute',
    );

    final status = await newVersionPlus.getVersionStatus();
    print("status...${status!.localVersion.toString()}");

    if (status != null) {
      print("localversion..>>${status.localVersion}");
      print("storeversoin..>>${status.storeVersion}");

      if (status.storeVersion.compareTo(status.localVersion) > 0) {
        showDialog(
          context: context,
          builder: (ctx) => AlertDialog(
            title: const Text("Update Available"),
            actions: <Widget>[
              OutlinedButton(
                onPressed: () {
                  Navigator.of(ctx).pop();
                },
                child: const Text("Later"),
              ),
              ElevatedButton(
                onPressed: () {
                  OpenStore.instance.open(
                    appStoreId: '6449242484',
                    androidAppBundleId: 'com.infotute.android',
                    // androidAppBundleId: 'com.infotute.android',
                  );
                },
                child: const Text("Update Now"),
              ),
            ],
          ),
        );
      }
    }
  }

  @override
  void didChangeDependencies() {
    // TODO: implement didChangeDependencies
    // fetchTeacherInfo();
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherProvider>();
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
                  topRight: Radius.circular(10), topLeft: Radius.circular(10))),
          // padding: EdgeInsets.symmetric(vertical: 5),
          child: provider.teacherResponse != null &&
                  provider.teacherResponse.toString().isNotEmpty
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
                          label: ""),
                      BottomNavigationBarItem(
                          icon: provider.teacherResponse!
                                          .teacher!.pushNotificationCount !=
                                      null &&
                                  provider.teacherResponse!
                                          .teacher!.pushNotificationCount !=
                                      "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    provider.teacherResponse!
                                            .teacher!.pushNotificationCount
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
                          icon: provider.teacherResponse!.teacher!.smsMailCount !=
                                      null &&
                                  provider.teacherResponse!.teacher!.smsMailCount != "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    provider.teacherResponse!.teacher!.smsMailCount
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
                    ])
              : CustomLoader(),
        ),
      ),
    );
  }
}
