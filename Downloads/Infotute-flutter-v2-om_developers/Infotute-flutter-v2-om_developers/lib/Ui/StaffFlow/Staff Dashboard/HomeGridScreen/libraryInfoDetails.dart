// ignore_for_file: prefer_const_constructors, sized_box_for_whitespace, prefer_const_literals_to_create_immutables

import 'dart:developer';
import 'dart:io';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/staff/staffProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../../constant/button/customBadgeButton.dart';
import '../../../../../../constant/formate_date.dart';
import '../../../../../../constant/images/imageConstant.dart';
import '../../../../../../models/staff/HRMS/HrmsTeacher/hrmsTeacherList.dart';
import '../../../../../../provider/Student/StudentLibraryProvider.dart';
import '../../../../models/staff/StaffResponse.dart';

class StaffLibraryInfoDetails extends StatefulWidget {
  StaffLibraryInfoDetails({super.key, required this.uniqueId});
  // UserList userList;
  String uniqueId;
  @override
  State<StaffLibraryInfoDetails> createState() =>
      _StaffLibraryInfoDetailsState();
}

class _StaffLibraryInfoDetailsState extends State<StaffLibraryInfoDetails> {
  String userId = '';
  Future<StaffResponse?> fetchTeacherInfo() async {
    StaffResponse? response =
        await context.read<StaffProvider>().getStaffInfo(fToast, context);
    setState(() {});

    print("object ${response!.staff!.uniqueId}");
    userId = response.staff!.uniqueId.toString();

    log("USer ID $userId");
    return response;
  }

  String selectedButton = 'all';
  String searchText = '';
  late FToast fToast;
  List<Map<String, dynamic>> dataList = [];

