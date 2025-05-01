// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentCreateComplainResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentCreateComplainResponse _$StudentCreateComplainResponseFromJson(
        Map<String, dynamic> json) =>
    StudentCreateComplainResponse(
      status: json['status'] as String?,
      message: json['message'] as String?,
      complain: json['complain'] == null
          ? null
          : Complain.fromJson(json['complain'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$StudentCreateComplainResponseToJson(
        StudentCreateComplainResponse instance) =>
    <String, dynamic>{
      'status': instance.status,
      'message': instance.message,
      'complain': instance.complain,
    };

Complain _$ComplainFromJson(Map<String, dynamic> json) => Complain(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      complain_unique_id: json['complain_unique_id'] as String?,
      complain_category: json['complain_category'] as String?,
      status: json['status'] as String?,
      assign: json['assign'] == null
          ? null
          : Assign.fromJson(json['assign'] as Map<String, dynamic>),
      issue_date: json['issue_date'] as String?,
      raised_by: json['raised_by'] == null
          ? null
          : RaisedBy.fromJson(json['raised_by'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$ComplainToJson(Complain instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'complain_unique_id': instance.complain_unique_id,
      'complain_category': instance.complain_category,
      'status': instance.status,
      'assign': instance.assign,
      'issue_date': instance.issue_date,
      'raised_by': instance.raised_by,
    };

Assign _$AssignFromJson(Map<String, dynamic> json) => Assign(
      unique_id: json['unique_id'] as String?,
      name: json['name'] as String?,
      assign_date: json['assign_date'] as String?,
    );

Map<String, dynamic> _$AssignToJson(Assign instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
      'assign_date': instance.assign_date,
    };

RaisedBy _$RaisedByFromJson(Map<String, dynamic> json) => RaisedBy(
      unique_id: json['unique_id'] as String?,
      name: json['name'] as String?,
      user_type: json['user_type'] as String?,
    );

Map<String, dynamic> _$RaisedByToJson(RaisedBy instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
      'user_type': instance.user_type,
    };
