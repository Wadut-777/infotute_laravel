// ignore_for_file: non_constant_identifier_names

import 'package:json_annotation/json_annotation.dart';

part 'StudentInboxResponse.g.dart';

@JsonSerializable()
class StudentInboxResponse {
  StudentInboxResponse({
    this.inbox,
  });

  @JsonKey(name: "inbox")
  List<Inbox>? inbox;

  factory StudentInboxResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentInboxResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentInboxResponseToJson(this);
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
    this.created_at_date,
    this.read_at,
  });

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
  @JsonKey(name: "created_at_date")
  String? created_at_date;
  @JsonKey(name: "read_at")
  String? read_at;

  factory Inbox.fromJson(Map<String, dynamic> json) => _$InboxFromJson(json);

  Map<String, dynamic> toJson() => _$InboxToJson(this);
}
