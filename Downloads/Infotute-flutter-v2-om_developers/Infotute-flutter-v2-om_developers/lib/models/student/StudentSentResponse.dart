// ignore_for_file: non_constant_identifier_names

import 'package:json_annotation/json_annotation.dart';

part 'StudentSentResponse.g.dart';

@JsonSerializable()
class StudentSentResponse {
  StudentSentResponse({
    this.inbox,
  });

  @JsonKey(name: "sent")
  List<Sent>? inbox;

  factory StudentSentResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentSentResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentSentResponseToJson(this);
}

@JsonSerializable()
class Sent {
  Sent({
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
    this.allTo,
    this.total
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
  @JsonKey(name: "all_to")
  List<dynamic>? allTo;
  @JsonKey(name: "subject")
  String? subject;
  @JsonKey(name: "message")
  String? message;
  @JsonKey(name: "attachment")
  String? attachment;
  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "total")
  String? total;
  @JsonKey(name: "created_at")
  String? created_at;
  @JsonKey(name: "created_at_date")
  String? created_at_date;
  @JsonKey(name: "read_at")
  String? read_at;

  factory Sent.fromJson(Map<String, dynamic> json) => _$SentFromJson(json);

  Map<String, dynamic> toJson() => _$SentToJson(this);
}
