// ignore_for_file: prefer_const_constructors

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/studentDashboard.dart';

import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/OrganizationSettingResponse.dart';
import 'package:infotute_app/provider/organizationSettingProvider.dart';
import 'package:infotute_app/provider/teacher/teacherProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../models/MultiUserResponse.dart';
import '../parent/parentDashboard.dart';
import '../teachers flow/dashboard.dart';

class LoginAsScreen extends StatefulWidget {
  const LoginAsScreen({Key? key}) : super(key: key);

  @override
  State<LoginAsScreen> createState() => _LoginAsScreenState();
}

class _LoginAsScreenState extends State<LoginAsScreen> {
  FToast fToast = FToast();
  bool teacher = false;
  bool student = false;
  String? logo;
  int selectedIndex = -1;
  OrganizationSettingResponse? organizationSettingResponse;
  List<MultiUserResponse>? multiUserResponse;

  @override
  void initState() {
    getLogo();
    fToast = FToast();
    fToast.init(context);
    getDataFromApi();
    // context.read<TeacherProvider>().getTeacherInfo(fToast, context);
    super.initState();
  }

  void getLogo() async {
    SharedPreferences pref = await SharedPreferences.getInstance();
    String? getLogo = pref.getString(ServiceConstant.getLogo);
    if (getLogo != null && getLogo.isNotEmpty) {
      setState(() {
        logo = getLogo;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final bottomBarHeight = MediaQuery.of(context).padding.bottom;
    // final provider = context.watch<TeacherProvider>();

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Theme.of(context).primaryColor,
        automaticallyImplyLeading: false,
        centerTitle: false,
        title: const Text(
          "Login As",
          style: TextStyle(
              fontWeight: FontWeight.w600, fontSize: 22, color: Colors.white),
        ),
        elevation: 0,
      ),
      body: Padding(
        padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 10),
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              multiUserResponse != null ? Column(
                children: [
                  Container(
                    height: 150,
                    width: 150,
                    decoration: BoxDecoration(
                      image: organizationSettingResponse!.inst_app_logo != null &&
                          organizationSettingResponse!.inst_app_logo
                              .toString()
                              .isNotEmpty
                          ? DecorationImage(
                          image: NetworkImage(
                            organizationSettingResponse!.inst_app_logo.toString(),
                          ),
                          fit: BoxFit.cover)
                          : DecorationImage(
                          image: AssetImage(ImageConstant.logo)),
                    ),
                  ),
                  const SizedBox(
                    height: 20,
                  ),
                  Text(
                    organizationSettingResponse!.inst_name != null &&
                        organizationSettingResponse!.inst_name
                            .toString()
                            .isNotEmpty ? organizationSettingResponse!.inst_name! : "Infotute EMS",
                    style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.w500,
                        color: Colors.black),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(
                    height: 40,
                  ),
                  SizedBox(
                    height: 190,
                    child: ListView.builder(
                        shrinkWrap: true,
                        reverse: true,
                        scrollDirection: Axis.horizontal,
                        physics: const NeverScrollableScrollPhysics(),
                        padding: EdgeInsets.zero,
                        itemCount: 2,
                        itemBuilder: (context, index) {
                          return Row(
                            mainAxisAlignment:
                            MainAxisAlignment.spaceBetween,
                            children: [
                              InkWell(
                                onTap: () {
                                  setState(() {
                                    selectedIndex = index;
                                  });
                                },
                                child: Card(
                                  elevation: 3,
                                  shape: RoundedRectangleBorder(
                                      borderRadius:
                                      BorderRadius.circular(20)),
                                  shadowColor: Colors.black87,
                                  color: selectedIndex == index
                                      ? Theme.of(context).primaryColor
                                      : Colors.white,
                                  child: Padding(
                                    padding: const EdgeInsets.all(15),
                                    child: Column(
                                      children: [
                                        Container(
                                          height: 120,
                                          width: 120,
                                          decoration: BoxDecoration(
                                            color: Colors.grey,
                                            image: DecorationImage(
                                                image: NetworkImage(
                                                    multiUserResponse![index]
                                                        .image
                                                        .toString()),
                                                fit: BoxFit.cover),
                                          ),
                                        ),
                                        Text(
                                          multiUserResponse![index]
                                              .user_type
                                              .toString()
                                              .replaceFirst(
                                              multiUserResponse![index]
                                                  .user_type
                                                  .toString()[0],
                                              multiUserResponse![index]
                                                  .user_type
                                                  .toString()[0]
                                                  .toUpperCase()),
                                          style: const TextStyle(
                                              fontWeight:
                                              FontWeight.w400,
                                              fontSize: 18),
                                        )
                                      ],
                                    ),
                                  ),
                                ),
                              ),
                              const SizedBox(
                                width: 20,
                              ),
                            ],
                          );
                        }),
                  ),
                  const SizedBox(
                    height: 8,
                  ),
                  Text(
                    multiUserResponse![1].groupName.toString(),
                    style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w500,
                        color: Colors.black),
                  ),
                  const SizedBox(
                    height: 20,
                  ),
                  InkWell(
                    onTap: () async {
                      SharedPreferences sharedPreferences =
                          await SharedPreferences.getInstance();
                      if (selectedIndex != -1) {
                        sharedPreferences.setString(ServiceConstant.refreshToken, multiUserResponse![selectedIndex].refresh_token!);
                        sharedPreferences.setString(ServiceConstant.token, multiUserResponse![selectedIndex].access_token!);
                        sharedPreferences.setString(ServiceConstant.userType, multiUserResponse![selectedIndex].user_type!);
                        if (multiUserResponse![selectedIndex]
                            .user_type
                            .toString() ==
                            'teacher') {
                          Navigator.pushReplacement(
                            context,
                            CustomRoute(
                                builder: (context) =>
                                    TeacherDashboard()),
                          );
                        } else if (multiUserResponse![selectedIndex]
                            .user_type
                            .toString() ==
                            'student') {
                          Navigator.pushReplacement(
                            context,
                            CustomRoute(
                                builder: (context) =>
                                    StudentDashboard(
                                      accessToken:
                                      multiUserResponse![selectedIndex]
                                          .access_token
                                          .toString(),
                                    )
                            ),
                          );
                        }else if(multiUserResponse![selectedIndex]
                            .user_type
                            .toString() ==
                            'parent'){
                          Navigator.pushReplacement(context,
                              CustomRoute(builder: (context) => const ParentDashboard()));
                        } else {
                          ToastUtils.showToast(
                              "Please Select any one", fToast);
                        }
                      } else {
                        ToastUtils.showToast(
                            "Please select a card", fToast);
                      }
                    },
                    child: Container(
                      height: 60,
                      width: 60,
                      decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(30),
                          color: ColorConstant.btnColor),
                      child: Center(
                        child: Icon(
                          Icons.arrow_forward,
                          color: Theme.of(context).primaryColor,
                        ),
                      ),
                    ),
                  ),
                ],
              ) : CustomLoader()
            ],
          ),
        ),
      ),
    );
  }

  void getDataFromApi() async{
    context
        .read<OrganizationSettingProvider>()
        .getOrganizationSetting(fToast, context).then((value) {
          organizationSettingResponse = value;
      context
          .read<TeacherProvider>()
          .getMultiUser(fToast, context).then((valueNew) {
        multiUserResponse = valueNew;
        setState(() {});
      });
    });
  }
}
