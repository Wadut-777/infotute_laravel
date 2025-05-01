// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentSentResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentSentResponse _$StudentSentResponseFromJson(Map<String, dynamic> json) =>
    StudentSentResponse(
      inbox: (json['sent'] as List<dynamic>?)
          ?.map((e) => Sent.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentSentResponseToJson(
        StudentSentResponse instance) =>
    <String, dynamic>{
      'sent': instance.inbox,
    };

Sent _$SentFromJson(Map<String, dynamic> json) => Sent(
      id: json['id'] as String?,
      from: json['from'] as String?,
      image: json['image'] as String?,
      user_name: json['user_name'] as String?,
      user_type: json['user_type'] as String?,
      to: json['to'] as String?,
      subject: json['subject'] as String?,
      message: json['message'] as String?,
      attachment: json['attachment'] as String?,
      type: json['type'] as String?,
      created_at: json['created_at'] as String?,
      created_at_date: json['created_at_date'] as String?,
      read_at: json['read_at'] as String?,
      allTo: json['all_to'] as List<dynamic>?,
      total: json['total'] as String?,
    );

Map<String, dynamic> _$SentToJson(Sent instance) => <String, dynamic>{
      'id': instance.id,
      'from': instance.from,
      'image': instance.image,
      'user_name': instance.user_name,
      'user_type': instance.user_type,
      'to': instance.to,
      'all_to': instance.allTo,
      'subject': instance.subject,
      'message': instance.message,
      'attachment': instance.attachment,
      'type': instance.type,
      'total': instance.total,
      'created_at': instance.created_at,
      'created_at_date': instance.created_at_date,
      'read_at': instance.read_at,
    };
