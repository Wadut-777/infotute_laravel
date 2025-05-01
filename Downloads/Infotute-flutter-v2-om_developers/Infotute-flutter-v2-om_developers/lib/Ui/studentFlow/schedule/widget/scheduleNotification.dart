// ignore_for_file: prefer_const_constructors

import 'package:flutter/material.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:provider/provider.dart';

class ScheduleNotification extends StatefulWidget {
  const ScheduleNotification({Key? key}) : super(key: key);

  @override
  State<ScheduleNotification> createState() => _ScheduleNotificationState();
}

class _ScheduleNotificationState extends State<ScheduleNotification> {
  @override
  void initState() {
    print("notification..");
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<ClassScheduleProvider>();
    print("length<<>>.${provider.scheduleResponse!.notification!.length}");
    return provider.scheduleResponse!.notification!.isNotEmpty &&
            provider.scheduleResponse!.notification != null
        ? ListView.builder(
            shrinkWrap: true,
            padding: const EdgeInsets.all(10),
            itemCount: provider.scheduleResponse!.notification!.length,
            itemBuilder: (context, index) {
              print(
                  "length<<>>${provider.scheduleResponse!.notification!.length}");
              final notificationData =
                  provider.scheduleResponse!.notification![index];
              return Card(
                color: const Color(0xffC5E0EB),
                shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15)),
                child: Padding(
                  padding: const EdgeInsets.all(8.0),
                  child: Column(
                    children: [
                      Text(
                        notificationData.title.toString(),
                        style: const TextStyle(
                            fontWeight: FontWeight.w500,
                            fontSize: 14,
                            color: Colors.black),
                      ),
                      const SizedBox(height: 8),
                      Row(
                        children: [
                          Container(
                            height: 80,
                            width: 80,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(50),
                              image: DecorationImage(
                                  image: AssetImage(ImageConstant.litGirl),
                                  fit: BoxFit.cover),
                            ),
                          ),
                          Expanded(
                            child: Text(
                              notificationData.description.toString(),
                              style: const TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                              textAlign: TextAlign.left,
                            ),
                          ),
                        ],
                      ),
                      Row(mainAxisAlignment: MainAxisAlignment.end, children: [
                        const Icon(
                          Icons.watch_later_outlined,
                          color: Colors.green,
                          size: 18,
                        ),
                        Text(
                          FormatedDate.getformatDate(
                            notificationData.createdAt.toString(),
                          ),
                          style: TextStyle(fontSize: 14),
                        ),
                      ]),
                    ],
                  ),
                ),
              );
            })
        : Center(
            child: SingleChildScrollView(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  Image.asset(
                    ImageConstant.no_notification,
                    height: 150,
                  ),
                  const Text(
                    "No Notification Available",
                    style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w500,
                        color: Colors.grey),
                  ),
                ],
              ),
            ),
          );
  }
}
