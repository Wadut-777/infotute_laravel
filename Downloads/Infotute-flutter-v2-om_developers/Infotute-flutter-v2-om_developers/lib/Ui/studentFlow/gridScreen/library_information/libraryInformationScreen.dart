import 'dart:convert';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/library_information/widget/bookRequestScreen.dart';
import 'package:infotute_app/constant/button/customBadgeButton.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/Student/StudentLibraryProvider.dart';
import 'package:provider/provider.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../constant/service_constant.dart';
import '../../../../models/ParentResponse.dart';

class LibraryInformationScreen extends StatefulWidget {
  LibraryInformationScreen({Key? key, required this.student}) : super(key: key);
  Students student;

  @override
  State<LibraryInformationScreen> createState() =>
      _LibraryInformationScreenState();
}

class _LibraryInformationScreenState extends State<LibraryInformationScreen> {
  late FToast fToast;
  List<Map<String, dynamic>> dataList = [];
  String selectedButton = 'all';
  ParentResponse? parentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    setState(() {
      context
          .read<StudentLibraryProvider>()
          .getLibraryInfo(widget.student.unique_id.toString(), fToast, context)
          .then((libraryData) {
        dataList =
            libraryData?.all?.map((item) => item.toJson()).toList() ?? [];
        setState(() {}); // Trigger a rebuild to show the data
      }).catchError((error) => print('Error: $error'));
    });
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          // _updateGridScreen();
        });
      }
    });
    super.initState();
  }
  Future<ParentResponse?> fetchParentInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    ParentResponse? response = ParentResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.parentInfo)!));
    return response;
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Container(
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding:
              EdgeInsets.symmetric(horizontal: 10, vertical: statusBarHeight),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                crossAxisAlignment: CrossAxisAlignment.start,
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
                      Navigator.push(
                          context,
                          CustomRoute(
                              builder: (context) => NotificationScreen(
                                isShow: true,
                              )));
                    },
                    icon: parentResponse != null &&
                        parentResponse!.parents!.pushNotificationCount != null &&
                        parentResponse!.parents!.pushNotificationCount != "0"
                        ? badge.Badge(
                      // Use the value of push_notification_count from the parentResponse to set the badge count
                      badgeContent: Text(
                        parentResponse!.parents!.pushNotificationCount
                            .toString() ??
                            '',
                        style: const TextStyle(
                            color: Colors.white,
                            fontSize: 10,
                            fontWeight: FontWeight.w500),
                      ),
                      badgeStyle: badge.BadgeStyle(
                        shape: badge.BadgeShape.circle,
                        badgeColor: Colors.red,
                        borderRadius: BorderRadius.circular(4),
                        elevation: 0,
                      ),
                      position: badge.BadgePosition.topEnd(top: -8, end: -8),
                      child: const Icon(
                        Icons.notifications_none_outlined,
                        color: Colors.white,
                        size: 30,
                      ),
                    )
                        : const Icon(
                      Icons.notifications_none_outlined,
                      color: Colors.white,
                      size: 30,
                    ),
                  ),
                ],
              ),
              const SizedBox(
                height: 8,
              ),
              Padding(
                padding: const EdgeInsets.only(left: 12),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          "Library",
                          style: TextStyle(
                              fontWeight: FontWeight.w400,
                              fontSize: 26,
                              color: Colors.white),
                        ),
                        const SizedBox(
                          height: 8,
                        ),
                        Text(
                          "Class: ${widget.student.class_details!.name}   Section: ${widget.student.section_details!.code.toString()}",
                          style: const TextStyle(fontSize: 12, color: Colors.white),
                        ),
                      ],
                    ),
                    Column(
                      children: [
                        InkWell(
                          onTap: () {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) => BookRequestScreen(
                                          uniq_id: widget.student.unique_id
                                              .toString(),
                                        )));
                          },
                          child: Image.asset(
                            ImageConstant.book_search,
                            height: 50,
                            color: Colors.white,
                          ),
                        ),
                        const Text(
                          "Book Request",
                          style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w500,
                              color: Colors.white60),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
              const SizedBox(
                height: 15,
              ),
              FutureBuilder(
                  future: context.read<StudentLibraryProvider>().getLibraryInfo(
                      widget.student.unique_id.toString(), fToast, context),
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
                              child: Column(
                                children: [
                                  SingleChildScrollView(
                                    scrollDirection: Axis.horizontal,
                                    child: Row(
                                      children: [
                                        CustomBadgeButton(
                                          text: "All",
                                          badgeValue: libraryData!.all!.length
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
                                    child: dataList.isNotEmpty &&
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
                                                    decoration: BoxDecoration(
                                                      color: const Color(
                                                          0xffD6D6D6),
                                                      borderRadius:
                                                          BorderRadius.circular(
                                                              15),
                                                    ),
                                                    padding: const EdgeInsets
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
                                                              fit: BoxFit.cover,
                                                              height: 100,
                                                            ),
                                                            const SizedBox(
                                                              width: 15,
                                                            ),
                                                            Column(
                                                              crossAxisAlignment:
                                                                  CrossAxisAlignment
                                                                      .start,
                                                              children: [
                                                                Text(
                                                                  item['name'],
                                                                  style: const TextStyle(
                                                                      fontSize:
                                                                          18,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w500,
                                                                      color: Colors
                                                                          .black),
                                                                ),
                                                                const SizedBox(
                                                                  height: 8,
                                                                ),
                                                                Text(
                                                                  "Writer: ${item['writer']}",
                                                                  style: const TextStyle(
                                                                      fontSize:
                                                                          14,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w500,
                                                                      color: Colors
                                                                          .grey),
                                                                ),
                                                                const SizedBox(
                                                                  height: 8,
                                                                ),
                                                                Text(
                                                                  "Publisher: ${item['publisher']}",
                                                                  style: const TextStyle(
                                                                      fontSize:
                                                                          14,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w500,
                                                                      color: Colors
                                                                          .grey),
                                                                ),
                                                                const SizedBox(
                                                                  height: 10,
                                                                ),
                                                                Text(
                                                                  "Issue On: ${item['issue_data']}",
                                                                  style: const TextStyle(
                                                                      fontSize:
                                                                          16,
                                                                      fontWeight:
                                                                          FontWeight
                                                                              .w500,
                                                                      color: Colors
                                                                          .red),
                                                                ),
                                                              ],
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
                                                                fontSize: 10,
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
                                                                          Radius.circular(
                                                                              15),
                                                                      bottomLeft:
                                                                          Radius.circular(
                                                                              15),
                                                                    ),
                                                                    color: Theme.of(
                                                                            context)
                                                                        .primaryColor),
                                                            padding: const EdgeInsets
                                                                .symmetric(
                                                                    horizontal:
                                                                        15,
                                                                    vertical:
                                                                        10),
                                                            child: Text(
                                                              "Return Date: ${FormatedDate.getOnlyDate(item['returned_data'])}",
                                                              style: const TextStyle(
                                                                  fontSize: 10,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  color: Colors
                                                                      .white),
                                                            ),
                                                          )
                                                        : Container(),
                                                  ),
                                                ],
                                              );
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
      ),
    );
  }

  void handleButtonPressed(String status, List<Map<String, dynamic>> listData) {
    print("handle..");
    if (status == "all") {
      dataList =
          List.from(listData); // Set dataList to a copy of the entire listData
    } else {
      dataList = listData.where((item) => item['status'] == status).toList();
    }
    setState(() {});
  }
}
