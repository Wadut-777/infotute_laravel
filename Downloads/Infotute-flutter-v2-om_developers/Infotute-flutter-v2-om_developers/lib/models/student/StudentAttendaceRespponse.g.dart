// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentAttendaceRespponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentAttendanceResponse _$StudentAttendanceResponseFromJson(
        Map<String, dynamic> json) =>
    StudentAttendanceResponse(
      month: json['month'] as String?,
      subject: json['subject'] == null
          ? null
          : Subject.fromJson(json['subject'] as Map<String, dynamic>),
      attendance: (json['attendance'] as Map<String, dynamic>?)?.map(
        (k, e) =>
            MapEntry(k, AttendanceRecord.fromJson(e as Map<String, dynamic>)),
      ),
      status: (json['status'] as List<dynamic>?)
          ?.map((e) => Status.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentAttendanceResponseToJson(
        StudentAttendanceResponse instance) =>
    <String, dynamic>{
      'month': instance.month,
      'subject': instance.subject,
      'attendance': instance.attendance,
      'status': instance.status,
    };

Subject _$SubjectFromJson(Map<String, dynamic> json) => Subject(
      id: json['id'] as String?,
      name: json['name'] as String?,
      code: json['code'] as String?,
    );

Map<String, dynamic> _$SubjectToJson(Subject instance) => <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'code': instance.code,
    };

Status _$StatusFromJson(Map<String, dynamic> json) => Status(
      id: json['id'] as String?,
      status_name: json['status_name'] as String?,
      status_code: json['status_code'] as String?,
      status_color: json['status_color'] as String?,
      total: json['total'] as String?,
    );

Map<String, dynamic> _$StatusToJson(Status instance) => <String, dynamic>{
      'id': instance.id,
      'status_name': instance.status_name,
      'status_code': instance.status_code,
      'status_color': instance.status_color,
      'total': instance.total,
    };

AttendanceRecord _$AttendanceRecordFromJson(Map<String, dynamic> json) =>
    AttendanceRecord(
      id: json['id'] as String?,
      inTime: json['in_time'] as String?,
      outTime: json['out_time'] as String?,
    );

Map<String, dynamic> _$AttendanceRecordToJson(AttendanceRecord instance) =>
    <String, dynamic>{
      'id': instance.id,
      'in_time': instance.inTime,
      'out_time': instance.outTime,
    };
