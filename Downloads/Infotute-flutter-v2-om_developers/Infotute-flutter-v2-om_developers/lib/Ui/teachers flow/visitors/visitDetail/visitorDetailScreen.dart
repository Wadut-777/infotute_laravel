import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/visitor/TeacherVisitorResponse.dart';
import 'package:infotute_app/provider/teacher/visitor/teacherVisitorProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class VisitorDetailScreen extends StatefulWidget {
  VisitorDetailScreen({Key? key, required this.visitor}) : super(key: key);
  VisitorsList visitor;

  @override
  State<VisitorDetailScreen> createState() => _VisitorDetailScreenState();
}

class _VisitorDetailScreenState extends State<VisitorDetailScreen> {
  late FToast fToast;
  int changeTime = 0;
  DateTime? selectedFromDate;
  TimeOfDay? availableTime;
  String selectedGradeScale = '';
  TextEditingController dateController = TextEditingController();
  TextEditingController timeController = TextEditingController();
  bool loadingVisit = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    selectedGradeScale = widget.visitor.status.toString();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Dialog(
        backgroundColor: Colors.transparent,
        insetPadding: const EdgeInsets.symmetric(horizontal: 16),
        child: StatefulBuilder(
          builder: (context, setstate) {
            return Container(
              height: MediaQuery.of(context).size.height * 1 / 1.3,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(20),
                color: const Color(0xffD6D6D6),
              ),
              child: SingleChildScrollView(
                child: Column(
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
                            'Visit Details',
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
                      padding: const EdgeInsets.fromLTRB(20, 15, 10, 10),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Center(
                            child: Container(
                              height: 150,
                              width: 150,
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(15),
                                image: widget.visitor.image != null &&
                                        widget.visitor.image
                                            .toString()
                                            .isNotEmpty
                                    ? DecorationImage(
                                        image: NetworkImage(
                                            widget.visitor.image.toString()),
                                        fit: BoxFit.cover,
                                        alignment: Alignment.center)
                                    : DecorationImage(
                                        image:
                                            AssetImage(ImageConstant.teacher)),
                              ),
                            ),
                          ),
                          SizedBox(
                            height: 10,
                          ),
                          const Text("Visitor No.",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.visitorNumber.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Username",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.name.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Email",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.email.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Phone",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.phone.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Coming From",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.comingFrom.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Meeting",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.meetTo!.name.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Representing",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.representing.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Along With",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.alongWithName!.isEmpty
                                ? "abc"
                                : widget.visitor.alongWithName![0].name
                                    .toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Visit Time",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.visitTime.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Change Visit Time?",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Row(
                            mainAxisAlignment: MainAxisAlignment.start,
                            children: [
                              Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Radio(
                                    value: 1,
                                    groupValue: changeTime,
                                    onChanged: (value) {
                                      setState(() {
                                        changeTime = value!;
                                      });
                                    },
                                  ),
                                  const Text(
                                    "Yes",
                                    style: TextStyle(fontSize: 16),
                                  )
                                ],
                              ),
                              const SizedBox(
                                width: 30,
                              ),
                              Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Radio(
                                    value: 2,
                                    groupValue: changeTime,
                                    onChanged: (value) {
                                      setState(() {
                                        changeTime = value!;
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
                          changeTime == 1
                              ? Column(
                                  children: [
                                    const SizedBox(
                                      height: 10,
                                    ),
                                    Row(
                                      mainAxisAlignment:
                                          MainAxisAlignment.spaceBetween,
                                      children: [
                                        Column(
                                          mainAxisSize: MainAxisSize.min,
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            const Text("Visit Date"),
                                            SizedBox(
                                              width: 160,
                                              child: TextFormField(
                                                controller: dateController,
                                                readOnly: true,
                                                decoration: InputDecoration(
                                                    fillColor:
                                                        ColorConstant.textbg,
                                                    filled: true,
                                                    enabledBorder:
                                                        const OutlineInputBorder(
                                                      borderRadius:
                                                          BorderRadius.all(
                                                              Radius.circular(
                                                                  10)),
                                                      borderSide: BorderSide(
                                                          color: Colors.white),
                                                    ),
                                                    focusedBorder:
                                                        const OutlineInputBorder(
                                                      borderRadius:
                                                          BorderRadius.all(
                                                              Radius.circular(
                                                                  10)),
                                                      borderSide: BorderSide(
                                                          color: Colors.white),
                                                    ),
                                                    hintText: "YYYY-MM-DD",
                                                    hintStyle: TextStyle(
                                                        fontSize: 16,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Theme.of(context)
                                                            .primaryColor)),
                                                onTap: () {
                                                  showDatePicker(
                                                    context: context,
                                                    initialDate:
                                                        selectedFromDate ??
                                                            DateTime.now(),
                                                    firstDate: DateTime(1900),
                                                    lastDate: DateTime(2030),
                                                  ).then((DateTime? value) {
                                                    if (value != null) {
                                                      // Update the selectedDate and the text field value
                                                      setState(() {
                                                        selectedFromDate =
                                                            value;
                                                        dateController
                                                            .text = DateFormat(
                                                                'yyyy-MM-dd')
                                                            .format(value);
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
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          mainAxisSize: MainAxisSize.min,
                                          children: [
                                            const Text("Visit Time"),
                                            SizedBox(
                                              width: 120,
                                              child: TextFormField(
                                                controller: timeController,
                                                decoration: InputDecoration(
                                                    fillColor:
                                                        ColorConstant.textbg,
                                                    filled: true,
                                                    enabledBorder:
                                                        const OutlineInputBorder(
                                                      borderRadius:
                                                          BorderRadius.all(
                                                              Radius.circular(
                                                                  10)),
                                                      borderSide: BorderSide(
                                                          color: Colors.white),
                                                    ),
                                                    focusedBorder:
                                                        const OutlineInputBorder(
                                                      borderRadius:
                                                          BorderRadius.all(
                                                              Radius.circular(
                                                                  10)),
                                                      borderSide: BorderSide(
                                                          color: Colors.white),
                                                    ),
                                                    hintText: "00:00:00",
                                                    hintStyle: TextStyle(
                                                        fontSize: 16,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Theme.of(context)
                                                            .primaryColor)),
                                                readOnly: true,
                                                onTap: () {
                                                  showTimePicker(
                                                    initialTime:
                                                        TimeOfDay.now(),
                                                    context: context,
                                                  ).then((TimeOfDay? value) {
                                                    if (value != null) {
                                                      // Update the selectedDate and the text field value
                                                      setState(() {
                                                        availableTime = value;
                                                        DateTime parsedTime =
                                                            DateFormat.Hm()
                                                                .parse(value
                                                                    .format(
                                                                        context)
                                                                    .toString());
                                                        timeController
                                                            .text = DateFormat(
                                                                'HH:mm:ss')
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
                                  ],
                                )
                              : Container(),
                          const SizedBox(
                            height: 20,
                          ),
                          const Text("Status",
                              style: TextStyle(
                                  fontWeight: FontWeight.w700,
                                  fontSize: 18,
                                  color: Colors.black)),
                          const SizedBox(
                            height: 3,
                          ),
                          Text(
                            widget.visitor.status.toString(),
                            style: const TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.grey),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          const Text("Change Visit Status"),
                          Container(
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(10),
                            ),
                            padding: const EdgeInsets.symmetric(horizontal: 8),
                            child: DropdownButton(
                              value: selectedGradeScale,
                              hint: const Text('Select Grade Scale'),
                              elevation: 0,
                              underline: Container(),
                              isExpanded: true,
                              items: <String>[
                                'pending',
                                'approved',
                                'cancelled',
                                'check_out',
                                'check_in'
                              ].map((String value) {
                                return DropdownMenuItem<String>(
                                  value: value,
                                  child: Text(value),
                                );
                              }).toList(),
                              onChanged: (value) {
                                setState(() {
                                  selectedGradeScale = value!;
                                });
                              },
                            ),
                          ),
                          const SizedBox(
                            height: 30,
                          ),
                          Padding(
                            padding:
                                const EdgeInsets.symmetric(horizontal: 18.0),
                            child: ElevatedButton(
                              onPressed: () {
                                loadingVisit = true;
                                context
                                    .read<TeacherVisitorProvider>()
                                    .getVisitor(fToast, context);
                                if (changeTime == 1) {
                                  if (dateController.text.isNotEmpty &&
                                      timeController.text.isNotEmpty) {
                                    Map requestBody = {
                                      "visit_time":
                                          "${dateController.text.toString()} ${timeController.text}",
                                      "status": selectedGradeScale,
                                    };
                                    if (kDebugMode) {
                                      print("requesBody>>$requestBody");
                                    }
                                    context
                                        .read<TeacherVisitorProvider>()
                                        .requestVisit(
                                            widget.visitor.visitorNumber
                                                .toString(),
                                            requestBody,
                                            fToast,
                                            context);
                                    refresh = true;
                                    context
                                        .read<TeacherVisitorProvider>()
                                        .getVisitor(fToast, context).then((value) {
                                      loadingVisit = false;
                                    });
                                    setstate(() {});
                                  }
                                } else if (selectedGradeScale.isNotEmpty) {
                                  Map requestBody = {
                                    "status": selectedGradeScale,
                                  };
                                  if (kDebugMode) {
                                    print("requestBody>>$requestBody");
                                  }
                                  context
                                      .read<TeacherVisitorProvider>()
                                      .requestVisit(
                                          widget.visitor.visitorNumber
                                              .toString(),
                                          requestBody,
                                          fToast,
                                          context).then((value){
                                    loadingVisit = false;
                                  });

                                  refresh = true;
                                  setstate(() {});
                                } else {
                                  ToastUtils.showToast(
                                      "Enter Valid Data", fToast);
                                }
                                context
                                    .read<TeacherVisitorProvider>()
                                    .getVisitor(fToast, context);
                                setstate(() {});
                              },
                              style: ElevatedButton.styleFrom(
                                  backgroundColor: ColorConstant.btnColor,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  minimumSize: Size(
                                      MediaQuery.of(context).size.width *
                                          1 /
                                          1.5,
                                      40)),
                              child: loadingVisit ? const CircularProgressIndicator(color:Colors.white,) : const Text(
                                "Submit",
                                style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.black),
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        ));
  }
}
