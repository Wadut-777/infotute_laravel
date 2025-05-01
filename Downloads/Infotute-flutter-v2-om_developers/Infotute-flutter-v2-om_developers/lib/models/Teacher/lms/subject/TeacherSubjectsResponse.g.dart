// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherSubjectsResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherSubjectsResponse _$TeacherSubjectsResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherSubjectsResponse(
      classId: json['class_id'] as String?,
      sectionId: json['section_id'] as String?,
      subjects: (json['subjects'] as List<dynamic>?)
          ?.map((e) => Subjects.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherSubjectsResponseToJson(
        TeacherSubjectsResponse instance) =>
    <String, dynamic>{
      'class_id': instance.classId,
      'section_id': instance.sectionId,
      'subjects': instance.subjects,
    };

Subjects _$SubjectsFromJson(Map<String, dynamic> json) => Subjects(
      id: json['id'] as String?,
      name: json['name'] as String?,
      code: json['code'] as String?,
      subjectType: json['subject_type'] as String?,
      description: json['description'] as String?,
      image: json['image'] as String?,
      discussions: json['discussions'] as String?,
      contents: json['contents'] as String?,
      homeworks: json['homeworks'] as String?,
      workshops: json['workshops'] as String?,
      assignments: json['assignments'] as String?,
      quizzes: json['quizzes'] as String?,
      assessments: json['assessments'] as String?,
      students: json['students'] as String?,
      rating: json['rating'] as String?,
      badges: json['badges'] as String?,
      certificates: json['certificates'] as String?,
    );

Map<String, dynamic> _$SubjectsToJson(Subjects instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'code': instance.code,
      'subject_type': instance.subjectType,
      'description': instance.description,
      'image': instance.image,
      'discussions': instance.discussions,
      'contents': instance.contents,
      'homeworks': instance.homeworks,
      'workshops': instance.workshops,
      'assignments': instance.assignments,
      'quizzes': instance.quizzes,
      'assessments': instance.assessments,
      'students': instance.students,
      'rating': instance.rating,
      'badges': instance.badges,
      'certificates': instance.certificates,
    };
