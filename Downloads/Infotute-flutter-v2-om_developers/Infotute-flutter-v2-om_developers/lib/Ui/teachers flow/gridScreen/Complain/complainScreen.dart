import 'dart:convert';
import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/widget/assignedComplain/AssignedComplain.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/widget/complainManager/complainManager.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/widget/myComplain.dart';
import 'package:infotute_app/Ui/widgets/search_widget.dart';
import 'package:infotute_app/constant/button/customBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/Complain/ComplainSearchResponse.dart';
import 'package:infotute_app/models/Teacher/Complain/MyComplainResponse.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:infotute_app/provider/teacher/complain/TeacherComplainProvider.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';
import '../../../../constant/data/teacherRepository.dart';
import '../../../../constant/service_constant.dart';
import '../../../../models/Teacher/TeacherResponse.dart';

class TeacherComplainScreen extends StatefulWidget {
  TeacherComplainScreen({Key? key, required bool isStaff}) : super(key: key);
  bool isStaff = false;

  @override
  State<TeacherComplainScreen> createState() => _TeacherComplainScreenState();
}

class _TeacherComplainScreenState extends State<TeacherComplainScreen> {
  TextEditingController searchController = TextEditingController();
  late FToast fToast;
  List<Map<String, dynamic>> dataList = [];
  bool complain = true;
  bool assign = false;
  bool manager = false;
  String status = 'complain';
  String selectedButton = 'all';
  String searchText = '';
  TeacherResponse? teacherResponse;
  StaffResponse? staffResponse;
  bool load = true;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    if (complain) {
      fetchComplain().then((complainData) {
        dataList = complainData?.allComplainList
                ?.map((item) => item.toJson())
                .toList() ??
            [];
        setState(() {});
      });
    }
    super.initState();
  }

  @override
  void didChangeDependencies() {
    print('didChangeDependencies TeacherComplainScreen');
    log('refress $refresh');

    if (refresh == true) {
      if (complain) {
        fetchComplain().then((complainData) {
          dataList = complainData?.allComplainList
                  ?.map((item) => item.toJson())
                  .toList() ??
              [];
          setState(() {});
        });
      }
      refresh = false;
    }

    // OK
    super.didChangeDependencies();
  }

  Future<MyComplainResponse?> fetchComplain() async {
    MyComplainResponse? response = await context
        .read<TeacherComplainProvider>()
        .getMyComplain(context, fToast);
    return response;
  }

  Future<ComplainSearchResponse?> fetchSearchComplain(
      String searchValue) async {
    ComplainSearchResponse? response = await context
        .read<TeacherComplainProvider>()
        .getSearchComplain(searchValue, fToast, context);
    return response;
  }

  Future<TeacherResponse?> fetTeacherInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    TeacherResponse? response = TeacherResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.teacherInfo)!));
    return response;
  }

  Future<StaffResponse?> fetStaffInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    StaffResponse? response = StaffResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.staff2Info)!));
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherComplainProvider>();

    if (load) {
      if (widget.isStaff) {
        fetStaffInfo().then((value) {
          staffResponse = value;
        });
      } else {
        fetTeacherInfo().then((value) {
          teacherResponse = value;
        });
      }
      load = false;
    }
    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        resizeToAvoidBottomInset: false,
        appBar: AppBar(
          // backgroundColor: const Color(0xff0E7DC0),
          flexibleSpace: Image.asset(
            ImageConstant.studentBg,
            fit: BoxFit.fill,
          ), //Theme.of(context).primaryColor,
          elevation: 0,
          // iconTheme: const IconThemeData(color: Colors.white),
          actions: [
            widget.isStaff
                ? IconButton(
                    onPressed: () {
                      Navigator.push(
                          context,
                          CustomRoute(
                              builder: (context) =>
                                  NotificationScreen(isShow: true)));
                    },
                    icon: staffResponse != null && staffResponse!.staff!
                                    .pushNotificationCount! !=
                                null &&
                            staffResponse!.staff!
                                    .pushNotificationCount! !=
                                "0"
                        ? badge.Badge(
                            // Use the value of push_notification_count from the parentResponse to set the badge count
                            badgeContent: Text(
                              staffResponse!.staff!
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
                  )
                : IconButton(
                    onPressed: () {
                      Navigator.push(
                          context,
                          CustomRoute(
                              builder: (context) =>
                                  NotificationScreen(isShow: true)));
                    },
                    icon: teacherResponse != null &&
                            teacherResponse!.teacher!.pushNotificationCount !=
                                null &&
                            teacherResponse!.teacher!.pushNotificationCount !=
                                "0"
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
            const SizedBox(
              width: 10,
            ),
          ],
        ),
        body: Column(
          children: [
            Stack(
              children: [
                Container(
                  color: Theme.of(context).primaryColor,
                  // padding: const EdgeInsets.symmetric(vertical: 10),
                  child: Image.asset(
                    ImageConstant.studentBg,
                    fit: BoxFit.cover,
                    height: 150,
                    width: double.infinity,
                  ),
                ),
                Positioned(
                  child: Padding(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 35,
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              complain
                                  ? "My Complain"
                                  : assign
                                      ? "Assign Complain"
                                      : "Complain Manager",
                              style: const TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 22,
                                  color: Colors.white),
                            ),
                          ],
                        ),
                        const SizedBox(
                          height: 18,
                        ),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Expanded(
                              child: InkWell(
                                onTap: () {
                                  setState(() {
                                    complain = true;
                                    assign = false;
                                    manager = false;
                                    status = 'complain';
                                  });
                                  context
                                      .read<TeacherComplainProvider>()
                                      .getMyComplain(context, fToast)
                                      .then(
                                        (value) => dataList = provider
                                            .complainResponse!.allComplainList!
                                            .map((item) => item.toJson())
                                            .toList(),
                                      );
                                  provider.complainResponse!.allComplainList!
                                      .map((item) => item.toJson())
                                      .toList();
                                  setState(() {});
                                },
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Image.asset(
                                      ImageConstant.my_complain,
                                      fit: BoxFit.cover,
                                      height: 50,
                                      color: Colors.white,
                                    ),
                                    const Text(
                                      "My Complain",
                                      style: TextStyle(
                                          fontSize: 14,
                                          fontWeight: FontWeight.w600,
                                          color: Colors.white),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                            Expanded(
                              child: InkWell(
                                onTap: () {
                                  setState(() {
                                    complain = false;
                                    assign = true;
                                    manager = false;
                                    status = 'assigned';
                                  });
                                  context
                                      .read<TeacherComplainProvider>()
                                      .getAssignedComplain(context, fToast)
                                      .then(
                                        (value) => dataList = provider
                                            .complainResponse!.allComplainList!
                                            .map((item) => item.toJson())
                                            .toList(),
                                      );

                                  setState(() {});
                                },
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Image.asset(
                                      ImageConstant.complain_assign,
                                      fit: BoxFit.cover,
                                      height: 50,
                                      color: Colors.white,
                                    ),
                                    const Text(
                                      "Assigned Complain",
                                      style: TextStyle(
                                          fontSize: 14,
                                          fontWeight: FontWeight.w600,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    ),
                                  ],
                                ),
                              ),
                            ),
                            Expanded(
                              child: InkWell(
                                onTap: () {
                                  setState(() {
                                    complain = false;
                                    assign = false;
                                    manager = true;
                                    status = 'manager';
                                  });
                                  context
                                      .read<TeacherComplainProvider>()
                                      .getComplainManager(context, fToast)
                                      .then((value) {
                                    dataList = provider
                                        .complainResponse!.allComplainList!
                                        .map((item) => item.toJson())
                                        .toList();
                                    setState(() {});
                                  });
                                },
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Image.asset(
                                      ImageConstant.complain_manger,
                                      fit: BoxFit.cover,
                                      height: 50,
                                      color: Colors.white,
                                    ),
                                    const Text(
                                      "Complain Manager",
                                      style: TextStyle(
                                          fontSize: 14,
                                          fontWeight: FontWeight.w600,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    ),
                                  ],
                                ),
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
              ],
            ),
            Padding(
              padding: const EdgeInsets.all(15),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.start,
                children: [
                  SearchWidget.searchWidget(
                      context, "Search Complains", searchController, searchText,
                      () {
                    searchController.clear();
                    searchText == '';
                    setState(() {});
                  }, (p0) {
                    setState(() {
                      searchText = p0;
                    });
                  }, (p1) {
                    if (p1 != null && p1.isNotEmpty) {
                      fetchSearchComplain(p1).then((searchData) {
                        dataList = searchData?.allComplainList
                                ?.map((item) => item.toJson())
                                .toList() ??
                            [];
                        setState(() {});
                      });
                    } else {
                      Focus.of(context).unfocus();
                    }
                  }),
                ],
              ),
              /*    TextFormField(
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
                  suffixIcon: searchText.isNotEmpty
                      ? InkWell(
                          onTap: () {
                            searchController.clear();
                            searchText == '';
                            setState(() {});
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
                  setState(() {
                    searchText = value;
                  });
                },
                onFieldSubmitted: (value) {
                  if (value != null && value.isNotEmpty) {
                    fetchSearchComplain(value).then((searchData) {
                      dataList = searchData?.allComplainList
                              ?.map((item) => item.toJson())
                              .toList() ??
                          [];
                      setState(() {});
                    });
                  } else {
                    Focus.of(context).unfocus();
                  }
                },
              ),*/
            ),
            isLoaded == true
                ? CustomLoader()
                : provider.complainResponse != null &&
                        provider.complainResponse.toString().isNotEmpty
                    ? SingleChildScrollView(
                        scrollDirection: Axis.horizontal,
                        child: Row(
                          children: [
                            CustomBadgeButton(
                              text: "All",
                              badgeValue:
                                  provider.complainResponse!.total.toString(),
                              onPressed: () {
                                log("HU AAYA CHU");
                                handleButtonPressed(
                                  'all',
                                  provider.complainResponse!.allComplainList!
                                      .map((item) => item.toJson())
                                      .toList(),
                                );
                                setState(() {
                                  selectedButton =
                                      'all'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'all',
                              // selected: isButton1Selected,
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "Pending",
                              badgeValue:
                                  provider.complainResponse!.pending.toString(),
                              onPressed: () {
                                handleButtonPressed(
                                    'pending',
                                    provider
                                        .complainResponse!.pendingComplainList!
                                        .map((item) => item.toJson())
                                        .toList());
                                setState(() {
                                  selectedButton =
                                      'pending'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'pending',
                              // selected: isButton2Selected,
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "New",
                              badgeValue: provider.complainResponse!.newComplain
                                  .toString(),
                              onPressed: () {
                                handleButtonPressed(
                                  'new',
                                  provider.complainResponse!.newComplainList!
                                      .map((item) => item.toJson())
                                      .toList(),
                                );
                                setState(() {
                                  selectedButton =
                                      'new'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'new',
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "Progress",
                              badgeValue: provider.complainResponse!.progress
                                  .toString(),
                              onPressed: () {
                                handleButtonPressed(
                                    'progress',
                                    provider
                                        .complainResponse!.progressComplainList!
                                        .map((item) => item.toJson())
                                        .toList());
                                setState(() {
                                  selectedButton =
                                      'progress'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'progress',
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "Review",
                              badgeValue: provider
                                  .complainResponse!.reviewComplainList!.length
                                  .toString(),
                              onPressed: () {
                                handleButtonPressed(
                                    'review',
                                    provider
                                        .complainResponse!.reviewComplainList!
                                        .map((item) => item.toJson())
                                        .toList());
                                setState(() {
                                  selectedButton =
                                      'review'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'review',
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "Resolved",
                              badgeValue: provider.complainResponse!.resolved
                                  .toString(),
                              onPressed: () {
                                handleButtonPressed(
                                    'resolved',
                                    provider
                                        .complainResponse!.resolvedComplainList!
                                        .map((item) => item.toJson())
                                        .toList());
                                setState(() {
                                  selectedButton =
                                      'resolved'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'resolved',
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "Reopen",
                              badgeValue: provider
                                  .complainResponse!.reopenComplainList!.length
                                  .toString(),
                              onPressed: () {
                                handleButtonPressed(
                                    'reopen',
                                    provider
                                        .complainResponse!.reopenComplainList!
                                        .map((item) => item.toJson())
                                        .toList());
                                setState(() {
                                  selectedButton =
                                      'reopen'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'reopen',
                            ),
                            const SizedBox(
                              width: 10,
                            ),
                            CustomBadgeButton(
                              text: "Closed",
                              badgeValue: provider
                                  .complainResponse!.closedComplainList!.length
                                  .toString(),
                              onPressed: () {
                                handleButtonPressed(
                                    'closed',
                                    provider
                                        .complainResponse!.closedComplainList!
                                        .map((item) => item.toJson())
                                        .toList());
                                setState(() {
                                  selectedButton =
                                      'closed'; // Update selected button status
                                });
                                setState(() {});
                              },
                              selected: selectedButton == 'closed',
                            ),
                          ],
                        ),
                      )
                    : Center(
                        child: CustomLoader(),
                      ),
            const SizedBox(height: 20),
            isLoaded == true ? Container() : getData(status, dataList),
          ],
        ),
      ),
    );
  }

  Widget getData(String status, List<Map<String, dynamic>> dataList) {
    if (status == 'complain') {
      return MyComplain(
        dataList: dataList,
      );
    } else if (status == 'assigned') {
      return AssignedComplain(
        dataList: dataList,
      );
    } else if (status == 'manager') {
      return ComplainManager(
        dataList: dataList,
      );
    } else {
      return Container();
    }
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else if (status == 'new') {
      dataList = listData.where((item) => item['status'] != 'new').toList();
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }
    setState(() {});
  }
}
