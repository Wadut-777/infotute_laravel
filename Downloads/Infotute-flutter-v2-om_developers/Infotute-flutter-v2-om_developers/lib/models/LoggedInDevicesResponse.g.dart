// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'LoggedInDevicesResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

LoggedInDevicesResponse _$LoggedInDevicesResponseFromJson(
        Map<String, dynamic> json) =>
    LoggedInDevicesResponse(
      login_devices: (json['login_devices'] as List<dynamic>?)
          ?.map((e) => LoginDevices.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$LoggedInDevicesResponseToJson(
        LoggedInDevicesResponse instance) =>
    <String, dynamic>{
      'login_devices': instance.login_devices,
    };

LoginDevices _$LoginDevicesFromJson(Map<String, dynamic> json) => LoginDevices(
      id: json['id'] as String?,
      device_detail: json['device_detail'] as String?,
      login_at: json['login_at'] as String?,
      current_device: json['current_device'] as String?,
    );

Map<String, dynamic> _$LoginDevicesToJson(LoginDevices instance) =>
    <String, dynamic>{
      'id': instance.id,
      'device_detail': instance.device_detail,
      'login_at': instance.login_at,
      'current_device': instance.current_device,
    };
