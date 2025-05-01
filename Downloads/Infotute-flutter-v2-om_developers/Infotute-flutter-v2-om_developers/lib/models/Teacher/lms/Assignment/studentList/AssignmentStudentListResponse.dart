import 'package:json_annotation/json_annotation.dart';
part 'AssignmentStudentListResponse.g.dart';

@JsonSerializable()
class AssignmentStudentListResponse {
  AssignmentStudentListResponse({
      this.submittedList, 
      this.pendingList,});

  @JsonKey(name: "submitted_list")
  List<SubmittedList>? submittedList;
  @JsonKey(name: "pending_list")
  List<PendingList>? pendingList;

  factory AssignmentStudentListResponse.fromJson(Map<String, dynamic> json) =>
      _$AssignmentStudentListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$AssignmentStudentListResponseToJson(this);
}

@JsonSerializable()
class SubmittedList {
  SubmittedList({
    this.studentUniqueId,
    this.studentName,
    this.studentImage,
    this.studentAnswer,
    this.answerType,
    this.maxScore,
    this.markObtained,
    this.submittedAt,});

  @JsonKey(name: "student_unique_id")
  String? studentUniqueId;
  @JsonKey(name: "student_name")
  String? studentName;
  @JsonKey(name: "student_image")
  String? studentImage;
  @JsonKey(name: "student_answer")
  String? studentAnswer;
  @JsonKey(name: "answer_type")
  String? answerType;
  @JsonKey(name: "max_score")
  String? maxScore;
  @JsonKey(name: "mark_obtained")
  String? markObtained;
  @JsonKey(name: "submitted_at")
  String? submittedAt;

  factory SubmittedList.fromJson(Map<String, dynamic> json) =>
      _$SubmittedListFromJson(json);

  Map<String, dynamic> toJson() => _$SubmittedListToJson(this);
}

@JsonSerializable()
class PendingList {
  PendingList({
    this.studentUniqueId,
    this.studentName,
    this.studentImage,
    this.studentAnswer,
    this.answerType,
    this.maxScore,
    this.markObtained,});

 @JsonKey(name: "student_unique_id")
  String? studentUniqueId;
 @JsonKey(name: "student_name")
  String? studentName;
 @JsonKey(name: "student_image")
  String? studentImage;
 @JsonKey(name: "student_answer")
  String? studentAnswer;
 @JsonKey(name: "answer_type")
  String? answerType;
 @JsonKey(name: "max_score")
  String? maxScore;
 @JsonKey(name: "mark_obtained")
  String? markObtained;

  factory PendingList.fromJson(Map<String, dynamic> json) =>
      _$PendingListFromJson(json);

  Map<String, dynamic> toJson() => _$PendingListToJson(this);

}