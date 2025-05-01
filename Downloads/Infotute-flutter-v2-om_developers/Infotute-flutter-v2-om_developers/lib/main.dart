// ignore_for_file: prefer_const_literals_to_create_immutables, prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:camera/camera.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:firebase_messaging/firebase_messaging.dart';

import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_downloader/flutter_downloader.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:get/get.dart';

import 'package:infotute_app/Ui/splash/splashScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/MyComplains/myComplainScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/busTrack/busTrackScreen.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/provider/SettingsProvider.dart';
import 'package:infotute_app/provider/Student/StudentLibraryProvider.dart';
import 'package:infotute_app/provider/Student/StudentfinanceProvider.dart';
import 'package:infotute_app/provider/changePasswordProvider.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:infotute_app/provider/codeProvider.dart';
import 'package:infotute_app/provider/loginProvider.dart';
import 'package:infotute_app/provider/logoutProvider.dart';
import 'package:infotute_app/provider/notifictionProvider.dart';
import 'package:infotute_app/provider/organizationSettingProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:infotute_app/provider/Student/studentAttendanceProvider.dart';
import 'package:infotute_app/provider/Student/studentCalendarProvider.dart';
import 'package:infotute_app/provider/Student/studentComplainProvider.dart';
import 'package:infotute_app/provider/Student/studentDashboardProvider.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:infotute_app/provider/Student/studentMailInboxProvider.dart';
import 'package:infotute_app/provider/Student/studentResultProvider.dart';
import 'package:infotute_app/provider/Student/studentVisitorsProvider.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:infotute_app/provider/staff/Approval/staffApprovalProvider.dart';
import 'package:infotute_app/provider/staff/Attendance/Staff%20Attendance/staffAdminAttendanceProvider.dart';
import 'package:infotute_app/provider/staff/HRMS/HrmsStaff/staffHrmStaffProvider.dart';
import 'package:infotute_app/provider/staff/HRMS/HrmsTeacher/staffHrmsTeacherProvider.dart';
import 'package:infotute_app/provider/staff/Home/homeProvider.dart';
import 'package:infotute_app/provider/staff/staffProvider.dart';
import 'package:infotute_app/provider/teacher/Approval/teacherApprovalProvider.dart';
import 'package:infotute_app/provider/teacher/CheckIn/teacherCheckInProvider.dart';
import 'package:infotute_app/provider/teacher/attendance/teacherAttendanceProvider.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:infotute_app/provider/teacher/complain/TeacherComplainProvider.dart';
import 'package:infotute_app/provider/teacher/leave/teacherLeaveProvider.dart';
import 'package:infotute_app/provider/teacher/lms/MarkAndGrade/teacherMarkAndGradeProvider.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/assignment/teacherAssignmentProvider.dart';
import 'package:infotute_app/provider/teacher/lms/flip/teacherFlipProvider.dart';
import 'package:infotute_app/provider/teacher/lms/homework/teacherHomeworkProvider.dart';
import 'package:infotute_app/provider/teacher/lms/quiz/teacherQuizProvider.dart';
import 'package:infotute_app/provider/teacher/lms/student/TeacherLmsStudentProvider.dart';
import 'package:infotute_app/provider/teacher/lms/workshop/teacherWorkshopProvider.dart';
import 'package:infotute_app/provider/teacher/markAttendance/TeacherMarkAttendanceProvider.dart';
import 'package:infotute_app/provider/teacher/teacherProvider.dart';
import 'package:infotute_app/provider/teacher/upload/TeacherUpladProvider.dart';
import 'package:infotute_app/provider/teacher/visitor/teacherVisitorProvider.dart';
import 'package:month_year_picker/month_year_picker.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'Ui/notification/widget/notificationService/notifications.dart';
import 'constant/data/api_repository.dart';

late List<CameraDescription> cameras;
final FlutterLocalNotificationsPlugin flutterLocalNotificationsPlugin =
    FlutterLocalNotificationsPlugin();

Future<void> backgroundHandler(RemoteMessage message) async {
  NotificationService.showNotification(message);

  print("DGHGG");
  print(message.data.toString());
  print(message.notification!.title);
  print(message.notification!.body);

}

Future<void> main() async {
  log("void main");
  WidgetsFlutterBinding.ensureInitialized();
  await Firebase.initializeApp();
  FirebaseMessaging.onBackgroundMessage(backgroundHandler);
  await FlutterDownloader.initialize();
  NotificationService.initialize();

  await flutterLocalNotificationsPlugin
      .resolvePlatformSpecificImplementation<
          AndroidFlutterLocalNotificationsPlugin>()
      ?.createNotificationChannel(AndroidNotificationChannel(
        'high_importance_channel',
        "High Importance Notifications",
        importance: Importance.high,
      ));
  cameras = await availableCameras();

  SystemChrome.setPreferredOrientations([
    DeviceOrientation.portraitUp,
    DeviceOrientation.portraitDown,
  ]);

  runApp(const MyApp());
}

