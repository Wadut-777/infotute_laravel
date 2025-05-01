import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/models/Teacher/lms/flip/lecture/TeacherLectureResponse.dart';
import 'package:infotute_app/provider/teacher/lms/flip/teacherFlipProvider.dart';
import 'package:provider/provider.dart';

class CreateLecture extends StatefulWidget {
  CreateLecture(
      {Key? key,
      required this.section_id,
      required this.chapter_id,
      required this.isEdit,
      this.preFilledDetail})
      : super(key: key);
  String section_id;
  String chapter_id;
  bool isEdit;
  Lectures? preFilledDetail;

  @override
  State<CreateLecture> createState() => _CreateLectureState();
}

class _CreateLectureState extends State<CreateLecture> {
  late FToast fToast;
  bool isLoadingCreate = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    if (widget.isEdit && widget.preFilledDetail != null) {
      context
          .read<TeacherFlipProvider>()
          .changeTitle(widget.preFilledDetail!.title.toString());
      context
          .read<TeacherFlipProvider>()
          .changeDescription(widget.preFilledDetail!.description.toString());
    }
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherFlipProvider>();

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: SingleChildScrollView(
        child: Container(
          height: MediaQuery.of(context).size.height * 1 / 1.6,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: Colors.white,
          ),
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  widget.isEdit ? "Edit Lecture" : "Add Lecture",
                  style: const TextStyle(
                      fontWeight: FontWeight.w500,
                      fontSize: 20,
                      color: Colors.black),
                ),
                const SizedBox(
                  height: 20,
                ),
                const Text("Section Title"),
                TextFormField(
                  initialValue: widget.isEdit ? provider.cTitleText : null,
                  // initialValue: provider.cTitleText,
                  inputFormatters: [ FilteringTextInputFormatter.deny(RegExp('(\u00a9|\u00ae|[\u2000-\u3300]|\ud83c[\ud000-\udfff]|\ud83d[\ud000-\udfff]|\ud83e[\ud000-\udfff])'))],
                  textInputAction: TextInputAction.next,
                  decoration: InputDecoration(
                    errorText: provider.cTitle.error,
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
                  maxLength: 50,
                  onChanged: (value) {
                    context.read<TeacherFlipProvider>().changeTitle(value);
                  },
                ),
                const SizedBox(
                  height: 10,
                ),
                const Text(
                    "What will Student be able to do at the end of this Section?"),
                TextFormField(
                  initialValue:
                  widget.isEdit ? provider.cDescriptionText : null,
                  inputFormatters: [ FilteringTextInputFormatter.deny(RegExp('(\u00a9|\u00ae|[\u2000-\u3300]|\ud83c[\ud000-\udfff]|\ud83d[\ud000-\udfff]|\ud83e[\ud000-\udfff])'))],
                  // initialValue: provider.cDescriptionText,
                  textInputAction: TextInputAction.done,
                  decoration: InputDecoration(
                    errorText: provider.cDescription.error,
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
                  maxLines: 6,
                  maxLength: 300,
                  onChanged: (value) {
                    context
                        .read<TeacherFlipProvider>()
                        .changeDescription(value);
                  },
                ),
                const Spacer(),
                ElevatedButton(
                  onPressed: () {
                    isLoadingCreate = true;
                    if (provider.isValid) {
                      Map requestBody = {
                        "title": provider.cTitle.value.toString(),
                        "description": provider.cDescription.value.toString()
                      };
                      if (widget.isEdit) {
                        context.read<TeacherFlipProvider>().editLecture(
                            widget.section_id,
                            widget.chapter_id,
                            widget.preFilledDetail!.id.toString(),
                            requestBody,
                            fToast,
                            context).then((value) => isLoadingCreate = false);
                      } else {
                        context.read<TeacherFlipProvider>().createLecture(
                            widget.section_id,
                            widget.chapter_id,
                            requestBody,
                            fToast,
                            context).then((value) => isLoadingCreate = false);
                      }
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
                  child: isLoadingCreate ? const CircularProgressIndicator(color: Colors.white): const Text(
                    "Submit",
                    style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 18,
                        color: Colors.black),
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
