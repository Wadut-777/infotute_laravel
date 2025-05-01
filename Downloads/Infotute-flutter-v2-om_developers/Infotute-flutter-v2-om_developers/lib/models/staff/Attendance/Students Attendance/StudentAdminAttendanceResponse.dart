// To parse this JSON data, do
//
//     final studentAdminAttendanceResponse = studentAdminAttendanceResponseFromJson(jsonString);

import 'dart:convert';

StudentAdminAttendanceResponse studentAdminAttendanceResponseFromJson(
        String str) =>
    StudentAdminAttendanceResponse.fromJson(json.decode(str));

String studentAdminAttendanceResponseToJson(
        StudentAdminAttendanceResponse data) =>
    json.encode(data.toJson());

class StudentAdminAttendanceResponse {
  List<StudentAdminAttendanceStatus> attendanceStatus;

  StudentAdminAttendanceResponse({
    required this.attendanceStatus,
  });

  factory StudentAdminAttendanceResponse.fromJson(Map<String, dynamic> json) =>
      StudentAdminAttendanceResponse(
        attendanceStatus: List<StudentAdminAttendanceStatus>.from(
            json["attendance_status"]
                .map((x) => StudentAdminAttendanceStatus.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "attendance_status":
            List<dynamic>.from(attendanceStatus.map((x) => x.toJson())),
      };
}

class StudentAdminAttendanceStatus {
  String id;
  String name;
  String code;
  String color;
  List<StudentAdminAttendanceUser> users;
  String holiday;

  StudentAdminAttendanceStatus({
    required this.id,
    required this.name,
    required this.code,
    required this.color,
    required this.users,
    required this.holiday,
  });

  factory StudentAdminAttendanceStatus.fromJson(Map<String, dynamic> json) =>
      StudentAdminAttendanceStatus(
        id: json["id"],
        name: json["name"],
        code: json["code"],
        color: json["color"],
        users: List<StudentAdminAttendanceUser>.from(
            json["users"].map((x) => StudentAdminAttendanceUser.fromJson(x))),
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

class StudentAdminAttendanceUser {
  String uniqueId;
  String name;
  String image;
  String statusName;
  String statusCode;
  String statusColor;

  StudentAdminAttendanceUser({
    required this.uniqueId,
    required this.name,
    required this.image,
    required this.statusName,
    required this.statusCode,
    required this.statusColor,
  });

  factory StudentAdminAttendanceUser.fromJson(Map<String, dynamic> json) =>
      StudentAdminAttendanceUser(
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

enum StatusCode { UA }

final statusCodeValues = EnumValues({"UA": StatusCode.UA});

enum StatusColor { D3_D3_D3 }

final statusColorValues = EnumValues({"#D3D3D3": StatusColor.D3_D3_D3});

enum StatusName { UNASSIGNED }

final statusNameValues = EnumValues({"unassigned": StatusName.UNASSIGNED});

class EnumValues<T> {
  Map<String, T> map;
  late Map<T, String> reverseMap;

  EnumValues(this.map);

  Map<T, String> get reverse {
    reverseMap = map.map((k, v) => MapEntry(v, k));
    return reverseMap;
  }
}
