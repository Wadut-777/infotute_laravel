// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'ClassScheduleResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ClassScheduleResponse _$ClassScheduleResponseFromJson(
        Map<String, dynamic> json) =>
    ClassScheduleResponse(
      class_teacher: json['class_teacher'] == null
          ? null
          : ClassTeacher.fromJson(
              json['class_teacher'] as Map<String, dynamic>),
      periods: (json['periods'] as List<dynamic>?)
          ?.map((e) => Periods.fromJson(e as Map<String, dynamic>))
          .toList(),
      holiday: json['holiday'] as String?,
      notification: (json['notification'] as List<dynamic>?)
          ?.map((e) => Notification.fromJson(e as Map<String, dynamic>))
          .toList(),
      alerts: json['alerts'] as List<dynamic>?,
    );

Map<String, dynamic> _$ClassScheduleResponseToJson(
        ClassScheduleResponse instance) =>
    <String, dynamic>{
      'class_teacher': instance.class_teacher,
      'periods': instance.periods,
      'holiday': instance.holiday,
      'notification': instance.notification,
      'alerts': instance.alerts,
    };

ClassTeacher _$ClassTeacherFromJson(Map<String, dynamic> json) => ClassTeacher(
      unique_id: json['unique_id'] as String?,
      name: json['name'] as String?,
      mobile: json['mobile'] as String?,
      image: json['image'] as String?,
      email: json['email'] as String?,
    );

Map<String, dynamic> _$ClassTeacherToJson(ClassTeacher instance) =>
    <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
      'mobile': instance.mobile,
      'image': instance.image,
      'email': instance.email,
    };

Periods _$PeriodsFromJson(Map<String, dynamic> json) => Periods(
      id: json['id'] as String?,
      name: json['name'] as String?,
      subjectType: json['subject_type'] as String?,
      subject: json['subject'] as String?,
      subjectCategory: json['subject_category'] == null
          ? null
          : SubjectCategory.fromJson(
              json['subject_category'] as Map<String, dynamic>),
      teacher: json['teacher'] as String?,
      startTime: json['start_time'] as String?,
      endTime: json['end_time'] as String?,
      roomName: json['room_name'] as String?,
    );

Map<String, dynamic> _$PeriodsToJson(Periods instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'subject_type': instance.subjectType,
      'subject': instance.subject,
      'subject_category': instance.subjectCategory,
      'teacher': instance.teacher,
      'start_time': instance.startTime,
      'end_time': instance.endTime,
      'room_name': instance.roomName,
    };

SubjectCategory _$SubjectCategoryFromJson(Map<String, dynamic> json) =>
    SubjectCategory(
      categoryShortCode: json['category_short_code'] as String?,
      categoryName: json['category_name'] as String?,
    );

Map<String, dynamic> _$SubjectCategoryToJson(SubjectCategory instance) =>
    <String, dynamic>{
      'category_short_code': instance.categoryShortCode,
      'category_name': instance.categoryName,
    };

Notification _$NotificationFromJson(Map<String, dynamic> json) => Notification(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      type: json['type'] as String?,
      createdAt: json['created_at'] as String?,
      readAt: json['read_at'] as String?,
    );

Map<String, dynamic> _$NotificationToJson(Notification instance) =>
    <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'type': instance.type,
      'created_at': instance.createdAt,
      'read_at': instance.readAt,
    };
