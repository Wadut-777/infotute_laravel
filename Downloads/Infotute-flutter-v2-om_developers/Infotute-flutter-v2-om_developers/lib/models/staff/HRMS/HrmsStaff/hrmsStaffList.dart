// To parse this JSON data, do
//
//     final hrmsStaffListResponse = hrmsStaffListResponseFromJson(jsonString);

import 'dart:convert';

HrmsStaffListResponse hrmsStaffListResponseFromJson(String str) =>
    HrmsStaffListResponse.fromJson(json.decode(str));

String hrmsStaffListResponseToJson(HrmsStaffListResponse data) =>
    json.encode(data.toJson());

class HrmsStaffListResponse {
  List<HrmsStaffUserList> userList;

  HrmsStaffListResponse({
    required this.userList,
  });

  factory HrmsStaffListResponse.fromJson(Map<String, dynamic> json) =>
      HrmsStaffListResponse(
        userList: List<HrmsStaffUserList>.from(
            json["user_list"].map((x) => HrmsStaffUserList.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "user_list": List<dynamic>.from(userList.map((x) => x.toJson())),
      };
}

class HrmsStaffUserList {
  String uniqueId;
  String userType;
  String name;
  String image;
  String designation;

  HrmsStaffUserList({
    required this.uniqueId,
    required this.userType,
    required this.name,
    required this.image,
    required this.designation,
  });

  factory HrmsStaffUserList.fromJson(Map<String, dynamic> json) =>
      HrmsStaffUserList(
        uniqueId: json["unique_id"],
        userType: json["user_type"],
        name: json["name"],
        image: json["image"],
        designation: json["designation"],
      );

  Map<String, dynamic> toJson() => {
        "unique_id": uniqueId,
        "user_type": userType,
        "name": name,
        "image": image,
        "designation": designation,
      };
}
