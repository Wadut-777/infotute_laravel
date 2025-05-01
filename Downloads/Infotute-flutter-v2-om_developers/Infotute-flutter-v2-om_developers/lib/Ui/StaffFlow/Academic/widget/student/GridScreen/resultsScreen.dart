import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/provider/Student/studentResultProvider.dart';
import 'package:provider/provider.dart';

class AcademicResultScreen extends StatefulWidget {
  AcademicResultScreen({Key? key, required this.studentList}) : super(key: key);
  StudentList studentList;

  @override
  State<AcademicResultScreen> createState() => _AcademicResultScreenState();
}

class _AcademicResultScreenState extends State<AcademicResultScreen> {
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
      body: widget.studentList.toString().isNotEmpty
          ? FutureBuilder(
              future: context.read<StudentResultProvider>().getStudentResult(
                  widget.studentList.studentUniqueId.toString(),
                  fToast,
                  context),
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  // display a loader while data is being fetched
                  return Center(
                    child: CustomLoader(),
                  );
                } else if (snapshot.hasError) {
                  // handle error
                  return Center(
                    child: CustomLoader(),
                  );
                } else {
                  final resultData = snapshot.data;
                  if (snapshot.data != null) {
                    if (resultData!.image != null &&
                        resultData.image!.isNotEmpty) {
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
                  } else {
                    return Center(child: CustomLoader());
                  }
                }
              },
            )
          : Center(child: CustomLoader()),
    );
  }
}
