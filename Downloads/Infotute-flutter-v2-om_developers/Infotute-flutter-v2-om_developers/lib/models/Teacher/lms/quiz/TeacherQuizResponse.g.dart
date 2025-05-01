// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherQuizResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherQuizResponse _$TeacherQuizResponseFromJson(Map<String, dynamic> json) =>
    TeacherQuizResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      quizList: (json['quiz_list'] as List<dynamic>?)
          ?.map((e) => QuizList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherQuizResponseToJson(
        TeacherQuizResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'quiz_list': instance.quizList,
    };

QuizList _$QuizListFromJson(Map<String, dynamic> json) => QuizList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      description: json['description'] as String?,
      status: json['status'] as String?,
      scoreBased: json['score_based'] as String?,
      partialScore: json['partial_score'] as String?,
      negativeScore: json['negative_score'] as String?,
      negativePointNumerator: json['negative_point_numerator'] as String?,
      negativePointDenomenator: json['negative_point_denomenator'] as String?,
      maxScore: json['max_score'] as String?,
      maxReattempt: json['max_reattempt'] as String?,
      startDate: json['start_date'] as String?,
      startTime: json['start_time'] as String?,
      endDate: json['end_date'] as String?,
      endTime: json['end_time'] as String?,
      duration: json['duration'] as String?,
      assessmentName: json['assessment_name'] as String?,
      gradeScale: json['grade_scale'] == null
          ? null
          : GradeScale.fromJson(json['grade_scale'] as Map<String, dynamic>),
      categories: (json['categories'] as List<dynamic>?)
          ?.map((e) => Categories.fromJson(e as Map<String, dynamic>))
          .toList(),
      createdByDetails: json['created_by_details'] == null
          ? null
          : CreatedByDetails.fromJson(
              json['created_by_details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$QuizListToJson(QuizList instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'description': instance.description,
      'status': instance.status,
      'score_based': instance.scoreBased,
      'partial_score': instance.partialScore,
      'negative_score': instance.negativeScore,
      'negative_point_numerator': instance.negativePointNumerator,
      'negative_point_denomenator': instance.negativePointDenomenator,
      'max_score': instance.maxScore,
      'max_reattempt': instance.maxReattempt,
      'start_date': instance.startDate,
      'start_time': instance.startTime,
      'end_date': instance.endDate,
      'end_time': instance.endTime,
      'duration': instance.duration,
      'assessment_name': instance.assessmentName,
      'grade_scale': instance.gradeScale,
      'categories': instance.categories,
      'created_by_details': instance.createdByDetails,
    };

GradeScale _$GradeScaleFromJson(Map<String, dynamic> json) => GradeScale(
      type: json['type'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$GradeScaleToJson(GradeScale instance) =>
    <String, dynamic>{
      'type': instance.type,
      'name': instance.name,
    };

Categories _$CategoriesFromJson(Map<String, dynamic> json) => Categories(
      id: json['id'] as String?,
      categoryTitle: json['category_title'] as String?,
      categoryDescription: json['category_description'] as String?,
    );

Map<String, dynamic> _$CategoriesToJson(Categories instance) =>
    <String, dynamic>{
      'id': instance.id,
      'category_title': instance.categoryTitle,
      'category_description': instance.categoryDescription,
    };

CreatedByDetails _$CreatedByDetailsFromJson(Map<String, dynamic> json) =>
    CreatedByDetails(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      userStatus: json['user_status'] as String?,
    );

Map<String, dynamic> _$CreatedByDetailsToJson(CreatedByDetails instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'user_status': instance.userStatus,
    };
