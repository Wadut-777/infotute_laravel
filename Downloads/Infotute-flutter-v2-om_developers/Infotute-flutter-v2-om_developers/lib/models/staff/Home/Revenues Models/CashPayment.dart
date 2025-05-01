// To parse this JSON data, do
//
//     final cashPaymentResponse = cashPaymentResponseFromJson(jsonString);

import 'dart:convert';

CashPaymentResponse cashPaymentResponseFromJson(String str) =>
    CashPaymentResponse.fromJson(json.decode(str));

String cashPaymentResponseToJson(CashPaymentResponse data) =>
    json.encode(data.toJson());

class CashPaymentResponse {
  List<FinanceDetail> financeDetails;

  CashPaymentResponse({
    required this.financeDetails,
  });

  factory CashPaymentResponse.fromJson(Map<String, dynamic> json) =>
      CashPaymentResponse(
        financeDetails: List<FinanceDetail>.from(
            json["finance_details"].map((x) => FinanceDetail.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "finance_details":
            List<dynamic>.from(financeDetails.map((x) => x.toJson())),
      };
}

class FinanceDetail {
  String uniqueId;
  String userType;
  String userName;
  String image;
  String invoiceId;
  String transactionId;
  String paymentMethod;
  String paidAmount;

  FinanceDetail({
    required this.uniqueId,
    required this.userType,
    required this.userName,
    required this.image,
    required this.invoiceId,
    required this.transactionId,
    required this.paymentMethod,
    required this.paidAmount,
  });

  factory FinanceDetail.fromJson(Map<String, dynamic> json) => FinanceDetail(
        uniqueId: json["unique_id"],
        userType: json["user_type"],
        userName: json["user_name"],
        image: json["image"],
        invoiceId: json["invoice_id"],
        transactionId: json["transaction_id"],
        paymentMethod: json["payment_method"],
        paidAmount: json["paid_amount"],
      );

  Map<String, dynamic> toJson() => {
        "unique_id": uniqueId,
        "user_type": userType,
        "user_name": userName,
        "image": image,
        "invoice_id": invoiceId,
        "transaction_id": transactionId,
        "payment_method": paymentMethod,
        "paid_amount": paidAmount,
      };
}
