// ignore_for_file: prefer_const_constructors

import 'dart:io';
import 'package:auto_size_text/auto_size_text.dart';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/models/Teacher/lms/flip/contentLecture/TeacherContentLectureresponse.dart';
import 'package:infotute_app/provider/teacher/lms/flip/teacherFlipProvider.dart';
import 'package:provider/provider.dart';

class CreateContent extends StatefulWidget {
  CreateContent(
      {Key? key,
      required this.section_id,
      required this.lecture_id,
      required this.isEdit,
      this.preFilledDetail})
      : super(key: key);
  String section_id;
  String lecture_id;
  bool isEdit;
  LectureContents? preFilledDetail;

  @override
  State<CreateContent> createState() => _CreateContentState();
}

class _CreateContentState extends State<CreateContent> {
  late FToast fToast;
  String? selectedValue;
  File? file;
  String? fileName;
  String filePath = '';
  String? attachmentPath;
  bool isLoadingCreate = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    if (widget.isEdit && widget.preFilledDetail != null) {
      context
          .read<TeacherFlipProvider>()
          .changeTitle(widget.preFilledDetail!.title.toString());
      selectedValue = widget.preFilledDetail!.type.toString();
    }
    super.initState();
  }

  selectFile() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.custom,
      allowedExtensions: [
        'mp3', // for audio files
        'mp4', // for video files
        'jpg', 'jpeg', 'png', // for image files
        'pdf', 'doc', 'docx', 'txt', // for document files
      ],
    );
    if (result != null) {
      setState(() {
        filePath = result.files.single.path!;
        file = File(filePath);
        fileName = file!.path.split('/').last;
        attachmentPath = filePath;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherFlipProvider>();

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: SingleChildScrollView(
        child: Container(
          height: MediaQuery.of(context).size.height * 1 / 1.5,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: Colors.white,
          ),
          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                widget.isEdit ? "Edit Content" : "Add Content",
                style: const TextStyle(
                    fontWeight: FontWeight.w500,
                    fontSize: 20,
                    color: Colors.black),
              ),
              const SizedBox(
                height: 20,
              ),
              const Text("Content Title"),
              TextFormField(
                initialValue: widget.isEdit ? provider.cTitleText : null,
                // initialValue: provider.cTitleText,
                textInputAction: TextInputAction.next,
                inputFormatters: [ FilteringTextInputFormatter.deny(RegExp('(\u00a9|\u00ae|[\u2000-\u3300]|\ud83c[\ud000-\udfff]|\ud83d[\ud000-\udfff]|\ud83e[\ud000-\udfff])'))],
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
                height: 15,
              ),
              DropdownButtonFormField<String>(
                decoration: const InputDecoration(
                    // labelText: 'File Type',
                    border: OutlineInputBorder()),
                value: selectedValue,
                hint: const Text('Choose File'),
                onChanged: (newValue) {
                  setState(() {
                    selectedValue = newValue;
                  });
                },
                items: const [
                  DropdownMenuItem(
                    value: 'image',
                    child: Text('Image'),
                  ),
                  DropdownMenuItem(
                    value: 'text',
                    child: Text('Text'),
                  ),
                  DropdownMenuItem(
                    value: 'audio',
                    child: Text('Audio'),
                  ),
                  DropdownMenuItem(
                    value: 'video',
                    child: Text('Video'),
                  ),
                  DropdownMenuItem(
                    value: 'link',
                    child: Text('Link'),
                  ),
                  DropdownMenuItem(
                    value: 'document',
                    child: Text('Document'),
                  ),
                ],
              ),
              const SizedBox(
                height: 15,
              ),
              selectedValue == "text" || selectedValue == 'link'
                  ? Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text("Write text here"),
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
                          maxLines: 4,
                          maxLength: 300,
                          onChanged: (value) {
                            context
                                .read<TeacherFlipProvider>()
                                .changeDescription(value);
                          },
                        ),
                      ],
                    )
                  : selectedValue != null && selectedValue!.isNotEmpty
                      ? ElevatedButton(
                          onPressed: () {
                            if(selectedValue == "image"){
                              _pickImageDialog(context);
                            }else{
                              selectFile();
                            }
                          },
                          style: ElevatedButton.styleFrom(
                            backgroundColor:
                                Theme.of(context).primaryColor.withOpacity(0.5),
                            minimumSize: const Size(double.infinity, 40),
                          ),
                          child: const Text(
                            "CHOOSE  FILE",
                            style: TextStyle(
                                fontWeight: FontWeight.w500,
                                color: Colors.white,
                                fontSize: 16),
                          ),
                        )
                      : Container(),
              if (fileName.toString().isNotEmpty && fileName != null)
                Row(
                  children: [
                    Expanded(child: AutoSizeText(fileName.toString())),
                    GestureDetector(
                      onTap: () {
                        setState(() {
                          fileName!.isEmpty;
                          fileName = "";
                          filePath = "";
                          filePath.isEmpty;
                        });
                      },
                      child: Icon(Icons.cancel),
                    ),
                  ],
                )
              else
                Container(),
              const Spacer(),
              ElevatedButton(
                onPressed: () async {
                  isLoadingCreate = true;
                  if (provider.isValid) {
                    Map requestBody = {
                      "type": selectedValue.toString(),
                      "title": provider.cTitle.value.toString(),
                    };
                    if (selectedValue == 'text' || selectedValue == 'link') {
                      requestBody["body"] =
                          provider.cDescription.value.toString();
                    } else {
                      requestBody['file'] = attachmentPath;
                    }
                    if (kDebugMode) {
                      print("requestBody>>>$requestBody");
                    }

                    if (widget.isEdit) {
                      loading = true;
                      context.read<TeacherFlipProvider>().editContent(
                          widget.section_id,
                          widget.lecture_id,
                          widget.preFilledDetail!.id.toString(),
                          requestBody,
                          fToast,
                          context).then((value) => isLoadingCreate = false);
                      refresh = true;
                      setState(() {});
                    } else {
                      context.read<TeacherFlipProvider>().createContent(
                          widget.section_id,
                          widget.lecture_id,
                          requestBody,
                          fToast,
                          context).then((value) => isLoadingCreate = false);
                      refresh = true;
                      setState(() {});
                    }
                  }
                  loading = false;

                  // refresh = true;
                  // setState(() {});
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
    );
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
}
