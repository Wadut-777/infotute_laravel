// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentlmsFlipResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentLmsFlipResponse _$StudentLmsFlipResponseFromJson(
        Map<String, dynamic> json) =>
    StudentLmsFlipResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      subject_image: json['subject_image'] as String?,
      chapters: (json['chapters'] as List<dynamic>?)
          ?.map((e) => Chapters.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentLmsFlipResponseToJson(
        StudentLmsFlipResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'subject_image': instance.subject_image,
      'chapters': instance.chapters,
    };

Chapters _$ChaptersFromJson(Map<String, dynamic> json) => Chapters(
      id: json['id'] as String?,
      created_by: json['created_by'] as String?,
      name: json['name'] as String?,
      objective: json['objective'] as String?,
      schedule_start_date: json['schedule_start_date'] as String?,
      schedule_end_date: json['schedule_end_date'] as String?,
      schedule_verified_by: json['schedule_verified_by'] == null
          ? null
          : ScheduleVerifiedBy.fromJson(
              json['schedule_verified_by'] as Map<String, dynamic>),
      complete_start_date: json['complete_start_date'] as String?,
      complete_end_date: json['complete_end_date'] as String?,
    );

Map<String, dynamic> _$ChaptersToJson(Chapters instance) => <String, dynamic>{
      'id': instance.id,
      'created_by': instance.created_by,
      'name': instance.name,
      'objective': instance.objective,
      'schedule_start_date': instance.schedule_start_date,
      'schedule_end_date': instance.schedule_end_date,
      'schedule_verified_by': instance.schedule_verified_by,
      'complete_start_date': instance.complete_start_date,
      'complete_end_date': instance.complete_end_date,
    };

ScheduleVerifiedBy _$ScheduleVerifiedByFromJson(Map<String, dynamic> json) =>
    ScheduleVerifiedBy(
      unique_id: json['unique_id'] as String?,
      name: json['name'] as String?,
      image: json['image'] as String?,
    );

Map<String, dynamic> _$ScheduleVerifiedByToJson(ScheduleVerifiedBy instance) =>
    <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
      'image': instance.image,
    };
