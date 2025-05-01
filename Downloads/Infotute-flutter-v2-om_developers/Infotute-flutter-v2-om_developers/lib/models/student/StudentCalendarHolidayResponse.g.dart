// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentCalendarHolidayResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentCalendarHolidayResponse _$StudentCalendarHolidayResponseFromJson(
        Map<String, dynamic> json) =>
    StudentCalendarHolidayResponse(
      calendar: (json['calendar'] as List<dynamic>?)
          ?.map((e) => Calendar.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentCalendarHolidayResponseToJson(
        StudentCalendarHolidayResponse instance) =>
    <String, dynamic>{
      'calendar': instance.calendar,
    };

Calendar _$CalendarFromJson(Map<String, dynamic> json) => Calendar(
      date: json['date'] as String?,
      day: json['day'] as String?,
      month: json['month'] as String?,
      year: json['year'] as String?,
      holidays: (json['holidays'] as List<dynamic>?)
          ?.map((e) => Holidays.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$CalendarToJson(Calendar instance) => <String, dynamic>{
      'date': instance.date,
      'day': instance.day,
      'month': instance.month,
      'year': instance.year,
      'holidays': instance.holidays,
    };

Holidays _$HolidaysFromJson(Map<String, dynamic> json) => Holidays(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
      start_date: json['start_date'] as String?,
      end_date: json['end_date'] as String?,
    );

Map<String, dynamic> _$HolidaysToJson(Holidays instance) => <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
      'start_date': instance.start_date,
      'end_date': instance.end_date,
    };
