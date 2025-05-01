// To parse this JSON data, do
//
//     final staffAttendanceFullDetailsResponse = staffAttendanceFullDetailsResponseFromJson(jsonString);

import 'dart:convert';

StaffAttendanceFullDetailsResponse staffAttendanceFullDetailsResponseFromJson(
        String str) =>
    StaffAttendanceFullDetailsResponse.fromJson(json.decode(str));

String staffAttendanceFullDetailsResponseToJson(
        StaffAttendanceFullDetailsResponse data) =>
    json.encode(data.toJson());

class StaffAttendanceFullDetailsResponse {
  List<AttendanceStatus> attendanceStatus;

  StaffAttendanceFullDetailsResponse({
    required this.attendanceStatus,
  });

  factory StaffAttendanceFullDetailsResponse.fromJson(
          Map<String, dynamic> json) =>
      StaffAttendanceFullDetailsResponse(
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
  String statusColor;

  User({
    required this.uniqueId,
    required this.name,
    required this.image,
    required this.statusName,
    required this.statusCode,
    required this.statusColor,
  });

  factory User.fromJson(Map<String, dynamic> json) => User(
        uniqueId: json["unique_id"],
        name: json["name"],
        image: json["image"],
        statusName: json["status_name"],
        statusCode: json["status_code"],
        statusColor: json["status_color"],
      );

  Map<String, dynamic> toJson() => {
        "unique_id": uniqueId,
        "name": name,
        "image": image,
        "status_name": statusName,
        "status_code": statusCode,
        "status_color": statusColor,
      };
}
