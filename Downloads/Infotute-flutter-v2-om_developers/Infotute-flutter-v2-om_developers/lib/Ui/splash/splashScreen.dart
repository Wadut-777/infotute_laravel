// ignore_for_file: use_build_context_synchronously, prefer_const_constructors

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:in_app_update/in_app_update.dart';
import 'package:infotute_app/Ui/StaffFlow/Staff%20Dashboard/staffDashboard2.dart';
import 'package:infotute_app/Ui/StaffFlow/staffAdminDashboard.dart';
import 'package:infotute_app/Ui/intro/getStartedScreen.dart';
import 'package:infotute_app/Ui/login/loginAsScreen.dart';
import 'package:infotute_app/Ui/login/loginScreen.dart';
import 'package:infotute_app/Ui/parent/parentDashboard.dart';
import 'package:infotute_app/Ui/teachers%20flow/dashboard.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/provider/loginProvider.dart';
import 'package:infotute_app/provider/organizationSettingProvider.dart';
import 'package:package_info_plus/package_info_plus.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../constant/data/api_repository.dart';
import '../authentication/Authentication.dart';

class SplashScreen extends StatefulWidget {
  const SplashScreen({Key? key}) : super(key: key);

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen> {
  bool login = false;
  late FToast fToast;
  bool isMulti = false;
  bool isAdmin = false;
  bool isFirst = true;
  ApiRepository apiRepository = ApiRepository();

  PackageInfo _packageInfo = PackageInfo(
    appName: 'Unknown',
    packageName: 'Unknown',
    version: 'Unknown',
    buildNumber: 'Unknown',
    buildSignature: 'Unknown',
    installerStore: 'Unknown',
  );

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  Future<void> _navigateToHome() async{
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();

    bool? getCode = sharedPreferences.getBool(ServiceConstant.getCode);
    String? userType = sharedPreferences.getString(ServiceConstant.userType);
    bool isAuthenticate = false;
    if(sharedPreferences.getBool(ServiceConstant.isAuthenticate) != null) {
      isAuthenticate = sharedPreferences.getBool(ServiceConstant.isAuthenticate)!;
    }
    await apiRepository.refreshToken(context).then((value) async{
      if(value["value"] == "token_not_valid"){
        await apiRepository.refreshExpiredToken(context).then((value) {
          if(!value["isError"]){
            login = true;
          }else{
            ToastUtils.showToast("Token Expired please Login again", fToast);
            login = false;
          }
        });
      }else {
        login = true;
      }
      setState(() {});
    });
    await Future.delayed(const Duration(seconds: 5), () {});
    if(login){
      if(sharedPreferences.getBool(ServiceConstant.multi) != null) {
        setState(() {
          isMulti = sharedPreferences.getBool(ServiceConstant.multi)!;
        });
      }
      if(sharedPreferences.getBool(ServiceConstant.admin) != null) {
        setState(() {
          isAdmin = sharedPreferences.getBool(ServiceConstant.admin)!;
        });
      }
    }
    if (getCode != null && getCode) {
      if (login != null && login) {
        if (userType != null && userType.isNotEmpty) {
          if(int.parse(_packageInfo.buildNumber) > 148){
            if(sharedPreferences.getBool(ServiceConstant.isAuthenticate) == null){
              context
                  .read<LoginProvider>()
                  .showPopup(context,sharedPreferences,userType,isAdmin,isMulti);
              return;
            }
          }
          if(isAuthenticate){
              Navigator.pushReplacement(
                  context, CustomRoute(builder: (context) =>
                  Authenticate(isLogin: false,
                    loginResponse: null,
                    userType: userType,
                    isAdmin: isAdmin,
                    isMulti: !isMulti,
                  isUpdate: null,)));
          }
          else{
            if (userType == "parent") {
            if (isMulti) {
              log("parentDashboard 22");

              Navigator.pushReplacement(context,
                  CustomRoute(builder: (context) => const ParentDashboard()));
            }else{
              Navigator.pushReplacement(
                  context, CustomRoute(builder: (context) => LoginAsScreen()));
            }
          } else if (userType == "teacher") {
            log("isMulti $isMulti");
            if (isMulti) {
              log("teacherDashboard");

              Navigator.pushReplacement(context,
                  CustomRoute(builder: (context) => TeacherDashboard()));
            } else {
              log("teacherDashboard 22");

              Navigator.pushReplacement(
                  context, CustomRoute(builder: (context) => LoginAsScreen()));
            }
          } else if (userType == "staff") {
            if (isAdmin == false) {
              log("StaffDashboard");
              Navigator.pushReplacement(
                  context, CustomRoute(builder: (context) => StaffDashboard()));
            } else {
              log("StaffDashboard222");
              Navigator.pushReplacement(context,
                  CustomRoute(builder: (context) => StaffDashboard2()));
            }
          }
          }
        }else{
          Navigator.pushReplacement(
              context,
              CustomRoute(
                  builder: (context) => LoginScreen(
                    isLogin: true,
                  )));
        }
      } else {
        Navigator.pushReplacement(
            context,
            CustomRoute(
                builder: (context) => LoginScreen(
                      isLogin: true,
                    )));
      }
    } else {
      Navigator.pushReplacement(
          context, CustomRoute(builder: (context) => const GetStartedScreen()));
    }
  }

  Future<void> _initPackageInfo() async {
    final info = await PackageInfo.fromPlatform();
    setState(() {
      _packageInfo = info;
    });
    await _navigateToHome();
  }

  @override
  void didChangeDependencies() {
    // TODO: implement didChangeDependencies
    /*context
        .read<OrganizationSettingProvider>()
        .getOrganizationSetting(fToast, context);*/
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    if(isFirst){
      checkForUpdate();
      isFirst = false;
    }
    return login
        ? FutureBuilder(
            future: context
                .read<OrganizationSettingProvider>()
                .getOrganizationSetting(fToast, context),
            builder: (context, snapshot) {
              if (snapshot.connectionState == ConnectionState.waiting) {
                // display a loader while data is being fetched
                return Center(
                  child: CustomLoader(),
                );
              } else if (snapshot.hasError) {
                print("Error: ${snapshot.error}");
                // handle error
                return Center(
                  child: Text(''),
                );
              } else {
                return snapshot.data != null
                    ? Scaffold(
                        body: Padding(
                          padding: EdgeInsets.only(top: statusBarHeight),
                          child: Container(
                            height: MediaQuery.of(context).size.height,
                            width: MediaQuery.of(context).size.width,
                            decoration: snapshot.data != null
                                ? BoxDecoration(
                                    image: DecorationImage(
                                      image: NetworkImage(
                                        snapshot.data!.inst_app_screen
                                            .toString(),
                                      ),
                                      fit: BoxFit.fill,
                                      alignment: Alignment.center,
                                      scale: 8.3,
                                    ),
                                  )
                                : null,
                            child: Scaffold(
                              backgroundColor: Colors.transparent,
                              body: Center(
                                child: Column(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    Padding(
                                      padding: EdgeInsets.only(
                                          top: MediaQuery.of(context)
                                                  .size
                                                  .height *
                                              1 /
                                              8),
                                      child: SizedBox(
                                        height: 200,
                                        width: 200,
                                        child: snapshot.data!.inst_app_logo.toString() != "" ? Image.network(
                                          snapshot.data!.inst_app_logo
                                              .toString(),
                                          fit: BoxFit.cover,
                                        ) : Image.asset(ImageConstant.logo),
                                      ),
                                    ),
                                    Padding(
                                      padding: const EdgeInsets.only(top: 8.0),
                                      child: Center(
                                        child: const CircularProgressIndicator(color: Color(0xff0086C8),),
                                      ),
                                    ),
                                    SizedBox(
                                      height:
                                          MediaQuery.of(context).size.height *
                                              1 /
                                              3,
                                    ),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceEvenly,
                                      children: [
                                        SizedBox(
                                            height: 70,
                                            width: 70,
                                            child: Image.asset(
                                                ImageConstant.splash_icon1)),
                                        SizedBox(
                                            height: 70,
                                            width: 70,
                                            child: Image.asset(
                                                ImageConstant.splash_icon2)),
                                        SizedBox(
                                            height: 70,
                                            width: 70,
                                            child: Image.asset(
                                                ImageConstant.splash_icon3)),
                                        SizedBox(
                                            height: 70,
                                            width: 70,
                                            child: Image.asset(
                                                ImageConstant.splash_icon4)),
                                      ],
                                    ),
                                    const Spacer(),
                                    Text(
                                      "Version ${_packageInfo.version}",
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Colors.black),
                                    ),
                                    const SizedBox(
                                      height: 20,
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          ),
                        ),
                      )
                    : Scaffold(
                        body: Center(
                          child: CustomLoader(),
                        ),
                      );
              }
            },
          )
        : Container(
            height: double.infinity,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(ImageConstant.backGroundImage),
                  fit: BoxFit.cover),
            ),
            child: Scaffold(
              backgroundColor: Colors.transparent,
              body: Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Padding(
                      padding: const EdgeInsets.only(top: 180),
                      child: SizedBox(
                        /*height: 150,
                          width: 150,*/
                        child: Image.asset(
                          ImageConstant.appLogo,
                          fit: BoxFit.cover,
                        ),
                      ),
                    ),
                    Padding(
                      padding: const EdgeInsets.only(top: 8.0),
                      child: Center(
                        child: const CircularProgressIndicator(color: Color(0xff0086C8),),
                      ),
                    ),
                    SizedBox(
                      height: MediaQuery.of(context).size.height * 1 / 3,
                    ),

                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                      children: [
                        SizedBox(
                            height: 70,
                            width: 70,
                            child: Image.asset(ImageConstant.splash_icon1)),
                        SizedBox(
                            height: 70,
                            width: 70,
                            child: Image.asset(ImageConstant.splash_icon2)),
                        SizedBox(
                            height: 70,
                            width: 70,
                            child: Image.asset(ImageConstant.splash_icon3)),
                        SizedBox(
                            height: 70,
                            width: 70,
                            child: Image.asset(ImageConstant.splash_icon4)),
                      ],
                    ),
                    const Spacer(),
                    Text(
                      "Version ${_packageInfo.version}",
                      style: const TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(height: 20),
                  ],
                ),
              ),
            ),
          );
  }

   Future<void> checkForUpdate() async {
    InAppUpdate.checkForUpdate().then((info) {
      if (info.updateAvailability ==
          UpdateAvailability.updateAvailable) {
        // Perform immediate update
        InAppUpdate.performImmediateUpdate().then((appUpdateResult) {
          if (appUpdateResult == AppUpdateResult.success) {
            //App Update successful
          }
        });
      }
    }).catchError((e) {
      showSnack(e.toString(), context);
    });

    await _initPackageInfo();
  }

  void showSnack(String text, BuildContext context) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(text)));
  }

}
