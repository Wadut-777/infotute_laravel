import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/Approvals/widget/identity/identityDetail.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/teacher/Approval/teacherApprovalProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

class IdentityImageScreen extends StatefulWidget {
  const IdentityImageScreen({Key? key}) : super(key: key);

  @override
  State<IdentityImageScreen> createState() => _IdentityImageScreenState();
}

class _IdentityImageScreenState extends State<IdentityImageScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetIdentityImageData();
    super.initState();
  }

  @override
  void didChangeDependencies() {
    log('IdentityImageScreen didChangeDependencies');
    log('refresh $refresh');

    if (refresh == true) {
      fetIdentityImageData();
      refresh = false;
    } else {}
    super.didChangeDependencies();
  }

  void fetIdentityImageData() async {
    context.read<TeacherApprovalProvider>().getIdentityImage(context, fToast);
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<TeacherApprovalProvider>();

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
                    /*  IconButton(
                      onPressed: () {
                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) =>
                                    const NotificationScreen()));
                      },
                      icon: const Icon(
                        Icons.notifications_none_outlined,
                        color: Colors.white,
                        size: 30,
                      ),
                    ),*/
                  ],
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Uploaded Images",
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
            height: 10,
          ),
          provider.identityImageResponse != null &&
                  provider.identityImageResponse.toString().isNotEmpty
              ? provider.identityImageResponse!.faceRecognitionDataDetails!
                          .isNotEmpty &&
                      provider.identityImageResponse!
                              .faceRecognitionDataDetails !=
                          null
                  ? Expanded(
                      child: ListView.separated(
                        shrinkWrap: true,
                        itemCount: provider.identityImageResponse!
                            .faceRecognitionDataDetails!.length,
                        padding: const EdgeInsets.symmetric(
                            horizontal: 15, vertical: 20),
                        itemBuilder: (context, index) {
                          final uploadData = provider.identityImageResponse!
                              .faceRecognitionDataDetails![index];

                          return InkWell(
                            onTap: () async {
                              await showDialog(
                                  context: context,
                                  builder: (BuildContext context) {
                                    return IdentityDetail(
                                      faceRecognitionDataDetails: uploadData,
                                    );
                                  });
                            },
                            child: Stack(
                              children: [
                                Container(
                                  decoration: BoxDecoration(
                                    color: Colors.grey.shade300,
                                    borderRadius: BorderRadius.circular(15),
                                  ),
                                  padding:
                                      const EdgeInsets.fromLTRB(10, 25, 8, 15),
                                  child: Column(
                                    children: [
                                      Row(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.center,
                                        children: [
                                          Container(
                                            height: 60,
                                            width: 60,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(30),
                                              border: Border.all(
                                                  color: Colors.white,
                                                  width: 1),
                                            ),
                                            child: ClipRRect(
                                              borderRadius:
                                                  BorderRadius.circular(30),
                                              child: uploadData.userImage !=
                                                          null &&
                                                      uploadData.userImage
                                                          .toString()
                                                          .isNotEmpty
                                                  ? Image.network(
                                                      uploadData.userImage
                                                          .toString(),
                                                      fit: BoxFit.cover,
                                                      errorBuilder:
                                                          (BuildContext context,
                                                              Object exception,
                                                              StackTrace?
                                                                  stackTrace) {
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
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Expanded(
                                            child: Column(
                                              crossAxisAlignment:
                                                  CrossAxisAlignment.start,
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                Row(
                                                  children: [
                                                    const Text(
                                                      "Unique Id:",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w600,
                                                          fontSize: 18,
                                                          color: Colors.black),
                                                    ),
                                                    const SizedBox(
                                                      width: 3,
                                                    ),
                                                    Text(
                                                      uploadData.userUniqueId
                                                          .toString(),
                                                      style: const TextStyle(
                                                          fontSize: 16,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.black),
                                                    )
                                                  ],
                                                ),
                                                const SizedBox(
                                                  height: 5,
                                                ),
                                                Row(
                                                  children: [
                                                    const AutoSizeText(
                                                      "User Name:",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w600,
                                                          fontSize: 18,
                                                          color: Colors.black),
                                                    ),
                                                    const SizedBox(
                                                      width: 3,
                                                    ),
                                                    Expanded(
                                                      child: AutoSizeText(
                                                        uploadData.userName
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 16,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color:
                                                                Colors.black),
                                                        maxLines: 1,
                                                      ),
                                                    )
                                                  ],
                                                ),
                                                const SizedBox(
                                                  height: 5,
                                                ),
                                                Row(
                                                  children: [
                                                    const AutoSizeText(
                                                      "Designation:",
                                                      style: TextStyle(
                                                          fontWeight:
                                                              FontWeight.w600,
                                                          fontSize: 18,
                                                          color: Colors.black),
                                                    ),
                                                    const SizedBox(
                                                      width: 3,
                                                    ),
                                                    Expanded(
                                                      child: AutoSizeText(
                                                        uploadData.designation
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 16,
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            color:
                                                                Colors.black),
                                                        maxLines: 1,
                                                      ),
                                                    )
                                                  ],
                                                ),
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          uploadData.uploadedAt != null &&
                                                  uploadData.uploadedAt
                                                      .toString()
                                                      .isNotEmpty
                                              ? Container(
                                                  decoration: BoxDecoration(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            10),
                                                  ),
                                                  padding: const EdgeInsets
                                                          .symmetric(
                                                      horizontal: 10,
                                                      vertical: 5),
                                                  child: Row(
                                                    children: [
                                                      const Text(
                                                        "Uploaded at:",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 8,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                      const SizedBox(
                                                        width: 5,
                                                      ),
                                                      Text(
                                                        uploadData.uploadedAt !=
                                                                    null &&
                                                                uploadData
                                                                    .uploadedAt
                                                                    .toString()
                                                                    .isNotEmpty
                                                            ? FormatedDate.getDateTime(
                                                                uploadData
                                                                    .uploadedAt
                                                                    .toString()
                                                                    .replaceAll(
                                                                        'T',
                                                                        ' '))
                                                            : "",
                                                        style: const TextStyle(
                                                            fontSize: 8,
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                    ],
                                                  ),
                                                )
                                              : Container(),
                                          uploadData.approvedAt != null &&
                                                  uploadData.approvedAt
                                                      .toString()
                                                      .isNotEmpty
                                              ? Container(
                                                  decoration: BoxDecoration(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    borderRadius:
                                                        BorderRadius.circular(
                                                            10),
                                                  ),
                                                  padding: const EdgeInsets
                                                          .symmetric(
                                                      horizontal: 10,
                                                      vertical: 5),
                                                  child: Row(
                                                    children: [
                                                      const Text(
                                                        "Approved at:",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            fontSize: 8,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                      const SizedBox(
                                                        width: 5,
                                                      ),
                                                      Text(
                                                        uploadData.approvedAt !=
                                                                    null &&
                                                                uploadData
                                                                    .approvedAt
                                                                    .toString()
                                                                    .isNotEmpty
                                                            ? FormatedDate.getDateTime(
                                                                uploadData
                                                                    .approvedAt
                                                                    .toString()
                                                                    .replaceAll(
                                                                        'T',
                                                                        ' '))
                                                            : "",
                                                        style: const TextStyle(
                                                            fontSize: 8,
                                                            fontWeight:
                                                                FontWeight.w400,
                                                            color:
                                                                Colors.white),
                                                      ),
                                                    ],
                                                  ),
                                                )
                                              : Container(),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                                Positioned(
                                  top: 10,
                                  right: 0,
                                  child: Shimmer(
                                    color: uploadData.status == 'approved'
                                        ? const Color(0xff0CC541)
                                        : const Color(0xffF83E5C),
                                    child: Container(
                                      padding: const EdgeInsets.symmetric(
                                          horizontal: 25, vertical: 8),
                                      decoration: const BoxDecoration(
                                        borderRadius: BorderRadius.only(
                                          topLeft: Radius.circular(15),
                                          bottomLeft: Radius.circular(15),
                                        ),
                                        color: Colors.white,
                                      ),
                                      child: Text(
                                        uploadData.status.toString(),
                                        style: TextStyle(
                                            fontWeight: FontWeight.w400,
                                            fontSize: 14,
                                            color:
                                                uploadData.status == 'approved'
                                                    ? const Color(0xff0CC541)
                                                    : const Color(0xffF83E5C)),
                                      ),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          );
                        },
                        separatorBuilder: (BuildContext context, int index) {
                          return const SizedBox(
                            height: 20,
                          );
                        },
                      ),
                    )
                  : Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Image.asset(
                            ImageConstant.no_content,
                            fit: BoxFit.cover,
                            height: 150,
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          const Text(
                            "No Content Available",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 18,
                                color: Colors.black),
                          )
                        ],
                      ),
                    )
              : CustomLoader(),
        ],
      ),
    );
  }
}
