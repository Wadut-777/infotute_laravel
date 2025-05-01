// To parse this JSON data, do
//
//     final staffScheduleResponse = staffScheduleResponseFromJson(jsonString);

import 'dart:convert';

StaffScheduleResponse staffScheduleResponseFromJson(String str) =>
    StaffScheduleResponse.fromJson(json.decode(str));

String staffScheduleResponseToJson(StaffScheduleResponse data) =>
    json.encode(data.toJson());

class StaffScheduleResponse {
  String classId;
  String sectionId;
  List<Subject> subjects;
  String holiday;

  StaffScheduleResponse({
    required this.classId,
    required this.sectionId,
    required this.subjects,
    required this.holiday,
  });

  factory StaffScheduleResponse.fromJson(Map<String, dynamic> json) =>
      StaffScheduleResponse(
        classId: json["class_id"],
        sectionId: json["section_id"],
        subjects: List<Subject>.from(
            json["subjects"].map((x) => Subject.fromJson(x))),
        holiday: json["holiday"],
      );

  Map<String, dynamic> toJson() => {
        "class_id": classId,
        "section_id": sectionId,
        "subjects": List<dynamic>.from(subjects.map((x) => x.toJson())),
        "holiday": holiday,
      };
}

class Subject {
  String id;
  String name;
  String code;
  String subjectType;
  String description;
  String subjectCategory;
  String subjectImage;
  String roomNumber;
  String period;
  String startTime;
  String endTime;
  String teacherName;
  String teacherImage;

  Subject({
    required this.id,
    required this.name,
    required this.code,
    required this.subjectType,
    required this.description,
    required this.subjectCategory,
    required this.subjectImage,
    required this.roomNumber,
    required this.period,
    required this.startTime,
    required this.endTime,
    required this.teacherName,
    required this.teacherImage,
  });

  factory Subject.fromJson(Map<String, dynamic> json) => Subject(
        id: json["id"],
        name: json["name"],
        code: json["code"],
        subjectType: json["subject_type"],
        description: json["description"],
        subjectCategory: json["subject_category"],
        subjectImage: json["subject_image"],
        roomNumber: json["room_number"],
        period: json["period"],
        startTime: json["start_time"],
        endTime: json["end_time"],
        teacherName: json["teacher_name"],
        teacherImage: json["teacher_image"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "code": code,
        "subject_type": subjectType,
        "description": description,
        "subject_category": subjectCategory,
        "subject_image": subjectImage,
        "room_number": roomNumber,
        "period": period,
        "start_time": startTime,
        "end_time": endTime,
        "teacher_name": teacherName,
        "teacher_image": teacherImage,
      };
}
