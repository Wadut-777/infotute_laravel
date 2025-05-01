// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentCalendarNoticeResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentCalendarNoticeResponse _$StudentCalendarNoticeResponseFromJson(
        Map<String, dynamic> json) =>
    StudentCalendarNoticeResponse(
      calendar: (json['calendar'] as List<dynamic>?)
          ?.map((e) => Calendar.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentCalendarNoticeResponseToJson(
        StudentCalendarNoticeResponse instance) =>
    <String, dynamic>{
      'calendar': instance.calendar,
    };

Calendar _$CalendarFromJson(Map<String, dynamic> json) => Calendar(
      date: json['date'] as String?,
      day: json['day'] as String?,
      month: json['month'] as String?,
      year: json['year'] as String?,
      notices: (json['notices'] as List<dynamic>?)
          ?.map((e) => Notices.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$CalendarToJson(Calendar instance) => <String, dynamic>{
      'date': instance.date,
      'day': instance.day,
      'month': instance.month,
      'year': instance.year,
      'notices': instance.notices,
    };

Notices _$NoticesFromJson(Map<String, dynamic> json) => Notices(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      attachment: json['attachment'] as String?,
      publish_type: json['publish_type'] as List<dynamic>?,
      published_to: (json['published_to'] as List<dynamic>?)
          ?.map((e) => e as String)
          .toList(),
      start_date: json['start_date'] as String?,
      end_date: json['end_date'] as String?,
    );

Map<String, dynamic> _$NoticesToJson(Notices instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'attachment': instance.attachment,
      'publish_type': instance.publish_type,
      'published_to': instance.published_to,
      'start_date': instance.start_date,
      'end_date': instance.end_date,
    };
