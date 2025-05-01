// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';
import 'dart:io';
import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/visit/widget/alongWithTextField.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/provider/Student/studentVisitorsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:provider/provider.dart';

import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/visit/widget/createVisit.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/student/StudentVisitRequestResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:badges/badges.dart' as badge;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

import '../../../constant/service_constant.dart';
import '../../../models/ParentResponse.dart';

class VisitRequestScreen extends StatefulWidget {
  VisitRequestScreen({required this.students});
  Students students;

  @override
  VisitRequestScreenState createState() => VisitRequestScreenState();
}

class VisitRequestScreenState extends State<VisitRequestScreen> {
  FToast fToast = FToast();
  static List alongWithList = [];
  String _searchKey = "";
  String user = "";
  final TextEditingController _searchController = TextEditingController();
  final TextEditingController _nameController = TextEditingController();
  StudentVisitRequestResponse? requestResponse;
  ParentResponse? parentResponse;

  refreshValue() {
    return context
        .read<StudentVisitorsProvider>()
        .getStudentVisitors(fToast, context).then((value){
          requestResponse = value!;
    });
  }

  @override
  void initState() {
    _nameController.text = "";
    _searchController.text = "";
    refreshValue();
    fToast = FToast();
    fToast.init(context);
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
  // @override
  // void didChangeDependencies() {
  //   print('didChangeDependencies VISIT');
  //   context
  //       .read<StudentVisitorsProvider>()
  //       .getStudentVisitors(fToast, context); // OK
  //   super.didChangeDependencies();
  // }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StudentVisitorsProvider>();
    final statusBarHeight = MediaQuery.of(context).padding.top;

    /*return FutureBuilder(
        future: context
            .read<StudentVisitorsProvider>()
            .getStudentVisitors(fToast, context),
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
            final provider = context.watch<StudentVisitorsProvider>();
            return Container(
              // height: double.infinity,
              // width: double.infinity,
              decoration: BoxDecoration(
                image: DecorationImage(
                    image: AssetImage(ImageConstant.newBackGroundImage),
                    fit: BoxFit.cover),
              ),
              child:
            );
          }
        });*/
    return Scaffold(
      backgroundColor: Colors.white,
      body: Container(
        decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.newBackGroundImage),
              fit: BoxFit.cover),
        ),
        child: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight + 5, 10, 5),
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
              const SizedBox(height: 8),
              Padding(
                padding: const EdgeInsets.only(left: 12),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "My Visits",
                      style: TextStyle(
                          fontWeight: FontWeight.w400,
                          fontSize: 26,
                          color: Colors.white),
                    ),
                    const SizedBox(
                      height: 8,
                    ),
                    Text(
                      "Class: ${widget.students.class_details!.name}   Section: ${widget.students.section_details!.name.toString()}",
                      style: const TextStyle(fontSize: 12, color: Colors.white),
                    ),
                  ],
                ),
              ),
              SizedBox(height: 50),
              requestResponse!= null ? Expanded(
            child: ListView.separated(
              padding: const EdgeInsets.only(top: 40),
              shrinkWrap: true,
              itemCount: requestResponse!.visitors_list!.length,
              itemBuilder: (context, index) {
                final visitor =
                requestResponse!.visitors_list![index];

                return InkWell(
                  onTap: () {
                    _showVisitDetail(context, visitor);
                  },
                  child: Stack(
                    children: [
                      Container(
                        decoration: BoxDecoration(
                          color: Colors.grey.shade400,
                          borderRadius: BorderRadius.circular(15),
                        ),
                        padding: const EdgeInsets.fromLTRB(
                            10, 25, 8, 15),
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
                                    image: visitor.image != null &&
                                        visitor.image
                                            .toString()
                                            .isNotEmpty
                                        ? DecorationImage(
                                        image: NetworkImage(
                                            visitor.image
                                                .toString()),
                                        fit: BoxFit.cover,
                                        alignment:
                                        Alignment.center)
                                        : DecorationImage(
                                        image: AssetImage(
                                          ImageConstant
                                              .student_photo,
                                        ),
                                        fit: BoxFit.cover,
                                        alignment:
                                        Alignment.center),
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
                                            "Visitor No:",
                                            style: TextStyle(
                                                fontWeight:
                                                FontWeight.w600,
                                                fontSize: 18,
                                                color:
                                                Colors.black),
                                          ),
                                          const SizedBox(
                                            width: 3,
                                          ),
                                          Text(
                                            requestResponse!
                                                .visitors_list![
                                            index]
                                                .visitor_number
                                                .toString(),
                                            /*visitor
                                                                  .visitor_number
                                                                  .toString(),*/
                                            style: const TextStyle(
                                                fontSize: 16,
                                                fontWeight:
                                                FontWeight.w500,
                                                color:
                                                Colors.black),
                                          )
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      Row(
                                        children: [
                                          const AutoSizeText(
                                            "Visitor Name:",
                                            style: TextStyle(
                                                fontWeight:
                                                FontWeight.w600,
                                                fontSize: 18,
                                                color:
                                                Colors.black),
                                          ),
                                          const SizedBox(
                                            width: 3,
                                          ),
                                          Expanded(
                                            child: AutoSizeText(
                                              visitor.meet_to!.name
                                                  .toString(),
                                              style:
                                              const TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight
                                                      .w500,
                                                  color: Colors
                                                      .black),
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
                              MainAxisAlignment.end,
                              children: [
                                Container(
                                  decoration: BoxDecoration(
                                    color: Theme.of(context)
                                        .primaryColor,
                                    borderRadius:
                                    BorderRadius.circular(10),
                                  ),
                                  padding:
                                  const EdgeInsets.symmetric(
                                      horizontal: 10,
                                      vertical: 5),
                                  child: Row(
                                    children: [
                                      const Text(
                                        "Visit Time:",
                                        style: TextStyle(
                                            fontWeight:
                                            FontWeight.w400,
                                            fontSize: 10,
                                            color: Colors.white),
                                      ),
                                      const SizedBox(
                                        width: 5,
                                      ),
                                      Text(
                                        FormatedDate.getFullDate(
                                            visitor.visit_time
                                                .toString()),
                                        style: const TextStyle(
                                            fontSize: 10,
                                            fontWeight:
                                            FontWeight.w400,
                                            color: Colors.white),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          ],
                        ),
                      ),
                      Positioned(
                        top: 10,
                        right: 0,
                        child: Shimmer(
                          color: visitor.status == 'approved'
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
                              visitor.status.toString(),
                              style: TextStyle(
                                  fontWeight: FontWeight.w400,
                                  fontSize: 14,
                                  color: visitor.status ==
                                      'approved'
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
              separatorBuilder: (context, item) {
                return const SizedBox(
                  height: 20,
                );
              },
            ),
          ) : CustomLoader(),
            ],
          ),
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          createVisit(context);
          // showDialog(
          //   context: context,
          //   builder: (BuildContext context) {
          //     return Dialog(
          //       backgroundColor: Colors.transparent,
          //       insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          //       child: StatefulBuilder(
          //         builder: (context, setstate) {
          //           return Container(
          //             height: MediaQuery.of(context).size.height * 1 / 1.2,
          //             decoration: BoxDecoration(
          //               borderRadius: BorderRadius.circular(20),
          //               color: Colors.white,
          //             ),
          //             child: SingleChildScrollView(
          //               child: Column(
          //                 // mainAxisSize: MainAxisSize.max,
          //                 crossAxisAlignment: CrossAxisAlignment.start,
          //                 children: [
          //                   Container(
          //                     decoration: BoxDecoration(
          //                       borderRadius: const BorderRadius.only(
          //                         topLeft: Radius.circular(20),
          //                         topRight: Radius.circular(20),
          //                       ),
          //                       color: Theme.of(context).primaryColor,
          //                     ),
          //                     padding: const EdgeInsets.all(10),
          //                     child: Row(
          //                       mainAxisAlignment: MainAxisAlignment.end,
          //                       crossAxisAlignment: CrossAxisAlignment.center,
          //                       children: [
          //                         const Text(
          //                           'Create A Visit',
          //                           style: TextStyle(
          //                             fontWeight: FontWeight.bold,
          //                             fontSize: 22,
          //                             color: Colors.white,
          //                           ),
          //                         ),
          //                         const SizedBox(
          //                           width: 45,
          //                         ),
          //                         // Spacer(),
          //                         IconButton(
          //                           padding: EdgeInsets.zero,
          //                           onPressed: () {
          //                             Navigator.of(context).pop(true);
          //                           },
          //                           icon: const Icon(
          //                             Icons.close,
          //                             color: Colors.white,
          //                           ),
          //                         ),
          //                       ],
          //                     ),
          //                   ),
          //                   Padding(
          //                     padding: const EdgeInsets.symmetric(
          //                         horizontal: 20, vertical: 20),
          //                     child: Column(
          //                       crossAxisAlignment: CrossAxisAlignment.start,
          //                       mainAxisAlignment:
          //                           MainAxisAlignment.spaceBetween,
          //                       children: [
          //                         Padding(
          //                           padding: MediaQuery.of(context)
          //                                       .viewPadding
          //                                       .top >
          //                                   30 //MediaQuery.of(context).viewPadding.top is the statusbar height, with a notch phone it results almost 50, without a notch it shows 24.0.For safety we have checked if its greater than thirty
          //                               ? const EdgeInsets.symmetric(
          //                                   vertical: 36.0, horizontal: 0.0)
          //                               : const EdgeInsets.symmetric(
          //                                   vertical: 14.0, horizontal: 0.0),
          //                           child: SingleChildScrollView(
          //                             child: TypeAheadField(
          //                               suggestionsCallback: (pattern) async {
          //                                 print(
          //                                     "SuggestionCallBack;;>>${pattern}");
          //                                 var suggestions = context
          //                                     .read<TeacherLmsProvider>()
          //                                     .getSearching(
          //                                         pattern, context, fToast);
          //                                 return suggestions;
          //                               },
          //                               loadingBuilder: (context) {
          //                                 print("loadingBuilder:::");
          //                                 return const SizedBox(
          //                                   height: 100,
          //                                   child: Center(
          //                                     child: Column(
          //                                       children: [
          //                                         Text(
          //                                           "Loading..",
          //                                           style: TextStyle(
          //                                               color: Colors.grey),
          //                                         ),
          //                                       ],
          //                                     ),
          //                                   ),
          //                                 );
          //                               },
          //                               itemBuilder: (context, suggestion) {
          //                                 print(
          //                                     "itemBulder>>${suggestion!.name.toString()}");
          //                                 return Column(
          //                                   crossAxisAlignment:
          //                                       CrossAxisAlignment.start,
          //                                   children: [
          //                                     suggestion
          //                                                 .toString()
          //                                                 .isNotEmpty &&
          //                                             suggestion != null
          //                                         ? ListTile(
          //                                             dense: true,
          //                                             title: Row(
          //                                               children: [
          //                                                 Text(
          //                                                   suggestion.name
          //                                                       .toString(),
          //                                                   style: const TextStyle(
          //                                                       color: Colors
          //                                                           .black,
          //                                                       fontSize: 16),
          //                                                 ),
          //                                                 Text(
          //                                                   "(${suggestion.userType.toString()})",
          //                                                   style:
          //                                                       const TextStyle(
          //                                                           fontSize:
          //                                                               14,
          //                                                           color: Colors
          //                                                               .black),
          //                                                 ),
          //                                               ],
          //                                             ),
          //                                             subtitle: Column(
          //                                               crossAxisAlignment:
          //                                                   CrossAxisAlignment
          //                                                       .start,
          //                                               children: [
          //                                                 Text(
          //                                                     "Designation: ${suggestion.designation.toString()}",
          //                                                     style: TextStyle(
          //                                                         color: Theme.of(
          //                                                                 context)
          //                                                             .primaryColor,
          //                                                         fontSize:
          //                                                             12)),
          //                                                 Text(
          //                                                     "UniqueId: ${suggestion.uniqueId.toString()}",
          //                                                     style: TextStyle(
          //                                                         color: Theme.of(
          //                                                                 context)
          //                                                             .primaryColor,
          //                                                         fontSize:
          //                                                             12)),
          //                                               ],
          //                                             ),
          //                                           )
          //                                         : Container(),
          //                                     const SizedBox(height: 10),
          //                                     const MySeparator(
          //                                         color: Colors.grey),
          //                                     const SizedBox(height: 10),
          //                                   ],
          //                                 );
          //                               },
          //                               noItemsFoundBuilder: (context) {
          //                                 print("NoItemFoundBuilderrrr");
          //                                 return const SizedBox(
          //                                   height: 50,
          //                                   child: Center(
          //                                       child: Text("not available",
          //                                           style: TextStyle(
          //                                               color: Colors.grey))),
          //                                 );
          //                               },
          //                               errorBuilder: (context, object) {
          //                                 // log("error::::: $object");
          //                                 return SizedBox(
          //                                   height: 80,
          //                                   child: Center(
          //                                     child: Column(
          //                                       children: [
          //                                         Text(
          //                                           "Loading..",
          //                                           style: TextStyle(
          //                                               color: Colors.grey),
          //                                         ),
          //                                       ],
          //                                     ),
          //                                   ),
          //                                 );
          //                               },
          //                               onSuggestionSelected: (suggestion) {
          //                                 print(
          //                                     "onSuggestionSelectedddd>>${suggestion}");
          //                                 _searchController.text =
          //                                     suggestion!.name.toString();
          //                                 _searchKey =
          //                                     suggestion.uniqueId.toString();
          //                                 user = suggestion.uniqueId.toString();
          //                                 setState(() {});
          //                                 // _onSearchSubmit();
          //                               },
          //                               textFieldConfiguration:
          //                                   TextFieldConfiguration(
          //                                 onTap: () {
          //                                   print("Visti textfieldPressed");
          //                                 },
          //                                 //autofocus: true,
          //                                 controller: _searchController,
          //                                 onSubmitted: (txt) {
          //                                   _searchKey = txt;
          //                                   setState(() {});
          //                                   // _onSearchSubmit();
          //                                 },
          //                                 decoration: InputDecoration(
          //                                   // errorText: provider.title.error,
          //                                   hintText: "Search Event Manager",
          //                                   hintStyle: const TextStyle(
          //                                       fontSize: 16,
          //                                       fontWeight: FontWeight.w400,
          //                                       color: Colors.black),
          //                                   fillColor: ColorConstant.textbg,
          //                                   filled: true,
          //                                   suffixIcon: const Icon(
          //                                     Icons.search,
          //                                     color: Colors.white,
          //                                   ),
          //                                   enabledBorder:
          //                                       const OutlineInputBorder(
          //                                     borderRadius: BorderRadius.all(
          //                                         Radius.circular(10)),
          //                                     borderSide: BorderSide(
          //                                         color: Colors.white),
          //                                   ),
          //                                   focusedBorder:
          //                                       const OutlineInputBorder(
          //                                     borderRadius: BorderRadius.all(
          //                                         Radius.circular(10)),
          //                                     borderSide: BorderSide(
          //                                         color: Colors.white),
          //                                   ),
          //                                 ),
          //                               ),
          //                             ),
          //                           ),
          //                         ),
          //                         const SizedBox(
          //                           height: 15,
          //                         ),
          //                         const Text("Coming From"),
          //                         TextFormField(
          //                           // initialValue: provider.comingFromText,
          //                           decoration: InputDecoration(
          //                             errorText: provider.comingFrom.error,
          //                             fillColor: ColorConstant.textbg,
          //                             filled: true,
          //                             enabledBorder: const OutlineInputBorder(
          //                               borderRadius: BorderRadius.all(
          //                                   Radius.circular(10)),
          //                               borderSide:
          //                                   BorderSide(color: Colors.white),
          //                             ),
          //                             focusedBorder: const OutlineInputBorder(
          //                               borderRadius: BorderRadius.all(
          //                                   Radius.circular(10)),
          //                               borderSide:
          //                                   BorderSide(color: Colors.white),
          //                             ),
          //                           ),
          //                           onChanged: (value) {
          //                             context
          //                                 .read<StudentVisitorsProvider>()
          //                                 .changeComingFrom(value);
          //                           },
          //                         ),
          //                         const SizedBox(
          //                           height: 10,
          //                         ),
          //                         const Text("Representing"),
          //                         TextFormField(
          //                           // initialValue: provider.represtingText,
          //                           decoration: InputDecoration(
          //                             errorText: provider.representing.error,
          //                             fillColor: ColorConstant.textbg,
          //                             filled: true,
          //                             enabledBorder: const OutlineInputBorder(
          //                               borderRadius: BorderRadius.all(
          //                                   Radius.circular(10)),
          //                               borderSide:
          //                                   BorderSide(color: Colors.white),
          //                             ),
          //                             focusedBorder: const OutlineInputBorder(
          //                               borderRadius: BorderRadius.all(
          //                                   Radius.circular(10)),
          //                               borderSide:
          //                                   BorderSide(color: Colors.white),
          //                             ),
          //                           ),
          //                           maxLines: 2,
          //                           onChanged: (value) {
          //                             context
          //                                 .read<StudentVisitorsProvider>()
          //                                 .changeRepresenting(value);
          //                           },
          //                         ),
          //                         const SizedBox(
          //                           height: 10,
          //                         ),
          //                         Row(
          //                           mainAxisAlignment:
          //                               MainAxisAlignment.spaceBetween,
          //                           children: [
          //                             Column(
          //                               mainAxisSize: MainAxisSize.min,
          //                               crossAxisAlignment:
          //                                   CrossAxisAlignment.start,
          //                               children: [
          //                                 const Text("Visit Date"),
          //                                 SizedBox(
          //                                   width: 120,
          //                                   child: TextFormField(
          //                                     readOnly: true,
          //                                     // initialValue:
          //                                     //     provider.dateformate,
          //                                     decoration: InputDecoration(
          //                                         fillColor:
          //                                             ColorConstant.textbg,
          //                                         filled: true,
          //                                         enabledBorder:
          //                                             const OutlineInputBorder(
          //                                           borderRadius:
          //                                               BorderRadius.all(
          //                                                   Radius.circular(
          //                                                       10)),
          //                                           borderSide: BorderSide(
          //                                               color: Colors.white),
          //                                         ),
          //                                         focusedBorder:
          //                                             const OutlineInputBorder(
          //                                           borderRadius:
          //                                               BorderRadius.all(
          //                                                   Radius.circular(
          //                                                       10)),
          //                                           borderSide: BorderSide(
          //                                               color: Colors.white),
          //                                         ),
          //                                         hintText:
          //                                             provider.dateformate !=
          //                                                         null &&
          //                                                     provider
          //                                                         .dateformate
          //                                                         .isNotEmpty
          //                                                 ? provider.dateformate
          //                                                 : "YYYY-MM-DD",
          //                                         hintStyle: TextStyle(
          //                                             fontSize: 16,
          //                                             fontWeight:
          //                                                 FontWeight.w500,
          //                                             color: Theme.of(context)
          //                                                 .primaryColor)),
          //                                     onTap: () {
          //                                       setstate(() {
          //                                         context
          //                                             .read<
          //                                                 StudentVisitorsProvider>()
          //                                             .selectDate(context);
          //                                       });
          //                                     },
          //                                   ),
          //                                 ),
          //                               ],
          //                             ),
          //                             const SizedBox(
          //                               width: 10,
          //                             ),
          //                             Column(
          //                               crossAxisAlignment:
          //                                   CrossAxisAlignment.start,
          //                               mainAxisSize: MainAxisSize.min,
          //                               children: [
          //                                 const Text("Visit Time"),
          //                                 SizedBox(
          //                                   width: 120,
          //                                   child: TextFormField(
          //                                     // initialValue:
          //                                     //     provider.timeformate,
          //                                     decoration: InputDecoration(
          //                                         fillColor:
          //                                             ColorConstant.textbg,
          //                                         filled: true,
          //                                         enabledBorder:
          //                                             const OutlineInputBorder(
          //                                           borderRadius:
          //                                               BorderRadius.all(
          //                                                   Radius.circular(
          //                                                       10)),
          //                                           borderSide: BorderSide(
          //                                               color: Colors.white),
          //                                         ),
          //                                         focusedBorder:
          //                                             const OutlineInputBorder(
          //                                           borderRadius:
          //                                               BorderRadius.all(
          //                                                   Radius.circular(
          //                                                       10)),
          //                                           borderSide: BorderSide(
          //                                               color: Colors.white),
          //                                         ),
          //                                         hintText:
          //                                             provider.timeformate !=
          //                                                         null &&
          //                                                     provider
          //                                                         .timeformate
          //                                                         .isNotEmpty
          //                                                 ? provider.timeformate
          //                                                 : "00:00:00",
          //                                         hintStyle: TextStyle(
          //                                             fontSize: 16,
          //                                             fontWeight:
          //                                                 FontWeight.w500,
          //                                             color: Theme.of(context)
          //                                                 .primaryColor)),
          //                                     readOnly: true,
          //                                     onTap: () {
          //                                       setstate(() {
          //                                         context
          //                                             .read<
          //                                                 StudentVisitorsProvider>()
          //                                             .selectTime(context);
          //                                       });
          //                                       setstate(() {});
          //                                     },
          //                                   ),
          //                                 ),
          //                               ],
          //                             ),
          //                           ],
          //                         ),
          //                         const SizedBox(
          //                           height: 10,
          //                         ),
          //                         const Text("Along With"),
          //                         ..._getAlongWith(),
          //                         /*TextFormField(
          //                           controller: _nameController,
          //
          //                           decoration: InputDecoration(
          //                             fillColor: ColorConstant.textbg,
          //                             filled: true,
          //                             enabledBorder: const OutlineInputBorder(
          //                               borderRadius: BorderRadius.all(
          //                                   Radius.circular(10)),
          //                               borderSide:
          //                                   BorderSide(color: Colors.white),
          //                             ),
          //                             focusedBorder: const OutlineInputBorder(
          //                               borderRadius: BorderRadius.all(
          //                                   Radius.circular(10)),
          //                               borderSide:
          //                                   BorderSide(color: Colors.white),
          //                             ),
          //                           ),
          //                           // onChanged: (v) => CreateVisitState.alongWithList[widget.index] =
          //                           // {"name": v},
          //                         ),*/
          //                         const SizedBox(
          //                           height: 20,
          //                         ),
          //                         Padding(
          //                           padding: const EdgeInsets.symmetric(
          //                               horizontal: 20),
          //                           child: InkWell(
          //                             onTap: () {
          //                               String alongWithListString =
          //                                   jsonEncode(alongWithList);
          //                               log("alongg $alongWithListString");
          //                               if (provider.isValid &&
          //                                   alongWithListString.isNotEmpty &&
          //                                   provider.dateformate.isNotEmpty &&
          //                                   provider.timeformate.isNotEmpty) {
          //                                 context
          //                                     .read<StudentVisitorsProvider>()
          //                                     .createStudentVisitor(
          //                                         user.toString(),
          //                                         provider.comingFrom.value!
          //                                             .trim(),
          //                                         provider.representing.value!
          //                                             .trim(),
          //                                         alongWithListString,
          //                                         "${provider.dateformate} ${provider.timeformate}",
          //                                         fToast,
          //                                         context);
          //                                 setstate(() {});
          //                               }
          //                             },
          //                             child: Container(
          //                               height: 50,
          //                               decoration: BoxDecoration(
          //                                 borderRadius:
          //                                     BorderRadius.circular(25),
          //                                 color: provider.isValid &&
          //                                         provider
          //                                             .dateformate.isNotEmpty &&
          //                                         provider
          //                                             .timeformate.isNotEmpty
          //                                     ? ColorConstant.btnColor
          //                                     : ColorConstant.btnColor
          //                                         .withOpacity(0.5),
          //                               ),
          //                               child: const Center(
          //                                   child: Text(
          //                                 "Create",
          //                                 style: TextStyle(
          //                                     fontSize: 18,
          //                                     fontWeight: FontWeight.w500,
          //                                     color: Colors.black),
          //                               )),
          //                             ),
          //                           ),
          //                         ),
          //                       ],
          //                     ),
          //                   ),
          //                 ],
          //               ),
          //             ),
          //           );
          //         },
          //       ),
          //     );
          //   },
          // );
        },
        backgroundColor: const Color(0xff0086C8),
        child: const Icon(
          Icons.add,
        ),
      ),
    );
  }

  Future<void> _showVisitDetail(
      BuildContext context, VisitorsList visitor) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return Dialog(
          backgroundColor: Colors.transparent,
          insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          child: Container(
            height: MediaQuery.of(context).size.height * 1 / 1.4,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(20),
              color: Colors.white,
            ),
            child: Column(
              // mainAxisSize: MainAxisSize.max,
              crossAxisAlignment: CrossAxisAlignment.start,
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
                        'Visit Details',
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
                  padding: const EdgeInsets.fromLTRB(15, 20, 15, 15),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Visitor No. :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.visitor_number.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Name :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.name.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Email :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.email.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Phone :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.phone.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Coming From :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.coming_from.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Meeting :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.meet_to!.name.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Representing :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Flexible(
                            child: Text(
                              visitor.representing.toString(),
                              style: const TextStyle(
                                  fontWeight: FontWeight.w400,
                                  fontSize: 16,
                                  color: Colors.black),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Along With :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.along_with_name!.isNotEmpty ? visitor.along_with_name![0].name.toString() : " ",
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Visit Time :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.visit_time.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text(
                            "Status :",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                          Text(
                            visitor.status.toString(),
                            style: const TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 16,
                                color: Colors.black),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                // Add the content of the dialog box here
                // ...
              ],
            ),
          ),
        );
      },
    );
  }

  List<Widget> _getAlongWith() {
    List<Widget> alongWithTextFieldsList = [];
    for (int i = 0; i < alongWithList.length; i++) {
      alongWithTextFieldsList.add(Padding(
        padding: const EdgeInsets.symmetric(vertical: 16.0),
        child: Row(
          children: [
            Expanded(child: AlongWithTextFields(i)),
            const SizedBox(
              width: 16,
            ),
            // we need add button at last friends row only
            _addRemoveButton(i == alongWithList.length - 1, i),
          ],
        ),
      ));
    }
    return alongWithTextFieldsList;
  }

  Widget _addRemoveButton(bool add, int index) {
    return InkWell(
      onTap: () {
        if (add) {
          // add new text-fields at the top of all friends textfields
          alongWithList.insert(0, null);
          setState(() {});
        } else
          alongWithList.removeAt(index);
        setState(() {});
      },
      child: Container(
        width: 30,
        height: 30,
        decoration: BoxDecoration(
          color: (add) ? Colors.green : Colors.red,
          borderRadius: BorderRadius.circular(20),
        ),
        child: Icon(
          (add) ? Icons.add : Icons.remove,
          color: Colors.white,
        ),
      ),
    );
  }

  Future<void> createVisit(BuildContext context) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return const CreateVisit();
      },
    );
  }
}
