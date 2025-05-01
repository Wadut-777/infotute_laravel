
import 'package:json_annotation/json_annotation.dart';
part 'StudentCalendarNoticeResponse.g.dart';


@JsonSerializable()
class StudentCalendarNoticeResponse {
  StudentCalendarNoticeResponse({
      this.calendar,});

 @JsonKey(name: "calendar")
  List<Calendar>? calendar;


  factory StudentCalendarNoticeResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentCalendarNoticeResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentCalendarNoticeResponseToJson(this);

}


@JsonSerializable()
class Calendar {
  Calendar({
    this.date,
    this.day,
    this.month,
    this.year,
    this.notices,});

@JsonKey(name: "date")
  String? date;
@JsonKey(name: "day")
  String? day;
@JsonKey(name: "month")
  String? month;
@JsonKey(name: "year")
  String? year;
@JsonKey(name: "notices")
  List<Notices>? notices;

  factory Calendar.fromJson(Map<String, dynamic> json) =>
      _$CalendarFromJson(json);

  Map<String, dynamic> toJson() => _$CalendarToJson(this);
}

@JsonSerializable()
class Notices {
  Notices({
    this.id,
    this.title,
    this.description,
    this.attachment,
    this.publish_type,
    this.published_to,
    this.start_date,
    this.end_date,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "title")
  String? title;
 @JsonKey(name: "description")
  String? description;
 @JsonKey(name: "attachment")
  String? attachment;
 @JsonKey(name: "publish_type")
  List<dynamic>? publish_type;
 @JsonKey(name: "published_to")
  List<String>? published_to;
 @JsonKey(name: "start_date")
  String? start_date;
 @JsonKey(name: "end_date")
  String? end_date;

  factory Notices.fromJson(Map<String, dynamic> json) =>
      _$NoticesFromJson(json);

  Map<String, dynamic> toJson() => _$NoticesToJson(this);


}