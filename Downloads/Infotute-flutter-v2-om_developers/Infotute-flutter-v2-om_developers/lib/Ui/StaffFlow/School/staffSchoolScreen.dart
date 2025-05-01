// ignore_for_file: prefer_const_constructors

import 'dart:convert';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/OrganizationSettingResponse.dart';
import 'package:infotute_app/provider/organizationSettingProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../constant/service_constant.dart';

class StaffSchoolScreen extends StatefulWidget {
  const StaffSchoolScreen({Key? key}) : super(key: key);

  @override
  State<StaffSchoolScreen> createState() => _StaffSchoolScreenState();
}

class _StaffSchoolScreenState extends State<StaffSchoolScreen> {
  late FToast fToast;
  OrganizationSettingResponse? response;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchOrganizationSetting();
    super.initState();
  }

  void fetchOrganizationSetting() async {
    /*await context
        .read<OrganizationSettingProvider>()
        .getOrganizationSetting(fToast, context);*/

    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    response = OrganizationSettingResponse.fromJson(jsonDecode(sharedPreferences.getString(ServiceConstant.organizationSettings)!));
    setState(() {

    });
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
                const Padding(
                  padding: EdgeInsets.only(left: 20),
                  child: Text(
                    "School",
                    style: TextStyle(
                        color: Colors.white,
                        fontWeight: FontWeight.w600,
                        fontSize: 22),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(
            height: 10,
          ),

          response != null ? Expanded(
            child: SingleChildScrollView(
              child: Padding(
                padding: const EdgeInsets.symmetric(
                    vertical: 8.0, horizontal: 30),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Center(
                        child: Image.network(
                          response!.inst_app_logo.toString(),
                          fit: BoxFit.cover,
                          height: 150,
                        )),
                    Center(
                        child: Text(
                          response!.inst_name.toString(),
                          style:
                          TextStyle(fontSize: 18, color: Colors.grey),
                        )),
                    SizedBox(
                      height: 30,
                    ),
                    Text(
                      "Institute Short Code",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_short_code.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Address",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_address.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Pincode",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_postcode.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Country",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_country.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Email",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_email.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Phone Country Code",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_phone_country_code.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Phone",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_phone.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                    SizedBox(
                      height: 15,
                    ),
                    Text(
                      "Institute Description",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    Text(
                      response!.inst_description.toString(),
                      style: TextStyle(
                          fontSize: 16, color: Colors.black54),
                    ),
                  ],
                ),
              ),
            ),
          ) : CustomLoader()
        ],
      ),
    );
  }
}
