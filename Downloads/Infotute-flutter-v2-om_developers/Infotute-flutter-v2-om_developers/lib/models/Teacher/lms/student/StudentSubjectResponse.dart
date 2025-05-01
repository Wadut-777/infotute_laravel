import 'package:json_annotation/json_annotation.dart';

part 'StudentSubjectResponse.g.dart';

@JsonSerializable()
class StudentSubjectResponse {
  StudentSubjectResponse({
    this.studentList,
  });

  @JsonKey(name: "student_list")
  List<StudentList>? studentList;

  factory StudentSubjectResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentSubjectResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentSubjectResponseToJson(this);
}

@JsonSerializable()
class StudentList {
  StudentList({
    this.studentUniqueId,
    this.studentName,
    this.studentImage,
    this.studentPhone,
    this.studentEmail,
    this.assigned,
  });

  @JsonKey(name: "student_unique_id")
  String? studentUniqueId;
  @JsonKey(name: "student_name")
  String? studentName;
  @JsonKey(name: "student_image")
  String? studentImage;
  @JsonKey(name: "student_phone")
  String? studentPhone;
  @JsonKey(name: "student_email")
  String? studentEmail;
  @JsonKey(name: "assigned")
  String? assigned;

  factory StudentList.fromJson(Map<String, dynamic> json) =>
      _$StudentListFromJson(json);

  Map<String, dynamic> toJson() => _$StudentListToJson(this);
}
