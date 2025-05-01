import 'package:json_annotation/json_annotation.dart';

part 'StudentCalendarEventResponse.g.dart';


@JsonSerializable()
class StudentCalendarEventResponse {
  StudentCalendarEventResponse({
      this.calendar,});

  @JsonKey(name: "calendar")
  List<Calendar>? calendar;

  factory StudentCalendarEventResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentCalendarEventResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentCalendarEventResponseToJson(this);
}

@JsonSerializable()
class Calendar {
  Calendar({
    this.date,
    this.day,
    this.month,
    this.year,
    this.events,});

  @JsonKey(name: "date")
  String? date;
  @JsonKey(name: "day")
  String? day;
  @JsonKey(name: "month")
  String? month;
  @JsonKey(name: "year")
  String? year;
  @JsonKey(name: "events")
  List<Events>? events;

  factory Calendar.fromJson(Map<String, dynamic> json) =>
      _$CalendarFromJson(json);

  Map<String, dynamic> toJson() => _$CalendarToJson(this);
}

@JsonSerializable()
class Events {
  Events({
    this.id,
    this.title,
    this.description,
    this.start_date,
    this.end_date,
    this.start_time,
    this.end_time,
    this.event_color,
    this.organiser,
    this.organiser_type,
    this.category,
    this.min_attendees,
    this.max_attendees,
    this.event_type,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "start_date")
  String? start_date;
  @JsonKey(name: "end_date")
  String? end_date;
  @JsonKey(name: "start_time")
  String? start_time;
  @JsonKey(name: "end_time")
  String? end_time;
  @JsonKey(name: "event_color")
  String? event_color;
  @JsonKey(name: "organiser")
  String? organiser;
  @JsonKey(name: "organiser_type")
  String? organiser_type;
  @JsonKey(name: "category")
  String? category;
  @JsonKey(name: "min_attendees")
  String? min_attendees;
  @JsonKey(name: "max_attendees")
  String? max_attendees;
  @JsonKey(name: "event_type")
  String? event_type;

  factory Events.fromJson(Map<String, dynamic> json) =>
      _$EventsFromJson(json);

  Map<String, dynamic> toJson() => _$EventsToJson(this);


}