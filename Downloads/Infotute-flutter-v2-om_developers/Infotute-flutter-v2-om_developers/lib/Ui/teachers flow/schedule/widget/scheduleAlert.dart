import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/provider/classScheduleProvider.dart';
import 'package:provider/provider.dart';

class ScheduleAlert extends StatefulWidget {
  const ScheduleAlert({Key? key}) : super(key: key);

  @override
  State<ScheduleAlert> createState() => _ScheduleAlertState();
}

class _ScheduleAlertState extends State<ScheduleAlert> {
  @override
  Widget build(BuildContext context) {
    final provider = context.watch<ClassScheduleProvider>();
    return provider.taskScheduleResponse!.alerts!.isNotEmpty &&
        provider.taskScheduleResponse!.alerts != null
        ? Center(
        child: Text(
            provider.taskScheduleResponse!.alerts!.length.toString()))
        : Center(
      child: SizedBox(
        height: double.infinity,
        width: double.infinity,
        child: Center(
          child: SingleChildScrollView(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                Image.asset(
                  ImageConstant.no_content,
                  height: 150,
                ),
                const Text(
                  "No Alert Available",
                  style: TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w500,
                      color: Colors.grey),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
