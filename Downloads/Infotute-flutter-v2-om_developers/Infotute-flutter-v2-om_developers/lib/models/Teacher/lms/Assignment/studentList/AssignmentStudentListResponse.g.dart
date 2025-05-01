// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'AssignmentStudentListResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

AssignmentStudentListResponse _$AssignmentStudentListResponseFromJson(
        Map<String, dynamic> json) =>
    AssignmentStudentListResponse(
      submittedList: (json['submitted_list'] as List<dynamic>?)
          ?.map((e) => SubmittedList.fromJson(e as Map<String, dynamic>))
          .toList(),
      pendingList: (json['pending_list'] as List<dynamic>?)
          ?.map((e) => PendingList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$AssignmentStudentListResponseToJson(
        AssignmentStudentListResponse instance) =>
    <String, dynamic>{
      'submitted_list': instance.submittedList,
      'pending_list': instance.pendingList,
    };

SubmittedList _$SubmittedListFromJson(Map<String, dynamic> json) =>
    SubmittedList(
      studentUniqueId: json['student_unique_id'] as String?,
      studentName: json['student_name'] as String?,
      studentImage: json['student_image'] as String?,
      studentAnswer: json['student_answer'] as String?,
      answerType: json['answer_type'] as String?,
      maxScore: json['max_score'] as String?,
      markObtained: json['mark_obtained'] as String?,
      submittedAt: json['submitted_at'] as String?,
    );

Map<String, dynamic> _$SubmittedListToJson(SubmittedList instance) =>
    <String, dynamic>{
      'student_unique_id': instance.studentUniqueId,
      'student_name': instance.studentName,
      'student_image': instance.studentImage,
      'student_answer': instance.studentAnswer,
      'answer_type': instance.answerType,
      'max_score': instance.maxScore,
      'mark_obtained': instance.markObtained,
      'submitted_at': instance.submittedAt,
    };

PendingList _$PendingListFromJson(Map<String, dynamic> json) => PendingList(
      studentUniqueId: json['student_unique_id'] as String?,
      studentName: json['student_name'] as String?,
      studentImage: json['student_image'] as String?,
      studentAnswer: json['student_answer'] as String?,
      answerType: json['answer_type'] as String?,
      maxScore: json['max_score'] as String?,
      markObtained: json['mark_obtained'] as String?,
    );

Map<String, dynamic> _$PendingListToJson(PendingList instance) =>
    <String, dynamic>{
      'student_unique_id': instance.studentUniqueId,
      'student_name': instance.studentName,
      'student_image': instance.studentImage,
      'student_answer': instance.studentAnswer,
      'answer_type': instance.answerType,
      'max_score': instance.maxScore,
      'mark_obtained': instance.markObtained,
    };