class MyApp extends StatefulWidget {
  const MyApp({super.key});

  @override
  State<MyApp> createState() => _MyAppState();
}

class _MyAppState extends State<MyApp> {
  getUserToken() async {
    SharedPreferences prefs = await SharedPreferences.getInstance();
    setState(() {
      ServiceConstant.fcmTokenValue =
          prefs.getString(ServiceConstant.fcmToken) ?? "No fcmToken";
    });
    print("GLOBAL FCM MAIN DART TOKEN ${ServiceConstant.fcmTokenValue}");
  }

  ApiRepository apiRepository = ApiRepository();

  FToast fToast = FToast();
  String deviceName = "";
  String deviceModelName = "";

  @override
  void initState() {
    // deviceToken();
    // saveDeviceToken();
    FirebaseMessaging.instance.requestPermission();

    SystemChrome.setPreferredOrientations([
      DeviceOrientation.portraitUp,
      DeviceOrientation.portraitDown,
    ]);
    FirebaseMessaging.instance.getToken().then((token) async {
      SharedPreferences preferences = await SharedPreferences.getInstance();
      preferences.setString(ServiceConstant.fcmToken, "$token");

      print("TOKEN VALUE=>>>>>>>>>>>>>> $token");
    });

    FirebaseMessaging.instance.getInitialMessage().then(
      (message) {
        print("FirebaseMessaging.instance.getInitialMessage");
        if (message != null) {
          print("New Notification");
        }
      },
    );

    FirebaseMessaging.onMessage.listen(
      (message) async {
        print("FirebaseMessaging.onMessage.listen");
        if (message.notification != null) {
          print(message.notification!.title);
          print(message.notification!.body);
          print("message.data11 ${message.data}");
          await NotificationService.showNotification(message);
        }
      },
    );

    FirebaseMessaging.onMessageOpenedApp.listen(
      (message) {
        print("FirebaseMessaging.onMessageOpenedApp.listen");
        if (message.notification != null) {
          print(message.notification!.title);
          print(message.notification!.body);
          print("message.data22 ${message.data['_id']}");
          NotificationService.showNotification(message);
        }
      },
    );
    getUserToken();

    super.initState();
  }

