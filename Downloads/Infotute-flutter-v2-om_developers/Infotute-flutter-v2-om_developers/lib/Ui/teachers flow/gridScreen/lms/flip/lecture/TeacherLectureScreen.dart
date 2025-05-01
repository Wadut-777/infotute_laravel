import 'dart:convert';
import 'dart:developer';
import 'dart:io';
import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/contentLecture/contentLectureScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/lecture/widget/createLecture.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/status/selectStatusScreen.dart';
import 'package:infotute_app/models/Teacher/lms/flip/lecture/TeacherLectureResponse.dart';
import 'package:badges/badges.dart' as badge;
import 'package:infotute_app/provider/teacher/lms/flip/teacherFlipProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../../../constant/service_constant.dart';
import '../../../../../../models/Teacher/TeacherResponse.dart';

class TeacherLectureScreen extends StatefulWidget {
  TeacherLectureScreen(
      {Key? key, required this.section_id, required this.chapter_id,required this.subject_id})
      : super(key: key);
  String section_id;
  String chapter_id;
  String subject_id;

  @override
  State<TeacherLectureScreen> createState() => _TeacherLectureScreenState();
}

class _TeacherLectureScreenState extends State<TeacherLectureScreen> {
  late FToast fToast;
  DateTime currentDate = DateTime.now();
  String selectedRadio = '';
  bool switchValue = false;
  TeacherResponse? teacherResponse;

  @override
  void initState() {
    log("TeacherLectureScreen....");
    fToast = FToast();
    fToast.init(context);
    fetchLectureData();
    fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    super.initState();
  }

  Future<TeacherLectureResponse?> fetchLectureData() async {
    TeacherLectureResponse? lectureResponse = await context
        .read<TeacherFlipProvider>()
        .getFlipLecture(widget.section_id, widget.chapter_id, fToast, context);
    return lectureResponse;
  }

  @override
  void didChangeDependencies() {
    log('TeacherLectureScreen didChangeDependencies');
    log("REFRESH $refresh");
    if (refresh == true) {
      context.read<TeacherFlipProvider>().getFlipLecture(
          widget.section_id, widget.chapter_id, fToast, context); // oK
      // context
      //     .read<TeacherLmsProvider>()
      //     .changeStatus(widget.name, widget.id, selectedRadio, fToast, context);

      refresh = false;
    } else {}
    super.didChangeDependencies();
  }

