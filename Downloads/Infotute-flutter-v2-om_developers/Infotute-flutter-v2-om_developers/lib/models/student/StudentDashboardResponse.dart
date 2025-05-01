import 'package:json_annotation/json_annotation.dart';

part 'StudentDashboardResponse.g.dart';

@JsonSerializable()
class StudentDashboardResponse {
  StudentDashboardResponse({
      this.details,});

 @JsonKey(name: "details")
  Details? details;


  factory StudentDashboardResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentDashboardResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentDashboardResponseToJson(this);

}

@JsonSerializable()
class Details {
  Details({
    this.unique_id,
    this.section_details,
    this.class_details,
    this.detail,});

  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "section_details")
  SectionDetails? section_details;
  @JsonKey(name: "class_details")
  ClassDetails? class_details;
  @JsonKey(name: "details")
  Detail? detail;


  factory Details.fromJson(Map<String, dynamic> json) =>
      _$DetailsFromJson(json);

  Map<String, dynamic> toJson() => _$DetailsToJson(this);
}

@JsonSerializable()
class SectionDetails {
  SectionDetails({
    this.name,
    this.code,});

  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "code")
  String? code;

  factory SectionDetails.fromJson(Map<String, dynamic> json) =>
      _$SectionDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$SectionDetailsToJson(this);
}

@JsonSerializable()
class ClassDetails {
  ClassDetails({
    this.name,
    this.code,});

  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "code")
  String? code;

  factory ClassDetails.fromJson(Map<String, dynamic> json) =>
      _$ClassDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$ClassDetailsToJson(this);
}

@JsonSerializable()
class Detail {
  Detail({
  this.student_first_name,
  this.student_last_name,
  this.student_dob,
  this.student_email,
  this.student_gender,
  this.student_phone,
  this.student_photo,
  this.student_bloodgroup,
  this.religion,
  this.mother_tongue,
  this.body_marks,
  this.nationality,
  this.AADHAR_no_if_any,
  this.cast_if_applicable,
  this.weight_in_Kg,
  this.height_in_CM,
  this.student_middle_name,
  this.new_field_friday,
  this.parent_mother_name,
  this.parent_father_name,
  this.parent_email,
  this.parent_phone,
  this.father_Profession,
  this.mother_Profession,
  this.mother_Mobile_No,
  this.new_Test_Mobile_No,
  this.admission_No,
  this.roll_No,
  this.admission_Date,
  this.admission_Type,
  this.birth_Certificate,
  this.transfer_Certificate_if_any,
  this.last_School_Name,
  this.standard_Attended,
  this.date_of_Leaving,
  this.percentage_in_Previous_ClassS,
  this.school_Address,
  this.full_Name,
  this.classN,
  this.section,
  this.contact_Number,
  this.complete_Address,
  this.student_vill,
  this.student_po,
  this.student_ps,
  this.student_district,
  this.student_state,
  this.student_pin,});

@JsonKey(name: "student_first_name")
String? student_first_name;
@JsonKey(name: "student_last_name")
String? student_last_name;
@JsonKey(name: "student_dob")
String? student_dob;
@JsonKey(name: "student_email")
String? student_email;
@JsonKey(name: "student_gender")
String? student_gender;
@JsonKey(name: "student_phone")
String? student_phone;
@JsonKey(name: "student_photo")
String? student_photo;
@JsonKey(name: "student_bloodgroup")
String? student_bloodgroup;
@JsonKey(name: "Religion")
String? religion;
@JsonKey(name: "Mother Tongue")
String? mother_tongue;
@JsonKey(name: "Body Marks")
String? body_marks;
@JsonKey(name: "Nationality")
String? nationality;
@JsonKey(name: "AADHAR No if any")
String? AADHAR_no_if_any;
@JsonKey(name: "Cast if applicable")
String? cast_if_applicable;
@JsonKey(name: "Weight in Kg")
String? weight_in_Kg;
@JsonKey(name: "Height in CM")
String? height_in_CM;
@JsonKey(name: "student_middle_name")
String? student_middle_name;
@JsonKey(name: "new field friday")
String? new_field_friday;
@JsonKey(name: "parent_mother_name")
String? parent_mother_name;
@JsonKey(name: "parent_father_name")
String? parent_father_name;
@JsonKey(name: "parent_email")
String? parent_email;
@JsonKey(name: "parent_phone")
String? parent_phone;
@JsonKey(name: "Father Profession")
String? father_Profession;
@JsonKey(name: "Mother Profession")
String? mother_Profession;
@JsonKey(name: "Mother Mobile No")
String? mother_Mobile_No;
@JsonKey(name: "New Test Mobile No")
String? new_Test_Mobile_No;
@JsonKey(name: "Admission No")
String? admission_No;
@JsonKey(name: "Roll No")
String? roll_No;
@JsonKey(name: "Admission Date")
String? admission_Date;
@JsonKey(name: "Admission Type")
String? admission_Type;
@JsonKey(name: "Birth Certificate")
String? birth_Certificate;
@JsonKey(name: "Transfer Certificate if any")
String? transfer_Certificate_if_any;
@JsonKey(name: "Last School Name")
String? last_School_Name;
@JsonKey(name: "Standard Attended")
String? standard_Attended;
@JsonKey(name: "Date of Leaving")
String? date_of_Leaving;
@JsonKey(name: "Percentage in Previous Class/S")
String? percentage_in_Previous_ClassS;
@JsonKey(name: "School Address")
String? school_Address;
@JsonKey(name: "Full Name")
String? full_Name;
@JsonKey(name: "Class")
String? classN;
@JsonKey(name: "Section")
String? section;
@JsonKey(name: "Contact Number")
String? contact_Number;
@JsonKey(name: "Complete Address")
String? complete_Address;
@JsonKey(name: "student_vill")
String? student_vill;
@JsonKey(name: "student_po")
String? student_po;
@JsonKey(name: "student_ps")
String? student_ps;
@JsonKey(name: "student_district")
String? student_district;
@JsonKey(name: "student_state")
String? student_state;
@JsonKey(name: "student_pin")
String? student_pin;

  factory Detail.fromJson(Map<String, dynamic> json) =>
      _$DetailFromJson(json);

  Map<String, dynamic> toJson() => _$DetailToJson(this);


}