import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/quiz/widget/markField.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/TeacherQuizResponse.dart';
import 'package:infotute_app/models/Teacher/lms/quiz/category/QuizCategoryResponse.dart';
import 'package:infotute_app/models/grade/GradeListResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/quiz/teacherQuizProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class CreateQuiz extends StatefulWidget {
  CreateQuiz(
      {Key? key,
      required this.section_id,
      required this.subject_id,
      required this.class_id,
      required this.isEditing,
      this.preFilledDetails})
      : super(key: key);
  String section_id;
  String class_id;
  String subject_id;
  final bool isEditing;
  final QuizList? preFilledDetails;

  @override
  CreateQuizState createState() => CreateQuizState();
}

class CreateQuizState extends State<CreateQuiz> {
  static List<Map<String, dynamic>?> alongWithList = [null];

  late FToast fToast;
  String selectedGradeScale = 'percentage';
  GradeList? selectedGrade;
  List<GradeList> dropdownGrade = [];
  List<CategoryList> dropdownCategory = [];
  List<CategoryList> selectedCategories = [];
  DateTime? availableDate;
  TimeOfDay? availableTime;
  DateTime? dueDate;
  TimeOfDay? dueTime;
  final TextEditingController _maxScoreController = TextEditingController();
  final TextEditingController _maxReAttemptController = TextEditingController();
  final TextEditingController _durationController = TextEditingController();
  final TextEditingController _availableDateController =
      TextEditingController();
  final TextEditingController _availableTimeController =
      TextEditingController();
  final TextEditingController _dueDateController = TextEditingController();
  final TextEditingController _dueTimeController = TextEditingController();
  final TextEditingController numeratorController = TextEditingController();
  final TextEditingController denominatorController = TextEditingController();

  bool enableSubmit = false;
  int scoreBased = 0;
  int partialScore = 0;
  int negativeScore = 0;
  int allowReattempt = 0;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchCategory();
    if (widget.isEditing && widget.preFilledDetails != null) {
      // Pre-fill the fields with the provided details

      context
          .read<TeacherQuizProvider>()
          .changeTitle("${widget.preFilledDetails!.name}");
      context
          .read<TeacherQuizProvider>()
          .changeDescription("${widget.preFilledDetails!.description}");
      scoreBased =
          widget.preFilledDetails!.scoreBased.toString() == "1" ? 1 : 2;
      partialScore =
          widget.preFilledDetails!.partialScore.toString() == "1" ? 1 : 2;
      negativeScore =
          widget.preFilledDetails!.negativeScore.toString() == "1" ? 1 : 2;
      numeratorController.text =
          widget.preFilledDetails!.negativePointNumerator.toString();
      denominatorController.text =
          widget.preFilledDetails!.negativePointDenomenator.toString();
      _maxScoreController.text = widget.preFilledDetails!.maxScore.toString();
      _maxReAttemptController.text =
          widget.preFilledDetails!.maxReattempt.toString();
      _availableDateController.text =
          widget.preFilledDetails!.startDate.toString();
      _availableTimeController.text =
          widget.preFilledDetails!.startTime.toString();
      _dueDateController.text = widget.preFilledDetails!.endDate.toString();
      _dueTimeController.text = widget.preFilledDetails!.endTime.toString();
      _durationController.text = widget.preFilledDetails!.duration.toString();
      selectedGradeScale =
          widget.preFilledDetails!.gradeScale!.type.toString().toLowerCase();
      // selectedCategories = widget.preFilledDetails!.categories!.cast<CategoryList>().toList();

      // enableSubmit = widget.preFilledDetails!.enableSubmitAfterEnd.toString() == "0" ? false : true;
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
    }
    super.initState();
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

  void fetchCategory() async {
    QuizCategoryResponse? response = await context
        .read<TeacherQuizProvider>()
        .getQuizCategory(widget.class_id, widget.subject_id, fToast, context);

    // Check if categories are available
    if (response != null) {
      dropdownCategory = response.categoryList!;
      setState(() {});
    }
  }

