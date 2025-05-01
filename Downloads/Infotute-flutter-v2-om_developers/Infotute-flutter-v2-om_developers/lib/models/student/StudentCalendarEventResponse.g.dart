// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentCalendarEventResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentCalendarEventResponse _$StudentCalendarEventResponseFromJson(
        Map<String, dynamic> json) =>
    StudentCalendarEventResponse(
      calendar: (json['calendar'] as List<dynamic>?)
          ?.map((e) => Calendar.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentCalendarEventResponseToJson(
        StudentCalendarEventResponse instance) =>
    <String, dynamic>{
      'calendar': instance.calendar,
    };

Calendar _$CalendarFromJson(Map<String, dynamic> json) => Calendar(
      date: json['date'] as String?,
      day: json['day'] as String?,
      month: json['month'] as String?,
      year: json['year'] as String?,
      events: (json['events'] as List<dynamic>?)
          ?.map((e) => Events.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$CalendarToJson(Calendar instance) => <String, dynamic>{
      'date': instance.date,
      'day': instance.day,
      'month': instance.month,
      'year': instance.year,
      'events': instance.events,
    };

Events _$EventsFromJson(Map<String, dynamic> json) => Events(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      start_date: json['start_date'] as String?,
      end_date: json['end_date'] as String?,
      start_time: json['start_time'] as String?,
      end_time: json['end_time'] as String?,
      event_color: json['event_color'] as String?,
      organiser: json['organiser'] as String?,
      organiser_type: json['organiser_type'] as String?,
      category: json['category'] as String?,
      min_attendees: json['min_attendees'] as String?,
      max_attendees: json['max_attendees'] as String?,
      event_type: json['event_type'] as String?,
    );

Map<String, dynamic> _$EventsToJson(Events instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'start_date': instance.start_date,
      'end_date': instance.end_date,
      'start_time': instance.start_time,
      'end_time': instance.end_time,
      'event_color': instance.event_color,
      'organiser': instance.organiser,
      'organiser_type': instance.organiser_type,
      'category': instance.category,
      'min_attendees': instance.min_attendees,
      'max_attendees': instance.max_attendees,
      'event_type': instance.event_type,
    };
