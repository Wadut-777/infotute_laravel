import 'package:json_annotation/json_annotation.dart';
part 'GradePeriodsListResponse.g.dart';

@JsonSerializable()
class GradePeriodsListResponse {
  GradePeriodsListResponse({
      this.gradePeriodList,});

 @JsonKey(name: "grade_period_list")
  List<GradePeriodList>? gradePeriodList;


  factory GradePeriodsListResponse.fromJson(Map<String, dynamic> json) =>
      _$GradePeriodsListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$GradePeriodsListResponseToJson(this);
}

@JsonSerializable()
class GradePeriodList {
  GradePeriodList({
    this.id,
    this.name,
    this.weight,
    this.coRemarkId
  });

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "weight")
  String? weight;
 @JsonKey(name: "co_remark_id")
  String? coRemarkId;


  factory GradePeriodList.fromJson(Map<String, dynamic> json) =>
      _$GradePeriodListFromJson(json);

  Map<String, dynamic> toJson() => _$GradePeriodListToJson(this);
}