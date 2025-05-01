import 'package:json_annotation/json_annotation.dart';
part 'TeacherQuizResponse.g.dart';

@JsonSerializable()
class TeacherQuizResponse {
  TeacherQuizResponse({
      this.teacher, 
      this.subject, 
      this.quizList,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "quiz_list")
  List<QuizList>? quizList;

  factory TeacherQuizResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherQuizResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherQuizResponseToJson(this);

}

@JsonSerializable()
class QuizList {
  QuizList({
    this.id,
    this.name,
    this.description,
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
    this.createdByDetails,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "description")
  String? description;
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
  List<Categories>? categories;
  @JsonKey(name: "created_by_details")
  CreatedByDetails? createdByDetails;

  factory QuizList.fromJson(Map<String, dynamic> json) =>
      _$QuizListFromJson(json);

  Map<String, dynamic> toJson() => _$QuizListToJson(this);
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