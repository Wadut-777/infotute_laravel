// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentComplainResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentComplainResponse _$StudentComplainResponseFromJson(
        Map<String, dynamic> json) =>
    StudentComplainResponse(
      newComplain: json['new'] as String?,
      resolved: json['resolved'] as String?,
      pending: json['pending'] as String?,
      progress: json['progress'] as String?,
      total: json['total'] as String?,
      all_complain_list: (json['all_complain_list'] as List<dynamic>?)
          ?.map((e) => AllComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      new_complain_list: (json['new_complain_list'] as List<dynamic>?)
          ?.map((e) => NewComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      pending_complain_list: (json['pending_complain_list'] as List<dynamic>?)
          ?.map((e) => PendingComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      progress_complain_list: (json['progress_complain_list'] as List<dynamic>?)
          ?.map((e) => ProgressComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      review_complain_list: (json['review_complain_list'] as List<dynamic>?)
          ?.map((e) => ReviewComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      resolved_complain_list: (json['resolved_complain_list'] as List<dynamic>?)
          ?.map((e) => ResolvedComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      reopen_complain_list: (json['reopen_complain_list'] as List<dynamic>?)
          ?.map((e) => ReopenComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
      closed_complain_list: (json['closed_complain_list'] as List<dynamic>?)
          ?.map((e) => ClosedComplainList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentComplainResponseToJson(
        StudentComplainResponse instance) =>
    <String, dynamic>{
      'new': instance.newComplain,
      'resolved': instance.resolved,
      'pending': instance.pending,
      'progress': instance.progress,
      'total': instance.total,
      'all_complain_list': instance.all_complain_list,
      'new_complain_list': instance.new_complain_list,
      'pending_complain_list': instance.pending_complain_list,
      'progress_complain_list': instance.progress_complain_list,
      'review_complain_list': instance.review_complain_list,
      'resolved_complain_list': instance.resolved_complain_list,
      'reopen_complain_list': instance.reopen_complain_list,
      'closed_complain_list': instance.closed_complain_list,
    };

AllComplainList _$AllComplainListFromJson(Map<String, dynamic> json) =>
    AllComplainList(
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

Map<String, dynamic> _$AllComplainListToJson(AllComplainList instance) =>
    <String, dynamic>{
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

PendingComplainList _$PendingComplainListFromJson(Map<String, dynamic> json) =>
    PendingComplainList(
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

Map<String, dynamic> _$PendingComplainListToJson(
        PendingComplainList instance) =>
    <String, dynamic>{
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

NewComplainList _$NewComplainListFromJson(Map<String, dynamic> json) =>
    NewComplainList(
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

Map<String, dynamic> _$NewComplainListToJson(NewComplainList instance) =>
    <String, dynamic>{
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

ProgressComplainList _$ProgressComplainListFromJson(
        Map<String, dynamic> json) =>
    ProgressComplainList(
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

Map<String, dynamic> _$ProgressComplainListToJson(
        ProgressComplainList instance) =>
    <String, dynamic>{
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

ReviewComplainList _$ReviewComplainListFromJson(Map<String, dynamic> json) =>
    ReviewComplainList(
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

Map<String, dynamic> _$ReviewComplainListToJson(ReviewComplainList instance) =>
    <String, dynamic>{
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

ResolvedComplainList _$ResolvedComplainListFromJson(
        Map<String, dynamic> json) =>
    ResolvedComplainList(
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

Map<String, dynamic> _$ResolvedComplainListToJson(
        ResolvedComplainList instance) =>
    <String, dynamic>{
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

ReopenComplainList _$ReopenComplainListFromJson(Map<String, dynamic> json) =>
    ReopenComplainList(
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

Map<String, dynamic> _$ReopenComplainListToJson(ReopenComplainList instance) =>
    <String, dynamic>{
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

ClosedComplainList _$ClosedComplainListFromJson(Map<String, dynamic> json) =>
    ClosedComplainList(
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

Map<String, dynamic> _$ClosedComplainListToJson(ClosedComplainList instance) =>
    <String, dynamic>{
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
      photo: json['photo'] as String?,
    );

Map<String, dynamic> _$AssignToJson(Assign instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
      'assign_date': instance.assign_date,
      'photo': instance.photo,
    };

RaisedBy _$RaisedByFromJson(Map<String, dynamic> json) => RaisedBy(
      unique_id: json['unique_id'] as String?,
      name: json['name'] as String?,
      user_type: json['user_type'] as String?,
      photo: json['photo'] as String?,
    );

Map<String, dynamic> _$RaisedByToJson(RaisedBy instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
      'user_type': instance.user_type,
      'photo': instance.photo,
    };
