// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/event/eventScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/holidays/holidayScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/notice/noticeScreen.dart';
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

import '../../../../constant/color/colorConstant.dart';

class StaffCalendarScreen extends StatefulWidget {
  const StaffCalendarScreen({Key? key}) : super(key: key);

  @override
  State<StaffCalendarScreen> createState() => _StaffCalendarScreenState();
}

class _StaffCalendarScreenState extends State<StaffCalendarScreen> {
  bool event = true;
  bool notice = false;
  bool holiday = false;
  bool edit = false;
  String finalDate = DateFormat("MM/yyyy").format(DateTime.now());
  DateTime? _selectedDate;
  late FToast fToast;
  int expandedIndex = -1;
  String status = 'event';

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    if (event) {
      context
          .read<StudentCalendarProvider>()
          .getCalendarEvents(finalDate, fToast, context);
    }
    super.initState();
  }

  // @override
  // void didChangeDependencies() {
  //   // log('StaffCalendarScreen didChangeDependencies');
  //   // log('refresh $refresh');
  //
  //   // if (refresh == true) {
  //   context
  //       .read<StudentCalendarProvider>()
  //       .getCalendarEvents(finalDate, fToast, context);
  //   context
  //       .read<StudentCalendarProvider>()
  //       .getCalendarNotices(finalDate, fToast, context);
  //   context
  //       .read<StudentCalendarProvider>()
  //       .getCalendarHolidays(finalDate, fToast, context);
  //   // refresh = false;
  //   // } else {}
  //
  //   super.didChangeDependencies();
  // }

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
                          InkWell(
                            onTap: () async {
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
                                const SizedBox(width: 5),
                                const Icon(
                                  Icons.calendar_today_outlined,
                                  size: 25,
                                  color: Colors.white,
                                ),
                              ],
                            ),
                          ),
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
                                  activeColor: const Color(0xff03D5BE),
                                  // inactiveThumbColor: Colors.grey,
                                  inactiveTrackColor: Colors.grey,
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
      return StaffCalendarEventScreen(
        edit: edit,
        date: date,
      );
    } else if (status == 'notice') {
      return StaffCalendarNoticeScreen(
        edit: edit,
      );
    } else if (status == 'holiday') {
      return StaffCalendarHolidayScreen(
        edit: edit,
      );
    } else {
      return Container();
    }
  }
}
