import 'package:json_annotation/json_annotation.dart';
part 'AcademicSubjectResponse.g.dart';


@JsonSerializable()
class AcademicSubjectResponse {
  AcademicSubjectResponse({
      this.subjects,});

@JsonKey(name: "subjects")
  List<Subjects>? subjects;


  factory AcademicSubjectResponse.fromJson(Map<String, dynamic> json) =>
      _$AcademicSubjectResponseFromJson(json);

  Map<String, dynamic> toJson() => _$AcademicSubjectResponseToJson(this);
}

@JsonSerializable()
class Subjects {
  Subjects({
    this.id,
    this.code,
    this.name,
    this.subjectType,
    this.subjectImage,
    this.teacher,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "code")
  String? code;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "subject_type")
  String? subjectType;
  @JsonKey(name: "subject_image")
  String? subjectImage;
  @JsonKey(name: "teacher")
  String? teacher;


  factory Subjects.fromJson(Map<String, dynamic> json) =>
      _$SubjectsFromJson(json);

  Map<String, dynamic> toJson() => _$SubjectsToJson(this);
}