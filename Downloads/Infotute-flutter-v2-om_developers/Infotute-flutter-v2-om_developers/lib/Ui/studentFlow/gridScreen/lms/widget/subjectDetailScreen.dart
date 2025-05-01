import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/assignmentScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/discussionScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/flipClassScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/homewrokScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/quizScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/workshopScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/ratingBar/starDisplay.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/studentLms.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/student/StudentLms/StudentLmsSubjectResponse.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:badges/badges.dart' as badge;
import '../../../../../constant/service_constant.dart';
import '../../../../../models/ParentResponse.dart';

class SubjectDetailScreen extends StatefulWidget {
  SubjectDetailScreen({required this.subjects, required this.students});

  Subjects subjects;
  Students students;

  @override
  State<SubjectDetailScreen> createState() => _SubjectDetailScreenState();
}

class _SubjectDetailScreenState extends State<SubjectDetailScreen> {
  int selectedIndex = -1;
  String status = '';
  ParentResponse? parentResponse;

  @override
  void initState() {
    selectedIndex = 1;
    status = 'flipClass';
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          // _updateGridScreen();
        });
      }
    });
    super.initState();
    // Initialize the isSelectedList with false for each item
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
      height: double.infinity,
      width: double.infinity,
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.backGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        resizeToAvoidBottomInset: false,
        backgroundColor: Colors.transparent,
        appBar: AppBar(
          // backgroundColor: const Color(0xff0E7DC0),
          flexibleSpace: Image.asset(
            ImageConstant.studentBg,
            fit: BoxFit.fill,
          ), //Theme.of(context).primaryColor,
          elevation: 0,
          // iconTheme: const IconThemeData(color: Color(0xff023751)),
          actions: [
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
            const SizedBox(
              width: 10,
            ),
          ],
        ),
        body: NestedScrollView(
          headerSliverBuilder: (BuildContext context, bool innerBoxIsScrolled) {
            return <Widget>[
              SliverAppBar(
                expandedHeight: 180.0,
                floating: false,
                automaticallyImplyLeading: false,
                pinned: false,
                flexibleSpace: FlexibleSpaceBar(
                  centerTitle: true,
                  /*title: Text("Collapsing Toolbar",
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 16.0,
                      )),*/
                  background: Stack(
                    clipBehavior: Clip.none,
                    children: [
                      Image.asset(
                        ImageConstant.studentBg,
                        fit: BoxFit.cover,
                        height: 1800,
                        width: double.infinity,
                      ),
                      Positioned(
                        child: Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 15),
                          child: Row(
                            // mainAxisSize: MainAxisSize.min,
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Expanded(
                                flex: 3,
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      widget.subjects.name.toString(),
                                      style: const TextStyle(
                                          fontSize: 20,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.white),
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),
                                    Row(
                                      children: [
                                        Text(
                                          "Teacher :",
                                          style: TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: ColorConstant.btnColor),
                                        ),
                                        Text(
                                          widget.subjects.teacher.toString(),
                                          style: const TextStyle(
                                              fontSize: 12,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black),
                                          maxLines: 2,
                                        ),
                                      ],
                                    ),
                                    const SizedBox(
                                      height: 15,
                                    ),
                                    Row(
                                      children: [
                                        const Text(
                                          "Class:",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w500,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(
                                          width: 0,
                                        ),
                                        Text(
                                          widget.students.class_details!.name
                                              .toString(),
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w500,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(
                                          width: 3,
                                        ),
                                        const Text(
                                          "Section:",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w500,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                        const SizedBox(
                                          width: 0,
                                        ),
                                        Text(
                                          widget.students.section_details!.name
                                              .toString(),
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w500,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                      ],
                                    ),
                                    const SizedBox(
                                      height: 30,
                                    ),
                                    const Row(
                                      children: [
                                        Text(
                                          "0 Badges",
                                          style: TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.white),
                                        ),
                                        SizedBox(
                                          width: 10,
                                        ),
                                        Text(
                                          "0 Certificates",
                                          style: TextStyle(
                                              fontSize: 16,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.white),
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                              ),
                              // SizedBox(width: 5,),
                              Column(
                                mainAxisAlignment: MainAxisAlignment.start,
                                children: [
                                  Container(
                                    height: 90,
                                    width: 90,
                                    decoration: BoxDecoration(
                                      borderRadius: BorderRadius.circular(50),
                                      color: Colors.grey,
                                      image: DecorationImage(
                                          image: NetworkImage(widget
                                              .subjects.subject_image
                                              .toString()),
                                          fit: BoxFit.cover),
                                    ),
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                  const StarDisplay(
                                    value: 2,
                                  ),
                                  const SizedBox(
                                    height: 10,
                                  ),
                                  const Row(
                                    children: [
                                      Icon(
                                        Icons.circle,
                                        size: 15,
                                        color: Colors.green,
                                      ),
                                      SizedBox(
                                        width: 8,
                                      ),
                                      Text(
                                        'Live Now',
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 18,
                                            color: Colors.white),
                                      ),
                                    ],
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              SliverPersistentHeader(
                delegate: _SliverHeaderDelegate(
                  minHeight: 130,
                  maxHeight: 130,
                  child: Container(
                    height: 130,
                    width: double.infinity,
                    color: const Color(0xffD5F1F7),
                    padding: const EdgeInsets.symmetric(
                        horizontal: 20, vertical: 25),
                    child: Center(
                      child: ListView.separated(
                        // physics: NeverScrollableScrollPhysics(),
                        shrinkWrap: true,
                        scrollDirection: Axis.horizontal,
                        itemCount: studentLmsList.length,
                        itemBuilder: (context, index) {
                          return InkWell(
                            onTap: () {
                              setState(() {
                                selectedIndex = index;
                                status = studentLmsList[index].status;
                              });
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  studentLmsList[index].image.toString(),
                                  fit: BoxFit.cover,
                                  height: 50,
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                Text(
                                  studentLmsList[index].name,
                                  style: TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 16,
                                      color: selectedIndex == index
                                          ? Theme.of(context).primaryColor
                                          : Colors.grey),
                                ),
                              ],
                            ),
                          );
                        },
                        separatorBuilder: (BuildContext context, int index) {
                          return const SizedBox(
                            width: 20,
                          );
                        },
                      ),
                    ),
                  ),
                ),
                pinned: true,
              ),
            ];
          },
          body: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 10),
            child: getData(status),
          ),
        ),
      ),
    );
  }

  Widget getData(String status) {
    if (status == 'discussion') {
      return DiscussionScreen(
        uniq_id: widget.students.unique_id.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'flipClass') {
      return FlipClassScreen(
        uniq_id: widget.students.unique_id.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'assignment') {
      return AssignmentScreen(
        uniq_id: widget.students.unique_id.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'hw') {
      return HomeworkScreen(
        uniq_id: widget.students.unique_id.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'quiz') {
      return QuizScreen(
        uniq_id: widget.students.unique_id.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'workshop') {
      return WorkshopScreen(
        uniq_id: widget.students.unique_id.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else {
      return Container();
    }
  }
}

class _SliverHeaderDelegate extends SliverPersistentHeaderDelegate {
  final double minHeight;
  final double maxHeight;
  final Widget child;

  _SliverHeaderDelegate({
    required this.minHeight,
    required this.maxHeight,
    required this.child,
  });

  @override
  double get minExtent => minHeight;

  @override
  double get maxExtent => maxHeight;

  @override
  Widget build(
      BuildContext context, double shrinkOffset, bool overlapsContent) {
    return SizedBox.expand(child: child);
  }

  @override
  bool shouldRebuild(_SliverHeaderDelegate oldDelegate) {
    return maxHeight != oldDelegate.maxHeight ||
        minHeight != oldDelegate.minHeight ||
        child != oldDelegate.child;
  }
}

/* Column(
          children: [
            Stack(
              children: [
                Container(
                  color: Theme.of(context).primaryColor,
                  // padding: const EdgeInsets.symmetric(vertical: 10),
                  child: Image.asset(
                    ImageConstant.studentBg,
                    fit: BoxFit.cover,
                    height: 180,
                    width: double.infinity,
                  ),
                ),
                Positioned(
                  child: Padding(
                    padding: const EdgeInsets.fromLTRB(15, 10, 10, 10),
                    child: Row(
                      // mainAxisSize: MainAxisSize.min,
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Flexible(
                          flex: 3,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                widget.subjects.name.toString(),
                                style: const TextStyle(
                                    fontSize: 20,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                              Row(
                                children: [
                                  Text(
                                    "Teacher :",
                                    style: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: ColorConstant.btnColor),
                                  ),
                                  Text(
                                    widget.subjects.teacher.toString(),
                                    style: const TextStyle(
                                        fontSize: 12,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.black),
                                    maxLines: 2,
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                              Row(
                                children: [
                                  const Text(
                                    "Class:",
                                    style: TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 14,
                                        color: Colors.white),
                                  ),
                                  const SizedBox(
                                    width: 0,
                                  ),
                                  Text(
                                    widget.students.class_details!.name.toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 14,
                                        color: Colors.white),
                                  ),
                                  const SizedBox(
                                    width: 8,
                                  ),
                                  const Text(
                                    "Section:",
                                    style: TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 14,
                                        color: Colors.white),
                                  ),
                                  const SizedBox(
                                    width: 0,
                                  ),
                                  Text(
                                    widget.students.section_details!.name
                                        .toString(),
                                    style: const TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 14,
                                        color: Colors.white),
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 30,
                              ),
                              const Row(
                                children: [
                                  Text(
                                    "0 Badges",
                                    style: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.white),
                                  ),
                                  SizedBox(
                                    width: 10,
                                  ),
                                  Text(
                                    "0 Certificates",
                                    style: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.white),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                        // SizedBox(width: 5,),
                        Column(
                          mainAxisAlignment: MainAxisAlignment.start,
                          children: [
                            Container(
                              height:90,
                              width: 90,
                              decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(50),
                                  color: Colors.grey,
                              image: DecorationImage(image: NetworkImage(widget.subjects.subject_image.toString()),fit: BoxFit.cover),
                              ),
                            ),
                            const SizedBox(height: 10,),
                            const StarDisplay(value: 2,),
                            const SizedBox(height: 10,),
                            const Row(
                              children: [
                                Icon(Icons.circle,size: 15,color: Colors.green,),
                                SizedBox(width: 8,),
                                Text('Live Now',style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.white),),
                              ],
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
            Expanded(
              child: Padding(
                padding: const EdgeInsets.all(10),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Container(
                      height: 130,
                      width: double.infinity,
                      color: const Color(0xffD5F1F7),
                      padding: const EdgeInsets.symmetric(horizontal: 20,vertical: 25),
                      child: Center(
                        child: ListView.separated(
                          // physics: NeverScrollableScrollPhysics(),
                          shrinkWrap: true,
                            scrollDirection: Axis.horizontal,
                            itemCount: studentLmsList.length,
                            itemBuilder: (context,index){
                            return InkWell(
                              onTap: (){
                                setState(() {
                                  selectedIndex = index;
                                  status = studentLmsList[index].status;
                                });

                              },
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Image.asset(studentLmsList[index].image.toString(),fit: BoxFit.cover,height: 50,),
                                  const SizedBox(height: 5,),
                                  Text(studentLmsList[index].name,style: TextStyle(fontWeight: FontWeight.w500,fontSize: 16,color: selectedIndex == index ? Theme.of(context).primaryColor: Colors.grey),),
                                ],
                              ),
                            );

                            }, separatorBuilder: (BuildContext context, int index) {
                            return const SizedBox(width: 20,);
                        },
                        ),
                      ),
                    ),
                    const SizedBox(height: 15,),
                    //this place to open listView to onclick screen to status wise like studentLmsList[index].status =='flip' that was second index screen that screen open in this place
                    getData(status),
                  ],
                ),
              ),
            ),
          ],
        ),*/
