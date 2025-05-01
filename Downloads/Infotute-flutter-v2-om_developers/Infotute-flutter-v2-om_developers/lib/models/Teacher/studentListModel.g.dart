// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'studentListModel.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentListResponse _$StudentListResponseFromJson(Map<String, dynamic> json) =>
    StudentListResponse(
      skillList: (json['skills_list'] as List<dynamic>?)
          ?.map((e) => StudentSkillList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentListResponseToJson(
        StudentListResponse instance) =>
    <String, dynamic>{
      'skills_list': instance.skillList,
    };

StudentSkillList _$StudentSkillListFromJson(Map<String, dynamic> json) =>
    StudentSkillList(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      rollNo: json['roll_no'] as String?,
      photo: json['photo'] as String?,
      skillDetails: json['skill_details'] == null
          ? null
          : SkillDetails.fromJson(
              json['skill_details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$StudentSkillListToJson(StudentSkillList instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'roll_no': instance.rollNo,
      'photo': instance.photo,
      'skill_details': instance.skillDetails,
    };

SkillDetails _$SkillDetailsFromJson(Map<String, dynamic> json) => SkillDetails(
      result: json['result'] as String?,
      resultGrade: json['result_grade'] as String?,
      elementName: json['element_name'] as String?,
      comment: json['comment'] as String?,
      abs: json['abs'] as String?,
    );

Map<String, dynamic> _$SkillDetailsToJson(SkillDetails instance) =>
    <String, dynamic>{
      'result': instance.result,
      'result_grade': instance.resultGrade,
      'element_name': instance.elementName,
      'comment': instance.comment,
      'abs': instance.abs,
    };
