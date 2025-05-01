import 'package:json_annotation/json_annotation.dart';

part 'MultiUserResponse.g.dart';

@JsonSerializable()
class MultiUserResponse {
  MultiUserResponse({
      this.name, 
      this.refresh_token,
      this.access_token,
      this.user_type,
      this.image,
      this.groupName
  });

  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "refresh_token")
  String? refresh_token;
  @JsonKey(name: "access_token")
  String? access_token;
  @JsonKey(name: "user_type")
  String? user_type;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "group_name")
  String? groupName;

  factory MultiUserResponse.fromJson(Map<String, dynamic> json) =>
      _$MultiUserResponseFromJson(json);

  Map<String, dynamic> toJson() => _$MultiUserResponseToJson(this);

}