  setSelectedRadio(String val) {
    selectedRadio = val;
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
              provider.lectureResponse != null &&
                      provider.lectureResponse.toString().isNotEmpty
                  ? provider.lectureResponse!.lectures != null &&
                          provider.lectureResponse!.lectures!.isNotEmpty
                      ? Expanded(
                          child: Stack(
                            children: [
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    provider.lectureResponse!.subject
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
                                    "Chapter:  ${provider.lectureResponse!.chapterName.toString()}",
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
                                          .lectureResponse!.lectures!.length,
                                      itemBuilder: (context, index) {
                                        final lectureData =
                                            provider.lectureResponse!.lectures;
                                        return Stack(
                                          children: [
                                            InkWell(
                                              onTap: () {
                                                Navigator.push(
                                                    context,
                                                    CustomRoute(
                                                        builder: (context) =>
                                                            ContentLectureScreen(
                                                              section_id: widget
                                                                  .section_id,
                                                              lecture_id:
                                                                  lectureData[
                                                                          index]
                                                                      .id
                                                                      .toString(),
                                                            )));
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
                                                                10, 0, 0, 10),
                                                        child: Row(
                                                          crossAxisAlignment:
                                                              CrossAxisAlignment
                                                                  .center,
                                                          children: [
                                                            Column(
                                                              children: [
                                                                Container(
                                                                  height: 60,
                                                                  width: 60,
                                                                  decoration:
                                                                      BoxDecoration(
                                                                    borderRadius:
                                                                        BorderRadius.circular(
                                                                            30),
                                                                    image: DecorationImage(
                                                                        image: AssetImage(ImageConstant
                                                                            .flipClass),
                                                                        fit: BoxFit
                                                                            .cover),
                                                                  ),
                                                                ),
                                                                const SizedBox(
                                                                  height: 10,
                                                                ),
                                                                InkWell(
                                                                  onTap: () {
                                                                    showDialog(
                                                                        context:
                                                                            context,
                                                                        builder:
                                                                            (BuildContext
                                                                                context) {
                                                                          return SelectStatus(
                                                                            selectedRadio:
                                                                                lectureData[index].status.toString(),
                                                                            onRadioSelected:
                                                                                setSelectedRadio,
                                                                            name:
                                                                                'lecture',
                                                                            id: lectureData[index].id.toString(),
                                                                            section_id: widget.section_id,
                                                                            subject_id: widget.subject_id,
                                                                          );
                                                                        }).then((value) {
                                                                      fetchLectureData();
                                                                    });
                                                                    setState(
                                                                        () {});
                                                                  },
                                                                  child:
                                                                      Container(
                                                                    height: 40,
                                                                    width: 70,
                                                                    decoration:
                                                                        BoxDecoration(
                                                                      borderRadius:
                                                                          BorderRadius.circular(
                                                                              15),
                                                                      color: lectureData![index].status.toString() ==
                                                                              'draft'
                                                                          ? ColorConstant
                                                                              .btnColor
                                                                          : Theme.of(context)
                                                                              .primaryColor,
                                                                    ),
                                                                    child:
                                                                        Center(
                                                                      child:
                                                                          Text(
                                                                        lectureData[index]
                                                                            .status
                                                                            .toString()
                                                                            .replaceFirst(lectureData[index].status.toString()[0],
                                                                                lectureData[index].status.toString()[0].toUpperCase()),
                                                                        style: const TextStyle(
                                                                            fontWeight: FontWeight
                                                                                .w400,
                                                                            fontSize:
                                                                                16,
                                                                            color:
                                                                                Colors.white),
                                                                      ),
                                                                    ),
                                                                  ),
                                                                ),
                                                              ],
                                                            ),
                                                            const SizedBox(
                                                              width: 15,
                                                            ),
                                                            Expanded(
                                                              // flex: 4,
                                                              child: Column(
                                                                crossAxisAlignment:
                                                                    CrossAxisAlignment
                                                                        .start,
                                                                mainAxisAlignment:
                                                                    MainAxisAlignment
                                                                        .spaceBetween,
                                                                children: [
                                                                  AutoSizeText(
                                                                    lectureData[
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
                                                                  const SizedBox(
                                                                    height: 10,
                                                                  ),
                                                                  Text(
                                                                    lectureData[
                                                                            index]
                                                                        .description
                                                                        .toString()
                                                                        .replaceAll(
                                                                            RegExp(r'<[^>]*>'),
                                                                            ''),
                                                                    style: const TextStyle(
                                                                        fontWeight:
                                                                            FontWeight
                                                                                .w400,
                                                                        fontSize:
                                                                            16,
                                                                        color: Colors
                                                                            .grey),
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
                                                                      return CreateLecture(
                                                                        section_id:
                                                                            widget.section_id,
                                                                        chapter_id:
                                                                            widget.chapter_id,
                                                                        isEdit:
                                                                            true,
                                                                        preFilledDetail:
                                                                            lectureData[index],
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
                                                                                context.read<TeacherFlipProvider>().deleteLecture(widget.section_id, widget.chapter_id, lectureData[index].id.toString(), fToast, context);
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
                                                      Navigator.push(
                                                          context,
                                                          CustomRoute(
                                                              builder: (context) =>
                                                                  ContentLectureScreen(
                                                                    section_id:
                                                                        widget
                                                                            .section_id,
                                                                    lecture_id:
                                                                        lectureData[index]
                                                                            .id
                                                                            .toString(),
                                                                  )));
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
                                                        "Read",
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
                                        return CreateLecture(
                                            section_id: widget.section_id,
                                            chapter_id: widget.chapter_id,
                                            isEdit: false);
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
                                        "Let's Create a lecture",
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
                                        return CreateLecture(
                                            section_id: widget.section_id,
                                            chapter_id: widget.chapter_id,
                                            isEdit: false);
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
                  : const Center(
                      child: CustomLoader(),
                    ),
            ],
          ),
        ),
      ),
    );
  }
}
