import 'package:json_annotation/json_annotation.dart';
part 'StudentMilSubjectResponse.g.dart';


@JsonSerializable()
class StudentMilSubjectResponse {
  StudentMilSubjectResponse({
      this.subjects,});

  @JsonKey(name: "subjects")
  List<Subjects>? subjects;



  factory StudentMilSubjectResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentMilSubjectResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentMilSubjectResponseToJson(this);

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