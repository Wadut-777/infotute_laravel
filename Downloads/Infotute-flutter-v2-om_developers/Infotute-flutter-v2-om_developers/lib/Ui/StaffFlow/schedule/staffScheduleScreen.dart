// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:intl/intl.dart';

import '../../notification/notificationScreen.dart';
import 'dart:developer';

import 'package:infotute_app/constant/data/staff/staffrepository.dart';

import 'package:infotute_app/models/adminClasses/AdminClassesResponse.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:provider/provider.dart';

class StaffScheduleScreen extends StatefulWidget {
  const StaffScheduleScreen({Key? key}) : super(key: key);

  @override
  State<StaffScheduleScreen> createState() => _StaffScheduleScreenState();
}

class _StaffScheduleScreenState extends State<StaffScheduleScreen> {
  late FToast fToast;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  List<Classes> dropdownClass = [];
  Classes? selectedClass;
  Sections? selectedSession;
  bool subject = false;
  bool student = false;
  bool teacher = false;

  String status = '';

  @override
  initState() {
    fToast = FToast();
    fToast.init(context);
    fetchClasses();
    super.initState();
  }

  Future<void> fetchClasses() async {
    AdminClassesResponse? response = await context
        .read<TeacherCalendarProvider>()
        .getAdminClasses(context, fToast);
    if (response != null) {
      dropdownClass = response.classes!;
      setState(() {});
    }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: Container(
        width: double.infinity,
        height: double.infinity,
        decoration: BoxDecoration(
            image: DecorationImage(
          fit: BoxFit.cover,
          image: AssetImage(ImageConstant.newBackGroundImage),
        )),
        child: Column(
          children: [
            Container(
              alignment: Alignment.bottomLeft,
              padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
              height: statusBarHeight + 150,
              width: double.infinity,
              decoration: BoxDecoration(
                  // image: DecorationImage(
                  //     image: AssetImage(
                  //       // ImageConstant.studentBg,
                  //     ),
                  //     fit: BoxFit.cover),
                  ),
              child: Column(
                // mainAxisAlignment: MainAxisAlignment.spaceBetween,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      /*IconButton(
                          onPressed: () {
                            // Navigator.of(context).pop();
                          },
                          padding: EdgeInsets.zero,
                          icon: Platform.isAndroid
                              ? const Icon(
                                  Icons.arrow_back,
                                  size: 25,
                                  color: Colors.white,
                                )
                              : const Icon(
                                  Icons.arrow_back_ios_new,
                                  size: 25,
                                  color: Colors.white,
                                )),*/
                      Spacer(),
                      IconButton(
                        onPressed: () {
                          Navigator.push(
                              context,
                              CustomRoute(
                                  builder: (context) =>
                                      NotificationScreen(isShow: true)));
                        },
                        icon: Icon(
                          Icons.notifications_none_outlined,
                          color: Colors.white,
                          size: 30,
                        ),
                      )
                    ],
                  ),

                  Padding(
                    padding: const EdgeInsets.only(left: 10, top: 20),
                    child: Text(
                      "Class Time Table",
                      style: TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: Colors.white),
                    ),
                  ),
                  // Spacer(),
                  // SizedBox(
                  //   height: 10,
                  // ),
                ],
              ),
            ),
            Padding(
              padding: EdgeInsets.only(left: 15, top: 10),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceAround,
                children: [
                  Container(
                    width: 120,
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
                          style: const TextStyle(color: Color(0xffF2AE2C)),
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
                            setState(() {
                              className = selectedClass!.className.toString();
                            });
                          }

                          log("Select Class ${selectedClass!.className}");
                        }),
                  ),
                  // const SizedBox(width: 15),
                  Container(
                    width: 120,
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
                          items:
                              selectedClass?.sections?.map((Sections section) {
                                    return DropdownMenuItem<Sections>(
                                      value: section,
                                      child: Text(section.code.toString()),
                                    );
                                  }).toList() ??
                                  [],
                          onChanged: (Sections? newValue) {
                            setState(() {
                              selectedSession = newValue;
                              subject = true;
                              status = 'subject';
                              context
                                  .read<StaffAcademicProvider>()
                                  .getAcademicSubject(
                                      selectedSession!.id.toString(),
                                      fToast,
                                      context);
                              setState(() {
                                sessionName = selectedSession!.name.toString();
                              });
                            });
                            log("Select section ${selectedSession!.id}");
                          }),
                    ),
                  ),
                  // const SizedBox(width: 15),
                  Container(
                    // width: 100,
                    height: 40,
                    padding: EdgeInsets.all(5),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(10),
                    ),
                    child: TextButton(
                      style: TextButton.styleFrom(padding: EdgeInsets.zero),
                      onPressed: () async {
                        // context.read<ClassScheduleProvider>().changeDate(context);
                        DateTime? pickDate = await showDatePicker(
                            context: context,
                            initialDate: DateTime.now(),
                            firstDate: DateTime(1995),
                            lastDate: DateTime(2100),
                            builder: (BuildContext context, Widget? child) {
                              return Theme(
                                data: ThemeData.dark().copyWith(
                                  colorScheme:
                                  const ColorScheme.dark(
                                    primary: Color(0xff0086C8),
                                    onPrimary: Colors.white,
                                    surface: Colors.white,
                                    onSurface: Colors.black,
                                  ),
                                  dialogBackgroundColor:
                                  Colors.white,
                                ),
                                child: child!,
                              );
                            });
                        if (pickDate != null) {
                          setState(() {
                            finalDate =
                                DateFormat("yyyy-MM-dd").format(pickDate);
                          });
                        }
                      },
                      child: Text(
                        finalDate,
                        style: TextStyle(
                            color: Colors.black.withOpacity(0.8), fontSize: 12),
                      ),
                    ),
                  ),
                ],
              ),
            ),
            SizedBox(height: 20),
            (selectedClass != null && selectedSession != null)
                ? FutureBuilder(
                    future: context
                        .read<StaffAcademicProvider>()
                        .staffScheduleTimeTable(selectedSession!.id.toString(),
                            finalDate, fToast, context),
                    builder: (context, snapshot) {
                      if (snapshot.connectionState == ConnectionState.waiting) {
                        return Expanded(
                          child: Center(
                            child: CustomLoader(),
                          ),
                        );
                      } else if (snapshot.hasError) {
                        return Padding(
                          padding: const EdgeInsets.only(
                              top: 40, right: 20, left: 20),
                          child: Center(
                            child: Text(
                              textAlign: TextAlign.center,
                              'no Subject Found for this section id on this date',
                              style: TextStyle(
                                color: Colors.grey,
                                fontSize: 18,
                                fontWeight: FontWeight.w400,
                              ),
                            ),
                          ),
                        );
                      } else {
                        return Expanded(
                          child: snapshot.data == null ? Center(
                            child: Text(
                              textAlign: TextAlign.center,
                              'No data found...',
                              style: TextStyle(
                                color: Colors.grey,
                                fontSize: 18,
                                fontWeight: FontWeight.w400,
                              ),
                            ),
                          ) :ListView.separated(
                            itemBuilder: (context, index){
                              var subject = snapshot.data!.subjects[index];
                              return Padding(
                                padding:
                                    const EdgeInsets.only(left: 20, bottom: 20),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Align(
                                      alignment: Alignment.center,
                                      child: Text(
                                        subject.name,
                                        style: TextStyle(
                                            fontSize: 20,
                                            fontWeight: FontWeight.bold),
                                      ),
                                    ),
                                    SizedBox(height: 30),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.start,
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Column(
                                          children: [
                                            Text(subject.startTime),
                                            SizedBox(height: 10),
                                            Text(subject.endTime),
                                          ],
                                        ),
                                        SizedBox(width: 10),
                                        Column(
                                          mainAxisAlignment:
                                              MainAxisAlignment.start,
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment.start,
                                              children: [
                                                CircleAvatar(
                                                    radius: 5,
                                                    backgroundColor:
                                                        Colors.red),
                                                SizedBox(width: 5),
                                                Text(
                                                  "Teacher Name: ",
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.black),
                                                ),
                                                SizedBox(width: 5),
                                                Text(
                                                  subject.teacherName,
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.grey,
                                                      fontWeight:
                                                          FontWeight.w500),
                                                ),
                                              ],
                                            ),
                                            SizedBox(height: 10),
                                            Row(
                                              children: [
                                                Text(
                                                  "Room Number: ",
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.black),
                                                ),
                                                Text(
                                                  subject.roomNumber,
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.grey,
                                                      fontWeight:
                                                          FontWeight.w500),
                                                ),
                                              ],
                                            ),
                                            SizedBox(height: 10),
                                            Row(
                                              children: [
                                                Text(
                                                  "Subject Category: ",
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.black),
                                                ),
                                                Text(
                                                  subject.subjectCategory,
                                                  style: TextStyle(
                                                      fontSize: 14,
                                                      color: Colors.grey,
                                                      fontWeight:
                                                          FontWeight.w500),
                                                ),
                                              ],
                                            ),
                                          ],
                                        ),
                                        Spacer(),
                                      ],
                                    ),
                                  ],
                                ),
                              );
                            },
                            separatorBuilder: (context, i) {
                              return Divider();
                            },
                            itemCount: snapshot.data!.subjects.length,
                          ),
                        );
                      } /*else {
                        return Container(
                          alignment: Alignment.center,
                          child: Center(
                            child: Text(
                              "No Subject Found for this section id on this date",
                              style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                  color: Colors.grey),
                            ),
                          ),
                        );
                      }*/
                    },
                  )
                : Padding(
                    padding:
                        const EdgeInsets.only(top: 40, right: 20, left: 20),
                    child: Center(
                      child: Text(
                        textAlign: TextAlign.center,
                        'no Subject Found for this section id on this date',
                        style: TextStyle(
                          color: Colors.grey,
                          fontSize: 18,
                          fontWeight: FontWeight.w400,
                        ),
                      ),
                    ),
                  ),
          ],
        ),
      ),
    );
  }
}
