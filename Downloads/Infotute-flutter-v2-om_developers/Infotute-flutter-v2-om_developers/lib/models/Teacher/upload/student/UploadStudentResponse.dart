import 'package:json_annotation/json_annotation.dart';
part 'UploadStudentResponse.g.dart';

@JsonSerializable()
class UploadStudentResponse {
  UploadStudentResponse({
      this.uniqueId, 
      this.userType, 
      this.name, 
      this.studentFirstName, 
      this.studentMiddleName, 
      this.studentLastName, 
      this.studentClass,
      this.section, 
      this.sectionList, 
      this.photo, 
      this.phone, 
      this.email, 
      this.fatherName, 
      this.motherName, 
      this.parentPhone, 
      this.parentEmail, 
      this.studentDob, 
      this.studentAdmissionNo, 
      this.studentRollNo, 
      this.studentVill, 
      this.studentPo, 
      this.studentPs, 
      this.studentDistrict, 
      this.studentState, 
      this.studentPin, 
      this.completeAddress,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "student_first_name")
  String? studentFirstName;
  @JsonKey(name: "student_middle_name")
  String? studentMiddleName;
  @JsonKey(name: "student_last_name")
  String? studentLastName;
  @JsonKey(name: "class")
  String? studentClass;
  @JsonKey(name: "section")
  String? section;
  @JsonKey(name: "section_list")
  List<SectionList>? sectionList;
  @JsonKey(name: "photo")
  String? photo;
  @JsonKey(name: "phone")
  String? phone;
  @JsonKey(name: "email")
  String? email;
  @JsonKey(name: "father_name")
  String? fatherName;
  @JsonKey(name: "mother_name")
  String? motherName;
  @JsonKey(name: "parent_phone")
  String? parentPhone;
  @JsonKey(name: "parent_email")
  String? parentEmail;
  @JsonKey(name: "student_dob")
  String? studentDob;
  @JsonKey(name: "student_admission_no")
  String? studentAdmissionNo;
  @JsonKey(name: "student_roll_no")
  String? studentRollNo;
  @JsonKey(name: "student_vill")
  String? studentVill;
  @JsonKey(name: "student_po")
  String? studentPo;
  @JsonKey(name: "student_ps")
  String? studentPs;
  @JsonKey(name: "student_district")
  String? studentDistrict;
  @JsonKey(name: "student_state")
  String? studentState;
  @JsonKey(name: "student_pin")
  String? studentPin;
  @JsonKey(name: "complete_address")
  String? completeAddress;

  factory UploadStudentResponse.fromJson(Map<String, dynamic> json) =>
      _$UploadStudentResponseFromJson(json);

  Map<String, dynamic> toJson() => _$UploadStudentResponseToJson(this);
}

@JsonSerializable()
class SectionList {
  SectionList({
    this.id,
    this.name,
    this.code,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "code")
  String? code;

  factory SectionList.fromJson(Map<String, dynamic> json) =>
      _$SectionListFromJson(json);

  Map<String, dynamic> toJson() => _$SectionListToJson(this);
}