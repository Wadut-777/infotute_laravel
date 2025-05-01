// ignore_for_file: use_build_context_synchronously

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/workshop/teacherWorkshopProvider.dart';
import 'package:provider/provider.dart';

import '../../provider/teacher/lms/assignment/teacherAssignmentProvider.dart';
import '../../provider/teacher/lms/homework/teacherHomeworkProvider.dart';

class SelectStatus extends StatefulWidget {
  SelectStatus(
      {Key? key,
      required this.selectedRadio,
      required this.onRadioSelected,
      required this.name,
      this.section_id,
      this.subject_id,
      required this.id})
      : super(key: key);
  final String selectedRadio;
  String? section_id;
  String? subject_id;
  final ValueChanged<String> onRadioSelected;
  String name;
  String id;

  @override
  State<SelectStatus> createState() => _SelectStatusState();
}

class _SelectStatusState extends State<SelectStatus> {
  late String selectedRadio;
  late FToast fToast;

  @override
  void initState() {
    log("widget name ${widget.name}");
    fToast = FToast();
    fToast.init(context);
    super.initState();
    selectedRadio = widget.selectedRadio; // Initialize with the selected value
  }

  @override
  void didChangeDependencies() {
    // TODO: implement didChangeDependencies
    context.read<TeacherAssignmentProvider>().getLmsAssignment(
        widget.section_id!, widget.subject_id, fToast, context);
    super.didChangeDependencies();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherLmsProvider>();
    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: GestureDetector(
        onTap: () {
          Focus.of(context).unfocus();
        },
        child: Container(
          // height: MediaQuery.of(context).size.height * 1 / 1.2,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: Colors.white,
          ),
          child: SingleChildScrollView(
            child: Column(
              // mainAxisSize: MainAxisSize.max,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Padding(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        "Select Status",
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      Row(
                        children: [
                          Radio(
                            value: widget.name == 'chapter' ? "active" : "live",
                            groupValue: selectedRadio,
                            onChanged: (value) {
                              print("object");
                              setState(() {
                                selectedRadio = value!;
                              });
                            },
                          ),
                          Text(widget.name == 'chapter' ? "Active" : "Live"),
                        ],
                      ),
                      Row(
                        children: [
                          Radio(
                            value: "draft",
                            groupValue: selectedRadio,
                            onChanged: (value) {
                              setState(() {
                                selectedRadio = value!;
                              });
                            },
                          ),
                          const Text("Draft"),
                        ],
                      ),
                      Padding(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 20, vertical: 30),
                        child: InkWell(
                          onTap: () async {
                            print("selected radio>>${selectedRadio}");
                            setState(() {
                              refresh = true;
                            });
                            await context
                                .read<TeacherLmsProvider>()
                                .changeStatus(widget.name, widget.id,
                                    selectedRadio, fToast, context);
                            setState(() {});
                            context
                                .read<TeacherAssignmentProvider>()
                                .getLmsAssignment(widget.section_id!,
                                    widget.subject_id, fToast, context);
                            context
                                .read<TeacherHomeworkProvider>()
                                .getLmsHomework(widget.section_id!,
                                    widget.subject_id, fToast, context);
                            context
                                .read<TeacherWorkshopProvider>()
                                .getLmsWorkshop(widget.section_id!,
                                widget.subject_id,context, fToast);
                            setState(() {});
                          },
                          child: Container(
                            height: 50,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(25),
                              color: ColorConstant.btnColor,
                            ),
                            child: const Center(
                                child: Text(
                              "Submit",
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
