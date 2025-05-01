// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'FlipClassChapterResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

FlipClassChapterResponse _$FlipClassChapterResponseFromJson(
        Map<String, dynamic> json) =>
    FlipClassChapterResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      chapter_name: json['chapter_name'] as String?,
      lectures: (json['lectures'] as List<dynamic>?)
          ?.map((e) => Lectures.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$FlipClassChapterResponseToJson(
        FlipClassChapterResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'chapter_name': instance.chapter_name,
      'lectures': instance.lectures,
    };

Lectures _$LecturesFromJson(Map<String, dynamic> json) => Lectures(
      id: json['id'] as String?,
      name: json['name'] as String?,
      introduction: json['introduction'] as String?,
      schedule_start_date: json['schedule_start_date'] as String?,
      schedule_end_date: json['schedule_end_date'] as String?,
      schedule_verified_by: json['schedule_verified_by'] == null
          ? null
          : ScheduleVerifiedBy.fromJson(
              json['schedule_verified_by'] as Map<String, dynamic>),
      complete_start_date: json['complete_start_date'] as String?,
      complete_end_date: json['complete_end_date'] as String?,
    );

Map<String, dynamic> _$LecturesToJson(Lectures instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'introduction': instance.introduction,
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
