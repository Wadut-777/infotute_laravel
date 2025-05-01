import 'package:json_annotation/json_annotation.dart';

part 'TeacherTaskScheduleResponse.g.dart';

@JsonSerializable()
class TeacherTaskScheduleResponse {
  TeacherTaskScheduleResponse({
      this.todayClasses, 
      this.holiday, 
      this.notifications, 
      this.alerts,});

  @JsonKey(name: "today_classes")
  List<TodayClasses>? todayClasses;
  @JsonKey(name: "holiday")
  String? holiday;
  @JsonKey(name: "notifications")
  List<Notifications>? notifications;
  @JsonKey(name: "alerts")
  List<dynamic>? alerts;

  factory TeacherTaskScheduleResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherTaskScheduleResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherTaskScheduleResponseToJson(this);

}

@JsonSerializable()
class TodayClasses {
  TodayClasses({
  this.id,
  this.name,
  this.subjectType,
  this.periodId,
  this.periodName,
  this.todayClass,
  this.section,
  this.sectionCode,
  this.location,
  this.startTime,
  this.endTime,
  this.introduction,
  this.subjectImage,
  this.subjectTag,});

@JsonKey(name: "id")
String? id;
@JsonKey(name: "name")
String? name;
@JsonKey(name: "subject_type")
String? subjectType;
@JsonKey(name: "period_id")
String? periodId;
@JsonKey(name: "period_name")
String? periodName;
@JsonKey(name: "class")
String? todayClass;
@JsonKey(name: "section")
String? section;
@JsonKey(name: "section_code")
String? sectionCode;
@JsonKey(name: "location")
String? location;
@JsonKey(name: "start_time")
String? startTime;
@JsonKey(name: "end_time")
String? endTime;
@JsonKey(name: "introduction")
String? introduction;
@JsonKey(name: "subject_image")
String? subjectImage;
@JsonKey(name: "subject_tag")
String? subjectTag;

  factory TodayClasses.fromJson(Map<String, dynamic> json) =>
      _$TodayClassesFromJson(json);

  Map<String, dynamic> toJson() => _$TodayClassesToJson(this);
}


@JsonSerializable()
class Notifications {
  Notifications({
    this.id,
    this.title,
    this.description,
    this.type,
    this.createdAt,
    this.readAt,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "created_at")
  String? createdAt;
  @JsonKey(name: "read_at")
  String? readAt;

  factory Notifications.fromJson(Map<String, dynamic> json) =>
      _$NotificationsFromJson(json);

  Map<String, dynamic> toJson() => _$NotificationsToJson(this);

}