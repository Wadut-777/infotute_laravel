
import 'package:json_annotation/json_annotation.dart';

part 'StudentFinanaceDetailResponse.g.dart';


@JsonSerializable()
class StudentFinanceDetailResponse {
  StudentFinanceDetailResponse({
      this.title, 
      this.month, 
      this.year, 
      this.invoice,});

 @JsonKey(name: "title")
  String? title;
 @JsonKey(name: "month")
  String? month;
 @JsonKey(name: "year")
  String? year;
 @JsonKey(name: "invoice")
  Invoice? invoice;

  factory StudentFinanceDetailResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentFinanceDetailResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentFinanceDetailResponseToJson(this);
}


@JsonSerializable()
class Invoice {
  Invoice({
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
    this.url,});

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
  List<dynamic>? items_tax;
 @JsonKey(name: "payment")
  dynamic payment;
 @JsonKey(name: "url")
  String? url;

  factory Invoice.fromJson(Map<String, dynamic> json) =>
      _$InvoiceFromJson(json);

  Map<String, dynamic> toJson() => _$InvoiceToJson(this);
}


@JsonSerializable()
class Items {
  Items({
    this.item_name,
    this.item_description,
    this.rate,
    this.qty,});

@JsonKey(name: "item_name")
  String? item_name;
@JsonKey(name: "item_description")
  String? item_description;
@JsonKey(name: "rate")
  String? rate;
@JsonKey(name: "qty")
  String? qty;

  factory Items.fromJson(Map<String, dynamic> json) =>
      _$ItemsFromJson(json);

  Map<String, dynamic> toJson() => _$ItemsToJson(this);


}