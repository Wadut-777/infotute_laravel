// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentFinanceResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentFinanceResponse _$StudentFinanceResponseFromJson(
        Map<String, dynamic> json) =>
    StudentFinanceResponse(
      title: json['title'] as String?,
      month: json['month'] as String?,
      year: json['year'] as String?,
      invoices: (json['invoices'] as List<dynamic>?)
          ?.map((e) => Invoices.fromJson(e as Map<String, dynamic>))
          .toList(),
      range: (json['range'] as List<dynamic>?)
          ?.map((e) => Range.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentFinanceResponseToJson(
        StudentFinanceResponse instance) =>
    <String, dynamic>{
      'title': instance.title,
      'month': instance.month,
      'year': instance.year,
      'invoices': instance.invoices,
      'range': instance.range,
    };

Invoices _$InvoicesFromJson(Map<String, dynamic> json) => Invoices(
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
      items_tax: (json['items_tax'] as List<dynamic>?)
          ?.map((e) => ItemsTax.fromJson(e as Map<String, dynamic>))
          .toList(),
      payment: json['payment'] == null
          ? null
          : Payment.fromJson(json['payment'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$InvoicesToJson(Invoices instance) => <String, dynamic>{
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

ItemsTax _$ItemsTaxFromJson(Map<String, dynamic> json) => ItemsTax(
      item_tax_name: json['item_tax_name'] as String?,
      item_tax_rate: json['item_tax_rate'] as String?,
    );

Map<String, dynamic> _$ItemsTaxToJson(ItemsTax instance) => <String, dynamic>{
      'item_tax_name': instance.item_tax_name,
      'item_tax_rate': instance.item_tax_rate,
    };

Payment _$PaymentFromJson(Map<String, dynamic> json) => Payment(
      payment_date: json['payment_date'] as String?,
      collector_name: json['collector_name'] as String?,
      payment_type: json['payment_type'] as String?,
      payment_method: json['payment_method'] as String?,
      transaction_id: json['transaction_id'] as String?,
    );

Map<String, dynamic> _$PaymentToJson(Payment instance) => <String, dynamic>{
      'payment_date': instance.payment_date,
      'collector_name': instance.collector_name,
      'payment_type': instance.payment_type,
      'payment_method': instance.payment_method,
      'transaction_id': instance.transaction_id,
    };

Range _$RangeFromJson(Map<String, dynamic> json) => Range(
      id: json['id'] as String?,
      hashid: json['hashid'] as String?,
      range_name: json['range_name'] as String?,
      start_date: json['start_date'] as String?,
      end_date: json['end_date'] as String?,
      tot_amount: json['tot_amount'] as String?,
      tot_paid: json['tot_paid'] as String?,
      tot_rem: json['tot_rem'] as String?,
      tot_discount: json['tot_discount'] as String?,
      grand_total: json['grand_total'] as String?,
      partial: json['partial'] as String?,
      invoices: (json['invoices'] as List<dynamic>?)
          ?.map((e) => Invoices.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$RangeToJson(Range instance) => <String, dynamic>{
      'id': instance.id,
      'hashid': instance.hashid,
      'range_name': instance.range_name,
      'start_date': instance.start_date,
      'end_date': instance.end_date,
      'tot_amount': instance.tot_amount,
      'tot_paid': instance.tot_paid,
      'tot_rem': instance.tot_rem,
      'tot_discount': instance.tot_discount,
      'grand_total': instance.grand_total,
      'partial': instance.partial,
      'invoices': instance.invoices,
    };
