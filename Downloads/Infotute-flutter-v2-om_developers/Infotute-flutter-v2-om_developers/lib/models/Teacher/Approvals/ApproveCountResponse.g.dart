// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'ApproveCountResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ApproveCountResponse _$ApproveCountResponseFromJson(
        Map<String, dynamic> json) =>
    ApproveCountResponse(
      identityCount: json['identity_count'] == null
          ? null
          : IdentityCount.fromJson(
              json['identity_count'] as Map<String, dynamic>),
      leaveCount: json['leave_count'] == null
          ? null
          : LeaveCount.fromJson(json['leave_count'] as Map<String, dynamic>),
      reconciliationCount: json['reconciliation_count'] == null
          ? null
          : ReconciliationCount.fromJson(
              json['reconciliation_count'] as Map<String, dynamic>),
      employeesLeaveCount: (json['employees_leave_count'] as List<dynamic>?)
          ?.map((e) => EmployeesLeaveCount.fromJson(e as Map<String, dynamic>))
          .toList(),
      myVisitorCount: json['my_visitor_count'] == null
          ? null
          : MyVisitorCount.fromJson(
              json['my_visitor_count'] as Map<String, dynamic>),
      studentLeaveCount: json['student_leave_count'] == null
          ? null
          : StudentLeaveCount.fromJson(
              json['student_leave_count'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$ApproveCountResponseToJson(
        ApproveCountResponse instance) =>
    <String, dynamic>{
      'identity_count': instance.identityCount,
      'leave_count': instance.leaveCount,
      'reconciliation_count': instance.reconciliationCount,
      'employees_leave_count': instance.employeesLeaveCount,
      'my_visitor_count': instance.myVisitorCount,
      'student_leave_count': instance.studentLeaveCount,
    };

IdentityCount _$IdentityCountFromJson(Map<String, dynamic> json) =>
    IdentityCount(
      total: json['total'] as String?,
      pending: json['pending'] as String?,
      approved: json['approved'] as String?,
      older: json['older'] as String?,
      rejected: json['rejected'] as String?,
    );

Map<String, dynamic> _$IdentityCountToJson(IdentityCount instance) =>
    <String, dynamic>{
      'total': instance.total,
      'pending': instance.pending,
      'approved': instance.approved,
      'older': instance.older,
      'rejected': instance.rejected,
    };

LeaveCount _$LeaveCountFromJson(Map<String, dynamic> json) => LeaveCount(
      total: json['total'] as String?,
      pending: json['pending'] as String?,
      approved: json['approved'] as String?,
      rejected: json['rejected'] as String?,
      cancelled: json['cancelled'] as String?,
    );

Map<String, dynamic> _$LeaveCountToJson(LeaveCount instance) =>
    <String, dynamic>{
      'total': instance.total,
      'pending': instance.pending,
      'approved': instance.approved,
      'rejected': instance.rejected,
      'cancelled': instance.cancelled,
    };

ReconciliationCount _$ReconciliationCountFromJson(Map<String, dynamic> json) =>
    ReconciliationCount(
      total: json['total'] as String?,
      submitted: json['submitted'] as String?,
      verified: json['verified'] as String?,
      pending: json['pending'] as String?,
      approved: json['approved'] as String?,
      rejected: json['rejected'] as String?,
      cancelled: json['cancelled'] as String?,
    );

Map<String, dynamic> _$ReconciliationCountToJson(
        ReconciliationCount instance) =>
    <String, dynamic>{
      'total': instance.total,
      'submitted': instance.submitted,
      'verified': instance.verified,
      'pending': instance.pending,
      'approved': instance.approved,
      'rejected': instance.rejected,
      'cancelled': instance.cancelled,
    };

EmployeesLeaveCount _$EmployeesLeaveCountFromJson(Map<String, dynamic> json) =>
    EmployeesLeaveCount(
      total: json['total'] as String?,
      pending: json['pending'] as String?,
      approved: json['approved'] as String?,
      rejected: json['rejected'] as String?,
      cancelled: json['cancelled'] as String?,
    );

Map<String, dynamic> _$EmployeesLeaveCountToJson(
        EmployeesLeaveCount instance) =>
    <String, dynamic>{
      'total': instance.total,
      'pending': instance.pending,
      'approved': instance.approved,
      'rejected': instance.rejected,
      'cancelled': instance.cancelled,
    };

MyVisitorCount _$MyVisitorCountFromJson(Map<String, dynamic> json) =>
    MyVisitorCount(
      total: json['total'] as String?,
      pending: json['pending'] as String?,
      approved: json['approved'] as String?,
      cancelled: json['cancelled'] as String?,
      rejected: json['rejected'] as String?,
    );

Map<String, dynamic> _$MyVisitorCountToJson(MyVisitorCount instance) =>
    <String, dynamic>{
      'total': instance.total,
      'pending': instance.pending,
      'approved': instance.approved,
      'cancelled': instance.cancelled,
      'rejected': instance.rejected,
    };

StudentLeaveCount _$StudentLeaveCountFromJson(Map<String, dynamic> json) =>
    StudentLeaveCount(
      total: json['total'] as String?,
      pending: json['pending'] as String?,
      approved: json['approved'] as String?,
      cancelled: json['cancelled'] as String?,
    );

Map<String, dynamic> _$StudentLeaveCountToJson(StudentLeaveCount instance) =>
    <String, dynamic>{
      'total': instance.total,
      'pending': instance.pending,
      'approved': instance.approved,
      'cancelled': instance.cancelled,
    };
