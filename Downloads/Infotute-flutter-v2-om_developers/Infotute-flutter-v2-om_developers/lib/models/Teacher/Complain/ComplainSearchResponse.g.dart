// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'ComplainSearchResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ComplainSearchResponse _$ComplainSearchResponseFromJson(
        Map<String, dynamic> json) =>
    ComplainSearchResponse(
      allComplainList: (json['all_complain_list'] as List<dynamic>?)
          ?.map((e) => AllComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$ComplainSearchResponseToJson(
        ComplainSearchResponse instance) =>
    <String, dynamic>{
      'all_complain_list': instance.allComplainList,
    };

AllComplainList _$AllComplainListFromJson(Map<String, dynamic> json) =>
    AllComplainList(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      complainUniqueId: json['complain_unique_id'] as String?,
      complainCategory: json['complain_category'] as String?,
      status: json['status'] as String?,
      assign: json['assign'] == null
          ? null
          : Assign.fromJson(json['assign'] as Map<String, dynamic>),
      issueDate: json['issue_date'] as String?,
      raisedBy: json['raised_by'] == null
          ? null
          : RaisedBy.fromJson(json['raised_by'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$AllComplainListToJson(AllComplainList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'complain_unique_id': instance.complainUniqueId,
      'complain_category': instance.complainCategory,
      'status': instance.status,
      'assign': instance.assign,
      'issue_date': instance.issueDate,
      'raised_by': instance.raisedBy,
    };

Assign _$AssignFromJson(Map<String, dynamic> json) => Assign(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      assignDate: json['assign_date'] as String?,
      photo: json['photo'] as String?,
    );

Map<String, dynamic> _$AssignToJson(Assign instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'assign_date': instance.assignDate,
      'photo': instance.photo,
    };

RaisedBy _$RaisedByFromJson(Map<String, dynamic> json) => RaisedBy(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      userType: json['user_type'] as String?,
      photo: json['photo'] as String?,
    );

Map<String, dynamic> _$RaisedByToJson(RaisedBy instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'user_type': instance.userType,
      'photo': instance.photo,
    };
