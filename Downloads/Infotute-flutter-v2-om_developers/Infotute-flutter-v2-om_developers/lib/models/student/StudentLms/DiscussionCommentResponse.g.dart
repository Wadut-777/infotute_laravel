// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'DiscussionCommentResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

DiscussionCommentResponse _$DiscussionCommentResponseFromJson(
        Map<String, dynamic> json) =>
    DiscussionCommentResponse(
      status: json['status'] as String?,
      message: json['message'] as String?,
      comment: json['comment'] == null
          ? null
          : Comment.fromJson(json['comment'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$DiscussionCommentResponseToJson(
        DiscussionCommentResponse instance) =>
    <String, dynamic>{
      'status': instance.status,
      'message': instance.message,
      'comment': instance.comment,
    };

Comment _$CommentFromJson(Map<String, dynamic> json) => Comment(
      comment_id: json['comment_id'] as String?,
      comment: json['comment'] as String?,
      commented_at: json['commented_at'] as String?,
      commented_by: json['commented_by'] == null
          ? null
          : CommentedBy.fromJson(json['commented_by'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$CommentToJson(Comment instance) => <String, dynamic>{
      'comment_id': instance.comment_id,
      'comment': instance.comment,
      'commented_at': instance.commented_at,
      'commented_by': instance.commented_by,
    };

CommentedBy _$CommentedByFromJson(Map<String, dynamic> json) => CommentedBy(
      unique_id: json['unique_id'] as String?,
      user_type: json['user_type'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$CommentedByToJson(CommentedBy instance) =>
    <String, dynamic>{
      'unique_id': instance.unique_id,
      'user_type': instance.user_type,
      'name': instance.name,
    };
