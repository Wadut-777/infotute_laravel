
import 'package:json_annotation/json_annotation.dart';

part 'LoggedInDevicesResponse.g.dart';

@JsonSerializable()
class LoggedInDevicesResponse {
  LoggedInDevicesResponse({
      this.login_devices,});

  @JsonKey(name: "login_devices")
  List<LoginDevices>? login_devices;


  factory LoggedInDevicesResponse.fromJson(Map<String, dynamic> json) =>
      _$LoggedInDevicesResponseFromJson(json);

  Map<String, dynamic> toJson() => _$LoggedInDevicesResponseToJson(this);

}

@JsonSerializable()
class LoginDevices {
  LoginDevices({
    this.id,
    this.device_detail,
    this.login_at,
    this.current_device,});

@JsonKey(name: "id")
  String? id;
@JsonKey(name: "device_detail")
  String? device_detail;
@JsonKey(name: "login_at")
  String? login_at;
@JsonKey(name: "current_device")
  String? current_device;



  factory LoginDevices.fromJson(Map<String, dynamic> json) =>
      _$LoginDevicesFromJson(json);

  Map<String, dynamic> toJson() => _$LoginDevicesToJson(this);

}