// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'MultiUserResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

MultiUserResponse _$MultiUserResponseFromJson(Map<String, dynamic> json) =>
    MultiUserResponse(
      name: json['name'] as String?,
      refresh_token: json['refresh_token'] as String?,
      access_token: json['access_token'] as String?,
      user_type: json['user_type'] as String?,
      image: json['image'] as String?,
      groupName: json['group_name'] as String?,
    );

Map<String, dynamic> _$MultiUserResponseToJson(MultiUserResponse instance) =>
    <String, dynamic>{
      'name': instance.name,
      'refresh_token': instance.refresh_token,
      'access_token': instance.access_token,
      'user_type': instance.user_type,
      'image': instance.image,
      'group_name' : instance.groupName
    };
