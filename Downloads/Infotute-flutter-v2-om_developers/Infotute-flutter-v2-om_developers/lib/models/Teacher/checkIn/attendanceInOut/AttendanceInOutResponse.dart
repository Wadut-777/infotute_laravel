import 'package:json_annotation/json_annotation.dart';
part 'AttendanceInOutResponse.g.dart';

@JsonSerializable()
class AttendanceInOutResponse {
  AttendanceInOutResponse({
      this.inTime, 
      this.outTime, 
      this.attendanceStatusId, 
      this.attendanceStatusCode, 
      this.instAddress, 
      this.referenceImage,});

  @JsonKey(name: "in_time")
  String? inTime;
  @JsonKey(name: "out_time")
  String? outTime;
  @JsonKey(name: "attendance_status_id")
  String? attendanceStatusId;
  @JsonKey(name: "attendance_status_code")
  String? attendanceStatusCode;
  @JsonKey(name: "inst_address")
  String? instAddress;
  @JsonKey(name: "reference_image")
  String? referenceImage;


  factory AttendanceInOutResponse.fromJson(Map<String, dynamic> json) =>
      _$AttendanceInOutResponseFromJson(json);

  Map<String, dynamic> toJson() => _$AttendanceInOutResponseToJson(this);
}