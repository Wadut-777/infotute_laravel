import 'package:json_annotation/json_annotation.dart';

part 'ClassScheduleResponse.g.dart';

@JsonSerializable()
class ClassScheduleResponse {
  ClassScheduleResponse({
      this.class_teacher,
      this.periods, 
      this.holiday, 
      this.notification, 
      this.alerts,});

 @JsonKey(name: "class_teacher")
  ClassTeacher? class_teacher;
 @JsonKey(name: "periods")
  List<Periods>? periods;
 @JsonKey(name: "holiday")
  String? holiday;
 @JsonKey(name: "notification")
  List<Notification>? notification;
 @JsonKey(name: "alerts")
  List<dynamic>? alerts;

  factory ClassScheduleResponse.fromJson(Map<String, dynamic> json) =>
      _$ClassScheduleResponseFromJson(json);

  Map<String, dynamic> toJson() => _$ClassScheduleResponseToJson(this);


}

@JsonSerializable()
class ClassTeacher {
  ClassTeacher({
    this.unique_id,
    this.name,
    this.mobile,
    this.image,
    this.email,});

  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "mobile")
  String? mobile;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "email")
  String? email;

  factory ClassTeacher.fromJson(Map<String, dynamic> json) =>
      _$ClassTeacherFromJson(json);

  Map<String, dynamic> toJson() => _$ClassTeacherToJson(this);

}

@JsonSerializable()
class Periods {
  Periods({
    this.id,
    this.name,
    this.subjectType,
    this.subject,
    this.subjectCategory,
    this.teacher,
    this.startTime,
    this.endTime,
    this.roomName,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "subject_type")
  String? subjectType;
  @JsonKey(name: "subject")
  String? subject;
  @JsonKey(name: "subject_category")
  SubjectCategory? subjectCategory;
  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "start_time")
  String? startTime;
  @JsonKey(name: "end_time")
  String? endTime;
  @JsonKey(name: "room_name")
  String? roomName;

  factory Periods.fromJson(Map<String, dynamic> json) =>
      _$PeriodsFromJson(json);

  Map<String, dynamic> toJson() => _$PeriodsToJson(this);
}

@JsonSerializable()
class SubjectCategory {
  SubjectCategory({
    this.categoryShortCode,
    this.categoryName,});

 @JsonKey(name: "category_short_code")
  String? categoryShortCode;
 @JsonKey(name: "category_name")
  String? categoryName;

  factory SubjectCategory.fromJson(Map<String, dynamic> json) =>
      _$SubjectCategoryFromJson(json);

  Map<String, dynamic> toJson() => _$SubjectCategoryToJson(this);
}

@JsonSerializable()
class Notification {
  Notification({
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

  factory Notification.fromJson(Map<String, dynamic> json) =>
      _$NotificationFromJson(json);

  Map<String, dynamic> toJson() => _$NotificationToJson(this);

}