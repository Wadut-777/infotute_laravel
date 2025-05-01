// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentFinanaceDetailResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentFinanceDetailResponse _$StudentFinanceDetailResponseFromJson(
        Map<String, dynamic> json) =>
    StudentFinanceDetailResponse(
      title: json['title'] as String?,
      month: json['month'] as String?,
      year: json['year'] as String?,
      invoice: json['invoice'] == null
          ? null
          : Invoice.fromJson(json['invoice'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$StudentFinanceDetailResponseToJson(
        StudentFinanceDetailResponse instance) =>
    <String, dynamic>{
      'title': instance.title,
      'month': instance.month,
      'year': instance.year,
      'invoice': instance.invoice,
    };

Invoice _$InvoiceFromJson(Map<String, dynamic> json) => Invoice(
      id: json['id'] as String?,
      student_name: json['student_name'] as String?,
      invoice_id: json['invoice_id'] as String?,
      fees_name: json['fees_name'] as String?,
      fees_type: json['fees_type'] as String?,
      invoice_date: json['invoice_date'] as String?,
      description: json['description'] as String?,
      partial_payment: json['partial_payment'] as String?,
      due_date: json['due_date'] as String?,
      tot_amount: json['tot_amount'] as String?,
      tot_paid_amount: json['tot_paid_amount'] as String?,
      discount_label: json['discount_label'] as String?,
      discount_qty: json['discount_qty'] as String?,
      discount_type: json['discount_type'] as String?,
      invoice_status: json['invoice_status'] as String?,
      items: (json['items'] as List<dynamic>?)
          ?.map((e) => Items.fromJson(e as Map<String, dynamic>))
          .toList(),
      items_tax: json['items_tax'] as List<dynamic>?,
      payment: json['payment'],
      url: json['url'] as String?,
    );

Map<String, dynamic> _$InvoiceToJson(Invoice instance) => <String, dynamic>{
      'id': instance.id,
      'student_name': instance.student_name,
      'invoice_id': instance.invoice_id,
      'fees_name': instance.fees_name,
      'fees_type': instance.fees_type,
      'invoice_date': instance.invoice_date,
      'description': instance.description,
      'partial_payment': instance.partial_payment,
      'due_date': instance.due_date,
      'tot_amount': instance.tot_amount,
      'tot_paid_amount': instance.tot_paid_amount,
      'discount_label': instance.discount_label,
      'discount_qty': instance.discount_qty,
      'discount_type': instance.discount_type,
      'invoice_status': instance.invoice_status,
      'items': instance.items,
      'items_tax': instance.items_tax,
      'payment': instance.payment,
      'url': instance.url,
    };

Items _$ItemsFromJson(Map<String, dynamic> json) => Items(
      item_name: json['item_name'] as String?,
      item_description: json['item_description'] as String?,
      rate: json['rate'] as String?,
      qty: json['qty'] as String?,
    );

Map<String, dynamic> _$ItemsToJson(Items instance) => <String, dynamic>{
      'item_name': instance.item_name,
      'item_description': instance.item_description,
      'rate': instance.rate,
      'qty': instance.qty,
    };
