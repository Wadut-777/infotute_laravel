
import 'package:json_annotation/json_annotation.dart';
part 'ChangePasswordResponse.g.dart';

@JsonSerializable()
class ChangePasswordResponse {
  ChangePasswordResponse({
      this.message,});

  @JsonKey(name: "message")
  String? message;

  factory ChangePasswordResponse.fromJson(Map<String, dynamic> json) =>
      _$ChangePasswordResponseFromJson(json);

  Map<String, dynamic> toJson() => _$ChangePasswordResponseToJson(this);
 /* ChangePasswordResponse.fromJson(dynamic json) {
    message = json['message'];
  }
  Map<String, dynamic> toJson() {
    final map = <String, dynamic>{};
    map['message'] = message;
    return map;
  }
*/
}