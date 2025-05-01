import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/staff/activeUser/ActiveUserResponse.dart';
import 'package:infotute_app/provider/staff/staffProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class ActiveUserScreen extends StatefulWidget {
  const ActiveUserScreen({Key? key}) : super(key: key);

  @override
  State<ActiveUserScreen> createState() => _ActiveUserScreenState();
}

class _ActiveUserScreenState extends State<ActiveUserScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchActiveUser();
    super.initState();
  }

  void fetchActiveUser() async {
    ActiveUserResponse? response =
        await context.read<StaffProvider>().getActiveUser(fToast, context);
    setState(() {});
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
                const Padding(
                  padding: EdgeInsets.only(left: 15),
                  child: Text(
                    "Active User",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w500,
                        fontSize: 20),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),
          Consumer<StaffProvider>(
            builder: (BuildContext context, value, Widget? child) {
              final activeUser = value.activeUserResponse;

              return activeUser != null && activeUser.toString().isNotEmpty
                  ? activeUser.onlineStatusUserDetails != null &&
                          activeUser.onlineStatusUserDetails!.isNotEmpty
                      ? Expanded(
                        child: ListView.separated(
                            itemCount: activeUser.onlineStatusUserDetails!.length,
                            shrinkWrap: true,
                            padding: const EdgeInsets.symmetric(horizontal: 10),
                            itemBuilder: (context, index) {
                              final activeUserData =
                                  activeUser.onlineStatusUserDetails![index];
                              DateFormat parser = DateFormat("yyyy-MM-dd'T'HH:mm:ss");
                              DateTime date = parser.parse(activeUserData.updatedAt!);
                              Duration difference = DateTime.now().difference(date);
                              return Card(
                                color: ColorConstant.cardbg,
                                shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(25)),
                                child: Padding(
                                  padding:
                                      const EdgeInsets.fromLTRB(10, 10, 8, 8),
                                  child: Column(
                                    children: [
                                      const Row(
                                        mainAxisAlignment: MainAxisAlignment.end,
                                        children: [
                                          Icon(
                                            Icons.circle,
                                            color: Colors.green,
                                            size: 10,
                                          ),
                                        ],
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.start,
                                        children: [
                                          Container(
                                            height: 60,
                                            width: 60,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(30),
                                              border: Border.all(
                                                  color: Colors.white, width: 1),
                                            ),
                                            child: ClipRRect(
                                              borderRadius:
                                                  BorderRadius.circular(30),
                                              child: activeUserData.image !=
                                                          null &&
                                                      activeUserData.image
                                                          .toString()
                                                          .isNotEmpty
                                                  ? Image.network(
                                                      activeUserData.image
                                                          .toString(),
                                                      fit: BoxFit.cover,
                                                      errorBuilder:
                                                          (BuildContext context,
                                                              Object exception,
                                                              StackTrace?
                                                                  stackTrace) {
                                                        return Image.asset(
                                                          ImageConstant
                                                              .student_photo,
                                                          // Replace with your actual asset image path
                                                          fit: BoxFit.cover,
                                                        );
                                                      },
                                                    )
                                                  : Image.asset(
                                                      ImageConstant.student_photo,
                                                      // Replace with your actual asset image path
                                                      fit: BoxFit.cover,
                                                    ),
                                            ),
                                          ),
                                          const SizedBox(
                                            width: 10,
                                          ),
                                          Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Text(
                                                activeUserData.name.toString(),
                                                style: const TextStyle(
                                                    fontSize: 18,
                                                    fontWeight: FontWeight.w600,
                                                    color: Colors.black),
                                              ),
                                              Text(
                                                "UserId:  ${activeUserData.uniqueId.toString()}",
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    color: Colors.black54),
                                              ),
                                              Text(
                                                "Designation:  ${activeUserData.userType.toString()}",
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    color: Colors.black54),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                      Row(
                                        mainAxisAlignment: MainAxisAlignment.end,
                                        children: [
                                          Image.asset(ImageConstant
                                              .activeUser_smartphone,
                                            height: 20,
                                          ),
                                          Text("${difference.inMinutes} minutes ago"),
                                          // Text("1 minute ago"),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            },
                            separatorBuilder: (BuildContext context, int index) {
                              return const SizedBox(
                                height: 15,
                              );
                            },
                          ),
                      )
                      : const Center(
                          child: Text("No Active User"),
                        )
                  : CustomLoader();
            },
          ),
        ],
      ),
    );
  }
}
