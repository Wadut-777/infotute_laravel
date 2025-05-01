// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'ActiveUserResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ActiveUserResponse _$ActiveUserResponseFromJson(Map<String, dynamic> json) =>
    ActiveUserResponse(
      onlineStatusUserDetails:
          (json['online_status_user_details'] as List<dynamic>?)
              ?.map((e) =>
                  OnlineStatusUserDetails.fromJson(e as Map<String, dynamic>))
              .toList(),
    );

Map<String, dynamic> _$ActiveUserResponseToJson(ActiveUserResponse instance) =>
    <String, dynamic>{
      'online_status_user_details': instance.onlineStatusUserDetails,
    };

OnlineStatusUserDetails _$OnlineStatusUserDetailsFromJson(
        Map<String, dynamic> json) =>
    OnlineStatusUserDetails(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      image: json['image'] as String?,
      userType: json['user_type'] as String?,
      device: json['device'] as String?,
      updatedAt: json['updated_at'] as String?,
    );

Map<String, dynamic> _$OnlineStatusUserDetailsToJson(
        OnlineStatusUserDetails instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'image': instance.image,
      'user_type': instance.userType,
      'device': instance.device,
      'updated_at': instance.updatedAt,
    };
