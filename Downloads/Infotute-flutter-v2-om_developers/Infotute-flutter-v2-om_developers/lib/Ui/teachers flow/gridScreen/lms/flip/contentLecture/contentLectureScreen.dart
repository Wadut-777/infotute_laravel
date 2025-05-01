import 'dart:convert';
import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/detailLectureScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/contentLecture/widget/createContent.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/apploader.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/lms/flip/contentLecture/TeacherContentLectureresponse.dart';
import 'package:infotute_app/provider/teacher/lms/flip/teacherFlipProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../../../../constant/service_constant.dart';
import '../../../../../../models/Teacher/TeacherResponse.dart';

class ContentLectureScreen extends StatefulWidget {
  ContentLectureScreen(
      {Key? key, required this.section_id, required this.lecture_id})
      : super(key: key);
  String section_id;
  String lecture_id;

  @override
  State<ContentLectureScreen> createState() => _ContentLectureScreenState();
}

class _ContentLectureScreenState extends State<ContentLectureScreen> {
  late FToast fToast;
  bool switchValue = false;
  TeacherResponse? teacherResponse;
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchContentLectureData(); fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    super.initState();
  }

  Future<TeacherContentLectureResponse?> fetchContentLectureData() async {
    TeacherContentLectureResponse? contentLectureResponse = await context
        .read<TeacherFlipProvider>()
        .getFlipContentLecture(
            widget.section_id, widget.lecture_id, fToast, context);
    return contentLectureResponse;
  }

  @override
  void didChangeDependencies() {
    log('ContentLectureScreen didChangeDependencies');
    log("REFRESH $refresh");
    if (refresh == true) {
      // fetchContentLectureData();
      context.read<TeacherFlipProvider>().getFlipContentLecture(
          widget.section_id, widget.lecture_id, fToast, context); // oK
      refresh = false;
    } else {}
    super.didChangeDependencies();
  }
  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherFlipProvider>();

    return Container(
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 10),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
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
                ],
              ),
              const SizedBox(
                height: 8,
              ),
              provider.contentLectureResponse != null &&
                      provider.contentLectureResponse.toString().isNotEmpty
                  ? provider.contentLectureResponse!.lectureContents != null &&
                          provider.contentLectureResponse!.lectureContents!
                              .isNotEmpty
                      ? Expanded(
                          child: Stack(
                            children: [
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    provider.contentLectureResponse!.subject
                                        .toString(),
                                    style: const TextStyle(
                                        fontSize: 20,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.white),
                                  ),
                                  const SizedBox(
                                    height: 15,
                                  ),
                                  Text(
                                    "Lecture:  ${provider.contentLectureResponse!.lectureName.toString()}",
                                    style: const TextStyle(
                                        fontSize: 20,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.black),
                                  ),
                                  const SizedBox(height: 40),
                                  Row(
                                    mainAxisAlignment: MainAxisAlignment.end,
                                    children: [
                                      const Text("Edit"),
                                      Switch(
                                        value: switchValue,
                                        onChanged: (value) {
                                          setState(() {
                                            switchValue = value;
                                          });
                                        },
                                      ),
                                    ],
                                  ),
                                  Expanded(
                                    child: ListView.separated(
                                      shrinkWrap: true,
                                      // physics: NeverScrollableScrollPhysics(),
                                      itemCount: provider
                                          .contentLectureResponse!
                                          .lectureContents!
                                          .length,
                                      itemBuilder: (context, index) {
                                        final contentData = provider
                                            .contentLectureResponse!
                                            .lectureContents;
                                        return Stack(
                                          children: [
                                            InkWell(
                                              onTap: () {
                                                if (contentData[index].type ==
                                                    "text") {
                                                  Navigator.push(
                                                      context,
                                                      CustomRoute(
                                                          builder: (context) =>
                                                              DetailLectureScreen(
                                                                data: contentData[
                                                                        index]
                                                                    .url
                                                                    .toString(),
                                                              )));
                                                } else {
                                                  Navigator.push(
                                                      context,
                                                      CustomRoute(
                                                          builder: (context) =>
                                                              AttachmentFileScreen(
                                                                  url: contentData[
                                                                          index]
                                                                      .url
                                                                      .toString(),
                                                                  isShow:
                                                                      false)));
                                                }
                                              },
                                              child: Material(
                                                elevation: 3,
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                                child: Container(
                                                  decoration: BoxDecoration(
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            15),
                                                    color: Colors.white,
                                                  ),
                                                  height: 90,
                                                  // padding: EdgeInsets.all(10),
                                                  child: Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .start,
                                                    children: [
                                                      Padding(
                                                        padding:
                                                            const EdgeInsets
                                                                    .fromLTRB(
                                                                15, 15, 0, 15),
                                                        child: Row(
                                                          crossAxisAlignment:
                                                              CrossAxisAlignment
                                                                  .center,
                                                          children: [
                                                            Container(
                                                              height: 40,
                                                              width: 40,
                                                              decoration:
                                                                  BoxDecoration(
                                                                image: DecorationImage(
                                                                    image: contentData![index].type == "text"
                                                                        ? AssetImage(ImageConstant.text_icon)
                                                                        : contentData[index].type == "image"
                                                                            ? AssetImage(ImageConstant.image_icon)
                                                                            : contentData[index].type == "video"
                                                                                ? AssetImage(ImageConstant.video_icon)
                                                                                : contentData[index].type == "audio"
                                                                                    ? AssetImage(ImageConstant.audio_icon)
                                                                                    : contentData[index].type == "link"
                                                                                        ? AssetImage(ImageConstant.link)
                                                                                        : AssetImage(ImageConstant.pdf_icon),
                                                                    fit: BoxFit.cover),
                                                              ),
                                                            ),
                                                            const SizedBox(
                                                              width: 15,
                                                            ),
                                                            Expanded(
                                                              // flex: 4,
                                                              child:
                                                                  AutoSizeText(
                                                                contentData[
                                                                        index]
                                                                    .title
                                                                    .toString(),
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .black),
                                                                maxLines: 2,
                                                                // overflow: TextOverflow.ellipsis,
                                                                // softWrap: false,
                                                              ),
                                                            ),
                                                          ],
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                            ),
                                            Positioned(
                                              top: 15,
                                              right: 0,
                                              child: Column(
                                                children: [
                                                  switchValue
                                                      ? Row(
                                                          children: [
                                                            InkWell(
                                                                onTap:
                                                                    () async {
                                                                  await showDialog(
                                                                    context:
                                                                        context,
                                                                    builder:
                                                                        (BuildContext
                                                                            context) {
                                                                      return CreateContent(
                                                                        section_id:
                                                                            widget.section_id,
                                                                        lecture_id:
                                                                            widget.lecture_id,
                                                                        isEdit:
                                                                            true,
                                                                        preFilledDetail:
                                                                            contentData[index],
                                                                      );
                                                                    },
                                                                  );
                                                                },
                                                                child:
                                                                    Image.asset(
                                                                  ImageConstant
                                                                      .chapter_edit,
                                                                  fit: BoxFit
                                                                      .cover,
                                                                  height: 35,
                                                                )),
                                                            const SizedBox(
                                                              width: 10,
                                                            ),
                                                            InkWell(
                                                                onTap: () {
                                                                  showDialog(
                                                                      context:
                                                                          context,
                                                                      builder:
                                                                          (context) {
                                                                        return AlertDialog(
                                                                          title:
                                                                              const Text("Are you sure you want to delete?"),
                                                                          actions: [
                                                                            TextButton(
                                                                              onPressed: () {
                                                                                Navigator.of(context).pop(true);
                                                                              },
                                                                              child: const Text("NO"),
                                                                            ),
                                                                            TextButton(
                                                                              onPressed: () {
                                                                                refresh = true;
                                                                                context.read<TeacherFlipProvider>().deleteContent(widget.section_id, widget.lecture_id, contentData[index].id.toString(), contentData[index].type.toString(), fToast, context);

                                                                                setState(() {});
                                                                              },
                                                                              child: const Text("Yes"),
                                                                            ),
                                                                          ],
                                                                        );
                                                                      });
                                                                },
                                                                child:
                                                                    Image.asset(
                                                                  ImageConstant
                                                                      .chapter_delete,
                                                                  fit: BoxFit
                                                                      .cover,
                                                                  height: 35,
                                                                )),
                                                          ],
                                                        )
                                                      : Container(),
                                                  const SizedBox(
                                                    height: 8,
                                                  ),
                                                  GestureDetector(
                                                    onTap: () {
                                                      if (contentData[index]
                                                              .type ==
                                                          "text") {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder:
                                                                    (context) =>
                                                                        DetailLectureScreen(
                                                                          data: contentData[index]
                                                                              .url
                                                                              .toString(),
                                                                        )));
                                                      } else {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder: (context) => AttachmentFileScreen(
                                                                    url: contentData[
                                                                            index]
                                                                        .url
                                                                        .toString(),
                                                                    isShow:
                                                                        false)));
                                                      }
                                                    },
                                                    child: Container(
                                                      padding: const EdgeInsets
                                                              .symmetric(
                                                          horizontal: 15,
                                                          vertical: 5),
                                                      decoration: BoxDecoration(
                                                        borderRadius:
                                                            const BorderRadius
                                                                .only(
                                                          topLeft:
                                                              Radius.circular(
                                                                  15),
                                                          bottomLeft:
                                                              Radius.circular(
                                                                  15),
                                                        ),
                                                        color: Theme.of(context)
                                                            .primaryColor,
                                                      ),
                                                      child: const Text(
                                                        "View",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 14,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        );
                                      },
                                      separatorBuilder:
                                          (BuildContext context, int index) {
                                        return const SizedBox(
                                          height: 10,
                                        );
                                      },
                                    ),
                                  ),
                                ],
                              ),
                              Positioned(
                                bottom: 10,
                                right: 10,
                                child: InkWell(
                                  onTap: () async {
                                    await showDialog(
                                      context: context,
                                      builder: (BuildContext context) {
                                        return CreateContent(
                                          section_id: widget.section_id,
                                          lecture_id: widget.lecture_id,
                                          isEdit: false,
                                        );
                                      },
                                    );
                                  },
                                  child: Container(
                                      height: 50,
                                      width: 50,
                                      decoration: BoxDecoration(
                                        color: Theme.of(context).primaryColor,
                                        borderRadius: BorderRadius.circular(25),
                                      ),
                                      child:
                                          Image.asset(ImageConstant.add_icon)),
                                ),
                              ),
                            ],
                          ),
                        )
                      : Expanded(
                          child: Stack(
                            children: [
                              SizedBox(
                                height: double.infinity,
                                width: double.infinity,
                                child: Center(
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    crossAxisAlignment:
                                        CrossAxisAlignment.center,
                                    children: [
                                      Image.asset(
                                        ImageConstant.no_content,
                                        height: 150,
                                      ),
                                      const Text(
                                        "No Lectures Contents Available",
                                        style: TextStyle(
                                            fontSize: 14,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.grey),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                              Positioned(
                                bottom: 0,
                                right: 0,
                                child: InkWell(
                                  onTap: () async {
                                    await showDialog(
                                      context: context,
                                      builder: (BuildContext context) {
                                        return CreateContent(
                                          section_id: widget.section_id,
                                          lecture_id: widget.lecture_id,
                                          isEdit: false,
                                        );
                                      },
                                    );
                                  },
                                  child: Container(
                                      height: 50,
                                      width: 50,
                                      decoration: BoxDecoration(
                                        color: Theme.of(context).primaryColor,
                                        borderRadius: BorderRadius.circular(25),
                                      ),
                                      child: Image.asset(ImageConstant
                                          .add_icon) /*Icon(
                        Icons.add,
                        color: Colors.white,
                      ),*/
                                      ),
                                ),
                              ),
                            ],
                          ),
                        )
                  : Center(
                      child: CustomLoader(),
                    ),
            ],
          ),
        ),
      ),
    );
  }
}
