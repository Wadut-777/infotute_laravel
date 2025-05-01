import 'package:json_annotation/json_annotation.dart';
part 'TeacherLectureResponse.g.dart';


@JsonSerializable()
class TeacherLectureResponse {
  TeacherLectureResponse({
      this.teacher, 
      this.subject, 
      this.chapterName, 
      this.lectures,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "chapter_name")
  String? chapterName;
  @JsonKey(name: "lectures")
  List<Lectures>? lectures;

  factory TeacherLectureResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherLectureResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherLectureResponseToJson(this);
}

@JsonSerializable()
class Lectures {
  Lectures({
    this.id,
    this.title,
    this.description,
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
  @JsonKey(name: "description")
  String? description;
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

  factory Lectures.fromJson(Map<String, dynamic> json) =>
      _$LecturesFromJson(json);

  Map<String, dynamic> toJson() => _$LecturesToJson(this);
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