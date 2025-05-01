import 'dart:convert';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/detailLectureScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../../constant/service_constant.dart';
import '../../../../../models/ParentResponse.dart';

class LectureScreen extends StatefulWidget {
  LectureScreen({Key? key, required this.uniq_id, required this.chapter_id})
      : super(key: key);
  String uniq_id;
  String chapter_id;

  @override
  State<LectureScreen> createState() => _LectureScreenState();
}

class _LectureScreenState extends State<LectureScreen> {
  late FToast fToast;
  ParentResponse? parentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          // _updateGridScreen();
        });
      }
    });
    super.initState();
  }
  Future<ParentResponse?> fetchParentInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    ParentResponse? response = ParentResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.parentInfo)!));
    return response;
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 10),
          child: Column(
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
                              builder: (context) => NotificationScreen(
                                isShow: true,
                              )));
                    },
                    icon: parentResponse != null &&
                        parentResponse!.parents!.pushNotificationCount != null &&
                        parentResponse!.parents!.pushNotificationCount != "0"
                        ? badge.Badge(
                      // Use the value of push_notification_count from the parentResponse to set the badge count
                      badgeContent: Text(
                        parentResponse!.parents!.pushNotificationCount
                            .toString() ??
                            '',
                        style: const TextStyle(
                            color: Colors.white,
                            fontSize: 10,
                            fontWeight: FontWeight.w500),
                      ),
                      badgeStyle: badge.BadgeStyle(
                        shape: badge.BadgeShape.circle,
                        badgeColor: Colors.red,
                        borderRadius: BorderRadius.circular(4),
                        elevation: 0,
                      ),
                      position: badge.BadgePosition.topEnd(top: -8, end: -8),
                      child: const Icon(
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
              const SizedBox(
                height: 18,
              ),
              Expanded(
                child: FutureBuilder(
                    future: context
                        .read<StudentLmsSubjectProvider>()
                        .getFlipLecture(
                            widget.uniq_id, widget.chapter_id, fToast, context),
                    builder: (context, snapshot) {
                      if (snapshot.connectionState == ConnectionState.waiting) {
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
                        final lectureData = snapshot.data;
                        if (lectureData!.detailLecture != null &&
                            lectureData.detailLecture!.isNotEmpty) {
                          return ListView(
                            physics: const NeverScrollableScrollPhysics(),
                            padding: EdgeInsets.zero,
                            children: [
                              Padding(
                                padding: const EdgeInsets.only(left: 8.0),
                                child: Text(
                                  snapshot.data!.subject.toString(),
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w700,
                                      fontSize: 20,
                                      color: Colors.white),
                                ),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              Padding(
                                padding: const EdgeInsets.only(left: 8.0),
                                child: Row(
                                  children: [
                                    Text(
                                      "Teacher :",
                                      style: TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: ColorConstant.btnColor),
                                    ),
                                    const SizedBox(
                                      width: 5,
                                    ),
                                    Text(
                                      snapshot.data!.teacher.toString(),
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.black),
                                    ),
                                  ],
                                ),
                              ),
                              const SizedBox(
                                height: 35,
                              ),
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    snapshot.data!.lecture_name.toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w700,
                                        fontSize: 20,
                                        color: Colors.black),
                                  ),
                                  ListView.separated(
                                    shrinkWrap: true,
                                    // physics: NeverScrollableScrollPhysics(),
                                    itemCount:
                                        lectureData.detailLecture!.length,
                                    itemBuilder: (context, index) {
                                      final lecture =
                                          lectureData.detailLecture![index];
                                      return InkWell(
                                        onTap: () {
                                          if (lecture.type == "text") {
                                            Navigator.push(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        DetailLectureScreen(
                                                          data: lecture.url
                                                              .toString(),
                                                        )));
                                          } else {
                                            Navigator.push(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        AttachmentFileScreen(
                                                            url: lecture.url
                                                                .toString(),
                                                            isShow: false)));
                                          }
                                        },
                                        child: Stack(
                                          children: [
                                            Material(
                                              elevation: 3,
                                              borderRadius:
                                                  BorderRadius.circular(15),
                                              child: Container(
                                                decoration: BoxDecoration(
                                                  borderRadius:
                                                      BorderRadius.circular(15),
                                                  color: Colors.white,
                                                ),
                                                // padding: EdgeInsets.all(10),
                                                child: Column(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  children: [
                                                    Padding(
                                                      padding: const EdgeInsets
                                                              .fromLTRB(
                                                          10, 10, 0, 10),
                                                      child: Row(
                                                        crossAxisAlignment: CrossAxisAlignment.center,
                                                        children: [
                                                          Container(
                                                            height: 50,
                                                            width: 50,
                                                            decoration:
                                                                BoxDecoration(
                                                              // borderRadius: BorderRadius.circular(30),
                                                              image: DecorationImage(
                                                                  image: lecture.type == "text"
                                                                      ? AssetImage(ImageConstant.text_icon)
                                                                      : lecture.type == "image"
                                                                          ? AssetImage(ImageConstant.image_icon)
                                                                          : lecture.type == "video"
                                                                              ? AssetImage(ImageConstant.video_icon)
                                                                              : lecture.type == "audio"
                                                                                  ? AssetImage(ImageConstant.audio_icon)
                                                                                  : lecture.type == "link"
                                                                                      ? AssetImage(ImageConstant.link)
                                                                                      : AssetImage(ImageConstant.pdf_icon),
                                                                  fit: BoxFit.cover),
                                                            ),
                                                          ),
                                                          const SizedBox(
                                                            width: 15,
                                                          ),
                                                          Expanded(
                                                            child: Text(
                                                              lecture.title
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontSize: 16,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  color: Colors
                                                                      .black),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                    Padding(
                                                      padding:
                                                          const EdgeInsets.only(
                                                              right: 8.0,
                                                              bottom: 8),
                                                      child: Row(
                                                        mainAxisAlignment:
                                                            MainAxisAlignment
                                                                .end,
                                                        children: [
                                                          Container(
                                                            decoration: BoxDecoration(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            15),
                                                                color: Theme.of(
                                                                        context)
                                                                    .primaryColor
                                                                    .withOpacity(
                                                                        0.6)),
                                                            padding:
                                                                const EdgeInsets
                                                                        .symmetric(
                                                                    horizontal:
                                                                        30,
                                                                    vertical:
                                                                        3),
                                                            child: Text(
                                                              lecture.type
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  fontSize: 14,
                                                                  color: Colors
                                                                      .white),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    )
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Positioned(
                                              top: 15,
                                              right: 0,
                                              child: Container(
                                                padding:
                                                    const EdgeInsets.symmetric(
                                                        horizontal: 12,
                                                        vertical: 5),
                                                decoration: BoxDecoration(
                                                  borderRadius:
                                                      const BorderRadius.only(
                                                    topLeft:
                                                        Radius.circular(15),
                                                    bottomLeft:
                                                        Radius.circular(15),
                                                  ),
                                                  color: Theme.of(context)
                                                      .primaryColor,
                                                ),
                                                child: const Text(
                                                  "Read",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 14,
                                                      color: Colors.white),
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                      );
                                    },
                                    separatorBuilder:
                                        (BuildContext context, int index) {
                                      return const SizedBox(
                                        height: 15,
                                      );
                                    },
                                  ),
                                ],
                              ),
                            ],
                          );
                        } else {
                          return Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Padding(
                                padding: const EdgeInsets.only(left: 8.0),
                                child: Text(
                                  snapshot.data!.subject.toString(),
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w700,
                                      fontSize: 20,
                                      color: Colors.white),
                                ),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              Padding(
                                padding: const EdgeInsets.only(left: 8.0),
                                child: Row(
                                  children: [
                                    Text(
                                      "Teacher :",
                                      style: TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: ColorConstant.btnColor),
                                    ),
                                    const SizedBox(
                                      width: 5,
                                    ),
                                    Text(
                                      snapshot.data!.teacher.toString(),
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.black),
                                    ),
                                  ],
                                ),
                              ),
                              const SizedBox(
                                height: 35,
                              ),
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    snapshot.data!.chapter_name.toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w700,
                                        fontSize: 20,
                                        color: Colors.black),
                                  ),
                                  Center(
                                    child: Column(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      children: [
                                        const SizedBox(
                                          height: 100,
                                        ),
                                        Image.asset(
                                          ImageConstant.no_content,
                                          height: 150,
                                        ),
                                        const Text(
                                          "No Lecture Available",
                                          style: TextStyle(
                                              fontSize: 14,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.grey),
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          );
                        }
                      }
                    }),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