  // This widget is the root of your application.
  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider<LoginProvider>(
            create: (context) => LoginProvider()),
        ChangeNotifierProvider<CodeProvider>(
            create: (context) => CodeProvider()),
        ChangeNotifierProvider<ParentDashboardProvider>(
            create: (context) => ParentDashboardProvider()),
        ChangeNotifierProvider<ChangePasswordProvider>(
            create: (context) => ChangePasswordProvider()),
        ChangeNotifierProvider<LogoutProvider>(
            create: (context) => LogoutProvider()),
        ChangeNotifierProvider<StudentVisitorsProvider>(
            create: (context) => StudentVisitorsProvider()),
        ChangeNotifierProvider<StudentMailInboxProvider>(
            create: (context) => StudentMailInboxProvider()),
        ChangeNotifierProvider<NotificationProvider>(
            create: (context) => NotificationProvider()),
        ChangeNotifierProvider<ClassScheduleProvider>(
            create: (context) => ClassScheduleProvider()),
        ChangeNotifierProvider<StudentLmsSubjectProvider>(
            create: (context) => StudentLmsSubjectProvider()),
        ChangeNotifierProvider<StudentFinanceProvider>(
            create: (context) => StudentFinanceProvider()),
        ChangeNotifierProvider<StudentCalendarProvider>(
            create: (context) => StudentCalendarProvider()),
        ChangeNotifierProvider<TeacherProvider>(
            create: (context) => TeacherProvider()),
        ChangeNotifierProvider<OrganizationSettingProvider>(
            create: (context) => OrganizationSettingProvider()),
        ChangeNotifierProvider<StudentComplainProvider>(
            create: (context) => StudentComplainProvider()),
        ChangeNotifierProvider<StudentDashboardProvider>(
            create: (context) => StudentDashboardProvider()),
        ChangeNotifierProvider<SettingsProvider>(
            create: (context) => SettingsProvider()),
        ChangeNotifierProvider<StudentResultProvider>(
            create: (context) => StudentResultProvider()),
        ChangeNotifierProvider<StudentLibraryProvider>(
            create: (context) => StudentLibraryProvider()),
        ChangeNotifierProvider<StudentAttendanceProvider>(
            create: (context) => StudentAttendanceProvider()),
        ChangeNotifierProvider<TeacherVisitorProvider>(
            create: (context) => TeacherVisitorProvider()),
        ChangeNotifierProvider<TeacherMarkAttendanceProvider>(
            create: (context) => TeacherMarkAttendanceProvider()),
        ChangeNotifierProvider<TeacherComplainProvider>(
            create: (context) => TeacherComplainProvider()),
        ChangeNotifierProvider<TeacherLmsProvider>(
            create: (context) => TeacherLmsProvider()),
        ChangeNotifierProvider<TeacherAssignmentProvider>(
            create: (context) => TeacherAssignmentProvider()),
        ChangeNotifierProvider<TeacherHomeworkProvider>(
            create: (context) => TeacherHomeworkProvider()),
        ChangeNotifierProvider<TeacherQuizProvider>(
            create: (context) => TeacherQuizProvider()),
        ChangeNotifierProvider<TeacherWorkshopProvider>(
            create: (context) => TeacherWorkshopProvider()),
        ChangeNotifierProvider<TeacherFlipProvider>(
            create: (context) => TeacherFlipProvider()),
        ChangeNotifierProvider<TeacherCalendarProvider>(
            create: (context) => TeacherCalendarProvider()),
        ChangeNotifierProvider<TeacherUploadProvider>(
            create: (context) => TeacherUploadProvider()),
        ChangeNotifierProvider<TeacherAttendanceProvider>(
            create: (context) => TeacherAttendanceProvider()),
        ChangeNotifierProvider<TeacherLeaveProvider>(
            create: (context) => TeacherLeaveProvider()),
        ChangeNotifierProvider<TeacherMarkAndGradeProvider>(
            create: (context) => TeacherMarkAndGradeProvider()),
        ChangeNotifierProvider<TeacherLmsStudentProvider>(
            create: (context) => TeacherLmsStudentProvider()),
        ChangeNotifierProvider<TeacherApprovalProvider>(
            create: (context) => TeacherApprovalProvider()),
        ChangeNotifierProvider<TeacherCheckInProvider>(
            create: (context) => TeacherCheckInProvider()),
        ChangeNotifierProvider<StaffProvider>(
            create: (context) => StaffProvider()),
        ChangeNotifierProvider<StaffAcademicProvider>(
            create: (context) => StaffAcademicProvider()),
        ChangeNotifierProvider<StaffApprovalProvider>(
            create: (context) => StaffApprovalProvider()),
        ChangeNotifierProvider<StaffHrmsTeacherProvider>(
            create: (context) => StaffHrmsTeacherProvider()),
        ChangeNotifierProvider<StaffHrmsStaffProvider>(
            create: (context) => StaffHrmsStaffProvider()),
        ChangeNotifierProvider<StaffHomeProvider>(
            create: (context) => StaffHomeProvider()),
        ChangeNotifierProvider<StaffAdminAttendanceProvider>(
            create: (context) => StaffAdminAttendanceProvider()),
      ],
      child: GetMaterialApp(
        builder: (context, child) {
          return MediaQuery(
            data: MediaQuery.of(context).copyWith(textScaler: TextScaler.linear(1.0)),
            child: child!,
          );
        },
        title: 'Infotute',
        theme: ThemeData(
          primaryColor: const Color(0xff0B7BBF),
        ),
        debugShowCheckedModeBanner: false,
        home: const SplashScreen(),
        // home: StaffDashboard2(),
        localizationsDelegates: [
          /*  GlobalWidgetsLocalizations.delegate,
          GlobalMaterialLocalizations.delegate,*/
          MonthYearPickerLocalizations.delegate,
        ],
        routes: {
          BusTrackScreen.routeName: (ctx) => const BusTrackScreen(),
          MyComplainScreen.routeName: (ctx) => const MyComplainScreen(),
        },
      ),
    );
  }

  deviceToken() async {
    DeviceInfoPlugin deviceInfo = DeviceInfoPlugin();
    AndroidDeviceInfo androidInfo = await deviceInfo.androidInfo;

    if (Platform.isAndroid) {
      AndroidDeviceInfo androidInfo = await deviceInfo.androidInfo;
      setState(() {
        deviceName = androidInfo.brand;
        deviceModelName = androidInfo.model;
      });
    } else {
      final iosInfo = await deviceInfo.iosInfo;
      setState(() {
        deviceName = iosInfo.name;
        deviceModelName = iosInfo.model;
      });
    }
    // print('Running on  ${androidInfo.brand} ${androidInfo.model}');
    print('Running on  ${deviceName} ${deviceModelName}');
  }

  Future<void> saveDeviceToken() async {
    log("saveDeviceToken Api Calling");
    apiRepository.saveDeviceToken(deviceModelName,context);
  }
}
