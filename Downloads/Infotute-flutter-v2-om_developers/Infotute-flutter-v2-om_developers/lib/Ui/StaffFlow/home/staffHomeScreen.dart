// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:async';
import 'dart:developer';

import 'package:carousel_slider/carousel_slider.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/academicScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/ActiveUser/activeUserScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Approval/staffApprovalScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Attendance/Teacher/teacherAttendanceFullDetails.dart';
import 'package:infotute_app/Ui/StaffFlow/Hrms/staffhrmsScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/School/staffSchoolScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/staffDashboard2.dart';
import 'package:infotute_app/Ui/StaffFlow/home/HomeRevenueScreens/CreditCardScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/home/HomeRevenueScreens/cashPayment.dart';
import 'package:infotute_app/Ui/StaffFlow/home/HomeRevenueScreens/debitCardScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/home/HomeRevenueScreens/onlinePaymentScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/home/HomeRevenueScreens/upiPaymentScreen.dart';
import 'package:infotute_app/Ui/drawer/myDrawer.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/approvalScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:infotute_app/provider/staff/Home/homeProvider.dart';
import 'package:infotute_app/provider/staff/staffProvider.dart';
import 'package:intl/intl.dart';
import 'package:page_view_indicators/page_view_indicators.dart';
import 'package:percent_indicator/circular_percent_indicator.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;

import '../../../constant/seprator/mySeprator.dart';
import '../../../models/staff/Home/adminDashboardResponse.dart';
import '../../../provider/teacher/lms/TeacherLmsProvider.dart';
import '../../teachers flow/DashboardSearching/SerachingDeatilsScreen.dart';
import '../Approval/reconsiliation/staffReconciliationScreen.dart';
import '../Attendance/Staff/staffAttendanceFullDetails.dart';
import '../Attendance/Student/studentAttendanceScreen.dart';

class StaffHomeScreen extends StatefulWidget {
  const StaffHomeScreen({Key? key}) : super(key: key);

  @override
  State<StaffHomeScreen> createState() => _StaffHomeScreenState();
}

