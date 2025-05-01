// To parse this JSON data, do
//
//     final studentsAttendanceFullDetailsResponse = studentsAttendanceFullDetailsResponseFromJson(jsonString);

import 'dart:convert';

StudentsAttendanceFullDetailsResponse
    studentsAttendanceFullDetailsResponseFromJson(String str) =>
        StudentsAttendanceFullDetailsResponse.fromJson(json.decode(str));

String studentsAttendanceFullDetailsResponseToJson(
        StudentsAttendanceFullDetailsResponse data) =>
    json.encode(data.toJson());

class StudentsAttendanceFullDetailsResponse {
  List<Class> classes;

  StudentsAttendanceFullDetailsResponse({
    required this.classes,
  });

  factory StudentsAttendanceFullDetailsResponse.fromJson(
          Map<String, dynamic> json) =>
      StudentsAttendanceFullDetailsResponse(
        classes:
            List<Class>.from(json["classes"].map((x) => Class.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "classes": List<dynamic>.from(classes.map((x) => x.toJson())),
      };
}

class Class {
  String classId;
  String className;
  List<Section> sections;

  Class({
    required this.classId,
    required this.className,
    required this.sections,
  });

  factory Class.fromJson(Map<String, dynamic> json) => Class(
        classId: json["class_id"],
        className: json["class_name"],
        sections: List<Section>.from(
            json["sections"].map((x) => Section.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "class_id": classId,
        "class_name": className,
        "sections": List<dynamic>.from(sections.map((x) => x.toJson())),
      };
}

class Section {
  String id;
  String name;
  String code;
  String present;
  String absent;
  String other;

  Section({
    required this.id,
    required this.name,
    required this.code,
    required this.present,
    required this.absent,
    required this.other,
  });

  factory Section.fromJson(Map<String, dynamic> json) => Section(
        id: json["id"],
        name: json["name"],
        code: json["code"],
        present: json["present"],
        absent: json["absent"],
        other: json["other"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "code": code,
        "present": present,
        "absent": absent,
        "other": other,
      };
}
