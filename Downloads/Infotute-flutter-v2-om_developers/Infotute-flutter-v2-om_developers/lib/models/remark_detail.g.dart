// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'remark_detail.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

RemarkDetails _$RemarkDetailsFromJson(Map<String, dynamic> json) =>
    RemarkDetails(
      remarkDetailsList: json['remark_details'] == null
          ? null
          : RemarkDetailsList.fromJson(
              json['remark_details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$RemarkDetailsToJson(RemarkDetails instance) =>
    <String, dynamic>{
      'remark_details': instance.remarkDetailsList,
    };

RemarkDetailsList _$RemarkDetailsListFromJson(Map<String, dynamic> json) =>
    RemarkDetailsList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      remarkElementList: (json['remark_element_list'] as List<dynamic>?)
          ?.map((e) => RemarkElementList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$RemarkDetailsListToJson(RemarkDetailsList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'remark_element_list': instance.remarkElementList,
    };

RemarkElementList _$RemarkElementListFromJson(Map<String, dynamic> json) =>
    RemarkElementList(
      id: json['id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$RemarkElementListToJson(RemarkElementList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
    };
