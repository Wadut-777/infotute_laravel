// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentSubjectResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentSubjectResponse _$StudentSubjectResponseFromJson(
        Map<String, dynamic> json) =>
    StudentSubjectResponse(
      studentList: (json['student_list'] as List<dynamic>?)
          ?.map((e) => StudentList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentSubjectResponseToJson(
        StudentSubjectResponse instance) =>
    <String, dynamic>{
      'student_list': instance.studentList,
    };

StudentList _$StudentListFromJson(Map<String, dynamic> json) => StudentList(
      studentUniqueId: json['student_unique_id'] as String?,
      studentName: json['student_name'] as String?,
      studentImage: json['student_image'] as String?,
      studentPhone: json['student_phone'] as String?,
      studentEmail: json['student_email'] as String?,
      assigned: json['assigned'] as String?,
    );

Map<String, dynamic> _$StudentListToJson(StudentList instance) =>
    <String, dynamic>{
      'student_unique_id': instance.studentUniqueId,
      'student_name': instance.studentName,
      'student_image': instance.studentImage,
      'student_phone': instance.studentPhone,
      'student_email': instance.studentEmail,
      'assigned': instance.assigned,
    };
