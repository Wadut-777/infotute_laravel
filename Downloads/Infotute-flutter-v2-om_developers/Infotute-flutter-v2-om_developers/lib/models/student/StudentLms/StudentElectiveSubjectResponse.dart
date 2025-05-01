import 'package:json_annotation/json_annotation.dart';
part 'StudentElectiveSubjectResponse.g.dart';

@JsonSerializable()
class StudentElectiveSubjectResponse {
  StudentElectiveSubjectResponse({
      this.subjects,});

 @JsonKey(name: "subjects")
  List<Subjects>? subjects;


  factory StudentElectiveSubjectResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentElectiveSubjectResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentElectiveSubjectResponseToJson(this);

}

@JsonSerializable()
class Subjects {
  Subjects({
    this.id,
    this.code,
    this.name,
    this.subject_type,
    this.subject_image,
    this.teacher,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "code")
  String? code;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "subject_type")
  String? subject_type;
 @JsonKey(name: "subject_image")
  String? subject_image;
 @JsonKey(name: "teacher")
  String? teacher;

  factory Subjects.fromJson(Map<String, dynamic> json) =>
      _$SubjectsFromJson(json);

  Map<String, dynamic> toJson() => _$SubjectsToJson(this);

}