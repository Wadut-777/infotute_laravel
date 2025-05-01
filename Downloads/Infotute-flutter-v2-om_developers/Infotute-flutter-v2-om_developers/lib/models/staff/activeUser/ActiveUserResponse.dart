import 'package:json_annotation/json_annotation.dart';
part 'ActiveUserResponse.g.dart';


@JsonSerializable()
class ActiveUserResponse {
  ActiveUserResponse({
      this.onlineStatusUserDetails,});

  @JsonKey(name: "online_status_user_details")
  List<OnlineStatusUserDetails>? onlineStatusUserDetails;


  factory ActiveUserResponse.fromJson(Map<String, dynamic> json) =>
      _$ActiveUserResponseFromJson(json);

  Map<String, dynamic> toJson() => _$ActiveUserResponseToJson(this);
}

@JsonSerializable()
class OnlineStatusUserDetails {
  OnlineStatusUserDetails({
    this.uniqueId,
    this.name,
    this.image,
    this.userType,
    this.device,
    this.updatedAt,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "device")
  String? device;
  @JsonKey(name: "updated_at")
  String? updatedAt;


  factory OnlineStatusUserDetails.fromJson(Map<String, dynamic> json) =>
      _$OnlineStatusUserDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$OnlineStatusUserDetailsToJson(this);
}