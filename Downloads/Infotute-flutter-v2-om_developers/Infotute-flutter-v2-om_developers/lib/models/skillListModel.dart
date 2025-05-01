import 'package:json_annotation/json_annotation.dart';
part 'skillListModel.g.dart';

@JsonSerializable()
class SkillListResponse {
  SkillListResponse({
    this.skillList,});

  @JsonKey(name: "skills_list")
  List<SkillList>? skillList;


  factory SkillListResponse.fromJson(Map<String, dynamic> json) =>
      _$SkillListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$SkillListResponseToJson(this);
}

@JsonSerializable()
class SkillList {
  SkillList({
    this.id,
    this.name,
    this.type,
  });

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "type")
  String? type;


  factory SkillList.fromJson(Map<String, dynamic> json) =>
      _$SkillListFromJson(json);

  Map<String, dynamic> toJson() => _$SkillListToJson(this);
}