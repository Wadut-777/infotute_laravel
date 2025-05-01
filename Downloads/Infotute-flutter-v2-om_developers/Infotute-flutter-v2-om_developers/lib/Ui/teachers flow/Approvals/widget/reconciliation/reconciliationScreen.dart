import 'dart:io';

import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';

class ReconciliationScreen extends StatefulWidget {
  const ReconciliationScreen({Key? key}) : super(key: key);

  @override
  State<ReconciliationScreen> createState() => _ReconciliationScreenState();
}

class _ReconciliationScreenState extends State<ReconciliationScreen> {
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
                        )),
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

        ],
      ),
    );
  }
}
