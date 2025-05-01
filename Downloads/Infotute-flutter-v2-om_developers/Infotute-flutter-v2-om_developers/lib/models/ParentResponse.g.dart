// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'ParentResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ParentResponse _$ParentResponseFromJson(Map<String, dynamic> json) =>
    ParentResponse(
      parents: json['parents'] == null
          ? null
          : Parents.fromJson(json['parents'] as Map<String, dynamic>),
      students: (json['students'] as List<dynamic>?)
          ?.map((e) => Students.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$ParentResponseToJson(ParentResponse instance) =>
    <String, dynamic>{
      'parents': instance.parents,
      'students': instance.students,
    };

Parents _$ParentsFromJson(Map<String, dynamic> json) => Parents(
      father_name: json['father_name'] as String?,
      mother_name: json['mother_name'] as String?,
      mobile: json['mobile'] as String?,
      email: json['email'] as String?,
      unique_id: json['unique_id'] as String?,
      photo: json['photo'] as String?,
      motherPhoto: json['mother_photo'] as String?,
      pushNotificationCount: json['push_notification_count'] as String?,
      smsMailCount: json['sms_mail_count'] as String?,
    );

Map<String, dynamic> _$ParentsToJson(Parents instance) => <String, dynamic>{
      'father_name': instance.father_name,
      'mother_name': instance.mother_name,
      'mobile': instance.mobile,
      'email': instance.email,
      'unique_id': instance.unique_id,
      'photo': instance.photo,
      'mother_photo': instance.motherPhoto,
      'push_notification_count': instance.pushNotificationCount,
      'sms_mail_count': instance.smsMailCount,
    };
