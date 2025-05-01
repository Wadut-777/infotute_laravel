// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StaffReconciliationResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StaffReconciliationResponse _$StaffReconciliationResponseFromJson(
        Map<String, dynamic> json) =>
    StaffReconciliationResponse(
      collectorList: (json['collector_list'] as List<dynamic>?)
          ?.map((e) => CollectorList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StaffReconciliationResponseToJson(
        StaffReconciliationResponse instance) =>
    <String, dynamic>{
      'collector_list': instance.collectorList,
    };

CollectorList _$CollectorListFromJson(Map<String, dynamic> json) =>
    CollectorList(
      uniqueId: json['unique_id'] as String?,
      userType: json['user_type'] as String?,
      userName: json['user_name'] as String?,
      userPhone: json['user_phone'] as String?,
      image: json['image'] as String?,
    );

Map<String, dynamic> _$CollectorListToJson(CollectorList instance) =>
    <String, dynamic>{
      'unique_id': instance.uniqueId,
      'user_type': instance.userType,
      'user_name': instance.userName,
      'user_phone': instance.userPhone,
      'image': instance.image,
    };
