// ignore_for_file: prefer_const_constructors, sort_child_properties_last

import 'dart:developer';
import 'package:badges/badges.dart' as badge;
import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_debouncer/flutter_debouncer.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/MyComplains/widget/createComplain.dart';
import 'package:infotute_app/Ui/widgets/search_widget.dart';
import 'package:infotute_app/constant/button/customBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/student/StudentComplainResponse.dart';
import 'package:infotute_app/models/student/StudentComplainResponse.dart' as complain;
import 'package:infotute_app/models/student/StudentComplainSearchResponse.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:infotute_app/provider/Student/studentComplainProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

class MyComplainScreen extends StatefulWidget {
  const MyComplainScreen({Key? key}) : super(key: key);
  static String routeName = 'MyComplainScreen';

  @override
  State<MyComplainScreen> createState() => _MyComplainScreenState();
}

class _MyComplainScreenState extends State<MyComplainScreen> {
  late FToast fToast;
  ParentResponse? parentResponse;
  List<Students>? students;
  Students? _selectedStudent;
  List<Map<String, dynamic>> dataList = [];
  bool isPressed = false;
  TextEditingController searchController = TextEditingController();
  final Debouncer _debouncer = Debouncer();
  String selectedButton = 'all';

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          students = parentResponse!.students;
          _selectedStudent = students![0];
          fetchComplain().then((complainData) {
            dataList = complainData!.all_complain_list!
                    .map((item) => item.toJson())
                    .toList() ??
                [];
            setState(() {});
          });
          /*  context
              .read<StudentComplainProvider>()
              .getStudentComplain(_selectedStudent!.unique_id.toString(), fToast,context)
              .then((complainData) {
            dataList = complainData?.all_complain_list
                ?.map((item) => item.toJson())
                .toList() ??
                [];
            setState(() {}); // Trigger a rebuild to show the data
          }).catchError((error) => print('Error: $error'));*/
        });
      }
    });
    super.initState();
  }

  @override
  void didChangeDependencies() {
    log('VAlue $refresh');

    print('fetchParentInfo didChangeDependencies');
    if (refresh == true) {
      fetchComplain().then((complainData) {
        dataList = complainData!.all_complain_list!
                .map((item) => item.toJson())
                .toList() ??
            [];
        setState(() {});
      });
      refresh = false;
    } else {}
    /*   fetchComplain();
    fetchParentInfo();
    dataList;*/
    super.didChangeDependencies();
  }

  Future<ParentResponse?> fetchParentInfo() async {
    ParentResponse? response = await context
        .read<ParentDashboardProvider>()
        .getParentInfo(fToast, context);
    return response;
  }

  int selectedButtonIndex = -1;

  Future<StudentComplainResponse?> fetchComplain() async {
    print('fetchComplain didChangeDependencies');

    StudentComplainResponse? response = await context
        .read<StudentComplainProvider>()
        .getStudentComplain(
            _selectedStudent!.unique_id.toString(), fToast, context);
    return response;
  }

  Future<StudentComplainSearchResponse?> fetchSearchComplain(
      String searchValue) async {
    StudentComplainSearchResponse? response = await context
        .read<StudentComplainProvider>()
        .getSearchComplain(searchValue, fToast, context);
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<StudentComplainProvider>();

    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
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
            const SizedBox(
              width: 10,
            ),
          ],
        ),
        floatingActionButton: FloatingActionButton(
          onPressed: () {
            createComplain(context);
          },
          backgroundColor: const Color(0xff0086C8),
          child: const Icon(
            Icons.add,
            color: Colors.black,
          ),
        ),
        body: _selectedStudent != null && _selectedStudent.toString().isNotEmpty
            ? Padding(
                padding: const EdgeInsets.fromLTRB(10, 10, 10, 10),
                child: Column(
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const Text(
                              "Complain",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 25,
                                  color: Colors.white),
                            ),
                            if (parentResponse!.students!.length > 1)
                              PopupMenuButton<Students>(
                                offset: const Offset(0, -15),
                                onSelected: (student) {
                                  setState(() {
                                    _selectedStudent = student;
                                  });
                                },
                                color: Colors.transparent,
                                itemBuilder: (context) {
                                  return students!.map((student) {
                                    return PopupMenuItem<Students>(
                                      value: student,
                                      padding: EdgeInsets.zero,
                                      child: Column(
                                        children: [
                                          Container(
                                            color:
                                                Theme.of(context).primaryColor,
                                            child: Row(
                                              children: [
                                                Padding(
                                                  padding: const EdgeInsets
                                                          .symmetric(
                                                      vertical: 5,
                                                      horizontal: 8),
                                                  child: Container(
                                                    height: 25,
                                                    width: 25,
                                                    decoration: BoxDecoration(
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                              12),
                                                      border: Border.all(
                                                          color: Colors.white,
                                                          width: 1),
                                                      image: student.details!
                                                                      .student_photo
                                                                      .toString() !=
                                                                  null &&
                                                              student.details!
                                                                      .student_photo
                                                                      .toString()
                                                                      .isNotEmpty ==
                                                                  true
                                                          ? DecorationImage(
                                                              image: NetworkImage(student
                                                                  .details!
                                                                  .student_photo
                                                                  .toString()),
                                                              fit: BoxFit.cover,
                                                              alignment: Alignment
                                                                  .center)
                                                          : DecorationImage(
                                                              image: AssetImage(
                                                                  ImageConstant.student.toString()),
                                                              fit: BoxFit.cover),
                                                    ),
                                                  ),
                                                ),
                                                Expanded(
                                                  child: Text(
                                                    "${student.details!.student_first_name.toString()[0]} ${student.details!.student_last_name.toString()[0]}",
                                                    style: const TextStyle(
                                                        fontWeight:
                                                            FontWeight.w400,
                                                        fontSize: 16,
                                                        color: Colors.black),
                                                  ),
                                                ),
                                              ],
                                            ),
                                          ),
                                          const SizedBox(
                                            height: 3,
                                          ),
                                        ],
                                      ),
                                    );
                                  }).toList();
                                },
                                child: Container(
                                  height: 35,
                                  width: 100,
                                  decoration: BoxDecoration(
                                    color: Theme.of(context).primaryColor,
                                    borderRadius: BorderRadius.circular(5),
                                  ),
                                  child: Row(
                                    children: [
                                      Padding(
                                        padding: const EdgeInsets.all(5),
                                        child: Container(
                                          height: 25,
                                          width: 25,
                                          decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(12),
                                            border: Border.all(
                                                color: Colors.white, width: 1),
                                            image: _selectedStudent?.details!
                                                            .student_photo
                                                            .toString() !=
                                                        null &&
                                                    _selectedStudent?.details!
                                                            .student_photo
                                                            .toString()
                                                            .isNotEmpty ==
                                                        true
                                                ? DecorationImage(
                                                    image: NetworkImage(
                                                        _selectedStudent!
                                                            .details!
                                                            .student_photo
                                                            .toString()),
                                                    fit: BoxFit.cover,
                                                    alignment: Alignment.center)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.student
                                                            .toString()),
                                                    fit: BoxFit.cover),
                                          ),
                                        ),
                                      ),
                                      Expanded(
                                        child: Text(
                                          "${_selectedStudent?.details!.student_first_name.toString()[0] ?? ''} ${_selectedStudent?.details!.student_last_name.toString()[0] ?? ''}",
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 16,
                                              color: Colors.white),
                                        ),
                                      ),
                                      Container(
                                        width: 2,
                                        color: const Color(0xffe5e5e5),
                                      ),
                                      const Icon(Icons.keyboard_arrow_down,
                                          color: Colors.white),
                                    ],
                                  ),
                                ),
                              ),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Text(
                          "Class: ${_selectedStudent!.class_details!.name.toString()}  Section: ${_selectedStudent!.section_details!.name.toString()}",
                          style: const TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w400,
                              color: Colors.white),
                        ),
                      ],
                    ),
                    const SizedBox(
                      height: 35,
                    ),
                    SearchWidget.searchWidget(context, "Search Complains", searchController, searchController.text, () {
                      searchController.clear();
                      setState(() {});
                      fetchComplain().then((complainData) {
                        dataList = complainData?.all_complain_list
                            ?.map((item) => item.toJson())
                            .toList() ??
                            [];
                        setState(() {});
                      });
                    }, (value) { _debouncer.debounce(const Duration(milliseconds: 500),
                            () {
                          FocusScope.of(context).unfocus();
                          if (value != null && value.isNotEmpty) {
                            fetchSearchComplain(value).then((searchData) {
                              dataList = searchData?.allComplainList
                                  ?.map((item) => item.toJson())
                                  .toList() ??
                                  [];
                              setState(() {});
                              if (kDebugMode) {
                                print("datalist>>$dataList");
                              }
                            });
                          } else {
                            Focus.of(context).unfocus();
                          }
                        }); }, (p1) { }),
                    /*TextFormField(
                      controller: searchController,
                      decoration: InputDecoration(
                        hintText: "Search Complains",
                        hintStyle: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                        border: OutlineInputBorder(
                          borderSide: BorderSide.none,
                          borderRadius: BorderRadius.circular(30),
                        ),
                        filled: true,
                        fillColor: const Color(0xffCDCDCD),
                        prefixIcon: const Icon(
                          Icons.search,
                          color: Colors.white,
                          size: 30,
                        ),
                        suffixIcon: searchController.text.isNotEmpty
                            ? InkWell(
                                onTap: () {
                                  searchController.clear();
                                  setState(() {});
                                  fetchComplain().then((complainData) {
                                    dataList = complainData?.all_complain_list
                                            ?.map((item) => item.toJson())
                                            .toList() ??
                                        [];
                                    setState(() {});
                                  });
                                },
                                child: const Icon(Icons.close),
                              )
                            : null,
                      ),
                      style: const TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 18,
                          color: Colors.black),
                      onChanged: (value) {
                        _debouncer.debounce(const Duration(milliseconds: 500),
                            () {
                          FocusScope.of(context).unfocus();
                          if (value != null && value.isNotEmpty) {
                            fetchSearchComplain(value).then((searchData) {
                              dataList = searchData?.allComplainList
                                      ?.map((item) => item.toJson())
                                      .toList() ??
                                  [];
                              setState(() {});
                              if (kDebugMode) {
                                print("datalist>>$dataList");
                              }
                            });
                          } else {
                            Focus.of(context).unfocus();
                          }
                        });
                      },
                    ),*/
                    const SizedBox(
                      height: 20,
                    ),
                    provider.complainResponse != null &&
                            provider.complainResponse.toString().isNotEmpty
                        ? Expanded(
                            child: Column(
                              children: [
                                SingleChildScrollView(
                                  scrollDirection: Axis.horizontal,
                                  child: Row(
                                    children: [
                                      CustomBadgeButton(
                                        text: "All",
                                        badgeValue: provider
                                            .complainResponse!.total
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                            'all',
                                            provider.complainResponse!
                                                .all_complain_list!
                                                .map((item) => item.toJson())
                                                .toList(),
                                          );
                                          setState(() {
                                            selectedButton =
                                                'all'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'all',
                                        // selected: isButton1Selected,
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "Pending",
                                        badgeValue: provider
                                            .complainResponse!.pending
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                              'pending',
                                              provider.complainResponse!
                                                  .pending_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'pending'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'pending',
                                        // selected: isButton2Selected,
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "New",
                                        badgeValue: provider
                                            .complainResponse!.newComplain
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                              'new',
                                              provider.complainResponse!
                                                  .new_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'new'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'new',
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "Progress",
                                        badgeValue: provider
                                            .complainResponse!.progress
                                            .toString(),
                                        onPressed: () {
                                          if (kDebugMode) {
                                            print("progress..");
                                          }
                                          handleButtonPressed(
                                              'progress',
                                              provider.complainResponse!
                                                  .progress_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'progress'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'progress',
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "Review",
                                        badgeValue: provider.complainResponse!
                                            .review_complain_list!.length
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                              'review',
                                              provider.complainResponse!
                                                  .review_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'review'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'review',
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "Resolved",
                                        badgeValue: provider
                                            .complainResponse!.resolved
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                              'resolved',
                                              provider.complainResponse!
                                                  .resolved_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'resolved'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'resolved',
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "Reopen",
                                        badgeValue: provider.complainResponse!
                                            .reopen_complain_list!.length
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                              'reopen',
                                              provider.complainResponse!
                                                  .reopen_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'reopen'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'reopen',
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      CustomBadgeButton(
                                        text: "Closed",
                                        badgeValue: provider.complainResponse!
                                            .closed_complain_list!.length
                                            .toString(),
                                        onPressed: () {
                                          handleButtonPressed(
                                              'closed',
                                              provider.complainResponse!
                                                  .closed_complain_list!
                                                  .map((item) => item.toJson())
                                                  .toList());
                                          setState(() {
                                            selectedButton =
                                                'closed'; // Update selected button status
                                          });
                                        },
                                        selected: selectedButton == 'closed',
                                      ),
                                    ],
                                  ),
                                ),
                                const SizedBox(
                                  height: 20,
                                ),
                                Expanded(
                                  child: dataList.isNotEmpty &&
                                          dataList.isNotEmpty
                                      ? ListView.separated(
                                          padding: EdgeInsets.zero,
                                          shrinkWrap: true,
                                          itemCount: dataList.length,
                                          itemBuilder: (context, index) {
                                            log("ssssssss ${dataList}");
                                            final item = dataList[index];
                                            log("RRR ${item['status']}");
                                            return InkWell(
                                              onTap: () {
                                                _showComplainDetail(
                                                    context, item);
                                              },
                                              child: Container(
                                                decoration: BoxDecoration(
                                                  color:
                                                      const Color(0xffD6D6D6),
                                                  borderRadius:
                                                      BorderRadius.circular(15),
                                                ),
                                                padding: EdgeInsets.only(
                                                  left: 15,
                                                  bottom: 15,
                                                ),
                                                // padding:
                                                //     const EdgeInsets.fromLTRB(
                                                //         10, 15, 8, 10),
                                                child: Column(
                                                  crossAxisAlignment:
                                                      CrossAxisAlignment.start,
                                                  mainAxisAlignment:
                                                      MainAxisAlignment
                                                          .spaceBetween,
                                                  children: [
                                                    Stack(
                                                      children: [
                                                        ClipRect(
                                                          child: Container(
                                                            // height: 30,
                                                            margin:
                                                                const EdgeInsets
                                                                        .only(
                                                                    // left: 10.0,

                                                                    bottom: 60),
                                                            child: Banner(
                                                                message:
                                                                    "${item['status']}",
                                                                color: (item[
                                                                            'status'] ==
                                                                        "pending")
                                                                    ? Colors.red
                                                                    : (item['status'] ==
                                                                                "progress" ||
                                                                            item['status'] ==
                                                                                "resolved")
                                                                        ? Colors
                                                                            .deepOrangeAccent
                                                                            .withOpacity(
                                                                                0.9)
                                                                        : Colors
                                                                            .redAccent,
                                                                textStyle:
                                                                    TextStyle(
                                                                        fontSize:
                                                                            12),
                                                                child:
                                                                    Container(
                                                                        // height:
                                                                        //     20,
                                                                        width:
                                                                            30),
                                                                // child: Padding(
                                                                //   padding:
                                                                //       EdgeInsets.all(8.0),
                                                                // ),
                                                                location:
                                                                    BannerLocation
                                                                        .topEnd),
                                                            alignment: Alignment
                                                                .topRight,
                                                          ),
                                                          clipBehavior:
                                                              Clip.antiAlias,
                                                        ),
                                                        Row(
                                                          children: [
                                                            const Text(
                                                              "Complain No:",
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w700,
                                                                  fontSize: 16,
                                                                  color: Colors
                                                                      .black),
                                                            ),
                                                            const SizedBox(
                                                              width: 3,
                                                            ),
                                                            Text(
                                                              item[
                                                                  'complain_unique_id'],
                                                              style: const TextStyle(
                                                                  fontSize: 14,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w700,
                                                                  color: Colors
                                                                      .black),
                                                            ),
                                                          ],
                                                        ),
                                                        const SizedBox(
                                                            height: 10),

                                                        // SizedBox(height: 50),
                                                      ],
                                                      alignment:
                                                          Alignment.center,
                                                    ),
                                                    // const SizedBox(height: 10),
                                                    Row(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      children: [
                                                        const Text(
                                                          "Title: ",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w700,
                                                              fontSize: 16,
                                                              color:
                                                                  Colors.black),
                                                        ),
                                                        Expanded(
                                                          child: AutoSizeText(
                                                            item['title'],
                                                            style:
                                                                const TextStyle(
                                                                    /*fontWeight:
                                                                    FontWeight
                                                                        .w500,*/
                                                                    fontSize:
                                                                        14,
                                                                    color: Colors
                                                                        .black),
                                                          ),
                                                        ),
                                                      ],
                                                    ),
                                                    const SizedBox(
                                                      height: 10,
                                                    ),
                                                    Row(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      children: [
                                                        Text(
                                                          "Description: ",
                                                          style:
                                                              const TextStyle(
                                                                  fontSize: 14,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w700,
                                                                  color: Colors
                                                                      .black),
                                                        ),
                                                        Expanded(
                                                          child: AutoSizeText(
                                                            item['description'],
                                                            style:
                                                                const TextStyle(
                                                                    /*fontWeight:
                                                                    FontWeight
                                                                        .w500,*/
                                                                    fontSize:
                                                                        14,
                                                                    color: Colors
                                                                        .black),
                                                            maxLines: 2,
                                                          ),
                                                        ),
                                                      ],
                                                    ),
                                                    SizedBox(height: 10),
                                                    Text(
                                                      "RaisedOn:  ${FormatedDate.getOnlyDate(item['issue_date'])}",
                                                      style: const TextStyle(
                                                          fontSize: 12,
                                                          color: Colors.black),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            );
                                          },
                                          separatorBuilder:
                                              (BuildContext context,
                                                  int index) {
                                            return const SizedBox(
                                              height: 10,
                                            );
                                          },
                                        )
                                      : const Center(
                                          child: Text(
                                            "No Complains Available",
                                            style: TextStyle(
                                                fontSize: 18,
                                                fontWeight: FontWeight.w500,
                                                color: Colors.black),
                                          ),
                                        ),
                                )
                              ],
                            ),
                          )
                        : CustomLoader(),
                  ],
                ),
              )
            : Center(child: Container()),
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (kDebugMode) {
      print("handle..");
    }
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }

    setState(() {});
  }

  Future<void> createComplain(BuildContext context) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return CreateComplain(
          studentId: _selectedStudent!.unique_id.toString(),
        );
      },
    );
  }

  Future<void> _showComplainDetail(
      BuildContext context, Map<String, dynamic> complainData) async {
    await showDialog(
        context: context,
        builder: (BuildContext context) {
          complain.Assign? assign = complainData[
              'assign']; // Assuming complainData is a Map<String, dynamic>
          String? assignName = assign?.name;
          return Dialog(
            backgroundColor: Colors.transparent,
            insetPadding: const EdgeInsets.symmetric(horizontal: 16),
            child: Container(
              height: MediaQuery.of(context).size.height * 1 / 1.5,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(20),
                color: const Color(0xffD6D6D6),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Container(
                    decoration: BoxDecoration(
                      borderRadius: const BorderRadius.only(
                        topLeft: Radius.circular(20),
                        topRight: Radius.circular(20),
                      ),
                      color: Theme.of(context).primaryColor,
                    ),
                    padding: const EdgeInsets.all(10),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.end,
                      crossAxisAlignment: CrossAxisAlignment.center,
                      children: [
                        const Text(
                          'Complain Details',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 22,
                            color: Colors.white,
                          ),
                        ),
                        const SizedBox(
                          width: 45,
                        ),
                        // Spacer(),
                        IconButton(
                          padding: EdgeInsets.zero,
                          onPressed: () {
                            Navigator.of(context).pop(true);
                          },
                          icon: const Icon(
                            Icons.close,
                            color: Colors.white,
                          ),
                        ),
                      ],
                    ),
                  ),
                  Expanded(
                    child: Padding(
                      padding: const EdgeInsets.fromLTRB(20, 15, 10, 10),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text("Complain No.",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            complainData['complain_unique_id'],
                            style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Title",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            complainData['title'],
                            style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Assign To.",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            assignName.toString().isNotEmpty && assignName != null
                                ? assignName.toString()
                                : "Not Assign Yet On",
                            style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Description",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Expanded(
                            child: Text(
                              complainData['description'],
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.grey),
                            ),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Actions",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          const Text(
                            "No Action Taken Yet for this Complain",
                            style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          );
        });
  }
}
