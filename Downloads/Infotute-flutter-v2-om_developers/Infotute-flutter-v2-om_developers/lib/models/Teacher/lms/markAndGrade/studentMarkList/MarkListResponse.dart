import 'package:json_annotation/json_annotation.dart';
part 'MarkListResponse.g.dart';

@JsonSerializable()
class MarkListResponse {
  MarkListResponse({
      this.uniqueId, 
      this.name, 
      this.photo,
      this.rollNo,
      this.examDetails,});

@JsonKey(name: "unique_id")
  String? uniqueId;
@JsonKey(name: "name")
  String? name;
@JsonKey(name: "photo")
  String? photo;
@JsonKey(name: "exam_details")
  List<ExamDetails>? examDetails;
@JsonKey(name: "roll_no")
  String? rollNo;

  factory MarkListResponse.fromJson(Map<String, dynamic> json) =>
      _$MarkListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$MarkListResponseToJson(this);
}

@JsonSerializable()
class ExamDetails {
  ExamDetails({
    this.id,
    this.name,
    this.type,
    this.totalMark,
    this.passMark,
    this.mark,
    this.percentage,
    this.gradePoint,
    this.gradeLetter,
    this.result,
    this.abs
  });

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "total_mark")
  String? totalMark;
  @JsonKey(name: "pass_mark")
  String? passMark;
  @JsonKey(name: "mark")
  String? mark;
  @JsonKey(name: "percentage")
  String? percentage;
  @JsonKey(name: "grade_point")
  String? gradePoint;
  @JsonKey(name: "grade_letter")
  String? gradeLetter;
  @JsonKey(name: "result")
  String? result;
  @JsonKey(name: "abs")
  String? abs;

  factory ExamDetails.fromJson(Map<String, dynamic> json) =>
      _$ExamDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$ExamDetailsToJson(this);
}