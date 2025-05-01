import 'package:json_annotation/json_annotation.dart';

part 'StudentFinanceResponse.g.dart';

@JsonSerializable()
class StudentFinanceResponse {
  StudentFinanceResponse({
    this.title,
    this.month,
    this.year,
    this.invoices,
    this.range,
  });

  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "month")
  String? month;
  @JsonKey(name: "year")
  String? year;
  @JsonKey(name: "invoices")
  List<Invoices>? invoices;
  @JsonKey(name: "range")
  List<Range>? range;

  factory StudentFinanceResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentFinanceResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentFinanceResponseToJson(this);
}

@JsonSerializable()
class Invoices {
  Invoices({
    this.id,
    this.student_name,
    this.invoice_id,
    this.fees_name,
    this.fees_type,
    this.invoice_date,
    this.description,
    this.partial_payment,
    this.due_date,
    this.tot_amount,
    this.tot_paid_amount,
    this.discount_label,
    this.discount_qty,
    this.discount_type,
    this.invoice_status,
    this.items,
    this.items_tax,
    this.payment,
  });

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "student_name")
  String? student_name;
  @JsonKey(name: "invoice_id")
  String? invoice_id;
  @JsonKey(name: "fees_name")
  String? fees_name;
  @JsonKey(name: "fees_type")
  String? fees_type;
  @JsonKey(name: "invoice_date")
  String? invoice_date;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "partial_payment")
  String? partial_payment;
  @JsonKey(name: "due_date")
  String? due_date;
  @JsonKey(name: "tot_amount")
  String? tot_amount;
  @JsonKey(name: "tot_paid_amount")
  String? tot_paid_amount;
  @JsonKey(name: "discount_label")
  String? discount_label;
  @JsonKey(name: "discount_qty")
  String? discount_qty;
  @JsonKey(name: "discount_type")
  String? discount_type;
  @JsonKey(name: "invoice_status")
  String? invoice_status;
  @JsonKey(name: "items")
  List<Items>? items;
  @JsonKey(name: "items_tax")
  List<ItemsTax>? items_tax;
  @JsonKey(name: "payment")
  Payment? payment;

  factory Invoices.fromJson(Map<String, dynamic> json) =>
      _$InvoicesFromJson(json);

  Map<String, dynamic> toJson() => _$InvoicesToJson(this);
}

@JsonSerializable()
class Items {
  Items({
    this.item_name,
    this.item_description,
    this.rate,
    this.qty,
  });

  @JsonKey(name: "item_name")
  String? item_name;
  @JsonKey(name: "item_description")
  String? item_description;
  @JsonKey(name: "rate")
  String? rate;
  @JsonKey(name: "qty")
  String? qty;

  factory Items.fromJson(Map<String, dynamic> json) => _$ItemsFromJson(json);

  Map<String, dynamic> toJson() => _$ItemsToJson(this);
}

@JsonSerializable()
class ItemsTax {
  ItemsTax({
    this.item_tax_name,
    this.item_tax_rate,
  });

  @JsonKey(name: "item_tax_name")
  String? item_tax_name;
  @JsonKey(name: "item_tax_rate")
  String? item_tax_rate;

  factory ItemsTax.fromJson(Map<String, dynamic> json) =>
      _$ItemsTaxFromJson(json);

  Map<String, dynamic> toJson() => _$ItemsTaxToJson(this);
}

@JsonSerializable()
class Payment {
  Payment({
    this.payment_date,
    this.collector_name,
    this.payment_type,
    this.payment_method,
    this.transaction_id,
  });

  @JsonKey(name: "payment_date")
  String? payment_date;
  @JsonKey(name: "collector_name")
  String? collector_name;
  @JsonKey(name: "payment_type")
  String? payment_type;
  @JsonKey(name: "payment_method")
  String? payment_method;
  @JsonKey(name: "transaction_id")
  String? transaction_id;

  factory Payment.fromJson(Map<String, dynamic> json) =>
      _$PaymentFromJson(json);

  Map<String, dynamic> toJson() => _$PaymentToJson(this);
}

@JsonSerializable()
class Range {
  Range({
    this.id,
    this.hashid,
    this.range_name,
    this.start_date,
    this.end_date,
    this.tot_amount,
    this.tot_paid,
    this.tot_rem,
    this.tot_discount,
    this.grand_total,
    this.partial,
    this.invoices,
  });

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "hashid")
  String? hashid;
  @JsonKey(name: "range_name")
  String? range_name;
  @JsonKey(name: "start_date")
  String? start_date;
  @JsonKey(name: "end_date")
  String? end_date;
  @JsonKey(name: "tot_amount")
  String? tot_amount;
  @JsonKey(name: "tot_paid")
  String? tot_paid;
  @JsonKey(name: "tot_rem")
  String? tot_rem;
  @JsonKey(name: "tot_discount")
  String? tot_discount;
  @JsonKey(name: "grand_total")
  String? grand_total;
  @JsonKey(name: "partial")
  String? partial;
  @JsonKey(name: "invoices")
  List<Invoices>? invoices;

  factory Range.fromJson(Map<String, dynamic> json) =>
      _$RangeFromJson(json);

  Map<String, dynamic> toJson() => _$RangeToJson(this);
}
