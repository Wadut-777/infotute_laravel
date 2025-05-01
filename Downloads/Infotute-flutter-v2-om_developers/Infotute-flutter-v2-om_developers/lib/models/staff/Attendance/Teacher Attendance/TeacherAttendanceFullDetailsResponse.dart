// To parse this JSON data, do
//
//     final teacherAttendanceFullDetailsResponse = teacherAttendanceFullDetailsResponseFromJson(jsonString);

import 'dart:convert';

TeacherAttendanceFullDetailsResponse
    teacherAttendanceFullDetailsResponseFromJson(String str) =>
        TeacherAttendanceFullDetailsResponse.fromJson(json.decode(str));

String teacherAttendanceFullDetailsResponseToJson(
        TeacherAttendanceFullDetailsResponse data) =>
    json.encode(data.toJson());

class TeacherAttendanceFullDetailsResponse {
  List<AttendanceStatus> attendanceStatus;

  TeacherAttendanceFullDetailsResponse({
    required this.attendanceStatus,
  });

  factory TeacherAttendanceFullDetailsResponse.fromJson(
          Map<String, dynamic> json) =>
      TeacherAttendanceFullDetailsResponse(
        attendanceStatus: List<AttendanceStatus>.from(
            json["attendance_status"].map((x) => AttendanceStatus.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "attendance_status":
            List<dynamic>.from(attendanceStatus.map((x) => x.toJson())),
      };
}

class AttendanceStatus {
  String id;
  String name;
  String code;
  String color;
  List<User> users;
  String holiday;

  AttendanceStatus({
    required this.id,
    required this.name,
    required this.code,
    required this.color,
    required this.users,
    required this.holiday,
  });

  factory AttendanceStatus.fromJson(Map<String, dynamic> json) =>
      AttendanceStatus(
        id: json["id"],
        name: json["name"],
        code: json["code"],
        color: json["color"],
        users: List<User>.from(json["users"].map((x) => User.fromJson(x))),
        holiday: json["holiday"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "name": name,
        "code": code,
        "color": color,
        "users": List<dynamic>.from(users.map((x) => x.toJson())),
        "holiday": holiday,
      };
}

class User {
  String uniqueId;
  String name;
  String image;
  String statusName;
  String statusCode;
  String? description;
  String? location;
  DateTime? inTime;
  dynamic outTime;
  String statusColor;

  User({
    required this.uniqueId,
    required this.name,
    required this.image,
    required this.statusName,
    required this.statusCode,
    this.description,
    this.location,
    this.inTime,
    this.outTime,
    required this.statusColor,
  });

  factory User.fromJson(Map<String, dynamic> json) => User(
        uniqueId: json["unique_id"],
        name: json["name"],
        image: json["image"],
        statusName: json["status_name"],
        statusCode: json["status_code"],
        description: json["description"],
        location: json["location"],
        inTime:
            json["in_time"] == null ? null : DateTime.parse(json["in_time"]),
        outTime: json["out_time"],
        statusColor: json["status_color"],
      );

  Map<String, dynamic> toJson() => {
        "unique_id": uniqueId,
        "name": name,
        "image": image,
        "status_name": statusName,
        "status_code": statusCode,
        "description": description,
        "location": location,
        "in_time": inTime?.toIso8601String(),
        "out_time": outTime,
        "status_color": statusColor,
      };
}

enum StatusCode { P, R, UA }

final statusCodeValues =
    EnumValues({"P": StatusCode.P, "R": StatusCode.R, "UA": StatusCode.UA});

enum StatusColor { D3_D3_D3, FF0000, THE_00_FF00 }

final statusColorValues = EnumValues({
  "#D3D3D3": StatusColor.D3_D3_D3,
  "#ff0000": StatusColor.FF0000,
  "#00ff00": StatusColor.THE_00_FF00
});

enum StatusName { PRESENT, REGULARIZATION, UNASSIGNED }

final statusNameValues = EnumValues({
  "Present": StatusName.PRESENT,
  "Regularization": StatusName.REGULARIZATION,
  "unassigned": StatusName.UNASSIGNED
});

class EnumValues<T> {
  Map<String, T> map;
  late Map<T, String> reverseMap;

  EnumValues(this.map);

  Map<T, String> get reverse {
    reverseMap = map.map((k, v) => MapEntry(v, k));
    return reverseMap;
  }
}
