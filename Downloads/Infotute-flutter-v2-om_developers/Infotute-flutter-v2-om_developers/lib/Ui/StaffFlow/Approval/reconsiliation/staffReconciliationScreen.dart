// ignore_for_file: prefer_const_constructors

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/Approval/reconsiliation/staffReconciliationcollectionDeatils.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/staff/Home/adminDashboardResponse.dart';
import 'package:infotute_app/provider/staff/Approval/staffApprovalProvider.dart';

import 'package:provider/provider.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../../../constant/route/customRoute.dart';

class StaffReconciliationScreen extends StatefulWidget {
  StaffReconciliationScreen({Key? key, required this.name}) : super(key: key);
  String name;

  @override
  State<StaffReconciliationScreen> createState() =>
      _StaffReconciliationScreenState();
}

class _StaffReconciliationScreenState extends State<StaffReconciliationScreen> {
  late FToast fToast;
  AdminDashboardResponse? response;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchReconciliation();
    super.initState();
  }

  void fetchReconciliation() async {
    await context
        .read<StaffApprovalProvider>()
        .getReconciliation(context, fToast);
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 135,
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
                Spacer(),
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Hello",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
                // SizedBox(height: 10),
                Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    widget.name,
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 22),
                  ),
                ),
              ],
            ),
          ),
          // const SizedBox(
          //   height: 20,
          // ),
          Consumer<StaffApprovalProvider>(builder: (context, value, child) {
            final reconciliation = value.staffReconciliationResponse;
            return reconciliation != null &&
                    reconciliation.toString().isNotEmpty
                ? reconciliation.collectorList != null &&
                        reconciliation.collectorList!.isNotEmpty
                    ? Expanded(
                        child: ListView.separated(
                          shrinkWrap: true,
                          itemCount: reconciliation.collectorList!.length,
                          itemBuilder: (context, index) {
                            final collectorList =
                                reconciliation.collectorList![index];

                            return GestureDetector(
                              onTap: () {
                                Navigator.push(
                                    context,
                                    CustomRoute(
                                        builder: (context) =>
                                            StaffRecoCollectionDetails(
                                              staffReconciliationResponse:
                                                  collectorList,
                                            )));
                              },
                              child: Card(
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Padding(
                                  padding:
                                      const EdgeInsets.fromLTRB(15, 16, 10, 5),
                                  child: Row(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Container(
                                        height: 60,
                                        width: 60,
                                        decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(30),
                                            image: collectorList.image !=
                                                        null &&
                                                    collectorList.image
                                                        .toString()
                                                        .isNotEmpty
                                                ? DecorationImage(
                                                    image: NetworkImage(
                                                        collectorList.image
                                                            .toString()),
                                                    fit: BoxFit.cover)
                                                : DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant.student),
                                                    fit: BoxFit.cover)),
                                      ),
                                      SizedBox(
                                        width: 5,
                                      ),
                                      Expanded(
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                              collectorList.userName
                                                      .toString()
                                                      .isNotEmpty
                                                  ? collectorList.userName
                                                      .toString()
                                                  : "N/A",
                                              style: TextStyle(
                                                  fontSize: 18,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.black),
                                            ),
                                            Row(
                                              // mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                              children: [
                                                Text(
                                                  "UniqueId: ${collectorList.uniqueId.toString()}",
                                                  style: TextStyle(
                                                      color: Theme.of(context)
                                                          .primaryColor),
                                                ),
                                                SizedBox(
                                                  width: 20,
                                                ),
                                                TextButton(
                                                  onPressed: collectorList
                                                          .userPhone
                                                          .toString()
                                                          .isNotEmpty
                                                      ? () {
                                                          _makingPhoneCall(
                                                              collectorList
                                                                  .userPhone
                                                                  .toString());
                                                        }
                                                      : () {},
                                                  child: Row(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment
                                                            .center,
                                                    mainAxisAlignment:
                                                        MainAxisAlignment.start,
                                                    children: [
                                                      Image.asset(
                                                        ImageConstant.phone,
                                                        fit: BoxFit.cover,
                                                        height: 15,
                                                      ),
                                                      SizedBox(
                                                        width: 3,
                                                      ),
                                                      Text(
                                                        collectorList.userPhone
                                                                .toString()
                                                                .isNotEmpty
                                                            ? collectorList
                                                                .userPhone
                                                                .toString()
                                                            : "N/A",
                                                        style: TextStyle(
                                                            fontWeight:
                                                                FontWeight.w500,
                                                            fontSize: 14,
                                                            color: Theme.of(
                                                                    context)
                                                                .primaryColor),
                                                      )
                                                    ],
                                                  ),
                                                ),
                                              ],
                                            ),
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            );
                          },
                          separatorBuilder: (BuildContext context, int index) {
                            return SizedBox(
                              height: 10,
                            );
                          },
                        ),
                      )
                    : Expanded(
                        child: SizedBox(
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
                                  "No Data Available",
                                  style: TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.grey),
                                ),
                              ],
                            ),
                          ),
                        ),
                      )
                : CustomLoader();
          }),
        ],
      ),
    );
  }

  _makingPhoneCall(String phone) async {
    var url = Uri.parse("tel:$phone");
    if (await canLaunchUrl(url)) {
      await launchUrl(url);
    } else {
      throw 'Could not launch $url';
    }
  }
}
