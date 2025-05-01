// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:math';

import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/drawer/myDrawer.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/parent/parentDashboard.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/approvalScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/TeacherCalendar.dart';
import 'package:infotute_app/Ui/teachers%20flow/chekin/checkInScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Attendance/TeacherAttendanceScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/complainScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/leave/teacherLeaveScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/teacherLmsScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/upload/uploadScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/attendanceScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/widget/StudentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/regularize/regularizeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/visitors/visitorScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherHome.dart';
import 'package:infotute_app/models/Teacher/TeacherResponse.dart';
import 'package:infotute_app/models/searching/SearchingResponse.dart';
import 'package:infotute_app/provider/teacher/teacherProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/color/colorConstant.dart';
import '../../constant/seprator/mySeprator.dart';
import '../../constant/service_constant.dart';
import '../../models/MultiUserResponse.dart';
import '../../models/Teacher/checkIn/attendanceInOut/AttendanceInOutResponse.dart';
import '../../models/Teacher/markAttendance/MarkAttendanceResponse.dart';
import '../../provider/teacher/CheckIn/teacherCheckInProvider.dart';
import '../../provider/teacher/lms/TeacherLmsProvider.dart';
import '../StaffFlow/Staff Dashboard/staffDashboard2.dart';
import '../StaffFlow/staffAdminDashboard.dart';
import '../studentFlow/studentDashboard.dart';
import 'DashboardSearching/SerachingDeatilsScreen.dart';

class HomeScreen extends StatefulWidget {
  HomeScreen({Key? key}) : super(key: key);

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final TextEditingController _searchController = TextEditingController();
  String _searchKey = "";

  final List<Color> _alreadyUsedColors = [
    const Color(0xffD4E5EC),
    const Color(0xffF7E0D4),
    const Color(0xffD7F4F9),
    const Color(0xffF9E2D6),
    const Color(0xffD7F4F9),
    const Color(0xffD4E5EC),
  ];

  Color getRandomColor() {
    Random random = Random();
    int randomIndex = random.nextInt(_alreadyUsedColors.length);
    return _alreadyUsedColors[randomIndex];
  }

