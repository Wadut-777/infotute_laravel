import 'package:json_annotation/json_annotation.dart';
part 'GradeListResponse.g.dart';


@JsonSerializable()
class GradeListResponse {
  GradeListResponse({
      this.gradeList,});

  @JsonKey(name: "grade_list")
  List<GradeList>? gradeList;

  factory GradeListResponse.fromJson(Map<String, dynamic> json) =>
      _$GradeListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$GradeListResponseToJson(this);

}

@JsonSerializable()
class GradeList {
  GradeList({
    this.id,
    this.name,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;

  factory GradeList.fromJson(Map<String, dynamic> json) =>
      _$GradeListFromJson(json);

  Map<String, dynamic> toJson() => _$GradeListToJson(this);
}