import 'package:json_annotation/json_annotation.dart';
part 'TeacherSubjectsResponse.g.dart';

@JsonSerializable()
class TeacherSubjectsResponse {
  TeacherSubjectsResponse({
      this.classId, 
      this.sectionId, 
      this.subjects,});

 @JsonKey(name: "class_id")
  String? classId;
 @JsonKey(name: "section_id")
  String? sectionId;
 @JsonKey(name: "subjects")
  List<Subjects>? subjects;

  factory TeacherSubjectsResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherSubjectsResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherSubjectsResponseToJson(this);
}

@JsonSerializable()
class Subjects {
  Subjects({
    this.id,
    this.name,
    this.code,
    this.subjectType,
    this.description,
    this.image,
    this.discussions,
    this.contents,
    this.homeworks,
    this.workshops,
    this.assignments,
    this.quizzes,
    this.assessments,
    this.students,
    this.rating,
    this.badges,
    this.certificates,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "code")
  String? code;
  @JsonKey(name: "subject_type")
  String? subjectType;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "discussions")
  String? discussions;
  @JsonKey(name: "contents")
  String? contents;
  @JsonKey(name: "homeworks")
  String? homeworks;
  @JsonKey(name: "workshops")
  String? workshops;
  @JsonKey(name: "assignments")
  String? assignments;
  @JsonKey(name: "quizzes")
  String? quizzes;
  @JsonKey(name: "assessments")
  String? assessments;
  @JsonKey(name: "students")
  String? students;
  @JsonKey(name: "rating")
  String? rating;
  @JsonKey(name: "badges")
  String? badges;
  @JsonKey(name: "certificates")
  String? certificates;

  factory Subjects.fromJson(Map<String, dynamic> json) =>
      _$SubjectsFromJson(json);

  Map<String, dynamic> toJson() => _$SubjectsToJson(this);

}
