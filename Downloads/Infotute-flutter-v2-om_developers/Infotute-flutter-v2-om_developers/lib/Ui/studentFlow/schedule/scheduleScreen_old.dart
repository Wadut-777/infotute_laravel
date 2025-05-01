/*
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/widget/scheduleAlert.dart';
import 'package:infotute_app/Ui/studentFlow/schedule/widget/scheduleNotification.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../notification/notificationScreen.dart';

class ScheduleScreen extends StatefulWidget {
  ScheduleScreen({required this.students});
  Students students;

  @override
  State<ScheduleScreen> createState() => _ScheduleScreenState();
}

class _ScheduleScreenState extends State<ScheduleScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());


  @override
  void initState() {
    _tabController = new TabController(length: 2, vsync: this);
    fToast = FToast();
    fToast.init(context);

    super.initState();
  }

  @override
  Widget build(BuildContext context) {
  // final  provider = context.watch<ClassScheduleProvider>();
    return Scaffold(
      backgroundColor: Colors.white,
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
            icon: const Icon(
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
          Container(
            height: 200,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(ImageConstant.studentBg),
                  fit: BoxFit.cover),
            ),
            padding: EdgeInsets.symmetric(horizontal: 15),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.end,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Stack(
                  fit: StackFit.loose,
                  clipBehavior: Clip.none,
                  alignment: Alignment.topLeft,
                  children: [
                    Card(
                      elevation: 5,
                      shadowColor: Colors.black54,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(25),
                      ),
                      color: Colors
                          .blue.shade400, //Theme.of(context).primaryColor,
                      child: Padding(
                        padding: const EdgeInsets.symmetric(
                            vertical: 15, horizontal: 20),
                        child: Center(
                          child: Column(
                            // crossAxisAlignment: CrossAxisAlignment.center,

                            children: [
                              Text(
                                "${widget.students.details!.student_first_name.toString()} ${widget.students.details!.student_last_name.toString()}",
                                style: TextStyle(
                                    fontSize: 20,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              Row(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  const SizedBox(
                                    width: 40,
                                  ),
                                  Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: const [
                                      Text(
                                        "Class:",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 12,
                                            color: Colors.black),
                                      ),
                                      SizedBox(
                                        height: 5,
                                      ),
                                      Text(
                                        "Section:",
                                        style: TextStyle(
                                            fontSize: 12,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.black),
                                      ),
                                    ],
                                  ),
                                  const SizedBox(
                                    width: 8,
                                  ),
                                  Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        widget.students.class_details!.name
                                            .toString(),
                                        style: TextStyle(
                                            fontSize: 14,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.white),
                                      ),
                                      SizedBox(
                                        height: 5,
                                      ),
                                      Text(
                                        widget.students.section_details!.name
                                            .toString(),
                                        style: TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 14,
                                            color: Colors.white),
                                      ),
                                    ],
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
                    ),
                    Positioned(
                      top: -30,
                      left: 20,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          Container(
                            height: 80,
                            width: 80,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(40),
                              // color: Colors.grey,
                              border: Border.all(color: Colors.white, width: 2),
                              image: DecorationImage(
                                  image: NetworkImage(widget
                                      .students.details!.student_photo
                                      .toString()),
                                  fit: BoxFit.cover,
                                  alignment: Alignment.center),
                            ),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          Chip(
                            label: Text(
                              widget.students.unique_id.toString(),
                              style: TextStyle(
                                  fontWeight: FontWeight.w400,
                                  fontSize: 16,
                                  color: Colors.white),
                            ),
                            backgroundColor: Theme.of(context).primaryColor,
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                TextButton(
                  style: TextButton.styleFrom(padding: EdgeInsets.zero),
                  onPressed: () async{
                    // context.read<ClassScheduleProvider>().changeDate(context);
                    DateTime? pickDate = await showDatePicker(
                        context: context,
                        initialDate: DateTime.now(),
                        firstDate: DateTime(1995),
                        lastDate: DateTime(2024),
                        builder: (BuildContext context, Widget? child) {
                          return Theme(
                            data: ThemeData.dark().copyWith(
                              colorScheme: ColorScheme.dark(
                                primary: Color(0xff03D5BF),
                                onPrimary: Colors.white,
                                surface: Color(0xff03D5BF),
                                onSurface: Colors.black,

                              ),
                              dialogBackgroundColor: Colors.white,
                            ),
                            child: child!,
                          );
                        }
                    );
                    if(pickDate != null ){
                      setState(() {
                        finalDate = DateFormat("yyyy-MM-dd").format(pickDate);
                      });

                    }

                  },
                  child: Row(
                    children: [
                      Text(
                        finalDate,
                        style: TextStyle(color: Colors.white, fontSize: 16),
                      ),
                      SizedBox(
                        width: 3,
                      ),
                      Icon(
                        Icons.calendar_today_outlined,
                        color: Colors.white,
                        size: 20,
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          FutureBuilder(
            future: context.read<ClassScheduleProvider>().getClassSchedule(widget.students.unique_id.toString(),finalDate.toString(), fToast),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  // display a loader while data is being fetched
                  return const Center(
                    child: CircularProgressIndicator(),
                  );
                } else if (snapshot.hasError) {
                  // handle error
                  return Center(
                    child: Text('Error: ${snapshot.error}'),
                  );
                }else{
                  final classTeacher = snapshot.data!.class_teacher;
                   return  Expanded(
                     child: Column(
                       children: [
                         Material(
                           elevation: 3,
                           shadowColor: Colors.black54,
                           child: Container(
                             padding: EdgeInsets.all(10),
                             child: Row(
                               children: [
                                 CircleAvatar(
                                   radius: 30,
                                   backgroundImage: AssetImage(ImageConstant.teacher),
                                 ),
                                 SizedBox(
                                   width: 5,
                                 ),
                                 Flexible(
                                   flex: 2,
                                   child: Column(
                                     crossAxisAlignment: CrossAxisAlignment.start,
                                     children: [
                                       Text(
                                         "Class Teacher:",
                                         style: TextStyle(
                                           color: Theme.of(context).primaryColor,
                                         ),
                                       ),
                                       Text(
                                         classTeacher!.name.toString(),
                                         style: TextStyle(color: Colors.black),
                                       ),
                                     ],
                                   ),
                                 ),

                                 Column(
                                   crossAxisAlignment: CrossAxisAlignment.start,
                                   children: [
                                     Row(
                                       children: [
                                         Image.asset(
                                           ImageConstant.phone,
                                           fit: BoxFit.cover,
                                           height: 20,
                                         ),
                                         Text(
                                           classTeacher.mobile.toString(),
                                           style: TextStyle(
                                               fontSize: 12, color: Colors.black),
                                         ),
                                       ],
                                     ),
                                     SizedBox(
                                       height: 5,
                                     ),
                                     Row(
                                       children: [
                                         Image.asset(
                                           ImageConstant.mail,
                                           fit: BoxFit.cover,
                                           height: 20,
                                         ),
                                         Text(
                                           classTeacher.email.toString(),
                                           style: TextStyle(
                                               fontSize: 12, color: Colors.black),
                                         ),
                                       ],
                                     ),
                                   ],
                                 )
                               ],
                             ),
                           ),
                         ),
                         SizedBox(
                           height: 30,
                         ),
                         Text(
                           "No Classes Available Due to ${snapshot.data!.holiday.toString()}",
                           style: TextStyle(fontSize: 18, color: Colors.black),
                         ),
                         SizedBox(
                           height: 50,
                         ),
                         TabBar(
                             controller: _tabController,
                             indicator:
                             BoxDecoration(color: Theme.of(context).primaryColor),
                             tabs: [
                               Tab(
                                 child: Text(
                                   "Notification",
                                   style: TextStyle(color: Colors.black),
                                 ),
                               ),
                               Tab(
                                 child: Text(
                                   "Alert",
                                   style: TextStyle(color: Colors.black),
                                 ),
                               )
                             ],
                         ),
                          Expanded(
                            child: TabBarView(
                                children: [
                              ScheduleNotification(),
                              ScheduleAlert(),
                         ],
                              controller: _tabController,
                            ),
                          ),
                       ],
                     ),
                   );
                }
              }),

        ],
      ),
    );
  }
}
*/
