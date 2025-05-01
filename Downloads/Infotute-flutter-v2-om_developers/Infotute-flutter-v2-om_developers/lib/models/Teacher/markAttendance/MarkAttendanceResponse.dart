import 'package:json_annotation/json_annotation.dart';
part 'MarkAttendanceResponse.g.dart';

@JsonSerializable()
class MarkAttendanceResponse {
  MarkAttendanceResponse({
      this.attendanceStatus,});

  @JsonKey(name: "attendance_status")
  List<AttendanceStatus>? attendanceStatus;

  factory MarkAttendanceResponse.fromJson(Map<String, dynamic> json) =>
      _$MarkAttendanceResponseFromJson(json);

  Map<String, dynamic> toJson() => _$MarkAttendanceResponseToJson(this);
}

@JsonSerializable()
class AttendanceStatus {
  AttendanceStatus({
    this.id,
    this.name,
    this.code,
    this.color,
    this.users,
    this.holiday,});

@JsonKey(name: "id")
  String? id;
@JsonKey(name: "name")
  String? name;
@JsonKey(name: "code")
  String? code;
@JsonKey(name: "color")
  String? color;
@JsonKey(name: "users")
  List<Users>? users;
@JsonKey(name: "holiday")
  String? holiday;

  factory AttendanceStatus.fromJson(Map<String, dynamic> json) =>
      _$AttendanceStatusFromJson(json);

  Map<String, dynamic> toJson() => _$AttendanceStatusToJson(this);
}

@JsonSerializable()
class Users {
  Users({
    this.uniqueId,
    this.name,
    this.image,
    this.className,
    this.section,
    this.rollNo,
    this.admissionNo,
    this.userPhone,
    this.userEmail,
    this.fatherName,
    this.statusName,
    this.statusCode,
    this.statusColor,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "class_name")
  String? className;
  @JsonKey(name: "section")
  String? section;
  @JsonKey(name: "roll_no")
  String? rollNo;
  @JsonKey(name: "admission_no")
  String? admissionNo;
  @JsonKey(name: "user_phone")
  String? userPhone;
  @JsonKey(name: "user_email")
  String? userEmail;
  @JsonKey(name: "father_name")
  String? fatherName;
  @JsonKey(name: "status_name")
  String? statusName;
  @JsonKey(name: "status_code")
  String? statusCode;
  @JsonKey(name: "status_color")
  String? statusColor;

  factory Users.fromJson(Map<String, dynamic> json) =>
      _$UsersFromJson(json);

  Map<String, dynamic> toJson() => _$UsersToJson(this);

}