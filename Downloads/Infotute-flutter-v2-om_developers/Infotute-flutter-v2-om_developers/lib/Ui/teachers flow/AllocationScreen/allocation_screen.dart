import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/provider/teacher/lms/student/TeacherLmsStudentProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:badges/badges.dart' as badge;
import '../../../constant/route/customRoute.dart';
import '../../../constant/service_constant.dart';
import '../../../models/Teacher/TeacherResponse.dart';
import '../../notification/notificationScreen.dart';

class AllocationScreen extends StatefulWidget {
  AllocationScreen(
      {Key? key, required this.section_id, required this.subject_id})
      : super(key: key);
  String section_id;
  String subject_id;

  @override
  State<AllocationScreen> createState() =>
      _AllocationScreenState();
}

class _AllocationScreenState extends State<AllocationScreen> {
  late FToast fToast;
  List? dataList;
  TeacherResponse? teacherResponse;
  int page = 1;
  final ScrollController _scrollController = ScrollController();
  bool isLoadingMore = false;

  @override
  void dispose() {
    _scrollController.dispose();
    super.dispose();
  }

  void _scrollListener() {
    if (_scrollController.position.pixels ==
        _scrollController.position.maxScrollExtent) {
      _loadMoreData();
    }
  }

  void _loadMoreData() {
    print("_loadMoreData");
    if (!isLoadingMore) {
      isLoadingMore = true;
      context
          .read<TeacherLmsStudentProvider>()
          .getAllStudentList(widget.section_id,widget.subject_id,page, fToast, context)
          .then((value) {
        setState(() {
          page++;
          isLoadingMore = false;
          dataList =
              value!.studentList!.map((item) => item.toJson()).toList() ?? [];
        });
      });
    }
  }

  Future<StudentSubjectResponse?> fetchStudentData() async {
    StudentSubjectResponse? studentSubjectResponse = await context
        .read<TeacherLmsStudentProvider>()
        .getAllStudentList(widget.section_id,widget.subject_id,page, fToast, context);
    return studentSubjectResponse;
  }
  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  @override
  initState() {
    fToast = FToast();
    fToast.init(context);
    fetTeacherInfo().then((value) {
      teacherResponse = value;
    });
    fetchStudentData().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          dataList =
              response.studentList!.map((item) => item.toJson()).toList() ?? [];
          page++;
        });
      }
    });
    _scrollController.addListener(_scrollListener);
    super.initState();
  }


  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherLmsStudentProvider>();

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
                  style: const TextStyle(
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
            const SizedBox(
              width: 10,
            ),
          ],
        ),
      body: Container(
          child: dataList != null
              ? dataList!.isNotEmpty
              ? ListView.separated(
                controller: _scrollController,
                shrinkWrap: true,
                itemCount: dataList!.length + 1,
                itemBuilder: (context, index) {
                  if (index == dataList!.length) {
                    if (page <=
                        (dataList?.length ?? 0) &&
                        !isLoadingMore) {
                      return const Padding(
                        padding: EdgeInsets.all(8.0),
                        child: Center(child: CustomLoader()),
                      );
                    } else {
                      return const SizedBox.shrink();
                    }
                  }
                  final studentData = provider
                      .studentSubjectResponse!.studentList![index];

                  return Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 8.0, vertical: 5.0),
                    child: Card(
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.fromLTRB(15, 16, 10, 5),
                        child: Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Container(
                              height: 40,
                              width: 40,
                              decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(30),
                                  image: studentData.studentImage != null &&
                                      studentData.studentImage
                                          .toString()
                                          .isNotEmpty
                                      ? DecorationImage(
                                      image: NetworkImage(studentData
                                          .studentImage
                                          .toString()),
                                      fit: BoxFit.cover)
                                      : DecorationImage(
                                      image: AssetImage(
                                          ImageConstant.student),
                                      fit: BoxFit.cover)),
                            ),
                            const SizedBox(
                              width: 5,
                            ),
                            Expanded(
                              child: Column(
                                crossAxisAlignment:
                                CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    studentData.studentName.toString(),
                                    style: const TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.black),
                                  ),
                                  InkWell(
                                    onTap: () {
                                      _makingPhoneCall(studentData
                                          .studentPhone
                                          .toString());
                                    },
                                    child: Row(
                                      crossAxisAlignment:
                                      CrossAxisAlignment.center,
                                      mainAxisAlignment:
                                      MainAxisAlignment.start,
                                      children: [
                                        Image.asset(
                                          ImageConstant.phone,
                                          fit: BoxFit.cover,
                                          height: 15,
                                        ),
                                        Padding(
                                          padding: const EdgeInsets.only(left: 8.0),
                                          child: Text(
                                            studentData.studentPhone
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w500,
                                                fontSize: 12,
                                                color: Colors.black54),
                                          ),
                                        )
                                      ],
                                    ),
                                  ),
                                  Row(
                                    crossAxisAlignment:
                                    CrossAxisAlignment.center,
                                    mainAxisAlignment:
                                    MainAxisAlignment.start,
                                    children: [
                                      const Text(
                                        "Unique id : ",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 15,
                                            color: Colors.black54),
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.only(left: 8.0),
                                        child: Text(
                                          studentData.studentUniqueId
                                              .toString(),
                                          style: const TextStyle(
                                              fontWeight: FontWeight.bold,
                                              fontSize: 15,
                                              color: Colors.black54),
                                        ),
                                      )
                                    ],
                                  ),
                                  Row(
                                    mainAxisAlignment:
                                    MainAxisAlignment.end,
                                    children: [
                                      InkWell(
                                          onTap: () async {
                                            await context
                                                .read<TeacherLmsStudentProvider>()
                                                .assignRemoveAllocate(studentData.studentUniqueId!,widget.section_id,widget.subject_id,"mil",studentData.assigned == "0" ? "add" : "remove", fToast, context).then((value) {
                                                  setState(() {
                                                    if(studentData.assigned == "0") {
                                                      studentData.assigned = "1";
                                                    }else{
                                                      studentData.assigned = "0";
                                                    }
                                                    page = 1;
                                                  });
                                            });
                                          },
                                          child: Text(
                                            studentData.assigned == "0"? "Assign" : "UnAssign",
                                            style: TextStyle(
                                              color: Theme.of(context)
                                                  .primaryColor,
                                              fontSize: 15,
                                            ),
                                          ))
                                    ],
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  );
                },
                separatorBuilder: (BuildContext context, int index) {
                  return const SizedBox(
                    height: 1,
                  );
                },
              )
              : SizedBox(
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
                    "No Student Available",
                    style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w500,
                        color: Colors.grey),
                  ),
                ],
              ),
            ),
          )
              : const Center(
            child: CustomLoader(),
          )
      )
    );
  }

  _makingPhoneCall(String phone) async {
    var url = Uri.parse("tel:$phone");
    if (await canLaunchUrl(url)) {
      await launchUrl(url);
    } else {
      throw 'Could not launch $url';
    }
  }
}
