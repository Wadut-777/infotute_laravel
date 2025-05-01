import 'package:json_annotation/json_annotation.dart';
part 'ComplainSearchResponse.g.dart';

@JsonSerializable()
class ComplainSearchResponse {
  ComplainSearchResponse({
      this.allComplainList,});

  @JsonKey(name: "all_complain_list")
  List<AllComplainList>? allComplainList;

  factory ComplainSearchResponse.fromJson(Map<String, dynamic> json) =>
      _$ComplainSearchResponseFromJson(json);

  Map<String, dynamic> toJson() => _$ComplainSearchResponseToJson(this);

}

@JsonSerializable()
class AllComplainList {
  AllComplainList({
    this.id,
    this.title,
    this.description,
    this.complainUniqueId,
    this.complainCategory,
    this.status,
    this.assign,
    this.issueDate,
    this.raisedBy,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complainUniqueId;
  @JsonKey(name: "complain_category")
  String? complainCategory;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issueDate;
  @JsonKey(name: "raised_by")
  RaisedBy? raisedBy;

  factory AllComplainList.fromJson(Map<String, dynamic> json) =>
      _$AllComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$AllComplainListToJson(this);
}

@JsonSerializable()
class Assign {
  Assign({
    this.uniqueId,
    this.name,
    this.assignDate,
    this.photo,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "assign_date")
  String? assignDate;
  @JsonKey(name: "photo")
  String? photo;

  factory Assign.fromJson(Map<String, dynamic> json) =>
      _$AssignFromJson(json);

  Map<String, dynamic> toJson() => _$AssignToJson(this);
}

@JsonSerializable()
class RaisedBy {
  RaisedBy({
    this.uniqueId,
    this.name,
    this.userType,
    this.photo,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "photo")
  String? photo;

  factory RaisedBy.fromJson(Map<String, dynamic> json) =>
      _$RaisedByFromJson(json);

  Map<String, dynamic> toJson() => _$RaisedByToJson(this);
}