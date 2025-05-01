// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'PermissionCheckResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

PermissionCheckResponse _$PermissionCheckResponseFromJson(
        Map<String, dynamic> json) =>
    PermissionCheckResponse(
      rolePermissionList: (json['role_permission_list'] as List<dynamic>?)
          ?.map((e) => RolePermissionList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$PermissionCheckResponseToJson(
        PermissionCheckResponse instance) =>
    <String, dynamic>{
      'role_permission_list': instance.rolePermissionList,
    };

RolePermissionList _$RolePermissionListFromJson(Map<String, dynamic> json) =>
    RolePermissionList(
      moduleName: json['module_name'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$RolePermissionListToJson(RolePermissionList instance) =>
    <String, dynamic>{
      'module_name': instance.moduleName,
      'status': instance.status,
    };
