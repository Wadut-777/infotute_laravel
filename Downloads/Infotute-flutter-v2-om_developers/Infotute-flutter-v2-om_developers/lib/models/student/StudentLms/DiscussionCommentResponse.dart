
import 'package:json_annotation/json_annotation.dart';

part 'DiscussionCommentResponse.g.dart';

@JsonSerializable()
class DiscussionCommentResponse {
  DiscussionCommentResponse({
      this.status, 
      this.message, 
      this.comment,});


  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "message")
  String? message;
  @JsonKey(name: "comment")
  Comment? comment;

  factory DiscussionCommentResponse.fromJson(Map<String, dynamic> json) =>
      _$DiscussionCommentResponseFromJson(json);

  Map<String, dynamic> toJson() => _$DiscussionCommentResponseToJson(this);
}


@JsonSerializable()
class Comment {
  Comment({
    this.comment_id,
    this.comment,
    this.commented_at,
    this.commented_by,});



  @JsonKey(name: "comment_id")
  String? comment_id;
  @JsonKey(name: "comment")
  String? comment;
  @JsonKey(name: "commented_at")
  String? commented_at;
  @JsonKey(name: "commented_by")
  CommentedBy? commented_by;

  factory Comment.fromJson(Map<String, dynamic> json) =>
      _$CommentFromJson(json);

  Map<String, dynamic> toJson() => _$CommentToJson(this);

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
