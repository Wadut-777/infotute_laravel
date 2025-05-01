import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class StaffCalendarCreateHolidayScreen extends StatefulWidget {
  const StaffCalendarCreateHolidayScreen({Key? key}) : super(key: key);

  @override
  State<StaffCalendarCreateHolidayScreen> createState() =>
      _StaffCalendarCreateHolidayScreenState();
}

class _StaffCalendarCreateHolidayScreenState
    extends State<StaffCalendarCreateHolidayScreen> {
  late FToast fToast;
  bool student = false;
  bool teacher = false;
  bool staff = false;
  DateTime? availableDate;
  DateTime? dueDate;

  final TextEditingController _availableDateController =
      TextEditingController();
  final TextEditingController _dueDateController = TextEditingController();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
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
                    context.read<TeacherCalendarProvider>().changeTitle(value);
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
                  ],
                ),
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
                  height: 20,
                ),
                Center(
                  child: ElevatedButton(
                    onPressed: () {
                      if (provider.isValid &&
                          _availableDateController.text.toString().isNotEmpty &&
                          _dueDateController.text.toString().isNotEmpty) {
                        Map<String, dynamic> requestBody = {
                          "title": provider.title.value.toString(),
                          "description": provider.description.value.toString(),
                          "date": _availableDateController.text.toString(),
                          "end_date": _dueDateController.text.toString(),
                          "staff": staff ? "1" : "0",
                          "teacher": teacher ? "1" : "0",
                          "student": student ? "1" : "0",
                        };
                        print(
                            "create holiday requestBody>>${requestBody.toString()}");
                        context
                            .read<TeacherCalendarProvider>()
                            .createHoliday(requestBody, fToast, context);
                      }
                      refresh = true;
                      setState(() {});
                    },
                    style: ElevatedButton.styleFrom(
                        backgroundColor: ColorConstant.btnColor,
                        minimumSize: const Size(double.infinity, 50),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(25),
                        )),
                    child: const Text(
                      "Create Holiday",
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
