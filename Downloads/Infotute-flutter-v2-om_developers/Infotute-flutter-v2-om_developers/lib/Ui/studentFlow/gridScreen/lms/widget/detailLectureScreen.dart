import 'dart:io';

import 'package:flutter/material.dart';

class DetailLectureScreen extends StatefulWidget {
   DetailLectureScreen({Key? key,required this.data}) : super(key: key);
  String data;

  @override
  State<DetailLectureScreen> createState() => _DetailLectureScreenState();
}

class _DetailLectureScreenState extends State<DetailLectureScreen> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Stack(
        children: [
          Padding(
            padding: const EdgeInsets.all(15),
            child: Center(
            child: Text(widget.data.toString().replaceAll
              (RegExp(r'<[^>]*>'), ''),
              textAlign: TextAlign.center,
            ),
        ),
          ),
          Positioned(
            top: 40,
            left: 15,
            child:  IconButton(
              onPressed: () {
                Navigator.of(context).pop(true);
              },
              padding: EdgeInsets.zero,
              icon: Platform.isAndroid
                  ?  Icon(
                Icons.arrow_back,
                size: 25,
                color: Theme.of(context).primaryColor,
              )
                  :  Icon(
                Icons.arrow_back_ios_new,
                size: 25,
                color: Theme.of(context).primaryColor,
              )),),
    ],
      ),
    );
  }
}
