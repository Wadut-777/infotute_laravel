// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/material.dart';

class StaffScheduleScreen2 extends StatefulWidget {
  const StaffScheduleScreen2({super.key});

  @override
  State<StaffScheduleScreen2> createState() => _StaffScheduleScreen2State();
}

class _StaffScheduleScreen2State extends State<StaffScheduleScreen2> {
  @override
  void initState() {
    // TODO: implement initState
    log("StaffScheduleScreen2........");
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Container(
          alignment: Alignment.center,
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              Text(
                "Coming Soon",
                style: TextStyle(fontSize: 18, color: Colors.black),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
