// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentVisitRequestResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentVisitRequestResponse _$StudentVisitRequestResponseFromJson(
        Map<String, dynamic> json) =>
    StudentVisitRequestResponse(
      visitors_list: (json['visitors_list'] as List<dynamic>?)
          ?.map((e) => VisitorsList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentVisitRequestResponseToJson(
        StudentVisitRequestResponse instance) =>
    <String, dynamic>{
      'visitors_list': instance.visitors_list,
    };

VisitorsList _$VisitorsListFromJson(Map<String, dynamic> json) => VisitorsList(
      visitor_number: json['visitor_number'] as String?,
      name: json['name'] as String?,
      email: json['email'] as String?,
      phone: json['phone'] as String?,
      image: json['image'] as String?,
      coming_from: json['coming_from'] as String?,
      meet_to: json['meet_to'] == null
          ? null
          : MeetTo.fromJson(json['meet_to'] as Map<String, dynamic>),
      representing: json['representing'] as String?,
      along_with_name: (json['along_with_name'] as List<dynamic>?)
          ?.map((e) => AlongWithName.fromJson(e as Map<String, dynamic>))
          .toList(),
      visit_time: json['visit_time'] as String?,
      check_in: json['check_in'] as String?,
      check_out: json['check_out'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$VisitorsListToJson(VisitorsList instance) =>
    <String, dynamic>{
      'visitor_number': instance.visitor_number,
      'name': instance.name,
      'email': instance.email,
      'phone': instance.phone,
      'image': instance.image,
      'coming_from': instance.coming_from,
      'meet_to': instance.meet_to,
      'representing': instance.representing,
      'along_with_name': instance.along_with_name,
      'visit_time': instance.visit_time,
      'check_in': instance.check_in,
      'check_out': instance.check_out,
      'status': instance.status,
    };

MeetTo _$MeetToFromJson(Map<String, dynamic> json) => MeetTo(
      unique_id: json['unique_id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$MeetToToJson(MeetTo instance) => <String, dynamic>{
      'unique_id': instance.unique_id,
      'name': instance.name,
    };

AlongWithName _$AlongWithNameFromJson(Map<String, dynamic> json) =>
    AlongWithName(
      name: json['along_with_name'] as String?,
    );

Map<String, dynamic> _$AlongWithNameToJson(AlongWithName instance) =>
    <String, dynamic>{
      'along_with_name': instance.name,
    };
