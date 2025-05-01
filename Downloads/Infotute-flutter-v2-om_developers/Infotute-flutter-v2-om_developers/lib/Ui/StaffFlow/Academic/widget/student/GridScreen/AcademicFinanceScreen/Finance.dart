// ignore_for_file: prefer_const_constructors

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/widget/feesDetailScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/widget/financeSummeryScreen.dart';
import 'package:infotute_app/constant/data/staff/staffrepository.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/StudentfinanceProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

import '../../../../../../../models/Teacher/lms/student/StudentSubjectResponse.dart';

class AcademicFinanceScreen extends StatefulWidget {
  AcademicFinanceScreen({Key? key, required this.studentList})
      : super(key: key);
  StudentList studentList;

  // static String routeName = 'AcademicFinanceScreen';
  // Students students;

  @override
  State<AcademicFinanceScreen> createState() => _AcademicFinanceScreenState();
}

class _AcademicFinanceScreenState extends State<AcademicFinanceScreen> {
  late FToast fToast;
  late bool isMulti;
  // Students? _selectedStudent;
  // List<Students>? students;
  // ParentResponse? parentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    // getData();
    // fetchParentInfo().then((response) {
    //   if (response != null && response.toString().isNotEmpty) {
    //     setState(() {
    //       parentResponse = response;
    //       students = parentResponse!.students;
    //       _selectedStudent = students![0];
    //       // _updateGridScreen();
    //     });
    //   }
    // });
    setState(() {});
    super.initState();
  }

  // Future<ParentResponse?> fetchParentInfo() async {
  //   ParentResponse? response = await context
  //       .read<ParentDashboardProvider>()
  //       .getParentInfo(fToast, context);
  //   return response;
  // }

  // void getData() async {
  //   SharedPreferences preferences = await SharedPreferences.getInstance();
  //   setState(() {
  //     isMulti = preferences.getBool(ServiceConstant.multi)!;
  //   });
  // }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Container(
      height: double.infinity,
      width: double.infinity,
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
          backgroundColor: Colors.transparent,
          body: /*_selectedStudent != null && _selectedStudent.toString().isNotEmpty
            ?*/
              Padding(
            padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 10),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                IconButton(
                  onPressed: () {
                    Navigator.of(context).pop(true);
                  },
                  icon: Platform.isIOS
                      ? const Icon(
                          Icons.arrow_back_ios,
                          color: Colors.white,
                          size: 25,
                        )
                      : const Icon(
                          Icons.arrow_back,
                          color: Colors.white,
                          size: 25,
                        ),
                  style: IconButton.styleFrom(
                    padding: EdgeInsets.zero,
                  ),
                ),
                const SizedBox(
                  height: 10,
                ),
                Padding(
                  padding: const EdgeInsets.only(left: 10),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              "Finance",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 25,
                                  color: Colors.white),
                            ),
                            const SizedBox(
                              height: 8,
                            ),
                            Row(
                              children: [
                                const Text(
                                  "Class:",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                                const SizedBox(
                                  width: 3,
                                ),
                                Text(
                                  className,
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w400,
                                      fontSize: 16,
                                      color: Colors.white),
                                ),
                                const SizedBox(
                                  width: 5,
                                ),
                                Spacer(),
                                const Text(
                                  "Section:",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                      color: Colors.white),
                                ),
                                const SizedBox(
                                  width: 3,
                                ),
                                Text(
                                  sessionName,
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w400,
                                      fontSize: 16,
                                      color: Colors.white),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(
                  height: 25,
                ),
                // FinanceSummeryScreen(
                //     uniq_id: _selectedStudent!.unique_id.toString()),
                widget.studentList.toString() != null &&
                        widget.studentList.toString().isNotEmpty
                    ? FutureBuilder(
                        future: context
                            .read<StaffAcademicProvider>()
                            .getAcadeamicFeesInvoiceProvider(
                                widget.studentList.studentUniqueId!,
                                fToast,
                                context),
                        builder: (context, snapshot) {
                          if (snapshot.connectionState ==
                              ConnectionState.waiting) {
                            // display a loader while data is being fetched
                            return Center(
                              child: CustomLoader(),
                            );
                          } else if (snapshot.hasError) {
                            // handle error
                            print("Error: ${snapshot.error}");
                            return Center(child: CustomLoader());
                          } else {
                            // final invoice = snapshot.data!.invoices;
                            if (snapshot.data.toString().isNotEmpty &&
                                snapshot.data != null) {
                              if (snapshot.data!.invoices != null &&
                                  snapshot.data!.invoices!.isNotEmpty) {
                                return Expanded(
                                  child: ListView.separated(
                                    shrinkWrap: true,
                                    itemCount: snapshot.data!.invoices!.length,
                                    itemBuilder: (context, index) {
                                      return InkWell(
                                        onTap: () {
                                          /*Navigator.push(
                                      context,
                                      CustomRoute(
                                          builder: (context) =>
                                              FeesDetailScreen(
                                                id: widget.studentList
                                                    .studentUniqueId!
                                                    .toString(),
                                                fId: snapshot
                                                    .data!
                                                    .invoices![index]
                                                    .id
                                                    .toString(),
                                              )));*/
                                        },
                                        child: Material(
                                          elevation: 3,
                                          shadowColor: Colors.black54,
                                          borderRadius:
                                              BorderRadius.circular(15),
                                          child: Container(
                                            width: double.infinity,
                                            decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(15),
                                                color: Colors.white),
                                            child: Column(
                                              children: [
                                                Container(
                                                  width: double.infinity,
                                                  decoration: BoxDecoration(
                                                    borderRadius:
                                                        const BorderRadius.only(
                                                      topRight:
                                                          Radius.circular(15),
                                                      topLeft:
                                                          Radius.circular(15),
                                                    ),
                                                    color: snapshot
                                                                .data!
                                                                .invoices![
                                                                    index]
                                                                .invoice_status ==
                                                            'paid'
                                                        ? const Color(
                                                            0xff0CC541)
                                                        : const Color(
                                                            0xffF83E5C),
                                                  ),
                                                  child: Padding(
                                                    padding: const EdgeInsets
                                                            .fromLTRB(
                                                        15, 15, 0, 15),
                                                    child: Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Expanded(
                                                          child: Text(
                                                            snapshot
                                                                .data!
                                                                .invoices![
                                                                    index]
                                                                .fees_name
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontSize: 12,
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w600,
                                                                color: Colors
                                                                    .black),
                                                            maxLines: 2,
                                                            softWrap: true,
                                                            overflow:
                                                                TextOverflow
                                                                    .ellipsis,
                                                          ),
                                                        ),
                                                        Shimmer(
                                                          color: snapshot
                                                                      .data!
                                                                      .invoices![
                                                                          index]
                                                                      .invoice_status ==
                                                                  'paid'
                                                              ? const Color(
                                                                  0xff0CC541)
                                                              : const Color(
                                                                  0xffF83E5C),
                                                          child: Container(
                                                            padding:
                                                                const EdgeInsets
                                                                        .symmetric(
                                                                    horizontal:
                                                                        25,
                                                                    vertical:
                                                                        8),
                                                            decoration:
                                                                const BoxDecoration(
                                                              borderRadius:
                                                                  BorderRadius
                                                                      .only(
                                                                topLeft: Radius
                                                                    .circular(
                                                                        15),
                                                                bottomLeft: Radius
                                                                    .circular(
                                                                        15),
                                                              ),
                                                              color:
                                                                  Colors.white,
                                                            ),
                                                            child: Text(
                                                              snapshot
                                                                  .data!
                                                                  .invoices![
                                                                      index]
                                                                  .invoice_status
                                                                  .toString(),
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  fontSize: 14,
                                                                  color: snapshot
                                                                              .data!
                                                                              .invoices![
                                                                                  index]
                                                                              .invoice_status ==
                                                                          'paid'
                                                                      ? const Color(
                                                                          0xff0CC541)
                                                                      : const Color(
                                                                          0xffF83E5C)),
                                                            ),
                                                          ),
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                ),
                                                Padding(
                                                  padding:
                                                      const EdgeInsets.fromLTRB(
                                                          15, 10, 20, 10),
                                                  child: Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Text(
                                                        "Total Fee: ${snapshot.data!.invoices![index].tot_amount.toString()}",
                                                        style: const TextStyle(
                                                            fontSize: 12,
                                                            color:
                                                                Colors.black87),
                                                      ),
                                                      Text(
                                                        "Invoice Date: ${snapshot.data!.invoices![index].invoice_date.toString()}",
                                                        style: const TextStyle(
                                                            fontSize: 12,
                                                            color:
                                                                Colors.black87),
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                                SizedBox(height: 10),
                                                // Padding(
                                                //   padding: const EdgeInsets.fromLTRB(
                                                //       15, 0, 20, 15),
                                                //   child: Row(
                                                //     mainAxisAlignment:
                                                //         MainAxisAlignment.spaceBetween,
                                                //     children: [
                                                //       Text(
                                                //         "Total Paid Amount: ${invoice[index].tot_paid_amount.toString()}",
                                                //         style: const TextStyle(
                                                //             fontSize: 12,
                                                //             color: Colors.black87),
                                                //       ),
                                                //       Text(
                                                //         "Due Date: ${invoice[index].due_date.toString()}",
                                                //         style: const TextStyle(
                                                //             fontSize: 12,
                                                //             color: Colors.black87),
                                                //       ),
                                                //     ],
                                                //   ),
                                                // ),
                                                snapshot.data!.invoices![index]
                                                            .invoice_status ==
                                                        'paid'
                                                    ? Padding(
                                                        padding:
                                                            const EdgeInsets
                                                                    .fromLTRB(
                                                                15, 0, 20, 15),
                                                        child: Row(
                                                          mainAxisAlignment:
                                                              MainAxisAlignment
                                                                  .spaceBetween,
                                                          children: [
                                                            Text(
                                                              "Payment Date: ${snapshot.data!.invoices![index].payment!.payment_date.toString()}",
                                                              style: const TextStyle(
                                                                  fontSize: 12,
                                                                  color: Colors
                                                                      .black87),
                                                            ),
                                                            Expanded(
                                                                child: Text(
                                                              "Payment Method: ${snapshot.data!.invoices![index].payment!.payment_method.toString()}",
                                                              style: const TextStyle(
                                                                  fontSize: 12,
                                                                  color: Colors
                                                                      .black87),
                                                              textAlign:
                                                                  TextAlign.end,
                                                            )),
                                                          ],
                                                        ),
                                                      )
                                                    : Container(),
                                              ],
                                            ),
                                          ),
                                        ),
                                      );
                                    },
                                    separatorBuilder:
                                        (BuildContext context, int index) {
                                      return const SizedBox(
                                        height: 15,
                                      );
                                    },
                                  ),
                                );
                              } else {
                                return Expanded(
                                  child: SizedBox(
                                    height: double.infinity,
                                    width: double.infinity,
                                    child: Center(
                                      child: Column(
                                        mainAxisAlignment:
                                            MainAxisAlignment.center,
                                        crossAxisAlignment:
                                            CrossAxisAlignment.center,
                                        children: [
                                          Image.asset(
                                            ImageConstant.no_content,
                                            height: 150,
                                          ),
                                          const Text(
                                            "No Content Available",
                                            style: TextStyle(
                                                fontSize: 14,
                                                fontWeight: FontWeight.w500,
                                                color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ),
                                );
                              }
                            } else {
                              return Center(child: CustomLoader());
                            }
                          }
                        },
                      )
                    : Center(child: CustomLoader())
              ],
            ),
          )
          // : Center(child: CustomLoader()),
          ),
    );
  }
}
