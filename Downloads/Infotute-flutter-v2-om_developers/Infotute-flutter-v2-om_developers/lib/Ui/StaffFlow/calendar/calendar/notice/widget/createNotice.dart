import 'dart:convert';
import 'dart:io';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/notice/widget/createNotice.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../../../models/adminClasses/AdminClassesResponse.dart';
import 'createNotice.dart';

class StaffCalendarCreateNoticeScreen extends StatefulWidget {
  StaffCalendarCreateNoticeScreen({Key? key,required this.edit}) : super(key: key);
  bool edit;

  @override
  State<StaffCalendarCreateNoticeScreen> createState() =>
      _StaffCalendarCreateNoticeScreenState();
}

class _StaffCalendarCreateNoticeScreenState
    extends State<StaffCalendarCreateNoticeScreen> {
  late FToast fToast;
  int classType = 0;
  List<Classes> dropdownCategory = [];
  List<Classes> selectedClasses = [];
  bool student = false;
  bool teacher = false;
  bool parent = false;
  bool staff = false;
  bool notification = false;
  File? file;
  String? fileName;
  String filePath = '';
  String? attachmentPath;
  DateTime? availableDate;
  TimeOfDay? availableTime;
  DateTime? dueDate;
  TimeOfDay? dueTime;
  final TextEditingController _availableDateController =
      TextEditingController();
  final TextEditingController _availableTimeController =
      TextEditingController();
  final TextEditingController _dueDateController = TextEditingController();
  final TextEditingController _dueTimeController = TextEditingController();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);

    super.initState();
  }

  Future<void> fetchClasses() async {
    AdminClassesResponse? response = await context
        .read<TeacherCalendarProvider>()
        .getAdminClasses(context, fToast);
    if (response != null) {
      dropdownCategory = response.classes!;
      setState(() {});
    }
    // return response;
  }

  void _showDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Select Classes'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: dropdownCategory.map((Classes classes) {
                return CheckboxListTile(
                  title: Text(classes.className.toString()),
                  value: selectedClasses.contains(classes),
                  onChanged: (bool? value) {
                    setState(() {
                      if (value!) {
                        selectedClasses.add(classes);
                      } else {
                        selectedClasses.remove(classes);
                      }
                    });
                  },
                );
              }).toList(),
            ),
          ),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.of(context).pop();
              },
              child: const Text('Save'),
            ),
          ],
        );
      },
    );
  }

  selectFile() async {
    final result = await FilePicker.platform.pickFiles();
    if (result != null) {
      setState(() {
        filePath = result.files.single.path!;
        file = File(filePath);
        fileName = file!.path.split('/').last;
        attachmentPath = filePath;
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
        attachmentPath = filePath;
      });
      imageLoad = true;
      setState(() {});
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherCalendarProvider>();

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Container(
        height: MediaQuery.of(context).size.height,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
          color: Colors.white,
        ),
        child: SingleChildScrollView(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.end,
                  children: [
                    IconButton(
                      onPressed: () {
                        Navigator.of(context).pop(true);
                      },
                      icon: const Icon(
                        Icons.close,
                      ),
                    ),
                  ],
                ),
                const Text("Title"),
                TextFormField(
                  initialValue:  widget.edit ? provider.titleText : "",
                  decoration: InputDecoration(
                    errorText: provider.title.error,
                    fillColor: ColorConstant.textbg,
                    filled: true,
                    enabledBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                    focusedBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                  ),
                  onChanged: (value) {
                    context.read<TeacherCalendarProvider>().changeTitle(value);
                  },
                ),
                const SizedBox(
                  height: 10,
                ),
                const Text("Content Description"),
                TextFormField(
                  initialValue:  widget.edit ? provider.descriptionText : "",
                  decoration: InputDecoration(
                    errorText: provider.description.error,
                    fillColor: ColorConstant.textbg,
                    filled: true,
                    enabledBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                    focusedBorder: const OutlineInputBorder(
                      borderRadius: BorderRadius.all(Radius.circular(10)),
                      borderSide: BorderSide(color: Colors.white),
                    ),
                  ),
                  maxLines: 2,
                  onChanged: (value) {
                    context
                        .read<TeacherCalendarProvider>()
                        .changeDescription(value);
                  },
                ),
                const SizedBox(
                  height: 10,
                ),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      mainAxisSize: MainAxisSize.min,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text("Start Date"),
                        SizedBox(
                          width: 138,
                          child: TextFormField(
                            readOnly: true,
                            controller: _availableDateController,
                            decoration: InputDecoration(
                                fillColor: ColorConstant.textbg,
                                filled: true,
                                enabledBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                focusedBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                hintText: "YYYY-MM-DD",
                                hintStyle: TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w500,
                                    color: Theme.of(context).primaryColor)),
                            onTap: () {
                              showDatePicker(
                                context: context,
                                initialDate: availableDate ?? DateTime.now(),
                                firstDate: DateTime(1900),
                                lastDate: DateTime(2030),
                              ).then((DateTime? value) {
                                if (value != null) {
                                  // Update the selectedDate and the text field value
                                  setState(() {
                                    availableDate = value;
                                    _availableDateController.text =
                                        DateFormat('yyyy-MM-dd').format(value);
                                  });
                                }
                              });
                              setState(() {});
                            },
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(
                      width: 10,
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Text("Start Time"),
                        SizedBox(
                          width: 138,
                          child: TextFormField(
                            controller: _availableTimeController,
                            decoration: InputDecoration(
                                fillColor: ColorConstant.textbg,
                                filled: true,
                                enabledBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                focusedBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                hintText: "00:00:00",
                                hintStyle: TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w500,
                                    color: Theme.of(context).primaryColor)),
                            readOnly: true,
                            onTap: () {
                              showTimePicker(
                                initialTime: TimeOfDay.now(),
                                context: context,
                              ).then((TimeOfDay? value) {
                                if (value != null) {
                                  // Update the selectedDate and the text field value
                                  setState(() {
                                    availableTime = value;
                                    DateTime parsedTime = DateFormat.Hm().parse(
                                        value.format(context).toString());
                                    _availableTimeController.text =
                                        DateFormat('HH:mm:ss')
                                            .format(parsedTime);
                                  });
                                }
                              });
                            },
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      mainAxisSize: MainAxisSize.min,
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text("End Date"),
                        SizedBox(
                          width: 138,
                          child: TextFormField(
                            readOnly: true,
                            controller: _dueDateController,
                            decoration: InputDecoration(
                                fillColor: ColorConstant.textbg,
                                filled: true,
                                enabledBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                focusedBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                hintText: "YYYY-MM-DD",
                                hintStyle: TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w500,
                                    color: Theme.of(context).primaryColor)),
                            onTap: () {
                              showDatePicker(
                                context: context,
                                initialDate: dueDate ?? DateTime.now(),
                                firstDate: DateTime(1900),
                                lastDate: DateTime(2030),
                              ).then((DateTime? value) {
                                if (value != null) {
                                  // Update the selectedDate and the text field value
                                  setState(() {
                                    dueDate = value;
                                    _dueDateController.text =
                                        DateFormat('yyyy-MM-dd').format(value);
                                  });
                                }
                              });
                            },
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(
                      width: 10,
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Text("End Time"),
                        SizedBox(
                          width: 138,
                          child: TextFormField(
                            controller: _dueTimeController,
                            decoration: InputDecoration(
                                fillColor: ColorConstant.textbg,
                                filled: true,
                                enabledBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                focusedBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide: BorderSide(color: Colors.white),
                                ),
                                hintText: "00:00:00",
                                hintStyle: TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w500,
                                    color: Theme.of(context).primaryColor)),
                            readOnly: true,
                            onTap: () {
                              showTimePicker(
                                initialTime: TimeOfDay.now(),
                                context: context,
                              ).then((TimeOfDay? value) {
                                if (value != null) {
                                  // Update the selectedDate and the text field value
                                  setState(() {
                                    dueTime = value;
                                    DateTime parsedTime = DateFormat.Hm().parse(
                                        value.format(context).toString());
                                    _dueTimeController.text =
                                        DateFormat('HH:mm:ss')
                                            .format(parsedTime);
                                  });
                                }
                              });
                            },
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                const Text("Publish Type"),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 1,
                          groupValue: classType,
                          onChanged: (value) {
                            setState(() {
                              classType = value!;
                              if (classType == 1) {
                                fetchClasses();
                              }
                            });
                          },
                        ),
                        const Text(
                          "Class-Section",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 2,
                          groupValue: classType,
                          onChanged: (value) {
                            setState(() {
                              classType = value!;
                            });
                          },
                        ),
                        const Text(
                          "All",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                  ],
                ),
                classType == 1
                    ? InkWell(
                        onTap: () {
                          _showDialog();
                        },
                        child: Container(
                          width: double.infinity,
                          height: 40,
                          decoration: BoxDecoration(
                              border: Border.all(color: Colors.black38)),
                          padding: const EdgeInsets.symmetric(horizontal: 10),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Expanded(
                                child: Text(selectedClasses.isNotEmpty
                                    ? selectedClasses
                                        .map((c) => c.className)
                                        .join(', ')
                                    : 'Select Classes'),
                              ),
                              const Icon(Icons.arrow_drop_down),
                            ],
                          ),
                        ),
                      )
                    : Container(),
                const SizedBox(
                  height: 10,
                ),
                const Text("Publish To"),
                SingleChildScrollView(
                  scrollDirection: Axis.horizontal,
                  child: Row(
                    children: [
                      Checkbox(
                        value: student,
                        onChanged: (value) {
                          setState(() {
                            student = value!;
                          });
                        },
                      ),
                      const Text("Students"),
                      const SizedBox(
                        width: 5,
                      ),
                      Checkbox(
                        value: teacher,
                        onChanged: (value) {
                          setState(() {
                            teacher = value!;
                          });
                        },
                      ),
                      const Text("Teachers"),
                      const SizedBox(
                        width: 5,
                      ),
                      Checkbox(
                        value: parent,
                        onChanged: (value) {
                          setState(() {
                            parent = value!;
                          });
                        },
                      ),
                      const Text("Parents"),
                      const SizedBox(
                        width: 5,
                      ),
                      Checkbox(
                        value: staff,
                        onChanged: (value) {
                          setState(() {
                            staff = value!;
                          });
                        },
                      ),
                      const Text("Staff"),
                      const SizedBox(
                        width: 5,
                      ),
                    ],
                  ),
                ),
                const SizedBox(
                  height: 10,
                ),
                ElevatedButton(
                  onPressed: () {
                    // selectFile();
                    _pickImageDialog(context);
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor,
                    minimumSize: const Size(double.infinity, 40),
                  ),
                  child: const Text(
                    "CHOOSE ATTACHMENT FILE",
                    style: TextStyle(fontWeight: FontWeight.w500),
                  ),
                ),
                fileName != null && fileName!.isNotEmpty
                    ? Text(fileName.toString())
                    : Container(),
                const SizedBox(
                  height: 10,
                ),
                CheckboxListTile(
                  value: notification,
                  controlAffinity: ListTileControlAffinity.leading,
                  onChanged: (value) {
                    setState(() {
                      notification = value!;
                    });
                  },
                  title: const Text("Notify via Email"),
                ),
                const SizedBox(
                  height: 20,
                ),
                Center(
                  child: ElevatedButton(
                    onPressed: () {
                      String classes = jsonEncode(selectedClasses
                          .map((classes) => classes.classId)
                          .toList());
                      // print("clasess>>${selectedClasses.map((classes) => classes.classId).toList()}");

                      if (provider.isValid &&
                          _availableDateController.text.isNotEmpty &&
                          _availableTimeController.text.isNotEmpty &&
                          _dueDateController.text.isNotEmpty &&
                          _dueTimeController.text.isNotEmpty &&
                          classType != 0) {
                        Map<String, dynamic> requestBody = {
                          "title": provider.title.value.toString(),
                          "description": provider.description.value.toString(),
                          "start_date":
                              "${_availableDateController.text.toString()} ${_availableTimeController.text.toString()}",
                          "end_date":
                              "${_dueDateController.text.toString()} ${_dueTimeController.text.toString()}",
                          "type": classType == 1 ? "class" : "all",
                          "notification": notification ? "1" : "0",
                          "students": student ? "1" : "0",
                          "teachers": teacher ? "1" : "0",
                          "parents": parent ? "1" : "0",
                          "staffs": staff ? "1" : "0",
                        };

                        if (selectedClasses != null &&
                            selectedClasses.toString().isNotEmpty) {
                          requestBody["type_id"] = selectedClasses
                              .map((classes) => classes.classId)
                              .toList(); // Include attachment data in the request body
                        }
                        if (attachmentPath != null) {
                          requestBody["attachment"] =
                              attachmentPath; // Include attachment data in the request body
                        }
                        print(
                            "requestBody of POST Notice>>>${requestBody.toString()}");
                        context
                            .read<TeacherCalendarProvider>()
                            .createNotice(requestBody, fToast, context);
                      }
                    },
                    style: ElevatedButton.styleFrom(
                        backgroundColor: ColorConstant.btnColor,
                        minimumSize: const Size(double.infinity, 50),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        )),
                    child: const Text(
                      "Create Notice",
                      style: TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 18,
                          color: Colors.black),
                    ),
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
