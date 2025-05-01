import 'package:json_annotation/json_annotation.dart';
part 'StudentCalendarHolidayResponse.g.dart';


@JsonSerializable()
class StudentCalendarHolidayResponse {
  StudentCalendarHolidayResponse({
      this.calendar,});

@JsonKey(name: "calendar")
  List<Calendar>? calendar;

  factory StudentCalendarHolidayResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentCalendarHolidayResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentCalendarHolidayResponseToJson(this);

}


@JsonSerializable()
class Calendar {
  Calendar({
    this.date,
    this.day,
    this.month,
    this.year,
    this.holidays,});

@JsonKey(name: "date")
  String? date;
@JsonKey(name: "day")
  String? day;
@JsonKey(name: "month")
  String? month;
@JsonKey(name: "year")
  String? year;
@JsonKey(name: "holidays")
  List<Holidays>? holidays;

  factory Calendar.fromJson(Map<String, dynamic> json) =>
      _$CalendarFromJson(json);

  Map<String, dynamic> toJson() => _$CalendarToJson(this);
}

@JsonSerializable()
class Holidays {
  Holidays({
    this.id,
    this.title,
    this.description,
    this.start_date,
    this.end_date,});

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

  factory Holidays.fromJson(Map<String, dynamic> json) =>
      _$HolidaysFromJson(json);

  Map<String, dynamic> toJson() => _$HolidaysToJson(this);

}