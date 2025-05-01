import 'dart:io';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:new_version_plus/new_version_plus.dart';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/parent/home/homeScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/SchoolCalendar/schoolCalendarScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/mailScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../constant/service_constant.dart';
import '../notification/notificationScreen.dart';
import '../studentFlow/schedule/scheduleScreen.dart';
import 'package:badges/badges.dart' as badge;

class ParentDashboard extends StatefulWidget {
  const ParentDashboard({Key? key}) : super(key: key);

  @override
  State<ParentDashboard> createState() => _ParentDashboardState();
}

class _ParentDashboardState extends State<ParentDashboard> {
  late FToast fToast;
  int _selectedIndex = 2;
  late List<Widget> screen;
  DateTime? _lastTappedTime;
  String release = "";
  ParentResponse? parentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchParentInfo();
    getUserToken();
    screen = [
      ScheduleScreen(),
      NotificationScreen(
        isShow: false,
      ),
      const HomeScreen(),
      SchoolCalendarScreen(),
      MailScreen(
        isShow: false,
      ),
    ];

    // _checkVersion();
    super.initState();
  }

  getUserToken() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    setState(() {
      ServiceConstant.fcmTokenValue =
          prefs.getString(ServiceConstant.fcmToken) ?? "No fcmToken";
    });
    print("GLOBAL FCM ParentDashboard TOKEN ${ServiceConstant.fcmTokenValue}");
  }

  void fetchParentInfo() async {
    parentResponse = await context
        .read<ParentDashboardProvider>()
        .getParentInfo(fToast, context);
    setState(() {});
  }

  Future<bool> showExitPopup() async {
    return await showDialog(
          context: context,
          builder: (context) => AlertDialog(
            backgroundColor: Colors.grey.shade300,
            title: const Text('Exit App'),
            content: const Text('Are you sure you want exit Infotute?'),
            actions: [
              ElevatedButton(
                onPressed: () => Navigator.of(context).pop(false),
                style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor,
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(5))),
                //return false when click on "NO"
                child: const Text(
                  'No',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                ),
              ),
              ElevatedButton(
                onPressed: () {
                  // Navigator.of(context).pop(true)
                  if (Platform.isAndroid) {
                    SystemNavigator.pop();
                  } else if (Platform.isIOS) {
                    exit(0);
                  }
                },
                style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor,
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(5))),
                //return true when click on "Yes"
                child: const Text(
                  'Yes',
                  style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                ),
              ),
            ],
          ),
        ) ??
        false; //if showDialouge had returned null, then return false
  }

  basicStatusCheck(NewVersionPlus newVersion) async {
    print("basicStatusCheck...");
    final version = await newVersion.getVersionStatus();
    if (version != null) {
      print("!version");
      print("!version ...${version.storeVersion}");
      print("!version ...${version.localVersion}");
      print("!version ...${version.canUpdate}");
      release = version.releaseNotes ?? "";
      print("Relese...$release");
      // setState(() {});
    }
    newVersion.showAlertIfNecessary(
      context: context,
      launchModeVersion: LaunchModeVersion.external,
    );
  }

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
                  topRight: Radius.circular(10), topLeft: Radius.circular(10))),
          child: parentResponse != null && parentResponse.toString().isNotEmpty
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
                          icon: parentResponse!
                                          .parents!.pushNotificationCount !=
                                      null &&
                                  parentResponse!
                                          .parents!.pushNotificationCount !=
                                      "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    parentResponse!
                                            .parents!.pushNotificationCount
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
                              : Image.asset(ImageConstant.notification,
                                  height: 30),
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
                          icon: parentResponse!.parents!.smsMailCount != null &&
                                  parentResponse!.parents!.smsMailCount != "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    parentResponse!.parents!.smsMailCount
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

  void _onItemTapped(int index) {
    setState(() {
      _selectedIndex = index;
    });
  }
}
