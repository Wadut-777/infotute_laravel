import 'package:json_annotation/json_annotation.dart';

part 'FlipClassChapterResponse.g.dart';

@JsonSerializable()
class FlipClassChapterResponse {
  FlipClassChapterResponse({
      this.teacher, 
      this.subject, 
      this.chapter_name,
      this.lectures,});

 @JsonKey(name: "teacher")
  String? teacher;
 @JsonKey(name: "Subject")
  String? subject;
 @JsonKey(name: "chapter_name")
  String? chapter_name;
 @JsonKey(name: "lectures")
  List<Lectures>? lectures;

  factory FlipClassChapterResponse.fromJson(Map<String, dynamic> json) =>
      _$FlipClassChapterResponseFromJson(json);

  Map<String, dynamic> toJson() => _$FlipClassChapterResponseToJson(this);

}

@JsonSerializable()
class Lectures {
  Lectures({
    this.id,
    this.name,
    this.introduction,
    this.schedule_start_date,
    this.schedule_end_date,
    this.schedule_verified_by,
    this.complete_start_date,
    this.complete_end_date,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "introduction")
  String? introduction;
  @JsonKey(name: "schedule_start_date")
  String? schedule_start_date;
  @JsonKey(name: "schedule_end_date")
  String? schedule_end_date;
  @JsonKey(name: "schedule_verified_by")
  ScheduleVerifiedBy? schedule_verified_by;
  @JsonKey(name: "complete_start_date")
  String? complete_start_date;
  @JsonKey(name: "complete_end_date")
  String? complete_end_date;

  factory Lectures.fromJson(Map<String, dynamic> json) =>
      _$LecturesFromJson(json);

  Map<String, dynamic> toJson() => _$LecturesToJson(this);
}

@JsonSerializable()
class ScheduleVerifiedBy {
  ScheduleVerifiedBy({
    this.unique_id,
    this.name,
    this.image,});

  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "image")
  String? image;

  factory ScheduleVerifiedBy.fromJson(Map<String, dynamic> json) =>
      _$ScheduleVerifiedByFromJson(json);

  Map<String, dynamic> toJson() => _$ScheduleVerifiedByToJson(this);

}