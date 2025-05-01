
import 'package:json_annotation/json_annotation.dart';
part 'WorkshopDetailResponse.g.dart';

@JsonSerializable()
class WorkshopDetailResponse {
  WorkshopDetailResponse({
      this.teacher, 
      this.subject, 
      this.detail,});


  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "Detail")
  Detail? detail;

  factory WorkshopDetailResponse.fromJson(Map<String, dynamic> json) =>
      _$WorkshopDetailResponseFromJson(json);

  Map<String, dynamic> toJson() => _$WorkshopDetailResponseToJson(this);
}

@JsonSerializable()
class Detail {
  Detail({
    this.id,
    this.title,
    this.description,
    this.created_by,
    this.max_score,
    this.max_reattempt,
    this.start_date,
    this.start_time,
    this.end_date,
    this.end_time,
    this.attachment,
    this.enable_submit_after_end,
    this.assessment_name,
    this.grade_scale,
    this.submit_type,
    this.submit_detail,
    this.attempt_left,
    this.attempt_online,
    this.attempt_file,
    this.mark,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "created_by")
  String? created_by;
  @JsonKey(name: "max_score")
  String? max_score;
  @JsonKey(name: "max_reattempt")
  String? max_reattempt;
  @JsonKey(name: "start_date")
  String? start_date;
  @JsonKey(name: "start_time")
  String? start_time;
  @JsonKey(name: "end_date")
  String? end_date;
  @JsonKey(name: "end_time")
  String? end_time;
  @JsonKey(name: "attachment")
  List<Attachment>? attachment;
  @JsonKey(name: "enable_submit_after_end")
  String? enable_submit_after_end;
  @JsonKey(name: "assessment_name")
  String? assessment_name;
  @JsonKey(name: "grade_scale")
  GradeScale? grade_scale;
  @JsonKey(name: "submit_type")
  String? submit_type;
  @JsonKey(name: "submit_detail")
  SubmitDetail? submit_detail;
  @JsonKey(name: "attempt_left")
  String? attempt_left;
  @JsonKey(name: "attempt_online")
  String? attempt_online;
  @JsonKey(name: "attempt_file")
  List<AttemptFile>? attempt_file;
  @JsonKey(name: "mark")
  String? mark;

  factory Detail.fromJson(Map<String, dynamic> json) =>
      _$DetailFromJson(json);

  Map<String, dynamic> toJson() => _$DetailToJson(this);
}

@JsonSerializable()
class Attachment {
  Attachment({
    this.name,
    this.url,
    this.type,});


  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "url")
  String? url;
  @JsonKey(name: "type")
  String? type;

  factory Attachment.fromJson(Map<String, dynamic> json) =>
      _$AttachmentFromJson(json);

  Map<String, dynamic> toJson() => _$AttachmentToJson(this);

}

@JsonSerializable()
class GradeScale {
  GradeScale({
    this.type,
    this.name,});

  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "name")
  String? name;

  factory GradeScale.fromJson(Map<String, dynamic> json) =>
      _$GradeScaleFromJson(json);

  Map<String, dynamic> toJson() => _$GradeScaleToJson(this);
}

@JsonSerializable()
class SubmitDetail {
  SubmitDetail({
    this.word_limit,
    this.file_size,
    this.max_attachment,
    this.file_type,});

  @JsonKey(name: "word_limit")
  String? word_limit;
  @JsonKey(name: "file_size")
  String? file_size;
  @JsonKey(name: "max_attachment")
  String? max_attachment;
  @JsonKey(name: "file_type")
  List<String>? file_type;

  factory SubmitDetail.fromJson(Map<String, dynamic> json) =>
      _$SubmitDetailFromJson(json);

  Map<String, dynamic> toJson() => _$SubmitDetailToJson(this);

}

@JsonSerializable()
class AttemptFile {
  AttemptFile({
    this.id,
    this.name,
    this.type,
    this.url,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "url")
  String? url;

  factory AttemptFile.fromJson(Map<String, dynamic> json) =>
      _$AttemptFileFromJson(json);

  Map<String, dynamic> toJson() => _$AttemptFileToJson(this);
}