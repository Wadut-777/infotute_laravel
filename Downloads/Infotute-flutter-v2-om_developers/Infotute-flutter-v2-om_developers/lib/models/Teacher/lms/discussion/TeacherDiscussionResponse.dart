
import 'package:json_annotation/json_annotation.dart';
part 'TeacherDiscussionResponse.g.dart';


@JsonSerializable()
class TeacherDiscussionResponse {
  TeacherDiscussionResponse({
      this.teacher, 
      this.subject, 
      this.posts,});

@JsonKey(name: "teacher")
  String? teacher;
@JsonKey(name: "Subject")
  String? subject;
@JsonKey(name: "posts")
  List<Posts>? posts;

  factory TeacherDiscussionResponse.fromJson(Map<String, dynamic> json) =>
      _$TeacherDiscussionResponseFromJson(json);

  Map<String, dynamic> toJson() => _$TeacherDiscussionResponseToJson(this);

}

@JsonSerializable()
class Posts {
  Posts({
    this.postId,
    this.postMessage,
    this.postedAt,
    this.file,
    this.fileType,
    this.postedBy,
    this.comments,
    this.likes,});

  @JsonKey(name: "post_id")
  String? postId;
  @JsonKey(name: "post_message")
  String? postMessage;
  @JsonKey(name: "posted_at")
  String? postedAt;
  @JsonKey(name: "file")
  String? file;
  @JsonKey(name: "file_type")
  String? fileType;
  @JsonKey(name: "posted_by")
  PostedBy? postedBy;
  @JsonKey(name: "comments")
  List<Comments>? comments;
  @JsonKey(name: "likes")
  String? likes;

  factory Posts.fromJson(Map<String, dynamic> json) =>
      _$PostsFromJson(json);

  Map<String, dynamic> toJson() => _$PostsToJson(this);

}

@JsonSerializable()
class Comments {
  Comments({
    this.commentId,
    this.comment,
    this.commentedAt,
    this.commentedBy,});

  @JsonKey(name: "comment_id")
  String? commentId;
  @JsonKey(name: "comment")
  String? comment;
  @JsonKey(name: "commented_at")
  String? commentedAt;
  @JsonKey(name: "commented_by")
  CommentedBy? commentedBy;

  factory Comments.fromJson(Map<String, dynamic> json) =>
      _$CommentsFromJson(json);

  Map<String, dynamic> toJson() => _$CommentsToJson(this);

}

@JsonSerializable()
class CommentedBy {
  CommentedBy({
    this.uniqueId,
    this.userType,
    this.name,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "name")
  String? name;

  factory CommentedBy.fromJson(Map<String, dynamic> json) =>
      _$CommentedByFromJson(json);

  Map<String, dynamic> toJson() => _$CommentedByToJson(this);

}

@JsonSerializable()
class PostedBy {
  PostedBy({
    this.uniqueId,
    this.name,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;

  factory PostedBy.fromJson(Map<String, dynamic> json) =>
      _$PostedByFromJson(json);

  Map<String, dynamic> toJson() => _$PostedByToJson(this);

}