// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentLmsSubjectResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentLmsSubjectResponse _$StudentLmsSubjectResponseFromJson(
        Map<String, dynamic> json) =>
    StudentLmsSubjectResponse(
      subjects: (json['subjects'] as List<dynamic>?)
          ?.map((e) => Subjects.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentLmsSubjectResponseToJson(
        StudentLmsSubjectResponse instance) =>
    <String, dynamic>{
      'subjects': instance.subjects,
    };

Subjects _$SubjectsFromJson(Map<String, dynamic> json) => Subjects(
      id: json['id'] as String?,
      code: json['code'] as String?,
      name: json['name'] as String?,
      subject_type: json['subject_type'] as String?,
      subject_image: json['subject_image'] as String?,
      teacher: json['teacher'] as String?,
      teacher_unique_id: json['teacher_unique_id'] as String?,
      discussions: json['discussions'] as String?,
      contents: json['contents'] as String?,
      homeworks: json['homeworks'] as String?,
      workshops: json['workshops'] as String?,
      assignments: json['assignments'] as String?,
      quizzes: json['quizzes'] as String?,
      gradings: json['gradings'] as String?,
      status: json['status'] == null
          ? null
          : Status.fromJson(json['status'] as Map<String, dynamic>),
      rating: json['rating'] as String?,
      tags: (json['tags'] as List<dynamic>?)?.map((e) => e as String).toList(),
    );

Map<String, dynamic> _$SubjectsToJson(Subjects instance) => <String, dynamic>{
      'id': instance.id,
      'code': instance.code,
      'name': instance.name,
      'subject_type': instance.subject_type,
      'subject_image': instance.subject_image,
      'teacher': instance.teacher,
      'teacher_unique_id': instance.teacher_unique_id,
      'discussions': instance.discussions,
      'contents': instance.contents,
      'homeworks': instance.homeworks,
      'workshops': instance.workshops,
      'assignments': instance.assignments,
      'quizzes': instance.quizzes,
      'gradings': instance.gradings,
      'status': instance.status,
      'rating': instance.rating,
      'tags': instance.tags,
    };

Status _$StatusFromJson(Map<String, dynamic> json) => Status(
      complete: json['complete'] as String?,
      pending: json['pending'] as String?,
    );

Map<String, dynamic> _$StatusToJson(Status instance) => <String, dynamic>{
      'complete': instance.complete,
      'pending': instance.pending,
    };
