
import 'package:json_annotation/json_annotation.dart';

part 'TeacherResponse.g.dart';

@JsonSerializable()
class TeacherResponse {
  TeacherResponse({this.passwordChange,
      this.teacher,});

  @JsonKey(name: "Teacher")
  Teacher? teacher;
  @JsonKey(name: "password_change")
  String? passwordChange;

  factory TeacherResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherResponseToJson(this);

}

@JsonSerializable()
class Teacher {
  Teacher({
    this.unique_id,
    this.classTeacherStatus,
    this.pushNotificationCount,
    this.smsMailCount,
    this.details,
  });

@JsonKey(name: "unique_id")
  String? unique_id;
@JsonKey(name: "class_teacher_status")
  String? classTeacherStatus;
@JsonKey(name: "push_notification_count")
  String? pushNotificationCount;
@JsonKey(name: "sms_mail_count")
  String? smsMailCount;
@JsonKey(name: "details")
  Details? details;


  factory Teacher.fromJson(Map<String, dynamic> json) =>
      _$TeacherFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherToJson(this);

}

@JsonSerializable()
class Details {
  Details({
    this.teacherFirstName,
    this.teacherLastName,
    this.teacherEmail,
    this.teacherGender,
    this.teacherPhone,
    this.teacherPhoto,
    this.middleName,
    this.teacherBloodgroup,
    this.dateOfJoining,
    this.fatherName,
    this.teacherDob,
    this.motherName,
    this.identificationMarkIfAny,
    this.aADHARNo,
    this.pANNo,
    this.teacherDesignation,
    this.teacherVill,
    this.teacherPo,
    this.teacherPs,
    this.teacherDistrict,
    this.teacherState,
    this.teacherPin,});

  @JsonKey(name: "teacher_first_name")
  String? teacherFirstName;
  @JsonKey(name: "teacher_last_name")
  String? teacherLastName;
  @JsonKey(name: "teacher_email")
  String? teacherEmail;
  @JsonKey(name: "teacher_gender")
  String? teacherGender;
  @JsonKey(name: "teacher_phone")
  String? teacherPhone;
  @JsonKey(name: "teacher_photo")
  String? teacherPhoto;
  @JsonKey(name: "Middle Name")
  String? middleName;
  @JsonKey(name: "teacher_bloodgroup")
  String? teacherBloodgroup;
  @JsonKey(name: "Date of Joining")
  String? dateOfJoining;
  @JsonKey(name: "Father Name")
  String? fatherName;
  @JsonKey(name: "teacher_dob")
  String? teacherDob;
  @JsonKey(name: "Mother Name")
  String? motherName;
  @JsonKey(name: "Identification Mark if Any")
  String? identificationMarkIfAny;
  @JsonKey(name: "AADHAR No")
  String? aADHARNo;
  @JsonKey(name: "PAN No")
  String? pANNo;
  @JsonKey(name: "teacher_designation")
  String? teacherDesignation;
  @JsonKey(name: "teacher_vill")
  String? teacherVill;
  @JsonKey(name: "teacher_po")
  String? teacherPo;
  @JsonKey(name: "teacher_ps")
  String? teacherPs;
  @JsonKey(name: "teacher_district")
  String? teacherDistrict;
  @JsonKey(name: "teacher_state")
  String? teacherState;
  @JsonKey(name: "teacher_pin")
  String? teacherPin;

  factory Details.fromJson(Map<String, dynamic> json) =>
      _$DetailsFromJson(json);

  Map<String, dynamic> toJson() => _$DetailsToJson(this);
}