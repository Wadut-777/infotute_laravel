// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables, prefer_const_constructors_in_immutables

import 'dart:math';

import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Academic/academicScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/HomeGridScreen/libraryInfoDetails.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/HomeGridScreen/staffAttendanceScreen.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/HomeGridScreen/staffCalendar2.dart';
import 'package:infotute_app/Ui/drawer/myDrawer.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/cafeteria/studentCafeteriaScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/approvalScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/TeacherCalendar.dart';
import 'package:infotute_app/Ui/teachers%20flow/chekin/checkInScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Attendance/TeacherAttendanceScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/complainScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/leave/teacherLeaveScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/teacherLmsScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/upload/uploadScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/attendanceScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/regularize/regularizeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/visitors/visitorScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherHome.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:infotute_app/models/staff/StaffResponse.dart';
import 'package:infotute_app/provider/staff/staffProvider.dart';
import 'package:infotute_app/provider/teacher/teacherProvider.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;

import '../../../constant/seprator/mySeprator.dart';
import '../../../provider/teacher/lms/TeacherLmsProvider.dart';
import '../../teachers flow/DashboardSearching/SerachingDeatilsScreen.dart';
import '../Staff Dashboard/HomeGridScreen/Cafeteria/staffCafeteriaScreen.dart';
import '../Staff Dashboard/HomeGridScreen/StaffLeavesScreen.dart';

class StaffHomeScreen2 extends StatefulWidget {
  StaffHomeScreen2({Key? key, this.switchUser}) : super(key: key);
  bool? switchUser;

  @override
  State<StaffHomeScreen2> createState() => _StaffHomeScreen2State();
}

class _StaffHomeScreen2State extends State<StaffHomeScreen2> {
  final TextEditingController _searchController = TextEditingController();
  String _searchKey = "";
  final List<Color> _alreadyUsedColors = [
    const Color(0xffD4E5EC),
    const Color(0xffF7E0D4),
    const Color(0xffD7F4F9),
    const Color(0xffF9E2D6),
  ];
  Color getRandomColor() {
    Random random = Random();
    int randomIndex = random.nextInt(_alreadyUsedColors.length);
    return _alreadyUsedColors[randomIndex];
  }

  String userId = '';

  late FToast fToast;
  late List<Widget> gridScreen;

  Future<StaffResponse?> fetchTeacherInfo() async {
    StaffResponse? response;
        await context.read<StaffProvider>().getStaffInfo(fToast, context).then((value) {
          setState(() {});
          response = value;
          print("object ${value!.staff!.uniqueId}");
          userId = value.staff!.uniqueId.toString();
        });

    return response;
  }

