// To parse this JSON data, do
//
//     final staffCafeteria = staffCafeteriaFromJson(jsonString);

import 'dart:convert';

StaffCafeteria staffCafeteriaFromJson(String str) =>
    StaffCafeteria.fromJson(json.decode(str));

String staffCafeteriaToJson(StaffCafeteria data) => json.encode(data.toJson());

class StaffCafeteria {
  List<CafeteriaList> cafeteriaList;

  StaffCafeteria({
    required this.cafeteriaList,
  });

  factory StaffCafeteria.fromJson(Map<String, dynamic> json) => StaffCafeteria(
        cafeteriaList: List<CafeteriaList>.from(
            json["cafeteria_list"].map((x) => CafeteriaList.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "cafeteria_list":
            List<dynamic>.from(cafeteriaList.map((x) => x.toJson())),
      };
}

class CafeteriaList {
  String id;
  String cafeName;
  String phone;

  CafeteriaList({
    required this.id,
    required this.cafeName,
    required this.phone,
  });

  factory CafeteriaList.fromJson(Map<String, dynamic> json) => CafeteriaList(
        id: json["id"],
        cafeName: json["cafe_name"],
        phone: json["phone"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "cafe_name": cafeName,
        "phone": phone,
      };
}
