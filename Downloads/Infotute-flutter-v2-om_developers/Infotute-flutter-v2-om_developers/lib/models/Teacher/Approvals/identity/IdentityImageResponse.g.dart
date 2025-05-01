// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'IdentityImageResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

IdentityImageResponse _$IdentityImageResponseFromJson(
        Map<String, dynamic> json) =>
    IdentityImageResponse(
      faceRecognitionDataDetails: (json['face_recognition_data_details']
              as List<dynamic>?)
          ?.map((e) =>
              FaceRecognitionDataDetails.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$IdentityImageResponseToJson(
        IdentityImageResponse instance) =>
    <String, dynamic>{
      'face_recognition_data_details': instance.faceRecognitionDataDetails,
    };

FaceRecognitionDataDetails _$FaceRecognitionDataDetailsFromJson(
        Map<String, dynamic> json) =>
    FaceRecognitionDataDetails(
      id: json['id'] as String?,
      userName: json['user_name'] as String?,
      userUniqueId: json['user_unique_id'] as String?,
      userImage: json['user_image'] as String?,
      uploadedAt: json['uploaded_at'] as String?,
      approvedAt: json['approved_at'] as String?,
      approvedBy: json['approved_by'] == null
          ? null
          : ApprovedBy.fromJson(json['approved_by'] as Map<String, dynamic>),
      designation: json['designation'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$FaceRecognitionDataDetailsToJson(
        FaceRecognitionDataDetails instance) =>
    <String, dynamic>{
      'id': instance.id,
      'user_name': instance.userName,
      'user_unique_id': instance.userUniqueId,
      'user_image': instance.userImage,
      'uploaded_at': instance.uploadedAt,
      'approved_at': instance.approvedAt,
      'approved_by': instance.approvedBy,
      'designation': instance.designation,
      'status': instance.status,
    };

ApprovedBy _$ApprovedByFromJson(Map<String, dynamic> json) => ApprovedBy(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      userType: json['user_type'] as String?,
      photo: json['photo'] as String?,
      designation: json['designation'] as String?,
    );

Map<String, dynamic> _$ApprovedByToJson(ApprovedBy instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'user_type': instance.userType,
      'photo': instance.photo,
      'designation': instance.designation,
    };