  @override
  void initState() {
    log("message ${widget.uniqueId}");
    fToast = FToast();
    fToast.init(context);
    fetchTeacherInfo();
    setState(() {
      context
          .read<StudentLibraryProvider>()
          .getLibraryInfo(userId.toString(), fToast, context)
          .then((libraryData) {
        dataList =
            libraryData?.all?.map((item) => item.toJson()).toList() ?? [];
        setState(() {}); // Trigger a rebuild to show the data
      }).catchError((error) => print('Error: $error'));
    });
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      // backgroundColor: Colors.transparent,
      body: Container(
        decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: EdgeInsets.all(20),
              height: 180,
              width: double.infinity,
              child: Column(
                // mainAxisAlignment: MainAxisAlignment.center,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  SizedBox(height: 20),
                  GestureDetector(
                    onTap: () {
                      Navigator.of(context).pop();
                    },
                    child: Icon(
                      Icons.arrow_back_rounded,
                      color: Colors.white,
                    ),
                  ),
                  Spacer(),
                  Text(
                    "Library",
                    style: const TextStyle(
                        fontWeight: FontWeight.w700,
                        fontSize: 22,
                        color: Colors.white),
                  ),
                  SizedBox(height: 20),
                ],
              ),
            ),
            FutureBuilder(
                future: context
                    .read<StudentLibraryProvider>()
                    .getLibraryInfo(userId.toString(), fToast, context),
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    // display a loader while data is being fetched
                    return Center(
                      child: CustomLoader(),
                    );
                  } else if (snapshot.hasError) {
                    debugPrint("error in debug ${snapshot.error.toString()}");
                    // handle error
                    return const Center();
                  } else {
                    final libraryData = snapshot.data;
                    return libraryData != null &&
                            libraryData.toString().isNotEmpty
                        ? Expanded(
                            child: Padding(
                              padding: const EdgeInsets.only(
                                  left: 20, right: 20, top: 20),
                              child: Column(
                                children: [
                                  SingleChildScrollView(
                                    scrollDirection: Axis.horizontal,
                                    child: Row(
                                      children: [
                                        CustomBadgeButton(
                                          text: "All",
                                          badgeValue: libraryData.all!.length
                                              .toString(),
                                          onPressed: () {
                                            handleButtonPressed(
                                                "all",
                                                libraryData.all!
                                                    .map(
                                                        (item) => item.toJson())
                                                    .toList());
                                            setState(() {
                                              selectedButton =
                                                  'all'; // Update selected button status
                                            });
                                          },
                                          selected: selectedButton == 'all',
                                        ),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        CustomBadgeButton(
                                          text: "Pending",
                                          badgeValue: libraryData.pending_book
                                              .toString(),
                                          onPressed: () {
                                            handleButtonPressed(
                                                "pending",
                                                libraryData.pending_list!
                                                    .map(
                                                        (item) => item.toJson())
                                                    .toList());
                                            setState(() {
                                              selectedButton =
                                                  'pending'; // Update selected button status
                                            });
                                          },
                                          selected: selectedButton == 'pending',
                                        ),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        CustomBadgeButton(
                                          text: "Return",
                                          badgeValue: libraryData.returned_book
                                              .toString(),
                                          onPressed: () {
                                            handleButtonPressed(
                                                "returned",
                                                libraryData.returned_list!
                                                    .map(
                                                        (item) => item.toJson())
                                                    .toList());
                                            setState(() {
                                              selectedButton =
                                                  'returned'; // Update selected button status
                                            });
                                          },
                                          selected:
                                              selectedButton == 'returned',
                                        ),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                        CustomBadgeButton(
                                          text: "Overdue",
                                          badgeValue: libraryData.overdue_book
                                              .toString(),
                                          onPressed: () {
                                            handleButtonPressed(
                                                "overdue",
                                                libraryData.overdue_list!
                                                    .map(
                                                        (item) => item.toJson())
                                                    .toList());
                                            setState(() {
                                              selectedButton =
                                                  'overdue'; // Update selected button status
                                            });
                                          },
                                          selected: selectedButton == 'overdue',
                                        ),
                                        const SizedBox(
                                          width: 10,
                                        ),
                                      ],
                                    ),
                                  ),
                                  const SizedBox(
                                    height: 20,
                                  ),
                                  Expanded(
                                    child:
                                        dataList.isNotEmpty &&
                                                dataList.isNotEmpty
                                            ? ListView.separated(
                                                padding: EdgeInsets.zero,
                                                shrinkWrap: true,
                                                itemCount: dataList.length,
                                                itemBuilder: (context, index) {
                                                  final item = dataList[index];
                                                  return Stack(
                                                    children: [
                                                      Container(
                                                        decoration:
                                                            BoxDecoration(
                                                          color: const Color(
                                                              0xffD6D6D6),
                                                          borderRadius:
                                                              BorderRadius
                                                                  .circular(15),
                                                        ),
                                                        padding:
                                                            const EdgeInsets
                                                                    .fromLTRB(
                                                                10, 15, 8, 10),
                                                        child: Column(
                                                          crossAxisAlignment:
                                                              CrossAxisAlignment
                                                                  .start,
                                                          mainAxisAlignment:
                                                              MainAxisAlignment
                                                                  .spaceBetween,
                                                          children: [
                                                            Row(
                                                              crossAxisAlignment:
                                                                  CrossAxisAlignment
                                                                      .start,
                                                              children: [
                                                                const SizedBox(
                                                                  width: 15,
                                                                ),
                                                                Image.network(
                                                                  item['image'],
                                                                  fit: BoxFit
                                                                      .cover,
                                                                  height: 100,
                                                                ),
                                                                const SizedBox(
                                                                  width: 15,
                                                                ),
                                                                Expanded(
                                                                  child: Column(
                                                                    crossAxisAlignment:
                                                                        CrossAxisAlignment
                                                                            .start,
                                                                    children: [
                                                                      Text(
                                                                        item[
                                                                            'name'],
                                                                        style: const TextStyle(
                                                                            fontSize:
                                                                                18,
                                                                            fontWeight:
                                                                                FontWeight.w500,
                                                                            color: Colors.black),
                                                                      ),
                                                                      const SizedBox(
                                                                        height:
                                                                            8,
                                                                      ),
                                                                      Text(
                                                                        "Writer: ${item['writer']}",
                                                                        style: const TextStyle(
                                                                            fontSize:
                                                                                14,
                                                                            fontWeight:
                                                                                FontWeight.w500,
                                                                            color: Colors.grey),
                                                                      ),
                                                                      const SizedBox(
                                                                        height:
                                                                            8,
                                                                      ),
                                                                      Text(
                                                                        "Publisher: ${item['publisher']}",
                                                                        style: const TextStyle(
                                                                            fontSize:
                                                                                14,
                                                                            fontWeight:
                                                                                FontWeight.w500,
                                                                            color: Colors.grey),
                                                                      ),
                                                                      const SizedBox(
                                                                        height:
                                                                            10,
                                                                      ),
                                                                      Text(
                                                                        "Issue On: ${item['issue_data']}",
                                                                        style: const TextStyle(
                                                                            fontSize:
                                                                                16,
                                                                            fontWeight:
                                                                                FontWeight.w500,
                                                                            color: Colors.red),
                                                                      ),
                                                                    ],
                                                                  ),
                                                                ),
                                                              ],
                                                            ),
                                                            const SizedBox(
                                                              height: 5,
                                                            ),
                                                            Container(
                                                              decoration:
                                                                  BoxDecoration(
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            15),
                                                                color: Theme.of(
                                                                        context)
                                                                    .primaryColor,
                                                              ),
                                                              padding: const EdgeInsets
                                                                      .symmetric(
                                                                  horizontal:
                                                                      20,
                                                                  vertical: 8),
                                                              child: Text(
                                                                "Book Id: ${item['unique_code']}",
                                                                style: const TextStyle(
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w400,
                                                                    fontSize:
                                                                        10,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                            ),
                                                          ],
                                                        ),
                                                      ),
                                                      Positioned(
                                                        top: 0,
                                                        right: 0,
                                                        child: item['returned_data']
                                                                    .toString()
                                                                    .isNotEmpty &&
                                                                item['returned_data'] !=
                                                                    null
                                                            ? Container(
                                                                decoration:
                                                                    BoxDecoration(
                                                                        borderRadius:
                                                                            const BorderRadius
                                                                                .only(
                                                                          topRight:
                                                                              Radius.circular(15),
                                                                          bottomLeft:
                                                                              Radius.circular(15),
                                                                        ),
                                                                        color: Theme.of(context)
                                                                            .primaryColor),
                                                                padding: const EdgeInsets
                                                                        .symmetric(
                                                                    horizontal:
                                                                        15,
                                                                    vertical:
                                                                        8),
                                                                child: Column(
                                                                  children: [
                                                                    Text(
                                                                      "Return Date: ",
                                                                      style: const TextStyle(
                                                                          fontSize:
                                                                              10,
                                                                          fontWeight: FontWeight
                                                                              .w400,
                                                                          color:
                                                                              Colors.white),
                                                                    ),
                                                                    Text(
                                                                      "${FormatedDate.getOnlyDate(item['returned_data'])}",
                                                                      style: const TextStyle(
                                                                          fontSize:
                                                                              8,
                                                                          fontWeight: FontWeight
                                                                              .w400,
                                                                          color:
                                                                              Colors.white),
                                                                    ),
                                                                  ],
                                                                ),
                                                              )
                                                            : Container(),
                                                      ),
                                                    ],
                                                  ); /* Container(
                                                height: 170,
                                                width: double.infinity,
                                                decoration: BoxDecoration(
                                                  borderRadius:
                                                      BorderRadius.circular(20),
                                                  color: Colors.grey
                                                      .withOpacity(0.3),
                                                ),
                                                child: Stack(
                                                  alignment: Alignment.center,
                                                  children: [
                                                    Align(
                                                      alignment:
                                                          Alignment.topRight,
                                                      child: item['returned_data']
                                                                  .toString()
                                                                  .isNotEmpty &&
                                                              item['returned_data'] !=
                                                                  null
                                                          ? Container(
                                                              decoration:
                                                                  BoxDecoration(
                                                                      borderRadius:
                                                                          const BorderRadius
                                                                              .only(
                                                                        topRight:
                                                                            Radius.circular(15),
                                                                        bottomLeft:
                                                                            Radius.circular(15),
                                                                      ),
                                                                      color: Theme.of(
                                                                              context)
                                                                          .primaryColor),
                                                              padding: const EdgeInsets
                                                                      .symmetric(
                                                                  horizontal:
                                                                      15,
                                                                  vertical: 10),
                                                              child: Text(
                                                                "Return Date: ${FormatedDate.getOnlyDate(item['returned_data'])}",
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        10,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w400,
                                                                    color: Colors
                                                                        .white),
                                                              ),
                                                            )
                                                          : Container(),
                                                    ),
                                                    Padding(
                                                      padding:
                                                          const EdgeInsets.only(
                                                              left: 20),
                                                      child: Row(
                                                        // mainAxisAlignment: MainAxisAlignment.center,

                                                        crossAxisAlignment:
                                                            CrossAxisAlignment
                                                                .center,
                                                        children: [
                                                          Image.network(
                                                            item['image'],
                                                            fit: BoxFit.cover,
                                                            height: 100,
                                                            // width: 50,
                                                          ),
                                                          SizedBox(width: 15),
                                                          Expanded(
                                                            child: Column(
                                                              crossAxisAlignment:
                                                                  CrossAxisAlignment
                                                                      .start,
                                                              mainAxisAlignment:
                                                                  MainAxisAlignment
                                                                      .start,
                                                              children: [
                                                                SizedBox(
                                                                    height: 30),
                                                                AutoSizeText(
                                                                  item['name'],
                                                                  maxLines: 3,
                                                                  style: const TextStyle(
                                                                      fontSize:
                                                                          18,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w500,
                                                                      color: Colors
                                                                          .black),
                                                                ),
                                                                SizedBox(
                                                                    height: 2),
                                                                Text(
                                                                  "Writer: ${item['writer']}",
                                                                  style:
                                                                      const TextStyle(
                                                                    fontSize:
                                                                        14,
                                                                    color: Colors
                                                                        .black54,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w400,
                                                                  ),
                                                                ),
                                                                SizedBox(
                                                                    height: 2),
                                                                Text(
                                                                  "Publisher: ${item['publisher']}",
                                                                  style:
                                                                      const TextStyle(
                                                                    fontSize:
                                                                        14,
                                                                    color: Colors
                                                                        .black54,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w400,
                                                                  ),
                                                                ),
                                                                SizedBox(
                                                                    height: 2),
                                                                Text(
                                                                  "Issued On: ${item['issue_data']}",
                                                                  style:
                                                                      const TextStyle(
                                                                    fontSize:
                                                                        16,
                                                                    color: Colors
                                                                        .red,
                                                                  ),
                                                                ),
                                                              ],
                                                            ),
                                                          ),
                                                          SizedBox(height: 20),
                                                        ],
                                                      ),
                                                    ),
                                                    Padding(
                                                      padding:
                                                          const EdgeInsets.only(
                                                              left: 20,
                                                              bottom: 10),
                                                      child: Align(
                                                        alignment: Alignment
                                                            .bottomLeft,
                                                        child: Container(
                                                          alignment:
                                                              Alignment.center,
                                                          height: 30,
                                                          width: 120,
                                                          decoration:
                                                              BoxDecoration(
                                                            color: Colors
                                                                .blueAccent,
                                                            boxShadow: [
                                                              BoxShadow(
                                                                color: Colors
                                                                    .grey
                                                                    .withOpacity(
                                                                        0.9),
                                                                blurRadius: 5,
                                                                offset: Offset(
                                                                    -2, 2),
                                                                spreadRadius:
                                                                    -1,
                                                              ),
                                                            ],
                                                            borderRadius:
                                                                BorderRadius
                                                                    .all(Radius
                                                                        .circular(
                                                                            20)),
                                                          ),
                                                          child: Text(
                                                            "Book Id:  ${item['unique_code']}",
                                                            style:
                                                                const TextStyle(
                                                              fontSize: 10,
                                                              color:
                                                                  Colors.white,
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w400,
                                                            ),
                                                          ),
                                                        ),
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              );*/
                                                },
                                                separatorBuilder:
                                                    (BuildContext context,
                                                        int index) {
                                                  return const SizedBox(
                                                    height: 10,
                                                  );
                                                },
                                              )
                                            : Center(
                                                child: Column(
                                                  mainAxisAlignment:
                                                      MainAxisAlignment.center,
                                                  children: [
                                                    Image.asset(
                                                      ImageConstant.no_content,
                                                      fit: BoxFit.cover,
                                                      height: 150,
                                                    ),
                                                    const Text(
                                                      "No Books Available",
                                                      style: TextStyle(
                                                          fontSize: 18,
                                                          fontWeight:
                                                              FontWeight.w500,
                                                          color: Colors.grey),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                  ),
                                ],
                              ),
                            ),
                          )
                        : Expanded(
                            child: Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Image.asset(
                                    ImageConstant.no_content,
                                    fit: BoxFit.cover,
                                    height: 150,
                                  ),
                                  const Text(
                                    "you are not registered as a library member",
                                    style: TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.grey),
                                    textAlign: TextAlign.center,
                                  ),
                                ],
                              ),
                            ),
                          );
                  }
                }),
          ],
        ),
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else if (status == 'new') {
      dataList = listData.where((item) => item['status'] != 'new').toList();
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }
    setState(() {});
  }
}
