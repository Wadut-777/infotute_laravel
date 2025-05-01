import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Students.dart';


import '../../notification/notificationScreen.dart';

class StudentProfileScreen extends StatefulWidget {
  StudentProfileScreen({required this.students});
  Students students;

  @override
  State<StudentProfileScreen> createState() => _StudentProfileScreenState();
}

class _StudentProfileScreenState extends State<StudentProfileScreen> {
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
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
                  height: 270,
                ),
              ),
              Positioned(
                  top: 0,
                  left: 0,
                  right: 0,
                  child: Padding(
                    padding: EdgeInsets.fromLTRB(10, statusBarHeight, 15, 10),
                    child: Column(
                      children: [
                        Row(
                          children: [
                            IconButton(
                              onPressed: () {
                                Navigator.of(context).pop(true);
                              },
                              icon: Platform.isAndroid
                                  ? const Icon(Icons.arrow_back,
                                      size: 25, color: Colors.white)
                                  : const Icon(
                                      Icons.arrow_back_ios_new,
                                      size: 25,
                                      color: Colors.white,
                                    ),
                            ),
                            Text(
                              widget.students.details!.student_first_name
                                  .toString(),
                              style: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w600,
                                  color: Colors.white),
                            ),
                            const Spacer(),
                            IconButton(
                              onPressed: () {},
                              icon: const Icon(
                                Icons.search,
                                size: 30,
                                color: Colors.white,
                              ),
                            ),
                            IconButton(
                              onPressed: () {
                                Navigator.push(
                                    context,
                                    CustomRoute(
                                        builder: (context) =>
                                             NotificationScreen(isShow: false,)));
                              },
                              icon: const Icon(
                                Icons.notifications_none_outlined,
                                color: Colors.white,
                                size: 30,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Stack(
                          fit: StackFit.loose,
                          clipBehavior: Clip.none,
                          alignment: Alignment.topRight,
                          children: [
                            Card(
                              elevation: 5,
                              shadowColor: Colors.black54,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(25),
                              ),
                              color: Colors.blue
                                  .shade400, //Theme.of(context).primaryColor,
                              child: Padding(
                                padding:
                                    const EdgeInsets.fromLTRB(20, 20, 5, 20),
                                child: Row(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Container(
                                      height: 60,
                                      width: 60,
                                      decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(30),
                                        border: Border.all(
                                            color: Colors.white, width: 2),
                                        image: DecorationImage(
                                            image: NetworkImage(widget
                                                .students.details!.student_photo
                                                .toString()),
                                            fit: BoxFit.cover,
                                            alignment: Alignment.center),
                                      ),
                                    ),
                                    const SizedBox(
                                      width: 8,
                                    ),
                                    Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Row(
                                          children: [
                                            const Text(
                                              "Admission No :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            Text(
                                              widget.students.details!
                                                  .admission_No
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "UID :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            AutoSizeText(
                                              widget.students.unique_id
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
                                                  color: Colors.white),
                                            ),
                                            const SizedBox(width: 10,),
                                            const Text("Class :",style: TextStyle(
                                                fontWeight: FontWeight.w600,
                                                fontSize: 12,
                                                color: Colors.black),),
                                            const SizedBox(width: 3,),
                                            AutoSizeText(
                                              widget.students.details!.classs.toString()
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                    const Spacer(),
                                    Column(
                                      children: [
                                        Row(
                                          children: [
                                            const Text(
                                              "Roll No :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            AutoSizeText(
                                              widget.students.details!.roll_No
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 10,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "Section :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            AutoSizeText(
                                              widget.students.details!.section
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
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
                            Positioned(
                              top: -10,
                              right: 10,
                              child: Container(
                                height: 35,
                                width: 100,
                                decoration: BoxDecoration(
                                  color: Theme.of(context).primaryColor,
                                  borderRadius: BorderRadius.circular(5),
                                ),
                               // padding: EdgeInsets.all(8),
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
                                            image: DecorationImage(
                                                image: NetworkImage(widget
                                                    .students
                                                    .details!
                                                    .student_photo
                                                    .toString()),
                                                fit: BoxFit.cover)),
                                      ),
                                    ),
                                    Expanded(
                                      child: Text(
                                        "${widget.students.details!.student_first_name.toString()} ${widget.students.details!.student_last_name.toString()}",
                                        style: const TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 10,
                                            color: Colors.white),
                                      ),
                                    ),
                                    Container(
                                      width: 2,
                                      color: const Color(0xffe5e5e5),
                                    ),
                                    const Icon(Icons.keyboard_arrow_down,color: Colors.white,)
                                  ],
                                ),
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 10,),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                          children: [
                            Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Image.asset(ImageConstant.mail,fit: BoxFit.cover,height: 50,),
                                const Text("Message",style: TextStyle(fontSize: 8,fontWeight: FontWeight.w400,color: Color(0xffe5e5e5)),)
                              ],
                            ),
                            Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Image.asset(ImageConstant.certificate_icon,fit: BoxFit.cover,height: 50,),
                                const Text("Certificate",style: TextStyle(fontSize: 8,fontWeight: FontWeight.w400,color: Color(0xffe5e5e5)),)
                              ],
                            ),
                            Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Image.asset(ImageConstant.reward_icon,fit: BoxFit.cover,height: 50,),
                                const Text("Reward",style: TextStyle(fontSize: 8,fontWeight: FontWeight.w400,color: Color(0xffe5e5e5)),)
                              ],
                            ),
                            Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Image.asset(ImageConstant.warning_icon,fit: BoxFit.cover,height: 50,),
                                const Text("Warning",style: TextStyle(fontSize: 8,fontWeight: FontWeight.w400,color: Color(0xffe5e5e5)),)
                              ],
                            ),
                            Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Image.asset(ImageConstant.money_icon,fit: BoxFit.cover,height: 50,),
                                const Text("Money",style: TextStyle(fontSize: 8,fontWeight: FontWeight.w400,color: Color(0xffe5e5e5)),)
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
        ],
      ),
    );
  }
}
