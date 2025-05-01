// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'MarkAttendanceResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

MarkAttendanceResponse _$MarkAttendanceResponseFromJson(
        Map<String, dynamic> json) =>
    MarkAttendanceResponse(
      attendanceStatus: (json['attendance_status'] as List<dynamic>?)
          ?.map((e) => AttendanceStatus.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$MarkAttendanceResponseToJson(
        MarkAttendanceResponse instance) =>
    <String, dynamic>{
      'attendance_status': instance.attendanceStatus,
    };

AttendanceStatus _$AttendanceStatusFromJson(Map<String, dynamic> json) =>
    AttendanceStatus(
      id: json['id'] as String?,
      name: json['name'] as String?,
      code: json['code'] as String?,
      color: json['color'] as String?,
      users: (json['users'] as List<dynamic>?)
          ?.map((e) => Users.fromJson(e as Map<String, dynamic>))
          .toList(),
      holiday: json['holiday'] as String?,
    );

Map<String, dynamic> _$AttendanceStatusToJson(AttendanceStatus instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'code': instance.code,
      'color': instance.color,
      'users': instance.users,
      'holiday': instance.holiday,
    };

Users _$UsersFromJson(Map<String, dynamic> json) => Users(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      image: json['image'] as String?,
      className: json['class_name'] as String?,
      section: json['section'] as String?,
      rollNo: json['roll_no'] as String?,
      admissionNo: json['admission_no'] as String?,
      userPhone: json['user_phone'] as String?,
      userEmail: json['user_email'] as String?,
      fatherName: json['father_name'] as String?,
      statusName: json['status_name'] as String?,
      statusCode: json['status_code'] as String?,
      statusColor: json['status_color'] as String?,
    );

Map<String, dynamic> _$UsersToJson(Users instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'image': instance.image,
      'class_name': instance.className,
      'section': instance.section,
      'roll_no': instance.rollNo,
      'admission_no': instance.admissionNo,
      'user_phone': instance.userPhone,
      'user_email': instance.userEmail,
      'father_name': instance.fatherName,
      'status_name': instance.statusName,
      'status_code': instance.statusCode,
      'status_color': instance.statusColor,
    };
