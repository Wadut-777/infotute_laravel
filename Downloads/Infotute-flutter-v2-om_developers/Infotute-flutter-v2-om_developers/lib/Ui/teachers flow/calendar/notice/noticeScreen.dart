import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/notice/widget/createNotice.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/Student/studentCalendarProvider.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:provider/provider.dart';
import '../../../../constant/data/teacherRepository.dart';
import '../../../../models/permissionCheck/PermissionCheckResponse.dart';

class NoticeScreen extends StatefulWidget {
  NoticeScreen({Key? key, required this.edit,required this.isNotice}) : super(key: key);
  bool edit;
  bool isNotice;

  @override
  State<NoticeScreen> createState() => _NoticeScreenState();
}

class _NoticeScreenState extends State<NoticeScreen> {
  late FToast fToast;
  int expandedIndex = -1;
  TeacherRepository teacherRepository = TeacherRepository();
  PermissionCheckResponse? _permissionCheckResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  void didChangeDependencies() {
    log('NoticeScreen didChangeDependencies');
    log("REFRESH $refresh");
    if (refresh == true) {
      context.read<StudentCalendarProvider>().noticeResponse; // oK
      refresh = false;
    } else {}
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StudentCalendarProvider>();

    return Expanded(
      child: Scaffold(
        body: provider.noticeResponse != null &&
                provider.noticeResponse.toString().isNotEmpty
            ? provider.noticeResponse!.calendar!.length != 0 &&
                    provider.noticeResponse!.calendar.toString().isNotEmpty
                ? ListView.separated(
                    shrinkWrap: true,
                    padding: const EdgeInsets.symmetric(
                        horizontal: 10, vertical: 15),
                    itemBuilder: (context, index) {
                      final noticeData = provider.noticeResponse!.calendar;
                      return Stack(
                        children: [
                          Container(
                            width: double.infinity,
                            padding: const EdgeInsets.fromLTRB(15, 25, 0, 15),
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(15),
                              color: const Color(0xffDEEEF7),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  "${FormatedDate.getMonthDate(noticeData![index].notices![0].start_date.toString())} - ${FormatedDate.getMonthDate(noticeData[index].notices![0].end_date.toString())}",
                                  style: TextStyle(
                                      fontSize: 20,
                                      fontWeight: FontWeight.w500,
                                      color: Theme.of(context).primaryColor),
                                ),
                                const SizedBox(
                                  height: 10,
                                ),
                                Text(
                                  noticeData[index]
                                      .notices![0]
                                      .title
                                      .toString(),
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 18,
                                      color: Colors.black),
                                ),
                                const SizedBox(
                                  height: 8,
                                ),
                                Row(
                                  children: [
                                    const Icon(
                                      Icons.circle,
                                      size: 10,
                                      color: Colors.red,
                                    ),
                                    const SizedBox(
                                      width: 5,
                                    ),
                                    Expanded(
                                      child: Text(
                                        noticeData[index]
                                            .notices![0]
                                            .description
                                            .toString(),
                                        style: const TextStyle(
                                            fontSize: 16,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.grey),
                                        maxLines: expandedIndex == index ? 10 : 3,
                                        softWrap: true,
                                        overflow: TextOverflow.ellipsis,
                                      ),
                                    ),
                                  ],
                                ),
                                noticeData[index]
                                            .notices![0]
                                            .attachment!
                                            .isNotEmpty &&
                                        noticeData[index]
                                                .notices![0]
                                                .attachment !=
                                            null
                                    ? Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.end,
                                        children: [
                                          InkWell(
                                            onTap: () {
                                              setState(() {
                                                if (expandedIndex == index) {
                                                  expandedIndex =
                                                      -1; // Collapse the details if already expanded
                                                } else {
                                                  expandedIndex =
                                                      index; // Expand the details of the tapped container
                                                }
                                              });
                                            },
                                            child: Container(
                                              padding:
                                                  const EdgeInsets.symmetric(
                                                      horizontal: 10,
                                                      vertical: 10),
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    const BorderRadius.only(
                                                  topLeft: Radius.circular(15),
                                                  bottomLeft:
                                                      Radius.circular(15),
                                                ),
                                                color: Theme.of(context)
                                                    .primaryColor,
                                              ),
                                              child: Text(
                                                expandedIndex == index
                                                    ? "Show Less"
                                                    : "Show More",
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 14,
                                                    color: Colors.white),
                                              ),
                                            ),
                                          ),
                                        ],
                                      )
                                    : Container(),
                                const SizedBox(
                                  height: 5,
                                ),
                                if (expandedIndex == index)
                                  Center(
                                    child: ElevatedButton(
                                      onPressed: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    AttachmentFileScreen(
                                                      url: noticeData[index]
                                                          .notices![0]
                                                          .attachment
                                                          .toString(),
                                                      isShow: true,
                                                    )));
                                      },
                                      style: ElevatedButton.styleFrom(
                                          backgroundColor:
                                              const Color(0xffA4D3E2),
                                          minimumSize: Size(
                                              MediaQuery.of(context)
                                                      .size
                                                      .width /
                                                  1.5,
                                              40)),
                                      child: const Text("ATTACHMENT"),
                                    ),
                                  ),
                                Row(
                                  children: [
                                    const Text(
                                      "Publish To:",
                                      style: TextStyle(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w400,
                                          color: Colors.black),
                                    ),
                                    const SizedBox(
                                      width: 2,
                                    ),
                                    Text(
                                      noticeData[index]
                                          .notices![0]
                                          .published_to
                                          .toString()
                                          .replaceAll(RegExp(r'[\[\]""]'), ''),
                                      style: const TextStyle(
                                          fontWeight: FontWeight.w400,
                                          fontSize: 14,
                                          color: Colors.black),
                                    ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                          Positioned(
                            top: 15,
                            right: 0,
                            child: Column(
                              children: [
                                widget.edit
                                    ? Row(
                                        children: [
                                          InkWell(
                                              onTap: () {
                                                print("object");
                                              },
                                              child: Image.asset(
                                                ImageConstant.chapter_edit,
                                                fit: BoxFit.cover,
                                                height: 35,
                                              )),
                                          const SizedBox(
                                            width: 10,
                                          ),
                                          InkWell(
                                              onTap: () {
                                                showDialog(
                                                    context: context,
                                                    builder: (context) {
                                                      return AlertDialog(
                                                        title: const Text(
                                                            "Are you sure you want to delete?"),
                                                        actions: [
                                                          TextButton(
                                                            onPressed: () {
                                                              Navigator.of(
                                                                      context)
                                                                  .pop(true);
                                                            },
                                                            child: const Text(
                                                                "NO"),
                                                          ),
                                                          TextButton(
                                                            onPressed: () {
                                                              context
                                                                  .read<
                                                                      TeacherCalendarProvider>()
                                                                  .deleteNotice(
                                                                      noticeData[
                                                                              index]
                                                                          .notices![
                                                                              0]
                                                                          .id
                                                                          .toString(),
                                                                      fToast,
                                                                      context);
                                                              setState(() {});
                                                            },
                                                            child: const Text(
                                                                "Yes"),
                                                          ),
                                                        ],
                                                      );
                                                    });
                                              },
                                              child: Image.asset(
                                                ImageConstant.chapter_delete,
                                                fit: BoxFit.cover,
                                                height: 35,
                                              )),
                                        ],
                                      )
                                    : Container(),
                                const SizedBox(
                                  height: 8,
                                ),
                                /* Container(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 15, vertical: 5),
                                  decoration:  BoxDecoration(
                                    borderRadius: const BorderRadius.only(
                                      topLeft: Radius.circular(15),
                                      bottomLeft: Radius.circular(15),
                                    ),
                                    color: Theme.of(context).primaryColor,
                                  ),
                                  child:  const Text(
                                    "View",
                                    style: TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 14,
                                        color: Colors.white
                                    ),
                                  ),
                                ),*/
                              ],
                            ),
                          ),
                        ],
                      );
                    },
                    separatorBuilder: (context, item) {
                      return const SizedBox(
                        height: 15,
                      );
                    },
                    itemCount: provider.noticeResponse!.calendar!.length)
                : Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      crossAxisAlignment: CrossAxisAlignment.center,
                      children: [
                        Image.asset(
                          ImageConstant.no_content,
                          height: 150,
                        ),
                        const Text(
                          "No Notice Available",
                          style: TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w500,
                              color: Colors.grey),
                        ),
                      ],
                    ),
                  )
            : Center(
                child: CustomLoader(),
              ),
        floatingActionButton: (!widget.isNotice)
            ? Container()
            : FloatingActionButton(
          backgroundColor: const Color(0xff0086C8),
          onPressed: () async {
                  await showDialog(
                    context: context,
                    builder: (BuildContext context) {
                      return const CreateNotice();
                    },
                  );
                },
                child: const Icon(
                  Icons.add,
                  size: 40,
                  color: Colors.white,
                ),
              ),
      ),
    );
  }
}
