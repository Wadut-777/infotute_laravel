// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/widget/subject/Widget/staffAcademicSubjectDetails.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/chapter/widget/createChapter.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/lecture/TeacherLectureScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/status/selectStatusScreen.dart';
import 'package:infotute_app/models/Teacher/lms/flip/chapter/TeacherChapterResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/flip/teacherFlipProvider.dart';
import 'package:provider/provider.dart';
import 'package:readmore/readmore.dart';

class TeacherFlipChapterScreen extends StatefulWidget {
  TeacherFlipChapterScreen(
      {Key? key, required this.section_id, required this.subject_id})
      : super(key: key);
  String section_id;
  String subject_id;

  @override
  State<TeacherFlipChapterScreen> createState() =>
      _TeacherFlipChapterScreenState();
}

class _TeacherFlipChapterScreenState extends State<TeacherFlipChapterScreen> {
  late FToast fToast;
  late TeacherFlipProvider teacherFlipProvider;
  late DateTime currentDate = DateTime.now();
  String selectedRadio = '';
  bool switchValue = false;
  bool loading = false;
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchChapterData();
    super.initState();
  }
  // final getIt = GetIt.instance;

  Future<TeacherChapterResponse?> fetchChapterData() async {
    TeacherChapterResponse? chapterResponse = await context
        .read<TeacherFlipProvider>()
        .getFlipChapter(widget.section_id, widget.subject_id, fToast, context);
    return chapterResponse;
  }

  @override
  void didChangeDependencies() {
    log('TeacherFlipChapterScreen didChangeDependencies');
    log("REFRESH $refresh");
    // teacherFlipProvider = GetIt.
    context.watch<TeacherFlipProvider>().chapterResponse;

    if (refresh == true) {
      /**/
      // context
      //     .read<TeacherLmsProvider>()
      //     .changeStatus("chapter", "VEQvmXK", selectedRadio, fToast, context);

      context.read<TeacherFlipProvider>().getFlipChapter(
          widget.section_id, widget.subject_id, fToast, context);

      refresh = false;
    } else {}

    super.didChangeDependencies();
  }

  setSelectedRadio(String val) {
    selectedRadio = val;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherFlipProvider>();

    return provider.chapterResponse != null &&
            provider.chapterResponse.toString().isNotEmpty
        ? provider.chapterResponse!.chapters != null &&
                provider.chapterResponse!.chapters!.isNotEmpty
            ? Stack(
                children: [
                  Column(
                    children: [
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
                          itemCount: provider.chapterResponse!.chapters!.length,
                          itemBuilder: (context, index) {
                            final chapterData =
                                provider.chapterResponse!.chapters;
                            return Stack(
                              children: [
                                InkWell(
                                  onTap: () {
                                    Navigator.push(
                                        context,
                                        CustomRoute(
                                            builder: (context) =>
                                                TeacherLectureScreen(
                                                  section_id: widget.section_id,
                                                  chapter_id: chapterData[index]
                                                      .id
                                                      .toString(),
                                                  subject_id: widget.subject_id,

                                                )));
                                  },
                                  child: Material(
                                    elevation: 3,
                                    borderRadius: BorderRadius.circular(15),
                                    child: Container(
                                      decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(15),
                                        color: Colors.white,
                                      ),
                                      // padding: EdgeInsets.all(10),
                                      child: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Padding(
                                            padding: const EdgeInsets.fromLTRB(
                                                10, 10, 0, 10),
                                            child: Row(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.center,
                                              children: [
                                                Column(
                                                  children: [
                                                    Container(
                                                      height: 60,
                                                      width: 60,
                                                      decoration: BoxDecoration(
                                                        borderRadius:
                                                            BorderRadius
                                                                .circular(30),
                                                        image: DecorationImage(
                                                            image: AssetImage(
                                                                ImageConstant
                                                                    .flipClass),
                                                            fit: BoxFit.cover),
                                                      ),
                                                    ),
                                                    const SizedBox(
                                                      height: 10,
                                                    ),
                                                    InkWell(
                                                      onTap: () {
                                                        log("IAM HERE");
                                                        showDialog(
                                                            context: context,
                                                            builder:
                                                                (BuildContext
                                                                    context) {
                                                              return StatefulBuilder(
                                                                  builder: (context,
                                                                      setstate) {
                                                                return Dialog(
                                                                  backgroundColor:
                                                                      Colors
                                                                          .transparent,
                                                                  insetPadding: const EdgeInsets
                                                                          .symmetric(
                                                                      horizontal:
                                                                          16),
                                                                  child:
                                                                      GestureDetector(
                                                                    onTap: () {
                                                                      Focus.of(
                                                                              context)
                                                                          .unfocus();
                                                                    },
                                                                    child:
                                                                        Container(
                                                                      // height: MediaQuery.of(context).size.height * 1 / 1.2,
                                                                      decoration:
                                                                          BoxDecoration(
                                                                        borderRadius:
                                                                            BorderRadius.circular(20),
                                                                        color: Colors
                                                                            .white,
                                                                      ),
                                                                      child:
                                                                          SingleChildScrollView(
                                                                        child:
                                                                            Column(
                                                                          // mainAxisSize: MainAxisSize.max,
                                                                          crossAxisAlignment:
                                                                              CrossAxisAlignment.start,
                                                                          children: [
                                                                            Padding(
                                                                              padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
                                                                              child: Column(
                                                                                crossAxisAlignment: CrossAxisAlignment.start,
                                                                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                                                children: [
                                                                                  const Text("Select Status"),
                                                                                  const SizedBox(height: 20),
                                                                                  Row(
                                                                                    children: [
                                                                                      Radio(
                                                                                        value: /* "chapter" == 'chapter' ? */ "active" /*: "live",*/,
                                                                                        groupValue: selectedRadio,
                                                                                        onChanged: (value) {
                                                                                          print("object");
                                                                                          setstate(() {
                                                                                            selectedRadio = value!;
                                                                                          });
                                                                                        },
                                                                                      ),
                                                                                      Text(/*widget.name == 'chapter' ?*/ "Active" /*: "Live"*/),
                                                                                    ],
                                                                                  ),
                                                                                  Row(
                                                                                    children: [
                                                                                      Radio(
                                                                                        value: "draft",
                                                                                        groupValue: selectedRadio,
                                                                                        onChanged: (value) {
                                                                                          setstate(() {
                                                                                            selectedRadio = value!;
                                                                                          });
                                                                                        },
                                                                                      ),
                                                                                      const Text("Draft"),
                                                                                    ],
                                                                                  ),
                                                                                  Padding(
                                                                                    padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 30),
                                                                                    child: InkWell(
                                                                                      onTap: () async {
                                                                                        print("selected radio>>$selectedRadio");

                                                                                        setstate(() {
                                                                                          loading = true;
                                                                                          context.read<TeacherLmsProvider>().changeStatus("chapter", chapterData[index].id.toString(), selectedRadio, fToast, context);
                                                                                        });
                                                                                        context.read<TeacherFlipProvider>().getFlipChapter(widget.section_id, widget.subject_id, fToast, context);
                                                                                      },
                                                                                      child: Container(
                                                                                        height: 50,
                                                                                        decoration: BoxDecoration(
                                                                                          borderRadius: BorderRadius.circular(25),
                                                                                          color: ColorConstant.btnColor,
                                                                                        ),
                                                                                        child: const Center(
                                                                                            child: Text(
                                                                                          "Submit",
                                                                                          style: TextStyle(fontSize: 18, fontWeight: FontWeight.w500, color: Colors.black),
                                                                                        )),
                                                                                      ),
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
                                                                );
                                                              });
                                                              /*return SelectStatus(
                                                              selectedRadio:
                                                                  chapterData[
                                                                          index]
                                                                      .status
                                                                      .toString(),
                                                              onRadioSelected:
                                                                  setSelectedRadio,
                                                              name:
                                                                  'chapter',
                                                              id: chapterData[
                                                                      index]
                                                                  .id
                                                                  .toString(),
                                                            );*/
                                                            });
                                                      },
                                                      child: Container(
                                                        height: 40,
                                                        width: 70,
                                                        decoration:
                                                            BoxDecoration(
                                                          borderRadius:
                                                              BorderRadius
                                                                  .circular(15),
                                                          color: chapterData![
                                                                          index]
                                                                      .status
                                                                      .toString() ==
                                                                  'draft'
                                                              ? ColorConstant
                                                                  .btnColor
                                                              : Theme.of(
                                                                      context)
                                                                  .primaryColor,
                                                        ),
                                                        child: Center(
                                                          child: Text(
                                                            chapterData[index]
                                                                .status
                                                                .toString()
                                                                .replaceFirst(
                                                                    chapterData[index]
                                                                            .status
                                                                            .toString()[
                                                                        0],
                                                                    chapterData[
                                                                            index]
                                                                        .status
                                                                        .toString()[
                                                                            0]
                                                                        .toUpperCase()),
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                fontSize: 16,
                                                                color: Colors
                                                                    .white),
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
                                                        chapterData[index]
                                                            .title
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 16,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color:
                                                                Colors.black),
                                                        maxLines: 2,
                                                        // overflow: TextOverflow.ellipsis,
                                                        // softWrap: false,
                                                      ),
                                                      const SizedBox(
                                                        height: 10,
                                                      ),
                                                      ReadMoreText(chapterData[index]
                                                          .objective
                                                          .toString(),
                                                        trimLines: 4,
                                                        colorClickableText: Colors.blue,
                                                        trimMode: TrimMode.Line,
                                                        style: const TextStyle(
                                                            fontWeight:
                                                            FontWeight.w400,
                                                            fontSize: 16,
                                                            color: Colors.grey),
                                                        trimCollapsedText: 'Show more',
                                                        trimExpandedText: 'Show less',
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
                                                    onTap: () async {
                                                      await showDialog(
                                                        context: context,
                                                        builder: (BuildContext
                                                            context) {
                                                          return CreateChapter(
                                                            section_id: widget
                                                                .section_id,
                                                            subject_id: widget
                                                                .subject_id,
                                                            isEdit: true,
                                                            preFilledData:
                                                                chapterData[
                                                                    index],
                                                          );
                                                        },
                                                      );
                                                    },
                                                    child: Image.asset(
                                                      ImageConstant
                                                          .chapter_edit,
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
                                                            return StatefulBuilder(
                                                                builder: (context,
                                                                    setstate) {
                                                              return AlertDialog(
                                                                title: const Text(
                                                                    "Are you sure you want to delete?"),
                                                                actions: [
                                                                  TextButton(
                                                                    onPressed:
                                                                        () {
                                                                      Navigator.of(
                                                                              context)
                                                                          .pop(
                                                                              true);
                                                                    },
                                                                    child:
                                                                        const Text(
                                                                            "NO"),
                                                                  ),
                                                                  TextButton(
                                                                    onPressed:
                                                                        () {
                                                                      context.read<TeacherFlipProvider>().deleteChapter(
                                                                          widget
                                                                              .section_id,
                                                                          widget
                                                                              .subject_id,
                                                                          chapterData[index]
                                                                              .id
                                                                              .toString(),
                                                                          fToast,
                                                                          context).then((value){
                                                                        fetchChapterData();
                                                                      });

                                                                    },
                                                                    child: const Text(
                                                                        "Yes"),
                                                                  ),
                                                                ],
                                                              );
                                                            });
                                                          });
                                                    },
                                                    child: Image.asset(
                                                      ImageConstant
                                                          .chapter_delete,
                                                      fit: BoxFit.cover,
                                                      height: 35,
                                                    )),
                                              ],
                                            )
                                          : Container(),
                                      const SizedBox(
                                        height: 8,
                                      ),
                                      Container(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 15, vertical: 5),
                                        decoration: BoxDecoration(
                                          borderRadius: const BorderRadius.only(
                                            topLeft: Radius.circular(15),
                                            bottomLeft: Radius.circular(15),
                                          ),
                                          color: Theme.of(context).primaryColor,
                                        ),
                                        child: const Text(
                                          "Read",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w500,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            );
                          },
                          separatorBuilder: (BuildContext context, int index) {
                            return const SizedBox(
                              height: 20,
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
                            return CreateChapter(
                                section_id: widget.section_id,
                                subject_id: widget.subject_id,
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
                          child: Image.asset(ImageConstant.add_icon)),
                    ),
                  ),
                ],
              )
            : Stack(
                children: [
                  SizedBox(
                    height: double.infinity,
                    width: double.infinity,
                    child: Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          Image.asset(
                            ImageConstant.no_content,
                            height: 150,
                          ),
                          const Text(
                            "No Chapter Available",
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
                            return CreateChapter(
                                section_id: widget.section_id,
                                subject_id: widget.subject_id,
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
              )
        : Center(
            child: CustomLoader(),
          );
  }
}
