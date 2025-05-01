// ignore_for_file: prefer_const_constructors

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/models/Teacher/Approvals/identity/IdentityImageResponse.dart';
import 'package:infotute_app/provider/teacher/Approval/teacherApprovalProvider.dart';
import 'package:provider/provider.dart';

class IdentityDetail extends StatefulWidget {
  IdentityDetail({Key? key, required this.faceRecognitionDataDetails})
      : super(key: key);
  FaceRecognitionDataDetails faceRecognitionDataDetails;

  @override
  State<IdentityDetail> createState() => _IdentityDetailState();
}

class _IdentityDetailState extends State<IdentityDetail> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Container(
        height: MediaQuery.of(context).size.height * 1 / 1.3,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
          color: const Color(0xffD6D6D6),
        ),
        child: Column(
          children: [
            Container(
              decoration: BoxDecoration(
                borderRadius: const BorderRadius.only(
                  topLeft: Radius.circular(20),
                  topRight: Radius.circular(20),
                ),
                color: Theme.of(context).primaryColor,
              ),
              padding: const EdgeInsets.all(10),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.end,
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  const Text(
                    'Upload Details',
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 22,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(
                    width: 45,
                  ),
                  // Spacer(),
                  IconButton(
                    padding: EdgeInsets.zero,
                    onPressed: () {
                      Navigator.of(context).pop(true);
                    },
                    icon: const Icon(
                      Icons.close,
                      color: Colors.white,
                    ),
                  ),
                ],
              ),
            ),
            Padding(
              padding: const EdgeInsets.fromLTRB(20, 15, 10, 10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Center(
                    child: Container(
                      height: 140,
                      width: 140,
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: ClipRRect(
                        borderRadius: BorderRadius.circular(20),
                        child: widget.faceRecognitionDataDetails.userImage !=
                                    null &&
                                widget.faceRecognitionDataDetails.userImage
                                    .toString()
                                    .isNotEmpty
                            ? Image.network(
                                widget.faceRecognitionDataDetails.userImage
                                    .toString(),
                                fit: BoxFit.cover,
                                errorBuilder: (BuildContext context,
                                    Object exception, StackTrace? stackTrace) {
                                  return Image.asset(
                                    ImageConstant
                                        .student_photo, // Replace with your actual asset image path
                                    fit: BoxFit.cover,
                                  );
                                },
                              )
                            : Image.asset(
                                ImageConstant
                                    .student_photo, // Replace with your actual asset image path
                                fit: BoxFit.cover,
                              ),
                      ),
                    ),
                  ),
                  SizedBox(
                    height: 25,
                  ),
                  Text(
                    "Username",
                    style: TextStyle(
                        fontWeight: FontWeight.w600,
                        color: Colors.black,
                        fontSize: 20),
                  ),
                  Text(
                    widget.faceRecognitionDataDetails.userName.toString(),
                    style: TextStyle(
                        fontWeight: FontWeight.w400,
                        color: Colors.grey,
                        fontSize: 20),
                  ),
                  SizedBox(
                    height: 15,
                  ),
                  Text(
                    "Unique Id",
                    style: TextStyle(
                        fontWeight: FontWeight.w600,
                        color: Colors.black,
                        fontSize: 20),
                  ),
                  Text(
                    widget.faceRecognitionDataDetails.userUniqueId.toString(),
                    style: TextStyle(
                        fontWeight: FontWeight.w400,
                        color: Colors.grey,
                        fontSize: 20),
                  ),
                  SizedBox(
                    height: 15,
                  ),
                  Text(
                    "Status",
                    style: TextStyle(
                        fontWeight: FontWeight.w600,
                        color: Colors.black,
                        fontSize: 20),
                  ),
                  Text(
                    widget.faceRecognitionDataDetails.status.toString(),
                    style: TextStyle(
                        fontWeight: FontWeight.w400,
                        color: Colors.grey,
                        fontSize: 20),
                  ),
                  SizedBox(
                    height: 20,
                  ),
                  widget.faceRecognitionDataDetails.status.toString() ==
                          'pending'
                      ? Column(
                        children: [
                          ElevatedButton(
                              onPressed: () {
                                context
                                    .read<TeacherApprovalProvider>()
                                    .identityImageStatus(
                                        widget.faceRecognitionDataDetails.id
                                            .toString(),
                                        context,
                                        fToast,true);
                                setState(() {
                                  refresh = true;
                                });
                              },
                              style: ElevatedButton.styleFrom(
                                  backgroundColor: ColorConstant.btnColor,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(25),
                                  ),
                                  minimumSize: Size(double.infinity, 50)),
                              child: Text(
                                "Approve",
                                style: TextStyle(
                                    fontSize: 18,
                                    color: Colors.black,
                                    fontWeight: FontWeight.w500),
                              ),
                            ),
                          SizedBox(
                            height: 10,
                          ),
                          ElevatedButton(
                            onPressed: () {
                              context
                                  .read<TeacherApprovalProvider>()
                                  .identityImageStatus(
                                  widget.faceRecognitionDataDetails.id
                                      .toString(),
                                  context,
                                  fToast,false);
                              setState(() {
                                refresh = true;
                              });
                            },
                            style: ElevatedButton.styleFrom(
                                backgroundColor: ColorConstant.btnColor,
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(25),
                                ),
                                minimumSize: Size(double.infinity, 50)),
                            child: Text(
                              "Reject",
                              style: TextStyle(
                                  fontSize: 18,
                                  color: Colors.black,
                                  fontWeight: FontWeight.w500),
                            ),
                          ),
                        ],
                      )
                      : Container(),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
