// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'TeacherVisitorResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeacherVisitorResponse _$TeacherVisitorResponseFromJson(
        Map<String, dynamic> json) =>
    TeacherVisitorResponse(
      visitorsList: (json['visitors_list'] as List<dynamic>?)
          ?.map((e) => VisitorsList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$TeacherVisitorResponseToJson(
        TeacherVisitorResponse instance) =>
    <String, dynamic>{
      'visitors_list': instance.visitorsList,
    };

VisitorsList _$VisitorsListFromJson(Map<String, dynamic> json) => VisitorsList(
      visitorNumber: json['visitor_number'] as String?,
      name: json['name'] as String?,
      email: json['email'] as String?,
      phone: json['phone'] as String?,
      image: json['image'] as String?,
      comingFrom: json['coming_from'] as String?,
      meetTo: json['meet_to'] == null
          ? null
          : MeetTo.fromJson(json['meet_to'] as Map<String, dynamic>),
      representing: json['representing'] as String?,
      alongWithName: (json['along_with_name'] as List<dynamic>?)
          ?.map((e) => AlongWithName.fromJson(e as Map<String, dynamic>))
          .toList(),
      visitTime: json['visit_time'] as String?,
      checkIn: json['check_in'] as String?,
      checkOut: json['check_out'] as String?,
      status: json['status'] as String?,
    );

Map<String, dynamic> _$VisitorsListToJson(VisitorsList instance) =>
    <String, dynamic>{
      'visitor_number': instance.visitorNumber,
      'name': instance.name,
      'email': instance.email,
      'phone': instance.phone,
      'image': instance.image,
      'coming_from': instance.comingFrom,
      'meet_to': instance.meetTo,
      'representing': instance.representing,
      'along_with_name': instance.alongWithName,
      'visit_time': instance.visitTime,
      'check_in': instance.checkIn,
      'check_out': instance.checkOut,
      'status': instance.status,
    };

MeetTo _$MeetToFromJson(Map<String, dynamic> json) => MeetTo(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$MeetToToJson(MeetTo instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
    };

AlongWithName _$AlongWithNameFromJson(Map<String, dynamic> json) =>
    AlongWithName(
      name: json['name'] as String?,
    );

Map<String, dynamic> _$AlongWithNameToJson(AlongWithName instance) =>
    <String, dynamic>{
      'name': instance.name,
    };
