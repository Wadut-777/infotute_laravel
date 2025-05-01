// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherContentLectureresponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherContentLectureResponse _$TeacherContentLectureResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherContentLectureResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      chapterName: json['chapter_name'] as String?,
      lectureName: json['lecture_name'] as String?,
      lectureContents: (json['lecture_contents'] as List<dynamic>?)
          ?.map((e) => LectureContents.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherContentLectureResponseToJson(
        TeacherContentLectureResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'chapter_name': instance.chapterName,
      'lecture_name': instance.lectureName,
      'lecture_contents': instance.lectureContents,
    };

LectureContents _$LectureContentsFromJson(Map<String, dynamic> json) =>
    LectureContents(
      id: json['id'] as String?,
      type: json['type'] as String?,
      title: json['title'] as String?,
      url: json['url'] as String?,
    );

Map<String, dynamic> _$LectureContentsToJson(LectureContents instance) =>
    <String, dynamic>{
      'id': instance.id,
      'type': instance.type,
      'title': instance.title,
      'url': instance.url,
    };
