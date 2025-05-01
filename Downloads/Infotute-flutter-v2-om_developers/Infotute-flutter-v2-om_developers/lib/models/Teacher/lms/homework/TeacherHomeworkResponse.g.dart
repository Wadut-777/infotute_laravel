// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherHomeworkResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherHomeworkResponse _$TeacherHomeworkResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherHomeworkResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      homeworks: (json['homeworks'] as List<dynamic>?)
          ?.map((e) => Homeworks.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherHomeworkResponseToJson(
        TeacherHomeworkResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'homeworks': instance.homeworks,
    };

Homeworks _$HomeworksFromJson(Map<String, dynamic> json) => Homeworks(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      status: json['status'] as String?,
      maxScore: json['max_score'] as String?,
      maxReattempt: json['max_reattempt'] as String?,
      startDate: json['start_date'] as String?,
      startTime: json['start_time'] as String?,
      endDate: json['end_date'] as String?,
      endTime: json['end_time'] as String?,
      attachment: (json['attachment'] as List<dynamic>?)
          ?.map((e) => Attachment.fromJson(e as Map<String, dynamic>))
          .toList(),
      enableSubmitAfterEnd: json['enable_submit_after_end'] as int?,
      assessmentName: json['assessment_name'] as String?,
      gradeScale: json['grade_scale'] == null
          ? null
          : GradeScale.fromJson(json['grade_scale'] as Map<String, dynamic>),
      categories: (json['categories'] as List<dynamic>?)
          ?.map((e) => Categories.fromJson(e as Map<String, dynamic>))
          .toList(),
      submitType: json['submit_type'] as String?,
      submitDetail: json['submit_detail'] == null
          ? null
          : SubmitDetail.fromJson(
              json['submit_detail'] as Map<String, dynamic>),
      createdByDetails: json['created_by_details'] == null
          ? null
          : CreatedByDetails.fromJson(
              json['created_by_details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$HomeworksToJson(Homeworks instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'status': instance.status,
      'max_score': instance.maxScore,
      'max_reattempt': instance.maxReattempt,
      'start_date': instance.startDate,
      'start_time': instance.startTime,
      'end_date': instance.endDate,
      'end_time': instance.endTime,
      'attachment': instance.attachment,
      'enable_submit_after_end': instance.enableSubmitAfterEnd,
      'assessment_name': instance.assessmentName,
      'grade_scale': instance.gradeScale,
      'categories': instance.categories,
      'submit_type': instance.submitType,
      'submit_detail': instance.submitDetail,
      'created_by_details': instance.createdByDetails,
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
      wordLimit: json['word_limit'] as String?,
      fileSize: json['file_size'] as String?,
      maxAttachment: json['max_attachment'] as String?,
      fileType: (json['file_type'] as List<dynamic>?)
          ?.map((e) => e as String)
          .toList(),
    );

Map<String, dynamic> _$SubmitDetailToJson(SubmitDetail instance) =>
    <String, dynamic>{
      'word_limit': instance.wordLimit,
      'file_size': instance.fileSize,
      'max_attachment': instance.maxAttachment,
      'file_type': instance.fileType,
    };

Categories _$CategoriesFromJson(Map<String, dynamic> json) => Categories(
      id: json['id'] as String?,
      categoryTitle: json['category_title'] as String?,
      categoryDescription: json['category_description'] as String?,
    );

Map<String, dynamic> _$CategoriesToJson(Categories instance) =>
    <String, dynamic>{
      'id': instance.id,
      'category_title': instance.categoryTitle,
      'category_description': instance.categoryDescription,
    };

CreatedByDetails _$CreatedByDetailsFromJson(Map<String, dynamic> json) =>
    CreatedByDetails(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      userStatus: json['user_status'] as String?,
    );

Map<String, dynamic> _$CreatedByDetailsToJson(CreatedByDetails instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'user_status': instance.userStatus,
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
