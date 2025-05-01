import 'dart:io';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import '../../../constant/images/imageConstant.dart';
import '../../../models/ParentResponse.dart';
import '../../../models/Students.dart';

class VerifyDetailScreen extends StatefulWidget {
  const VerifyDetailScreen({super.key, required this.parentResponse});

  final ParentResponse parentResponse;

  @override
  State<VerifyDetailScreen> createState() => _VerifyDetailScreenState();
}

class _VerifyDetailScreenState extends State<VerifyDetailScreen> {
  late FToast fToast;
  bool isEditing = false;
  bool readOnly = true;
  File? _selectedImage;
  bool isParent = true;
  bool isStudent = false;
  TextEditingController fatherNameController = TextEditingController();
  TextEditingController motherNameController = TextEditingController();
  TextEditingController mobileController = TextEditingController();
  TextEditingController emailController = TextEditingController();

  TextEditingController stdFirstNameController = TextEditingController();
  TextEditingController stdMiddleNameController = TextEditingController();
  TextEditingController stdLastNameController = TextEditingController();
  TextEditingController stdAddressController = TextEditingController();
  TextEditingController stdDobController = TextEditingController();
  TextEditingController stdGenderController = TextEditingController();
  TextEditingController stdBloodGroupController = TextEditingController();
  TextEditingController stdReligionController = TextEditingController();
  TextEditingController stdMotherTongueController = TextEditingController();
  TextEditingController stdBodyMarksController = TextEditingController();
  TextEditingController stdNationalityController = TextEditingController();
  TextEditingController stdAddharNoController = TextEditingController();
  TextEditingController stdCastController = TextEditingController();
  TextEditingController stdWeightController = TextEditingController();
  TextEditingController stdHeightController = TextEditingController();
  TextEditingController stdFatherProfessionController = TextEditingController();
  TextEditingController stdMotherProfessionController = TextEditingController();
  TextEditingController stdMotherMobileController = TextEditingController();
  TextEditingController stdAdmissionNoController = TextEditingController();
  TextEditingController stdRollNoController = TextEditingController();
  TextEditingController stdAdmissionDateController = TextEditingController();
  TextEditingController stdBirthCertificateController = TextEditingController();
  TextEditingController stdTransferCertificateController = TextEditingController();
  TextEditingController stdLastSchoolController = TextEditingController();
  TextEditingController stdStdAttendedController = TextEditingController();
  TextEditingController stdDateLeavingController = TextEditingController();
  TextEditingController stdPerInPrevClassController = TextEditingController();
  TextEditingController stdSchoolAddressController = TextEditingController();
  TextEditingController stdClassController = TextEditingController();
  TextEditingController stdFullNameController = TextEditingController();
  TextEditingController stdSectionController = TextEditingController();
  TextEditingController stdContactNoController = TextEditingController();
  TextEditingController stdCompAddrController = TextEditingController();
  TextEditingController stdStudVillController = TextEditingController();
  TextEditingController stdStudPOController = TextEditingController();
  TextEditingController stdStudPSController = TextEditingController();
  TextEditingController stdStudDistController = TextEditingController();
  TextEditingController stdStudStateController = TextEditingController();
  TextEditingController stdStudPinController = TextEditingController();

    @override
    void initState() {
    fToast = FToast();
    fToast.init(context);

    fatherNameController.text = widget.parentResponse.parents!.father_name!;
    motherNameController.text = widget.parentResponse.parents!.mother_name!;
    mobileController.text = widget.parentResponse.parents!.mobile!;
    emailController.text = widget.parentResponse.parents!.email!;
    setStudentDetails();
    super.initState();
  }

