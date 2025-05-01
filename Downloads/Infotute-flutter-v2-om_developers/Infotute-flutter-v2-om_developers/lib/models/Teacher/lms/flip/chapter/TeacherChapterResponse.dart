import 'package:json_annotation/json_annotation.dart';
part 'TeacherChapterResponse.g.dart';


@JsonSerializable()
class TeacherChapterResponse {
  TeacherChapterResponse({
      this.teacher, 
      this.subject, 
      this.subjectImage, 
      this.chapters,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "subject_image")
  String? subjectImage;
  @JsonKey(name: "chapters")
  List<Chapters>? chapters;

  factory TeacherChapterResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherChapterResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherChapterResponseToJson(this);

}

@JsonSerializable()
class Chapters {
  Chapters({
    this.id,
    this.title,
    this.objective,
    this.scheduleStartDate,
    this.scheduleEndDate,
    this.scheduleVerifiedBy,
    this.completeStartDate,
    this.completeEndDate,
    this.status,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "objective")
  String? objective;
  @JsonKey(name: "schedule_start_date")
  String? scheduleStartDate;
  @JsonKey(name: "schedule_end_date")
  String? scheduleEndDate;
  @JsonKey(name: "schedule_verified_by")
  ScheduleVerifiedBy? scheduleVerifiedBy;
  @JsonKey(name: "complete_start_date")
  String? completeStartDate;
  @JsonKey(name: "complete_end_date")
  String? completeEndDate;
  @JsonKey(name: "status")
  String? status;

  factory Chapters.fromJson(Map<String, dynamic> json) =>
      _$ChaptersFromJson(json);

  Map<String, dynamic> toJson() => _$ChaptersToJson(this);
}

@JsonSerializable()
class ScheduleVerifiedBy {
  ScheduleVerifiedBy({
    this.uniqueId,
    this.name,
    this.image,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "image")
  String? image;

  factory ScheduleVerifiedBy.fromJson(Map<String, dynamic> json) =>
      _$ScheduleVerifiedByFromJson(json);

  Map<String, dynamic> toJson() => _$ScheduleVerifiedByToJson(this);
}