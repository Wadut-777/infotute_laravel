import 'dart:io';

import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:intl/intl.dart';

class RegularizationScreen extends StatefulWidget {
  const RegularizationScreen({Key? key}) : super(key: key);

  @override
  State<RegularizationScreen> createState() => _RegularizationScreenState();
}

class _RegularizationScreenState extends State<RegularizationScreen> {
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  DateTime? _selectedDate;

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 120,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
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
                            ),
                    ),
                  ],
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Hello",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 20,
          ),
          Padding(
            padding: const EdgeInsets.only(left: 10),
            child: Row(
              children: [
                TextButton(
                    onPressed: () async {
                      final selected = await showDatePicker(
                        context: context,
                        initialDate: DateTime.now(),
                        firstDate: DateTime(1900),
                        lastDate: DateTime(2030),
                      );
                      if (selected != null) {
                        setState(() {
                          _selectedDate = selected;
                          finalDate =
                              DateFormat("yyyy-MM-dd").format(_selectedDate!);
                        });
                      }
                      print("selected Date>>${finalDate}");
                    },
                    child: Text(
                      finalDate,
                      style: TextStyle(
                          fontWeight: FontWeight.w400,
                          fontSize: 16,
                          color: Theme.of(context).primaryColor),
                    )),
                Icon(
                  Icons.calendar_today_outlined,
                  size: 25,
                  color: Theme.of(context).primaryColor,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
