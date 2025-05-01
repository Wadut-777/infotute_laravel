import 'package:json_annotation/json_annotation.dart';
part 'PermissionCheckResponse.g.dart';

@JsonSerializable()
class PermissionCheckResponse {
  PermissionCheckResponse({
      this.rolePermissionList,});

  @JsonKey(name: "role_permission_list")
  List<RolePermissionList>? rolePermissionList;


  factory PermissionCheckResponse.fromJson(Map<String, dynamic> json) =>
      _$PermissionCheckResponseFromJson(json);

  Map<String, dynamic> toJson() => _$PermissionCheckResponseToJson(this);
}

@JsonSerializable()
class RolePermissionList {
  RolePermissionList({
    this.moduleName,
    this.status,});

 @JsonKey(name: "module_name")
  String? moduleName;
 @JsonKey(name: "status")
  String? status;

  factory RolePermissionList.fromJson(Map<String, dynamic> json) =>
      _$RolePermissionListFromJson(json);

  Map<String, dynamic> toJson() => _$RolePermissionListToJson(this);

}