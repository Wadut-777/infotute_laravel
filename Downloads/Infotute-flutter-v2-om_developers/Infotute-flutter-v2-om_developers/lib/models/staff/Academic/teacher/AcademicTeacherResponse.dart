import 'package:json_annotation/json_annotation.dart';
part 'AcademicTeacherResponse.g.dart';

@JsonSerializable()
class AcademicTeacherResponse {
  AcademicTeacherResponse({
      this.teacherList,});

 @JsonKey(name: "teacher_list")
  List<TeacherList>? teacherList;


  factory AcademicTeacherResponse.fromJson(Map<String, dynamic> json) =>
      _$AcademicTeacherResponseFromJson(json);

  Map<String, dynamic> toJson() => _$AcademicTeacherResponseToJson(this);
}

@JsonSerializable()
class TeacherList {
  TeacherList({
    this.teacherUniqueId,
    this.teacherName,
    this.teacherImage,
    this.teacherDesignation,
    this.teacherPhone,
    this.teacherEmail,
    this.teacherStatus,});

  @JsonKey(name: "teacher_unique_id")
  String? teacherUniqueId;
  @JsonKey(name: "teacher_name")
  String? teacherName;
  @JsonKey(name: "teacher_image")
  String? teacherImage;
  @JsonKey(name: "teacher_designation")
  String? teacherDesignation;
  @JsonKey(name: "teacher_phone")
  String? teacherPhone;
  @JsonKey(name: "teacher_email")
  String? teacherEmail;
  @JsonKey(name: "teacher_status")
  String? teacherStatus;

  factory TeacherList.fromJson(Map<String, dynamic> json) =>
      _$TeacherListFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherListToJson(this);
}