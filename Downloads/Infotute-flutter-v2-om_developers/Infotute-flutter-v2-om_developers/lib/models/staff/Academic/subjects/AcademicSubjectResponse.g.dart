// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'AcademicSubjectResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

AcademicSubjectResponse _$AcademicSubjectResponseFromJson(
        Map<String, dynamic> json) =>
    AcademicSubjectResponse(
      subjects: (json['subjects'] as List<dynamic>?)
          ?.map((e) => Subjects.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$AcademicSubjectResponseToJson(
        AcademicSubjectResponse instance) =>
    <String, dynamic>{
      'subjects': instance.subjects,
    };

Subjects _$SubjectsFromJson(Map<String, dynamic> json) => Subjects(
      id: json['id'] as String?,
      code: json['code'] as String?,
      name: json['name'] as String?,
      subjectType: json['subject_type'] as String?,
      subjectImage: json['subject_image'] as String?,
      teacher: json['teacher'] as String?,
    );

Map<String, dynamic> _$SubjectsToJson(Subjects instance) => <String, dynamic>{
      'id': instance.id,
      'code': instance.code,
      'name': instance.name,
      'subject_type': instance.subjectType,
      'subject_image': instance.subjectImage,
      'teacher': instance.teacher,
    };
