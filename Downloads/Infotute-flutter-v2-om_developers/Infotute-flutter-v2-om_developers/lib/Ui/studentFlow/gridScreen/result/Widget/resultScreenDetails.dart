import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/studentResultProvider.dart';
import 'package:provider/provider.dart';

class ExamResultsScreen extends StatefulWidget {
  ExamResultsScreen({Key? key, required this.students}) : super(key: key);
  Students students;

  @override
  State<ExamResultsScreen> createState() => _ExamResultsScreenState();
}

class _ExamResultsScreenState extends State<ExamResultsScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: FutureBuilder(
        future: context.read<StudentResultProvider>().getStudentResult(
            widget.students.unique_id.toString(), fToast, context),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            // display a loader while data is being fetched
            return Center(
              child: CustomLoader(),
            );
          } else if (snapshot.hasError) {
            // handle error
            return Center(
              child: Text('Error: ${snapshot.error}'),
            );
          } else {
            final resultData = snapshot.data;
            if (resultData!.image != null && resultData.image!.isNotEmpty) {
              return AttachmentFileScreen(
                url: snapshot.data!.image.toString(),
                isShow: false,
              );
            } else {
              return Stack(
                children: [
                  SizedBox(
                    height: double.infinity,
                    width: double.infinity,
                    child: Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        crossAxisAlignment: CrossAxisAlignment.center,
                        children: [
                          Image.asset(
                            ImageConstant.no_content,
                            height: 150,
                          ),
                          const Text(
                            "No Result Available",
                            style: TextStyle(
                                fontSize: 14,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                        ],
                      ),
                    ),
                  ),
                  Positioned(
                    top: 20,
                    left: 15,
                    child: IconButton(
                        onPressed: () {
                          Navigator.of(context).pop(true);
                        },
                        padding: EdgeInsets.zero,
                        icon: Platform.isAndroid
                            ? Icon(
                                Icons.arrow_back,
                                size: 25,
                                color: Theme.of(context).primaryColor,
                              )
                            : Icon(
                                Icons.arrow_back_ios_new,
                                size: 25,
                                color: Theme.of(context).primaryColor,
                              )),
                  )
                ],
              );
            }
          }
        },
      ),
    );
  }
}
