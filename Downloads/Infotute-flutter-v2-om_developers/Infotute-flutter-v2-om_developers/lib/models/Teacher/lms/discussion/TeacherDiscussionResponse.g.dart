// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherDiscussionResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherDiscussionResponse _$TeacherDiscussionResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherDiscussionResponse(
      teacher: json['teacher'] as String?,
      subject: json['Subject'] as String?,
      posts: (json['posts'] as List<dynamic>?)
          ?.map((e) => Posts.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherDiscussionResponseToJson(
        TeacherDiscussionResponse instance) =>
    <String, dynamic>{
      'teacher': instance.teacher,
      'Subject': instance.subject,
      'posts': instance.posts,
    };

Posts _$PostsFromJson(Map<String, dynamic> json) => Posts(
      postId: json['post_id'] as String?,
      postMessage: json['post_message'] as String?,
      postedAt: json['posted_at'] as String?,
      file: json['file'] as String?,
      fileType: json['file_type'] as String?,
      postedBy: json['posted_by'] == null
          ? null
          : PostedBy.fromJson(json['posted_by'] as Map<String, dynamic>),
      comments: (json['comments'] as List<dynamic>?)
          ?.map((e) => Comments.fromJson(e as Map<String, dynamic>))
          .toList(),
      likes: json['likes'] as String?,
    );

Map<String, dynamic> _$PostsToJson(Posts instance) => <String, dynamic>{
      'post_id': instance.postId,
      'post_message': instance.postMessage,
      'posted_at': instance.postedAt,
      'file': instance.file,
      'file_type': instance.fileType,
      'posted_by': instance.postedBy,
      'comments': instance.comments,
      'likes': instance.likes,
    };

Comments _$CommentsFromJson(Map<String, dynamic> json) => Comments(
      commentId: json['comment_id'] as String?,
      comment: json['comment'] as String?,
      commentedAt: json['commented_at'] as String?,
      commentedBy: json['commented_by'] == null
          ? null
          : CommentedBy.fromJson(json['commented_by'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$CommentsToJson(Comments instance) => <String, dynamic>{
      'comment_id': instance.commentId,
      'comment': instance.comment,
      'commented_at': instance.commentedAt,
      'commented_by': instance.commentedBy,
    };

CommentedBy _$CommentedByFromJson(Map<String, dynamic> json) => CommentedBy(
      uniqueId: json['unique_id'] as String?,
      userType: json['user_type'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$CommentedByToJson(CommentedBy instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'user_type': instance.userType,
      'name': instance.name,
    };

PostedBy _$PostedByFromJson(Map<String, dynamic> json) => PostedBy(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$PostedByToJson(PostedBy instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
    };