  setStudentDetails(){
    stdFirstNameController.text = widget.parentResponse.students![0].details!.student_first_name ?? "";
    stdMiddleNameController.text = widget.parentResponse.students![0].details!.middle_Name ?? "";
    stdLastNameController.text = widget.parentResponse.students![0].details!.student_last_name ?? "";
    stdAddressController.text = widget.parentResponse.students![0].details!.address ?? "";
    stdDobController.text = widget.parentResponse.students![0].details!.student_dob ?? "" ;
    stdGenderController.text = widget.parentResponse.students![0].details!.student_gender ?? "";
    stdBloodGroupController.text = widget.parentResponse.students![0].details!.student_bloodgroup ?? "";
    stdReligionController.text = widget.parentResponse.students![0].details!.religion ?? "";
    stdMotherTongueController.text = widget.parentResponse.students![0].details!.mother_Tongue ?? "";
    stdBodyMarksController.text = widget.parentResponse.students![0].details!.body_Marks ?? "";
    stdNationalityController.text = widget.parentResponse.students![0].details!.nationality ?? "";
    stdNationalityController.text = widget.parentResponse.students![0].details!.aADHAR_No_if_any ?? "";
    stdCastController.text = widget.parentResponse.students![0].details!.cast_if_applicable ?? "";
    stdWeightController.text = widget.parentResponse.students![0].details!.weight_in_Kg ?? "";
    stdHeightController.text = widget.parentResponse.students![0].details!.height_in_CM ?? "";
    stdFatherProfessionController.text = widget.parentResponse.students![0].details!.father_Profession ?? "";
    stdMotherProfessionController.text = widget.parentResponse.students![0].details!.mother_Profession ?? "";
    stdMotherMobileController.text = widget.parentResponse.students![0].details!.mother_Mobile_No ?? "";
    stdAdmissionNoController.text = widget.parentResponse.students![0].details!.admission_No ?? "";
    stdRollNoController.text = widget.parentResponse.students![0].details!.roll_No ?? "";
    stdAdmissionDateController.text = widget.parentResponse.students![0].details!.admission_Date ?? "";
    stdBirthCertificateController.text = widget.parentResponse.students![0].details!.birth_Certificate ?? "";
    stdTransferCertificateController.text = widget.parentResponse.students![0].details!.transfer_Certificate_if_any ?? "";
    stdLastSchoolController.text = widget.parentResponse.students![0].details!.last_School_Name ?? "";
    stdStdAttendedController.text = widget.parentResponse.students![0].details!.standard_Attended ?? "";
    stdDateLeavingController.text = widget.parentResponse.students![0].details!.date_of_Leaving ?? "";
    stdPerInPrevClassController.text = widget.parentResponse.students![0].details!.percentage_in_Previous_ClassS ?? "";
    stdSchoolAddressController.text = widget.parentResponse.students![0].details!.school_Address ?? "";
    stdClassController.text = widget.parentResponse.students![0].details!.classs ?? "";
    stdFullNameController.text = widget.parentResponse.students![0].details!.full_Name ?? "";
    stdSectionController.text = widget.parentResponse.students![0].details!.section ?? "";
    stdContactNoController.text = widget.parentResponse.students![0].details!.contact_Number ?? "";
    stdCompAddrController.text = widget.parentResponse.students![0].details!.complete_Address ?? "";
    stdStudVillController.text = widget.parentResponse.students![0].details!.student_vill ?? "";
    stdStudPOController.text = widget.parentResponse.students![0].details!.student_po ?? "";
    stdStudPSController.text = widget.parentResponse.students![0].details!.student_ps ?? "";
    stdStudDistController.text = widget.parentResponse.students![0].details!.student_district ?? "";
    stdStudStateController.text = widget.parentResponse.students![0].details!.student_state ?? "";
    stdStudPinController.text = widget.parentResponse.students![0].details!.student_pin ?? "";


  }

