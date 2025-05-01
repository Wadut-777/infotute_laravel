// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:flutter/cupertino.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/models/student/StudentComplainCategoryResponse.dart';
import 'package:infotute_app/provider/Student/studentComplainProvider.dart';
import 'package:provider/provider.dart';
import 'package:file_picker/file_picker.dart';

class CreateComplain extends StatefulWidget {
  CreateComplain({required this.studentId});
  String studentId;

  @override
  State<CreateComplain> createState() => _CreateComplainState();
}

class _CreateComplainState extends State<CreateComplain> {
  late FToast fToast;
  List<Categories> dropdownCategories =
      []; // List to store the complain categories
  Categories? selectedCategory;
  StudentComplainProvider provider = StudentComplainProvider();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchComplainCategories();
    // selectFile();
    super.initState();
  }

  void fetchComplainCategories() async {
    StudentComplainCategoryResponse? response =
        await provider.getComplainCategory(fToast, context);

    // Check if categories are available
    if (response != null) {
      dropdownCategories = response.categories!;
      selectedCategory =
          dropdownCategories.isNotEmpty ? dropdownCategories[0] : null;
      setState(() {});
    }
  }

  File? file;
  String? fileName;
  String filePath = '';

  selectFile() async {
    final result = await FilePicker.platform.pickFiles();
    if (result != null) {
      setState(() {
        filePath = result.files.single.path!;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
    }
  }
  Future<void> _pickImageDialog(BuildContext context) async {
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
                    await _pickImage(ImageSource.gallery);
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
                    await _pickImage(ImageSource.camera);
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

  Future<void> _pickImage(ImageSource source) async {
    final ImagePicker _picker = ImagePicker();
    final XFile? image = await _picker.pickImage(source: source);
    if (image != null) {
      setState(() {
        filePath = image.path;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
      imageLoad = true;
      setState(() {});
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StudentComplainProvider>();
    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: GestureDetector(
        onTap: () {
          Focus.of(context).unfocus();
        },
        child: Container(
          height: MediaQuery.of(context).size.height * 1 / 1.2,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: Colors.white,
          ),
          child: SingleChildScrollView(
            child: Column(
              // mainAxisSize: MainAxisSize.max,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  decoration: BoxDecoration(
                    borderRadius: const BorderRadius.only(
                      topLeft: Radius.circular(20),
                      topRight: Radius.circular(20),
                    ),
                    color: Theme.of(context).primaryColor,
                  ),
                  padding: const EdgeInsets.all(10),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.end,
                    crossAxisAlignment: CrossAxisAlignment.center,
                    children: [
                      const Text(
                        'Create A Complain',
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 22,
                          color: Colors.white,
                        ),
                      ),
                      const SizedBox(
                        width: 45,
                      ),
                      // Spacer(),
                      IconButton(
                        padding: EdgeInsets.zero,
                        onPressed: () {
                          Navigator.of(context).pop(true);
                        },
                        icon: const Icon(
                          Icons.close,
                          color: Colors.white,
                        ),
                      ),
                    ],
                  ),
                ),
                Padding(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      TextFormField(
                        // initialValue: provider.titleText,
                        decoration: InputDecoration(
                          errorText: provider.title.error,
                          hintText: "Enter Complain Title",
                          enabledBorder: const OutlineInputBorder(
                            borderRadius: BorderRadius.all(Radius.circular(10)),
                            borderSide: BorderSide(color: Colors.black54),
                          ),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.all(Radius.circular(10)),
                            borderSide: BorderSide(color: Colors.black54),
                          ),
                          focusedBorder: const OutlineInputBorder(
                            borderRadius: BorderRadius.all(Radius.circular(10)),
                            borderSide: BorderSide(color: Colors.black54),
                          ),
                        ),
                        onChanged: (value) {
                          context
                              .read<StudentComplainProvider>()
                              .changeTitle(value);
                        },
                      ),
                      const SizedBox(height: 15),
                      Container(
                        width: double.infinity,
                        decoration: BoxDecoration(
                          border: Border.all(color: Colors.black54),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        padding: const EdgeInsets.symmetric(horizontal: 10),
                        child: DropdownButton<Categories>(
                          elevation: 0,
                          isExpanded: true,
                          underline: Container(),
                          value: selectedCategory,
                          onChanged: (Categories? newValue) {
                            // Update the selected category when the user selects a new value from the dropdown
                            if (newValue != null) {
                              selectedCategory = newValue;
                              setState(() {});
                            }
                          },
                          items: dropdownCategories.map((Categories category) {
                            log("categ Name ${category.id}");
                            return DropdownMenuItem<Categories>(
                              value: category,
                              child: Text(category.name.toString()),
                            );
                          }).toList(),
                        ),
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      TextFormField(
                        // initialValue: provider.descriptionText,
                        textInputAction: TextInputAction.done,
                        decoration: InputDecoration(
                          errorText: provider.description.error,
                          hintText: "Enter Complain Description",
                          enabledBorder: const OutlineInputBorder(
                            borderRadius: BorderRadius.all(Radius.circular(10)),
                            borderSide: BorderSide(color: Colors.black54),
                          ),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.all(Radius.circular(10)),
                            borderSide: BorderSide(color: Colors.black54),
                          ),
                          focusedBorder: const OutlineInputBorder(
                            borderRadius: BorderRadius.all(Radius.circular(10)),
                            borderSide: BorderSide(color: Colors.black54),
                          ),
                        ),
                        maxLines: 5,
                        onChanged: (value) {
                          context
                              .read<StudentComplainProvider>()
                              .changeDescription(value);
                        },
                      ),
                      const SizedBox(height: 15),
                      ElevatedButton(
                        onPressed: () {
                          // selectFile();
                          _pickImageDialog(context);
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: Theme.of(context).primaryColor,
                          minimumSize: const Size(double.infinity, 50),
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(10),
                          ),
                        ),
                        child: const Text(
                          "CHOOSE ATTACHMENT",
                          style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w500,
                              color: Colors.white),
                        ),
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      fileName.toString().isNotEmpty && fileName != null
                          ? Row(
                              children: [
                                Expanded(child: Text(fileName.toString())),
                                IconButton(
                                  onPressed: () {
                                    setState(() {
                                      file = File("");
                                      filePath = "";
                                      fileName = "";
                                    });
                                  },
                                  icon: Icon(Icons.cancel_outlined),
                                ),
                              ],
                            )
                          : Container(),
                      Padding(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 20, vertical: 30),
                        child: InkWell(
                          onTap: () {
                            if (provider.isValid) {
                              log("filenannne $file");
                              setState(() {
                                refresh = true;
                              });
                              if (file != null) {
                                context
                                    .read<StudentComplainProvider>()
                                    .createComplain(
                                        widget.studentId,
                                        selectedCategory!.id.toString(),
                                        provider.title.value,
                                        provider.description.value,
                                        file,
                                        fToast,
                                        context);
                              } else {
                                log("Else in create Page");
                                setState(() {
                                  refresh = true;
                                });
                                context
                                    .read<StudentComplainProvider>()
                                    .createComplainWithoutAttachment(
                                        widget.studentId,
                                        selectedCategory!.id.toString(),
                                        provider.title.value,
                                        provider.description.value,
                                        fToast,
                                        context);
                              }
                            }
                          },
                          child: Container(
                            height: 50,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(25),
                              color: ColorConstant.btnColor,
                            ),
                            child: const Center(
                                child: Text(
                              "SUBMIT",
                              style: TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.black),
                            )),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
//  {isError: true, value: type '_File' is not a subtype of type 'String' in type cast}
//   type 'String' is not a subtype of type 'File'
