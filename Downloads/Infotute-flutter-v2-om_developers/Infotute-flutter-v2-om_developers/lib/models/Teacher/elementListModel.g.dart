// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'elementListModel.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ElementListResponse _$ElementListResponseFromJson(Map<String, dynamic> json) =>
    ElementListResponse(
      elementList: (json['element_list'] as List<dynamic>?)
          ?.map((e) => ElementList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$ElementListResponseToJson(
        ElementListResponse instance) =>
    <String, dynamic>{
      'element_list': instance.elementList,
    };

ElementList _$ElementListFromJson(Map<String, dynamic> json) => ElementList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      max: json['max'] as String?,
    );

Map<String, dynamic> _$ElementListToJson(ElementList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'max': instance.max,
    };