  void _showDialog() {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text('Select Categories'),
          content: StatefulBuilder(
            builder: (BuildContext context, StateSetter setState){
              return Column(
                mainAxisSize: MainAxisSize.min,
                children: dropdownCategory.map((CategoryList category) {
                  return CheckboxListTile(
                    title: Text(category.title.toString()),
                    value: selectedCategories.contains(category),
                    onChanged: (bool? value) {
                      setState(() {
                        if (value!) {
                          selectedCategories.add(category);
                        } else {
                          selectedCategories.remove(category);
                        }
                      });
                    },
                  );
                }).toList(),
              );
            },
          ),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.of(context).pop();
                setState(() {

                });
              },
              child: const Text('Save'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherQuizProvider>();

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
                  initialValue: provider.titleText,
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
                    context.read<TeacherQuizProvider>().changeTitle(value);
                  },
                ),
                const SizedBox(
                  height: 10,
                ),
                const Text("Content Description"),
                TextFormField(
                  initialValue: provider.descriptionText,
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
                        .read<TeacherQuizProvider>()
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
                          width: 155,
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
                          width: 120,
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
                          width: 155,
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
                          width: 120,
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
                          const Text("Partial Score"),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceAround,
                            children: [
                              Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Radio(
                                    value: 1,
                                    groupValue: partialScore,
                                    onChanged: (value) {
                                      setState(() {
                                        partialScore = value!;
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
                                    groupValue: partialScore,
                                    onChanged: (value) {
                                      setState(() {
                                        partialScore = value!;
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
                        ],
                      )
                    : Container(),
                partialScore == 1
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          const Text("Negative Score"),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceAround,
                            children: [
                              Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Radio(
                                    value: 1,
                                    groupValue: negativeScore,
                                    onChanged: (value) {
                                      setState(() {
                                        negativeScore = value!;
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
                                    groupValue: negativeScore,
                                    onChanged: (value) {
                                      setState(() {
                                        negativeScore = value!;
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
                        ],
                      )
                    : Container(),
                negativeScore == 1
                    ? Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const SizedBox(
                            height: 10,
                          ),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Column(
                                crossAxisAlignment: CrossAxisAlignment.end,
                                children: [
                                  const Text("Negative Point Numerator"),
                                  SizedBox(
                                    width: 50,
                                    child: TextFormField(
                                      controller: numeratorController,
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
                                      onChanged: (value) {},
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(
                                width: 10,
                              ),
                              // Image.asset("assets/icons/divide.png",fit: BoxFit.cover,height: 50,),
                              /* Container(
                          width: 3,
                          height: 50,
                          color: Colors.black54,
                        ),*/
                              Expanded(
                                flex: 3,
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const Text("Negative Point Denominator"),
                                    SizedBox(
                                      width: 50,
                                      child: TextFormField(
                                        controller: denominatorController,
                                        keyboardType: TextInputType.number,
                                        decoration: InputDecoration(
                                          fillColor: ColorConstant.textbg,
                                          filled: true,
                                          enabledBorder:
                                              const OutlineInputBorder(
                                            borderRadius: BorderRadius.all(
                                                Radius.circular(10)),
                                            borderSide:
                                                BorderSide(color: Colors.white),
                                          ),
                                          focusedBorder:
                                              const OutlineInputBorder(
                                            borderRadius: BorderRadius.all(
                                                Radius.circular(10)),
                                            borderSide:
                                                BorderSide(color: Colors.white),
                                          ),
                                        ),
                                        onChanged: (value) {},
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ],
                      )
                    : Container(),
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
                const Text("Select Grade Scale Type"),
                DropdownButton(
                  value: selectedGradeScale,
                  hint: const Text('Select Grade Scale'),
                  elevation: 0,
                  underline: Container(),
                  isExpanded: true,
                  items: <String>['percentage', 'grade'].map((String value) {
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
                InkWell(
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
                          child: Text(selectedCategories.isNotEmpty
                              ? selectedCategories
                                  .map((c) => c.title)
                                  .join(', ')
                              : 'Select Category'),
                        ),
                        const Icon(Icons.arrow_drop_down),
                      ],
                    ),
                  ),
                ),
                const SizedBox(
                  height: 10,
                ),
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
                const Text("Quiz Duration(In mins)"),
                TextFormField(
                  controller: _durationController,
                  keyboardType: TextInputType.number,
                  decoration: InputDecoration(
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
                  onChanged: (value) {},
                ),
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
                const Row(
                  children: [
                    Text("Mark"),
                    SizedBox(
                      width: 10,
                    ),
                    Text("Required_Question"),
                    SizedBox(
                      width: 10,
                    ),
                    Text("Total_Question"),
                  ],
                ),
                ..._getAlongWith(),
                const SizedBox(
                  height: 20,
                ),
                Center(
                  child: ElevatedButton(
                    onPressed: () {
                      String alongWithListString = jsonEncode(alongWithList);
                      String category = jsonEncode(selectedCategories
                          .map((category) => category.id)
                          .toList());

                      if (provider.isValid &&
                          _availableDateController.text.isNotEmpty &&
                          _availableTimeController.text.isNotEmpty &&
                          _dueDateController.text.isNotEmpty &&
                          _dueTimeController.text.isNotEmpty &&
                          scoreBased != 0 &&
                          enableSubmit != null &&
                          selectedGradeScale.isNotEmpty &&
                          selectedCategories.isNotEmpty &&
                          _durationController.text.isNotEmpty &&
                          alongWithList.isNotEmpty &&
                          allowReattempt != null) {
                        Map<String, dynamic> requestBody = {
                          "quiztitle": provider.title.value.toString(),
                          "quizdescription":
                              provider.description.value.toString(),
                          "score_based": scoreBased == 1 ? "1" : "0",
                          "partial_score": partialScore == 1 ? "1" : "0",
                          "total_score":
                              scoreBased == 1 && partialScore == 1 ? "2" : "1",
                          "negative_score": negativeScore == 1 ? "1" : "0",
                          "negative_point_numerator":
                              numeratorController.text.toString().isNotEmpty
                                  ? numeratorController.text.toString()
                                  : "0",
                          "negative_point_denomenator":
                              denominatorController.text.toString().isNotEmpty
                                  ? denominatorController.text.toString()
                                  : "0",
                          "available_date":
                              _availableDateController.text.toString(),
                          "available_time":
                              _availableTimeController.text.toString(),
                          "till_date": _dueDateController.text.toString(),
                          "till_time": _dueTimeController.text.toString(),
                          "grade_scale_type": selectedGradeScale,
                          "distribution": alongWithListString,
                          "categories": category,
                          "enable_submit_after_due": enableSubmit ? "1" : "0",
                          "attempt_limit": allowReattempt == 1
                              ? _maxReAttemptController.text.toString()
                              : "0",
                          "duration": _durationController.text.toString()
                        };

                        if (selectedGrade != null &&
                            selectedGrade.toString().isNotEmpty) {
                          requestBody["grade_scale_id"] = selectedGrade!
                              .id; // Include attachment data in the request body
                        }

                        print(
                            "requestBody of POST Homework>>>${requestBody.toString()}");

                        context.read<TeacherQuizProvider>().createQuiz(
                            widget.section_id,
                            widget.subject_id,
                            requestBody,
                            fToast,
                            context);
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

  List<Widget> _getAlongWith() {
    List<Widget> alongWithTextFieldsList = [];
    for (int i = 0; i < alongWithList.length; i++) {
      alongWithTextFieldsList.add(Padding(
        padding: const EdgeInsets.symmetric(vertical: 8.0),
        child: Row(
          children: [
            Expanded(child: AlongWithMarkFields(i)),
            const SizedBox(
              width: 16,
            ),
            // we need add button at last friends row only
            _addRemoveButton(i == alongWithList.length - 1, i),
          ],
        ),
      ));
    }
    return alongWithTextFieldsList;
  }

  Widget _addRemoveButton(bool add, int index) {
    return InkWell(
      onTap: () {
        if (add) {
          // add new text-fields at the top of all friends textfields
          alongWithList.insert(index + 1, null);
        } else {
          alongWithList.removeAt(index);
        }
        setState(() {});
      },
      child: Container(
        width: 30,
        height: 30,
        decoration: BoxDecoration(
          color: (add) ? Colors.green : Colors.red,
          borderRadius: BorderRadius.circular(20),
        ),
        child: Icon(
          (add) ? Icons.add : Icons.remove,
          color: Colors.white,
        ),
      ),
    );
  }
}
