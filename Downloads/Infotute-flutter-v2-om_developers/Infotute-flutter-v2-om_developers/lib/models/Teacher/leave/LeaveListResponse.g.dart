// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'LeaveListResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

LeaveListResponse _$LeaveListResponseFromJson(Map<String, dynamic> json) =>
    LeaveListResponse(
      leaveManagementList: (json['leave_management_list'] as List<dynamic>?)
          ?.map((e) => LeaveManagementList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$LeaveListResponseToJson(LeaveListResponse instance) =>
    <String, dynamic>{
      'leave_management_list': instance.leaveManagementList,
    };

LeaveManagementList _$LeaveManagementListFromJson(Map<String, dynamic> json) =>
    LeaveManagementList(
      id: json['id'] as String?,
      leaveType: json['leave_type'] as String?,
      leaveAssigned: json['leave_assigned'] as String?,
      leaveAvailable: json['leave_available'] as String?,
      leaveApproved: json['leave_approved'] as String?,
      leavePending: json['leave_pending'] as String?,
      leaveCancelled: json['leave_cancelled'] as String?,
      carryOver: json['carry_over'] as String?,
      validFrom: json['valid_from'] as String?,
      validTill: json['valid_till'] as String?,
    );

Map<String, dynamic> _$LeaveManagementListToJson(
        LeaveManagementList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'leave_type': instance.leaveType,
      'leave_assigned': instance.leaveAssigned,
      'leave_available': instance.leaveAvailable,
      'leave_approved': instance.leaveApproved,
      'leave_pending': instance.leavePending,
      'leave_cancelled': instance.leaveCancelled,
      'carry_over': instance.carryOver,
      'valid_from': instance.validFrom,
      'valid_till': instance.validTill,
    };
