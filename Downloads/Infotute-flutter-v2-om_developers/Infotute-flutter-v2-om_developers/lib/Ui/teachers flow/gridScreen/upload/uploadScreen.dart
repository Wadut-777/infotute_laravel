// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/upload/widget/StudentDetail.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/upload/widget/staffDetail.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/models/Teacher/upload/staff/UploadStaffResponse.dart';
import 'package:infotute_app/models/Teacher/upload/student/UploadStudentResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/upload/TeacherUpladProvider.dart';
import 'package:provider/provider.dart';

class UploadScreen extends StatefulWidget {
  const UploadScreen({Key? key}) : super(key: key);

  @override
  State<UploadScreen> createState() => _UploadScreenState();
}

class _UploadScreenState extends State<UploadScreen> {
  late FToast fToast;
  String _searchKey = "";
  String user = "";
  final TextEditingController _searchController = TextEditingController();
  Map? uploadData;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  Future<Map> fetchUploadData(String user) async {
    Map uploadData = await context
        .read<TeacherUploadProvider>()
        .getUploadData(user, context, fToast);
    return uploadData;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        centerTitle: false,
        backgroundColor: Theme.of(context).primaryColor,
        elevation: 0,
        title: const Text(
          "Photo Upload",
          style: TextStyle(
              fontSize: 22, fontWeight: FontWeight.w500, color: Colors.white),
        ),
      ),
      body: Column(
        children: [
          Align(
            alignment: Alignment.topCenter,
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 15),
              child: Padding(
                padding: MediaQuery.of(context).viewPadding.top > 30
                    ? const EdgeInsets.symmetric(
                        vertical: 36.0, horizontal: 0.0)
                    : const EdgeInsets.symmetric(
                        vertical: 14.0, horizontal: 0.0),
                child: SingleChildScrollView(
                    child: TypeAheadField(
                  // autoFlipDirection: true,
                  //suggestionsBoxController: SuggestionsBoxController(),
                  suggestionsCallback: (pattern) async {
                    print("SuggestionCallBack;;");
                    var suggestions = context
                        .read<TeacherLmsProvider>()
                        .getSearching(pattern, context, fToast);
                    print(suggestions.toString());
                    return suggestions;
                  },
                  errorBuilder: (context, object) {
                    log("error::::: $object");
                    return SizedBox(
                      height: 100,
                      child: Center(
                        child: Column(
                          children: [
                            Text(
                              "Loading..",
                              style: TextStyle(color: Colors.grey),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                  loadingBuilder: (context) {
                    print("loadingBuilder:::");
                    return const SizedBox(
                      height: 100,
                      child: Center(
                        child: Column(
                          children: [
                            Text(
                              "Loading..",
                              style: TextStyle(color: Colors.grey),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                  itemBuilder: (context, suggestion) {
                    return Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        ListTile(
                          dense: true,
                          leading: Container(
                            height: 40,
                            width: 40,
                            decoration: BoxDecoration(
                              image: suggestion!.userImage
                                          .toString()
                                          .isNotEmpty &&
                                      suggestion.userImage != null
                                  ? DecorationImage(
                                      image: NetworkImage(
                                          suggestion.userImage.toString()),
                                      fit: BoxFit.cover,
                                    )
                                  : DecorationImage(
                                      image: AssetImage(ImageConstant.student),
                                      fit: BoxFit.cover,
                                    ),
                              borderRadius: BorderRadius.circular(20),
                            ),
                          ),
                          title: Row(
                            children: [
                              Expanded(
                                child: Text(
                                  suggestion.name.toString(),
                                  style: const TextStyle(
                                      color: Colors.black, fontSize: 16),
                                ),
                              ),
                              Text(
                                "(${suggestion.userType.toString()})",
                                style: const TextStyle(
                                    fontSize: 14, color: Colors.black),
                              ),
                            ],
                          ),
                          subtitle: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                  "Designation: ${suggestion.designation.toString()}",
                                  style: TextStyle(
                                      color: Theme.of(context).primaryColor,
                                      fontSize: 12)),
                              Text(
                                  "UniqueId: ${suggestion.uniqueId.toString()}",
                                  style: TextStyle(
                                      color: Theme.of(context).primaryColor,
                                      fontSize: 12)),
                            ],
                          ),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        const MySeparator(
                          color: Colors.grey,
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                      ],
                    );
                  },
                  noItemsFoundBuilder: (context) {
                    print("NoItemFoundBuilder");
                    return const SizedBox(
                      height: 50,
                      child: Center(
                          child: Text("not available",
                              style: TextStyle(color: Colors.grey))),
                    );
                  },
                  onSuggestionSelected: (suggestion) {
                    print("Upload Screen onSuggestionSelected");
                    // _searchController.text = suggestion!.name.toString();
                    _searchKey = suggestion!.uniqueId.toString();
                    user = suggestion.uniqueId.toString();
                    setState(() {});
                    fetchUploadData(suggestion.uniqueId.toString())
                        .then((user) {
                      uploadData = user;
                      setState(() {});
                      _searchController.clear();
                      print("upload data <<>>$uploadData");
                    });
                    setState(() {});
                    // _onSearchSubmit();
                  },
                  textFieldConfiguration: TextFieldConfiguration(
                    onTap: () {
                      print("upload data textfieldPressed");
                    },
                    //autofocus: true,
                    controller: _searchController,
                    onSubmitted: (txt) {
                      _searchKey = txt;
                      setState(() {});
                      // _onSearchSubmit();
                    },
                    decoration: InputDecoration(
                      // errorText: provider.title.error,
                      hintText: "Search User",
                      hintStyle: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w400,
                          color: Colors.black),
                      fillColor: ColorConstant.textbg,
                      filled: true,
                      suffixIcon: const Icon(
                        Icons.search,
                        color: Colors.white,
                      ),
                      enabledBorder: const OutlineInputBorder(
                        borderRadius: BorderRadius.all(Radius.circular(10)),
                        borderSide: BorderSide(color: Colors.white),
                      ),
                      focusedBorder: const OutlineInputBorder(
                        borderRadius: BorderRadius.all(Radius.circular(10)),
                        borderSide: BorderSide(color: Colors.white),
                      ),
                    ),
                  ),
                )),
              ),
            ),
          ),
          // const SizedBox(height: 100),
          Expanded(
            flex: 1,
            child: uploadData != null && uploadData!.isNotEmpty
                ? uploadData!['value'] != null &&
                        uploadData!['value'].toString().isNotEmpty
                    ? uploadData!['value']['user_type'] == 'student'
                        ? StudentDetail(
                            uploadData: UploadStudentResponse.fromJson(
                                uploadData!['value']),
                          )
                        : StaffDetail(
                            uploadData: UploadStaffResponse.fromJson(
                                uploadData!['value']),
                          )
                    : CustomLoader()
                : Container(
                    color: Colors.transparent,
                  ),
          ),
        ],
      ),
      /*Stack(
        fit: StackFit.loose,
        children: [
          Column(
            children: [
              const SizedBox(height: 100),
              Expanded(
                child: uploadData != null && uploadData!.isNotEmpty
                    ? uploadData!['value'] != null ?  uploadData!['value']['user_type'] == 'student'
                    ? StudentDetail(
                  uploadData: UploadStudentResponse.fromJson(
                      uploadData!['value']),
                ) :
                         StaffDetail(
                            uploadData: UploadStaffResponse.fromJson(
                                uploadData!['value']),
                          ) : CustomLoader()
                    : Container(
                        color: Colors.transparent,
                      ),
              )
            ],
          ),
          Positioned(
            // top: MediaQuery.of(context).size.height * 1/1.5,
            left: 0,
            right: 0,
            child: Padding(
              padding: const EdgeInsets.symmetric(horizontal: 15),
              child: Padding(
                padding: MediaQuery.of(context).viewPadding.top >
                        30 //MediaQuery.of(context).viewPadding.top is the statusbar height, with a notch phone it results almost 50, without a notch it shows 24.0.For safety we have checked if its greater than thirty
                    ? const EdgeInsets.symmetric(
                        vertical: 36.0, horizontal: 0.0)
                    : const EdgeInsets.symmetric(
                        vertical: 14.0, horizontal: 0.0),
                child: SingleChildScrollView(
                  child: TypeAheadField(
                    // autoFlipDirection: true,
                    //suggestionsBoxController: SuggestionsBoxController(),
                    suggestionsCallback: (pattern) async {
                      print("SuggestionCallBack;;");
                      //return await BackendService.getSuggestions(pattern);
                      var suggestions = context
                          .read<TeacherLmsProvider>()
                          .getSearching(pattern, context, fToast);
                      //print(suggestions.toString());
                      return suggestions;
                    },
                    loadingBuilder: (context) {
                      print("loadingBuilder:::");
                      return const SizedBox(
                        height: 100,
                        child: Center(
                          child: Expanded(
                            flex: 1,
                            child: Column(
                              children: [
                                Text(
                                  "Loading..",
                                  style: TextStyle(color: Colors.grey),
                                ),
                              ],
                            ),
                          ),
                        ),
                      );
                    },
                    itemBuilder: (context, suggestion) {
                      // print("suggestion??${suggestion!.name}");

                      return Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          ListTile(
                            dense: true,
                            leading: Container(
                              height: 40,
                              width: 40,
                              decoration: BoxDecoration(
                                image: DecorationImage(
                                    image: NetworkImage(
                                        suggestion!.userImage.toString()),
                                    fit: BoxFit.cover),
                                borderRadius: BorderRadius.circular(20),
                              ),
                            ),
                            title: Row(
                              children: [
                                Text(
                                  suggestion.name.toString(),
                                  style: const TextStyle(
                                      color: Colors.black, fontSize: 16),
                                ),
                                Text(
                                  "(${suggestion.userType.toString()})",
                                  style: const TextStyle(
                                      fontSize: 14, color: Colors.black),
                                ),
                              ],
                            ),
                            subtitle: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                    "Designation: ${suggestion.designation.toString()}",
                                    style: TextStyle(
                                        color: Theme.of(context).primaryColor,
                                        fontSize: 12)),
                                Text(
                                    "UniqueId: ${suggestion.uniqueId.toString()}",
                                    style: TextStyle(
                                        color: Theme.of(context).primaryColor,
                                        fontSize: 12)),
                              ],
                            ),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          const MySeparator(
                            color: Colors.grey,
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                        ],
                      );
                    },
                    noItemsFoundBuilder: (context) {
                      print("NoItemFoundBuilderrrr");
                      return const SizedBox(
                        height: 50,
                        child: Center(
                            child: Text("not available",
                                style: TextStyle(color: Colors.grey))),
                      );
                    },
                    onSuggestionSelected: (suggestion) {
                      print("onSuggestionSelectedddd");
                      _searchController.text = suggestion!.name.toString();
                      _searchKey = suggestion.uniqueId.toString();
                      user = suggestion.uniqueId.toString();
                      setState(() {});
                      fetchUploadData(suggestion.uniqueId.toString())
                          .then((user) {
                        uploadData = user;
                        setState(() {});
                        _searchController.clear();
                        print("uploaddata <<<<>>$uploadData");
                      });
                      setState(() {});
                      // _onSearchSubmit();
                    },
                    textFieldConfiguration: TextFieldConfiguration(
                      onTap: () {
                        print("textfieldPressed");
                      },
                      //autofocus: true,
                      controller: _searchController,
                      onSubmitted: (txt) {
                        _searchKey = txt;
                        setState(() {});
                        // _onSearchSubmit();
                      },
                      decoration: InputDecoration(
                        // errorText: provider.title.error,
                        hintText: "Search User",
                        hintStyle: const TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w400,
                            color: Colors.black),
                        fillColor: ColorConstant.textbg,
                        filled: true,
                        suffixIcon: const Icon(
                          Icons.search,
                          color: Colors.white,
                        ),
                        enabledBorder: const OutlineInputBorder(
                          borderRadius: BorderRadius.all(Radius.circular(10)),
                          borderSide: BorderSide(color: Colors.white),
                        ),
                        focusedBorder: const OutlineInputBorder(
                          borderRadius: BorderRadius.all(Radius.circular(10)),
                          borderSide: BorderSide(color: Colors.white),
                        ),
                      ),
                    ),
                  ),
                ),
              ),
            ),
          ),
        ],
      ),*/
    );
  }
}
