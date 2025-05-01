import 'package:json_annotation/json_annotation.dart';
part 'studentListModel.g.dart';

@JsonSerializable()
class StudentListResponse {
  StudentListResponse({
    this.skillList,});

  @JsonKey(name: "skills_list")
  List<StudentSkillList>? skillList;


  factory StudentListResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentListResponseToJson(this);
}

@JsonSerializable()
class StudentSkillList{

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "roll_no")
  String? rollNo;
  @JsonKey(name: "photo")
  String? photo;
  @JsonKey(name: "skill_details")
  SkillDetails? skillDetails;

  StudentSkillList({this.uniqueId, this.name, this.rollNo,this.photo,this.skillDetails});

  factory StudentSkillList.fromJson(Map<String, dynamic> json) =>
      _$StudentSkillListFromJson(json);

  Map<String, dynamic> toJson() => _$StudentSkillListToJson(this);
}

@JsonSerializable()
class SkillDetails{
  @JsonKey(name: "result")
  String? result;
  @JsonKey(name: "result_grade")
  String? resultGrade;
  @JsonKey(name: "element_name")
  String? elementName;
  @JsonKey(name: "comment")
  String? comment;
  @JsonKey(name: "abs")
  String? abs;

  SkillDetails({this.result, this.resultGrade, this.elementName, this.comment, this.abs});

  factory SkillDetails.fromJson(Map<String, dynamic> json) =>
      _$SkillDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$SkillDetailsToJson(this);

}