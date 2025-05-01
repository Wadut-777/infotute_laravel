// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentLmsDiscussionResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentLmsDiscussionResponse _$StudentLmsDiscussionResponseFromJson(
        Map<String, dynamic> json) =>
    StudentLmsDiscussionResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      posts: (json['posts'] as List<dynamic>?)
          ?.map((e) => Posts.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentLmsDiscussionResponseToJson(
        StudentLmsDiscussionResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'posts': instance.posts,
    };

Posts _$PostsFromJson(Map<String, dynamic> json) => Posts(
      post_id: json['post_id'] as String?,
      post_message: json['post_message'] as String?,
      posted_at: json['posted_at'] as String?,
      file: json['file'] as String?,
      file_type: json['file_type'] as String?,
      posted_by: json['posted_by'] == null
          ? null
          : PostedBy.fromJson(json['posted_by'] as Map<String, dynamic>),
      comments: (json['comments'] as List<dynamic>?)
          ?.map((e) => Comments.fromJson(e as Map<String, dynamic>))
          .toList(),
      likes: json['likes'] as String?,
    );

Map<String, dynamic> _$PostsToJson(Posts instance) => <String, dynamic>{
      'post_id': instance.post_id,
      'post_message': instance.post_message,
      'posted_at': instance.posted_at,
      'file': instance.file,
      'file_type': instance.file_type,
      'posted_by': instance.posted_by,
      'comments': instance.comments,
      'likes': instance.likes,
    };

PostedBy _$PostedByFromJson(Map<String, dynamic> json) => PostedBy(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$PostedByToJson(PostedBy instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
    };

Comments _$CommentsFromJson(Map<String, dynamic> json) => Comments(
      commentId: json['comment_id'] as String?,
      comment: json['comment'] as String?,
      commented_at: json['commented_at'] as String?,
      commented_by: json['commented_by'] == null
          ? null
          : CommentedBy.fromJson(json['commented_by'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$CommentsToJson(Comments instance) => <String, dynamic>{
      'comment_id': instance.commentId,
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
