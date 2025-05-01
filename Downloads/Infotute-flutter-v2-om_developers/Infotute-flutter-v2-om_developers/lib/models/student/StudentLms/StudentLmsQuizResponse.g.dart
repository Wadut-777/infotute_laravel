// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentLmsQuizResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentLmsQuizResponse _$StudentLmsQuizResponseFromJson(
        Map<String, dynamic> json) =>
    StudentLmsQuizResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      quiz_list: (json['quiz_list'] as List<dynamic>?)
          ?.map((e) => QuizList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentLmsQuizResponseToJson(
        StudentLmsQuizResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'quiz_list': instance.quiz_list,
    };

QuizList _$QuizListFromJson(Map<String, dynamic> json) => QuizList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      description: json['description'] as String?,
      max_score: json['max_score'] as String?,
      max_reattempt: json['max_reattempt'] as String?,
      score_based: json['score_based'] as String?,
      partial_score: json['partial_score'] as String?,
      negative_score: json['negative_score'] as String?,
      negative_point_numerator: json['negative_point_numerator'] as String?,
      negative_point_denomenator: json['negative_point_denomenator'] as String?,
      start_date: json['start_date'] as String?,
      start_time: json['start_time'] as String?,
      end_date: json['end_date'] as String?,
      end_time: json['end_time'] as String?,
      duration: json['duration'] as String?,
      enable_submit_after_due: json['enable_submit_after_due'] as String?,
      submit_status: json['submit_status'] as String?,
      publish_status: json['publish_status'] as String?,
    );

Map<String, dynamic> _$QuizListToJson(QuizList instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'description': instance.description,
      'max_score': instance.max_score,
      'max_reattempt': instance.max_reattempt,
      'score_based': instance.score_based,
      'partial_score': instance.partial_score,
      'negative_score': instance.negative_score,
      'negative_point_numerator': instance.negative_point_numerator,
      'negative_point_denomenator': instance.negative_point_denomenator,
      'start_date': instance.start_date,
      'start_time': instance.start_time,
      'end_date': instance.end_date,
      'end_time': instance.end_time,
      'duration': instance.duration,
      'enable_submit_after_due': instance.enable_submit_after_due,
      'submit_status': instance.submit_status,
      'publish_status': instance.publish_status,
    };
