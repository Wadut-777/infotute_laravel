import 'package:json_annotation/json_annotation.dart';

part 'StudentLmsSubjectResponse.g.dart';


@JsonSerializable()
class StudentLmsSubjectResponse {
  StudentLmsSubjectResponse({
      this.subjects,});

  @JsonKey(name: "subjects")
  List<Subjects>? subjects;


  factory StudentLmsSubjectResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentLmsSubjectResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentLmsSubjectResponseToJson(this);

}

@JsonSerializable()
class Subjects {
  Subjects({
    this.id,
    this.code,
    this.name,
    this.subject_type,
    this.subject_image,
    this.teacher,
    this.teacher_unique_id,
    this.discussions,
    this.contents,
    this.homeworks,
    this.workshops,
    this.assignments,
    this.quizzes,
    this.gradings,
    this.status,
    this.rating,
    this.tags,});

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
 @JsonKey(name: "teacher_unique_id")
  String? teacher_unique_id;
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
 @JsonKey(name: "gradings")
  String? gradings;
 @JsonKey(name: "status")
  Status? status;
 @JsonKey(name: "rating")
  String? rating;
 @JsonKey(name: "tags")
  List<String>? tags;

  factory Subjects.fromJson(Map<String, dynamic> json) =>
      _$SubjectsFromJson(json);

  Map<String, dynamic> toJson() => _$SubjectsToJson(this);

}

@JsonSerializable()
class Status {
  Status({
    this.complete,
    this.pending,});

 @JsonKey(name: "complete")
  String? complete;
 @JsonKey(name: "pending")
  String? pending;

  factory Status.fromJson(Map<String, dynamic> json) =>
      _$StatusFromJson(json);

  Map<String, dynamic> toJson() => _$StatusToJson(this);

}