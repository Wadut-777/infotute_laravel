// To parse this JSON data, do
//
//     final hrmsTeacherMyTaskScheduleResponse = hrmsTeacherMyTaskScheduleResponseFromJson(jsonString);

import 'dart:convert';

HrmsTeacherMyTaskScheduleResponse hrmsTeacherMyTaskScheduleResponseFromJson(
        String str) =>
    HrmsTeacherMyTaskScheduleResponse.fromJson(json.decode(str));

String hrmsTeacherMyTaskScheduleResponseToJson(
        HrmsTeacherMyTaskScheduleResponse data) =>
    json.encode(data.toJson());

class HrmsTeacherMyTaskScheduleResponse {
  List<TodayClass> todayClasses;
  String holiday;
  List<Notification> notifications;
  List<dynamic> alerts;

  HrmsTeacherMyTaskScheduleResponse({
    required this.todayClasses,
    required this.holiday,
    required this.notifications,
    required this.alerts,
  });

  factory HrmsTeacherMyTaskScheduleResponse.fromJson(
          Map<String, dynamic> json) =>
      HrmsTeacherMyTaskScheduleResponse(
        todayClasses: List<TodayClass>.from(
            json["today_classes"].map((x) => TodayClass.fromJson(x))),
        holiday: json["holiday"],
        notifications: List<Notification>.from(
            json["notifications"].map((x) => Notification.fromJson(x))),
        alerts: List<dynamic>.from(json["alerts"].map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "today_classes":
            List<dynamic>.from(todayClasses.map((x) => x.toJson())),
        "holiday": holiday,
        "notifications":
            List<dynamic>.from(notifications.map((x) => x.toJson())),
        "alerts": List<dynamic>.from(alerts.map((x) => x)),
      };
}

class Notification {
  String id;
  Title title;
  String description;
  Type type;
  DateTime createdAt;
  String readAt;

  Notification({
    required this.id,
    required this.title,
    required this.description,
    required this.type,
    required this.createdAt,
    required this.readAt,
  });

  factory Notification.fromJson(Map<String, dynamic> json) => Notification(
        id: json["id"],
        title: titleValues.map[json["title"]]!,
        description: json["description"],
        type: typeValues.map[json["type"]]!,
        createdAt: DateTime.parse(json["created_at"]),
        readAt: json["read_at"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "title": titleValues.reverse[title],
        "description": description,
        "type": typeValues.reverse[type],
        "created_at": createdAt.toIso8601String(),
        "read_at": readAt,
      };
}

enum Title {
  CHAPTER_DELETED,
  LECTURE_CONTENT_CREATED,
  LECTURE_CONTENT_DELETED,
  LECTURE_CONTENT_UPDATED,
  LECTURE_CREATED,
  LECTURE_DELETED,
  LECTURE_UPDATED,
  VISITOR
}

final titleValues = EnumValues({
  "chapter deleted": Title.CHAPTER_DELETED,
  "lecture content created": Title.LECTURE_CONTENT_CREATED,
  "lecture content deleted": Title.LECTURE_CONTENT_DELETED,
  "lecture content updated": Title.LECTURE_CONTENT_UPDATED,
  "lecture created": Title.LECTURE_CREATED,
  "lecture deleted": Title.LECTURE_DELETED,
  "lecture updated": Title.LECTURE_UPDATED,
  "Visitor": Title.VISITOR
});

enum Type { LMS, VISITOR }

final typeValues = EnumValues({"LMS": Type.LMS, "Visitor": Type.VISITOR});

class TodayClass {
  String id;
  String name;
  String subjectType;
  String periodId;
  String periodName;
  String todayClassClass;
  String section;
  String sectionCode;
  String location;
  String startTime;
  String endTime;
  String introduction;
  String subjectImage;
  String subjectTag;

  TodayClass({
    required this.id,
    required this.name,
    required this.subjectType,
    required this.periodId,
    required this.periodName,
    required this.todayClassClass,
    required this.section,
    required this.sectionCode,
    required this.location,
    required this.startTime,
    required this.endTime,
    required this.introduction,
    required this.subjectImage,
    required this.subjectTag,
  });

  factory TodayClass.fromJson(Map<String, dynamic> json) => TodayClass(
        id: json["id"],
        name: json["name"],
        subjectType: json["subject_type"],
        periodId: json["period_id"],
        periodName: json["period_name"],
        todayClassClass: json["class"],
        section: json["section"],
        sectionCode: json["section_code"],
        location: json["location"],
        startTime: json["start_time"],
        endTime: json["end_time"],
        introduction: json["introduction"],
        subjectImage: json["subject_image"],
        subjectTag: json["subject_tag"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "subject_type": subjectType,
        "period_id": periodId,
        "period_name": periodName,
        "class": todayClassClass,
        "section": section,
        "section_code": sectionCode,
        "location": location,
        "start_time": startTime,
        "end_time": endTime,
        "introduction": introduction,
        "subject_image": subjectImage,
        "subject_tag": subjectTag,
      };
}

class EnumValues<T> {
  Map<String, T> map;
  late Map<T, String> reverseMap;

  EnumValues(this.map);

  Map<T, String> get reverse {
    reverseMap = map.map((k, v) => MapEntry(v, k));
    return reverseMap;
  }
}
