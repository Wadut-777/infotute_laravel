// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentElectiveSubjectResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentElectiveSubjectResponse _$StudentElectiveSubjectResponseFromJson(
        Map<String, dynamic> json) =>
    StudentElectiveSubjectResponse(
      subjects: (json['subjects'] as List<dynamic>?)
          ?.map((e) => Subjects.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentElectiveSubjectResponseToJson(
        StudentElectiveSubjectResponse instance) =>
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
    );

Map<String, dynamic> _$SubjectsToJson(Subjects instance) => <String, dynamic>{
      'id': instance.id,
      'code': instance.code,
      'name': instance.name,
      'subject_type': instance.subject_type,
      'subject_image': instance.subject_image,
      'teacher': instance.teacher,
    };
