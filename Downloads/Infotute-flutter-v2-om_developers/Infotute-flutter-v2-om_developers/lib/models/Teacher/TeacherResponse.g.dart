// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherResponse _$TeacherResponseFromJson(Map<String, dynamic> json) =>
    TeacherResponse(
      passwordChange: json['password_change'] as String?,
      teacher: json['Teacher'] == null
          ? null
          : Teacher.fromJson(json['Teacher'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$TeacherResponseToJson(TeacherResponse instance) =>
    <String, dynamic>{
      'Teacher': instance.teacher,
      'password_change': instance.passwordChange,
    };

Teacher _$TeacherFromJson(Map<String, dynamic> json) => Teacher(
      unique_id: json['unique_id'] as String?,
      classTeacherStatus: json['class_teacher_status'] as String?,
      pushNotificationCount: json['push_notification_count'] as String?,
      smsMailCount: json['sms_mail_count'] as String?,
      details: json['details'] == null
          ? null
          : Details.fromJson(json['details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$TeacherToJson(Teacher instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'class_teacher_status': instance.classTeacherStatus,
      'push_notification_count': instance.pushNotificationCount,
      'sms_mail_count': instance.smsMailCount,
      'details': instance.details,
    };

Details _$DetailsFromJson(Map<String, dynamic> json) => Details(
      teacherFirstName: json['teacher_first_name'] as String?,
      teacherLastName: json['teacher_last_name'] as String?,
      teacherEmail: json['teacher_email'] as String?,
      teacherGender: json['teacher_gender'] as String?,
      teacherPhone: json['teacher_phone'] as String?,
      teacherPhoto: json['teacher_photo'] as String?,
      middleName: json['Middle Name'] as String?,
      teacherBloodgroup: json['teacher_bloodgroup'] as String?,
      dateOfJoining: json['Date of Joining'] as String?,
      fatherName: json['Father Name'] as String?,
      teacherDob: json['teacher_dob'] as String?,
      motherName: json['Mother Name'] as String?,
      identificationMarkIfAny: json['Identification Mark if Any'] as String?,
      aADHARNo: json['AADHAR No'] as String?,
      pANNo: json['PAN No'] as String?,
      teacherDesignation: json['teacher_designation'] as String?,
      teacherVill: json['teacher_vill'] as String?,
      teacherPo: json['teacher_po'] as String?,
      teacherPs: json['teacher_ps'] as String?,
      teacherDistrict: json['teacher_district'] as String?,
      teacherState: json['teacher_state'] as String?,
      teacherPin: json['teacher_pin'] as String?,
    );

Map<String, dynamic> _$DetailsToJson(Details instance) => <String, dynamic>{
      'teacher_first_name': instance.teacherFirstName,
      'teacher_last_name': instance.teacherLastName,
      'teacher_email': instance.teacherEmail,
      'teacher_gender': instance.teacherGender,
      'teacher_phone': instance.teacherPhone,
      'teacher_photo': instance.teacherPhoto,
      'Middle Name': instance.middleName,
      'teacher_bloodgroup': instance.teacherBloodgroup,
      'Date of Joining': instance.dateOfJoining,
      'Father Name': instance.fatherName,
      'teacher_dob': instance.teacherDob,
      'Mother Name': instance.motherName,
      'Identification Mark if Any': instance.identificationMarkIfAny,
      'AADHAR No': instance.aADHARNo,
      'PAN No': instance.pANNo,
      'teacher_designation': instance.teacherDesignation,
      'teacher_vill': instance.teacherVill,
      'teacher_po': instance.teacherPo,
      'teacher_ps': instance.teacherPs,
      'teacher_district': instance.teacherDistrict,
      'teacher_state': instance.teacherState,
      'teacher_pin': instance.teacherPin,
    };
