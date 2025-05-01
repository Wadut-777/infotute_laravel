// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'AcademicTeacherResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

AcademicTeacherResponse _$AcademicTeacherResponseFromJson(
        Map<String, dynamic> json) =>
    AcademicTeacherResponse(
      teacherList: (json['teacher_list'] as List<dynamic>?)
          ?.map((e) => TeacherList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$AcademicTeacherResponseToJson(
        AcademicTeacherResponse instance) =>
    <String, dynamic>{
      'teacher_list': instance.teacherList,
    };

TeacherList _$TeacherListFromJson(Map<String, dynamic> json) => TeacherList(
      teacherUniqueId: json['teacher_unique_id'] as String?,
      teacherName: json['teacher_name'] as String?,
      teacherImage: json['teacher_image'] as String?,
      teacherDesignation: json['teacher_designation'] as String?,
      teacherPhone: json['teacher_phone'] as String?,
      teacherEmail: json['teacher_email'] as String?,
      teacherStatus: json['teacher_status'] as String?,
    );

Map<String, dynamic> _$TeacherListToJson(TeacherList instance) =>
    <String, dynamic>{
      'teacher_unique_id': instance.teacherUniqueId,
      'teacher_name': instance.teacherName,
      'teacher_image': instance.teacherImage,
      'teacher_designation': instance.teacherDesignation,
      'teacher_phone': instance.teacherPhone,
      'teacher_email': instance.teacherEmail,
      'teacher_status': instance.teacherStatus,
    };
