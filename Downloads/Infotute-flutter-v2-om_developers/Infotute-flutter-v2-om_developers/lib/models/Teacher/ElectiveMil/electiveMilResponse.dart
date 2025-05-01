// To parse this JSON data, do
//
//     final electiveMilModel = electiveMilModelFromJson(jsonString);

import 'dart:convert';

ElectiveMilModel electiveMilModelFromJson(String str) =>
    ElectiveMilModel.fromJson(json.decode(str));

String electiveMilModelToJson(ElectiveMilModel data) =>
    json.encode(data.toJson());

class ElectiveMilModel {
  List<dynamic> studentList;

  ElectiveMilModel({
    required this.studentList,
  });

  factory ElectiveMilModel.fromJson(Map<String, dynamic> json) =>
      ElectiveMilModel(
        studentList: List<dynamic>.from(json["student_list"].map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "student_list": List<dynamic>.from(studentList.map((x) => x)),
      };
}
