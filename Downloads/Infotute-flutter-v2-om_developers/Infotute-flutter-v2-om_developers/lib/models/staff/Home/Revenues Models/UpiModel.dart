// To parse this JSON data, do
//
//     final upiPaymentRepsponse = upiPaymentRepsponseFromJson(jsonString);

import 'dart:convert';

UpiPaymentRepsponse upiPaymentRepsponseFromJson(String str) =>
    UpiPaymentRepsponse.fromJson(json.decode(str));

String upiPaymentRepsponseToJson(UpiPaymentRepsponse data) =>
    json.encode(data.toJson());

class UpiPaymentRepsponse {
  List<dynamic> financeDetails;

  UpiPaymentRepsponse({
    required this.financeDetails,
  });

  factory UpiPaymentRepsponse.fromJson(Map<String, dynamic> json) =>
      UpiPaymentRepsponse(
        financeDetails:
            List<dynamic>.from(json["finance_details"].map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "finance_details": List<dynamic>.from(financeDetails.map((x) => x)),
      };
}
