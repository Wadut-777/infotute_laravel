// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'GradePeriodsListResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

GradePeriodsListResponse _$GradePeriodsListResponseFromJson(
        Map<String, dynamic> json) =>
    GradePeriodsListResponse(
      gradePeriodList: (json['grade_period_list'] as List<dynamic>?)
          ?.map((e) => GradePeriodList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$GradePeriodsListResponseToJson(
        GradePeriodsListResponse instance) =>
    <String, dynamic>{
      'grade_period_list': instance.gradePeriodList,
    };

GradePeriodList _$GradePeriodListFromJson(Map<String, dynamic> json) =>
    GradePeriodList(
      id: json['id'] as String?,
      name: json['name'] as String?,
      weight: json['weight'] as String?,
      coRemarkId: json['co_remark_id'] as String?,
    );

Map<String, dynamic> _$GradePeriodListToJson(GradePeriodList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'weight': instance.weight,
      'co_remark_id': instance.coRemarkId,
    };
