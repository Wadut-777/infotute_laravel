import 'dart:convert';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/schedule/widget/scheduleAlert.dart';
import 'package:infotute_app/Ui/teachers%20flow/schedule/widget/scheduleNotification.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../constant/service_constant.dart';
import '../../notification/notificationScreen.dart';
import '../homeScreen.dart';
import 'package:badges/badges.dart' as badge;

class ScheduleScreen extends StatefulWidget {
  ScheduleScreen({Key? key}) : super(key: key);

  // Students students;

  @override
  State<ScheduleScreen> createState() => _ScheduleScreenState();
}

class _ScheduleScreenState extends State<ScheduleScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;
  late FToast fToast;

  TeacherResponse? teacherResponse;

  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());

  @override
  void initState() {
    _tabController = TabController(length: 2, vsync: this);
    fToast = FToast();
    fToast.init(context);

    fetchTeacherInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          teacherResponse = response;
        });
      }
    });
    setState(() {});
    super.initState();
  }

  Future<TeacherResponse?> fetchTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  @override
  Widget build(BuildContext context) {
    // final  provider = context.watch<ClassScheduleProvider>();
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Colors.white),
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
      body: teacherResponse != null && teacherResponse.toString().isNotEmpty
          ? NestedScrollView(
              headerSliverBuilder:
                  (BuildContext context, bool innerBoxIsScrolled) {
                return <Widget>[
                  SliverAppBar(
                    expandedHeight: 130.0,
                    floating: false,
                    automaticallyImplyLeading: false,
                    pinned: false,
                    flexibleSpace: FlexibleSpaceBar(
                      centerTitle: true,
                      /*title: Text("Collapsing Toolbar",
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 16.0,
                      )),*/
                      background: Stack(
                        children: [
                          Image.asset(
                            ImageConstant.studentBg,
                            fit: BoxFit.cover,
                            height: 300,
                            width: double.infinity,
                          ),
                          Positioned(
                              child: Padding(
                                padding: const EdgeInsets.symmetric(horizontal: 10),
                                child: Container(
                                  height: 170,
                                  decoration: BoxDecoration(
                                    image: DecorationImage(
                                        image: AssetImage(ImageConstant.studentBg),
                                        fit: BoxFit.cover),
                                  ),
                                  padding: const EdgeInsets.symmetric(horizontal: 15),
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.end,
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Stack(
                                        fit: StackFit.loose,
                                        clipBehavior: Clip.none,
                                        alignment: Alignment.topLeft,
                                        children: [
                                          Card(
                                            elevation: 5,
                                            shadowColor: Colors.black54,
                                            shape: RoundedRectangleBorder(
                                              borderRadius: BorderRadius.circular(25),
                                            ),
                                            color: Colors.blue.shade400,
                                            //Theme.of(context).primaryColor,
                                            child: Padding(
                                              padding: const EdgeInsets.symmetric(
                                                  vertical: 15, horizontal: 15),
                                              child: Row(
                                                mainAxisAlignment: MainAxisAlignment.center,
                                                children: [
                                                  Container(
                                                    height: 80,
                                                    width: 80,
                                                    decoration: BoxDecoration(
                                                      borderRadius: BorderRadius.circular(40),
                                                      // color: Colors.grey,
                                                      border: Border.all(
                                                          color: Colors.white, width: 2),
                                                      image: teacherResponse!.teacher!
                                                          .details!.teacherPhoto
                                                          .toString()
                                                          .isNotEmpty &&
                                                          teacherResponse!
                                                              .teacher!
                                                              .details!
                                                              .teacherPhoto !=
                                                              null
                                                          ? DecorationImage(
                                                          image: NetworkImage(
                                                              teacherResponse!.teacher!
                                                                  .details!.teacherPhoto
                                                                  .toString()),
                                                          fit: BoxFit.cover,
                                                          alignment: Alignment.center)
                                                          : DecorationImage(
                                                          image: AssetImage(
                                                              ImageConstant.teacher),
                                                          fit: BoxFit.cover),
                                                    ),
                                                  ),
                                                  const SizedBox(
                                                    width: 8,
                                                  ),
                                                  Expanded(
                                                    child: Column(
                                                      crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                      children: [
                                                        AutoSizeText(
                                                          "${teacherResponse!.teacher!.details!.teacherFirstName.toString()} ${teacherResponse!.teacher!.details!.teacherLastName.toString()}",
                                                          style: const TextStyle(
                                                              fontSize: 18,
                                                              fontWeight: FontWeight.w500,
                                                              color: Colors.white),
                                                          maxLines: 1,
                                                          minFontSize: 16,
                                                        ),
                                                        const SizedBox(
                                                          height: 15,
                                                        ),
                                                        Row(
                                                          mainAxisAlignment:
                                                          MainAxisAlignment.spaceBetween,
                                                          children: [
                                                            Row(
                                                              mainAxisAlignment:
                                                              MainAxisAlignment.center,
                                                              children: [
                                                                const Text(
                                                                  "UId:",
                                                                  style: TextStyle(
                                                                      fontWeight:
                                                                      FontWeight.w400,
                                                                      fontSize: 12,
                                                                      color: Colors.black),
                                                                ),
                                                                const SizedBox(
                                                                  width: 3,
                                                                ),
                                                                Text(
                                                                  teacherResponse!
                                                                      .teacher!.unique_id
                                                                      .toString(),
                                                                  style: const TextStyle(
                                                                      fontSize: 14,
                                                                      fontWeight:
                                                                      FontWeight.w400,
                                                                      color: Colors.white),
                                                                ),
                                                              ],
                                                            ),
                                                            /*  const SizedBox(
                                          width: 8,
                                        ),*/
                                                            Row(
                                                              mainAxisAlignment:
                                                              MainAxisAlignment
                                                                  .spaceBetween,
                                                              children: [
                                                                Image.asset(
                                                                  ImageConstant.phone,
                                                                  height: 20,
                                                                ),
                                                                const SizedBox(
                                                                  width: 3,
                                                                ),
                                                                Text(
                                                                  teacherResponse!.teacher!
                                                                      .details!.teacherPhone
                                                                      .toString(),
                                                                  style: const TextStyle(
                                                                      fontWeight:
                                                                      FontWeight.w400,
                                                                      fontSize: 14,
                                                                      color: Colors.white),
                                                                ),
                                                              ],
                                                            ),
                                                          ],
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),

                                    ],
                                  ),
                                ),
                              )),
                        ],
                      ),
                    ),
                  ),
                  SliverPersistentHeader(
                    delegate: SliverHeaderDelegate(
                      minHeight: 50,
                      maxHeight: 50,
                      child: Stack(
                        children: [
                          Image.asset(
                            ImageConstant.studentBg,
                            fit: BoxFit.cover,
                            // height: 300,
                            width: double.infinity,
                          ),
                          Positioned(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                TextButton(
                                  style: TextButton.styleFrom(padding: EdgeInsets.zero),
                                  onPressed: () async {
                                    // context.read<ClassScheduleProvider>().changeDate(context);
                                    DateTime? pickDate = await showDatePicker(
                                        context: context,
                                        initialDate: DateTime.now(),
                                        firstDate: DateTime(1995),
                                        lastDate: DateTime(2100),
                                        builder: (BuildContext context, Widget? child) {
                                          return Theme(
                                            data: ThemeData.dark().copyWith(
                                              colorScheme: const ColorScheme.dark(
                                                primary: Color(0xff0086C8),
                                                onPrimary: Colors.white,
                                                surface: Colors.white,
                                                onSurface: Colors.black,
                                              ),
                                              dialogBackgroundColor: Colors.white,
                                            ),
                                            child: child!,
                                          );
                                        });
                                    if (pickDate != null) {
                                      setState(() {
                                        finalDate =
                                            DateFormat("yyyy-MM-dd").format(pickDate);
                                      });
                                    }
                                  },
                                  child: Row(
                                    children: [
                                      Text(
                                        finalDate,
                                        style: const TextStyle(
                                            color: Colors.white, fontSize: 16),
                                      ),
                                      const SizedBox(
                                        width: 3,
                                      ),
                                      const Icon(
                                        Icons.calendar_today_outlined,
                                        color: Colors.white,
                                        size: 20,
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    pinned: true,
                  ),
                ];
                  },
              body: Column(
                children: [

                  FutureBuilder(
                      future: context
                          .read<ClassScheduleProvider>()
                          .getTaskSchedule(
                              finalDate.toString(), context, fToast),
                      builder: (context, snapshot) {
                        if (snapshot.connectionState ==
                            ConnectionState.waiting) {
                          // display a loader while data is being fetched
                          return Center(
                            child: CustomLoader(),
                          );
                        } else if (snapshot.hasError) {
                          // handle error
                          print("Error: ${snapshot.error}");
                          return Center(
                            child: Text(''),
                          );
                        } else {
                          final teacherData = snapshot.data!.todayClasses;

                          return Expanded(
                            child: Column(
                              children: [
                                const SizedBox(
                                  height: 15,
                                ),
                                teacherData != null && teacherData.isNotEmpty
                                    ? SizedBox(
                                        height: 160,
                                        child: ListView.separated(
                                          padding: EdgeInsets.symmetric(
                                              horizontal: 10),
                                          shrinkWrap: true,
                                          scrollDirection: Axis.horizontal,
                                          itemCount: teacherData.length,
                                          itemBuilder: (context, index) {
                                            return Container(
                                              width: 160,
                                              height: 150,
                                              decoration: BoxDecoration(
                                                color: ColorConstant.cardbg,
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                              ),
                                              child: Padding(
                                                padding:
                                                    const EdgeInsets.all(8.0),
                                                child: Column(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    Row(
                                                      children: [
                                                        Container(
                                                          height: 20,
                                                          width: 2,
                                                          color: Colors.yellow,
                                                        ),
                                                        SizedBox(
                                                          width: 20,
                                                        ),
                                                        Text(
                                                          teacherData[index]
                                                              .periodName
                                                              .toString(),
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w400,
                                                              fontSize: 16,
                                                              color: Colors
                                                                  .black54),
                                                        ),
                                                      ],
                                                    ),
                                                    SizedBox(
                                                      height: 5,
                                                    ),
                                                    Text(
                                                      teacherData[index]
                                                          .name
                                                          .toString(),
                                                      style: TextStyle(
                                                          fontSize: 15,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.black),
                                                      textAlign:
                                                          TextAlign.center,
                                                    ),
                                                    SizedBox(
                                                      height: 8,
                                                    ),
                                                    Spacer(),
                                                    Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Row(
                                                          children: [
                                                            Text(
                                                              "Class: ",
                                                              style: TextStyle(
                                                                  fontSize: 10,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                              textAlign:
                                                                  TextAlign
                                                                      .center,
                                                              softWrap: true,
                                                              maxLines: 1,
                                                              overflow:
                                                                  TextOverflow
                                                                      .ellipsis,
                                                            ),
                                                            Text(
                                                              teacherData[index]
                                                                  .todayClass
                                                                  .toString(),
                                                              style: TextStyle(
                                                                  fontSize: 10,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                              textAlign:
                                                                  TextAlign
                                                                      .center,
                                                              softWrap: true,
                                                              maxLines: 1,
                                                              overflow:
                                                                  TextOverflow
                                                                      .ellipsis,
                                                            ),
                                                          ],
                                                        ),
                                                        Row(
                                                          children: [
                                                            Text(
                                                              "Section: ",
                                                              style: TextStyle(
                                                                  fontSize: 10,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                              textAlign:
                                                                  TextAlign
                                                                      .center,
                                                              softWrap: true,
                                                              maxLines: 1,
                                                              overflow:
                                                                  TextOverflow
                                                                      .ellipsis,
                                                            ),
                                                            Text(
                                                              teacherData[index]
                                                                  .sectionCode
                                                                  .toString(),
                                                              style: TextStyle(
                                                                  fontSize: 10,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                              textAlign:
                                                                  TextAlign
                                                                      .center,
                                                              softWrap: true,
                                                              maxLines: 1,
                                                              overflow:
                                                                  TextOverflow
                                                                      .ellipsis,
                                                            ),
                                                          ],
                                                        ),
                                                      ],
                                                    ),
                                                    SizedBox(
                                                      height: 10,
                                                    ),
                                                    MySeparator(),
                                                    SizedBox(
                                                      height: 10,
                                                    ),
                                                    Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Row(
                                                          children: [
                                                            Icon(
                                                              Icons
                                                                  .watch_later_outlined,
                                                              color:
                                                                  Colors.green,
                                                              size: 18,
                                                            ),
                                                            Text(
                                                              FormatedDate.getTime(
                                                                  teacherData[
                                                                          index]
                                                                      .startTime
                                                                      .toString()),
                                                              style: TextStyle(
                                                                  color: Colors
                                                                      .green,
                                                                  fontSize: 12),
                                                            )
                                                          ],
                                                        ),
                                                        Row(
                                                          children: [
                                                            Icon(
                                                              Icons
                                                                  .watch_later_outlined,
                                                              color: Colors.red,
                                                              size: 18,
                                                            ),
                                                            Text(
                                                              FormatedDate.getTime(
                                                                  teacherData[
                                                                          index]
                                                                      .endTime
                                                                      .toString()),
                                                              style: TextStyle(
                                                                  color: Colors
                                                                      .red,
                                                                  fontSize: 12),
                                                            )
                                                          ],
                                                        ),
                                                        SizedBox(
                                                          height: 8,
                                                        ),
                                                      ],
                                                    ),
                                                    SizedBox(
                                                      height: 5,
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            );
                                          },
                                          separatorBuilder:
                                              (BuildContext context,
                                                  int index) {
                                            return Row(
                                              children: [
                                                SizedBox(
                                                  width: 12,
                                                ),
                                                Container(
                                                  width: 1,
                                                  height: 160,
                                                  color: Colors.black54,
                                                ),
                                                SizedBox(
                                                  width: 12,
                                                ),
                                              ],
                                            );
                                          },
                                        ),
                                      )
                                    : Column(
                                        children: [
                                          const SizedBox(
                                            height: 5,
                                          ),
                                          Text(
                                            "No Classes Available Due to ${snapshot.data!.holiday.toString()}",
                                            style: const TextStyle(
                                                fontSize: 18,
                                                color: Colors.black),
                                            textAlign: TextAlign.center,
                                          ),
                                          const SizedBox(
                                            height: 5,
                                          ),
                                        ],
                                      ),
                                const SizedBox(
                                  height: 15,
                                ),
                                Container(
                                  decoration: const BoxDecoration(
                                      color: Color(0xffC5E0EB),
                                      border: Border.symmetric(
                                          horizontal:
                                              BorderSide(color: Colors.black))),
                                  child: TabBar(
                                    controller: _tabController,
                                    indicatorSize: TabBarIndicatorSize.tab,
                                    indicator: BoxDecoration(
                                        color: Theme.of(context).primaryColor),
                                    tabs: const [
                                      Tab(
                                        child: Text(
                                          "Notification",
                                          style: TextStyle(color: Colors.black),
                                        ),
                                      ),
                                      Tab(
                                        child: Text(
                                          "Alert",
                                          style: TextStyle(color: Colors.black),
                                        ),
                                      )
                                    ],
                                  ),
                                ),
                                Expanded(
                                  child: TabBarView(
                                    controller: _tabController,
                                    children: const [
                                      ScheduleNotification(),
                                      ScheduleAlert(),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          );
                        }
                      }),
                ],
              ),
            )
          : Center(child: CustomLoader()),
    );
  }
}
