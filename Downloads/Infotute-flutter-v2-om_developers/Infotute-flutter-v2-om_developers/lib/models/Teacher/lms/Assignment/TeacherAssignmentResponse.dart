import 'package:json_annotation/json_annotation.dart';
part 'TeacherAssignmentResponse.g.dart';

@JsonSerializable()
class TeacherAssignmentResponse {
  TeacherAssignmentResponse({
      this.teacher, 
      this.subject, 
      this.assignments,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "assignments")
  List<Assignments>? assignments;

  factory TeacherAssignmentResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherAssignmentResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherAssignmentResponseToJson(this);
}

@JsonSerializable()
class Assignments {
  Assignments({
    this.id,
    this.title,
    this.description,
    this.status,
    this.maxScore,
    this.maxReattempt,
    this.startDate,
    this.startTime,
    this.endDate,
    this.endTime,
    this.attachment,
    this.enableSubmitAfterEnd,
    this.assessmentName,
    this.gradeScale,
    this.submitType,
    this.submitDetail,
    this.createdByDetails,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "title")
  String? title;
 @JsonKey(name: "description")
  String? description;
 @JsonKey(name: "status")
  String? status;
 @JsonKey(name: "max_score")
  String? maxScore;
 @JsonKey(name: "max_reattempt")
  String? maxReattempt;
 @JsonKey(name: "start_date")
  String? startDate;
 @JsonKey(name: "start_time")
  String? startTime;
 @JsonKey(name: "end_date")
  String? endDate;
 @JsonKey(name: "end_time")
  String? endTime;
 @JsonKey(name: "attachment")
  List<Attachment>? attachment;
 @JsonKey(name: "enable_submit_after_end")
  String? enableSubmitAfterEnd;
 @JsonKey(name: "assessment_name")
  String? assessmentName;
 @JsonKey(name: "grade_scale")
  GradeScale? gradeScale;
 @JsonKey(name: "submit_type")
  String? submitType;
 @JsonKey(name: "submit_detail")
  SubmitDetail? submitDetail;
 @JsonKey(name: "created_by_details")
  CreatedByDetails? createdByDetails;

  factory Assignments.fromJson(Map<String, dynamic> json) =>
      _$AssignmentsFromJson(json);

  Map<String, dynamic> toJson() => _$AssignmentsToJson(this);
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
    this.wordLimit,
    this.fileSize,
    this.maxAttachment,
    this.fileType,});

  @JsonKey(name: "word_limit")
  String? wordLimit;
  @JsonKey(name: "file_size")
  String? fileSize;
  @JsonKey(name: "max_attachment")
  String? maxAttachment;
  @JsonKey(name: "file_type")
  List<dynamic>? fileType;

  factory SubmitDetail.fromJson(Map<String, dynamic> json) =>
      _$SubmitDetailFromJson(json);

  Map<String, dynamic> toJson() => _$SubmitDetailToJson(this);
}

@JsonSerializable()
class CreatedByDetails {
  CreatedByDetails({
    this.uniqueId,
    this.name,
    this.userStatus,});

 @JsonKey(name: "unique_id")
  String? uniqueId;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "user_status")
  String? userStatus;

  factory CreatedByDetails.fromJson(Map<String, dynamic> json) =>
      _$CreatedByDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$CreatedByDetailsToJson(this);
}