import 'package:json_annotation/json_annotation.dart';
part 'StudentComplainSearchResponse.g.dart';

@JsonSerializable()
class StudentComplainSearchResponse {
  StudentComplainSearchResponse({
      this.allComplainList,});

  @JsonKey(name: "all_complain_list")
  List<AllComplainList>? allComplainList;

  factory StudentComplainSearchResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentComplainSearchResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentComplainSearchResponseToJson(this);
}

@JsonSerializable()
class AllComplainList {
  AllComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;

  factory AllComplainList.fromJson(Map<String, dynamic> json) =>
      _$AllComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$AllComplainListToJson(this);
}

@JsonSerializable()
class Assign {
  Assign({
    this.unique_id,
    this.name,
    this.assign_date,
    this.photo,});

  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "assign_date")
  String? assign_date;
  @JsonKey(name: "photo")
  String? photo;

  factory Assign.fromJson(Map<String, dynamic> json) =>
      _$AssignFromJson(json);

  Map<String, dynamic> toJson() => _$AssignToJson(this);
}

@JsonSerializable()
class RaisedBy {
  RaisedBy({
    this.unique_id,
    this.name,
    this.user_type,
    this.photo,});

 @JsonKey(name: "unique_id")
  String? unique_id;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "user_type")
  String? user_type;
 @JsonKey(name: "photo")
  String? photo;

  factory RaisedBy.fromJson(Map<String, dynamic> json) =>
      _$RaisedByFromJson(json);

  Map<String, dynamic> toJson() => _$RaisedByToJson(this);

}