import 'package:json_annotation/json_annotation.dart';
part 'StudentCreateComplainResponse.g.dart';


@JsonSerializable()
class StudentCreateComplainResponse {
  StudentCreateComplainResponse({
      this.status, 
      this.message, 
      this.complain,});

  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "message")
  String? message;
  @JsonKey(name: "complain")
  Complain? complain;


  factory StudentCreateComplainResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentCreateComplainResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentCreateComplainResponseToJson(this);

}


@JsonSerializable()
class Complain {
  Complain({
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


  factory Complain.fromJson(Map<String, dynamic> json) =>
      _$ComplainFromJson(json);

  Map<String, dynamic> toJson() => _$ComplainToJson(this);
}

@JsonSerializable()
class Assign {
  Assign({
    this.unique_id,
    this.name,
    this.assign_date,});

 @JsonKey(name: "unique_id")
  String? unique_id;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "assign_date")
  String? assign_date;


  factory Assign.fromJson(Map<String, dynamic> json) =>
      _$AssignFromJson(json);

  Map<String, dynamic> toJson() => _$AssignToJson(this);
}

@JsonSerializable()
class RaisedBy {
  RaisedBy({
    this.unique_id,
    this.name,
    this.user_type,});

  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "user_type")
  String? user_type;

  factory RaisedBy.fromJson(Map<String, dynamic> json) =>
      _$RaisedByFromJson(json);

  Map<String, dynamic> toJson() => _$RaisedByToJson(this);

}
