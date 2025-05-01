// ignore_for_file: prefer_const_constructors

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/SettingsProvider.dart';
import 'package:infotute_app/provider/logoutProvider.dart';
import 'package:provider/provider.dart';

class LoggedInDeviceScreen extends StatefulWidget {
  const LoggedInDeviceScreen({Key? key}) : super(key: key);

  @override
  State<LoggedInDeviceScreen> createState() => _LoggedInDeviceScreenState();
}

class _LoggedInDeviceScreenState extends State<LoggedInDeviceScreen> {
  late FToast fToast;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        title: const Text(
          "All Logged In Devices",
          style: TextStyle(
              fontWeight: FontWeight.w700, fontSize: 22, color: Colors.white),
        ),
        centerTitle: false,
      ),
      body: FutureBuilder(
          future: context
              .read<SettingsProvider>()
              .getLoggedInDevices(fToast, context),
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
              final deviceData = snapshot.data!.login_devices;
              return ListView.separated(
                  padding: const EdgeInsets.symmetric(vertical: 10),
                  itemBuilder: (context, index) {
                    log("LoggedInDeviceScreen ${deviceData[index].device_detail}");

                    return Container(
                      decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(15),
                        color: Colors.white,
                      ),
                      padding: const EdgeInsets.symmetric(
                          horizontal: 35, vertical: 15),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            deviceData[index].device_detail.toString(),
                            style: const TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.w500,
                                color: Colors.black),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              Expanded(
                                flex: 3,
                                child: Text(
                                  "LogIn At: ${FormatedDate.getFullDate(deviceData[index].login_at.toString())}",
                                  style: TextStyle(
                                      fontWeight: FontWeight.w400,
                                      fontSize: 16,
                                      color: Theme.of(context).primaryColor),
                                ),
                              ),

                              /* if (deviceData[index].current_device.toString() ==
                                  "False")*/
                              Column(
                                children: [
                                  (deviceData[index]
                                              .current_device
                                              .toString() ==
                                          "True")
                                      ? Text(
                                          "Current Device",
                                          style: TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 16,
                                              color: Colors.greenAccent),
                                        )
                                      : Container(),
                                  SizedBox(height: 20),
                                  ElevatedButton(
                                    onPressed: () {
                                      context
                                          .read<LogoutProvider>()
                                          .logout(fToast, context);
                                    },
                                    style: ElevatedButton.styleFrom(
                                        backgroundColor:
                                            Theme.of(context).primaryColor,
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(40),
                                        ),
                                        minimumSize: const Size(80, 50)),
                                    child: const Text(
                                      "Logout",
                                      style: TextStyle(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.white),
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ],
                      ),
                    );
                  },
                  separatorBuilder: (context, item) {
                    return const SizedBox(
                      height: 15,
                    );
                  },
                  itemCount: deviceData!.length);
            }
          }),
    );
  }
}
