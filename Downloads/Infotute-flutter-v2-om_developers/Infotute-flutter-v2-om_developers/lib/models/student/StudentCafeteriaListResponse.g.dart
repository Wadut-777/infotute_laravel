// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentCafeteriaListResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentCafeteriaListResponse _$StudentCafeteriaListResponseFromJson(
        Map<String, dynamic> json) =>
    StudentCafeteriaListResponse(
      cafeteriaList: (json['cafeteria_list'] as List<dynamic>?)
          ?.map((e) => CafeteriaList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentCafeteriaListResponseToJson(
        StudentCafeteriaListResponse instance) =>
    <String, dynamic>{
      'cafeteria_list': instance.cafeteriaList,
    };

CafeteriaList _$CafeteriaListFromJson(Map<String, dynamic> json) =>
    CafeteriaList(
      id: json['id'] as String?,
      cafeName: json['cafe_name'] as String?,
      phone: json['phone'] as String?,
    );

Map<String, dynamic> _$CafeteriaListToJson(CafeteriaList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'cafe_name': instance.cafeName,
      'phone': instance.phone,
    };
