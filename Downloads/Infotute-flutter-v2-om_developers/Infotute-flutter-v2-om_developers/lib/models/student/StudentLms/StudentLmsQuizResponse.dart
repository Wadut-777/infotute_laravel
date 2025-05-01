import 'package:json_annotation/json_annotation.dart';
part 'StudentLmsQuizResponse.g.dart';

@JsonSerializable()
class StudentLmsQuizResponse {
  StudentLmsQuizResponse({
      this.teacher, 
      this.subject, 
      this.quiz_list,});


  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "quiz_list")
  List<QuizList>? quiz_list;

  factory StudentLmsQuizResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentLmsQuizResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentLmsQuizResponseToJson(this);
}

@JsonSerializable()
class QuizList {
  QuizList({
    this.id,
    this.name,
    this.description,
    this.max_score,
    this.max_reattempt,
    this.score_based,
    this.partial_score,
    this.negative_score,
    this.negative_point_numerator,
    this.negative_point_denomenator,
    this.start_date,
    this.start_time,
    this.end_date,
    this.end_time,
    this.duration,
    this.enable_submit_after_due,
    this.submit_status,
    this.publish_status,});


  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "max_score")
  String? max_score;
  @JsonKey(name: "max_reattempt")
  String? max_reattempt;
  @JsonKey(name: "score_based")
  String? score_based;
  @JsonKey(name: "partial_score")
  String? partial_score;
  @JsonKey(name: "negative_score")
  String? negative_score;
  @JsonKey(name: "negative_point_numerator")
  String? negative_point_numerator;
  @JsonKey(name: "negative_point_denomenator")
  String? negative_point_denomenator;
  @JsonKey(name: "start_date")
  String? start_date;
  @JsonKey(name: "start_time")
  String? start_time;
  @JsonKey(name: "end_date")
  String? end_date;
  @JsonKey(name: "end_time")
  String? end_time;
  @JsonKey(name: "duration")
  String? duration;
  @JsonKey(name: "enable_submit_after_due")
  String? enable_submit_after_due;
  @JsonKey(name: "submit_status")
  String? submit_status;
  @JsonKey(name: "publish_status")
  String? publish_status;

  factory QuizList.fromJson(Map<String, dynamic> json) =>
      _$QuizListFromJson(json);

  Map<String, dynamic> toJson() => _$QuizListToJson(this);
}