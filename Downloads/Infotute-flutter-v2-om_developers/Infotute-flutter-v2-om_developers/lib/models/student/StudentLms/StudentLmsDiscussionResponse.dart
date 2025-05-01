import 'package:json_annotation/json_annotation.dart';
part 'StudentLmsDiscussionResponse.g.dart';


@JsonSerializable()
class StudentLmsDiscussionResponse {
  StudentLmsDiscussionResponse({
      this.teacher, 
      this.subject, 
      this.posts,});


  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "posts")
  List<Posts>? posts;

  factory StudentLmsDiscussionResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentLmsDiscussionResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentLmsDiscussionResponseToJson(this);
}

@JsonSerializable()
class Posts {
  Posts({
    this.post_id,
    this.post_message,
    this.posted_at,
    this.file,
    this.file_type,
    this.posted_by,
    this.comments,
    this.likes,});


  @JsonKey(name: "post_id")
  String? post_id;
  @JsonKey(name: "post_message")
  String? post_message;
  @JsonKey(name: "posted_at")
  String? posted_at;
  @JsonKey(name: "file")
  String? file;
  @JsonKey(name: "file_type")
  String? file_type;
  @JsonKey(name: "posted_by")
  PostedBy? posted_by;
  @JsonKey(name: "comments")
  List<Comments>? comments;
  @JsonKey(name: "likes")
  String? likes;

  factory Posts.fromJson(Map<String, dynamic> json) =>
      _$PostsFromJson(json);

  Map<String, dynamic> toJson() => _$PostsToJson(this);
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

@JsonSerializable()
class Comments {
  Comments({
    this.commentId,
    this.comment,
    this.commented_at,
    this.commented_by,});


  @JsonKey(name: "comment_id")
  String? commentId;
  @JsonKey(name: "comment")
  String? comment;
  @JsonKey(name: "commented_at")
  String? commented_at;
  @JsonKey(name: "commented_by")
  CommentedBy? commented_by;

  factory Comments.fromJson(Map<String, dynamic> json) =>
      _$CommentsFromJson(json);

  Map<String, dynamic> toJson() => _$CommentsToJson(this);
}

@JsonSerializable()
class CommentedBy {
  CommentedBy({
    this.unique_id,
    this.user_type,
    this.name,});


  @JsonKey(name: "unique_id")
  String? unique_id;
  @JsonKey(name: "user_type")
  String? user_type;
  @JsonKey(name: "name")
  String? name;

  factory CommentedBy.fromJson(Map<String, dynamic> json) =>
      _$CommentedByFromJson(json);

  Map<String, dynamic> toJson() => _$CommentedByToJson(this);

}