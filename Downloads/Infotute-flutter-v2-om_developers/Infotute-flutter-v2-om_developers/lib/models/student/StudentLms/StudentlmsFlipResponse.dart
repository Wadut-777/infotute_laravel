import 'package:json_annotation/json_annotation.dart';

part 'StudentlmsFlipResponse.g.dart';

@JsonSerializable()
class StudentLmsFlipResponse {
  StudentLmsFlipResponse({
      this.teacher, 
      this.subject, 
      this.subject_image,
      this.chapters,});

@JsonKey(name: "teacher")
  String? teacher;
@JsonKey(name: "Subject")
  String? subject;
@JsonKey(name: "subject_image")
  String? subject_image;
@JsonKey(name: "chapters")
  List<Chapters>? chapters;


  factory StudentLmsFlipResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentLmsFlipResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentLmsFlipResponseToJson(this);
}

@JsonSerializable()
class Chapters {
  Chapters({
    this.id,
    this.created_by,
    this.name,
    this.objective,
    this.schedule_start_date,
    this.schedule_end_date,
    this.schedule_verified_by,
    this.complete_start_date,
    this.complete_end_date,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "created_by")
  String? created_by;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "objective")
  String? objective;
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

  factory Chapters.fromJson(Map<String, dynamic> json) =>
      _$ChaptersFromJson(json);

  Map<String, dynamic> toJson() => _$ChaptersToJson(this);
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