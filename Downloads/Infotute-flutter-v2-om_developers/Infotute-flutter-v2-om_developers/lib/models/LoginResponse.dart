
import 'package:json_annotation/json_annotation.dart';

part 'LoginResponse.g.dart';

@JsonSerializable()
class LoginResponse {
  LoginResponse({
      this.refresh, 
      this.access, 
      this.user_type,
      this.is_admin,
      this.is_multi,});

@JsonKey(name: "refresh")
  String? refresh;
@JsonKey(name: "access")
  String? access;
@JsonKey(name: "user_type")
  String? user_type;
@JsonKey(name: "is_admin")
  String? is_admin;
@JsonKey(name: "is_multi")
  String? is_multi;

  factory LoginResponse.fromJson(Map<String, dynamic> json) =>
      _$LoginResponseFromJson(json);

  Map<String, dynamic> toJson() => _$LoginResponseToJson(this);

/*
  LoginResponse.fromJson(dynamic json) {
    refresh = json['refresh'];
    access = json['access'];
    userType = json['user_type'];
    isAdmin = json['is_admin'];
    isMulti = json['is_multi'];
  }
  Map<String, dynamic> toJson() {
    final map = <String, dynamic>{};
    map['refresh'] = refresh;
    map['access'] = access;
    map['user_type'] = userType;
    map['is_admin'] = isAdmin;
    map['is_multi'] = isMulti;
    return map;
  }
*/

}