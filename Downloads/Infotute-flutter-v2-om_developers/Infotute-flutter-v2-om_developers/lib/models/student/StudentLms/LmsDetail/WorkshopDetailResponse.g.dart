// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'WorkshopDetailResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

WorkshopDetailResponse _$WorkshopDetailResponseFromJson(
        Map<String, dynamic> json) =>
    WorkshopDetailResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      detail: json['Detail'] == null
          ? null
          : Detail.fromJson(json['Detail'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$WorkshopDetailResponseToJson(
        WorkshopDetailResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'Detail': instance.detail,
    };

Detail _$DetailFromJson(Map<String, dynamic> json) => Detail(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      created_by: json['created_by'] as String?,
      max_score: json['max_score'] as String?,
      max_reattempt: json['max_reattempt'] as String?,
      start_date: json['start_date'] as String?,
      start_time: json['start_time'] as String?,
      end_date: json['end_date'] as String?,
      end_time: json['end_time'] as String?,
      attachment: (json['attachment'] as List<dynamic>?)
          ?.map((e) => Attachment.fromJson(e as Map<String, dynamic>))
          .toList(),
      enable_submit_after_end: json['enable_submit_after_end'] as String?,
      assessment_name: json['assessment_name'] as String?,
      grade_scale: json['grade_scale'] == null
          ? null
          : GradeScale.fromJson(json['grade_scale'] as Map<String, dynamic>),
      submit_type: json['submit_type'] as String?,
      submit_detail: json['submit_detail'] == null
          ? null
          : SubmitDetail.fromJson(
              json['submit_detail'] as Map<String, dynamic>),
      attempt_left: json['attempt_left'] as String?,
      attempt_online: json['attempt_online'] as String?,
      attempt_file: (json['attempt_file'] as List<dynamic>?)
          ?.map((e) => AttemptFile.fromJson(e as Map<String, dynamic>))
          .toList(),
      mark: json['mark'] as String?,
    );

Map<String, dynamic> _$DetailToJson(Detail instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'created_by': instance.created_by,
      'max_score': instance.max_score,
      'max_reattempt': instance.max_reattempt,
      'start_date': instance.start_date,
      'start_time': instance.start_time,
      'end_date': instance.end_date,
      'end_time': instance.end_time,
      'attachment': instance.attachment,
      'enable_submit_after_end': instance.enable_submit_after_end,
      'assessment_name': instance.assessment_name,
      'grade_scale': instance.grade_scale,
      'submit_type': instance.submit_type,
      'submit_detail': instance.submit_detail,
      'attempt_left': instance.attempt_left,
      'attempt_online': instance.attempt_online,
      'attempt_file': instance.attempt_file,
      'mark': instance.mark,
    };

Attachment _$AttachmentFromJson(Map<String, dynamic> json) => Attachment(
      name: json['name'] as String?,
      url: json['url'] as String?,
      type: json['type'] as String?,
    );

Map<String, dynamic> _$AttachmentToJson(Attachment instance) =>
    <String, dynamic>{
      'name': instance.name,
      'url': instance.url,
      'type': instance.type,
    };

GradeScale _$GradeScaleFromJson(Map<String, dynamic> json) => GradeScale(
      type: json['type'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$GradeScaleToJson(GradeScale instance) =>
    <String, dynamic>{
      'type': instance.type,
      'name': instance.name,
    };

SubmitDetail _$SubmitDetailFromJson(Map<String, dynamic> json) => SubmitDetail(
      word_limit: json['word_limit'] as String?,
      file_size: json['file_size'] as String?,
      max_attachment: json['max_attachment'] as String?,
      file_type: (json['file_type'] as List<dynamic>?)
          ?.map((e) => e as String)
          .toList(),
    );

Map<String, dynamic> _$SubmitDetailToJson(SubmitDetail instance) =>
    <String, dynamic>{
      'word_limit': instance.word_limit,
      'file_size': instance.file_size,
      'max_attachment': instance.max_attachment,
      'file_type': instance.file_type,
    };

AttemptFile _$AttemptFileFromJson(Map<String, dynamic> json) => AttemptFile(
      id: json['id'] as String?,
      name: json['name'] as String?,
      type: json['type'] as String?,
      url: json['url'] as String?,
    );

Map<String, dynamic> _$AttemptFileToJson(AttemptFile instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'type': instance.type,
      'url': instance.url,
    };
