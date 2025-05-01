// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/models/Teacher/upload/student/UploadStudentResponse.dart';
import 'package:infotute_app/provider/teacher/upload/TeacherUpladProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class StudentDetail extends StatefulWidget {
  StudentDetail({Key? key, required this.uploadData}) : super(key: key);
  UploadStudentResponse uploadData;

  @override
  State<StudentDetail> createState() => _StudentDetailState();
}

class _StudentDetailState extends State<StudentDetail> {
  late FToast fToast;
  bool isEditing = false;
  bool readOnly = true;
  DateTime? selectedDate;
  late ImagePicker _imagePicker;
  File? _selectedImage;
  late TextEditingController firstNameController;
  late TextEditingController middleNameController;
  late TextEditingController lastNameController;
  late TextEditingController rollNoController;
  late TextEditingController classController;
  late TextEditingController sectionController;
  late TextEditingController dobController;
  late TextEditingController admissionController;
  late TextEditingController fatherController;
  late TextEditingController motherController;
  late TextEditingController phoneController;
  late TextEditingController emailController;
  late TextEditingController villageController;
  late TextEditingController postOfficeController;
  late TextEditingController policeController;
  late TextEditingController districtController;
  late TextEditingController stateController;
  late TextEditingController pincodeController;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    _imagePicker = ImagePicker();
    firstNameController =
        TextEditingController(text: widget.uploadData.studentFirstName);
    middleNameController =
        TextEditingController(text: widget.uploadData.studentMiddleName);
    lastNameController =
        TextEditingController(text: widget.uploadData.studentLastName);
    rollNoController =
        TextEditingController(text: widget.uploadData.studentRollNo);
    classController =
        TextEditingController(text: widget.uploadData.studentClass);
    sectionController = TextEditingController(text: widget.uploadData.section);
    dobController = TextEditingController(text: widget.uploadData.studentDob);
    admissionController =
        TextEditingController(text: widget.uploadData.studentAdmissionNo);
    fatherController =
        TextEditingController(text: widget.uploadData.fatherName);
    motherController =
        TextEditingController(text: widget.uploadData.motherName);
    phoneController =
        TextEditingController(text: widget.uploadData.parentPhone);
    emailController =
        TextEditingController(text: widget.uploadData.parentEmail);
    villageController =
        TextEditingController(text: widget.uploadData.studentVill);
    postOfficeController =
        TextEditingController(text: widget.uploadData.studentPo);
    policeController = TextEditingController(text: widget.uploadData.studentPs);
    districtController =
        TextEditingController(text: widget.uploadData.studentDistrict);
    stateController =
        TextEditingController(text: widget.uploadData.studentState);
    pincodeController =
        TextEditingController(text: widget.uploadData.studentPin);
    super.initState();
  }

  @override
  void dispose() {
    // Dispose the TextEditingController instances
    firstNameController.dispose();
    middleNameController.dispose();
    lastNameController.dispose();
    rollNoController.dispose();
    classController.dispose();
    sectionController.dispose();
    dobController.dispose();
    admissionController.dispose();
    fatherController.dispose();
    motherController.dispose();
    phoneController.dispose();
    emailController.dispose();
    villageController.dispose();
    postOfficeController.dispose();
    policeController.dispose();
    districtController.dispose();
    stateController.dispose();
    pincodeController.dispose();
    super.dispose();
  }

  void toggleEditing(bool value) {
    setState(() {
      isEditing = value;
      readOnly = !readOnly;
    });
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
                    Navigator.of(context).pop();
                    await _pickImage(ImageSource.gallery);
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
                    Navigator.of(context).pop();
                    await _pickImage(ImageSource.camera);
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
    final XFile? image =
        await _picker.pickImage(source: source, imageQuality: 50);
    if (image != null) {
      setState(() {
        _selectedImage = File(image.path);
        if (_selectedImage != null && _selectedImage!.path.isNotEmpty) {
          print("selected image>>$_selectedImage");
          context.read<TeacherUploadProvider>().uploadData(
              widget.uploadData.uniqueId, _selectedImage, fToast, context);
        }
      });
      setState(() {});
    }
  }

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      child: Padding(
        padding: const EdgeInsets.all(10),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                SizedBox(
                  width: MediaQuery.of(context).size.width * 1 / 5.5,
                ),
                Center(
                  child: Container(
                    height: 120,
                    width: 120,
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(10),
                      border: Border.all(
                        color: Theme.of(context).primaryColor,
                        width: 2,
                      ),
                    ),
                    child: Stack(
                      // fit: StackFit.loose,
                      clipBehavior: Clip.none,
                      children: [
                        if (_selectedImage != null)
                          Positioned.fill(
                            child: ClipRRect(
                              borderRadius: BorderRadius.circular(10),
                              child: Image.file(
                                _selectedImage!,
                                fit: BoxFit.cover,
                              ),
                            ),
                          )
                        else
                          Positioned.fill(
                            child: ClipRRect(
                              borderRadius: BorderRadius.circular(10),
                              child:
                                  widget.uploadData.photo.toString().isNotEmpty
                                      ? Image.network(
                                          widget.uploadData.photo.toString(),
                                          fit: BoxFit.cover,
                                        )
                                      : Image.asset(
                                          ImageConstant
                                              .student, // Replace with the desired AssetImage path
                                          fit: BoxFit.cover,
                                        ),
                            ),
                          ),
                        if (isEditing)
                          Positioned(
                            bottom: 0,
                            right: -8,
                            child: InkWell(
                              onTap: () {
                                _pickImageDialog(context);
                              },
                              child: Container(
                                height: 30,
                                width: 30,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(15),
                                  color: Theme.of(context).primaryColor,
                                ),
                                child: const Icon(
                                  Icons.add,
                                  color: Colors.white,
                                ),
                              ),
                            ),
                          ),
                      ],
                    ),
                  ),
                ),
                Switch(
                  value: isEditing,
                  onChanged: toggleEditing,
                ),
              ],
            ),
            const SizedBox(
              height: 10,
            ),
            Center(
              child: Text(
                widget.uploadData.name.toString(),
                style: TextStyle(
                    fontWeight: FontWeight.w500,
                    fontSize: 22,
                    color: Theme.of(context).primaryColor),
              ),
            ),
            Center(
              child: Text(
                widget.uploadData.uniqueId.toString(),
                style: TextStyle(
                    fontWeight: FontWeight.w500,
                    fontSize: 14,
                    color: Theme.of(context).primaryColor),
              ),
            ),
            const SizedBox(
              height: 20,
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "First Name",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: firstNameController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Middle Name",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: middleNameController,
                        textCapitalization: TextCapitalization.characters,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 15,
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Last Name",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: lastNameController,
                        textCapitalization: TextCapitalization.characters,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Roll No.",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: rollNoController,
                        textCapitalization: TextCapitalization.characters,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 15,
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Class",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: classController,
                        textCapitalization: TextCapitalization.characters,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Section",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: sectionController,
                        textCapitalization: TextCapitalization.characters,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 15,
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Date Of Birth",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: dobController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onTap: isEditing
                            ? () {
                                showDatePicker(
                                  context: context,
                                  initialDate: selectedDate ?? DateTime.now(),
                                  firstDate: DateTime(1900),
                                  lastDate: DateTime.now(),
                                ).then((DateTime? value) {
                                  if (value != null) {
                                    // Update the selectedDate and the text field value
                                    setState(() {
                                      selectedDate = value;
                                      dobController.text =
                                          DateFormat('yyyy-MM-dd')
                                              .format(value);
                                    });
                                  }
                                });
                              }
                            : () {},
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Admission No.",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: admissionController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffFirstName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 15,
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Father's Name",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: fatherController,
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Mother's Name",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: motherController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 15,
            ),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Parent Phone",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: phoneController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffFirstName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      "Parent Email",
                      style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w500,
                          color: Colors.black),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: emailController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {},
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 15,
            ),
            const Text(
              "Address",
              style: TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.w500,
                  color: Colors.black),
            ),
            const SizedBox(
              height: 10,
            ),
            Row(
              crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                const Flexible(
                  flex: 2,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        "Village :",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                      ),
                      SizedBox(
                        height: 15,
                      ),
                      Text(
                        "Post Office :",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                      ),
                      SizedBox(
                        height: 15,
                      ),
                      Text(
                        "Police Station :",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                      ),
                      SizedBox(
                        height: 15,
                      ),
                      Text(
                        "District :",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                      ),
                      SizedBox(
                        height: 15,
                      ),
                      Text(
                        "State :",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                      ),
                      SizedBox(
                        height: 15,
                      ),
                      Text(
                        "Pincode :",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.black),
                      ),
                      SizedBox(
                        height: 15,
                      ),
                    ],
                  ),
                ),
                const SizedBox(
                  width: 10,
                ),
                Column(
                  children: [
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: villageController,
                        textCapitalization: TextCapitalization.characters,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: postOfficeController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: policeController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: districtController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        textCapitalization: TextCapitalization.characters,
                        controller: stateController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                    SizedBox(
                      height: 50,
                      width: 160,
                      child: TextFormField(
                        controller: pincodeController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing
                                ? Theme.of(context).primaryColor
                                : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(
                      height: 5,
                    ),
                  ],
                ),
              ],
            ),
            const SizedBox(
              height: 20,
            ),
            if (isEditing)
              Center(
                child: ElevatedButton(
                  onPressed: saveDetails,
                  style: ElevatedButton.styleFrom(
                      backgroundColor:
                          Theme.of(context).primaryColor.withOpacity(0.5),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(25),
                      ),
                      padding: const EdgeInsets.symmetric(
                          vertical: 15, horizontal: 15)),
                  child: const Text(
                    "SUBMIT",
                    style: TextStyle(
                        color: Colors.white, fontWeight: FontWeight.w600),
                  ),
                ),
              ),
          ],
        ),
      ),
    );
  }

  void saveDetails() {
    // Perform the necessary logic to save the edited details
    String firstName = firstNameController.text;
    String middleName = middleNameController.text;
    String lastName = lastNameController.text;
    String rollNo = rollNoController.text;
    String className = classController.text;
    String sectionName = sectionController.text;
    String dob = dobController.text;

    String admiNo = admissionController.text;
    String fatherName = fatherController.text;
    String motherName = motherController.text;
    String parentPhoneNo = phoneController.text;
    String parentEmail = emailController.text;
    String village = villageController.text;
    String postOffice = postOfficeController.text;
    String policeStation = policeController.text;
    String district = districtController.text;
    String state = stateController.text;
    String pincode = pincodeController.text;

    // Update the relevant fields in the widget's uploadData object
    widget.uploadData.studentFirstName = firstName;
    widget.uploadData.studentMiddleName = middleName;
    widget.uploadData.studentLastName = lastName;
    widget.uploadData.studentRollNo = rollNo;
    widget.uploadData.studentClass = className;
    widget.uploadData.section = sectionName;
    widget.uploadData.studentDob = dob;
    widget.uploadData.studentAdmissionNo = admiNo;
    widget.uploadData.fatherName = fatherName;
    widget.uploadData.motherName = motherName;
    widget.uploadData.parentPhone = parentPhoneNo;
    widget.uploadData.parentEmail = parentEmail;
    widget.uploadData.studentVill = village;
    widget.uploadData.studentPo = postOffice;
    widget.uploadData.studentPs = policeStation;
    widget.uploadData.studentDistrict = district;
    widget.uploadData.studentState = state;
    widget.uploadData.studentPin = pincode;

    // Perform any additional saving logic here
    print("firstName>>$firstName");
    print("lastName>>$lastName");
    print("middleName>>$middleName");
    print("date>>$dob");
    print("image>>$_selectedImage");
    Map requestBody = {
      "student_first_name": firstName,
      "student_middle_name": middleName,
      "student_last_name": lastName,
      "student_phone": "",
      "student_email": "",
      "student_dob": dob,
      "student_vill": village,
      "student_po": postOffice,
      "student_ps": policeStation,
      "student_district": district,
      "student_state": state,
      "student_pin": pincode,
      "father_name": fatherName,
      "mother_name": motherName,
      "mobile": parentPhoneNo,
      "email": parentEmail,
      "student_admission_no": admiNo,
      "student_roll_no": rollNo,
    };
    context.read<TeacherUploadProvider>().updateDetails(
        widget.uploadData.uniqueId.toString(), requestBody, fToast, context);

    // context.read<TeacherUploadProvider>().uploadData(
    //     widget.uploadData.uniqueId, _selectedImage, fToast, context);
    setState(() {
      isEditing = false;
      toggleEditing(false);
    });
  }
}
