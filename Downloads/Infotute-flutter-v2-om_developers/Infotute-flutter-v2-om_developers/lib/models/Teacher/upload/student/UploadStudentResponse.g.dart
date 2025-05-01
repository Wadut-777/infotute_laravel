// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'UploadStudentResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

UploadStudentResponse _$UploadStudentResponseFromJson(
        Map<String, dynamic> json) =>
    UploadStudentResponse(
      uniqueId: json['unique_id'] as String?,
      userType: json['user_type'] as String?,
      name: json['name'] as String?,
      studentFirstName: json['student_first_name'] as String?,
      studentMiddleName: json['student_middle_name'] as String?,
      studentLastName: json['student_last_name'] as String?,
      studentClass: json['class'] as String?,
      section: json['section'] as String?,
      sectionList: (json['section_list'] as List<dynamic>?)
          ?.map((e) => SectionList.fromJson(e as Map<String, dynamic>))
          .toList(),
      photo: json['photo'] as String?,
      phone: json['phone'] as String?,
      email: json['email'] as String?,
      fatherName: json['father_name'] as String?,
      motherName: json['mother_name'] as String?,
      parentPhone: json['parent_phone'] as String?,
      parentEmail: json['parent_email'] as String?,
      studentDob: json['student_dob'] as String?,
      studentAdmissionNo: json['student_admission_no'] as String?,
      studentRollNo: json['student_roll_no'] as String?,
      studentVill: json['student_vill'] as String?,
      studentPo: json['student_po'] as String?,
      studentPs: json['student_ps'] as String?,
      studentDistrict: json['student_district'] as String?,
      studentState: json['student_state'] as String?,
      studentPin: json['student_pin'] as String?,
      completeAddress: json['complete_address'] as String?,
    );

Map<String, dynamic> _$UploadStudentResponseToJson(
        UploadStudentResponse instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'user_type': instance.userType,
      'name': instance.name,
      'student_first_name': instance.studentFirstName,
      'student_middle_name': instance.studentMiddleName,
      'student_last_name': instance.studentLastName,
      'class': instance.studentClass,
      'section': instance.section,
      'section_list': instance.sectionList,
      'photo': instance.photo,
      'phone': instance.phone,
      'email': instance.email,
      'father_name': instance.fatherName,
      'mother_name': instance.motherName,
      'parent_phone': instance.parentPhone,
      'parent_email': instance.parentEmail,
      'student_dob': instance.studentDob,
      'student_admission_no': instance.studentAdmissionNo,
      'student_roll_no': instance.studentRollNo,
      'student_vill': instance.studentVill,
      'student_po': instance.studentPo,
      'student_ps': instance.studentPs,
      'student_district': instance.studentDistrict,
      'student_state': instance.studentState,
      'student_pin': instance.studentPin,
      'complete_address': instance.completeAddress,
    };

SectionList _$SectionListFromJson(Map<String, dynamic> json) => SectionList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      code: json['code'] as String?,
    );

Map<String, dynamic> _$SectionListToJson(SectionList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'code': instance.code,
    };
