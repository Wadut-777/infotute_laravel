// To parse this JSON data, do
//
//     final getReconciliationDetailsResponse = getReconciliationDetailsResponseFromJson(jsonString);

import 'dart:convert';

GetReconciliationDetailsResponse getReconciliationDetailsResponseFromJson(
        String str) =>
    GetReconciliationDetailsResponse.fromJson(json.decode(str));

String getReconciliationDetailsResponseToJson(
        GetReconciliationDetailsResponse data) =>
    json.encode(data.toJson());

class GetReconciliationDetailsResponse {
  List<ReconciliationList> reconciliationList;

  GetReconciliationDetailsResponse({
    required this.reconciliationList,
  });

  factory GetReconciliationDetailsResponse.fromJson(
          Map<String, dynamic> json) =>
      GetReconciliationDetailsResponse(
        reconciliationList: List<ReconciliationList>.from(
            json["reconciliation_list"]
                .map((x) => ReconciliationList.fromJson(x))),
      );

  Map<String, dynamic> toJson() => {
        "reconciliation_list":
            List<dynamic>.from(reconciliationList.map((x) => x.toJson())),
      };
}

class ReconciliationList {
  String id;
  DateTime date;
  DateTime submittedDate;
  String cacheAmount;
  String cashAmountCollected;
  String status;
  VerifiedBy verifiedBy;
  String verifiedAt;

  ReconciliationList({
    required this.id,
    required this.date,
    required this.submittedDate,
    required this.cacheAmount,
    required this.cashAmountCollected,
    required this.status,
    required this.verifiedBy,
    required this.verifiedAt,
  });

  factory ReconciliationList.fromJson(Map<String, dynamic> json) =>
      ReconciliationList(
        id: json["id"],
        date: DateTime.parse(json["date"]),
        submittedDate: DateTime.parse(json["submitted_date"]),
        cacheAmount: json["cache_amount"],
        cashAmountCollected: json["cash_amount_collected"],
        status: json["status"],
        verifiedBy: VerifiedBy.fromJson(json["verified_by"]),
        verifiedAt: json["verified_at"],
      );

  Map<String, dynamic> toJson() => {
        "id": id,
        "date":
            "${date.year.toString().padLeft(4, '0')}-${date.month.toString().padLeft(2, '0')}-${date.day.toString().padLeft(2, '0')}",
        "submitted_date": submittedDate.toIso8601String(),
        "cache_amount": cacheAmount,
        "cash_amount_collected": cashAmountCollected,
        "status": status,
        "verified_by": verifiedBy.toJson(),
        "verified_at": verifiedAt.toString(),
      };
}

class VerifiedBy {
  String name;
  String uniqueId;
  String userType;

  VerifiedBy({
    required this.name,
    required this.uniqueId,
    required this.userType,
  });

  factory VerifiedBy.fromJson(Map<String, dynamic> json) => VerifiedBy(
        name: json["name"],
        uniqueId: json["unique_id"],
        userType: json["user_type"],
      );

  Map<String, dynamic> toJson() => {
        "name": name,
        "unique_id": uniqueId,
        "user_type": userType,
      };
}
