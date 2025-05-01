
import 'package:json_annotation/json_annotation.dart';
part 'LeaveListResponse.g.dart';

@JsonSerializable()
class LeaveListResponse {
  LeaveListResponse({
      this.leaveManagementList,});

  @JsonKey(name: "leave_management_list")
  List<LeaveManagementList>? leaveManagementList;

  factory LeaveListResponse.fromJson(Map<String, dynamic> json) =>
      _$LeaveListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$LeaveListResponseToJson(this);
}

@JsonSerializable()
class LeaveManagementList {
  LeaveManagementList({
    this.id,
    this.leaveType,
    this.leaveAssigned,
    this.leaveAvailable,
    this.leaveApproved,
    this.leavePending,
    this.leaveCancelled,
    this.carryOver,
    this.validFrom,
    this.validTill,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "leave_type")
  String? leaveType;
  @JsonKey(name: "leave_assigned")
  String? leaveAssigned;
  @JsonKey(name: "leave_available")
  String? leaveAvailable;
  @JsonKey(name: "leave_approved")
  String? leaveApproved;
  @JsonKey(name: "leave_pending")
  String? leavePending;
  @JsonKey(name: "leave_cancelled")
  String? leaveCancelled;
  @JsonKey(name: "carry_over")
  String? carryOver;
  @JsonKey(name: "valid_from")
  String? validFrom;
  @JsonKey(name: "valid_till")
  String? validTill;

  factory LeaveManagementList.fromJson(Map<String, dynamic> json) =>
      _$LeaveManagementListFromJson(json);

  Map<String, dynamic> toJson() => _$LeaveManagementListToJson(this);

}