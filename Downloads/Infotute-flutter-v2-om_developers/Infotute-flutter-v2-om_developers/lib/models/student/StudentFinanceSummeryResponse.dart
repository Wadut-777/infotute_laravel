import 'package:json_annotation/json_annotation.dart';
part 'StudentFinanceSummeryResponse.g.dart';

@JsonSerializable()
class   StudentFinanceSummeryResponse {
  StudentFinanceSummeryResponse({
      this.totalFee, 
      this.allocatedConcession,
      this.payableFee, 
      this.paidTillDate, 
      this.feeDueAnnual, 
      this.feeDueAsOnDate, 
      this.fineDue, 
      this.finePaid, 
      this.previousSessionsDue, 
      this.category,});

 @JsonKey(name: "total_fee")
  String? totalFee;
 @JsonKey(name: "allocated concession")
  String? allocatedConcession;
 @JsonKey(name: "payable_fee")
  String? payableFee;
 @JsonKey(name: "paid_till_date")
  String? paidTillDate;
 @JsonKey(name: "fee_due_annual")
  String? feeDueAnnual;
 @JsonKey(name: "fee_due_as_on_date")
  String? feeDueAsOnDate;
 @JsonKey(name: "fine_due")
  String? fineDue;
 @JsonKey(name: "fine_paid")
  String? finePaid;
 @JsonKey(name: "previous_sessions_due")
  String? previousSessionsDue;
 @JsonKey(name: "category")
  List<String>? category;

  factory StudentFinanceSummeryResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentFinanceSummeryResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentFinanceSummeryResponseToJson(this);

}