  @override
  void initState() {
    print("StaffHomeScreen2,,,");
    print("Swtich User ${widget.switchUser}");

    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo().then((value) {
      // setState(() {
      //   userId = value!.staff!.uniqueId.toString();
      // });
    });
    print("STaff Dash 2 $userId");
    gridScreen = [
      StaffLibraryInfoDetails(
        uniqueId: userId,
      ),
      // const TeacherComplainScreen(),
      TeacherComplainScreen(isStaff: true),
      StaffAttendanceScreen2(),
      const StaffCalendarScreen2(),
      VisitorScreen(),
      const StaffLeaveScreen(),
      const UploadScreen(),
      StaffCafeteriaScreen(),
      AcademicScreen(),
    ];
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<StaffProvider>();

    // var staff = provider.staffResponse!.staff!;
    // final teacherData = provider.teacherResponse!.teacher;

    // return Scaffold(
    //   appBar: AppBar(),
    // );
    return provider.staffResponse != null &&
            provider.staffResponse.toString().isNotEmpty
        ? Scaffold(
            appBar: AppBar(
              titleSpacing: -1,
              backgroundColor:
                  const Color(0xff0E7DC0), //Theme.of(context).primaryColor,
              elevation: 0,
              iconTheme: const IconThemeData(color: Color(0xff023751)),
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
                                          image: NetworkImage(
                                              suggestion.userImage.toString()),
                                          fit: BoxFit.cover,
                                        )
                                      : DecorationImage(
                                          image:
                                              AssetImage(ImageConstant.student),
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
                                          color: Colors.black, fontSize: 16),
                                    ),
                                  ),
                                  Text(
                                    "(${suggestion.userType.toString()})",
                                    style: const TextStyle(
                                        fontSize: 14, color: Colors.black),
                                  ),
                                ],
                              ),
                              subtitle: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                      "Designation: ${suggestion.designation.toString()}",
                                      style: TextStyle(
                                          color: Theme.of(context).primaryColor,
                                          fontSize: 12)),
                                  Text(
                                      "UniqueId: ${suggestion.uniqueId.toString()}",
                                      style: TextStyle(
                                          color: Theme.of(context).primaryColor,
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
                  icon: provider.staffResponse!.staff!.pushNotificationCount! !=
                              null &&
                          provider.staffResponse!.staff!
                                  .pushNotificationCount! !=
                              "0"
                      ? badge.Badge(
                          // Use the value of push_notification_count from the parentResponse to set the badge count
                          badgeContent: Text(
                            provider.staffResponse!.staff!.pushNotificationCount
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
            drawer: MyDrawer(
              name: provider.staffResponse!.staff!.details!.staffFirstName
                  .toString(),
              email:
                  provider.staffResponse!.staff!.details!.staffEmail.toString(),
              photo:
                  provider.staffResponse!.staff!.details!.staffPhoto.toString(),
              user: 'teacher',
              id: provider.staffResponse!.staff!.uniqueId.toString(),
            ),
            body: NestedScrollView(
              headerSliverBuilder:
                  (BuildContext context, bool innerBoxIsScrolled) {
                return <Widget>[
                  SliverAppBar(
                    expandedHeight: 200.0,
                    floating: false,
                    automaticallyImplyLeading: false,
                    pinned: false,
                    flexibleSpace: FlexibleSpaceBar(
                      centerTitle: true,
                      /*title: Text("Collapsing Toolbar",
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 16.0,
                      )),*/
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
                            padding: const EdgeInsets.symmetric(horizontal: 10),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  children: [
                                    Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          "${provider.staffResponse!.staff!.details!.staffFirstName.toString()} ${provider.staffResponse!.staff!.details!.staffLastName.toString()}",
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w700,
                                              fontSize: 20,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(height: 5),
                                        Text(
                                          provider.staffResponse!.staff!
                                              .details!.staffDesignation
                                              .toString(),
                                          style: const TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.white),
                                        ),
                                      ],
                                    ),
                                    Spacer(),
                                    widget.switchUser == true
                                        ? GestureDetector(
                                            onTap: () {
                                              Navigator.pop(context);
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
                                                  "Switch To Principal",
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      color: Colors.white),
                                                ),
                                              ],
                                            ),
                                          )
                                        : Container(),
                                  ],
                                ),
                                const SizedBox(
                                  height: 15,
                                ),
                                Card(
                                  elevation: 5,
                                  shadowColor: Colors.black54,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(25),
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
                                                color: Colors.white, width: 2),
                                            image: provider
                                                        .staffResponse!
                                                        .staff!
                                                        .details!
                                                        .staffPhoto
                                                        .toString()
                                                        .isNotEmpty &&
                                                    provider
                                                            .staffResponse!
                                                            .staff!
                                                            .details!
                                                            .staffPhoto !=
                                                        null
                                                ? DecorationImage(
                                                    image: NetworkImage(provider
                                                        .staffResponse!
                                                        .staff!
                                                        .details!
                                                        .staffPhoto
                                                        .toString()),
                                                    fit: BoxFit.cover,
                                                    alignment: Alignment.center)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.teacher),
                                                    fit: BoxFit.cover,
                                                    alignment:
                                                        Alignment.centerLeft),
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
                                                        ImageConstant.phone,
                                                        fit: BoxFit.cover,
                                                      ),
                                                    ),
                                                    const SizedBox(
                                                      width: 5,
                                                    ),
                                                    Text(
                                                      provider
                                                          .staffResponse!
                                                          .staff!
                                                          .details!
                                                          .staffPhone
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 10,
                                                          color: Colors.white),
                                                    ),
                                                  ],
                                                ),
                                                const SizedBox(
                                                  width: 20,
                                                ),
                                                Row(
                                                  children: [
                                                    const Text(
                                                      "UID:",
                                                      style: TextStyle(
                                                          fontSize: 12,
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          color: Colors.black),
                                                    ),
                                                    const SizedBox(
                                                      width: 5,
                                                    ),
                                                    Text(
                                                      provider.staffResponse!
                                                          .staff!.uniqueId
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 10,
                                                          color: Colors.white),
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
                                                  provider.staffResponse!.staff!
                                                      .details!.staffEmail
                                                      .toString(),
                                                  style: const TextStyle(
                                                      fontWeight:
                                                          FontWeight.w400,
                                                      fontSize: 10,
                                                      color: Colors.white),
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
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                SizedBox(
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
                                                    ApprovalScreen(isTeacher: false,)));
                                      },
                                      child: Image.asset(
                                        ImageConstant.approvals,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    const VisitorScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.visitors,
                                        height: 50,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    const RegularizeScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.regularization,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    const CheckInScreen()));
                                      },
                                      child: Image.asset(
                                        ImageConstant.checkIn,
                                        height: 50,
                                      ),
                                    ),
                                    /*InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    AttendanceScreen(
                                                      name:
                                                          "${staff.details!.staffFirstName.toString()} ${staff.details!.staffLastName.toString()}",
                                                      image: staff
                                                          .details!.staffPhoto
                                                          .toString(),
                                                    )));
                                      },
                                      child: Image.asset(
                                        ImageConstant.markAttendance,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),*/
                                  ],
                                ),
                                const SizedBox(height: 5),
                                Row(
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceEvenly,
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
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
                                      "Visitors",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Regularize",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Check In",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    // Flexible(
                                    //     child: Text(
                                    //   "Mark Attendanc",
                                    //   style: TextStyle(
                                    //       fontWeight: FontWeight.w600,
                                    //       fontSize: 12,
                                    //       color: Colors.white),
                                    //   textAlign: TextAlign.center,
                                    // )),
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
              body: GridView.builder(
                padding: const EdgeInsets.symmetric(vertical: 20),
                shrinkWrap: true,
                // physics: NeverScrollableScrollPhysics(),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                    crossAxisCount: 2,
                    childAspectRatio: 1 / 5,
                    crossAxisSpacing: 20,
                    mainAxisSpacing: 20,
                    mainAxisExtent: 200),
                itemCount: staffHome2List.length,
                itemBuilder: (context, index) {
                  return InkWell(
                    onTap: () {
                      Navigator.push(context,
                          CustomRoute(builder: (context) => gridScreen[index]));
                    },
                    child: Container(
                      decoration: BoxDecoration(
                        color: getRandomColor(),
                        borderRadius: BorderRadius.circular(25),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(4.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Image.asset(
                              staffHome2List[index].image,
                              fit: BoxFit.cover,
                              height: 100,
                            ),
                            const SizedBox(
                              height: 5,
                            ),
                            Text(
                              staffHome2List[index].name,
                              style: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                              textAlign: TextAlign.center,
                            )
                          ],
                        ),
                      ),
                    ),
                  );
                },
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
