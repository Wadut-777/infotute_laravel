/*
import 'dart:convert';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:shared_preferences/shared_preferences.dart';


class MyDrawer extends StatefulWidget {
  const MyDrawer({Key? key}) : super(key: key);

  @override
  State<MyDrawer> createState() => _MyDrawerState();
}

class _MyDrawerState extends State<MyDrawer> {
  String? _imagePath;
  String _imageBase64 = "";



  @override
  void initState() {

    super.initState();
  }


  Future<void> _pickImage(ImageSource source) async {
    final pickedFile = await ImagePicker().pickImage(source: source);
    if (pickedFile != null) {
      setState(() {
        File _image = File(pickedFile.path);
        _imagePath = pickedFile.path;
        List<int> imageBytes = _image.readAsBytesSync();
        String base64Image = base64Encode(imageBytes);
        _imageBase64 = base64Image;
      });
    }
  }



  @override
  Widget build(BuildContext context) {
    return Drawer(
      child: Column(
        children: [
          ListView(
            shrinkWrap: true,
            padding: EdgeInsets.zero,
            children: [
              DrawerHeader(
                padding: EdgeInsets.zero,
                margin: EdgeInsets.zero,
                decoration: BoxDecoration(color: Theme.of(context).primaryColor),
                curve: Curves.slowMiddle,
                child: Padding(
                  padding: const EdgeInsets.only(left: 15,top: 10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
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
                              border: Border.all(color: Colors.white, width: 2),
                              // color: Colors.grey,
                              image: DecorationImage(image: AssetImage(ImageConstant.student),fit: BoxFit.cover, alignment: Alignment.center),
                            ),
                          ),
                          Positioned(
                            child: InkWell(
                              onTap: (){
                                showDialog(
                                  context: context,
                                  builder: (BuildContext context) {
                                    return AlertDialog(
                                      title: const Text("Add a photo"),
                                      content: Column(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          ListTile(
                                            leading: const Icon(Icons.camera),
                                            title: const Text("Camera"),
                                            onTap: () {
                                              Navigator.of(context).pop();
                                              _pickImage(ImageSource.camera);
                                            },
                                          ),
                                          ListTile(
                                            leading: const Icon(Icons.photo_library),
                                            title: const Text("Gallery"),
                                            onTap: () {
                                              Navigator.of(context).pop();
                                              _pickImage(ImageSource.gallery);
                                            },
                                          ),
                                        ],
                                      ),
                                    );
                                  },
                                );
                              },
                              child: Image.asset(ImageConstant.add_icon,height: 30,fit: BoxFit.cover,
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 15,),
                      const Text("Student Name",style: TextStyle(fontWeight: FontWeight.w700,fontSize: 20,color: Colors.black),),

                    ],
                  ),
                ),
              ),
              const SizedBox(height: 15,),
              const Padding(
                padding: EdgeInsets.only(left: 10),
                child: Text("Profile",style: TextStyle(fontSize: 16,fontWeight: FontWeight.w600,color: Colors.grey),),
              ),
              const SizedBox(height: 10,),
              ListTile(
                leading: Image.asset(ImageConstant.home_icon,color: Colors.black,height: 20,),
                title: const Text("Home",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                onTap: (){
                  Navigator.pop(context,true);
                },
              ),ListTile(
                leading: Image.asset(ImageConstant.key,color: Colors.black,height: 20,),
                title: const Text("Change Password",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                onTap: (){},
              ),
              ListTile(
                leading: Image.asset(ImageConstant.sign_out,color: Colors.black,height: 20,),
                title: const Text("SignOut",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                onTap: () async{
                  SharedPreferences pref = await SharedPreferences.getInstance();
                  */
/*pref.remove("baseUrl");
                  pref.remove("getCode");*//*

                  pref.remove("isLogin");
                  setState(() {});
                  // Navigator.pushReplacement(context, CustomRoute(builder: (context)=>LoginScreen(isLogin: true,)));
                },
              ),
              ListTile(
                leading: Image.asset(ImageConstant.device,color: Colors.black,height: 20,),
                title: const Text("Logged In Devices",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                onTap: (){},
              ),
            ],
          ),
          const Spacer(),
          const Align(
            alignment: Alignment.bottomRight,
            child: Padding(
              padding: EdgeInsets.only(right: 10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text('Version 46.7'),
                  SizedBox(height: 5,),
                  Text('Device info'),
                ],
              ),
            ),
          ),
          const SizedBox(height: 10,),
        ],
      ),
    );
  }
}
*/
