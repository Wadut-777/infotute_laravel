import 'package:json_annotation/json_annotation.dart';

part 'PushNotificationResponse.g.dart';

@JsonSerializable()
class PushNotificationResponse {
  PushNotificationResponse({
      this.inbox,});

@JsonKey(name: "inbox")
  List<Inbox>? inbox;

  factory PushNotificationResponse.fromJson(Map<String, dynamic> json) =>
      _$PushNotificationResponseFromJson(json);

  Map<String, dynamic> toJson() => _$PushNotificationResponseToJson(this);

}

@JsonSerializable()
class Inbox {
  Inbox({
    this.id,
    this.from,
    this.image,
    this.user_name,
    this.user_type,
    this.to,
    this.subject,
    this.message,
    this.attachment,
    this.type,
    this.created_at,
    this.read_at,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "from")
  String? from;
 @JsonKey(name: "image")
  String? image;
 @JsonKey(name: "user_name")
  String? user_name;
 @JsonKey(name: "user_type")
  String? user_type;
 @JsonKey(name: "to")
  String? to;
 @JsonKey(name: "subject")
  String? subject;
 @JsonKey(name: "message")
  String? message;
 @JsonKey(name: "attachment")
  String? attachment;
 @JsonKey(name: "type")
  String? type;
 @JsonKey(name: "created_at")
  String? created_at;
 @JsonKey(name: "read_at")
  String? read_at;

  factory Inbox.fromJson(Map<String, dynamic> json) =>
      _$InboxFromJson(json);

  Map<String, dynamic> toJson() => _$InboxToJson(this);


}