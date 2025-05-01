// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'UploadStaffResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

UploadStaffResponse _$UploadStaffResponseFromJson(Map<String, dynamic> json) =>
    UploadStaffResponse(
      uniqueId: json['unique_id'] as String?,
      userType: json['user_type'] as String?,
      name: json['name'] as String?,
      staffFirstName: json['staff_first_name'] as String?,
      staffMiddleName: json['staff_middle_name'] as String?,
      staffLastName: json['staff_last_name'] as String?,
      photo: json['photo'] as String?,
      phone: json['phone'] as String?,
      email: json['email'] as String?,
      staffDob: json['staff_dob'] as String?,
      staffDesignation: json['staff_designation'] as String?,
      dateOfJoining: json['date_of_joining'] as String?,
      employeeId: json['employee_id'] as String?,
      bloodGroup: json['blood_group'] as String?,
      fatherName: json['father_name'] as String?,
      staffVill: json['staff_vill'] as String?,
      staffPo: json['staff_po'] as String?,
      staffPs: json['staff_ps'] as String?,
      staffDistrict: json['staff_district'] as String?,
      staffState: json['staff_state'] as String?,
      staffPin: json['staff_pin'] as String?,
      completeAddress: json['complete_address'] as String?,
    );

Map<String, dynamic> _$UploadStaffResponseToJson(
        UploadStaffResponse instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'user_type': instance.userType,
      'name': instance.name,
      'staff_first_name': instance.staffFirstName,
      'staff_middle_name': instance.staffMiddleName,
      'staff_last_name': instance.staffLastName,
      'photo': instance.photo,
      'phone': instance.phone,
      'email': instance.email,
      'staff_dob': instance.staffDob,
      'staff_designation': instance.staffDesignation,
      'date_of_joining': instance.dateOfJoining,
      'employee_id': instance.employeeId,
      'blood_group': instance.bloodGroup,
      'father_name': instance.fatherName,
      'staff_vill': instance.staffVill,
      'staff_po': instance.staffPo,
      'staff_ps': instance.staffPs,
      'staff_district': instance.staffDistrict,
      'staff_state': instance.staffState,
      'staff_pin': instance.staffPin,
      'complete_address': instance.completeAddress,
    };
