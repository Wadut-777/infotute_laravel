// ignore_for_file: prefer_const_constructors

import 'package:auto_size_text/auto_size_text.dart';
import 'package:carousel_slider/carousel_slider.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/parent/home/VerifyDetailScreen.dart';
import 'package:infotute_app/Ui/parent/studentProfile/homeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/dashboard.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';

import '../../../constant/service_constant.dart';
import '../../../models/MultiUserResponse.dart';
import '../../../provider/teacher/teacherProvider.dart';
import '../../StaffFlow/Staff Dashboard/staffDashboard2.dart';
import '../../StaffFlow/staffAdminDashboard.dart';
import '../../drawer/myDrawer.dart';
import '../../notification/notificationScreen.dart';
import '../../studentFlow/studentDashboard.dart';
import '../parentDashboard.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  FToast fToast = FToast();
  final GlobalKey<ScaffoldState> _key = GlobalKey();
  List<MultiUserResponse>? listMultiUserResponse = [];
  String userType = "";
  bool isSwitch = false;
  bool isAdmin = false;
  bool isMulti = false;
  ParentResponse? parentResponse;
  int currentIndex = 0;
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchParentInfo();
    getUserToken();
    super.initState();
  }

  getUserToken() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    setState(() {
      ServiceConstant.fcmTokenValue =
          prefs.getString(ServiceConstant.fcmToken) ?? "No fcmToken";
    });
    print("GLOBAL FCM HomeScreen TOKEN ${ServiceConstant.fcmTokenValue}");
  }

  void fetchParentInfo() async {
    context
        .read<ParentDashboardProvider>()
        .getParentInfo(fToast, context)
        .then((value) {
      parentResponse = value!;
      // TODO : enable after api changes
      //   showPopup();
    });
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    setState(() {
      userType = sharedPreferences.getString(ServiceConstant.userType)!;
      if(sharedPreferences.getBool(ServiceConstant.admin) != null) {
        isAdmin = sharedPreferences.getBool(ServiceConstant.admin)!;
      }
      if(sharedPreferences.getBool(ServiceConstant.multi) != null) {
        isMulti = sharedPreferences.getBool(ServiceConstant.multi)!;
      }
    });

    if(!isMulti) {
      // get multi user api call
      await context
          .read<TeacherProvider>()
          .getMultiUser(fToast, context)
          .then((value) {
        listMultiUserResponse = value;
        if (value!.length > 1) {
          setState(() {
            isSwitch = true;
          });
        }
      });
    }

    setState(() {});
  }

  @override
  void didChangeDependencies() {
    print('Parents Home Screen didChangeDependencies');
    // context.read<ParentDashboardProvider>().getParentInfo(fToast, context);
    // OK
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<ParentDashboardProvider>();
    return parentResponse != null ? Scaffold(
      key: _key,
      drawer: MyDrawer(
        name:  parentResponse!.parents!.father_name.toString(),
        email:  parentResponse!.parents!.email.toString(),
        photo:  parentResponse!.parents!.photo.toString(),
        mName:  parentResponse!.parents!.mother_name.toString(),
        mPhoto:
         parentResponse!.parents!.motherPhoto.toString(),
        user: 'parent',
      ),
      body: Column(
        children: [
          Stack(
            fit: StackFit.loose,
            clipBehavior: Clip.none,
            alignment: Alignment.topCenter,
            children: [
              Container(
                color: Theme.of(context).primaryColor,
                child: Image.asset(
                  ImageConstant.studentBg,
                  fit: BoxFit.cover,
                  height: 280,
                  width: double.infinity,
                ),
              ),
              Positioned(
                top: 0,
                left: 0,
                right: 0,
                child: Padding(
                  padding:
                  EdgeInsets.fromLTRB(10, statusBarHeight, 15, 10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.center,
                    children: [
                      Row(
                        children: [
                          IconButton(
                            onPressed: () {
                              _key.currentState!.openDrawer();
                            },
                            icon: Image.asset(
                              ImageConstant.drawer,
                              height: 30,
                              color: Colors.white,
                            ),
                          ),
                          const Spacer(),
                          IconButton(
                            onPressed: () {
                              Navigator.push(
                                  context,
                                  CustomRoute(
                                      builder: (context) =>
                                          NotificationScreen(
                                            isShow: true,
                                          )));
                            },
                            icon: parentResponse!.parents!
                                .pushNotificationCount !=
                                null &&
                                parentResponse!.parents!
                                    .pushNotificationCount !=
                                    "0"
                                ? badge.Badge(
                              // Use the value of push_notification_count from the parentResponse to set the badge count
                              badgeContent: Text(
                                parentResponse!.parents!
                                    .pushNotificationCount ?? '',
                                style: TextStyle(
                                    color: Colors.white,
                                    fontSize: 10,
                                    fontWeight: FontWeight.w500),
                              ),
                              badgeStyle: badge.BadgeStyle(
                                shape: badge.BadgeShape.circle,
                                badgeColor: Colors.red,
                                // padding: const EdgeInsets.all(5),
                                borderRadius:
                                BorderRadius.circular(4),
                                elevation: 0,
                              ),
                              position:
                              badge.BadgePosition.topEnd(
                                  top: -8, end: -8),
                              child: Icon(
                                Icons.notifications_none_outlined,
                                color: Colors.white,
                                size: 30,
                              ),
                            )
                                : Icon(
                              Icons.notifications_none_outlined,
                              color: Colors.white,
                              size: 30,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 15),
                      Stack(
                        clipBehavior: Clip.none,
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
                              padding: const EdgeInsets.fromLTRB(
                                  80, 20, 0, 20),
                              child: Row(
                                crossAxisAlignment:
                                CrossAxisAlignment.center,
                                // mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  const SizedBox(width: 20),
                                  Column(
                                    crossAxisAlignment:
                                    CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                         parentResponse!
                                            .parents!.father_name
                                            .toString(),
                                        style: const TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.w600,
                                            color: Colors.white),
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Row(
                                        children: [
                                          Image.asset(
                                            ImageConstant.phone,
                                            fit: BoxFit.cover,
                                            height: 15,
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          AutoSizeText(
                                             parentResponse!
                                                .parents!.mobile
                                                .toString(),
                                            style: const TextStyle(
                                                fontSize: 12,
                                                fontWeight:
                                                FontWeight.w600,
                                                color: Colors.white),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Row(
                                        children: [
                                          Image.asset(
                                            ImageConstant.mail,
                                            height: 15,
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          AutoSizeText(
                                             parentResponse!
                                                .parents!.email
                                                .toString(),
                                            style: const TextStyle(
                                                fontSize: 12,
                                                fontWeight:
                                                FontWeight.w600,
                                                color: Colors.white),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 5,
                                      ),
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ),
                          if (isSwitch)
                            Positioned(
                              left: 300,
                              child: Padding(
                                padding: EdgeInsets.only(right: 20),
                                child: InkWell(
                                  onTap: () async {
                                    SharedPreferences
                                    sharedPreferences =
                                    await SharedPreferences
                                        .getInstance();
                                    String user = "";
                                    for (var type
                                    in listMultiUserResponse!) {
                                      if (type.user_type != userType) {
                                        user = type.user_type!;
                                        sharedPreferences.setString(
                                            ServiceConstant
                                                .refreshToken,
                                            type.refresh_token!);
                                        sharedPreferences.setString(
                                            ServiceConstant.token,
                                            type.access_token!);
                                        sharedPreferences.setString(
                                            ServiceConstant.userType,
                                            type.user_type!);
                                      }
                                    }
                                    if (user == "student") {
                                      Navigator.pushReplacement(
                                          context,
                                          CustomRoute(
                                              builder: (context) =>
                                                  StudentDashboard(
                                                    accessToken:
                                                    listMultiUserResponse![
                                                    0]
                                                        .access_token
                                                        .toString(),
                                                  )));
                                    } else if (user == "parent") {
                                      Navigator.pushReplacement(
                                          context,
                                          CustomRoute(
                                              builder: (context) =>
                                                  ParentDashboard()));
                                    } else if (user == "teacher") {
                                      Navigator.pushReplacement(
                                          context,
                                          CustomRoute(
                                              builder: (context) =>
                                                  TeacherDashboard()));
                                    } else if (user == "staff") {
                                      if (isAdmin == false) {
                                        Navigator.pushReplacement(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffDashboard()));
                                      } else {
                                        Navigator.pushReplacement(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffDashboard2()));
                                      }
                                    }
                                  },
                                  child: Column(
                                    children: [
                                      Image.asset(
                                        ImageConstant.switch_acc_icon,
                                        height: 40,
                                        width: 40,
                                      ),
                                      Text(
                                        "Switch",
                                        style: TextStyle(
                                            color: Colors.white),
                                      )
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          Positioned(
                            top: -5,
                            left: 10,
                            child: Column(
                              children: [
                                Container(
                                  height: 70,
                                  width: 70,
                                  decoration: BoxDecoration(
                                    borderRadius:
                                    BorderRadius.circular(35),
                                    border: Border.all(
                                        color: Colors.white, width: 2),
                                    image: DecorationImage(
                                        image: NetworkImage(
                                            parentResponse!
                                            .parents!
                                            .photo
                                            .toString()),
                                        fit: BoxFit.cover,
                                        alignment: Alignment.center),
                                  ),
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                Chip(
                                  label: Text(
                                     parentResponse!.parents!
                                        .unique_id
                                        .toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w400,
                                        fontSize: 16,
                                        color: Colors.white),
                                  ),
                                  backgroundColor:
                                  Theme.of(context).primaryColor,
                                ),
                              ],
                            ),
                          )
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      const Text(
                        "My Kids",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w600,
                            color: Colors.white),
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      //  parentResponse!.students!.length > 1 ?
                    ],
                  ),
                ),
              ),
            ],
          ),
          Expanded(
            child: SingleChildScrollView(
              padding: EdgeInsets.zero,
              child: Column(
                children: [
                  const SizedBox(
                    height: 10,
                  ),
                  SizedBox(
                    width: 300,
                    child: CarouselSlider.builder(
                      itemCount:
                       parentResponse!.students!.length,
                      itemBuilder: (BuildContext context, int index,
                          int realIndex) {
                        var studentDetail =
                            parentResponse!.students![index].details;
                        return Column(
                          children: [
                            InkWell(
                              onTap: () async {
                                SharedPreferences sharedPreferences =
                                await SharedPreferences
                                    .getInstance();
                                sharedPreferences.setString(
                                    ServiceConstant.studentUniqueId,

                                        parentResponse!
                                        .students![
                                     currentIndex]
                                        .unique_id
                                        .toString());
                                Navigator.push(
                                    context,
                                    CustomRoute(
                                        builder: (context) =>
                                            StudentHomeScreen(
                                              index: index,
                                            )));
                              },
                              child: Container(
                                height: 150,
                                width: 150,
                                decoration: BoxDecoration(
                                  borderRadius:
                                  BorderRadius.circular(15),
                                  color: ColorConstant.btnColor,
                                ),
                                child: studentDetail!.student_photo !=
                                    null &&
                                    studentDetail.student_photo
                                        .toString()
                                        .isNotEmpty
                                    ? Image.network(
                                  studentDetail.student_photo
                                      .toString(),
                                  fit: BoxFit.cover,
                                  height: 150,
                                )
                                    : Image.asset(
                                  ImageConstant.student,
                                  fit: BoxFit.cover,
                                  height: 150,
                                ),
                              ),
                            ),
                            const SizedBox(
                              height: 5,
                            ),
                            Text(
                              studentDetail.student_first_name
                                  .toString(),
                              style: const TextStyle(
                                  fontWeight: FontWeight.w600,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                          ],
                        );
                      },
                      options: CarouselOptions(
                        autoPlay: false,
                        enlargeCenterPage: true,
                        height: 230,
                        viewportFraction: 0.6,
                        aspectRatio: 2.0,
                        // initialPage: 1,
                        reverse: true,
                        onPageChanged: (index, reason) {
                          setState(() {
                            currentIndex = index;
                          });
                        },
                        enableInfiniteScroll: parentResponse!.students!.length >
                            1,
                      ),
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 15),
                    child: InkWell(
                      onTap: () async {
                        SharedPreferences sharedPreferences =
                        await SharedPreferences.getInstance();
                        sharedPreferences.setString(
                            ServiceConstant.studentUniqueId,

                                parentResponse!
                                .students![ currentIndex]
                                .unique_id
                                .toString());
                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) => StudentHomeScreen(
                                  index:  currentIndex,
                                )));
                      },
                      child: Material(
                        elevation: 3,
                        borderRadius: BorderRadius.circular(15),
                        child: Container(
                          // height: 230,
                          width: double.infinity,
                          decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(15),
                              color: const Color(0xffD5F1F7)),
                          padding: const EdgeInsets.symmetric(
                              vertical: 15, horizontal: 10),
                          child: Column(
                            crossAxisAlignment:
                            CrossAxisAlignment.start,
                            mainAxisAlignment:
                            MainAxisAlignment.spaceEvenly,
                            children: [
                              Row(
                                mainAxisAlignment:
                                MainAxisAlignment.spaceBetween,
                                crossAxisAlignment:
                                CrossAxisAlignment.center,
                                children: [
                                  const SizedBox(
                                    width: 20,
                                  ),
                                  Column(
                                    children: [
                                      Image.asset(
                                        ImageConstant.qrCode,
                                        fit: BoxFit.cover,
                                        height: 70,
                                      ),
                                      const SizedBox(height: 8),
                                      Row(
                                        children: [
                                          Text(
                                            "Adm. No. : ",
                                            style: const TextStyle(
                                                fontWeight:
                                                FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.grey),
                                          ),
                                          Text(

                                                parentResponse!
                                                .students![currentIndex]
                                                .details!
                                                .admission_No
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight:
                                                FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(height: 8),
                                    ],
                                  ),
                                  Container(
                                    width: 1,
                                    height: 90,
                                    color: Colors.grey,
                                  ),
                                  Column(
                                    children: [
                                      Text(
                                        "Unique ID : ${ parentResponse!.students![ currentIndex].unique_id.toString()}",
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 16,
                                            color: Colors.grey),
                                      ),
                                      Image.asset(
                                        ImageConstant.barcode,
                                        fit: BoxFit.cover,
                                        height: 50,
                                      ),
                                      Text(
                                        "Roll No : ${ parentResponse!.students![ currentIndex].details!.roll_No.toString()}",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 16,
                                            color: Colors.grey),
                                      )
                                    ],
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 8,
                              ),
                              Row(
                                crossAxisAlignment:
                                CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    "${ parentResponse!.students![ currentIndex].details!.student_first_name.toString()} ${ parentResponse!.students![ currentIndex].details!.middle_Name.toString()} ${ parentResponse!.students![ currentIndex].details!.student_last_name.toString()}",
                                    style: const TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w700,
                                        color: Colors.black54),
                                  ),
                                  Text(

                                        parentResponse!
                                        .students![currentIndex]
                                        .details!
                                        .student_bloodgroup
                                        .toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w400,
                                        fontSize: 12,
                                        color: Colors.red),
                                  )
                                ],
                              ),
                              const SizedBox(
                                height: 8,
                              ),
                              Row(
                                mainAxisAlignment:
                                MainAxisAlignment.spaceBetween,
                                children: [
                                  Expanded(
                                    flex: 2,
                                    child: Column(
                                      children: [
                                        Row(
                                          crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                          children: [
                                            const Text(
                                              "Class : ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                            Expanded(
                                              child: Text(

                                                    parentResponse!
                                                    .students![currentIndex]
                                                    .class_details!
                                                    .name
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    fontWeight:
                                                    FontWeight.w500,
                                                    color: Colors.grey),
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 8,
                                        ),
                                        Row(
                                          crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                          children: [
                                            const Text(
                                              "DOB : ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                            Text(
                                              // DateFormat("dd MMM,yyyy").format(
                                              // DateTime.parse(

                                                parentResponse!
                                                  .students![currentIndex]
                                                  .details!
                                                  .student_dob_format
                                                  .toString(),
                                              // )),
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(height: 15),
                                        Row(
                                          crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                          children: [
                                            // const Text(
                                            //   "Father :",
                                            //   style: TextStyle(
                                            //       fontSize: 16,
                                            //       fontWeight:
                                            //           FontWeight.w500,
                                            //       color: Colors.grey),
                                            // ),
                                            Image.asset(
                                                ImageConstant.father,
                                                scale: 4),
                                            Expanded(
                                              child: Column(
                                                crossAxisAlignment:
                                                CrossAxisAlignment
                                                    .start,
                                                children: [
                                                  Text(parentResponse!
                                                        .parents!
                                                        .father_name
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                        FontWeight
                                                            .w500,
                                                        color: Colors
                                                            .grey),
                                                  ),
                                                  AutoSizeText(parentResponse!
                                                        .parents!
                                                        .mobile
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                        FontWeight
                                                            .w500,
                                                        color: Colors
                                                            .grey),
                                                    maxLines: 1,
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 8,
                                        ),
                                        /*Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    // const Text(
                                                    //   "F.Phone:",
                                                    //   style: TextStyle(
                                                    //       fontSize: 16,
                                                    //       fontWeight:
                                                    //           FontWeight.w500,
                                                    //       color: Colors.grey),
                                                    // ),
                                                    AutoSizeText(
                                                       parentResponse!
                                                          .parents!.mobile
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 14,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                      maxLines: 1,
                                                    ),
                                                  ],
                                                ),*/
                                      ],
                                    ),
                                  ),
                                  Expanded(
                                    flex: 2,
                                    child: Column(
                                      children: [
                                        Row(
                                          crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                          children: [
                                            const Text(
                                              "Section : ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                            Text(parentResponse!
                                                  .students![currentIndex]
                                                  .section_details!
                                                  .name
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 8,
                                        ),
                                        Row(
                                          crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                          children: [
                                            const Text(
                                              "Gender : ",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                            Text(parentResponse!
                                                  .students![currentIndex]
                                                  .details!
                                                  .student_gender
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(height: 15),
                                        Row(
                                          crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                          children: [
                                            // const Text(
                                            //   "Mother :",
                                            //   style: TextStyle(
                                            //       fontWeight:
                                            //           FontWeight.w500,
                                            //       color: Colors.grey),
                                            // ),
                                            Expanded(
                                              child: Column(
                                                crossAxisAlignment:
                                                CrossAxisAlignment
                                                    .start,
                                                children: [
                                                  Text(

                                                        parentResponse!
                                                        .parents!
                                                        .mother_name
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                        FontWeight
                                                            .w500,
                                                        color: Colors
                                                            .grey),
                                                  ),
                                                  Text(parentResponse!
                                                        .students![currentIndex]
                                                        .details!
                                                        .mother_Mobile_No
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                        FontWeight
                                                            .w500,
                                                        color: Colors
                                                            .grey),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Image.asset(
                                              ImageConstant.mother,
                                              scale: 15,
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 8,
                                        ),
                                        /*Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    // const Text(
                                                    //   "M.Phone:",
                                                    //   style: TextStyle(
                                                    //       fontSize: 16,
                                                    //       fontWeight:
                                                    //           FontWeight.w500,
                                                    //       color: Colors.grey),
                                                    // ),
                                                    Text(

                                                          .parentResponse!
                                                          .students![
                                                              .currentIndex]
                                                          .details!
                                                          .mother_Mobile_No
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 14,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                  ],
                                                ),*/
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 8,
                              ),
                              Row(
                                crossAxisAlignment:
                                CrossAxisAlignment.start,
                                children: [
                                  const Text(
                                    "Address :",
                                    style: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.grey),
                                  ),
                                  Expanded(
                                    child: Text(

                                          parentResponse!
                                          .students![
                                       currentIndex]
                                          .details!
                                          .address
                                          .toString(),
                                      style: const TextStyle(
                                          fontSize: 14,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.grey),
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    ) : CustomLoader();
    /*return FutureBuilder<ParentResponse?>(
        future: context
            .read<ParentDashboard >()
            .getParentInfo(fToast, context),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            // display a loader while data is being fetched
            return Center(child: CustomLoader());
          } else if (snapshot.hasError) {
            print("Error: ${snapshot.error}");
            return Center(
              child: Text(''),
            );
          } else if(snapshot.hasData){
            final provider = context.watch<ParentDashboardProvider>();
            final parentResponse = snapshot.data!;

            return Scaffold(
              key: _key,
              drawer: MyDrawer(
                name:  parentResponse!.parents!.father_name.toString(),
                email:  parentResponse!.parents!.email.toString(),
                photo:  parentResponse!.parents!.photo.toString(),
                mName:  parentResponse!.parents!.mother_name.toString(),
                mPhoto:
                     parentResponse!.parents!.motherPhoto.toString(),
                user: 'parent',
              ),
              body: Column(
                children: [
                  Stack(
                    fit: StackFit.loose,
                    clipBehavior: Clip.none,
                    alignment: Alignment.topCenter,
                    children: [
                      Container(
                        color: Theme.of(context).primaryColor,
                        child: Image.asset(
                          ImageConstant.studentBg,
                          fit: BoxFit.cover,
                          height: 280,
                          width: double.infinity,
                        ),
                      ),
                      Positioned(
                        top: 0,
                        left: 0,
                        right: 0,
                        child: Padding(
                          padding:
                              EdgeInsets.fromLTRB(10, statusBarHeight, 15, 10),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              Row(
                                children: [
                                  IconButton(
                                    onPressed: () {
                                      _key.currentState!.openDrawer();
                                    },
                                    icon: Image.asset(
                                      ImageConstant.drawer,
                                      height: 30,
                                      color: Colors.white,
                                    ),
                                  ),
                                  const Spacer(),
                                  IconButton(
                                    onPressed: () {
                                      Navigator.push(
                                          context,
                                          CustomRoute(
                                              builder: (context) =>
                                                  NotificationScreen(
                                                    isShow: true,
                                                  )));
                                    },
                                    icon: parentResponse.parents!
                                                    .pushNotificationCount !=
                                                null &&
                                            parentResponse.parents!
                                                    .pushNotificationCount !=
                                                "0"
                                        ? badge.Badge(
                                            // Use the value of push_notification_count from the parentResponse to set the badge count
                                            badgeContent: Text(
                                              parentResponse.parents!
                                                      .pushNotificationCount ?? '',
                                              style: TextStyle(
                                                  color: Colors.white,
                                                  fontSize: 10,
                                                  fontWeight: FontWeight.w500),
                                            ),
                                            badgeStyle: badge.BadgeStyle(
                                              shape: badge.BadgeShape.circle,
                                              badgeColor: Colors.red,
                                              // padding: const EdgeInsets.all(5),
                                              borderRadius:
                                                  BorderRadius.circular(4),
                                              elevation: 0,
                                            ),
                                            position:
                                                badge.BadgePosition.topEnd(
                                                    top: -8, end: -8),
                                            child: Icon(
                                              Icons.notifications_none_outlined,
                                              color: Colors.white,
                                              size: 30,
                                            ),
                                          )
                                        : Icon(
                                            Icons.notifications_none_outlined,
                                            color: Colors.white,
                                            size: 30,
                                          ),
                                  ),
                                ],
                              ),
                              const SizedBox(height: 15),
                              Stack(
                                clipBehavior: Clip.none,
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
                                      padding: const EdgeInsets.fromLTRB(
                                          80, 20, 0, 20),
                                      child: Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.center,
                                        // mainAxisAlignment: MainAxisAlignment.center,
                                        children: [
                                          const SizedBox(width: 20),
                                          Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                 parentResponse!
                                                    .parents!.father_name
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 18,
                                                    fontWeight: FontWeight.w600,
                                                    color: Colors.white),
                                              ),
                                              const SizedBox(
                                                height: 8,
                                              ),
                                              Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.phone,
                                                    fit: BoxFit.cover,
                                                    height: 15,
                                                  ),
                                                  const SizedBox(
                                                    width: 5,
                                                  ),
                                                  AutoSizeText(
                                                     parentResponse!
                                                        .parents!.mobile
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 12,
                                                        fontWeight:
                                                            FontWeight.w600,
                                                        color: Colors.white),
                                                  ),
                                                ],
                                              ),
                                              const SizedBox(
                                                height: 10,
                                              ),
                                              Row(
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.mail,
                                                    height: 15,
                                                  ),
                                                  const SizedBox(
                                                    width: 5,
                                                  ),
                                                  AutoSizeText(
                                                     parentResponse!
                                                        .parents!.email
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontSize: 12,
                                                        fontWeight:
                                                            FontWeight.w600,
                                                        color: Colors.white),
                                                  ),
                                                ],
                                              ),
                                              const SizedBox(
                                                height: 5,
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                    ),
                                  ),
                                  if (isSwitch)
                                    Positioned(
                                      left: 300,
                                      child: Padding(
                                        padding: EdgeInsets.only(right: 20),
                                        child: InkWell(
                                          onTap: () async {
                                            SharedPreferences
                                                sharedPreferences =
                                                await SharedPreferences
                                                    .getInstance();
                                            String user = "";
                                            for (var type
                                                in listMultiUserResponse!) {
                                              if (type.user_type != userType) {
                                                user = type.user_type!;
                                                sharedPreferences.setString(
                                                    ServiceConstant
                                                        .refreshToken,
                                                    type.refresh_token!);
                                                sharedPreferences.setString(
                                                    ServiceConstant.token,
                                                    type.access_token!);
                                                sharedPreferences.setString(
                                                    ServiceConstant.userType,
                                                    type.user_type!);
                                              }
                                            }
                                            if (user == "student") {
                                              Navigator.pushReplacement(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StudentDashboard(
                                                            accessToken:
                                                                listMultiUserResponse![
                                                                        0]
                                                                    .access_token
                                                                    .toString(),
                                                          )));
                                            } else if (user == "parent") {
                                              Navigator.pushReplacement(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          ParentDashboard()));
                                            } else if (user == "teacher") {
                                              Navigator.pushReplacement(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          TeacherDashboard()));
                                            } else if (user == "staff") {
                                              if (isAdmin == false) {
                                                Navigator.pushReplacement(
                                                    context,
                                                    CustomRoute(
                                                        builder: (context) =>
                                                            StaffDashboard()));
                                              } else {
                                                Navigator.pushReplacement(
                                                    context,
                                                    CustomRoute(
                                                        builder: (context) =>
                                                            StaffDashboard2()));
                                              }
                                            }
                                          },
                                          child: Column(
                                            children: [
                                              Image.asset(
                                                ImageConstant.switch_acc_icon,
                                                height: 40,
                                                width: 40,
                                              ),
                                              Text(
                                                "Switch",
                                                style: TextStyle(
                                                    color: Colors.white),
                                              )
                                            ],
                                          ),
                                        ),
                                      ),
                                    ),
                                  Positioned(
                                    top: -5,
                                    left: 10,
                                    child: Column(
                                      children: [
                                        Container(
                                          height: 70,
                                          width: 70,
                                          decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(35),
                                            border: Border.all(
                                                color: Colors.white, width: 2),
                                            image: DecorationImage(
                                                image: NetworkImage(provider
                                                    .parentResponse!
                                                    .parents!
                                                    .photo
                                                    .toString()),
                                                fit: BoxFit.cover,
                                                alignment: Alignment.center),
                                          ),
                                        ),
                                        const SizedBox(
                                          height: 5,
                                        ),
                                        Chip(
                                          label: Text(
                                             parentResponse!.parents!
                                                .unique_id
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.white),
                                          ),
                                          backgroundColor:
                                              Theme.of(context).primaryColor,
                                        ),
                                      ],
                                    ),
                                  )
                                ],
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              const Text(
                                "My Kids",
                                style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w600,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                              //  parentResponse!.students!.length > 1 ?
                            ],
                          ),
                        ),
                      ),
                    ],
                  ),
                  Expanded(
                    child: SingleChildScrollView(
                      padding: EdgeInsets.zero,
                      child: Column(
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          SizedBox(
                            width: 300,
                            child: CarouselSlider.builder(
                              itemCount:
                                   parentResponse!.students!.length,
                              itemBuilder: (BuildContext context, int index,
                                  int realIndex) {
                                var studentDetail = provider
                                    .parentResponse!.students![index].details;
                                return Column(
                                  children: [
                                    InkWell(
                                      onTap: () async {
                                        SharedPreferences sharedPreferences =
                                            await SharedPreferences
                                                .getInstance();
                                        sharedPreferences.setString(
                                            ServiceConstant.studentUniqueId,
                                            provider
                                                .parentResponse!
                                                .students![
                                                     currentIndex]
                                                .unique_id
                                                .toString());
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StudentHomeScreen(
                                                      index: index,
                                                    )));
                                      },
                                      child: Container(
                                        height: 150,
                                        width: 150,
                                        decoration: BoxDecoration(
                                          borderRadius:
                                              BorderRadius.circular(15),
                                          color: ColorConstant.btnColor,
                                        ),
                                        child: studentDetail!.student_photo !=
                                                    null &&
                                                studentDetail.student_photo
                                                    .toString()
                                                    .isNotEmpty
                                            ? Image.network(
                                                studentDetail.student_photo
                                                    .toString(),
                                                fit: BoxFit.cover,
                                                height: 150,
                                              )
                                            : Image.asset(
                                                ImageConstant.student,
                                                fit: BoxFit.cover,
                                                height: 150,
                                              ),
                                      ),
                                    ),
                                    const SizedBox(
                                      height: 5,
                                    ),
                                    Text(
                                      studentDetail.student_first_name
                                          .toString(),
                                      style: const TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 18,
                                          color: Colors.black),
                                    ),
                                  ],
                                );
                              },
                              options: CarouselOptions(
                                autoPlay: false,
                                enlargeCenterPage: true,
                                height: 230,
                                viewportFraction: 0.6,
                                aspectRatio: 2.0,
                                // initialPage: 1,
                                reverse: true,
                                onPageChanged: (index, reason) {
                                   setCurrentIndex(index);
                                },
                                enableInfiniteScroll:
                                     parentResponse!.students!.length >
                                        1,
                              ),
                            ),
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 15),
                            child: InkWell(
                              onTap: () async {
                                SharedPreferences sharedPreferences =
                                    await SharedPreferences.getInstance();
                                sharedPreferences.setString(
                                    ServiceConstant.studentUniqueId,
                                    provider
                                        .parentResponse!
                                        .students![ currentIndex]
                                        .unique_id
                                        .toString());
                                Navigator.push(
                                    context,
                                    CustomRoute(
                                        builder: (context) => StudentHomeScreen(
                                              index:  currentIndex,
                                            )));
                              },
                              child: Material(
                                elevation: 3,
                                borderRadius: BorderRadius.circular(15),
                                child: Container(
                                  // height: 230,
                                  width: double.infinity,
                                  decoration: BoxDecoration(
                                      borderRadius: BorderRadius.circular(15),
                                      color: const Color(0xffD5F1F7)),
                                  padding: const EdgeInsets.symmetric(
                                      vertical: 15, horizontal: 10),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    mainAxisAlignment:
                                        MainAxisAlignment.spaceEvenly,
                                    children: [
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        crossAxisAlignment:
                                            CrossAxisAlignment.center,
                                        children: [
                                          const SizedBox(
                                            width: 20,
                                          ),
                                          Column(
                                            children: [
                                              Image.asset(
                                                ImageConstant.qrCode,
                                                fit: BoxFit.cover,
                                                height: 70,
                                              ),
                                              const SizedBox(height: 8),
                                              Row(
                                                children: [
                                                  Text(
                                                    "Adm. No. : ",
                                                    style: const TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 16,
                                                        color: Colors.grey),
                                                  ),
                                                  Text(
                                                    provider
                                                        .parentResponse!
                                                        .students![provider
                                                            .currentIndex]
                                                        .details!
                                                        .admission_No
                                                        .toString(),
                                                    style: const TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 16,
                                                        color: Colors.grey),
                                                  ),
                                                ],
                                              ),
                                              const SizedBox(height: 8),
                                            ],
                                          ),
                                          Container(
                                            width: 1,
                                            height: 90,
                                            color: Colors.grey,
                                          ),
                                          Column(
                                            children: [
                                              Text(
                                                "Unique ID : ${ parentResponse!.students![ currentIndex].unique_id.toString()}",
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w500,
                                                    fontSize: 16,
                                                    color: Colors.grey),
                                              ),
                                              Image.asset(
                                                ImageConstant.barcode,
                                                fit: BoxFit.cover,
                                                height: 50,
                                              ),
                                              Text(
                                                "Roll No : ${ parentResponse!.students![ currentIndex].details!.roll_No.toString()}",
                                                style: TextStyle(
                                                    fontWeight: FontWeight.w500,
                                                    fontSize: 16,
                                                    color: Colors.grey),
                                              )
                                            ],
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                            "${ parentResponse!.students![ currentIndex].details!.student_first_name.toString()} ${ parentResponse!.students![ currentIndex].details!.middle_Name.toString()} ${ parentResponse!.students![ currentIndex].details!.student_last_name.toString()}",
                                            style: const TextStyle(
                                                fontSize: 18,
                                                fontWeight: FontWeight.w700,
                                                color: Colors.black54),
                                          ),
                                          Text(
                                            provider
                                                .parentResponse!
                                                .students![
                                                     currentIndex]
                                                .details!
                                                .student_bloodgroup
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 12,
                                                color: Colors.red),
                                          )
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Expanded(
                                            flex: 2,
                                            child: Column(
                                              children: [
                                                Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    const Text(
                                                      "Class : ",
                                                      style: TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                    Expanded(
                                                      child: Text(
                                                        provider
                                                            .parentResponse!
                                                            .students![provider
                                                                .currentIndex]
                                                            .class_details!
                                                            .name
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 16,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color: Colors.grey),
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(
                                                  height: 8,
                                                ),
                                                Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    const Text(
                                                      "DOB : ",
                                                      style: TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                    Text(
                                                      // DateFormat("dd MMM,yyyy").format(
                                                      // DateTime.parse(
                                                      provider
                                                          .parentResponse!
                                                          .students![provider
                                                              .currentIndex]
                                                          .details!
                                                          .student_dob_format
                                                          .toString(),
                                                      // )),
                                                      style: const TextStyle(
                                                          fontSize: 14,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(height: 15),
                                                Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  children: [
                                                    // const Text(
                                                    //   "Father :",
                                                    //   style: TextStyle(
                                                    //       fontSize: 16,
                                                    //       fontWeight:
                                                    //           FontWeight.w500,
                                                    //       color: Colors.grey),
                                                    // ),
                                                    Image.asset(
                                                        ImageConstant.father,
                                                        scale: 4),
                                                    Expanded(
                                                      child: Column(
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          Text(
                                                            provider
                                                                .parentResponse!
                                                                .parents!
                                                                .father_name
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 14,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                          AutoSizeText(
                                                            provider
                                                                .parentResponse!
                                                                .parents!
                                                                .mobile
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 14,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                            maxLines: 1,
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(
                                                  height: 8,
                                                ),
                                                *//*Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    // const Text(
                                                    //   "F.Phone:",
                                                    //   style: TextStyle(
                                                    //       fontSize: 16,
                                                    //       fontWeight:
                                                    //           FontWeight.w500,
                                                    //       color: Colors.grey),
                                                    // ),
                                                    AutoSizeText(
                                                       parentResponse!
                                                          .parents!.mobile
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 14,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                      maxLines: 1,
                                                    ),
                                                  ],
                                                ),*//*
                                              ],
                                            ),
                                          ),
                                          Expanded(
                                            flex: 2,
                                            child: Column(
                                              children: [
                                                Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    const Text(
                                                      "Section : ",
                                                      style: TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                    Text(
                                                      provider
                                                          .parentResponse!
                                                          .students![provider
                                                              .currentIndex]
                                                          .section_details!
                                                          .name
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(
                                                  height: 8,
                                                ),
                                                Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    const Text(
                                                      "Gender : ",
                                                      style: TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                    Text(
                                                      provider
                                                          .parentResponse!
                                                          .students![provider
                                                              .currentIndex]
                                                          .details!
                                                          .student_gender
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 14,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(height: 15),
                                                Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  children: [
                                                    // const Text(
                                                    //   "Mother :",
                                                    //   style: TextStyle(
                                                    //       fontWeight:
                                                    //           FontWeight.w500,
                                                    //       color: Colors.grey),
                                                    // ),
                                                    Expanded(
                                                      child: Column(
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          Text(
                                                            provider
                                                                .parentResponse!
                                                                .parents!
                                                                .mother_name
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 14,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                          Text(
                                                            provider
                                                                .parentResponse!
                                                                .students![provider
                                                                    .currentIndex]
                                                                .details!
                                                                .mother_Mobile_No
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 14,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                    Image.asset(
                                                      ImageConstant.mother,
                                                      scale: 15,
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(
                                                  height: 8,
                                                ),
                                                *//*Row(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.center,
                                                  children: [
                                                    // const Text(
                                                    //   "M.Phone:",
                                                    //   style: TextStyle(
                                                    //       fontSize: 16,
                                                    //       fontWeight:
                                                    //           FontWeight.w500,
                                                    //       color: Colors.grey),
                                                    // ),
                                                    Text(
                                                      provider
                                                          .parentResponse!
                                                          .students![provider
                                                              .currentIndex]
                                                          .details!
                                                          .mother_Mobile_No
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 14,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                  ],
                                                ),*//*
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          const Text(
                                            "Address :",
                                            style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                                color: Colors.grey),
                                          ),
                                          Expanded(
                                            child: Text(
                                              provider
                                                  .parentResponse!
                                                  .students![
                                                       currentIndex]
                                                  .details!
                                                  .address
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.grey),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            );
          }else {
            // display a loader while data is being fetched
            return Center(child: CustomLoader());
          }
        });*/
  }

  Future<bool> showPopup() async {
    return await showDialog(
          context: context,
          builder: (context) => AlertDialog(
            backgroundColor: Colors.grey.shade300,
            title: const Text('Verify details'),
            content: const Text('Verify your student details...'),
            actions: [
              ElevatedButton(
                onPressed: () {
                  Navigator.pop(context);
                  Navigator.push(
                      context,
                      CustomRoute(
                          builder: (context) => VerifyDetailScreen(
                              parentResponse: parentResponse!)));
                },
                style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor,
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(5))),
                child: const Text(
                  'View Details',
                  style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 15,
                      color: Colors.white),
                ),
              ),
            ],
          ),
        ) ??
        false; //if showDialog had returned null, then return false
  }
}
