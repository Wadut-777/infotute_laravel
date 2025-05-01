import 'package:json_annotation/json_annotation.dart';
part 'QuizDetailResponse.g.dart';

@JsonSerializable()
class QuizDetailResponse {
  QuizDetailResponse({
      this.teacher, 
      this.subject, 
      this.quizName, 
      this.quizDescription, 
      this.status, 
      this.scoreBased, 
      this.partialScore, 
      this.negativeScore, 
      this.negativePointNumerator, 
      this.negativePointDenomenator, 
      this.maxScore, 
      this.maxReattempt, 
      this.startDate, 
      this.startTime, 
      this.endDate, 
      this.endTime, 
      this.duration, 
      this.assessmentName, 
      this.gradeScale, 
      this.categories, 
      this.totalScore, 
      this.markWiseQuestions,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "quiz_name")
  String? quizName;
  @JsonKey(name: "quiz_description")
  String? quizDescription;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "score_based")
  String? scoreBased;
  @JsonKey(name: "partial_score")
  String? partialScore;
  @JsonKey(name: "negative_score")
  String? negativeScore;
  @JsonKey(name: "negative_point_numerator")
  String? negativePointNumerator;
  @JsonKey(name: "negative_point_denomenator")
  String? negativePointDenomenator;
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
  @JsonKey(name: "duration")
  String? duration;
  @JsonKey(name: "assessment_name")
  String? assessmentName;
  @JsonKey(name: "grade_scale")
  GradeScale? gradeScale;
  @JsonKey(name: "categories")
  List<Categories>?categories;
  @JsonKey(name: "total_score")
  String? totalScore;
  @JsonKey(name: "mark_wise_questions")
  List<MarkWiseQuestions>? markWiseQuestions;

  factory QuizDetailResponse.fromJson(Map<String, dynamic> json) =>
      _$QuizDetailResponseFromJson(json);

  Map<String, dynamic> toJson() => _$QuizDetailResponseToJson(this);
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
class Categories {
  Categories({
    this.id,
    this.categoryTitle,
    this.categoryDescription,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "category_title")
  String? categoryTitle;
  @JsonKey(name: "category_description")
  String? categoryDescription;

  factory Categories.fromJson(Map<String, dynamic> json) =>
      _$CategoriesFromJson(json);

  Map<String, dynamic> toJson() => _$CategoriesToJson(this);
}

@JsonSerializable()
class MarkWiseQuestions {
  MarkWiseQuestions({
    this.mark,
    this.totalSelectedQuestion,
    this.requiredQuestions,
    this.questions,});

  @JsonKey(name: "mark")
  String? mark;
  @JsonKey(name: "total_selected_question")
  String? totalSelectedQuestion;
  @JsonKey(name: "required_questions")
  String? requiredQuestions;
  @JsonKey(name: "questions")
  List<dynamic>? questions;

  factory MarkWiseQuestions.fromJson(Map<String, dynamic> json) =>
      _$MarkWiseQuestionsFromJson(json);

  Map<String, dynamic> toJson() => _$MarkWiseQuestionsToJson(this);
}