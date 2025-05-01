// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables, sort_child_properties_last

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/models/staff/Approval/Reconciliation/StaffReconciliationResponse.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

import '../../../../constant/loader/customLoader.dart';
import '../../../../provider/staff/Approval/staffApprovalProvider.dart';

class StaffRecoCollectionDetails extends StatefulWidget {
  StaffRecoCollectionDetails(
      {super.key, required this.staffReconciliationResponse});
  CollectorList staffReconciliationResponse;
  @override
  State<StaffRecoCollectionDetails> createState() =>
      _StaffRecoCollectionDetailsState();
}

class _StaffRecoCollectionDetailsState
    extends State<StaffRecoCollectionDetails> {
  late FToast fToast;

  @override
  void initState() {
    log("Coolee ${widget.staffReconciliationResponse.uniqueId}");
    fToast = FToast();
    fToast.init(context);
    fetchReconciliation();
    super.initState();
  }

  void fetchReconciliation() async {
    await context.read<StaffApprovalProvider>().getReconciliationDetails(
        context, fToast, "${widget.staffReconciliationResponse.uniqueId}");
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      body: Container(
        height: double.infinity,
        width: double.infinity,
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              Colors.white,
              Colors.white,
              Colors.blue.shade100,
            ],
          ),
          /* image: DecorationImage(
          image: AssetImage(ImageConstant.backGroundImage),
        )*/
        ),
        child: Column(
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
                // mainAxisAlignment: MainAxisAlignment.spaceBetween,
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
                      IconButton(
                        onPressed: () {
                          // Navigator.of(context).pop(true);
                        },
                        padding: EdgeInsets.zero,
                        icon: const Icon(
                          Icons.notifications_none_outlined,
                          color: Colors.white,
                          size: 30,
                        ),
                      ),
                    ],
                  ),
                  Spacer(),
                  Padding(
                    padding: EdgeInsets.only(left: 15),
                    child: Text(
                      "Collection Details",
                      style: TextStyle(
                          color: Colors.white,
                          fontWeight: FontWeight.w500,
                          fontSize: 22),
                    ),
                  ),
                  SizedBox(height: 10),
                ],
              ),
            ),
            Consumer<StaffApprovalProvider>(
              builder: (context, value, child) {
                var reconciliation = value.reconciliationDetailsResponse;

                return reconciliation != null &&
                        reconciliation.toString().isNotEmpty
                    ? reconciliation.reconciliationList != null &&
                            reconciliation.reconciliationList.isNotEmpty
                        ? Expanded(
                            child: ListView.builder(
                              itemCount:
                                  reconciliation.reconciliationList.length,
                              itemBuilder: (context, index) {
                                var data =
                                    reconciliation.reconciliationList[index];

                                var submittedDAte = data.submittedDate
                                    .toString()
                                    .replaceAll("T", " ");

                                return Container(
                                  padding: EdgeInsets.only(top: 0, bottom: 10),
                                  margin: EdgeInsets.only(
                                      left: 20, right: 20, bottom: 10),
                                  decoration: BoxDecoration(
                                    color:
                                        Colors.grey.shade400.withOpacity(0.5),
                                    borderRadius: BorderRadius.circular(10),
                                  ),
                                  child: Column(
                                    children: [
                                      /* ClipRect(
                                        child: Banner(
                                          textStyle:
                                              TextStyle(color: Colors.white),
                                          message: 'OPEN',
                                          location: BannerLocation.topEnd,
                                          color: const Color(0xFF0db3ae),
                                          child: InkWell(
                                            child: Padding(
                                              padding: const EdgeInsets.all(20),
                                            ),
                                            onTap: () {},
                                          ),
                                        ),
                                      ),*/
                                      Stack(
                                        children: [
                                          ClipRect(
                                            child: Container(
                                              // height: 30,
                                              margin: const EdgeInsets.only(
                                                  left: 10.0, bottom: 50),
                                              child: Shimmer(
                                                child: Banner(
                                                    message: data.status,
                                                    color: Colors.blue,
                                                    textStyle:
                                                        TextStyle(fontSize: 12),
                                                    // child: Padding(
                                                    //   padding:
                                                    //       EdgeInsets.all(8.0),
                                                    // ),
                                                    location:
                                                        BannerLocation.topEnd),
                                              ),
                                              alignment: Alignment.topRight,
                                            ),
                                            clipBehavior: Clip.antiAlias,
                                          ),
                                          Text(
                                            "Date: ${FormatedDate.getDate(data.date.toString())}",
                                            style: TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w400,
                                            ),
                                          ),
                                          // SizedBox(height: 50),
                                          Positioned(
                                            top: 35,
                                            left: 0,
                                            right: 0,
                                            bottom: 0,
                                            child: Divider(),
                                          ),
                                        ],
                                        alignment: Alignment.center,
                                      ),
                                      Padding(
                                        padding: EdgeInsets.only(left: 20),
                                        child: Row(
                                          children: [
                                            Text(
                                              "Amount : ",
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                              ),
                                            ),
                                            Text(
                                              "\u{20B9} ${data.cacheAmount}",
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                      SizedBox(height: 5),
                                      Padding(
                                        padding: EdgeInsets.only(left: 20),
                                        child: Row(
                                          children: [
                                            Text(
                                              "Amount Collected : ",
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                              ),
                                            ),
                                            Text(
                                              "\u{20B9} ${data.cashAmountCollected}",
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                      SizedBox(height: 5),
                                      Padding(
                                        padding: EdgeInsets.only(left: 20),
                                        child: Row(
                                          children: [
                                            Text(
                                              "Verify By: ",
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                              ),
                                            ),
                                            Text(
                                              data.verifiedBy.name,
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                      SizedBox(height: 5),
                                      Padding(
                                        padding: EdgeInsets.only(left: 20),
                                        child: Row(
                                          children: [
                                            Text(
                                              "Verified At: ",
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                              ),
                                            ),
                                            Text(
                                              data.verifiedAt == "" ? "":FormatedDate.getDateTime(
                                                  data.verifiedAt.toString()),
                                              style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                      SizedBox(height: 10),
                                      Divider(),
                                      SizedBox(height: 5),
                                      Text(
                                        "Submitted At: ${FormatedDate.getDateTime(submittedDAte)}",
                                        style: TextStyle(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w400,
                                        ),
                                      ),
                                    ],
                                  ),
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
              },
            ),
          ],
        ),
      ),
    );
  }
}
