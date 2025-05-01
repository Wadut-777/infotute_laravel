import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/models/Teacher/upload/staff/UploadStaffResponse.dart';
import 'package:infotute_app/provider/teacher/upload/TeacherUpladProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';



class StaffDetail extends StatefulWidget {
   StaffDetail({Key? key,required this.uploadData}) : super(key: key);
  UploadStaffResponse uploadData;

  @override
  State<StaffDetail> createState() => _StaffDetailState();
}

class _StaffDetailState extends State<StaffDetail> {
  late FToast fToast;
  bool isEditing = false;
  bool readOnly = true;
  DateTime? selectedDate;
  late ImagePicker _imagePicker;
  File? _selectedImage;
  late TextEditingController staffFirstNameController;
  late TextEditingController staffMiddleNameController;
  late TextEditingController staffLastNameController;
  late TextEditingController staffDobController;
  late TextEditingController staffDesignation;
  late TextEditingController staffJoiningDate;
  late TextEditingController fatherName;
  late TextEditingController bloodGroup;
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
    staffFirstNameController = TextEditingController(text: widget.uploadData.staffFirstName);
    staffMiddleNameController = TextEditingController(text: widget.uploadData.staffMiddleName);
    staffLastNameController = TextEditingController(text: widget.uploadData.staffLastName);
    staffDobController = TextEditingController(text: widget.uploadData.staffDob);
    staffDesignation = TextEditingController(text: widget.uploadData.staffDesignation);
    staffJoiningDate = TextEditingController(text: widget.uploadData.dateOfJoining);
    fatherName = TextEditingController(text: widget.uploadData.fatherName);
    bloodGroup = TextEditingController(text: widget.uploadData.bloodGroup!.isNotEmpty ? widget.uploadData.bloodGroup : "N/A");
    phoneController = TextEditingController(text: widget.uploadData.phone);
    emailController = TextEditingController(text: widget.uploadData.email);
    villageController = TextEditingController(text: widget.uploadData.staffVill);
    postOfficeController = TextEditingController(text: widget.uploadData.staffPo);
    policeController = TextEditingController(text: widget.uploadData.staffPs);
    districtController = TextEditingController(text: widget.uploadData.staffDistrict);
    stateController = TextEditingController(text: widget.uploadData.staffState);
    pincodeController = TextEditingController(text: widget.uploadData.staffPin);
    super.initState();
  }

  @override
  void dispose() {
    // Dispose the TextEditingController instances
    staffFirstNameController.dispose();
    staffMiddleNameController.dispose();
    staffLastNameController.dispose();
    staffDobController.dispose();
    staffDesignation.dispose();
    staffJoiningDate.dispose();
    fatherName.dispose();
    bloodGroup.dispose();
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
                      Icon(Icons.photo,size: 30,),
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
                      Icon(Icons.camera_alt_outlined,size: 30,),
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
    final XFile? image = await _picker.pickImage(source: source,imageQuality: 50);
    if (image != null) {
      setState(() {
        _selectedImage = File(image.path);
        if(_selectedImage != null && _selectedImage!.path.isNotEmpty) {
          print("selected image>>${_selectedImage}");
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
        padding: const EdgeInsets.symmetric(vertical: 10,horizontal: 15),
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
                        else if (widget.uploadData.photo.toString().isNotEmpty)
                          Positioned.fill(
                            child: ClipRRect(
                              borderRadius: BorderRadius.circular(10),
                              child: Image.network(
                                widget.uploadData.photo.toString(),
                                fit: BoxFit.cover,
                              ),
                            ),
                          ),
                        if (isEditing)
                          Positioned(
                            bottom: 0,
                            right: -8,
                            child: InkWell(
                              onTap: (){
                               _pickImageDialog(context);
                              },
                              child: Container(
                                height: 30,
                                width: 30,
                                decoration: BoxDecoration(
                                  borderRadius: BorderRadius.circular(15),
                                  color: Theme.of(context).primaryColor,
                                ),
                                child: const Icon(Icons.add,color: Colors.white,),
                              ),
                            ),
                          ),
                      ],
                    ),
                  ),/*Container(
                    height: 120,
                    width: 120,
                    decoration: BoxDecoration(
                        image: widget.uploadData.photo.toString().isNotEmpty
                            ? DecorationImage(
                            image: NetworkImage(
                                widget.uploadData.photo.toString()),
                            fit: BoxFit.cover)
                            : DecorationImage(
                            image: AssetImage(ImageConstant.teacher),
                            fit: BoxFit.cover),
                        borderRadius: BorderRadius.circular(10),
                        border: Border.all(
                            color: Theme.of(context).primaryColor, width: 2)),
                  ),*/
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
                textAlign: TextAlign.center,
              ),
            ),
            Center(
              child: Text(
                widget.uploadData.uniqueId.toString(),
                style: TextStyle(
                    fontWeight: FontWeight.w500,
                    fontSize: 14,
                    color: Theme.of(context).primaryColor),
                textAlign: TextAlign.center,
              ),
            ),
            const SizedBox(height: 20,),
            const Text("Employee Id",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
            const SizedBox(height: 5,),
            Text(widget.uploadData.employeeId.toString().isNotEmpty ? widget.uploadData.employeeId.toString() : "N/A",style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
            const SizedBox(height: 15,),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("First Name",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: staffFirstNameController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),

                        onChanged: (value) {

                        },
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffFirstName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Middle Name",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child:  TextFormField(
                        controller: staffMiddleNameController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {

                        },
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 15,),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Last Name",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child:  TextFormField(
                        controller: staffLastNameController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {

                        },
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Date Of Birth",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child:  TextFormField(
                        controller: staffDobController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onTap: isEditing ? () {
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
                                staffDobController.text = DateFormat('yyyy-MM-dd').format(value);
                              });
                            }
                          });
                        } : (){},
                        readOnly: readOnly,
                      ),
                    ),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 15,),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Designation",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: staffDesignation,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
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
                    const Text("Date Of Joining",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child:  TextFormField(
                        controller: staffJoiningDate,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {

                        },
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 15,),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Father's Name",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: fatherName,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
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
                    const Text("Blood Group",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child:  TextFormField(
                        controller: bloodGroup,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {

                        },
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 15,),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Phone",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: phoneController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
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
                    const Text("Email",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 40,
                      width: 160,
                      child:  TextFormField(
                        controller: emailController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color: isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        onChanged: (value) {

                        },
                        readOnly: readOnly,
                      ),
                    ),
                    // Text(widget.uploadData.staffMiddleName.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.grey),),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 15,),
            const Text("Address",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
            const SizedBox(height: 10,),
             Row(
               crossAxisAlignment: CrossAxisAlignment.center,
              children: [
                const Flexible(
                  flex: 2,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text("Village :",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                      SizedBox(height: 15,),
                      Text("Post Office :",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                      SizedBox(height: 15,),
                      Text("Police Station :",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                      SizedBox(height: 15,),
                      Text("District :",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                      SizedBox(height: 15,),
                      Text("State :",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                      SizedBox(height: 15,),
                      Text("Pincode :",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),),
                      SizedBox(height: 15,),
                    ],
                  ),
                ),
                const SizedBox(width: 10,),
                Column(
                  children: [
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: villageController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: postOfficeController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: policeController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: districtController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: stateController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(height: 5,),
                    SizedBox(
                      height: 30,
                      width: 160,
                      child: TextFormField(
                        controller: pincodeController,
                        style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w500,
                            color:isEditing ? Theme.of(context).primaryColor : Colors.grey),
                        decoration: InputDecoration(
                          filled: true,
                          fillColor: ColorConstant.textbg,
                          border: InputBorder.none,
                        ),
                        readOnly: readOnly,
                      ),
                    ),
                    const SizedBox(height: 5,),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 20,),
            if (isEditing)
              Center(
                child: ElevatedButton(
                  onPressed: saveDetails,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Theme.of(context).primaryColor.withOpacity(0.5),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(25),
                    ),
                    padding: const EdgeInsets.symmetric(vertical: 15,horizontal: 15)
                  ),
                  child: const Text("SUBMIT",style: TextStyle(color: Colors.white,fontWeight: FontWeight.w600),),
                ),
              ),
          ],
        ),
      ),
    );
  }

  void saveDetails() {
    // Perform the necessary logic to save the edited details
    String firstName = staffFirstNameController.text;
    String middleName = staffMiddleNameController.text;
    String lastName = staffLastNameController.text;
    String dob = staffDobController.text;

    // Update the relevant fields in the widget's uploadData object
    widget.uploadData.staffFirstName = firstName;
    widget.uploadData.staffMiddleName = middleName;
    widget.uploadData.staffLastName = lastName;
    widget.uploadData.staffDob = dob;

    // Perform any additional saving logic here
    print("firstName>>$firstName");
    print("lastName>>$lastName");
    print("middleName>>$middleName");
    print("date>>$dob");
    print("image>>$_selectedImage");

    // context.read<TeacherUploadProvider>().uploadData(widget.uploadData.uniqueId,_selectedImage, fToast, context);
    setState(() {
      isEditing = false;
      toggleEditing(false);
    });
  }

}

