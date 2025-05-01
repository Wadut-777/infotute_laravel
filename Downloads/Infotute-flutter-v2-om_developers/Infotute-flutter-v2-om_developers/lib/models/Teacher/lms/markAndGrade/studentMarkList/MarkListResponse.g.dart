// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'MarkListResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

MarkListResponse _$MarkListResponseFromJson(Map<String, dynamic> json) =>
    MarkListResponse(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      photo: json['photo'] as String?,
      rollNo: json['roll_no'] as String?,
      examDetails: (json['exam_details'] as List<dynamic>?)
          ?.map((e) => ExamDetails.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$MarkListResponseToJson(MarkListResponse instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'photo': instance.photo,
      'exam_details': instance.examDetails,
      'roll_no': instance.rollNo,
    };

ExamDetails _$ExamDetailsFromJson(Map<String, dynamic> json) => ExamDetails(
      id: json['id'] as String?,
      name: json['name'] as String?,
      type: json['type'] as String?,
      totalMark: json['total_mark'] as String?,
      passMark: json['pass_mark'] as String?,
      mark: json['mark'] as String?,
      percentage: json['percentage'] as String?,
      gradePoint: json['grade_point'] as String?,
      gradeLetter: json['grade_letter'] as String?,
      result: json['result'] as String?,
      abs: json['abs'] as String?,
    );

Map<String, dynamic> _$ExamDetailsToJson(ExamDetails instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'type': instance.type,
      'total_mark': instance.totalMark,
      'pass_mark': instance.passMark,
      'mark': instance.mark,
      'percentage': instance.percentage,
      'grade_point': instance.gradePoint,
      'grade_letter': instance.gradeLetter,
      'result': instance.result,
      'abs': instance.abs,
    };
