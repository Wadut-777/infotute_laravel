import 'package:json_annotation/json_annotation.dart';

part 'CreateStudentVisitResponse.g.dart';

@JsonSerializable()
class CreateStudentVisitResponse {
  CreateStudentVisitResponse({
      this.status, 
      this.message, 
      this.new_visit_data,});

 @JsonKey(name: "status")
  String? status;
 @JsonKey(name: "message")
  String? message;
 @JsonKey(name: "new_visit_data")
  NewVisitData? new_visit_data;

  factory CreateStudentVisitResponse.fromJson(Map<String, dynamic> json) =>
      _$CreateStudentVisitResponseFromJson(json);

  Map<String, dynamic> toJson() => _$CreateStudentVisitResponseToJson(this);

}

@JsonSerializable()
class NewVisitData {
  NewVisitData({
    this.visitor_number,
    this.name,
    this.email,
    this.phone,
    this.image,
    this.coming_from,
    this.meet_to,
    this.representing,
    this.along_with_name,
    this.visit_time,
    this.check_in,
    this.check_out,
    this.status,});

  @JsonKey(name: "visitor_number")
  String? visitor_number;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "email")
  String? email;
  @JsonKey(name: "phone")
  String? phone;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "coming_from")
  String? coming_from;
  @JsonKey(name: "meet_to")
  MeetTo? meet_to;
  @JsonKey(name: "representing")
  String? representing;
  @JsonKey(name: "along_with_name")
  List<AlongWithName>? along_with_name;
  @JsonKey(name: "visit_time")
  String? visit_time;
  @JsonKey(name: "check_in")
  String? check_in;
  @JsonKey(name: "check_out")
  String? check_out;
  @JsonKey(name: "status")
  String? status;

  factory NewVisitData.fromJson(Map<String, dynamic> json) =>
      _$NewVisitDataFromJson(json);

  Map<String, dynamic> toJson() => _$NewVisitDataToJson(this);

}

@JsonSerializable()
class MeetTo {
  MeetTo({
    this.unique_id,
    this.name,});

  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "name")
  String? name;

  factory MeetTo.fromJson(Map<String, dynamic> json) =>
      _$MeetToFromJson(json);

  Map<String, dynamic> toJson() => _$MeetToToJson(this);

}

@JsonSerializable()
class AlongWithName {
  AlongWithName({
    this.name,});

  @JsonKey(name: "name")
  String? name;

  factory AlongWithName.fromJson(Map<String, dynamic> json) =>
      _$AlongWithNameFromJson(json);

  Map<String, dynamic> toJson() => _$AlongWithNameToJson(this);
}