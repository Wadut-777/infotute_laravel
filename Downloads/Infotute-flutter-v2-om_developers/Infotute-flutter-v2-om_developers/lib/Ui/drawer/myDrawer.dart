// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables, use_build_context_synchronously

import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/Ui/changePassword/changePasswordScreen.dart';
import 'package:infotute_app/Ui/drawer/widget/loggedInDeviceScreen.dart';
import 'package:infotute_app/Ui/drawer/widget/verificationPhotoScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/data/teacherRepository.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/provider/logoutProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:package_info_plus/package_info_plus.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../provider/teacher/upload/TeacherUpladProvider.dart';
import '../authentication/Authentication.dart';

class MyDrawer extends StatefulWidget {
  MyDrawer(
      {required this.name,
      required this.email,
      required this.photo,
      required this.user,
      this.mName,
      this.mPhoto,
      this.id});

  String name;
  String email;
  String photo;
  String user;
  String? mName;
  String? mPhoto;
  String? id;

  @override
  State<MyDrawer> createState() => _MyDrawerState();
}

class _MyDrawerState extends State<MyDrawer> {
  SharedPreferences? sharedPreferences;
  late FToast fToast;
  File? _selectedImage;
  bool isUpdate = false;
  bool isAdmin = false;
  bool isMulti = false;
  String? userType;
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
    _initPackageInfo();
    super.initState();
  }

  /* @override
  void didChangeDependencies() {
    print('didChangeDependencies MyDrawer');
    if (widget.user == 'parent') {
      setState(() {
        context
            .read<ParentDashboardProvider>()
            .parentImageUpload('father', _selectedImage!, fToast, context)
            .then((data) {
          widget.photo = data['imageUrl'];
        });
      });
    } else {
      context
          .read<TeacherProvider>()
          .teacherImageUpload('mother', _selectedImage!, fToast, context);
    } // OK
    super.didChangeDependencies();
  }*/

  Future<void> _initPackageInfo() async {
    final info = await PackageInfo.fromPlatform();
    setState(() {
      _packageInfo = info;
    });
    sharedPreferences = await SharedPreferences.getInstance();
    if (sharedPreferences!.containsKey(ServiceConstant.isAuthenticate)) {
      setState(() {
        isUpdate =
            sharedPreferences!.getBool(ServiceConstant.isAuthenticate)!;
        userType = sharedPreferences!.getString(ServiceConstant.userType);
        if(sharedPreferences!.getBool(ServiceConstant.multi) != null) {
          setState(() {
            isMulti = sharedPreferences!.getBool(ServiceConstant.multi)!;
          });
        }
        if(sharedPreferences!.getBool(ServiceConstant.admin) != null) {
          setState(() {
            isAdmin = sharedPreferences!.getBool(ServiceConstant.admin)!;
          });
        }
      });
    }
  }

  Future<void> _pickImageDialog(BuildContext context, String profile) async {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: Text("Choose Image Source"),
          content: SingleChildScrollView(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: <Widget>[
                GestureDetector(
                  child: Column(
                    children: [
                      Icon(
                        Icons.photo,
                        size: 30,
                      ),
                      Text("Gallery"),
                    ],
                  ),
                  onTap: () async {
                    await _pickImage(ImageSource.gallery, profile);
                    Navigator.of(context).pop();
                  },
                ),
                SizedBox(height: 10),
                GestureDetector(
                  child: Column(
                    children: [
                      Icon(
                        Icons.camera_alt_outlined,
                        size: 30,
                      ),
                      Text("Camera"),
                    ],
                  ),
                  onTap: () async {
                    await _pickImage(ImageSource.camera, profile);
                    Navigator.of(context).pop();
                  },
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Future<void> _pickImage(ImageSource source, String profile) async {
    final ImagePicker _picker = ImagePicker();
    final XFile? image = await _picker.pickImage(source: source);
    if (image != null) {
      setState(() {
        _selectedImage = File(image.path);
        if (_selectedImage != null && _selectedImage!.path.isNotEmpty) {
          print("selected image>>$_selectedImage");
          if (widget.user == 'parent') {
            setState(() {
              context
                  .read<ParentDashboardProvider>()
                  .parentImageUpload(profile, _selectedImage!, fToast, context)
                  .then((data) {
                widget.photo = data['imageUrl'];
                context
                    .read<ParentDashboardProvider>()
                    .getParentInfo(fToast, context);
              });
            });
          } else {
            log("Elsss.....");
            log("pppppp $profile");

            context
                .read<TeacherUploadProvider>()
                .uploadData(profile, _selectedImage, fToast, context);
            // context.read<TeacherProvider>().getTeacherInfo(fToast, context);

            // context
            //     .read<TeacherProvider>()
            //     .teacherImageUpload(profile, _selectedImage!, fToast, context);
          }
        }
      });
      imageLoad = true;
      setState(() {});
    }
  }

  // @override
  // void didChangeDependencies() {
  //   log('VisitorScreen didChangeDependencies');
  //   // log('refresh $refresh');
  //
  //   context
  //       .read<ParentDashboardProvider>()
  //       .parentImageUpload(profile, _selectedImage!, fToast, context)
  //       .then((data) {
  //     widget.photo = data['imageUrl'];
  //   });
  //   super.didChangeDependencies();
  // }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<LogoutProvider>();
    return Drawer(
      child: Column(
        children: [
          Expanded(
            flex: 1,
            child: ListView(
              shrinkWrap: true,
              padding: EdgeInsets.zero,
              physics: NeverScrollableScrollPhysics(),
              children: [
                DrawerHeader(
                  padding: EdgeInsets.zero,
                  margin: EdgeInsets.zero,
                  decoration:
                      BoxDecoration(color: Theme.of(context).primaryColor),
                  curve: Curves.slowMiddle,
                  child: Padding(
                    padding: const EdgeInsets.only(left: 15, top: 5),
                    child: widget.user == 'parent'
                        ? Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                children: [
                                  Expanded(
                                    flex: 2,
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Stack(
                                          alignment: Alignment.bottomRight,
                                          clipBehavior: Clip.none,
                                          children: [
                                            Container(
                                              height: 80,
                                              width: 80,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(40),
                                                border: Border.all(
                                                    color: Colors.white,
                                                    width: 2),
                                                // color: Colors.grey,
                                                image: DecorationImage(
                                                    image: NetworkImage(
                                                        widget.photo),
                                                    fit: BoxFit.cover,
                                                    alignment:
                                                        Alignment.centerLeft),
                                              ),
                                            ),
                                            Positioned(
                                              child: InkWell(
                                                onTap: () {
                                                  _pickImageDialog(
                                                      context, 'father');
                                                },
                                                child: Image.asset(
                                                  ImageConstant.add_icon,
                                                  height: 30,
                                                  fit: BoxFit.cover,
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(height: 15),
                                        Text(
                                          widget.name,
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w700,
                                              fontSize: 18,
                                              color: Colors.black),
                                        ),
                                        const SizedBox(
                                          height: 5,
                                        ),
                                        // Text(widget.email,style: const TextStyle(fontSize: 14,fontWeight: FontWeight.w400,color: Colors.black),),
                                      ],
                                    ),
                                  ),
                                  SizedBox(
                                    width: 10,
                                  ),
                                  Expanded(
                                    flex: 2,
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      children: [
                                        Stack(
                                          alignment: Alignment.bottomRight,
                                          clipBehavior: Clip.none,
                                          children: [
                                            Container(
                                              height: 80,
                                              width: 80,
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    BorderRadius.circular(40),
                                                border: Border.all(
                                                    color: Colors.white,
                                                    width: 2),
                                                // color: Colors.grey,
                                                image: DecorationImage(
                                                    image: NetworkImage(widget
                                                        .mPhoto
                                                        .toString()),
                                                    fit: BoxFit.cover,
                                                    alignment:
                                                        Alignment.centerLeft),
                                              ),
                                            ),
                                            Positioned(
                                              child: InkWell(
                                                onTap: () {
                                                  _pickImageDialog(
                                                      context, 'mother');
                                                },
                                                child: Image.asset(
                                                  ImageConstant.add_icon,
                                                  height: 30,
                                                  fit: BoxFit.cover,
                                                ),
                                              ),
                                            ),
                                          ],
                                        ),
                                        const SizedBox(
                                          height: 15,
                                        ),
                                        Text(
                                          widget.mName.toString(),
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w700,
                                              fontSize: 18,
                                              color: Colors.black),
                                        ),
                                        const SizedBox(
                                          height: 5,
                                        ),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                              SizedBox(height: 10),
                              // Text(widget.email,style: const TextStyle(fontSize: 14,fontWeight: FontWeight.w400,color: Colors.black),),
                            ],
                          )
                        : Column(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              Stack(
                                alignment: Alignment.bottomRight,
                                clipBehavior: Clip.none,
                                children: [
                                  Container(
                                    height: 80,
                                    width: 80,
                                    decoration: BoxDecoration(
                                      borderRadius: BorderRadius.circular(40),
                                      border: Border.all(
                                          color: Colors.white, width: 2),
                                      // color: Colors.grey,
                                      image: DecorationImage(
                                          image: NetworkImage(widget.photo),
                                          fit: BoxFit.cover,
                                          alignment: Alignment.centerLeft),
                                    ),
                                  ),
                                  Positioned(
                                    child: InkWell(
                                      onTap: () {
                                        _pickImageDialog(
                                            context, widget.id.toString());
                                      },
                                      child: Image.asset(
                                        ImageConstant.add_icon,
                                        height: 30,
                                        fit: BoxFit.cover,
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                              Text(
                                widget.name.toString(),
                                style: const TextStyle(
                                    fontWeight: FontWeight.w700,
                                    fontSize: 20,
                                    color: Colors.black),
                              ),
                              const SizedBox(
                                height: 5,
                              ),
                              Text(
                                widget.email,
                                style: const TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w400,
                                    color: Colors.black),
                              ),
                            ],
                          ),
                  ),
                ),
                const SizedBox(
                  height: 15,
                ),
                const Padding(
                  padding: EdgeInsets.only(left: 10),
                  child: Text(
                    "Profile",
                    style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w600,
                        color: Colors.grey),
                  ),
                ),
                const SizedBox(
                  height: 10,
                ),
                ListTile(
                  leading: Image.asset(
                    ImageConstant.home_icon,
                    color: Colors.black,
                    height: 20,
                  ),
                  title: const Text(
                    "Home",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.black),
                  ),
                  onTap: () {
                    Navigator.pop(context, true);
                  },
                ),
                ListTile(
                  leading: Image.asset(
                    ImageConstant.key,
                    color: Colors.black,
                    height: 20,
                  ),
                  title: const Text(
                    "Change Password",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.black),
                  ),
                  onTap: () {
                    Navigator.pop(context, true);
                    Navigator.push(
                        context,
                        CustomRoute(
                            builder: (context) => ChangePasswordScreen(
                                  isOtp: false,
                                  mobileNo: "",
                                )));
                  },
                ),
                ListTile(
                  leading: Image.asset(
                    ImageConstant.sign_out,
                    color: Colors.black,
                    height: 20,
                  ),
                  title: const Text(
                    "SignOut",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.black),
                  ),
                  onTap: () {
                    showDialog(
                      context: context,
                      builder: (context) => AlertDialog(
                        title: const Text("Are you sure you want to Logout?"),
                        actions: [
                          TextButton(
                              onPressed: () {
                                Navigator.pop(context, true);
                              },
                              child: Text(
                                "No",
                                style: TextStyle(
                                    fontWeight: FontWeight.w500,
                                    fontSize: 18,
                                    color: Theme.of(context)
                                        .primaryColor
                                        .withOpacity(0.5)),
                              )),
                          TextButton(
                              onPressed: () {
                                context
                                    .read<LogoutProvider>()
                                    .logout(fToast, context);
                                setState(() {});
                              },
                              child: Text(
                                "YES",
                                style: TextStyle(
                                    fontWeight: FontWeight.w500,
                                    fontSize: 18,
                                    color: Theme.of(context)
                                        .primaryColor
                                        .withOpacity(0.5)),
                              )),
                        ],
                      ),
                    );
                  },
                ),
                ListTile(
                  leading: Image.asset(
                    ImageConstant.sign_out,
                    color: Colors.black,
                    height: 20,
                  ),
                  title: Text(
                    isUpdate ? "Update M-pin code" : "Create M-pin code",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.black),
                  ),
                  onTap: () {
                    Navigator.push(
                        context, CustomRoute(builder: (context) =>
                        Authenticate(isLogin: isUpdate ? false : true,
                          loginResponse: null,
                          userType: userType,
                          isAdmin: isAdmin,
                          isMulti: !isMulti,
                          isUpdate: isUpdate,
                        )));
                  },
                ),
                ListTile(
                  leading: Image.asset(
                    ImageConstant.device,
                    color: Colors.black,
                    height: 20,
                  ),
                  title: const Text(
                    "Logged In Devices",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.black),
                  ),
                  onTap: () {
                    Navigator.pop(context, true);
                    Navigator.push(
                        context,
                        CustomRoute(
                            builder: (context) =>
                                const LoggedInDeviceScreen()));
                  },
                ),
                widget.user == 'teacher' || widget.user == 'staff'
                    ? ListTile(
                        leading: Image.asset(
                          ImageConstant.device,
                          color: Colors.black,
                          height: 20,
                        ),
                        title: const Text(
                          "Verification Photo",
                          style: TextStyle(
                              fontWeight: FontWeight.w500,
                              fontSize: 18,
                              color: Colors.black),
                        ),
                        onTap: () {
                          Navigator.pop(context, true);
                          Navigator.push(
                              context,
                              CustomRoute(
                                  builder: (context) =>
                                      const VerificationPhotoScreen()));
                        },
                      )
                    : Container(),
              ],
            ),
          ),
          // const Spacer(),
          Align(
            alignment: Alignment.bottomRight,
            child: Padding(
              padding: const EdgeInsets.only(right: 10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text('Version ${_packageInfo.version}'),
                  const SizedBox(
                    height: 5,
                  ),
                  const Text('Device info'),
                ],
              ),
            ),
          ),
          const SizedBox(
            height: 10,
          ),
        ],
      ),
    );
  }
}
