// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherChapterResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherChapterResponse _$TeacherChapterResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherChapterResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      subjectImage: json['subject_image'] as String?,
      chapters: (json['chapters'] as List<dynamic>?)
          ?.map((e) => Chapters.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherChapterResponseToJson(
        TeacherChapterResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'subject_image': instance.subjectImage,
      'chapters': instance.chapters,
    };

Chapters _$ChaptersFromJson(Map<String, dynamic> json) => Chapters(
      id: json['id'] as String?,
      title: json['title'] as String?,
      objective: json['objective'] as String?,
      scheduleStartDate: json['schedule_start_date'] as String?,
      scheduleEndDate: json['schedule_end_date'] as String?,
      scheduleVerifiedBy: json['schedule_verified_by'] == null
          ? null
          : ScheduleVerifiedBy.fromJson(
              json['schedule_verified_by'] as Map<String, dynamic>),
      completeStartDate: json['complete_start_date'] as String?,
      completeEndDate: json['complete_end_date'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$ChaptersToJson(Chapters instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'objective': instance.objective,
      'schedule_start_date': instance.scheduleStartDate,
      'schedule_end_date': instance.scheduleEndDate,
      'schedule_verified_by': instance.scheduleVerifiedBy,
      'complete_start_date': instance.completeStartDate,
      'complete_end_date': instance.completeEndDate,
      'status': instance.status,
    };

ScheduleVerifiedBy _$ScheduleVerifiedByFromJson(Map<String, dynamic> json) =>
    ScheduleVerifiedBy(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      image: json['image'] as String?,
    );

Map<String, dynamic> _$ScheduleVerifiedByToJson(ScheduleVerifiedBy instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'image': instance.image,
    };
