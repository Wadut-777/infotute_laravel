import 'dart:developer';
import 'dart:math';

import 'package:flutter/material.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/model/studentHome.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkAttendanceResponse.dart';
import 'package:infotute_app/models/searching/SearchingResponse.dart';

import '../../../../constant/route/customRoute.dart';

class SearchingDetailsScreen extends StatefulWidget {
  SearchingDetailsScreen({Key? key, required this.users}) : super(key: key);
  UserList users;

  @override
  State<SearchingDetailsScreen> createState() => _SearchingDetailsScreenState();
}

class _SearchingDetailsScreenState extends State<SearchingDetailsScreen> {
  @override
  void initState() {
    // TODO: implement initState
    super.initState();
    print("SearchingDetailsScreen....");
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;

    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,

        /*actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => NotificationScreen(
                        isShow: true,
                      )));
            },
            icon: const Icon(
              Icons.notifications_none_outlined,
              color: Colors.white,
              size: 30,
            ),
          ),
          const SizedBox(
            width: 10,
          ),
        ],*/
      ),
      body: Column(
        children: [
          Stack(
            children: [
              Container(
                color: Theme.of(context).primaryColor,
                // padding: const EdgeInsets.symmetric(vertical: 10),
                child: Image.asset(
                  ImageConstant.studentBg,
                  fit: BoxFit.cover,
                  height: 220,
                  width: double.infinity,
                ),
              ),
              Positioned(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 10, 15, 10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        widget.users.name.toString(),
                        style: const TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.w500,
                            color: Colors.white),
                      ),
                      Text(
                        widget.users.designation.toString(),
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: Colors.white),
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Card(
                        elevation: 5,
                        shadowColor: Colors.black54,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        ),
                        color: Colors
                            .blue.shade400, //Theme.of(context).primaryColor,
                        child: Padding(
                          padding: const EdgeInsets.symmetric(
                              vertical: 15, horizontal: 20),
                          child: Row(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              Container(
                                height: 80,
                                width: 80,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(40),
                                  // color: Colors.grey,
                                  border:
                                      Border.all(color: Colors.white, width: 2),
                                  image: DecorationImage(
                                      image: AssetImage(
                                          ImageConstant.student.toString()),
                                      fit: BoxFit.cover),
                                ),
                              ),
                              const SizedBox(
                                width: 10,
                              ),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Row(
                                      children: [
                                        Row(
                                          children: [
                                            Image.asset(
                                              ImageConstant.phone,
                                              fit: BoxFit.cover,
                                              height: 20,
                                            ),
                                            const SizedBox(
                                              width: 8,
                                            ),
                                            Text(
                                              widget.users.userPhone.toString(),
                                              style: const TextStyle(
                                                  fontSize: 10,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          width: 12,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "UID :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 8,
                                            ),
                                            Text(
                                              widget.users.uniqueId.toString(),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 12,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),
                                    const SizedBox(
                                      height: 10,
                                    ),
                                    Row(
                                      children: [
                                        Image.asset(
                                          ImageConstant.mail,
                                          fit: BoxFit.cover,
                                          height: 20,
                                        ),
                                        const SizedBox(
                                          width: 8,
                                        ),
                                        Expanded(
                                            child: Text(
                                          widget.users.userEmail.toString(),
                                          style: const TextStyle(
                                              fontSize: 12,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.white),
                                        )),
                                      ],
                                    ),
                                    const SizedBox(
                                      height: 10,
                                    ),
                                    /* Row(
                                      children: [
                                        Row(
                                          children: [
                                            const Text(
                                              "Class :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 10,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 5,
                                            ),
                                            Text(
                                              widget.users.searchClass
                                                  .toString(),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 10,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          width: 12,
                                        ),
                                        Row(
                                          children: [
                                            const Text(
                                              "Section :",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 10,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              width: 5,
                                            ),
                                            Text(
                                              widget.users.section.toString(),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 10,
                                                  color: Colors.white),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ),*/
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
          Expanded(
            child: GridView.builder(
              padding: const EdgeInsets.symmetric(vertical: 20, horizontal: 10),
              shrinkWrap: true,
              // physics: NeverScrollableScrollPhysics(),
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  childAspectRatio: 1 / 5,
                  crossAxisSpacing: 20,
                  mainAxisSpacing: 20,
                  mainAxisExtent: 200),
              itemCount: searchStudentModelList.length,
              itemBuilder: (context, index) {
                return InkWell(
                  onTap: () {
                    // Navigator.push(context, CustomRoute(builder: (context) => gridScreen[index]));
                  },
                  child: Container(
                    decoration: BoxDecoration(
                      color: getRandomColor(),
                      borderRadius: BorderRadius.circular(25),
                    ),
                    child: Padding(
                      padding: const EdgeInsets.all(4.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.center,
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Image.asset(
                            searchStudentModelList[index].image,
                            fit: BoxFit.cover,
                            height: 100,
                          ),
                          const SizedBox(
                            height: 5,
                          ),
                          Text(
                            searchStudentModelList[index].name,
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w400,
                                color: Colors.black),
                            textAlign: TextAlign.center,
                          )
                        ],
                      ),
                    ),
                  ),
                );
              },
            ),
          ),
        ],
      ),
    );
  }

  final List<Color> _alreadyUsedColors = [
    const Color(0xffD4E5EC),
    const Color(0xffF7E0D4),
    const Color(0xffD7F4F9),
    const Color(0xffF9E2D6),
  ];

  Color getRandomColor() {
    Random random = Random();
    int randomIndex = random.nextInt(_alreadyUsedColors.length);
    return _alreadyUsedColors[randomIndex];
  }
}
