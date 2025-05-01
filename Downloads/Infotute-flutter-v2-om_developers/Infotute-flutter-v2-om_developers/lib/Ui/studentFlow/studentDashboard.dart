import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/home/studentHomeScreen.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/scheduleScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/models/student/StudentDashboardResponse.dart';
import 'package:infotute_app/provider/Student/studentDashboardProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../constant/service_constant.dart';
import '../notification/notificationScreen.dart';
import '../teachers flow/calendar/event/eventScreen.dart';
import 'inbox/mailScreen.dart';

class StudentDashboard extends StatefulWidget {
  StudentDashboard({Key? key, required this.accessToken}) : super(key: key);
  String accessToken;

  @override
  State<StudentDashboard> createState() => _StudentDashboardState();
}

class _StudentDashboardState extends State<StudentDashboard> {
  late FToast fToast;
  int _selectedIndex = 2;
  StudentDashboardResponse? studentResponse;
  late List<Widget> screen;
  setToken() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    setState(() {
      sharedPreferences.setString(
          ServiceConstant.staffToken, widget.accessToken);
    });
  }

  getToken() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    setState(() {
      String? token = sharedPreferences.getString(ServiceConstant.staffToken);
    });
    log("STAFF Token ${ServiceConstant.token}");
  }

  @override
  void initState() {
    log("StudentDashboard ${widget.accessToken}");
    fToast = FToast();
    fToast.init(context);
    setToken();
    getToken();
    screen = [
      ScheduleScreen(),
      NotificationScreen(
        isShow: false,
      ),
      StudentHomeScreen(
        accessToken: widget.accessToken,
      ),
      // EventScreen(edit: null,),
      MailScreen(
        isShow: false,
      ),

      // MyAccount(),
    ];

    /*fetchStudentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          studentResponse = response;
          print("studentResponse>>${studentResponse!.details}");
          _updateScreen();
        });
      }
    });*/
    super.initState();
  }

  Future<StudentDashboardResponse?> fetchStudentInfo() async {
    StudentDashboardResponse? response = await context
        .read<StudentDashboardProvider>()
        .getStudentInfo(widget.accessToken, fToast, context);
    return response;
  }

/*void _updateScreen() {
  setState(() {
    screen = [
      ScheduleScreen(),
      NotificationScreen(isShow: false,),
      StudentHomeScreen(),
      EventScreen(),
      MailScreen(isShow: false,),
      // MyAccount(),
    ];
  });
  setState(() {});
}*/

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: screen[_selectedIndex],
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
            borderRadius: BorderRadius.only(
                topRight: Radius.circular(10), topLeft: Radius.circular(10))),
        // padding: EdgeInsets.symmetric(vertical: 5),
        child: BottomNavigationBar(
            currentIndex: _selectedIndex,
            backgroundColor: Colors.white,
            showSelectedLabels: false,
            showUnselectedLabels: false,
            type: BottomNavigationBarType.fixed,
            onTap: (value) {
              _onItemTapped(value);
            },
            elevation: 2,
            items: [
              BottomNavigationBarItem(
                  icon: Image.asset(
                    ImageConstant.schedule,
                    height: 30,
                  ),
                  label: ""),
              BottomNavigationBarItem(
                  icon: Image.asset(
                    ImageConstant.notification,
                    height: 30,
                  ),
                  label: ""),
              BottomNavigationBarItem(
                  icon: Image.asset(
                    ImageConstant.home,
                    height: 30,
                  ),
                  label: ""),
              BottomNavigationBarItem(
                  icon: Image.asset(
                    ImageConstant.event,
                    height: 30,
                  ),
                  label: ""),
              BottomNavigationBarItem(
                  icon: Image.asset(
                    ImageConstant.inbox,
                    height: 30,
                  ),
                  label: ""),
            ]),
      ),
    );
  }

  void _onItemTapped(int index) {
    setState(() {
      _selectedIndex = index;
    });
  }
}
