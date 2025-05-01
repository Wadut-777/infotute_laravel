// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'MarkClassesResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

MarkClassesResponse _$MarkClassesResponseFromJson(Map<String, dynamic> json) =>
    MarkClassesResponse(
      classes: (json['classes'] as List<dynamic>?)
          ?.map((e) => Classes.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$MarkClassesResponseToJson(
        MarkClassesResponse instance) =>
    <String, dynamic>{
      'classes': instance.classes,
    };

Classes _$ClassesFromJson(Map<String, dynamic> json) => Classes(
      classId: json['class_id'] as String?,
      className: json['class_name'] as String?,
      sections: (json['sections'] as List<dynamic>?)
          ?.map((e) => Sections.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$ClassesToJson(Classes instance) => <String, dynamic>{
      'class_id': instance.classId,
      'class_name': instance.className,
      'sections': instance.sections,
    };

Sections _$SectionsFromJson(Map<String, dynamic> json) => Sections(
      id: json['id'] as String?,
      name: json['name'] as String?,
      code: json['code'] as String?,
    );

Map<String, dynamic> _$SectionsToJson(Sections instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'code': instance.code,
    };
