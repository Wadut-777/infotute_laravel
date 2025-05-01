import 'package:json_annotation/json_annotation.dart';
part 'StaffResponse.g.dart';


@JsonSerializable()
class StaffResponse {
  StaffResponse({
      this.staff,});

 @JsonKey(name: "staff")
  Staff? staff;


  factory StaffResponse.fromJson(Map<String, dynamic> json) =>
      _$StaffResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StaffResponseToJson(this);
}

@JsonSerializable()
class Staff {
  Staff({
    this.uniqueId,
    this.pushNotificationCount,
    this.smsMailCount,
    this.details,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "push_notification_count")
  String? pushNotificationCount;
  @JsonKey(name: "sms_mail_count")
  String? smsMailCount;
  @JsonKey(name: "details")
  Details? details;

  factory Staff.fromJson(Map<String, dynamic> json) =>
      _$StaffFromJson(json);

  Map<String, dynamic> toJson() => _$StaffToJson(this);
}

@JsonSerializable()
class Details {
  Details({
    this.staffFirstName,
    this.staffPhoto,
    this.staffLastName,
    this.staffPhone,
    this.staffEmail,
    this.staffGender,
    this.middleName,
    this.staffDob,
    this.staffDesignation,
    this.dateofJoining,
    this.fatherName,
    this.motherName,
    this.staffBloodgroup,
    this.aADHARNo,
    this.pANNo,
    this.staffVill,
    this.staffPo,
    this.staffPs,
    this.staffDistrict,
    this.staffState,
    this.staffPin,});

 @JsonKey(name: "staff_first_name")
  String? staffFirstName;
 @JsonKey(name: "staff_photo")
  String? staffPhoto;
 @JsonKey(name: "staff_last_name")
  String? staffLastName;
 @JsonKey(name: "staff_phone")
  String? staffPhone;
 @JsonKey(name: "staff_email")
  String? staffEmail;
 @JsonKey(name: "staff_gender")
  String? staffGender;
 @JsonKey(name: "Middle Name")
  String? middleName;
 @JsonKey(name: "staff_dob")
  String? staffDob;
 @JsonKey(name: "staff_designation")
  String? staffDesignation;
 @JsonKey(name: "Date of Joining")
  String? dateofJoining;
 @JsonKey(name: "Father Name")
  String? fatherName;
 @JsonKey(name: "Mother Name")
  String? motherName;
 @JsonKey(name: "staff_bloodgroup")
  String? staffBloodgroup;
 @JsonKey(name: "AADHAR No")
  String? aADHARNo;
 @JsonKey(name: "PAN No")
  String? pANNo;
 @JsonKey(name: "staff_vill")
  String? staffVill;
 @JsonKey(name: "staff_po")
  String? staffPo;
 @JsonKey(name: "staff_ps")
  String? staffPs;
 @JsonKey(name: "staff_district")
  String? staffDistrict;
 @JsonKey(name: "staff_state")
  String? staffState;
 @JsonKey(name: "staff_pin")
  String? staffPin;

  factory Details.fromJson(Map<String, dynamic> json) =>
      _$DetailsFromJson(json);

  Map<String, dynamic> toJson() => _$DetailsToJson(this);
}