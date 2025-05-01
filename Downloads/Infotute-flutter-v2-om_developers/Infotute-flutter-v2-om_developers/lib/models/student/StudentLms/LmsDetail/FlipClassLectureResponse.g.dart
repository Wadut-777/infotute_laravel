// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'FlipClassLectureResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

FlipClassLectureResponse _$FlipClassLectureResponseFromJson(
        Map<String, dynamic> json) =>
    FlipClassLectureResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      chapter_name: json['chapter_name'] as String?,
      lecture_name: json['lecture_name'] as String?,
      lecture_description: json['lecture_description'] as String?,
      detailLecture: (json['DetailLecture'] as List<dynamic>?)
          ?.map((e) => DetailLecture.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$FlipClassLectureResponseToJson(
        FlipClassLectureResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'chapter_name': instance.chapter_name,
      'lecture_name': instance.lecture_name,
      'lecture_description': instance.lecture_description,
      'DetailLecture': instance.detailLecture,
    };

DetailLecture _$DetailLectureFromJson(Map<String, dynamic> json) =>
    DetailLecture(
      id: json['id'] as String?,
      type: json['type'] as String?,
      title: json['title'] as String?,
      url: json['url'] as String?,
    );

Map<String, dynamic> _$DetailLectureToJson(DetailLecture instance) =>
    <String, dynamic>{
      'id': instance.id,
      'type': instance.type,
      'title': instance.title,
      'url': instance.url,
    };