class _StaffHomeScreenState extends State<StaffHomeScreen> {
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  DateTime? _selectedDate;
  var pageController;
  int _currentPage = 1;
  Timer? _timer;
  double percentagec = 0.0;
  final TextEditingController _searchController = TextEditingController();
  String _searchKey = "";
  AdminDashboardResponse? staffData;
  List<String> nameList = [
    'Student Attendance',
    'Teacher Attendance',
    'Staff Attendance',
  ];
  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    getStaffInfo();
    pageController = PageController(initialPage: _currentPage);
    _timer = Timer.periodic(const Duration(seconds: 5), (Timer timer) {
      // Increment the current page index
      setState(() {
        _currentPage = (_currentPage + 1) %
            3; // Change '3' to the total number of pages in your PageView
      });

      // Scroll to the next page using the PageController
      pageController.animateToPage(
        _currentPage,
        duration: const Duration(milliseconds: 500),
        curve: Curves.easeInToLinear,
      );
    });
    super.initState();
  }

  getStaffInfo(){
    context
        .read<StaffHomeProvider>()
        .getAdminDashboard(fToast, context, finalDate).then((value) {
          setState(() {
            staffData = value!;
          });
    });
  }

  @override
  Widget build(BuildContext context) {
    double percentage = (155415 / (155415 + 15541558)).toDouble();
    int percent = (percentage * 100).round();
          return staffData != null && staffData.toString().isNotEmpty
              ? Scaffold(
                  appBar: AppBar(
                    backgroundColor: const Color(
                        0xff0E7DC0), //Theme.of(context).primaryColor,
                    elevation: 0,
                    iconTheme: const IconThemeData(color: Color(0xff023751)),
                    titleSpacing: -1,
                    title: Align(
                      alignment: Alignment.topCenter,
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 0),
                        child: Padding(
                          padding: MediaQuery.of(context).viewPadding.top > 30
                              ? const EdgeInsets.symmetric(
                                  vertical: 36.0, horizontal: 0.0)
                              : const EdgeInsets.symmetric(
                                  vertical: 14.0, horizontal: 0.0),
                          child: SingleChildScrollView(
                              child: TypeAheadField(
                            // autoFlipDirection: true,
                            //suggestionsBoxController: SuggestionsBoxController(),
                            suggestionsCallback: (pattern) async {
                              print("SuggestionCallBack;;");
                              var suggestions = context
                                  .read<TeacherLmsProvider>()
                                  .getSearching(pattern, context, fToast);
                              print(suggestions.toString());
                              return suggestions;
                            },
                            errorBuilder: (context, object) {
                              // log("error::::: $object");
                              return SizedBox(
                                height: 80,
                                child: Center(
                                  child: Column(
                                    children: [
                                      Text(
                                        "Loading..",
                                        style: TextStyle(color: Colors.grey),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            },
                            loadingBuilder: (context) {
                              print("loadingBuilder:::");
                              return const SizedBox(
                                height: 100,
                                child: Center(
                                  child: Column(
                                    children: [
                                      Text(
                                        "Loading..",
                                        style: TextStyle(color: Colors.grey),
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            },
                            itemBuilder: (context, suggestion) {
                              return Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  ListTile(
                                    dense: true,
                                    onTap: () {
                                      Navigator.push(
                                          context,
                                          CustomRoute(
                                              builder: (context) =>
                                                  SearchingDetailsScreen(
                                                    users: suggestion,
                                                  )));
                                      _searchController.clear();
                                    },
                                    leading: Container(
                                      height: 40,
                                      width: 40,
                                      decoration: BoxDecoration(
                                        image: suggestion!.userImage
                                                    .toString()
                                                    .isNotEmpty &&
                                                suggestion.userImage != null
                                            ? DecorationImage(
                                                image: NetworkImage(suggestion
                                                    .userImage
                                                    .toString()),
                                                fit: BoxFit.cover,
                                              )
                                            : DecorationImage(
                                                image: AssetImage(
                                                    ImageConstant.student),
                                                fit: BoxFit.cover,
                                              ),
                                        borderRadius: BorderRadius.circular(20),
                                      ),
                                    ),
                                    title: Row(
                                      children: [
                                        Expanded(
                                          child: Text(
                                            suggestion.name.toString(),
                                            style: const TextStyle(
                                                color: Colors.black,
                                                fontSize: 16),
                                          ),
                                        ),
                                        Text(
                                          "(${suggestion.userType.toString()})",
                                          style: const TextStyle(
                                              fontSize: 14,
                                              color: Colors.black),
                                        ),
                                      ],
                                    ),
                                    subtitle: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                            "Designation: ${suggestion.designation.toString()}",
                                            style: TextStyle(
                                                color: Theme.of(context)
                                                    .primaryColor,
                                                fontSize: 12)),
                                        Text(
                                            "UniqueId: ${suggestion.uniqueId.toString()}",
                                            style: TextStyle(
                                                color: Theme.of(context)
                                                    .primaryColor,
                                                fontSize: 12)),
                                      ],
                                    ),
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                  const MySeparator(
                                    color: Colors.grey,
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                ],
                              );
                            },
                            noItemsFoundBuilder: (context) {
                              print("NoItemFoundBuilder");
                              return const SizedBox(
                                height: 50,
                                child: Center(
                                    child: Text("not available",
                                        style: TextStyle(color: Colors.grey))),
                              );
                            },
                            onSuggestionSelected: (suggestion) {
                              print("onSuggestionSelected");

                              // Navigator.push(
                              //     context,
                              //     CustomRoute(
                              //         builder: (context) => SearchingDetailsScreen(
                              //           users: users!,
                              //         )));
                              // _searchController.text = suggestion!.name.toString();
                              // _searchKey = suggestion!.uniqueId.toString();
                              // user = suggestion.uniqueId.toString();
                              // setState(() {});
                              // fetchUploadData(suggestion.uniqueId.toString())
                              //     .then((user) {
                              //   uploadData = user;
                              //   setState(() {});
                              //   _searchController.clear();
                              //   print("upload data <<>>$uploadData");
                              // });
                              // setState(() {});
                              // _onSearchSubmit();
                            },
                            textFieldConfiguration: TextFieldConfiguration(
                              onTap: () {
                                print("upload data textfieldPressed");
                              },
                              //autofocus: true,
                              controller: _searchController,
                              onSubmitted: (txt) {
                                _searchKey = txt;
                                setState(() {});
                                // _onSearchSubmit();
                              },
                              decoration: InputDecoration(
                                // errorText: provider.title.error,
                                hintText: "Search User",

                                fillColor: Color(0xff7BB8DC),
                                //     hintText: "Search User",
                                //     suffixIcon: Icon(
                                //       Icons.search,
                                //       size: 24,
                                //       color: Colors.white,
                                //     ),
                                border: OutlineInputBorder(
                                  borderSide: BorderSide.none,
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                isDense: true,
                                hintStyle: const TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w400,
                                    color: Colors.black),
                                // fillColor: ColorConstant.textbg,
                                filled: true,
                                suffixIcon: const Icon(
                                  Icons.search,
                                  size: 24,
                                  color: Colors.white,
                                ),
                                // enabledBorder: const OutlineInputBorder(
                                //   borderRadius: BorderRadius.all(Radius.circular(10)),
                                //   borderSide: BorderSide(color: Colors.white),
                                // ),
                                // focusedBorder: const OutlineInputBorder(
                                //   borderRadius: BorderRadius.all(Radius.circular(10)),
                                //   borderSide: BorderSide(color: Colors.white),
                                // ),
                              ),
                            ),
                          )),
                        ),
                      ),
                    ),
                    actions: [
                      IconButton(
                        onPressed: () {
                          Navigator.push(
                              context,
                              CustomRoute(
                                  builder: (context) =>
                                      NotificationScreen(isShow: true)));
                        },
                        icon: staffData!.pushNotificationCount != null &&
                                staffData!.pushNotificationCount != "0"
                            ? badge.Badge(
                                // Use the value of push_notification_count from the parentResponse to set the badge count
                                badgeContent: Text(
                                  staffData!.pushNotificationCount.toString() ??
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
                                position: badge.BadgePosition.topEnd(
                                    top: -8, end: -8),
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
                      SizedBox(width: 10),
                    ],
                  ),
                  drawer: MyDrawer(
                    name: staffData!.selfDetails.name,
                    email: staffData!.selfDetails.email,
                    photo: staffData!.selfDetails.image,
                    user: 'staff',
                    id: staffData!.selfDetails.uniqueId,
                  ),
                  body: NestedScrollView(
                    headerSliverBuilder:
                        (BuildContext context, bool innerBoxIsScrolled) {
                      final staffDetail = staffData!.selfDetails;
                      percentagec = staffData!
                          .attendance[_currentPage].todaySPresent.length
                          .toDouble();
                      return <Widget>[
                        SliverAppBar(
                          expandedHeight: 200.0,
                          floating: false,
                          automaticallyImplyLeading: false,
                          pinned: false,
                          flexibleSpace: FlexibleSpaceBar(
                            centerTitle: true,
                            background: Stack(
                              children: [
                                Image.asset(
                                  ImageConstant.studentBg,
                                  fit: BoxFit.cover,
                                  height: 300,
                                  width: double.infinity,
                                ),
                                Positioned(
                                    child: Padding(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 15),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        children: [
                                          Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                "Hello",
                                                style: TextStyle(
                                                    fontWeight: FontWeight.w700,
                                                    fontSize: 20,
                                                    color: Colors.white),
                                              ),
                                              const SizedBox(height: 5),
                                              Text(
                                                staffDetail.name.toString(),
                                                style: TextStyle(
                                                    fontSize: 20,
                                                    fontWeight: FontWeight.w500,
                                                    color: Colors.white),
                                              ),
                                            ],
                                          ),
                                          Spacer(),
                                          GestureDetector(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StaffDashboard2(
                                                              switchUser:
                                                                  true)));
                                            },
                                            child: Column(
                                              children: [
                                                CircleAvatar(
                                                  radius: 20,
                                                  backgroundColor:
                                                      Colors.transparent,
                                                  child: ImageIcon(
                                                    AssetImage(
                                                      ImageConstant.switchUser,
                                                    ),
                                                    color: Colors.white,
                                                    size: 50,
                                                  ),
                                                ),
                                                Text(
                                                  "Switch to Staff",
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      color: Colors.white),
                                                ),
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      Card(
                                        elevation: 5,
                                        shadowColor: Colors.black54,
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(25),
                                        ),
                                        color: Colors.blue
                                            .shade400, //Theme.of(context).primaryColor,
                                        child: Padding(
                                          padding: const EdgeInsets.symmetric(
                                              vertical: 15, horizontal: 20),
                                          child: Row(
                                            children: [
                                              Container(
                                                height: 80,
                                                width: 80,
                                                decoration: BoxDecoration(
                                                  borderRadius:
                                                      BorderRadius.circular(40),
                                                  // color: Colors.grey,
                                                  border: Border.all(
                                                      color: Colors.white,
                                                      width: 2),
                                                  image: staffDetail.image
                                                              .toString()
                                                              .isNotEmpty &&
                                                          staffDetail.image !=
                                                              null
                                                      ? DecorationImage(
                                                          image: NetworkImage(
                                                              staffDetail
                                                                  .image),
                                                          fit: BoxFit.cover,
                                                          alignment:
                                                              Alignment.center)
                                                      : DecorationImage(
                                                          image: AssetImage(
                                                              ImageConstant
                                                                  .teacher),
                                                          fit: BoxFit.cover,
                                                          alignment: Alignment
                                                              .centerLeft),
                                                ),
                                              ),
                                              const SizedBox(
                                                width: 10,
                                              ),
                                              Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Row(
                                                    children: [
                                                      Row(
                                                        children: [
                                                          SizedBox(
                                                            height: 12,
                                                            child: Image.asset(
                                                              ImageConstant
                                                                  .phone,
                                                              fit: BoxFit.cover,
                                                            ),
                                                          ),
                                                          const SizedBox(
                                                            width: 5,
                                                          ),
                                                          Text(
                                                            staffDetail.phone
                                                                .toString(),
                                                            style: TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                fontSize: 10,
                                                                color: Colors
                                                                    .white),
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        width: 20,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Text(
                                                            "UID:",
                                                            style: TextStyle(
                                                                fontSize: 12,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                color: Colors
                                                                    .black),
                                                          ),
                                                          SizedBox(
                                                            width: 5,
                                                          ),
                                                          Text(
                                                            staffDetail.uniqueId
                                                                .toString(),
                                                            style: TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                fontSize: 10,
                                                                color: Colors
                                                                    .white),
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                  const SizedBox(
                                                    height: 15,
                                                  ),
                                                  Row(
                                                    children: [
                                                      SizedBox(
                                                        height: 12,
                                                        child: Image.asset(
                                                          ImageConstant.mail,
                                                          fit: BoxFit.cover,
                                                        ),
                                                      ),
                                                      const SizedBox(
                                                        width: 5,
                                                      ),
                                                      Text(
                                                        staffDetail.email
                                                            .toString(),
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 10,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ],
                                          ),
                                        ),
                                      ),
                                    ],
                                  ),
                                )),
                              ],
                            ),
                          ),
                        ),
                        SliverPersistentHeader(
                          delegate: _SliverHeaderDelegate(
                            minHeight: 100,
                            maxHeight: 100,
                            child: Stack(
                              children: [
                                Image.asset(
                                  ImageConstant.studentBg,
                                  fit: BoxFit.cover,
                                  // height: 300,
                                  width: double.infinity,
                                ),
                                Positioned(
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      const SizedBox(
                                        height: 5,
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceEvenly,
                                        // mainAxisSize: MainAxisSize.min,
                                        children: [
                                          InkWell(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          const AcademicScreen()));
                                            },
                                            child: Image.asset(
                                              ImageConstant.academic_icon,
                                              height: 50,
                                            ),
                                          ),
                                          InkWell(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StaffApprovalScreen(name: staffDetail.name.toString())));
                                            },
                                            child: Image.asset(
                                              ImageConstant.approvals,
                                              height: 50,
                                            ),
                                          ),
                                          InkWell(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          const StaffSchoolScreen()));
                                            },
                                            child: Image.asset(
                                              ImageConstant.school_icon,
                                              height: 50,
                                            ),
                                          ),
                                          InkWell(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          const StaffHrmsScreen()));
                                              // Navigator.push(context, CustomRoute(builder: (context) => const CheckInScreen()));
                                            },
                                            child: Image.asset(
                                              ImageConstant.hrms_icon,
                                              height: 50,
                                            ),
                                          ),
                                          InkWell(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          ActiveUserScreen()));
                                            },
                                            child: Image.asset(
                                              ImageConstant.activeUser_icon,
                                              height: 50,
                                              color: Colors.white,
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 5,
                                      ),
                                      const Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceEvenly,
                                        crossAxisAlignment:
                                            CrossAxisAlignment.center,
                                        children: [
                                          Flexible(
                                              child: Text(
                                            "Academic",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 12,
                                                color: Colors.white),
                                            textAlign: TextAlign.center,
                                          )),
                                          Flexible(
                                              child: Text(
                                            "Approvals",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 12,
                                                color: Colors.white),
                                            textAlign: TextAlign.center,
                                          )),
                                          Flexible(
                                              child: Text(
                                            "School",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 12,
                                                color: Colors.white),
                                            textAlign: TextAlign.center,
                                          )),
                                          Flexible(
                                              child: Text(
                                            "HRMS",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 12,
                                                color: Colors.white),
                                            textAlign: TextAlign.center,
                                          )),
                                          Flexible(
                                              child: Text(
                                            "Active Users",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 12,
                                                color: Colors.white),
                                            textAlign: TextAlign.center,
                                          )),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ),
                          pinned: true,
                        ),
                      ];
                    },
                    body: Padding(
                      padding: const EdgeInsets.all(10),
                      child: SingleChildScrollView(
                        child: Column(
                          children: [
                            InkWell(
                              onTap: () async {
                                final selected = await showDatePicker(
                                  context: context,
                                  initialDate: DateTime.now(),
                                  firstDate: DateTime(1900),
                                  lastDate: DateTime(2030),
                                );
                                if (selected != null) {
                                  setState(() {
                                    _selectedDate = selected;
                                    finalDate = DateFormat("yyyy-MM-dd")
                                        .format(_selectedDate!);
                                    staffData = null;
                                  });
                                  getStaffInfo();
                                }
                                if (kDebugMode) {
                                  print("selected Date>>$finalDate");
                                }
                              },
                              child: Card(
                                color: const Color(0xffEBEFF8),
                                child: Padding(
                                  padding: const EdgeInsets.all(10),
                                  child: Row(
                                    mainAxisAlignment:
                                        MainAxisAlignment.spaceBetween,
                                    children: [
                                      Text(
                                        "Selected Date: $finalDate",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 18,
                                            color:
                                                Theme.of(context).primaryColor),
                                      ),
                                      Icon(
                                        Icons.calendar_today_outlined,
                                        size: 25,
                                        color: Theme.of(context).primaryColor,
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                            const SizedBox(
                              height: 15,
                            ),
                            CarouselSlider(
                              options: CarouselOptions(
                                  autoPlay: true,
                                  height: 500.0,
                                  viewportFraction: 1),
                              items: [0, 1, 2].map((i) {
                                return Builder(
                                  builder: (BuildContext context) {
                                    return SizedBox(
                                      height: 250,
                                      width: 450,
                                      child: Card(
                                        color: Colors.white,
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(15),
                                        ),
                                        child: Padding(
                                          padding: const EdgeInsets.all(10),
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    nameList[i],
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        fontSize: 22,
                                                        color: Colors.black),
                                                  ),
                                                  SizedBox(width: 20),
                                                  TextButton(
                                                    onPressed: () {
                                                      if (i == 0) {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder:
                                                                    (context) =>
                                                                        StudentAttendanceScreen()));
                                                      } else if (i == 1) {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder:
                                                                    (context) =>
                                                                        TeacherAttendanceFullDetails(
                                                                          name: staffData!
                                                                              .selfDetails
                                                                              .name,
                                                                        )));
                                                      } else {
                                                        Navigator.push(
                                                            context,
                                                            CustomRoute(
                                                                builder:
                                                                    (context) =>
                                                                        StaffAttendanceFullDetails(
                                                                          name: staffData!
                                                                              .selfDetails
                                                                              .name,
                                                                        )));
                                                      }
                                                    },
                                                    style: TextButton.styleFrom(
                                                        padding:
                                                            EdgeInsets.zero),
                                                    child: Text(
                                                      "Full Details",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 16,
                                                          color: Theme.of(
                                                                  context)
                                                              .primaryColor),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                              Text(
                                                staffData!.attendance[i].total,
                                                style: TextStyle(
                                                    fontSize: 22,
                                                    fontWeight: FontWeight.w500,
                                                    color: Theme.of(context)
                                                        .primaryColor),
                                              ),
                                              // const SizedBox(
                                              //   height: 100,
                                              // ),
                                              Center(
                                                child: CircularPercentIndicator(
                                                  radius: 100,
                                                  lineWidth: 15,
                                                  backgroundColor: Colors.white,
                                                  progressColor:
                                                      Color(0xff4638BD),
                                                  animation: true,
                                                  circularStrokeCap:
                                                      CircularStrokeCap.round,
                                                  percent: double.parse(
                                                          staffData!
                                                              .attendance[i]
                                                              .todaySPresent) / double.parse(
                                                      staffData!
                                                          .attendance[i]
                                                          .total),
                                                ),
                                              ),

                                              SingleChildScrollView(
                                                scrollDirection:
                                                    Axis.horizontal,
                                                child: Row(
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
                                                          "Present",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              fontSize: 16,
                                                              color:
                                                                  Colors.black),
                                                        ),
                                                        Container(
                                                          height: 50,
                                                          width: 150,
                                                          decoration:
                                                              BoxDecoration(
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        15),
                                                            color: const Color(
                                                                0xff4638BD),
                                                          ),
                                                          padding:
                                                              const EdgeInsets
                                                                  .all(10),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Text(
                                                                staffData!
                                                                    .attendance[
                                                                        i]
                                                                    .todaySPresent,
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        20,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                              Text(
                                                                "0%",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                            ],
                                                          ),
                                                        ),
                                                        const SizedBox(
                                                          height: 15,
                                                        ),
                                                        const Text(
                                                          "Unassigned",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              fontSize: 16,
                                                              color:
                                                                  Colors.black),
                                                        ),
                                                        Container(
                                                          height: 50,
                                                          width: 150,
                                                          decoration:
                                                              BoxDecoration(
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        15),
                                                            color: const Color(
                                                                0xffCDCDCD),
                                                          ),
                                                          padding:
                                                              const EdgeInsets
                                                                  .all(10),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Text(
                                                                staffData!
                                                                    .attendance[
                                                                        i]
                                                                    .todaySUnassigned,
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        20,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                              Text(
                                                                "0%",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                            ],
                                                          ),
                                                        ),
                                                      ],
                                                    ),
                                                    SizedBox(width: 10),
                                                    Column(
                                                      crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                      children: [
                                                        const Text(
                                                          "Absent",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              fontSize: 16,
                                                              color:
                                                                  Colors.black),
                                                        ),
                                                        Container(
                                                          height: 50,
                                                          width: 150,
                                                          decoration:
                                                              BoxDecoration(
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        15),
                                                            color: const Color(
                                                                0xffFFB63D),
                                                          ),
                                                          padding:
                                                              const EdgeInsets
                                                                  .all(10),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Text(
                                                                staffData!
                                                                    .attendance[
                                                                        i]
                                                                    .todaySAbsent,
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        20,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                              Text(
                                                                "0%",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                            ],
                                                          ),
                                                        ),
                                                        const SizedBox(
                                                          height: 15,
                                                        ),
                                                        const Text(
                                                          "Others",
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              fontSize: 16,
                                                              color:
                                                                  Colors.black),
                                                        ),
                                                        Container(
                                                          height: 50,
                                                          width: 150,
                                                          decoration:
                                                              BoxDecoration(
                                                            borderRadius:
                                                                BorderRadius
                                                                    .circular(
                                                                        15),
                                                            color: const Color(
                                                                0xffFF0000),
                                                          ),
                                                          padding:
                                                              const EdgeInsets
                                                                  .all(10),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Text(
                                                                staffData!
                                                                    .attendance[
                                                                        i]
                                                                    .todaySOther,
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        20,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w500,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                              Text(
                                                                "0%",
                                                                style: TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                            ],
                                                          ),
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
                                    );
                                  },
                                );
                              }).toList(),
                            ),
                            const SizedBox(
                              height: 15,
                            ),
                            Card(
                              color: Colors.white,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15),
                              ),
                              child: Padding(
                                padding:
                                    const EdgeInsets.fromLTRB(15, 10, 8, 15),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceBetween,
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        const Text(
                                          "Total Revenue Till Date",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w700,
                                              fontSize: 18,
                                              color: Colors.black),
                                        ),
                                        ElevatedButton(
                                          onPressed: () {
                                            Navigator.push(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        StaffReconciliationScreen(
                                                          name: staffData!
                                                              .selfDetails.name,
                                                        )));
                                          },
                                          style: ElevatedButton.styleFrom(
                                              // padding: EdgeInsets.zero,
                                              backgroundColor:
                                                  const Color(0xffF08527)),
                                          child: const Text(
                                            "RECONCILIATION",
                                            style: TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 10,
                                                color: Colors.white),
                                          ),
                                        ),
                                      ],
                                    ),
                                    Text(
                                      "\u{20B9} ${staffData!.revenue.session.total}",
                                      style: TextStyle(
                                          fontSize: 22,
                                          fontWeight: FontWeight.w700,
                                          color:
                                              Theme.of(context).primaryColor),
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),
                                    Center(
                                      child: CircularPercentIndicator(
                                        radius: 100,
                                        lineWidth: 15,
                                        backgroundColor: Color(0xffFFB63D),
                                        progressColor: Color(0xff4638BD),
                                        animation: true,
                                        circularStrokeCap:
                                            CircularStrokeCap.round,
                                        percent: percentage,
                                        center: Column(
                                          mainAxisAlignment:
                                              MainAxisAlignment.center,
                                          children: [
                                            Text(
                                              "Total Paid",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 16,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              staffData!.revenue.session.paid,
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                            Text(
                                              "of \u{20B9} ${staffData!.revenue.session.total}",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w400,
                                                  fontSize: 16,
                                                  color: Colors.grey),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceBetween,
                                      children: [
                                        Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            const Text(
                                              "Paid",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 16,
                                                  color: Colors.black54),
                                            ),
                                            Container(
                                              height: 50,
                                              width: 150,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                                color: const Color(0xff4638BD),
                                              ),
                                              padding: const EdgeInsets.all(10),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "\u{20B9} ${staffData!.revenue.session.paid}",
                                                    style: TextStyle(
                                                        fontSize: 20,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.white),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                        Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            const Text(
                                              "Pending",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 16,
                                                  color: Colors.black54),
                                            ),
                                            Container(
                                              height: 50,
                                              width: 150,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                                color: const Color(0xffFFB63D),
                                              ),
                                              padding: const EdgeInsets.all(10),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "\u{20B9}${staffData!.revenue.session.pending}",
                                                    style: TextStyle(
                                                        fontSize: 20,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.white),
                                                  ),
                                                ],
                                              ),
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
                              height: 15,
                            ),
                            Card(
                              color: Colors.white,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15),
                              ),
                              child: Padding(
                                padding: const EdgeInsets.all(10),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const Text(
                                      "Today's Revenue",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w700,
                                          fontSize: 18,
                                          color: Colors.black),
                                    ),
                                    const SizedBox(
                                      height: 8,
                                    ),
                                    Text(
                                      "\u{20B9} ${staffData!.revenue.today.totalPaidAmount}",
                                      style: TextStyle(
                                          fontSize: 22,
                                          fontWeight: FontWeight.w700,
                                          color:
                                              Theme.of(context).primaryColor),
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),
                                    // Cash Payment
                                    GestureDetector(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffHomeCashPayment(
                                                      name: staffData!
                                                          .selfDetails.name
                                                          .toString(),
                                                      date: finalDate,
                                                      photo: staffData!.selfDetails.image.toString()
                                                    )));
                                      },
                                      child: Padding(
                                        padding: const EdgeInsets.all(5),
                                        child: Stack(
                                          children: [
                                            Padding(
                                              padding: const EdgeInsets.only(left: 30.0),
                                              child: Card(
                                                child: Row(
                                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                  crossAxisAlignment: CrossAxisAlignment.start,
                                                  children: [
                                                    Padding(
                                                      padding: const EdgeInsets.only(left: 40.0,top: 10,bottom: 10),
                                                      child: Text(
                                                        "Cash Payment",
                                                        style: TextStyle(
                                                            fontWeight:
                                                            FontWeight.w500,
                                                            fontSize: 18,
                                                            color: Colors.black),
                                                      ),
                                                    ),
                                                    Padding(
                                                      padding: const EdgeInsets.only(right: 8.0,top: 10,bottom: 10),
                                                      child: Column(
                                                        children: [
                                                          const Text(
                                                            "Today",
                                                            style: TextStyle(
                                                                fontSize: 15,
                                                                fontWeight:
                                                                FontWeight.w700,
                                                                color: Colors.black),
                                                          ),
                                                          Padding(
                                                            padding: const EdgeInsets.only(top:5.0),
                                                            child: Text(
                                                              "\u{20B9} ${staffData!.revenue.today.cashPayment}",
                                                              style: TextStyle(
                                                                  fontSize: 15,
                                                                  fontWeight:
                                                                  FontWeight.w700,
                                                                  color: Colors.black),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Positioned(
                                              top: 10,
                                              child: Padding(
                                                padding: const EdgeInsets.only(left: 10.0),
                                                child: Container(
                                                  height: 55,
                                                  width: 55,
                                                  decoration: ShapeDecoration(
                                                      color:  const Color(0xff0086C8),
                                                    shape: RoundedRectangleBorder(
                                                      borderRadius: BorderRadius.circular(10),
                                                    )
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets.all(3.0),
                                                    child: Image.asset(
                                                      ImageConstant.cash_icon,
                                                      fit: BoxFit.fill,
                                                      height: 40,
                                                    ),
                                                  ),
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    GestureDetector(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffHomeOnlinePayment(
                                                      name: staffData!
                                                          .selfDetails.name
                                                          .toString(),
                                                      date: finalDate,
                                                      photo: staffData!
                                                          .selfDetails.image
                                                          .toString(),
                                                    )));
                                      },
                                      child: Padding(
                                        padding: const EdgeInsets.only(left: 5.0, right: 5.0, bottom: 5.0),
                                        child: Stack(
                                          children:[ Padding(
                                            padding: const EdgeInsets.only(left: 30.0),
                                            child: Card(
                                              child: Row(
                                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                crossAxisAlignment: CrossAxisAlignment.start,
                                                children: [
                                                  Padding(
                                                    padding: const EdgeInsets.only(left: 40.0,top: 10,bottom: 10),
                                                    child: Text(
                                                      "Online Payment",
                                                      style: TextStyle(
                                                          fontWeight:
                                                          FontWeight.w500,
                                                          fontSize: 18,
                                                          color: Colors.black),
                                                    ),
                                                  ),
                                                  Padding(
                                                    padding: const EdgeInsets.only(right: 8.0,top: 10,bottom: 10),
                                                    child: Column(
                                                      children: [
                                                        const Text(
                                                          "Today",
                                                          style: TextStyle(
                                                              fontSize: 15,
                                                              fontWeight:
                                                              FontWeight.w700,
                                                              color: Colors.black),
                                                        ),
                                                        Padding(
                                                          padding: const EdgeInsets.only(top:5.0),
                                                          child: Text(
                                                            "\u{20B9} ${staffData!.revenue.today.onlinePayment}",
                                                            style: TextStyle(
                                                                fontSize: 18,
                                                                fontWeight:
                                                                FontWeight.w700,
                                                                color: Colors.black),
                                                          ),
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                            Positioned(
                                              top: 10,
                                              child: Padding(
                                                padding: const EdgeInsets.only(left: 10.0),
                                                child: Container(
                                                  height: 55,
                                                  width: 55,
                                                  decoration: ShapeDecoration(
                                                      color:  const Color(0xff0086C8),
                                                      shape: RoundedRectangleBorder(
                                                        borderRadius: BorderRadius.circular(10),
                                                      )
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets.all(3.0),
                                                    child: Image.asset(
                                                      ImageConstant.pay_icon,
                                                      fit: BoxFit.fill,
                                                      height: 40,
                                                    ),
                                                  ),
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    GestureDetector(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffHomeCreditCardPayment(
                                                      name: staffData!
                                                          .selfDetails
                                                          .name
                                                          .toString(),
                                                      date: finalDate,
                                                      photo: staffData!
                                                          .selfDetails.image
                                                          .toString(),
                                                    )));
                                      },
                                      child: Padding(
                                        padding: const EdgeInsets.only(left: 5.0, right: 5.0, bottom: 5.0),
                                        child: Stack(
                                          children: [
                                            Padding(
                                              padding: const EdgeInsets.only(left: 30.0),
                                              child: Card(
                                                child: Row(
                                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                  crossAxisAlignment: CrossAxisAlignment.start,
                                                  children: [
                                                    Padding(
                                                      padding: const EdgeInsets.only(left: 40.0,top: 10,bottom: 10),
                                                      child: Text(
                                                        "Credit Card",
                                                        style: TextStyle(
                                                            fontWeight:
                                                            FontWeight.w500,
                                                            fontSize: 15,
                                                            color: Colors.black),
                                                      ),
                                                    ),
                                                    Padding(
                                                      padding: const EdgeInsets.only(right: 8.0,top: 10,bottom: 10),
                                                      child: Column(
                                                        children: [
                                                          const Text(
                                                            "Today",
                                                            style: TextStyle(
                                                                fontSize: 15,
                                                                fontWeight:
                                                                FontWeight.w700,
                                                                color: Colors.black),
                                                          ),
                                                          Padding(
                                                            padding: const EdgeInsets.only(top:5.0),
                                                            child: Text(
                                                              "\u{20B9} ${staffData!.revenue.today.creditCard}",
                                                              style: TextStyle(
                                                                  fontSize: 18,
                                                                  fontWeight:
                                                                  FontWeight.w700,
                                                                  color: Colors.black),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Positioned(
                                              top: 10,
                                              child: Padding(
                                                padding: const EdgeInsets.only(left: 10.0),
                                                child: Container(
                                                  height: 55,
                                                  width: 55,
                                                  decoration: ShapeDecoration(
                                                      color:  const Color(0xff0086C8),
                                                      shape: RoundedRectangleBorder(
                                                        borderRadius: BorderRadius.circular(10),
                                                      )
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets.all(3.0),
                                                    child: Image.asset(
                                                      ImageConstant.card_icon,
                                                      fit: BoxFit.fill,
                                                      height: 40,
                                                    ),
                                                  ),
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    GestureDetector(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffHomeDebitCardPayment(
                                                      name: staffData!
                                                          .selfDetails
                                                          .name
                                                          .toString(),
                                                      date: finalDate,
                                                      photo: staffData!
                                                          .selfDetails.image
                                                          .toString(),
                                                    )));
                                      },
                                      child: Padding(
                                        padding: const EdgeInsets.only(left: 5.0, right: 5.0, bottom: 5.0),
                                        child: Stack(
                                          children: [
                                            Padding(
                                              padding: const EdgeInsets.only(left: 30.0),
                                              child: Card(
                                                child: Row(
                                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                  crossAxisAlignment: CrossAxisAlignment.start,
                                                  children: [
                                                    Padding(
                                                      padding: const EdgeInsets.only(left: 40.0,top: 10,bottom: 10),
                                                      child: Text(
                                                        "Debit Card",
                                                        style: TextStyle(
                                                            fontWeight:
                                                            FontWeight.w500,
                                                            fontSize: 15,
                                                            color: Colors.black),
                                                      ),
                                                    ),
                                                    Padding(
                                                      padding: const EdgeInsets.only(right: 8.0,top: 10,bottom: 10),
                                                      child: Column(
                                                        children: [
                                                          const Text(
                                                            "Today",
                                                            style: TextStyle(
                                                                fontSize: 15,
                                                                fontWeight:
                                                                FontWeight.w700,
                                                                color: Colors.black),
                                                          ),
                                                          Padding(
                                                            padding: const EdgeInsets.only(top:5.0),
                                                            child: Text(
                                                              "\u{20B9} ${staffData!.revenue.today.debitCard}",
                                                              style: TextStyle(
                                                                  fontSize: 18,
                                                                  fontWeight:
                                                                  FontWeight.w700,
                                                                  color: Colors.black),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Positioned(
                                              top: 10,
                                              child: Padding(
                                                padding: const EdgeInsets.only(left: 10.0),
                                                child: Container(
                                                  height: 55,
                                                  width: 55,
                                                  decoration: ShapeDecoration(
                                                      color:  const Color(0xff0086C8),
                                                      shape: RoundedRectangleBorder(
                                                        borderRadius: BorderRadius.circular(10),
                                                      )
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets.all(3.0),
                                                    child: Image.asset(
                                                      ImageConstant.card_icon,
                                                      fit: BoxFit.fill,
                                                      height: 40,
                                                    ),
                                                  ),
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    GestureDetector(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    StaffHomeUpiPayment(
                                                      name: staffData!
                                                          .selfDetails
                                                          .name
                                                          .toString(),
                                                      date: finalDate,
                                                      photo: staffData!
                                                          .selfDetails.image
                                                          .toString(),
                                                    )));
                                      },
                                      child: Padding(
                                        padding: const EdgeInsets.only(left: 5.0, right: 5.0, bottom: 5.0),
                                        child: Stack(
                                          children: [
                                            Padding(
                                              padding: const EdgeInsets.only(left: 30.0),
                                              child: Card(
                                                child: Row(
                                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                  crossAxisAlignment: CrossAxisAlignment.start,
                                                  children: [
                                                    Padding(
                                                      padding: const EdgeInsets.only(left: 40.0,top: 10,bottom: 10),
                                                      child: Text(
                                                        "UPI",
                                                        style: TextStyle(
                                                            fontWeight:
                                                            FontWeight.w500,
                                                            fontSize: 15,
                                                            color: Colors.black),
                                                      ),
                                                    ),
                                                    Padding(
                                                      padding: const EdgeInsets.only(right: 8.0,top: 10,bottom: 10),
                                                      child: Column(
                                                        children: [
                                                          const Text(
                                                            "Today",
                                                            style: TextStyle(
                                                                fontSize: 15,
                                                                fontWeight:
                                                                FontWeight.w700,
                                                                color: Colors.black),
                                                          ),
                                                          Padding(
                                                            padding: const EdgeInsets.only(top:5.0),
                                                            child: Text(
                                                              "\u{20B9} ${staffData!.revenue.today.upi}",
                                                              style: TextStyle(
                                                                  fontSize: 18,
                                                                  fontWeight:
                                                                  FontWeight.w700,
                                                                  color: Colors.black),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Positioned(
                                              top: 10,
                                              child: Padding(
                                                padding: const EdgeInsets.only(left: 10.0),
                                                child: Container(
                                                  height: 55,
                                                  width: 55,
                                                  decoration: ShapeDecoration(
                                                      color:  const Color(0xff0086C8),
                                                      shape: RoundedRectangleBorder(
                                                        borderRadius: BorderRadius.circular(10),
                                                      )
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets.all(3.0),
                                                    child: Image.asset(
                                                      ImageConstant.upi_icon,
                                                      fit: BoxFit.fill,
                                                      height: 40,
                                                    ),
                                                  ),
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    /*  Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      children: [
                                        GestureDetector(
                                          child: Container(
                                            height: 150,
                                            width: 150,
                                            decoration: BoxDecoration(
                                              border: Border.all(
                                                  color: Theme.of(context)
                                                      .primaryColor,
                                                  width: 2),
                                              borderRadius:
                                                  BorderRadius.circular(8),
                                            ),
                                            padding: EdgeInsets.fromLTRB(
                                                10, 15, 0, 0),
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Image.asset(
                                                  ImageConstant.cash_icon,
                                                  fit: BoxFit.cover,
                                                  height: 40,
                                                ),
                                                SizedBox(
                                                  height: 10,
                                                ),
                                                Text(
                                                  "Cash Payment",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 18,
                                                      color: Colors.black),
                                                ),
                                                SizedBox(
                                                  height: 8,
                                                ),
                                                Text(
                                                  "\u{20B9} ${staffData!!.revenue.today.cashPayment}",
                                                  style: TextStyle(
                                                      fontSize: 18,
                                                      fontWeight:
                                                          FontWeight.w700,
                                                      color: Colors.black),
                                                ),
                                              ],
                                            ),
                                          ),
                                          onTap: () {
                                            Navigator.push(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        StaffHomeCashPayment(
                                                          name: staffData!
                                                              .selfDetails.name
                                                              .toString(),
                                                          date: finalDate,
                                                        )));
                                          },
                                        ),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        GestureDetector(
                                          onTap: () {
                                            Navigator.push(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        StaffHomeOnlinePayment(
                                                          name: staffData!
                                                              .selfDetails.name
                                                              .toString(),
                                                          date: finalDate,
                                                        )));
                                          },
                                          child: Container(
                                            height: 150,
                                            width: 150,
                                            decoration: BoxDecoration(
                                              border: Border.all(
                                                  color: Theme.of(context)
                                                      .primaryColor,
                                                  width: 2),
                                              borderRadius:
                                                  BorderRadius.circular(8),
                                            ),
                                            padding: EdgeInsets.fromLTRB(
                                                10, 15, 0, 0),
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              children: [
                                                Image.asset(
                                                  ImageConstant.pay_icon,
                                                  fit: BoxFit.cover,
                                                  height: 30,
                                                ),
                                                SizedBox(
                                                  height: 20,
                                                ),
                                                Text(
                                                  "Online Payment",
                                                  style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 18,
                                                      color: Colors.black),
                                                ),
                                                SizedBox(
                                                  height: 8,
                                                ),
                                                Text(
                                                  "\u{20B9} ${staffData!.revenue.today.onlinePayment}",
                                                  style: TextStyle(
                                                      fontSize: 18,
                                                      fontWeight:
                                                          FontWeight.w700,
                                                      color: Colors.black),
                                                ),
                                              ],
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),*/
                                    /* SingleChildScrollView(
                                      scrollDirection: Axis.horizontal,
                                      child: Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.center,
                                        children: [
                                          GestureDetector(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StaffHomeCreditCardPayment(
                                                            name: staffData
                                                                .selfDetails
                                                                .name
                                                                .toString(),
                                                            date: finalDate,
                                                          )));
                                            },
                                            child: Container(
                                              height: 150,
                                              width: 100,
                                              decoration: BoxDecoration(
                                                border: Border.all(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    width: 2),
                                                borderRadius:
                                                    BorderRadius.circular(8),
                                              ),
                                              padding: EdgeInsets.fromLTRB(
                                                  10, 10, 0, 0),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.card_icon,
                                                    fit: BoxFit.cover,
                                                    height: 40,
                                                  ),
                                                  SizedBox(
                                                    height: 20,
                                                  ),
                                                  Text(
                                                    "Credit Card",
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        fontSize: 15,
                                                        color: Colors.black),
                                                  ),
                                                  SizedBox(
                                                    height: 8,
                                                  ),
                                                  Text(
                                                    "\u{20B9} ${staffData!.revenue.today.creditCard}",
                                                    style: TextStyle(
                                                        fontSize: 18,
                                                        fontWeight:
                                                            FontWeight.w700,
                                                        color: Colors.black),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                          const SizedBox(
                                            width: 10,
                                          ),
                                          GestureDetector(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StaffHomeDebitCardPayment(
                                                            name: staffData
                                                                .selfDetails
                                                                .name
                                                                .toString(),
                                                            date: finalDate,
                                                          )));
                                            },
                                            child: Container(
                                              height: 150,
                                              width: 100,
                                              decoration: BoxDecoration(
                                                border: Border.all(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    width: 2),
                                                borderRadius:
                                                    BorderRadius.circular(8),
                                              ),
                                              padding: EdgeInsets.fromLTRB(
                                                  10, 10, 0, 0),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.card_icon,
                                                    fit: BoxFit.cover,
                                                    height: 40,
                                                  ),
                                                  SizedBox(
                                                    height: 20,
                                                  ),
                                                  Text(
                                                    "Debit Card",
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        fontSize: 15,
                                                        color: Colors.black),
                                                  ),
                                                  SizedBox(
                                                    height: 8,
                                                  ),
                                                  Text(
                                                    "\u{20B9} ${staffData!.revenue.today.debitCard}",
                                                    style: TextStyle(
                                                        fontSize: 18,
                                                        fontWeight:
                                                            FontWeight.w700,
                                                        color: Colors.black),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                          const SizedBox(
                                            width: 10,
                                          ),
                                          GestureDetector(
                                            onTap: () {
                                              Navigator.push(
                                                  context,
                                                  CustomRoute(
                                                      builder: (context) =>
                                                          StaffHomeUpiPayment(
                                                            name: staffData
                                                                .selfDetails
                                                                .name
                                                                .toString(),
                                                            date: finalDate,
                                                          )));
                                            },
                                            child: Container(
                                              height: 150,
                                              width: 100,
                                              decoration: BoxDecoration(
                                                border: Border.all(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    width: 2),
                                                borderRadius:
                                                    BorderRadius.circular(8),
                                              ),
                                              padding: EdgeInsets.fromLTRB(
                                                  10, 15, 0, 0),
                                              child: Column(
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                children: [
                                                  Image.asset(
                                                    ImageConstant.upi_icon,
                                                    fit: BoxFit.cover,
                                                    height: 40,
                                                  ),
                                                  SizedBox(
                                                    height: 15,
                                                  ),
                                                  Text(
                                                    "UPI",
                                                    style: TextStyle(
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        fontSize: 15,
                                                        color: Colors.black),
                                                  ),
                                                  SizedBox(
                                                    height: 8,
                                                  ),
                                                  Text(
                                                    "\u{20B9} ${staffData!.revenue.today.upi}",
                                                    style: TextStyle(
                                                        fontSize: 18,
                                                        fontWeight:
                                                            FontWeight.w700,
                                                        color: Colors.black),
                                                  ),
                                                ],
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ),*/
                                  ],
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ),
                )
              : CustomLoader();
  }
}

class _SliverHeaderDelegate extends SliverPersistentHeaderDelegate {
  final double minHeight;
  final double maxHeight;
  final Widget child;

  _SliverHeaderDelegate({
    required this.minHeight,
    required this.maxHeight,
    required this.child,
  });

  @override
  double get minExtent => minHeight;

  @override
  double get maxExtent => maxHeight;

  @override
  Widget build(
      BuildContext context, double shrinkOffset, bool overlapsContent) {
    return SizedBox.expand(child: child);
  }

  @override
  bool shouldRebuild(_SliverHeaderDelegate oldDelegate) {
    return maxHeight != oldDelegate.maxHeight ||
        minHeight != oldDelegate.minHeight ||
        child != oldDelegate.child;
  }
}
