import 'package:json_annotation/json_annotation.dart';
part 'StaffApprovalCountResponse.g.dart';

@JsonSerializable()
class StaffApprovalCountResponse {
  StaffApprovalCountResponse({
      this.identityCount, 
      this.leaveCount, 
      this.reconciliationCount, 
      this.employeesLeaveCount, 
      this.myVisitorCount,});

  @JsonKey(name: "identity_count")
  IdentityCount? identityCount;
  @JsonKey(name: "leave_count")
  LeaveCount? leaveCount;
  @JsonKey(name: "reconciliation_count")
  ReconciliationCount? reconciliationCount;
  @JsonKey(name: "employees_leave_count")
  List<EmployeesLeaveCount>? employeesLeaveCount;
  @JsonKey(name: "my_visitor_count")
  MyVisitorCount? myVisitorCount;

  factory StaffApprovalCountResponse.fromJson(Map<String, dynamic> json) =>
      _$StaffApprovalCountResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StaffApprovalCountResponseToJson(this);
}

@JsonSerializable()
class IdentityCount {
  IdentityCount({
    this.total,
    this.pending,
    this.approved,
    this.older,
    this.rejected,});

  @JsonKey(name: "total")
  String? total;
  @JsonKey(name: "pending")
  String? pending;
  @JsonKey(name: "approved")
  String? approved;
  @JsonKey(name: "older")
  String? older;
  @JsonKey(name: "rejected")
  String? rejected;

  factory IdentityCount.fromJson(Map<String, dynamic> json) =>
      _$IdentityCountFromJson(json);

  Map<String, dynamic> toJson() => _$IdentityCountToJson(this);
}

@JsonSerializable()
class LeaveCount {
  LeaveCount({
    this.total,
    this.pending,
    this.approved,
    this.rejected,
    this.cancelled,});

  @JsonKey(name: "total")
  String? total;
  @JsonKey(name: "pending")
  String? pending;
  @JsonKey(name: "approved")
  String? approved;
  @JsonKey(name: "rejected")
  String? rejected;
  @JsonKey(name: "cancelled")
  String? cancelled;


  factory LeaveCount.fromJson(Map<String, dynamic> json) =>
      _$LeaveCountFromJson(json);

  Map<String, dynamic> toJson() => _$LeaveCountToJson(this);
}

@JsonSerializable()
class ReconciliationCount {
  ReconciliationCount({
    this.total,
    this.submitted,
    this.verified,
    this.pending,
    this.approved,
    this.rejected,
    this.cancelled,});

@JsonKey(name: "total")
  String? total;
@JsonKey(name: "submitted")
  String? submitted;
@JsonKey(name: "verified")
  String? verified;
@JsonKey(name: "pending")
  String? pending;
@JsonKey(name: "approved")
  String? approved;
@JsonKey(name: "rejected")
  String? rejected;
@JsonKey(name: "cancelled")
  String? cancelled;

  factory ReconciliationCount.fromJson(Map<String, dynamic> json) =>
      _$ReconciliationCountFromJson(json);

  Map<String, dynamic> toJson() => _$ReconciliationCountToJson(this);
}

@JsonSerializable()
class EmployeesLeaveCount {
  EmployeesLeaveCount({
    this.total,
    this.pending,
    this.approved,
    this.rejected,
    this.cancelled,});

  @JsonKey(name: "total")
  String? total;
  @JsonKey(name: "pending")
  String? pending;
  @JsonKey(name: "approved")
  String? approved;
  @JsonKey(name: "rejected")
  String? rejected;
  @JsonKey(name: "cancelled")
  String? cancelled;

  factory EmployeesLeaveCount.fromJson(Map<String, dynamic> json) =>
      _$EmployeesLeaveCountFromJson(json);

  Map<String, dynamic> toJson() => _$EmployeesLeaveCountToJson(this);
}

@JsonSerializable()
class MyVisitorCount {
  MyVisitorCount({
    this.total,
    this.pending,
    this.approved,
    this.cancelled,
    this.rejected,});

 @JsonKey(name: "total")
  String? total;
 @JsonKey(name: "pending")
  String? pending;
 @JsonKey(name: "approved")
  String? approved;
 @JsonKey(name: "cancelled")
  String? cancelled;
 @JsonKey(name: "rejected")
  String? rejected;

  factory MyVisitorCount.fromJson(Map<String, dynamic> json) =>
      _$MyVisitorCountFromJson(json);

  Map<String, dynamic> toJson() => _$MyVisitorCountToJson(this);
}