import 'dart:io';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/homework/TeacherHomeworkResponse.dart';
import 'package:infotute_app/models/fileType/FileTypeResponse.dart';
import 'package:infotute_app/models/grade/GradeListResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/homework/teacherHomeworkProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class CreateHomework extends StatefulWidget {
  CreateHomework(
      {Key? key,
      required this.section_id,
      required this.subject_id,
      required this.isEditing,
      this.preFilledDetails})
      : super(key: key);
  String section_id;
  String subject_id;
  final bool isEditing;
  final Homeworks? preFilledDetails;

  @override
  State<CreateHomework> createState() => _CreateHomeworkState();
}

class _CreateHomeworkState extends State<CreateHomework> {
  late FToast fToast;
  String selectedGradeScale = 'percentage';
  GradeList? selectedGrade;
  List<GradeList> dropdownGrade = [];
  int onlineSubmit = 0;
  FileTypeResponse? fileTypeResponse;
  DateTime? availableDate;
  TimeOfDay? availableTime;
  DateTime? dueDate;
  TimeOfDay? dueTime;
  TextEditingController _wordLimitController = TextEditingController();
  TextEditingController _fileSizeController = TextEditingController();
  TextEditingController _attachmentController = TextEditingController();
  TextEditingController _maxScoreController = TextEditingController();
  TextEditingController _maxReAttemptController = TextEditingController();
  TextEditingController _availableDateController = TextEditingController();
  TextEditingController _availableTimeController = TextEditingController();
  TextEditingController _dueDateController = TextEditingController();
  TextEditingController _dueTimeController = TextEditingController();

  bool enableSubmit = false;
  int scoreBased = 0;
  int allowReattempt = 0;
  Map<String, bool>? checkboxValues = {};
  File? file;
  String? fileName;
  String filePath = '';
  String? attachmentPath;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    if (widget.isEditing && widget.preFilledDetails != null) {
      // Pre-fill the fields with the provided details

      context
          .read<TeacherHomeworkProvider>()
          .changeTitle("${widget.preFilledDetails!.title}");
      context
          .read<TeacherHomeworkProvider>()
          .changeDescription("${widget.preFilledDetails!.description}");
      _wordLimitController.text =
          widget.preFilledDetails!.submitDetail!.wordLimit.toString() ?? '';
      onlineSubmit =
          widget.preFilledDetails!.submitType.toString() == "online" ? 1 : 2;
      _fileSizeController.text =
          widget.preFilledDetails!.submitDetail!.fileSize.toString();
      _attachmentController.text =
          widget.preFilledDetails!.submitDetail!.maxAttachment.toString();
      enableSubmit =
          widget.preFilledDetails!.enableSubmitAfterEnd.toString() == "0"
              ? false
              : true;
      _maxScoreController.text = widget.preFilledDetails!.maxScore.toString();
      selectedGradeScale =
          widget.preFilledDetails!.gradeScale!.type.toString().toLowerCase();
      // selectedGradeScale == 'grade' ? selectedGrade!.name = widget.preFilledDetails!.gradeScale!.name.toString() : '';
      scoreBased = widget.preFilledDetails!.maxScore.toString().isNotEmpty &&
              widget.preFilledDetails!.maxScore != null
          ? 1
          : 0;
      // selectedGrade!.name = widget.preFilledDetails!.gradeScale!.name.toString();
      allowReattempt =
          widget.preFilledDetails!.maxReattempt.toString() == "1" ? 1 : 2;
      if (widget.preFilledDetails!.gradeScale!.type.toString() == 'grade' &&
          widget.preFilledDetails!.gradeScale != null &&
          widget.preFilledDetails!.gradeScale!.name.toString() != null) {
        print("if");
        // Find the matching GradeList from dropdownGrade based on grade_scale_id
        String preFilledGradeName =
            widget.preFilledDetails!.gradeScale!.name.toString();
        print("preFilledGradeName>>$preFilledGradeName");
        GradeList? preFilledGrade;
        try {
          fetchGrades().then((value) {
            preFilledGrade = dropdownGrade
                .firstWhere((grade) => grade.name == preFilledGradeName);
            print("preFilledGrade tr>>${preFilledGrade!.name}");
          });
          setState(() {
            selectedGrade = preFilledGrade;
            print("selectedGrade>>>$selectedGrade");
          });
        } catch (e) {
          // Handle the case when no matching grade is found
          print('No matching grade found: $e');
          preFilledGrade = null; // Set to null or provide a default value
        }
      }
      _availableDateController.text =
          widget.preFilledDetails!.startDate.toString();
      _availableTimeController.text =
          widget.preFilledDetails!.startTime.toString();
      _dueDateController.text = widget.preFilledDetails!.endDate.toString();
      _dueTimeController.text = widget.preFilledDetails!.endTime.toString();
      if (onlineSubmit == 2) {
        fetchFileType().then((value) {
          fileTypeResponse = value;
        });
      }
    }
    super.initState();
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