  Future<void> _pickImageDialog(BuildContext context) async {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: const Text("Choose Image Source"),
          content: SingleChildScrollView(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: <Widget>[
                GestureDetector(
                  child: const Column(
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
                const SizedBox(height: 10),
                GestureDetector(
                  child: const Column(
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
    final ImagePicker picker = ImagePicker();
    final XFile? image =
        await picker.pickImage(source: source, imageQuality: 50);
    if (image != null) {
      setState(() {
        _selectedImage = File(image.path);
        if (_selectedImage != null && _selectedImage!.path.isNotEmpty) {
          print("selected image>>$_selectedImage");
          // TODO:
          /* context.read<TeacherUploadProvider>().uploadData(
              widget.uploadData.uniqueId, _selectedImage, fToast, context);*/
        }
      });
      setState(() {});
    }
  }

  void toggleEditing(bool value) {
    setState(() {
      isEditing = value;
      readOnly = !readOnly;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
        appBar: AppBar(
          iconTheme: const IconThemeData(
            color: Colors.white, //change your color here
          ),
          title: const Text(
            "Verify Details",
            style: TextStyle(color: Colors.white),
          ),
          flexibleSpace: Image.asset(
            ImageConstant.studentBg,
            fit: BoxFit.fill,
          ), //Theme.of(context).primaryColor,
          elevation: 0,
        ),
        body: SingleChildScrollView(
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
                                  child: widget.parentResponse.parents!.photo
                                          .toString()
                                          .isNotEmpty
                                      ? Image.network(
                                          widget.parentResponse.parents!.photo
                                              .toString(),
                                          fit: BoxFit.cover,
                                        )
                                      : Image.asset(
                                          ImageConstant.student,
                                          // Replace with the desired AssetImage path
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
                    Column(
                      children: [
                        const Text("Edit",
                            style: TextStyle(fontWeight: FontWeight.bold)),
                        Switch(
                          value: isEditing,
                          onChanged: toggleEditing,
                        ),
                      ],
                    ),
                  ],
                ),
                const SizedBox(
                  height: 10,
                ),
                Card(
                  child: Column(
                    children: [
                      Padding(
                        padding: const EdgeInsets.all(8),
                        child: GestureDetector(
                          onTap: () {
                            setState(() {
                              isParent = !isParent;
                            });
                          },
                          child: Row(
                            children: [
                              Icon(!isParent
                                  ? Icons.arrow_drop_down
                                  : Icons.arrow_drop_up),
                              const Padding(
                                padding: EdgeInsets.only(left: 8.0),
                                child: Text("Parent Details",style: TextStyle(fontWeight: FontWeight.bold),),
                              ),
                            ],
                          ),
                        ),
                      ),
                      if (isParent) ...[
                        rowWidget("Father's Name : ", fatherNameController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Mother's Name : ", motherNameController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Mobile : ", mobileController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Email : ", emailController),
                      ]
                    ],
                  ),
                ),
                const SizedBox(
                  height: 10,
                ),
                Card(
                  child: Column(
                    children: [
                      Padding(
                        padding: const EdgeInsets.all(8),
                        child: GestureDetector(
                          onTap: () {
                            setState(() {
                              isStudent = !isStudent;
                            });
                          },
                          child: Row(
                            children: [
                              Icon(!isStudent
                                  ? Icons.arrow_drop_down
                                  : Icons.arrow_drop_up),
                              const Padding(
                                padding: EdgeInsets.only(left: 8.0),
                                child: Text("Student Details",style: TextStyle(fontWeight: FontWeight.bold),),
                              )
                            ],
                          ),
                        ),
                      ),
                      // for(Students student in widget.parentResponse.students!)
                      if (isStudent) ...[
                        rowWidget("Student's first name : ", stdFirstNameController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student's Last name : ", stdLastNameController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Middle name : ", stdMiddleNameController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Full name : ", stdFullNameController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Address : ", stdAddressController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("D. O. B : ", stdDobController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Gender : ", stdGenderController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Blood Group : ", stdBloodGroupController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Religion : ", stdReligionController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Mother Tongue : ", stdMotherTongueController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Body Marks : ", stdBodyMarksController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Nationality : ", stdNationalityController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Addhar no : ", stdAddharNoController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Caste : ", stdCastController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Weight : ", stdWeightController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Height : ", stdHeightController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Father Profession : ", stdFatherProfessionController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Mother Profession : ", stdMotherProfessionController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Mother Mobile No : ", stdMotherMobileController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Admission No : ", stdAdmissionNoController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Roll No : ", stdRollNoController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Admission Date : ", stdAdmissionDateController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Birth Certificate : ", stdBirthCertificateController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Transfer Certificate : ", stdTransferCertificateController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Last School : ", stdLastSchoolController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Std Attended : ", stdStdAttendedController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Date of Leaving : ", stdDateLeavingController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Per in Prev. Class : ", stdPerInPrevClassController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("School Address : ", stdSchoolAddressController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Class : ", stdClassController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Section : ", stdSectionController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Contact No. : ", stdContactNoController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Complete Addr. : ", stdCompAddrController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student Vill : ", stdStudVillController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student PO : ", stdStudPOController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student PO : ", stdStudPSController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student District : ", stdStudDistController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student State : ", stdStudStateController),
                        const SizedBox(
                          height: 10,
                        ),
                        rowWidget("Student Pin : ", stdStudPinController),
                      ],
                    ],
                  ),
                ),
                const SizedBox(
                  height: 10,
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
        ));
  }

  Widget rowWidget(String titleName, TextEditingController controller) {
    return Padding(
      padding: const EdgeInsets.only(left: 8.0),
      child: Row(
        children: [
          Text(
            titleName,
            style: const TextStyle(
                fontSize: 18, fontWeight: FontWeight.w500, color: Colors.black),
          ),
          const SizedBox(
            height: 5,
          ),
          SizedBox(
            height: 50,
            width: 160,
            child: TextFormField(
              textCapitalization: TextCapitalization.characters,
              controller: controller,
              style: TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.w500,
                  color:
                      isEditing ? Theme.of(context).primaryColor : Colors.grey),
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
    );
  }

  void saveDetails() {
    setState(() {
      isEditing = false;
      toggleEditing(false);
    });
  }
}
