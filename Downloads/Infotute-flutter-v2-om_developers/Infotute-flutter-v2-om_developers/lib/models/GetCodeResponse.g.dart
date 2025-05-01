// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'GetCodeResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

GetCodeResponse _$GetCodeResponseFromJson(Map<String, dynamic> json) =>
    GetCodeResponse(
      institute: json['institute'] == null
          ? null
          : Institute.fromJson(json['institute'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$GetCodeResponseToJson(GetCodeResponse instance) =>
    <String, dynamic>{
      'institute': instance.institute,
    };

Institute _$InstituteFromJson(Map<String, dynamic> json) => Institute(
      code: json['code'] as String?,
      url: json['url'] as String?,
      name: json['name'] as String?,
      logo: json['logo'] as String?,
    );

Map<String, dynamic> _$InstituteToJson(Institute instance) => <String, dynamic>{
      'code': instance.code,
      'url': instance.url,
      'name': instance.name,
      'logo': instance.logo,
    };
