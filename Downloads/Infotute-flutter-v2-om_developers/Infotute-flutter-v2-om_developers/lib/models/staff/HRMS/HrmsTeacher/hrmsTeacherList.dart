// To parse this JSON data, do
//
//     final teacherStaffListResponse = teacherStaffListResponseFromJson(jsonString);

import 'dart:convert';

TeacherStaffListResponse teacherStaffListResponseFromJson(String str) =>
    TeacherStaffListResponse.fromJson(json.decode(str));

String teacherStaffListResponseToJson(TeacherStaffListResponse data) =>
    json.encode(data.toJson());

class TeacherStaffListResponse {
  List<TeacherStafffUserList> userList;

  TeacherStaffListResponse({
    required this.userList,
  });

  factory TeacherStaffListResponse.fromJson(Map<String, dynamic> json) =>
      TeacherStaffListResponse(
        userList: List<TeacherStafffUserList>.from(
            json["user_list"].map((x) => TeacherStafffUserList.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "user_list": List<dynamic>.from(userList.map((x) => x.toJson())),
      };
}

class TeacherStafffUserList {
  String uniqueId;
  UserType userType;
  String name;
  String image;
  String designation;

  TeacherStafffUserList({
    required this.uniqueId,
    required this.userType,
    required this.name,
    required this.image,
    required this.designation,
  });

  factory TeacherStafffUserList.fromJson(Map<String, dynamic> json) =>
      TeacherStafffUserList(
        uniqueId: json["unique_id"],
        userType: userTypeValues.map[json["user_type"]]!,
        name: json["name"],
        image: json["image"],
        designation: json["designation"]!,
      );

  Map<String, dynamic> toJson() => {
        "unique_id": uniqueId,
        "user_type": userTypeValues.reverse[userType],
        "name": name,
        "image": image,
        "designation": designation,
      };
}

enum Designation { ASST_TEACHER, EMPTY, TEACHER, TEACHER1 , HEADMISTRESS}

final designationValues = EnumValues({
  "ASST. TEACHER": Designation.ASST_TEACHER,
  "": Designation.EMPTY,
  "TEACHER": Designation.TEACHER,
  "TEACHER1": Designation.TEACHER1,
  "HEAD MISTRESS H.S.": Designation.HEADMISTRESS
});

enum UserType { TEACHER }

final userTypeValues = EnumValues({"teacher": UserType.TEACHER});

class EnumValues<T> {
  Map<String, T> map;
  late Map<T, String> reverseMap;

  EnumValues(this.map);

  Map<T, String> get reverse {
    reverseMap = map.map((k, v) => MapEntry(v, k));
    return reverseMap;
  }
}
