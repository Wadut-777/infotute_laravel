// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'AttendanceInOutResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

AttendanceInOutResponse _$AttendanceInOutResponseFromJson(
        Map<String, dynamic> json) =>
    AttendanceInOutResponse(
      inTime: json['in_time'] as String?,
      outTime: json['out_time'] as String?,
      attendanceStatusId: json['attendance_status_id'] as String?,
      attendanceStatusCode: json['attendance_status_code'] as String?,
      instAddress: json['inst_address'] as String?,
      referenceImage: json['reference_image'] as String?,
    );

Map<String, dynamic> _$AttendanceInOutResponseToJson(
        AttendanceInOutResponse instance) =>
    <String, dynamic>{
      'in_time': instance.inTime,
      'out_time': instance.outTime,
      'attendance_status_id': instance.attendanceStatusId,
      'attendance_status_code': instance.attendanceStatusCode,
      'inst_address': instance.instAddress,
      'reference_image': instance.referenceImage,
    };
