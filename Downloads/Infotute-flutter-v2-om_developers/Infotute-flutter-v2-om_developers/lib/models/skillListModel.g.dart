// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'skillListModel.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

SkillListResponse _$SkillListResponseFromJson(Map<String, dynamic> json) =>
    SkillListResponse(
      skillList: (json['skills_list'] as List<dynamic>?)
          ?.map((e) => SkillList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$SkillListResponseToJson(SkillListResponse instance) =>
    <String, dynamic>{
      'skills_list': instance.skillList,
    };

SkillList _$SkillListFromJson(Map<String, dynamic> json) => SkillList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      type: json['type'] as String?,
    );

Map<String, dynamic> _$SkillListToJson(SkillList instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'type': instance.type,
    };
