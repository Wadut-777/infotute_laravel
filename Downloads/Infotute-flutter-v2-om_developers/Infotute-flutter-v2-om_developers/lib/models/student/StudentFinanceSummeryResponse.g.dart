// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentFinanceSummeryResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentFinanceSummeryResponse _$StudentFinanceSummeryResponseFromJson(
        Map<String, dynamic> json) =>
    StudentFinanceSummeryResponse(
      totalFee: json['total_fee'] as String?,
      allocatedConcession: json['allocated concession'] as String?,
      payableFee: json['payable_fee'] as String?,
      paidTillDate: json['paid_till_date'] as String?,
      feeDueAnnual: json['fee_due_annual'] as String?,
      feeDueAsOnDate: json['fee_due_as_on_date'] as String?,
      fineDue: json['fine_due'] as String?,
      finePaid: json['fine_paid'] as String?,
      previousSessionsDue: json['previous_sessions_due'] as String?,
      category: (json['category'] as List<dynamic>?)
          ?.map((e) => e as String)
          .toList(),
    );

Map<String, dynamic> _$StudentFinanceSummeryResponseToJson(
        StudentFinanceSummeryResponse instance) =>
    <String, dynamic>{
      'total_fee': instance.totalFee,
      'allocated concession': instance.allocatedConcession,
      'payable_fee': instance.payableFee,
      'paid_till_date': instance.paidTillDate,
      'fee_due_annual': instance.feeDueAnnual,
      'fee_due_as_on_date': instance.feeDueAsOnDate,
      'fine_due': instance.fineDue,
      'fine_paid': instance.finePaid,
      'previous_sessions_due': instance.previousSessionsDue,
      'category': instance.category,
    };