  Future<GradeListResponse?> fetchGrades() async {
    GradeListResponse? response =
        await context.read<TeacherLmsProvider>().getGradeList(context, fToast);

    // Check if categories are available
    if (response != null) {
      dropdownGrade = response.gradeList!;
      setState(() {});
    }
    return response;
  }

  Future<FileTypeResponse?> fetchFileType() async {
    FileTypeResponse? response =
        await context.read<TeacherLmsProvider>().getFileType(context, fToast);
    return response;
  }

  List<Widget> getFileTypeCheckBoxOptions() {
    print("checkboxmethod");
    List<Widget> checkboxes = [];

    // Assuming fileTypeResponse is the variable that holds the response
    if (fileTypeResponse != null && fileTypeResponse!.fileTypeList != null) {
      for (var fileType in fileTypeResponse!.fileTypeList!) {
        // print("checkboxmethod>>>${widget.preFilledDetails!.submitDetail!.fileType!.contains(fileType.fileType)}");

        bool isPreFilled = false;
        if (widget.isEditing && widget.preFilledDetails != null) {
          isPreFilled = widget.preFilledDetails!.submitDetail!.fileType!
              .contains(fileType.fileType);
          // print("is prefilled>>${isPreFilled}");
        }
        checkboxes.add(
          Row(
            children: [
              Checkbox(
                value: checkboxValues![fileType.id] ?? isPreFilled,
                onChanged: (value) {
                  setState(() {
                    checkboxValues![fileType.id!] = value!;
                    print("checkbox value>>>${checkboxValues![fileType.id!]}");
                    print(
                        "checkbox value>>>${checkboxValues![fileType.fileType.toString()]}");
                  });
                },
              ),
              Text(fileType.fileType.toString()),
            ],
          ),
        );
      }
    }
    return checkboxes;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherHomeworkProvider>();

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
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text("Title"),
                TextFormField(
                  // initialValue: provider.titleText,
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
                    context.read<TeacherHomeworkProvider>().changeTitle(value);
                  },
                ),
                const SizedBox(
                  height: 10,
                ),
                const Text("Content Description"),
                TextFormField(
                  // initialValue: provider.descriptionText,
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
                        .read<TeacherHomeworkProvider>()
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
                        const Text("Available Date"),
                        SizedBox(
                          width: 140,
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
                        const Text("Available Time"),
                        SizedBox(
                          width: 135,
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
                        const Text("Due Date"),
                        SizedBox(
                          width: 140,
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
                        const Text("Due Time"),
                        SizedBox(
                          width: 135,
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
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 1,
                          groupValue: onlineSubmit,
                          onChanged: (value) {
                            setState(() {
                              onlineSubmit = value!;
                            });
                          },
                        ),
                        const Text(
                          "Online Submit",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 2,
                          groupValue: onlineSubmit,
                          onChanged: (value) {
                            setState(() {
                              onlineSubmit = value!;
                              if (onlineSubmit == 2) {
                                fetchFileType().then((value) {
                                  fileTypeResponse = value;
                                });
                              }
                            });
                          },
                        ),
                        const Text(
                          "File_upload",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                  ],
                ),
                onlineSubmit == 1
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          const Text("Word Limit"),
                          TextFormField(
                            keyboardType: TextInputType.number,
                            controller: _wordLimitController,
                            decoration: InputDecoration(
                              fillColor: ColorConstant.textbg,
                              filled: true,
                              hintText: "10",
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
                            ),
                            onChanged: (value) {},
                          ),
                        ],
                      )
                    : onlineSubmit == 2
                        ? Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Column(
                                mainAxisSize: MainAxisSize.min,
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  const Text("File Size"),
                                  SizedBox(
                                    width: 120,
                                    child: TextFormField(
                                      controller: _fileSizeController,
                                      keyboardType: TextInputType.number,
                                      decoration: InputDecoration(
                                        fillColor: ColorConstant.textbg,
                                        filled: true,
                                        enabledBorder: const OutlineInputBorder(
                                          borderRadius: BorderRadius.all(
                                              Radius.circular(10)),
                                          borderSide:
                                              BorderSide(color: Colors.white),
                                        ),
                                        focusedBorder: const OutlineInputBorder(
                                          borderRadius: BorderRadius.all(
                                              Radius.circular(10)),
                                          borderSide:
                                              BorderSide(color: Colors.white),
                                        ),
                                      ),
                                      onTap: () {},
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
                                  const Text("Max Attachment"),
                                  SizedBox(
                                    width: 155,
                                    child: TextFormField(
                                      controller: _attachmentController,
                                      decoration: InputDecoration(
                                        fillColor: ColorConstant.textbg,
                                        filled: true,
                                        hintText: "2",
                                        enabledBorder: const OutlineInputBorder(
                                          borderRadius: BorderRadius.all(
                                              Radius.circular(10)),
                                          borderSide:
                                              BorderSide(color: Colors.white),
                                        ),
                                        focusedBorder: const OutlineInputBorder(
                                          borderRadius: BorderRadius.all(
                                              Radius.circular(10)),
                                          borderSide:
                                              BorderSide(color: Colors.white),
                                        ),
                                      ),
                                      onTap: () {},
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          )
                        : Container(),
                const SizedBox(
                  height: 10,
                ),
                const Text("Score Based"),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 1,
                          groupValue: scoreBased,
                          onChanged: (value) {
                            setState(() {
                              scoreBased = value!;
                            });
                          },
                        ),
                        const Text(
                          "Yes",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 2,
                          groupValue: scoreBased,
                          onChanged: (value) {
                            setState(() {
                              scoreBased = value!;
                            });
                          },
                        ),
                        const Text(
                          "No",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                  ],
                ),
                scoreBased == 1
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          const Text("Max Score"),
                          TextFormField(
                            controller: _maxScoreController,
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
                            ),
                            onChanged: (value) {},
                          ),
                        ],
                      )
                    : Container(),
                const SizedBox(
                  height: 10,
                ),
                Row(
                  children: [
                    Checkbox(
                      value: enableSubmit,
                      onChanged: (value) {
                        setState(() {
                          enableSubmit = value!;
                        });
                      },
                    ),
                    const Text(
                      "Enable Submit After Due",
                      style: TextStyle(fontSize: 16),
                    ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                onlineSubmit == 2
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          const Text("Allowed File Type"),
                          SingleChildScrollView(
                            scrollDirection: Axis.horizontal,
                            child: Row(
                              children: getFileTypeCheckBoxOptions(),
                            ),
                          ),
                        ],
                      )
                    : Container(),
                const Text("Select Grade Scale Type"),
                DropdownButton(
                  value: selectedGradeScale,
                  hint: const Text('Select Grade Scale'),
                  elevation: 0,
                  underline: Container(),
                  isExpanded: true,
                  items:
                      <String>['percentage', 'grade', ''].map((String value) {
                    return DropdownMenuItem<String>(
                      value: value,
                      child: Text(value),
                    );
                  }).toList(),
                  onChanged: (value) {
                    setState(() {
                      selectedGradeScale = value!;
                      if (selectedGradeScale == 'grade') {
                        fetchGrades();
                      }
                    });
                  },
                ),
                const SizedBox(
                  height: 10,
                ),
                selectedGradeScale == 'grade'
                    ? Column(
                        children: [
                          DropdownButton<GradeList>(
                            value: selectedGrade,
                            hint: const Text('Select Grade Type'),
                            elevation: 0,
                            underline: Container(),
                            isExpanded: true,
                            items: dropdownGrade.map((GradeList grade) {
                                  return DropdownMenuItem<GradeList>(
                                    value: grade,
                                    child: Text(grade.name.toString()),
                                  );
                                }).toList() ??
                                [],
                            onChanged: (GradeList? value) {
                              setState(() {
                                selectedGrade = value!;
                              });
                            },
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                        ],
                      )
                    : Container(),
                const Text("Allow Reattempt"),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 1,
                          groupValue: allowReattempt,
                          onChanged: (value) {
                            setState(() {
                              allowReattempt = value!;
                            });
                          },
                        ),
                        const Text(
                          "Yes",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                    Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Radio(
                          value: 2,
                          groupValue: allowReattempt,
                          onChanged: (value) {
                            setState(() {
                              allowReattempt = value!;
                            });
                          },
                        ),
                        const Text(
                          "No",
                          style: TextStyle(fontSize: 16),
                        )
                      ],
                    ),
                  ],
                ),
                allowReattempt == 1
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          const Text("Maximum ReAttempts"),
                          TextFormField(
                            controller: _maxReAttemptController,
                            keyboardType: TextInputType.number,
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
                            ),
                            onChanged: (value) {},
                          ),
                        ],
                      )
                    : Container(),
                const SizedBox(
                  height: 10,
                ),
                ElevatedButton(
                  onPressed: () {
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
                const SizedBox(
                  height: 10,
                ),
                fileName.toString().isNotEmpty && fileName != null
                    ? Text(fileName.toString())
                    : Container(),
                const SizedBox(
                  height: 20,
                ),
                Center(
                  child: ElevatedButton(
                    onPressed: () {
                      List<String> selectedFileTypes = [];
                      if (onlineSubmit == 2) {
                        // Assuming fileTypeResponse is the variable that holds the response
                        if (fileTypeResponse != null &&
                            fileTypeResponse!.fileTypeList != null) {
                          for (var fileType
                              in fileTypeResponse!.fileTypeList!) {
                            // Assuming checkboxValues is a List<bool> that stores the checkbox values
                            if (checkboxValues![fileType.id] == true) {
                              selectedFileTypes.add(fileType.id.toString());
                            }
                          }
                        }
                        // Make the API request with the selectedFileTypes
                        print("save checkboxes$selectedFileTypes");
                      }
                      String fileTypes = selectedFileTypes.join(',');
                      print("file type>>>>${fileTypes.toString()}");

                      if (provider.isValid &&
                          _availableDateController.text.isNotEmpty &&
                          _availableTimeController.text.isNotEmpty &&
                          _dueDateController.text.isNotEmpty &&
                          _dueTimeController.text.isNotEmpty &&
                          onlineSubmit != null &&
                          enableSubmit != null &&
                          selectedGradeScale.isNotEmpty &&
                          allowReattempt != null) {
                        Map<String, dynamic> requestBody = {
                          "title": provider.title.value.toString(),
                          "description": provider.description.value.toString(),
                          "word_limit":
                              _wordLimitController.text.toString().isNotEmpty
                                  ? _wordLimitController.text.toString()
                                  : "0",
                          "file_upload": onlineSubmit == 2 ? "1" : "0",
                          "file_size":
                              _fileSizeController.text.toString().isNotEmpty
                                  ? _fileSizeController.text.toString()
                                  : "0",
                          "max_attachment":
                              _attachmentController.text.toString().isNotEmpty
                                  ? _attachmentController.text.toString()
                                  : "0",
                          "enable_submit_after_due": enableSubmit ? "1" : "0",
                          "online_submit": onlineSubmit == 1 ? "1" : "0",
                          "score": scoreBased == 1
                              ? _maxScoreController.text.toString()
                              : "0",
                          "available_date": _availableDateController.text,
                          "available_time": _availableTimeController.text,
                          "due_date": _dueDateController.text,
                          "due_time": _dueTimeController.text,
                          "grade_scale_type": selectedGradeScale,
                          "file_type": fileTypes,
                          "attempt_limit": allowReattempt == 1 ? "1" : "0",
                          "score_based": scoreBased == 1 ? "1" : "0",
                        };
                        if (attachmentPath != null) {
                          requestBody["attachment"] =
                              attachmentPath; // Include attachment data in the request body
                        }
                        if (selectedGrade != null &&
                            selectedGrade.toString().isNotEmpty) {
                          requestBody["grade_scale_id"] = selectedGrade!
                              .id; // Include attachment data in the request body
                        }
                        print(
                            "requestBody of POST Homework>>>${requestBody.toString()}");
                        if (widget.isEditing) {
                          context.read<TeacherHomeworkProvider>().editHomework(
                              widget.section_id,
                              widget.subject_id,
                              widget.preFilledDetails!.id.toString(),
                              requestBody,
                              fToast,
                              context);
                        } else {
                          context
                              .read<TeacherHomeworkProvider>()
                              .createHomework(
                                  widget.section_id,
                                  widget.subject_id,
                                  requestBody,
                                  fToast,
                                  context);
                        }
                        refresh = true;
                        setState(() {});
                      } else {
                        print("plz fill all value");
                        ToastUtils.showToast("Fill all Detail", fToast);
                      }
                    },
                    style: ElevatedButton.styleFrom(
                        backgroundColor: ColorConstant.btnColor,
                        minimumSize: const Size(double.infinity, 50),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        )),
                    child: Text(
                      widget.isEditing ? "Edit" : "Assign",
                      style: const TextStyle(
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
