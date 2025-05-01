// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'LeaveManagementResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

LeaveManagementResponse _$LeaveManagementResponseFromJson(
        Map<String, dynamic> json) =>
    LeaveManagementResponse(
      leaveType: json['leave_type'] as String?,
      allList: (json['all_list'] as List<dynamic>?)
          ?.map((e) => AllList.fromJson(e as Map<String, dynamic>))
          .toList(),
      leavePendingList: (json['leave_pending_list'] as List<dynamic>?)
          ?.map((e) => LeavePendingList.fromJson(e as Map<String, dynamic>))
          .toList(),
      leaveApprovedList: (json['leave_approved_list'] as List<dynamic>?)
          ?.map((e) => LeaveApprovedList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$LeaveManagementResponseToJson(
        LeaveManagementResponse instance) =>
    <String, dynamic>{
      'leave_type': instance.leaveType,
      'all_list': instance.allList,
      'leave_pending_list': instance.leavePendingList,
      'leave_approved_list': instance.leaveApprovedList,
    };

AllList _$AllListFromJson(Map<String, dynamic> json) => AllList(
      id: json['id'] as String?,
      userUniqueId: json['user_unique_id'] as String?,
      userName: json['user_name'] as String?,
      userType: json['user_type'] as String?,
      profileImage: json['profile_image'] as String?,
      designation: json['designation'] as String?,
      appliedDate: json['applied_date'] as String?,
      approvedDate: json['approved_date'] as String?,
      rejectedDate: json['rejected_date'] as String?,
      reason: json['reason'] as String?,
      attachment: json['attachment'] as String?,
      dateFrom: json['date_from'] as String?,
      dateTill: json['date_till'] as String?,
      halfday: json['halfday'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$AllListToJson(AllList instance) => <String, dynamic>{
      'id': instance.id,
      'user_unique_id': instance.userUniqueId,
      'user_name': instance.userName,
      'user_type': instance.userType,
      'profile_image': instance.profileImage,
      'designation': instance.designation,
      'applied_date': instance.appliedDate,
      'approved_date': instance.approvedDate,
      'rejected_date': instance.rejectedDate,
      'reason': instance.reason,
      'attachment': instance.attachment,
      'date_from': instance.dateFrom,
      'date_till': instance.dateTill,
      'halfday': instance.halfday,
      'status': instance.status,
    };

LeavePendingList _$LeavePendingListFromJson(Map<String, dynamic> json) =>
    LeavePendingList(
      id: json['id'] as String?,
      userUniqueId: json['user_unique_id'] as String?,
      userName: json['user_name'] as String?,
      userType: json['user_type'] as String?,
      profileImage: json['profile_image'] as String?,
      designation: json['designation'] as String?,
      appliedDate: json['applied_date'] as String?,
      approvedDate: json['approved_date'] as String?,
      rejectedDate: json['rejected_date'] as String?,
      reason: json['reason'] as String?,
      attachment: json['attachment'] as String?,
      dateFrom: json['date_from'] as String?,
      dateTill: json['date_till'] as String?,
      halfday: json['halfday'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$LeavePendingListToJson(LeavePendingList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'user_unique_id': instance.userUniqueId,
      'user_name': instance.userName,
      'user_type': instance.userType,
      'profile_image': instance.profileImage,
      'designation': instance.designation,
      'applied_date': instance.appliedDate,
      'approved_date': instance.approvedDate,
      'rejected_date': instance.rejectedDate,
      'reason': instance.reason,
      'attachment': instance.attachment,
      'date_from': instance.dateFrom,
      'date_till': instance.dateTill,
      'halfday': instance.halfday,
      'status': instance.status,
    };

LeaveApprovedList _$LeaveApprovedListFromJson(Map<String, dynamic> json) =>
    LeaveApprovedList(
      id: json['id'] as String?,
      userUniqueId: json['user_unique_id'] as String?,
      userName: json['user_name'] as String?,
      userType: json['user_type'] as String?,
      profileImage: json['profile_image'] as String?,
      designation: json['designation'] as String?,
      appliedDate: json['applied_date'] as String?,
      approvedDate: json['approved_date'] as String?,
      rejectedDate: json['rejected_date'] as String?,
      reason: json['reason'] as String?,
      attachment: json['attachment'] as String?,
      dateFrom: json['date_from'] as String?,
      dateTill: json['date_till'] as String?,
      halfday: json['halfday'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$LeaveApprovedListToJson(LeaveApprovedList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'user_unique_id': instance.userUniqueId,
      'user_name': instance.userName,
      'user_type': instance.userType,
      'profile_image': instance.profileImage,
      'designation': instance.designation,
      'applied_date': instance.appliedDate,
      'approved_date': instance.approvedDate,
      'rejected_date': instance.rejectedDate,
      'reason': instance.reason,
      'attachment': instance.attachment,
      'date_from': instance.dateFrom,
      'date_till': instance.dateTill,
      'halfday': instance.halfday,
      'status': instance.status,
    };
