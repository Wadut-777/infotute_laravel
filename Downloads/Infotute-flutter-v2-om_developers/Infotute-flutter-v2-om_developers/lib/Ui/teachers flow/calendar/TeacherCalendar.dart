import 'dart:convert';
import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/event/eventScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/holidays/holidayScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/notice/noticeScreen.dart';
import 'package:infotute_app/constant/datePicker.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/Student/studentCalendarProvider.dart';
import 'package:intl/intl.dart';
import 'package:month_year_picker/month_year_picker.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../constant/data/teacherRepository.dart';
import '../../../constant/service_constant.dart';
import '../../../constant/toast.dart';
import '../../../models/Teacher/TeacherResponse.dart';
import '../../../models/permissionCheck/PermissionCheckResponse.dart';
import '../../login/loginScreen.dart';

class TeacherCalendarScreen extends StatefulWidget {
  const TeacherCalendarScreen({Key? key}) : super(key: key);

  @override
  State<TeacherCalendarScreen> createState() => _TeacherCalendarScreenState();
}

class _TeacherCalendarScreenState extends State<TeacherCalendarScreen> {
  bool event = true;
  bool notice = false;
  bool holiday = false;
  bool edit = false;
  TeacherRepository teacherRepository = TeacherRepository();
  String finalDate = DateFormat("MM/yyyy").format(DateTime.now());
  DateTime? _selectedDate;
  late FToast fToast;
  int expandedIndex = -1;
  String status = 'event';
  TeacherResponse? teacherResponse;
  PermissionCheckResponse? _permissionCheckResponse;
  bool isHoliday = false;
  bool isEvent = false;
  bool isNotice = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    checkPermission();
    if (event) {
      context
          .read<StudentCalendarProvider>()
          .getCalendarEvents(finalDate, fToast, context);
    }
    fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    super.initState();
  }
  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StudentCalendarProvider>();
    return Scaffold(
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Color(0xff023751)),
        actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) =>
                          NotificationScreen(isShow: true)));
            },
            icon: teacherResponse != null && teacherResponse!.teacher!
                .pushNotificationCount !=
                null &&
                teacherResponse!.teacher!
                    .pushNotificationCount !=
                    "0"
                ? badge.Badge(
              // Use the value of push_notification_count from the parentResponse to set the badge count
              badgeContent: Text(
                teacherResponse!.teacher!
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
          const SizedBox(
            width: 10,
          ),
        ],
      ),
      body: Column(
        children: [
          Stack(
            children: [
              Container(
                color: Theme.of(context).primaryColor,
                // padding: const EdgeInsets.symmetric(vertical: 10),
                child: Image.asset(
                  ImageConstant.studentBg,
                  fit: BoxFit.cover,
                  height: 180,
                  width: double.infinity,
                ),
              ),
              Positioned(
                child: Padding(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 35,
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            event
                                ? "Events"
                                : notice
                                    ? "Notice"
                                    : "Holidays",
                            style: const TextStyle(
                                fontWeight: FontWeight.w700,
                                fontSize: 25,
                                color: Colors.white),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          InkWell(
                            onTap: () {
                              setState(() {
                                notice = true;
                                event = false;
                                holiday = false;
                                status = 'notice';
                              });
                              context
                                  .read<StudentCalendarProvider>()
                                  .getCalendarNotices(
                                      finalDate, fToast, context);
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.notice_icon,
                                  fit: BoxFit.cover,
                                  height: 50,
                                  color: Colors.white,
                                ),
                                const Text(
                                  "Notice",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ),
                          InkWell(
                            onTap: () {
                              setState(() {
                                notice = false;
                                event = true;
                                holiday = false;
                                status = 'event';
                              });
                              context
                                  .read<StudentCalendarProvider>()
                                  .getCalendarEvents(
                                      finalDate, fToast, context);
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.event_icon,
                                  fit: BoxFit.cover,
                                  height: 50,
                                  color: Colors.white,
                                ),
                                const Text(
                                  "Events",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ),
                          InkWell(
                            onTap: () {
                              setState(() {
                                notice = false;
                                event = false;
                                holiday = true;
                                status = 'holiday';
                              });
                              context
                                  .read<StudentCalendarProvider>()
                                  .getCalendarHolidays(
                                      finalDate, fToast, context);
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.holidays_icon,
                                  fit: BoxFit.cover,
                                  height: 50,
                                  color: Colors.white,
                                ),
                                const Text(
                                  "Holidays",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Row(
                            children: [
                              TextButton(
                                  onPressed: () async {
                                    final selected = await showMonthYearPicker(
                                      context: context,
                                      initialDate:
                                          _selectedDate ?? DateTime.now(),
                                      firstDate: DateTime(2019),
                                      lastDate: DateTime(2030),
                                      // locale: localeObj,
                                    );
                                    if (selected != null) {
                                      setState(() {
                                        _selectedDate = selected;
                                        finalDate = DateFormat("MM/yyyy")
                                            .format(_selectedDate!);
                                      });
                                      if (status == 'notice') {
                                        context
                                            .read<StudentCalendarProvider>()
                                            .getCalendarNotices(
                                                finalDate, fToast, context);
                                      } else if (status == 'holiday') {
                                        context
                                            .read<StudentCalendarProvider>()
                                            .getCalendarHolidays(
                                                finalDate, fToast, context);
                                      } else {
                                        context
                                            .read<StudentCalendarProvider>()
                                            .getCalendarEvents(
                                                finalDate, fToast, context);
                                      }
                                    }
                                    print("selected Date>>${finalDate}");
                                  },
                                  child: Row(
                                    children: [
                                      Text(
                                        finalDate,
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 16,
                                            color: Colors.white),
                                      ),
                                      const Padding(
                                        padding: EdgeInsets.only(left: 8.0),
                                        child: Icon(
                                          Icons.calendar_today_outlined,
                                          size: 25,
                                          color: Colors.white,
                                        ),
                                      ),
                                    ],
                                  )),
                            ],
                          ),
                          if(status == 'event' ? isEvent : (status == 'notice' ? isNotice : (status == 'holiday' ? isHoliday : false)))
                          Row(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    const Text(
                                      "Edit",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w400,
                                          fontSize: 16,
                                          color: Colors.black),
                                    ),
                                    Switch(
                                        value: edit,
                                        activeColor: const Color(0xff0086C8),
                                        activeTrackColor: Colors.white,
                                        inactiveThumbColor: Colors.grey,
                                        inactiveTrackColor: Colors.white,
                                        onChanged: (value) {
                                          setState(() {
                                            edit = value;
                                          });
                                        }),
                                  ],
                                )
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
          getData(status, edit, finalDate),
        ],
      ),
    );
  }

  Widget getData(String status, bool edit, String date) {
    if (status == 'event') {
      return EventScreen(
        edit: edit,
        date: date,
        isEvent: isEvent,
      );
    } else if (status == 'notice') {
      return NoticeScreen(
        edit: edit,
        isNotice: isEvent,
      );
    } else if (status == 'holiday') {
      return HolidayScreen(
        edit: edit,
        isHoliday: isEvent,
      );
    } else {
      return Container();
    }
  }

  Future<PermissionCheckResponse?> checkPermission() async {
    Map result = await teacherRepository.checkPermission(context, "[event-write,notice-write,holiday-write]");

    print("checkPermission result in provider >>>${result.toString()}");

    if (!result['isError']) {
      PermissionCheckResponse response = result['value'];

      if (response != null) {
        _permissionCheckResponse = response;
      }

      if (response.rolePermissionList![0].status == "0") {
        isEvent = false;
      } else {
        isEvent = true;
      }
      if (response.rolePermissionList![1].status == "0") {
        isNotice = false;
      } else {
        isNotice = true;
      }
      if (response.rolePermissionList![2].status == "0") {
        isHoliday = false;
      } else {
        isHoliday = true;
      }
    } else {
      if (result['value'] == "Given token not valid for any token type") {
        await teacherRepository.refreshExpiredToken(context);
        Navigator.pushReplacement(context,
            CustomRoute(builder: (context) => LoginScreen(isLogin: false)));
      } else {
        ToastUtils.showToast(result['value'], fToast);
      }
    }
    setState(() {});
    return _permissionCheckResponse;
  }
}
