// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'GradeListResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

GradeListResponse _$GradeListResponseFromJson(Map<String, dynamic> json) =>
    GradeListResponse(
      gradeList: (json['grade_list'] as List<dynamic>?)
          ?.map((e) => GradeList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$GradeListResponseToJson(GradeListResponse instance) =>
    <String, dynamic>{
      'grade_list': instance.gradeList,
    };

GradeList _$GradeListFromJson(Map<String, dynamic> json) => GradeList(
      id: json['id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$GradeListToJson(GradeList instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
    };
