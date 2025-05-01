// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StaffResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StaffResponse _$StaffResponseFromJson(Map<String, dynamic> json) =>
    StaffResponse(
      staff: json['staff'] == null
          ? null
          : Staff.fromJson(json['staff'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$StaffResponseToJson(StaffResponse instance) =>
    <String, dynamic>{
      'staff': instance.staff,
    };

Staff _$StaffFromJson(Map<String, dynamic> json) => Staff(
      uniqueId: json['unique_id'] as String?,
      pushNotificationCount: json['push_notification_count'] as String?,
      smsMailCount: json['sms_mail_count'] as String?,
      details: json['details'] == null
          ? null
          : Details.fromJson(json['details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$StaffToJson(Staff instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'push_notification_count': instance.pushNotificationCount,
      'sms_mail_count': instance.smsMailCount,
      'details': instance.details,
    };

Details _$DetailsFromJson(Map<String, dynamic> json) => Details(
      staffFirstName: json['staff_first_name'] as String?,
      staffPhoto: json['staff_photo'] as String?,
      staffLastName: json['staff_last_name'] as String?,
      staffPhone: json['staff_phone'] as String?,
      staffEmail: json['staff_email'] as String?,
      staffGender: json['staff_gender'] as String?,
      middleName: json['Middle Name'] as String?,
      staffDob: json['staff_dob'] as String?,
      staffDesignation: json['staff_designation'] as String?,
      dateofJoining: json['Date of Joining'] as String?,
      fatherName: json['Father Name'] as String?,
      motherName: json['Mother Name'] as String?,
      staffBloodgroup: json['staff_bloodgroup'] as String?,
      aADHARNo: json['AADHAR No'] as String?,
      pANNo: json['PAN No'] as String?,
      staffVill: json['staff_vill'] as String?,
      staffPo: json['staff_po'] as String?,
      staffPs: json['staff_ps'] as String?,
      staffDistrict: json['staff_district'] as String?,
      staffState: json['staff_state'] as String?,
      staffPin: json['staff_pin'] as String?,
    );

Map<String, dynamic> _$DetailsToJson(Details instance) => <String, dynamic>{
      'staff_first_name': instance.staffFirstName,
      'staff_photo': instance.staffPhoto,
      'staff_last_name': instance.staffLastName,
      'staff_phone': instance.staffPhone,
      'staff_email': instance.staffEmail,
      'staff_gender': instance.staffGender,
      'Middle Name': instance.middleName,
      'staff_dob': instance.staffDob,
      'staff_designation': instance.staffDesignation,
      'Date of Joining': instance.dateofJoining,
      'Father Name': instance.fatherName,
      'Mother Name': instance.motherName,
      'staff_bloodgroup': instance.staffBloodgroup,
      'AADHAR No': instance.aADHARNo,
      'PAN No': instance.pANNo,
      'staff_vill': instance.staffVill,
      'staff_po': instance.staffPo,
      'staff_ps': instance.staffPs,
      'staff_district': instance.staffDistrict,
      'staff_state': instance.staffState,
      'staff_pin': instance.staffPin,
    };
