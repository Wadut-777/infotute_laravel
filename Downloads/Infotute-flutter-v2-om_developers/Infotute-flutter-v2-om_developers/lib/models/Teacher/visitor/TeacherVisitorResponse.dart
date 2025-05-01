import 'package:json_annotation/json_annotation.dart';
part 'TeacherVisitorResponse.g.dart';

@JsonSerializable()
class TeacherVisitorResponse {
  TeacherVisitorResponse({
      this.visitorsList,});

  @JsonKey(name: "visitors_list")
  List<VisitorsList>? visitorsList;

  factory TeacherVisitorResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherVisitorResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherVisitorResponseToJson(this);
}


@JsonSerializable()
class VisitorsList {
  VisitorsList({
    this.visitorNumber,
    this.name,
    this.email,
    this.phone,
    this.image,
    this.comingFrom,
    this.meetTo,
    this.representing,
    this.alongWithName,
    this.visitTime,
    this.checkIn,
    this.checkOut,
    this.status,});

  @JsonKey(name: "visitor_number")
  String? visitorNumber;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "email")
  String? email;
  @JsonKey(name: "phone")
  String? phone;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "coming_from")
  String? comingFrom;
  @JsonKey(name: "meet_to")
  MeetTo? meetTo;
  @JsonKey(name: "representing")
  String? representing;
  @JsonKey(name: "along_with_name")
  List<AlongWithName>? alongWithName;
  @JsonKey(name: "visit_time")
  String? visitTime;
  @JsonKey(name: "check_in")
  String? checkIn;
  @JsonKey(name: "check_out")
  String? checkOut;
  @JsonKey(name: "status")
  String? status;

  factory VisitorsList.fromJson(Map<String, dynamic> json) =>
      _$VisitorsListFromJson(json);

  Map<String, dynamic> toJson() => _$VisitorsListToJson(this);

}

@JsonSerializable()
class MeetTo {
  MeetTo({
    this.uniqueId,
    this.name,});

 @JsonKey(name: "unique_id")
  String? uniqueId;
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