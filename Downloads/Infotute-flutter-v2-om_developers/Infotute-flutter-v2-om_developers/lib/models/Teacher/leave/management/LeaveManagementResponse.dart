import 'package:json_annotation/json_annotation.dart';
part 'LeaveManagementResponse.g.dart';


@JsonSerializable()
class LeaveManagementResponse {
  LeaveManagementResponse({
      this.leaveType, 
      this.allList, 
      this.leavePendingList, 
      this.leaveApprovedList,});

  @JsonKey(name: "leave_type")
  String? leaveType;
  @JsonKey(name: "all_list")
  List<AllList>? allList;
  @JsonKey(name: "leave_pending_list")
  List<LeavePendingList>? leavePendingList;
  @JsonKey(name: "leave_approved_list")
  List<LeaveApprovedList>? leaveApprovedList;

  factory LeaveManagementResponse.fromJson(Map<String, dynamic> json) =>
      _$LeaveManagementResponseFromJson(json);

  Map<String, dynamic> toJson() => _$LeaveManagementResponseToJson(this);
}


@JsonSerializable()
class AllList {
  AllList({
    this.id,
    this.userUniqueId,
    this.userName,
    this.userType,
    this.profileImage,
    this.designation,
    this.appliedDate,
    this.approvedDate,
    this.rejectedDate,
    this.reason,
    this.attachment,
    this.dateFrom,
    this.dateTill,
    this.halfday,
    this.status,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "user_unique_id")
  String? userUniqueId;
  @JsonKey(name: "user_name")
  String? userName;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "profile_image")
  String? profileImage;
  @JsonKey(name: "designation")
  String? designation;
  @JsonKey(name: "applied_date")
  String? appliedDate;
  @JsonKey(name: "approved_date")
  String? approvedDate;
  @JsonKey(name: "rejected_date")
  String? rejectedDate;
  @JsonKey(name: "reason")
  String? reason;
  @JsonKey(name: "attachment")
  String? attachment;
  @JsonKey(name: "date_from")
  String? dateFrom;
  @JsonKey(name: "date_till")
  String? dateTill;
  @JsonKey(name: "halfday")
  String? halfday;
  @JsonKey(name: "status")
  String? status;

  factory AllList.fromJson(Map<String, dynamic> json) =>
      _$AllListFromJson(json);

  Map<String, dynamic> toJson() => _$AllListToJson(this);
}

@JsonSerializable()
class LeavePendingList {
  LeavePendingList({
    this.id,
    this.userUniqueId,
    this.userName,
    this.userType,
    this.profileImage,
    this.designation,
    this.appliedDate,
    this.approvedDate,
    this.rejectedDate,
    this.reason,
    this.attachment,
    this.dateFrom,
    this.dateTill,
    this.halfday,
    this.status,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "user_unique_id")
  String? userUniqueId;
 @JsonKey(name: "user_name")
  String? userName;
 @JsonKey(name: "user_type")
  String? userType;
 @JsonKey(name: "profile_image")
  String? profileImage;
 @JsonKey(name: "designation")
  String? designation;
 @JsonKey(name: "applied_date")
  String? appliedDate;
 @JsonKey(name: "approved_date")
  String? approvedDate;
 @JsonKey(name: "rejected_date")
  String? rejectedDate;
 @JsonKey(name: "reason")
  String? reason;
 @JsonKey(name: "attachment")
  String? attachment;
 @JsonKey(name: "date_from")
  String? dateFrom;
 @JsonKey(name: "date_till")
  String? dateTill;
 @JsonKey(name: "halfday")
  String? halfday;
 @JsonKey(name: "status")
  String? status;

  factory LeavePendingList.fromJson(Map<String, dynamic> json) =>
      _$LeavePendingListFromJson(json);

  Map<String, dynamic> toJson() => _$LeavePendingListToJson(this);
}

@JsonSerializable()
class LeaveApprovedList {
  LeaveApprovedList({
    this.id,
    this.userUniqueId,
    this.userName,
    this.userType,
    this.profileImage,
    this.designation,
    this.appliedDate,
    this.approvedDate,
    this.rejectedDate,
    this.reason,
    this.attachment,
    this.dateFrom,
    this.dateTill,
    this.halfday,
    this.status,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "user_unique_id")
  String? userUniqueId;
 @JsonKey(name: "user_name")
  String? userName;
 @JsonKey(name: "user_type")
  String? userType;
 @JsonKey(name: "profile_image")
  String? profileImage;
 @JsonKey(name: "designation")
  String? designation;
 @JsonKey(name: "applied_date")
  String? appliedDate;
 @JsonKey(name: "approved_date")
  String? approvedDate;
 @JsonKey(name: "rejected_date")
  String? rejectedDate;
 @JsonKey(name: "reason")
  String? reason;
 @JsonKey(name: "attachment")
  String? attachment;
 @JsonKey(name: "date_from")
  String? dateFrom;
 @JsonKey(name: "date_till")
  String? dateTill;
 @JsonKey(name: "halfday")
  String? halfday;
 @JsonKey(name: "status")
  String? status;

  factory LeaveApprovedList.fromJson(Map<String, dynamic> json) =>
      _$LeaveApprovedListFromJson(json);

  Map<String, dynamic> toJson() => _$LeaveApprovedListToJson(this);
}