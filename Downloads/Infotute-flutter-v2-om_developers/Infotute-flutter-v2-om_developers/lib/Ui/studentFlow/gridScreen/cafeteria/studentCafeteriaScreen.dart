import 'dart:io';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';

class StudentCafeteriaScreen extends StatefulWidget {
  const StudentCafeteriaScreen({Key? key}) : super(key: key);

  @override
  State<StudentCafeteriaScreen> createState() => _StudentCafeteriaScreenState();
}

class _StudentCafeteriaScreenState extends State<StudentCafeteriaScreen> {
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;


    return Container(
      decoration: BoxDecoration(
        image: DecorationImage(image: AssetImage(ImageConstant.newBackGroundImage),fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Padding(
              padding:  EdgeInsets.fromLTRB(8,statusBarHeight,10,0),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  IconButton(
                      onPressed: () {
                        Navigator.of(context).pop(true);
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
                      )),
                  IconButton(
                    onPressed: () {
                      Navigator.push(
                          context,
                          CustomRoute(
                              builder: (context) =>
                                  NotificationScreen(isShow: true,)));
                    },
                    icon: const Icon(
                      Icons.notifications_none_outlined,
                      color: Colors.white,
                      size: 30,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(
              height: 20,
            ),
            const Padding(
              padding: EdgeInsets.only(left: 20),
              child: Text(
                "Cafeteria",
                style: TextStyle(
                    fontWeight: FontWeight.w400,
                    fontSize: 26,
                    color: Colors.white),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
