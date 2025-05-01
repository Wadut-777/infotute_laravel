import 'dart:convert';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/coscholastic/co_scholastic.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/subjectDetailScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/ratingBar/starDisplay.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:infotute_app/models/Teacher/lms/LmsClassesResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../../../constant/service_constant.dart';
import 'package:badges/badges.dart' as badge;

class TeacherLmsScreen extends StatefulWidget {
  const TeacherLmsScreen({Key? key}) : super(key: key);

  @override
  State<TeacherLmsScreen> createState() => _TeacherLmsScreenState();
}

class _TeacherLmsScreenState extends State<TeacherLmsScreen> {
  late FToast fToast;
  TeacherLmsProvider provider = TeacherLmsProvider();
  List<Classes> dropdownClass = [];
  Classes? selectedClass;
  Sections? selectedSession;
  Details teacherDetails = Details();
  TeacherResponse? teacherResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetTeacherInfo().then((value) {
      teacherResponse = value;
      teacherDetails = value!.teacher!.details!;
      fetchClasses();
    });

    super.initState();
  }

  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  void fetchClasses() async {
    LmsClassesResponse? response =
        await provider.getLmsClasses(fToast, context);

    // Check if categories are available
    if (response != null) {
      dropdownClass = response.classes!;
      setState(() {});
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherLmsProvider>();

    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ),
        elevation: 0,
        actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => NotificationScreen(isShow: true)));
            },
            icon: teacherResponse != null &&
                    teacherResponse!.teacher!.pushNotificationCount != null &&
                    teacherResponse!.teacher!.pushNotificationCount != "0"
                ? badge.Badge(
                    // Use the value of push_notification_count from the parentResponse to set the badge count
                    badgeContent: Text(
                      teacherResponse!.teacher!.pushNotificationCount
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
                    position: badge.BadgePosition.topEnd(top: -8, end: -8),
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
            alignment: Alignment.topCenter,
            children: [
              Container(
                height: 150,
                width: double.infinity,
                decoration: BoxDecoration(
                  image: DecorationImage(
                    image: AssetImage(
                      ImageConstant.studentBg,
                    ),
                    fit: BoxFit.cover,
                  ),
                ),
              ),
              Positioned(
                top: 0,
                left: 0,
                right: 0,
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(15, 0, 0, 10),
                  child: Column(
                    children: [
                      Row(
                        children: [
                          Container(
                            height: 70,
                            width: 70,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(35),
                              // color: Colors.grey,
                              border: Border.all(color: Colors.white, width: 2),
                              image: teacherDetails.teacherPhoto != null &&
                                      teacherDetails.teacherPhoto
                                          .toString()
                                          .isNotEmpty
                                  ? DecorationImage(
                                      image: NetworkImage(teacherDetails
                                          .teacherPhoto
                                          .toString()),
                                      fit: BoxFit.cover)
                                  : DecorationImage(
                                      image: AssetImage(ImageConstant.teacher),
                                      fit: BoxFit.cover,
                                      alignment: Alignment.centerLeft),
                            ),
                          ),
                          const SizedBox(
                            width: 10,
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                "Hello",
                                style: TextStyle(
                                    fontWeight: FontWeight.w400,
                                    fontSize: 16,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              Text(
                                "${teacherDetails.teacherFirstName.toString()} ${teacherDetails.teacherLastName.toString()}",
                                style: const TextStyle(
                                    fontWeight: FontWeight.w400,
                                    fontSize: 16,
                                    color: Colors.white),
                              ),
                            ],
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      Row(
                        children: [
                          Container(
                            width: 160,
                            height: 40,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(10),
                            ),
                            padding: const EdgeInsets.symmetric(horizontal: 10),
                            child: DropdownButton<Classes>(
                                underline: Container(),
                                isExpanded: true,
                                value: selectedClass,
                                hint: Center(
                                    child: Text(
                                  selectedClass != null
                                      ? selectedClass!.className.toString()
                                      : 'Class',
                                  style:
                                      const TextStyle(color: Color(0xffF2AE2C)),
                                )),
                                style: const TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w400,
                                    color: Color(0xffF2AE2C)),
                                items: dropdownClass.map((Classes classes) {
                                  return DropdownMenuItem<Classes>(
                                    value: classes,
                                    child: Text(classes.className.toString()),
                                  );
                                }).toList(),
                                onChanged: (Classes? newValue) {
                                  if (newValue != null) {
                                    selectedClass = newValue;
                                    selectedSession = null;
                                    setState(() {});
                                  }
                                }),
                          ),
                          const SizedBox(
                            width: 15,
                          ),
                          Container(
                            width: 130,
                            height: 40,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(10),
                            ),
                            padding: const EdgeInsets.symmetric(horizontal: 10),
                            child: IgnorePointer(
                              ignoring: selectedClass == null,
                              child: DropdownButton<Sections>(
                                  underline: Container(),
                                  isExpanded: true,
                                  value: selectedSession,
                                  hint: const Center(
                                      child: Text(
                                    'Section',
                                    style: TextStyle(color: Color(0xffF2AE2C)),
                                  )),
                                  style: const TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w400,
                                      color: Color(0xffF2AE2C)),
                                  items: selectedClass?.sections
                                          ?.map((Sections section) {
                                        return DropdownMenuItem<Sections>(
                                          value: section,
                                          child: Text(section.code.toString()),
                                        );
                                      }).toList() ??
                                      [],
                                  onChanged: (Sections? newValue) {
                                    setState(() {
                                      selectedSession = newValue;
                                      context
                                          .read<TeacherLmsProvider>()
                                          .getLmsSubjects(
                                              selectedSession!.id.toString(),
                                              fToast,
                                              context);
                                    });
                                  }),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                    ],
                  ),
                ),
              ),
              if (selectedClass != null && selectedSession != null)
                GestureDetector(
                  onTap: () {
                    Navigator.push(
                        context,
                        CustomRoute(
                            builder: (context) => CoScholasticScreen(
                                  section_id: selectedSession!.id!,
                                )));
                  },
                  child: Align(
                    alignment: Alignment.centerRight,
                    child: Padding(
                      padding: const EdgeInsets.fromLTRB(15, 135, 10, 10),
                      child: Container(
                        alignment: Alignment.center,
                        height: 35,
                        width: 150,
                        decoration: BoxDecoration(
                            color: Colors.amber.shade600,
                            borderRadius: BorderRadius.circular(20)),
                        child: const Text(
                          "Co scholastic",
                          style: TextStyle(fontWeight: FontWeight.bold),
                        ),
                      ),
                    ),
                  ),
                )
            ],
          ),
          selectedClass != null && selectedSession != null
              ? provider.subjectsResponse != null &&
                      provider.subjectsResponse.toString().isNotEmpty
                  ? Expanded(
                      child: ListView.separated(
                        padding: const EdgeInsets.symmetric(horizontal: 8),
                        shrinkWrap: true,
                        itemCount: provider.subjectsResponse!.subjects!.length,
                        itemBuilder: (context, index) {
                          final subjectData =
                              provider.subjectsResponse!.subjects![index];
                          return InkWell(
                            onTap: () {
                              Navigator.push(
                                  context,
                                  CustomRoute(
                                      builder: (context) => SubjectDetailScreen(
                                            subjects: subjectData,
                                            teacherName:
                                                "${teacherDetails.teacherFirstName.toString()} ${teacherDetails.teacherLastName.toString()}",
                                            sectionId:
                                                selectedSession!.id.toString(),
                                            class_id: provider
                                                .subjectsResponse!.classId
                                                .toString(),
                                            electiveName: subjectData
                                                .subjectType
                                                .toString(),
                                          )));
                            },
                            child: Card(
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15),
                              ),
                              color: Colors.white,
                              elevation: 3,
                              child: Padding(
                                padding: const EdgeInsets.all(10),
                                child: Column(
                                  children: [
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.start,
                                      children: [
                                        Column(
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceBetween,
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              subjectData.subjectType
                                                  .toString(),
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 18,
                                                  color:
                                                      ColorConstant.btnColor),
                                            ),
                                            const SizedBox(
                                              height: 15,
                                            ),
                                            Container(
                                              height: 80,
                                              width: 80,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(40),
                                                image: subjectData.image !=
                                                            null &&
                                                        subjectData.image
                                                            .toString()
                                                            .isNotEmpty
                                                    ? DecorationImage(
                                                        image: NetworkImage(
                                                            subjectData.image
                                                                .toString()),
                                                        fit: BoxFit.cover)
                                                    : DecorationImage(
                                                        image: AssetImage(
                                                            ImageConstant
                                                                .openBook),
                                                        fit: BoxFit.cover),
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          width: 8,
                                        ),
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Center(
                                                  child: AutoSizeText(
                                                subjectData.name.toString(),
                                                style: const TextStyle(
                                                    fontSize: 22,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.black),
                                                maxLines: 1,
                                              )),
                                              const SizedBox(
                                                height: 10,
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
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .discussion_icon,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.discussions.toString()} Discussions",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .flipClass,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.contents.toString()} Contents",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .homework_icon,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.homeworks.toString()} Homeworks",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .workShop_icon,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.workshops.toString()} Workshop",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    width: 8,
                                                  ),
                                                  Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .start,
                                                    children: [
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant.text,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.assignments.toString()} Assignments",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .quiz_icon,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.quizzes.toString()} Quizzes",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .student_icon,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.students.toString()} Students",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 5,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Image.asset(
                                                            ImageConstant
                                                                .flipAssignment_icon,
                                                            fit: BoxFit.cover,
                                                            height: 15,
                                                          ),
                                                          const SizedBox(
                                                            width: 3,
                                                          ),
                                                          Text(
                                                            "${subjectData.assessments.toString()} Gradings",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .black),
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
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                    Row(
                                      children: [
                                        Text(
                                            "${subjectData.badges.toString().isNotEmpty ? subjectData.badges.toString() : "0"} Badges"),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        Text(
                                            "${subjectData.certificates != null && subjectData.certificates.toString().isNotEmpty ? subjectData.certificates.toString() : "0"} Certificates"),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        Text(
                                          "Rating:",
                                          style: TextStyle(
                                              color: Theme.of(context)
                                                  .primaryColor),
                                        ),
                                        // StarDisplay(value: int.parse(subjectData.rating.toString()),)
                                        const StarDisplay(),
                                      ],
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                        separatorBuilder: (BuildContext context, int index) {
                          return const SizedBox(
                            height: 15,
                          );
                        },
                      ),
                    )
                  : Expanded(
                      child: Center(
                      child: CustomLoader(),
                    ))
              : Center(
                  child: Padding(
                    padding: EdgeInsets.only(
                        top: MediaQuery.of(context).size.height * 1 / 3),
                    child: const Text(
                      "Select Your option from above",
                      style: TextStyle(
                          fontWeight: FontWeight.w700,
                          fontSize: 18,
                          color: Colors.black54),
                    ),
                  ),
                ),
        ],
      ),
    );
  }
}
