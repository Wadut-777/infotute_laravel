import 'package:auto_size_text/auto_size_text.dart';
import 'package:carousel_slider/carousel_slider.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/parent/studentProfile/homeScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:provider/provider.dart';

import '../../drawer/myDrawer.dart';
import '../../notification/notificationScreen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  FToast fToast = FToast();
  final GlobalKey<ScaffoldState> _key = GlobalKey();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);

    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return FutureBuilder<ParentResponse?>(
        future: context
            .read<ParentDashboardProvider>()
            .getParentInfo(fToast, context),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            // display a loader while data is being fetched
            return const Center(
              child: CircularProgressIndicator(),
            );
          } else if (snapshot.hasError) {
            return Center(
              child: Text('Error: ${snapshot.error}'),
            );
          } else {
            final provider = context.watch<ParentDashboardProvider>();
            final parentResponse = snapshot.data!;


            return Scaffold(
              key: _key,
              drawer: MyDrawer(
                name: provider.parentResponse!.parents!.father_name.toString(),
                email: provider.parentResponse!.parents!.email.toString(),
                photo: provider.parentResponse!.parents!.photo.toString(), user: 'parent',

              ),
              body: Stack(
                fit: StackFit.loose,
                clipBehavior: Clip.none,
                children: [
                  Column(
                    children: [
                      Container(
                        color: Theme.of(context).primaryColor,
                        child: Image.asset(
                          ImageConstant.studentBg,
                          fit: BoxFit.cover,
                          height: 260,
                          width: double.infinity,
                        ),
                      ),
                      Expanded(
                        child: Container(
                          height: double.infinity,
                          color: Colors.white,
                        ),
                      )
                    ],
                  ),
                  Positioned(
                    top: 0,
                    left: 0,
                    right: 0,
                    child: Padding(
                      padding: EdgeInsets.fromLTRB(10, statusBarHeight, 15, 10),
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
                                icon: const Icon(
                                  Icons.notifications_none_outlined,
                                  color: Colors.white,
                                  size: 30,
                                ),
                              ),
                            ],
                          ),
                          Stack(
                            clipBehavior: Clip.none,
                            children: [
                              Card(
                                elevation: 5,
                                shadowColor: Colors.black54,
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(25),
                                ),
                                color: Colors.blue
                                    .shade400, //Theme.of(context).primaryColor,
                                child: Padding(
                                  padding:
                                      const EdgeInsets.fromLTRB(80, 20, 0, 20),
                                  child: Row(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.center,
                                    // mainAxisAlignment: MainAxisAlignment.center,
                                    children: [
                                      const SizedBox(
                                        width: 20,
                                      ),
                                      Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                            provider.parentResponse!.parents!
                                                .father_name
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
                                                provider.parentResponse!
                                                    .parents!.mobile
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 12,
                                                    fontWeight: FontWeight.w600,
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
                                                provider.parentResponse!
                                                    .parents!.email
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 12,
                                                    fontWeight: FontWeight.w600,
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
                              Positioned(
                                top: -5,
                                left: 10,
                                child: Column(
                                  children: [
                                    Container(
                                      height: 70,
                                      width: 70,
                                      decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(35),
                                        border: Border.all(
                                            color: Colors.white, width: 2),
                                        image: DecorationImage(
                                            image: NetworkImage(provider
                                                .parentResponse!.parents!.photo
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
                                        provider
                                            .parentResponse!.parents!.unique_id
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
                                fontSize: 14,
                                fontWeight: FontWeight.w600,
                                color: Colors.white),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          provider.parentResponse!.students!.length > 1
                              ? CarouselSlider.builder(
                                  itemCount:
                                      provider.parentResponse!.students!.length,
                                  itemBuilder: (BuildContext context, int index,
                                      int realIndex) {
                                    var studentDetail = provider.parentResponse!
                                        .students![index].details;
                                    return Center(
                                      child: Column(
                                        children: [
                                          InkWell(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StudentHomeScreen(index: index,
                                                          )));
                                            },
                                            child: Container(
                                              height: 150,
                                              width: 150,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(12),
                                                gradient: const LinearGradient(
                                                    colors: [
                                                      Color(0xffffbf71),
                                                      Color(0xfff29120),
                                                    ]),
                                              ),
                                              child: Center(
                                                child: Container(
                                                  height: 90,
                                                  width: 90,
                                                  decoration: BoxDecoration(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            45),
                                                    border: Border.all(
                                                        color: Colors.white),
                                                    image: studentDetail!
                                                                    .student_photo
                                                                    .toString() !=
                                                                null &&
                                                            studentDetail
                                                                .student_photo
                                                                .toString()
                                                                .isNotEmpty
                                                        ? DecorationImage(
                                                            image: NetworkImage(
                                                                studentDetail
                                                                    .student_photo
                                                                    .toString()),
                                                            fit: BoxFit.cover)
                                                        : DecorationImage(
                                                            image: AssetImage(
                                                                ImageConstant
                                                                    .student
                                                                    .toString()),
                                                            fit: BoxFit.cover),
                                                  ),
                                                ),
                                              ),
                                            ),
                                          ),
                                          Text(
                                            studentDetail.student_first_name
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 18,
                                                color: Colors.black),
                                          ),
                                          const SizedBox(
                                            height: 15,
                                          ),
                                          Column(
                                            children: [
                                              // const SizedBox(height: 30,),
                                              Material(
                                                elevation: 3,
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                                child: Container(
                                                  height: 230,
                                                  width: 300,
                                                  decoration: BoxDecoration(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                              15),
                                                      color: Colors.white),
                                                  padding: const EdgeInsets.symmetric(
                                                      vertical: 12,
                                                      horizontal: 15),
                                                  child: Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceEvenly,
                                                    children: [
                                                      Text(
                                                        "Student Information",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w600,
                                                            fontSize: 18,
                                                            color: Theme.of(
                                                                    context)
                                                                .primaryColor),
                                                      ),
                                                      Row(
                                                        mainAxisAlignment:
                                                            MainAxisAlignment
                                                                .spaceBetween,
                                                        children: [
                                                          Column(
                                                            crossAxisAlignment:
                                                                CrossAxisAlignment
                                                                    .start,
                                                            children: [
                                                              const Text(
                                                                "Student Name :",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              Text(
                                                                "${studentDetail.student_first_name.toString()}  ${studentDetail.student_last_name.toString()}",
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .grey),
                                                              ),
                                                            ],
                                                          ),
                                                          Column(
                                                            crossAxisAlignment:
                                                                CrossAxisAlignment
                                                                    .start,
                                                            children: [
                                                              const Text(
                                                                "Date of Birth :",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              Text(
                                                                studentDetail
                                                                    .student_dob
                                                                    .toString(),
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .grey),
                                                              ),
                                                            ],
                                                          ),
                                                        ],
                                                      ),
                                                      Row(
                                                        mainAxisAlignment:
                                                            MainAxisAlignment
                                                                .spaceBetween,
                                                        children: [
                                                          Column(
                                                            crossAxisAlignment:
                                                                CrossAxisAlignment
                                                                    .start,
                                                            children: [
                                                              const Text(
                                                                "Class :",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              Text(
                                                                provider
                                                                    .parentResponse!
                                                                    .students![
                                                                        index]
                                                                    .class_details!
                                                                    .name
                                                                    .toString(),
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .grey),
                                                              ),
                                                            ],
                                                          ),
                                                          Column(
                                                            crossAxisAlignment:
                                                                CrossAxisAlignment
                                                                    .start,
                                                            children: [
                                                              const Text(
                                                                "Section :",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .black),
                                                              ),
                                                              Text(
                                                                provider
                                                                    .parentResponse!
                                                                    .students![
                                                                        index]
                                                                    .section_details!
                                                                    .name
                                                                    .toString(),
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .grey),
                                                              ),
                                                            ],
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                              const SizedBox(
                                                height: 20,
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                    );
                                  },
                                  options: CarouselOptions(
                                      autoPlay: false,
                                      enlargeCenterPage: true,
                                      // viewportFraction: 0.9,
                                      aspectRatio: 2.0,
                                      height:
                                          MediaQuery.of(context).size.height,
                                      // initialPage: 1,
                                      // aspectRatio: 2.0,
                                      reverse: false),
                                )
                              : Center(
                                  child: Column(
                                    children: [
                                      InkWell(
                                        onTap: () {
                                          Navigator.push(
                                              context,
                                              CustomRoute(
                                                  builder: (context) =>
                                                      StudentHomeScreen(index: 0,
                                                        // students: provider.parentResponse!.students![0],
                                                      )));
                                        },
                                        child: Container(
                                          height: 150,
                                          width: 150,
                                          decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(12),
                                            gradient:
                                                const LinearGradient(colors: [
                                              Color(0xffffbf71),
                                              Color(0xfff29120),
                                            ]),
                                          ),
                                          child: Center(
                                            child: Container(
                                              height: 90,
                                              width: 90,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(45),
                                                border: Border.all(
                                                    color: Colors.white),
                                                image: provider
                                                    .parentResponse!
                                                    .students![0].details!
                                                                .student_photo
                                                                .toString() !=
                                                            null &&
                                                    provider
                                                        .parentResponse!
                                                        .students![0].details!
                                                            .student_photo
                                                            .toString()
                                                            .isNotEmpty
                                                    ? DecorationImage(
                                                        image: NetworkImage(
                                                            provider
                                                                .parentResponse!
                                                                .students![0].details!
                                                                .student_photo
                                                                .toString()),
                                                        fit: BoxFit.cover)
                                                    : DecorationImage(
                                                        image: AssetImage(
                                                            ImageConstant
                                                                .student
                                                                .toString()),
                                                        fit: BoxFit.cover),
                                              ),
                                            ),
                                          ),
                                        ),
                                      ),
                                      Text(
                                        provider
                                            .parentResponse!
                                            .students![0].details!.student_first_name
                                            .toString(),
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w600,
                                            fontSize: 18,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      Column(
                                        children: [
                                          // const SizedBox(height: 30,),
                                          Material(
                                            elevation: 3,
                                            borderRadius:
                                                BorderRadius.circular(15),
                                            child: Container(
                                              height: 230,
                                              width: 300,
                                              decoration: BoxDecoration(
                                                  borderRadius:
                                                      BorderRadius.circular(15),
                                                  color: Colors.white),
                                              padding: const EdgeInsets.symmetric(
                                                  vertical: 12, horizontal: 15),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.center,
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceEvenly,
                                                children: [
                                                  Text(
                                                    "Student Information",
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w600,
                                                        fontSize: 18,
                                                        color: Theme.of(context)
                                                            .primaryColor),
                                                  ),
                                                  Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Column(
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          const Text(
                                                            "Student Name :",
                                                            style: TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                          Text(
                                                            "${ provider
                                                                .parentResponse!
                                                                .students![0].details!.student_first_name.toString()}  ${ provider
                                                                .parentResponse!
                                                                .students![0].details!.student_last_name.toString()}",
                                                            style: const TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                        ],
                                                      ),
                                                      Column(
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          const Text(
                                                            "Date of Birth :",
                                                            style: TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                          Text(
                                                            provider
                                                                .parentResponse!
                                                                .students![0].details!
                                                                .student_dob
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                  Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Column(
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          const Text(
                                                            "Class :",
                                                            style: TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                          Text(
                                                            provider
                                                                .parentResponse!
                                                                .students![
                                                                    0]
                                                                .class_details!
                                                                .name
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                        ],
                                                      ),
                                                      Column(
                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .start,
                                                        children: [
                                                          const Text(
                                                            "Section :",
                                                            style: TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                          Text(
                                                            provider
                                                                .parentResponse!
                                                                .students![
                                                                    0]
                                                                .section_details!
                                                                .name
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 16,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                color: Colors
                                                                    .grey),
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                          const SizedBox(
                                            height: 20,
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
            );
          }
        });
  }
}
