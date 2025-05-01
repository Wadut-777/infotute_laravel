import 'package:json_annotation/json_annotation.dart';
part 'UploadStaffResponse.g.dart';

@JsonSerializable()
class UploadStaffResponse {
  UploadStaffResponse({
      this.uniqueId, 
      this.userType, 
      this.name, 
      this.staffFirstName, 
      this.staffMiddleName, 
      this.staffLastName, 
      this.photo, 
      this.phone, 
      this.email, 
      this.staffDob, 
      this.staffDesignation, 
      this.dateOfJoining, 
      this.employeeId, 
      this.bloodGroup, 
      this.fatherName, 
      this.staffVill, 
      this.staffPo, 
      this.staffPs, 
      this.staffDistrict, 
      this.staffState, 
      this.staffPin, 
      this.completeAddress,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "staff_first_name")
  String? staffFirstName;
  @JsonKey(name: "staff_middle_name")
  String? staffMiddleName;
  @JsonKey(name: "staff_last_name")
  String? staffLastName;
  @JsonKey(name: "photo")
  String? photo;
  @JsonKey(name: "phone")
  String? phone;
  @JsonKey(name: "email")
  String? email;
  @JsonKey(name: "staff_dob")
  String? staffDob;
  @JsonKey(name: "staff_designation")
  String? staffDesignation;
  @JsonKey(name: "date_of_joining")
  String? dateOfJoining;
  @JsonKey(name: "employee_id")
  String? employeeId;
  @JsonKey(name: "blood_group")
  String? bloodGroup;
  @JsonKey(name: "father_name")
  String? fatherName;
  @JsonKey(name: "staff_vill")
  String? staffVill;
  @JsonKey(name: "staff_po")
  String? staffPo;
  @JsonKey(name: "staff_ps")
  String? staffPs;
  @JsonKey(name: "staff_district")
  String? staffDistrict;
  @JsonKey(name: "staff_state")
  String? staffState;
  @JsonKey(name: "staff_pin")
  String? staffPin;
  @JsonKey(name: "complete_address")
  String? completeAddress;

  factory UploadStaffResponse.fromJson(Map<String, dynamic> json) =>
      _$UploadStaffResponseFromJson(json);

  Map<String, dynamic> toJson() => _$UploadStaffResponseToJson(this);

}