  late FToast fToast;
  late List<Widget> gridScreen;
  AttendanceInOutResponse? responseAttendance;
  bool checkInOut = false; // check in - false , check out - true
  String check = "0";
  bool isSwitch = false;
  bool isAdmin = false;
  List<MultiUserResponse>? listMultiUserResponse = [];
  String userType = "";
  TeacherResponse? teacherResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo();
    super.initState();
  }

  UserList? users;

  Future<void> fetchTeacherInfo() async {
    String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
    TeacherResponse? response =
        await context.read<TeacherProvider>().getTeacherInfo(fToast, context).then((value) {
          teacherResponse = value!;
          gridScreen = [
            const TeacherLmsScreen(),
            const TeacherCalendarScreen(),
            TeacherComplainScreen(isStaff: false),
            const UploadScreen(),
            TeacherAttendanceScreen(uniqueId: teacherResponse!.teacher!.unique_id!),
            const TeacherLeaveScreen(),
          ];
        });
    responseAttendance = await context
        .read<TeacherCheckInProvider>()
        .getAttendanceInOut(finalDate, context, fToast);
    if (responseAttendance != null) {
      if (responseAttendance!.inTime!.isNotEmpty &&
          responseAttendance!.outTime!.isEmpty) {
        checkInOut = true;
      } else {
        checkInOut = false;
      }
      if (responseAttendance!.inTime!.isNotEmpty &&
          responseAttendance!.outTime!.isNotEmpty) {
        check = "1";
      }
    }

    // get multi user api call
     await context
        .read<TeacherProvider>()
        .getMultiUser(fToast, context).then((value){
       listMultiUserResponse = value;
       if(value != null) {
         if (value!.length > 1) {
           setState(() {
             isSwitch = true;
           });
         }
       }
     });

    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    setState(() {
      userType = sharedPreferences.getString(ServiceConstant.userType)!;
      isAdmin = sharedPreferences.getBool(ServiceConstant.admin)!;
    });

    setState(() {});
  }

  @override
  void didChangeDependencies() {
    // print("Teacher HomeScreen reff ${refresh}");
    // TODO: implement didChangeDependencies
    // context.read<TeacherProvider>().getTeacherInfo(fToast, context);
    // if (imageLoad == true) {
    // fetchTeacherInfo();
    // imageLoad = false;
    // setState(() {});
    // } else {}
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherProvider>();
    // final teacherData = provider.teacherResponse!.teacher;

    return provider.teacherResponse != null &&
            provider.teacherResponse.toString().isNotEmpty
        ? Scaffold(
            appBar: AppBar(
              backgroundColor: const Color(0xff0E7DC0),
              //Theme.of(context).primaryColor,
              elevation: 0,
              iconTheme: const IconThemeData(color: Color(0xff023751)),
              titleSpacing: -1,
              // title: TextFormField(
              //   style: TextStyle(color: Colors.white),
              //   decoration: InputDecoration(
              //     isDense: true,
              //     filled: true,
              //     fillColor: Colors.blue.shade200,
              //     hintText: "Search User",
              //     suffixIcon: Icon(
              //       Icons.search,
              //       size: 24,
              //       color: Colors.white,
              //     ),
              //     contentPadding:
              //         EdgeInsets.only(left: 10, top: 10, bottom: 10),
              //     border: OutlineInputBorder(
              //       borderSide: BorderSide.none,
              //       borderRadius: BorderRadius.circular(10),
              //     ),
              //   ),
              // ),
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
                        users = suggestion;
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

                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) => SearchingDetailsScreen(
                                      users: users!,
                                    )));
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
                  icon: provider.teacherResponse!.teacher!
                                  .pushNotificationCount !=
                              null &&
                          provider.teacherResponse!.teacher!
                                  .pushNotificationCount !=
                              "0"
                      ? badge.Badge(
                          // Use the value of push_notification_count from the parentResponse to set the badge count
                          badgeContent: Text(
                            provider.teacherResponse!.teacher!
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
                const SizedBox(
                  width: 10,
                ),
              ],
            ),
            drawer: MyDrawer(
              name: provider.teacherResponse!.teacher!.details!.teacherFirstName
                  .toString(),
              email: provider.teacherResponse!.teacher!.details!.teacherEmail
                  .toString(),
              photo: provider.teacherResponse!.teacher!.details!.teacherPhoto
                  .toString(),
              user: 'teacher',
              id: provider.teacherResponse!.teacher!.unique_id.toString(),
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
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceBetween,
                                  children: [
                                    Column(
                                      mainAxisAlignment: MainAxisAlignment.start,
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          "${provider.teacherResponse!.teacher!.details!.teacherFirstName.toString()} ${provider.teacherResponse!.teacher!.details!.teacherLastName.toString()}",
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w700,
                                              fontSize: 20,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(
                                          height: 5,
                                        ),
                                        Text(
                                          provider.teacherResponse!.teacher!
                                              .details!.teacherDesignation
                                              .toString(),
                                          style: const TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(
                                          height: 15,
                                        ),
                                      ],
                                    ),
                                    if(isSwitch)
                                      Padding(
                                      padding: EdgeInsets.only(right: 20),
                                      child: InkWell(
                                        onTap: () async {
                                          SharedPreferences sharedPreferences =
                                          await SharedPreferences.getInstance();
                                          String user = "";
                                          for(var type in listMultiUserResponse!){
                                            if(type.user_type != userType){
                                              user = type.user_type!;
                                              sharedPreferences.setString(ServiceConstant.refreshToken, type.refresh_token!);
                                              sharedPreferences.setString(ServiceConstant.token, type.access_token!);
                                              sharedPreferences.setString(ServiceConstant.userType, type.user_type!);
                                            }
                                          }
                                          if(user == "student") {
                                            Navigator.pushReplacement(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        StudentDashboard(
                                                          accessToken:
                                                          listMultiUserResponse![0]
                                                              .access_token
                                                              .toString(),
                                                        )));
                                          } else if(user == "parent"){
                                            Navigator.pushReplacement(
                                                context,
                                                CustomRoute(
                                                    builder: (context) =>
                                                        ParentDashboard()));
                                          } else if(user == "staff"){
                                            if (isAdmin == false) {
                                              Navigator.pushReplacement(
                                                  context, CustomRoute(builder: (context) => StaffDashboard()));
                                            } else {

                                              Navigator.pushReplacement(context,
                                                  CustomRoute(builder: (context) => StaffDashboard2()));
                                            }
                                          }
                                        },
                                        child: Column(
                                          children: [
                                            Image.asset(ImageConstant.switch_acc_icon,height: 40,width: 40,),
                                            Text("Switch",style: TextStyle(color: Colors.white),)
                                          ],
                                        ),
                                      ),
                                    )
                                  ],
                                ),
                                Card(
                                  elevation: 5,
                                  shadowColor: Colors.black54,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(25),
                                  ),
                                  color: Colors.blue.shade400,
                                  //Theme.of(context).primaryColor,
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
                                                        .teacherResponse!
                                                        .teacher!
                                                        .details!
                                                        .teacherPhoto
                                                        .toString()
                                                        .isNotEmpty &&
                                                    provider
                                                            .teacherResponse!
                                                            .teacher!
                                                            .details!
                                                            .teacherPhoto !=
                                                        null
                                                ? DecorationImage(
                                                    image: NetworkImage(provider
                                                        .teacherResponse!
                                                        .teacher!
                                                        .details!
                                                        .teacherPhoto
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
                                                          .teacherResponse!
                                                          .teacher!
                                                          .details!
                                                          .teacherPhone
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
                                                          color: Colors.white),
                                                    ),
                                                    const SizedBox(
                                                      width: 5,
                                                    ),
                                                    Text(
                                                      provider.teacherResponse!
                                                          .teacher!.unique_id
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
                                                  provider
                                                      .teacherResponse!
                                                      .teacher!
                                                      .details!
                                                      .teacherEmail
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
                    delegate: SliverHeaderDelegate(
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
                                                    ApprovalScreen(isTeacher: true,)));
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
                                      onTap: () async {
                                        if (check == "1") {
                                          Fluttertoast.showToast(
                                              msg:
                                                  "You have already marked in for the day");
                                        } else if (check == "0") {
                                          var result = await Navigator.push(
                                              context,
                                              CustomRoute(
                                                  builder: (context) =>
                                                      const CheckInScreen()));
                                          if (result) {
                                            await fetchTeacherInfo();
                                          }
                                        }
                                      },
                                      child: Image.asset(
                                        checkInOut
                                            ? ImageConstant.checkOut
                                            : ImageConstant.checkIn,
                                        height: 50,
                                      ),
                                    ),
                                    InkWell(
                                      onTap: () {
                                        Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    AttendanceScreen(
                                                      name:
                                                          "${provider.teacherResponse!.teacher!.details!.teacherFirstName.toString()} ${provider.teacherResponse!.teacher!.details!.teacherLastName.toString()}",
                                                      image: provider
                                                          .teacherResponse!
                                                          .teacher!
                                                          .details!
                                                          .teacherPhoto
                                                          .toString(),
                                                    )));
                                      },
                                      child: Image.asset(
                                        ImageConstant.markAttendance,
                                        height: 50,
                                        color: Colors.white,
                                      ),
                                    ),
                                  ],
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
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
                                      checkInOut ? "Check out" : "Check in",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w600,
                                          fontSize: 12,
                                          color: Colors.white),
                                      textAlign: TextAlign.center,
                                    )),
                                    Flexible(
                                        child: Text(
                                      "Mark Attendance",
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
                itemCount: homeModelList.length,
                itemBuilder: (context, index) {
                  return InkWell(
                    onTap: () {
                      Navigator.push(context,
                          CustomRoute(builder: (context) => gridScreen[index]));
                    },
                    child: Container(
                      decoration: BoxDecoration(
                        color: _alreadyUsedColors[index],
                        // color: getRandomColor(),
                        borderRadius: BorderRadius.circular(25),
                      ),
                      child: Padding(
                        padding: const EdgeInsets.all(4.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.center,
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Image.asset(
                              homeModelList[index].image,
                              fit: BoxFit.cover,
                              height: 100,
                            ),
                            const SizedBox(
                              height: 5,
                            ),
                            Text(
                              homeModelList[index].name,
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

class SliverHeaderDelegate extends SliverPersistentHeaderDelegate {
  final double minHeight;
  final double maxHeight;
  final Widget child;

  SliverHeaderDelegate({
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
  bool shouldRebuild(SliverHeaderDelegate oldDelegate) {
    return maxHeight != oldDelegate.maxHeight ||
        minHeight != oldDelegate.minHeight ||
        child != oldDelegate.child;
  }
}
