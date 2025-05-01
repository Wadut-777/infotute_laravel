// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentDashboardResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentDashboardResponse _$StudentDashboardResponseFromJson(
        Map<String, dynamic> json) =>
    StudentDashboardResponse(
      details: json['details'] == null
          ? null
          : Details.fromJson(json['details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$StudentDashboardResponseToJson(
        StudentDashboardResponse instance) =>
    <String, dynamic>{
      'details': instance.details,
    };

Details _$DetailsFromJson(Map<String, dynamic> json) => Details(
      unique_id: json['unique_id'] as String?,
      section_details: json['section_details'] == null
          ? null
          : SectionDetails.fromJson(
              json['section_details'] as Map<String, dynamic>),
      class_details: json['class_details'] == null
          ? null
          : ClassDetails.fromJson(
              json['class_details'] as Map<String, dynamic>),
      detail: json['details'] == null
          ? null
          : Detail.fromJson(json['details'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$DetailsToJson(Details instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'section_details': instance.section_details,
      'class_details': instance.class_details,
      'details': instance.detail,
    };

SectionDetails _$SectionDetailsFromJson(Map<String, dynamic> json) =>
    SectionDetails(
      name: json['name'] as String?,
      code: json['code'] as String?,
    );

Map<String, dynamic> _$SectionDetailsToJson(SectionDetails instance) =>
    <String, dynamic>{
      'name': instance.name,
      'code': instance.code,
    };

ClassDetails _$ClassDetailsFromJson(Map<String, dynamic> json) => ClassDetails(
      name: json['name'] as String?,
      code: json['code'] as String?,
    );

Map<String, dynamic> _$ClassDetailsToJson(ClassDetails instance) =>
    <String, dynamic>{
      'name': instance.name,
      'code': instance.code,
    };

Detail _$DetailFromJson(Map<String, dynamic> json) => Detail(
      student_first_name: json['student_first_name'] as String?,
      student_last_name: json['student_last_name'] as String?,
      student_dob: json['student_dob'] as String?,
      student_email: json['student_email'] as String?,
      student_gender: json['student_gender'] as String?,
      student_phone: json['student_phone'] as String?,
      student_photo: json['student_photo'] as String?,
      student_bloodgroup: json['student_bloodgroup'] as String?,
      religion: json['Religion'] as String?,
      mother_tongue: json['Mother Tongue'] as String?,
      body_marks: json['Body Marks'] as String?,
      nationality: json['Nationality'] as String?,
      AADHAR_no_if_any: json['AADHAR No if any'] as String?,
      cast_if_applicable: json['Cast if applicable'] as String?,
      weight_in_Kg: json['Weight in Kg'] as String?,
      height_in_CM: json['Height in CM'] as String?,
      student_middle_name: json['student_middle_name'] as String?,
      new_field_friday: json['new field friday'] as String?,
      parent_mother_name: json['parent_mother_name'] as String?,
      parent_father_name: json['parent_father_name'] as String?,
      parent_email: json['parent_email'] as String?,
      parent_phone: json['parent_phone'] as String?,
      father_Profession: json['Father Profession'] as String?,
      mother_Profession: json['Mother Profession'] as String?,
      mother_Mobile_No: json['Mother Mobile No'] as String?,
      new_Test_Mobile_No: json['New Test Mobile No'] as String?,
      admission_No: json['Admission No'] as String?,
      roll_No: json['Roll No'] as String?,
      admission_Date: json['Admission Date'] as String?,
      admission_Type: json['Admission Type'] as String?,
      birth_Certificate: json['Birth Certificate'] as String?,
      transfer_Certificate_if_any:
          json['Transfer Certificate if any'] as String?,
      last_School_Name: json['Last School Name'] as String?,
      standard_Attended: json['Standard Attended'] as String?,
      date_of_Leaving: json['Date of Leaving'] as String?,
      percentage_in_Previous_ClassS:
          json['Percentage in Previous Class/S'] as String?,
      school_Address: json['School Address'] as String?,
      full_Name: json['Full Name'] as String?,
      classN: json['Class'] as String?,
      section: json['Section'] as String?,
      contact_Number: json['Contact Number'] as String?,
      complete_Address: json['Complete Address'] as String?,
      student_vill: json['student_vill'] as String?,
      student_po: json['student_po'] as String?,
      student_ps: json['student_ps'] as String?,
      student_district: json['student_district'] as String?,
      student_state: json['student_state'] as String?,
      student_pin: json['student_pin'] as String?,
    );

Map<String, dynamic> _$DetailToJson(Detail instance) => <String, dynamic>{
      'student_first_name': instance.student_first_name,
      'student_last_name': instance.student_last_name,
      'student_dob': instance.student_dob,
      'student_email': instance.student_email,
      'student_gender': instance.student_gender,
      'student_phone': instance.student_phone,
      'student_photo': instance.student_photo,
      'student_bloodgroup': instance.student_bloodgroup,
      'Religion': instance.religion,
      'Mother Tongue': instance.mother_tongue,
      'Body Marks': instance.body_marks,
      'Nationality': instance.nationality,
      'AADHAR No if any': instance.AADHAR_no_if_any,
      'Cast if applicable': instance.cast_if_applicable,
      'Weight in Kg': instance.weight_in_Kg,
      'Height in CM': instance.height_in_CM,
      'student_middle_name': instance.student_middle_name,
      'new field friday': instance.new_field_friday,
      'parent_mother_name': instance.parent_mother_name,
      'parent_father_name': instance.parent_father_name,
      'parent_email': instance.parent_email,
      'parent_phone': instance.parent_phone,
      'Father Profession': instance.father_Profession,
      'Mother Profession': instance.mother_Profession,
      'Mother Mobile No': instance.mother_Mobile_No,
      'New Test Mobile No': instance.new_Test_Mobile_No,
      'Admission No': instance.admission_No,
      'Roll No': instance.roll_No,
      'Admission Date': instance.admission_Date,
      'Admission Type': instance.admission_Type,
      'Birth Certificate': instance.birth_Certificate,
      'Transfer Certificate if any': instance.transfer_Certificate_if_any,
      'Last School Name': instance.last_School_Name,
      'Standard Attended': instance.standard_Attended,
      'Date of Leaving': instance.date_of_Leaving,
      'Percentage in Previous Class/S': instance.percentage_in_Previous_ClassS,
      'School Address': instance.school_Address,
      'Full Name': instance.full_Name,
      'Class': instance.classN,
      'Section': instance.section,
      'Contact Number': instance.contact_Number,
      'Complete Address': instance.complete_Address,
      'student_vill': instance.student_vill,
      'student_po': instance.student_po,
      'student_ps': instance.student_ps,
      'student_district': instance.student_district,
      'student_state': instance.student_state,
      'student_pin': instance.student_pin,
    };
