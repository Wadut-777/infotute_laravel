// To parse this JSON data, do
//
//     final CashPaymentResponse = CashPaymentResponseFromJson(jsonString);

import 'dart:convert';

CashPaymentResponse CashPaymentResponseFromJson(String str) =>
    CashPaymentResponse.fromJson(json.decode(str));

String CashPaymentResponseToJson(CashPaymentResponse data) =>
    json.encode(data.toJson());

class CashPaymentResponse {
  List<dynamic> financeDetails;

  CashPaymentResponse({
    required this.financeDetails,
  });

  factory CashPaymentResponse.fromJson(Map<String, dynamic> json) =>
      CashPaymentResponse(
        financeDetails:
            List<dynamic>.from(json["finance_details"].map((x) => x)),
      );

  Map<String, dynamic> toJson() => {
        "finance_details": List<dynamic>.from(financeDetails.map((x) => x)),
      };
}
