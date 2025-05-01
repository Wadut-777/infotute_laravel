// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherTaskScheduleResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherTaskScheduleResponse _$TeacherTaskScheduleResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherTaskScheduleResponse(
      todayClasses: (json['today_classes'] as List<dynamic>?)
          ?.map((e) => TodayClasses.fromJson(e as Map<String, dynamic>))
          .toList(),
      holiday: json['holiday'] as String?,
      notifications: (json['notifications'] as List<dynamic>?)
          ?.map((e) => Notifications.fromJson(e as Map<String, dynamic>))
          .toList(),
      alerts: json['alerts'] as List<dynamic>?,
    );

Map<String, dynamic> _$TeacherTaskScheduleResponseToJson(
        TeacherTaskScheduleResponse instance) =>
    <String, dynamic>{
      'today_classes': instance.todayClasses,
      'holiday': instance.holiday,
      'notifications': instance.notifications,
      'alerts': instance.alerts,
    };

TodayClasses _$TodayClassesFromJson(Map<String, dynamic> json) => TodayClasses(
      id: json['id'] as String?,
      name: json['name'] as String?,
      subjectType: json['subject_type'] as String?,
      periodId: json['period_id'] as String?,
      periodName: json['period_name'] as String?,
      todayClass: json['class'] as String?,
      section: json['section'] as String?,
      sectionCode: json['section_code'] as String?,
      location: json['location'] as String?,
      startTime: json['start_time'] as String?,
      endTime: json['end_time'] as String?,
      introduction: json['introduction'] as String?,
      subjectImage: json['subject_image'] as String?,
      subjectTag: json['subject_tag'] as String?,
    );

Map<String, dynamic> _$TodayClassesToJson(TodayClasses instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'subject_type': instance.subjectType,
      'period_id': instance.periodId,
      'period_name': instance.periodName,
      'class': instance.todayClass,
      'section': instance.section,
      'section_code': instance.sectionCode,
      'location': instance.location,
      'start_time': instance.startTime,
      'end_time': instance.endTime,
      'introduction': instance.introduction,
      'subject_image': instance.subjectImage,
      'subject_tag': instance.subjectTag,
    };

Notifications _$NotificationsFromJson(Map<String, dynamic> json) =>
    Notifications(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      type: json['type'] as String?,
      createdAt: json['created_at'] as String?,
      readAt: json['read_at'] as String?,
    );

Map<String, dynamic> _$NotificationsToJson(Notifications instance) =>
    <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'type': instance.type,
      'created_at': instance.createdAt,
      'read_at': instance.readAt,
    };
