// To parse this JSON data, do
//
//     final regularizationResponse = regularizationResponseFromJson(jsonString);

import 'dart:convert';

RegularizationResponse regularizationResponseFromJson(String str) =>
    RegularizationResponse.fromJson(json.decode(str));

String regularizationResponseToJson(RegularizationResponse data) =>
    json.encode(data.toJson());

class RegularizationResponse {
  List<dynamic> regularization;

  RegularizationResponse({
    required this.regularization,
  });

  factory RegularizationResponse.fromJson(Map<String, dynamic> json) =>
      RegularizationResponse(
        regularization:
            List<dynamic>.from(json["regularization"].map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "regularization": List<dynamic>.from(regularization.map((x) => x)),
      };
}
