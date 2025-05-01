// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherLectureResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherLectureResponse _$TeacherLectureResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherLectureResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      chapterName: json['chapter_name'] as String?,
      lectures: (json['lectures'] as List<dynamic>?)
          ?.map((e) => Lectures.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherLectureResponseToJson(
        TeacherLectureResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'chapter_name': instance.chapterName,
      'lectures': instance.lectures,
    };

Lectures _$LecturesFromJson(Map<String, dynamic> json) => Lectures(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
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

Map<String, dynamic> _$LecturesToJson(Lectures instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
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
