import 'package:json_annotation/json_annotation.dart';

part 'StudentFeesPaymentRequestResponse.g.dart';

//
//

// To parse this JSON data, do
//
//     final studentFeesPaymentRequestResponse = studentFeesPaymentRequestResponseFromJson(jsonString);

// import 'dart:convert';
//
// StudentFeesPaymentRequestResponse studentFeesPaymentRequestResponseFromJson(String str) => StudentFeesPaymentRequestResponse.fromJson(json.decode(str));
//
// String studentFeesPaymentRequestResponseToJson(StudentFeesPaymentRequestResponse data) => json.encode(data.toJson());
//
// class StudentFeesPaymentRequestResponse {
//   String status;
//   String message;
//   PaymentData data;
//
//   StudentFeesPaymentRequestResponse({
//     required this.status,
//     required this.message,
//     required this.data,
//   });
//
//   factory StudentFeesPaymentRequestResponse.fromJson(Map<String, dynamic> json) => StudentFeesPaymentRequestResponse(
//     status: json["status"],
//     message: json["message"],
//     data: PaymentData.fromJson(json["data"]),
//   );
//
//   Map<String, dynamic> toJson() => {
//     "status": status,
//     "message": message,
//     "data": data.toJson(),
//   };
// }
//
// class PaymentData {
//   int txnscamt;
//   String merchantId;
//   String password;
//   String prodid;
//   String txncurr;
//   String clientcode;
//   String custacc;
//   String channelid;
//   String amt;
//   String txnid;
//   DateTime date;
//   String signatureRequest;
//   String signatureResponse;
//   String encRequest;
//   String saltRequest;
//   String encResponse;
//   String saltResponse;
//   String discriminator;
//   bool isLive;
//   String customerName;
//   String customerMobileNo;
//   String email;
//   String optionalUdf9;
//   String mprod;
//   String ttype;
//
//   PaymentData({
//     required this.txnscamt,
//     required this.merchantId,
//     required this.password,
//     required this.prodid,
//     required this.txncurr,
//     required this.clientcode,
//     required this.custacc,
//     required this.channelid,
//     required this.amt,
//     required this.txnid,
//     required this.date,
//     required this.signatureRequest,
//     required this.signatureResponse,
//     required this.encRequest,
//     required this.saltRequest,
//     required this.encResponse,
//     required this.saltResponse,
//     required this.discriminator,
//     required this.isLive,
//     required this.customerName,
//     required this.customerMobileNo,
//     required this.email,
//     required this.optionalUdf9,
//     required this.mprod,
//     required this.ttype,
//   });
//
//   factory PaymentData.fromJson(Map<String, dynamic> json) => Data(
//     txnscamt: json["txnscamt"],
//     merchantId: json["merchantId"],
//     password: json["password"],
//     prodid: json["prodid"],
//     txncurr: json["txncurr"],
//     clientcode: json["clientcode"],
//     custacc: json["custacc"],
//     channelid: json["channelid"],
//     amt: json["amt"],
//     txnid: json["txnid"],
//     date: DateTime.parse(json["date"]),
//     signatureRequest: json["signature_request"],
//     signatureResponse: json["signature_response"],
//     encRequest: json["enc_request"],
//     saltRequest: json["salt_request"],
//     encResponse: json["enc_response"],
//     saltResponse: json["salt_response"],
//     discriminator: json["discriminator"],
//     isLive: json["isLive"],
//     customerName: json["customerName"],
//     customerMobileNo: json["customerMobileNo"],
//     email: json["email"],
//     optionalUdf9: json["optionalUdf9"],
//     mprod: json["mprod"],
//     ttype: json["ttype"],
//   );
//
//   Map<String, dynamic> toJson() => {
//     "txnscamt": txnscamt,
//     "merchantId": merchantId,
//     "password": password,
//     "prodid": prodid,
//     "txncurr": txncurr,
//     "clientcode": clientcode,
//     "custacc": custacc,
//     "channelid": channelid,
//     "amt": amt,
//     "txnid": txnid,
//     "date": date.toIso8601String(),
//     "signature_request": signatureRequest,
//     "signature_response": signatureResponse,
//     "enc_request": encRequest,
//     "salt_request": saltRequest,
//     "enc_response": encResponse,
//     "salt_response": saltResponse,
//     "discriminator": discriminator,
//     "isLive": isLive,
//     "customerName": customerName,
//     "customerMobileNo": customerMobileNo,
//     "email": email,
//     "optionalUdf9": optionalUdf9,
//     "mprod": mprod,
//     "ttype": ttype,
//   };
// }

@JsonSerializable()
class StudentFeesPaymentRequestResponse {
  StudentFeesPaymentRequestResponse(
      {this.status,
      this.message,
      this.data,
      this.federal,
      this.paymentGateway,
      this.billDesk,
      this.billDeskDataNew, this.easeBuzz});

  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "message")
  String? message;
  @JsonKey(name: "data")
  PaymentData? data;
  @JsonKey(name: "federal")
  Federal? federal;
  @JsonKey(name: "payment_gateway")
  String? paymentGateway;
  @JsonKey(name: "billdesk")
  BillDesk? billDesk;
  @JsonKey(name: "billdesk_data_new")
  BillDeskDataNew? billDeskDataNew;
  @JsonKey(name: "param")
  EaseBuzz? easeBuzz;

  factory StudentFeesPaymentRequestResponse.fromJson(
          Map<String, dynamic> json) =>
      _$StudentFeesPaymentRequestResponseFromJson(json);

  Map<String, dynamic> toJson() =>
      _$StudentFeesPaymentRequestResponseToJson(this);
}

@JsonSerializable()
class PaymentData {
  PaymentData({
    this.txnscamt,
    this.merchantId,
    this.password,
    this.prodid,
    this.txncurr,
    this.clientcode,
    this.custacc,
    this.channelid,
    this.amt,
    this.txnid,
    this.date,
    this.signatureRequest,
    this.signatureResponse,
    this.encRequest,
    this.saltRequest,
    this.saltResponse,
    this.encResponse,
    this.discriminator,
    this.isLive,
    this.customerName,
    this.customerMobileNo,
    this.email,
    this.optionalUdf9,
    this.mprod,
    this.ttype,
  });

  @JsonKey(name: "txnscamt")
  int? txnscamt;
  @JsonKey(name: "merchantId")
  String? merchantId;
  @JsonKey(name: "password")
  String? password;
  @JsonKey(name: "prodid")
  String? prodid;
  @JsonKey(name: "txncurr")
  String? txncurr;
  @JsonKey(name: "clientcode")
  String? clientcode;
  @JsonKey(name: "custacc")
  String? custacc;
  @JsonKey(name: "channelid")
  String? channelid;
  @JsonKey(name: "amt")
  String? amt;
  @JsonKey(name: "txnid")
  String? txnid;
  @JsonKey(name: "date")
  String? date;
  @JsonKey(name: "signature_request")
  String? signatureRequest;
  @JsonKey(name: "signature_response")
  String? signatureResponse;
  @JsonKey(name: "enc_request")
  String? encRequest;
  @JsonKey(name: "salt_request")
  String? saltRequest;
  @JsonKey(name: "salt_response")
  String? saltResponse;
  @JsonKey(name: "enc_response")
  String? encResponse;
  @JsonKey(name: "discriminator")
  String? discriminator;
  @JsonKey(name: "isLive")
  bool? isLive;
  @JsonKey(name: "customerName")
  String? customerName;
  @JsonKey(name: "customerMobileNo")
  String? customerMobileNo;
  @JsonKey(name: "email")
  String? email;
  @JsonKey(name: "optionalUdf9")
  String? optionalUdf9;
  @JsonKey(name: "mprod")
  String? mprod;
  @JsonKey(name: "ttype")
  String? ttype;

  factory PaymentData.fromJson(Map<String, dynamic> json) =>
      _$PaymentDataFromJson(json);

  Map<String, dynamic> toJson() => _$PaymentDataToJson(this);
}

class Federal {
  Features? features;
  ConsumerData? consumerData;

  Federal({this.features, this.consumerData});

  Federal.fromJson(Map<String, dynamic> json) {
    features = json['features'] != null
        ? new Features.fromJson(json['features'])
        : null;
    consumerData = json['consumerData'] != null
        ? new ConsumerData.fromJson(json['consumerData'])
        : null;
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    if (this.features != null) {
      data['features'] = this.features!.toJson();
    }
    if (this.consumerData != null) {
      data['consumerData'] = this.consumerData!.toJson();
    }
    return data;
  }
}

class Features {
  bool? enableAbortResponse;
  bool? enableExpressPay;
  bool? enableInstrumentDeRegistration;
  bool? enableMerTxnDetails;

  Features(
      {this.enableAbortResponse,
      this.enableExpressPay,
      this.enableInstrumentDeRegistration,
      this.enableMerTxnDetails});

  Features.fromJson(Map<String, dynamic> json) {
    enableAbortResponse = json['enableAbortResponse'];
    enableExpressPay = json['enableExpressPay'];
    enableInstrumentDeRegistration = json['enableInstrumentDeRegistration'];
    enableMerTxnDetails = json['enableMerTxnDetails'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['enableAbortResponse'] = this.enableAbortResponse;
    data['enableExpressPay'] = this.enableExpressPay;
    data['enableInstrumentDeRegistration'] =
        this.enableInstrumentDeRegistration;
    data['enableMerTxnDetails'] = this.enableMerTxnDetails;
    return data;
  }
}

class ConsumerData {
  String? token;
  String? paymentMode;
  String? merchantLogoUrl;
  String? merchantId;
  String? currency;
  String? consumerId;
  String? consumerMobileNo;
  String? consumerEmailId;
  String? txnId;
  List<Items>? items;
  CustomStyle? customStyle;

  ConsumerData(
      {this.token,
      this.paymentMode,
      this.merchantLogoUrl,
      this.merchantId,
      this.currency,
      this.consumerId,
      this.consumerMobileNo,
      this.consumerEmailId,
      this.txnId,
      this.items,
      this.customStyle});

  ConsumerData.fromJson(Map<String, dynamic> json) {
    token = json['token'];
    paymentMode = json['paymentMode'];
    merchantLogoUrl = json['merchantLogoUrl'];
    merchantId = json['merchantId'];
    currency = json['currency'];
    consumerId = json['consumerId'];
    consumerMobileNo = json['consumerMobileNo'];
    consumerEmailId = json['consumerEmailId'];
    txnId = json['txnId'];
    if (json['items'] != null) {
      items = <Items>[];
      json['items'].forEach((v) {
        items!.add(new Items.fromJson(v));
      });
    }
    customStyle = json['customStyle'] != null
        ? new CustomStyle.fromJson(json['customStyle'])
        : null;
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['token'] = this.token;
    data['paymentMode'] = this.paymentMode;
    data['merchantLogoUrl'] = this.merchantLogoUrl;
    data['merchantId'] = this.merchantId;
    data['currency'] = this.currency;
    data['consumerId'] = this.consumerId;
    data['consumerMobileNo'] = this.consumerMobileNo;
    data['consumerEmailId'] = this.consumerEmailId;
    data['txnId'] = this.txnId;
    if (this.items != null) {
      data['items'] = this.items!.map((v) => v.toJson()).toList();
    }
    if (this.customStyle != null) {
      data['customStyle'] = this.customStyle!.toJson();
    }
    return data;
  }
}

class Items {
  String? itemId;
  String? amount;
  String? comAmt;

  Items({this.itemId, this.amount, this.comAmt});

  Items.fromJson(Map<String, dynamic> json) {
    itemId = json['itemId'];
    amount = json['amount'];
    comAmt = json['comAmt'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['itemId'] = this.itemId;
    data['amount'] = this.amount;
    data['comAmt'] = this.comAmt;
    return data;
  }
}

class CustomStyle {
  String? pRIMARYCOLORCODE;
  String? sECONDARYCOLORCODE;
  String? bUTTONCOLORCODE1;
  String? bUTTONCOLORCODE2;

  CustomStyle(
      {this.pRIMARYCOLORCODE,
      this.sECONDARYCOLORCODE,
      this.bUTTONCOLORCODE1,
      this.bUTTONCOLORCODE2});

  CustomStyle.fromJson(Map<String, dynamic> json) {
    pRIMARYCOLORCODE = json['PRIMARY_COLOR_CODE'];
    sECONDARYCOLORCODE = json['SECONDARY_COLOR_CODE'];
    bUTTONCOLORCODE1 = json['BUTTON_COLOR_CODE_1'];
    bUTTONCOLORCODE2 = json['BUTTON_COLOR_CODE_2'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['PRIMARY_COLOR_CODE'] = this.pRIMARYCOLORCODE;
    data['SECONDARY_COLOR_CODE'] = this.sECONDARYCOLORCODE;
    data['BUTTON_COLOR_CODE_1'] = this.bUTTONCOLORCODE1;
    data['BUTTON_COLOR_CODE_2'] = this.bUTTONCOLORCODE2;
    return data;
  }
}

class Autogenerated {
  String? status;
  String? message;
  String? paymentGateway;
  Data? data;
  Federal? federal;

  Autogenerated(
      {this.status,
      this.message,
      this.paymentGateway,
      this.data,
      this.federal});

  Autogenerated.fromJson(Map<String, dynamic> json) {
    status = json['status'];
    message = json['message'];
    paymentGateway = json['payment_gateway'];
    data = json['data'] != null ? new Data.fromJson(json['data']) : null;
    federal =
        json['federal'] != null ? new Federal.fromJson(json['federal']) : null;
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['status'] = this.status;
    data['message'] = this.message;
    data['payment_gateway'] = this.paymentGateway;
    if (this.data != null) {
      data['data'] = this.data!.toJson();
    }
    if (this.federal != null) {
      data['federal'] = this.federal!.toJson();
    }
    return data;
  }
}

class Data {
  int? txnscamt;
  String? merchantId;
  String? password;
  String? prodid;
  String? txncurr;
  String? clientcode;
  String? custacc;
  String? channelid;
  String? amt;
  String? txnid;
  String? date;
  String? signatureRequest;
  String? signatureResponse;
  String? encRequest;
  String? saltRequest;
  String? encResponse;
  String? saltResponse;
  String? discriminator;
  String? isLive;
  String? customerName;
  String? customerMobileNo;
  String? email;
  String? optionalUdf9;
  String? mprod;
  String? ttype;

  Data(
      {this.txnscamt,
      this.merchantId,
      this.password,
      this.prodid,
      this.txncurr,
      this.clientcode,
      this.custacc,
      this.channelid,
      this.amt,
      this.txnid,
      this.date,
      this.signatureRequest,
      this.signatureResponse,
      this.encRequest,
      this.saltRequest,
      this.encResponse,
      this.saltResponse,
      this.discriminator,
      this.isLive,
      this.customerName,
      this.customerMobileNo,
      this.email,
      this.optionalUdf9,
      this.mprod,
      this.ttype});

  Data.fromJson(Map<String, dynamic> json) {
    txnscamt = json['txnscamt'];
    merchantId = json['merchantId'];
    password = json['password'];
    prodid = json['prodid'];
    txncurr = json['txncurr'];
    clientcode = json['clientcode'];
    custacc = json['custacc'];
    channelid = json['channelid'];
    amt = json['amt'];
    txnid = json['txnid'];
    date = json['date'];
    signatureRequest = json['signature_request'];
    signatureResponse = json['signature_response'];
    encRequest = json['enc_request'];
    saltRequest = json['salt_request'];
    encResponse = json['enc_response'];
    saltResponse = json['salt_response'];
    discriminator = json['discriminator'];
    isLive = json['isLive'];
    customerName = json['customerName'];
    customerMobileNo = json['customerMobileNo'];
    email = json['email'];
    optionalUdf9 = json['optionalUdf9'];
    mprod = json['mprod'];
    ttype = json['ttype'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = new Map<String, dynamic>();
    data['txnscamt'] = this.txnscamt;
    data['merchantId'] = this.merchantId;
    data['password'] = this.password;
    data['prodid'] = this.prodid;
    data['txncurr'] = this.txncurr;
    data['clientcode'] = this.clientcode;
    data['custacc'] = this.custacc;
    data['channelid'] = this.channelid;
    data['amt'] = this.amt;
    data['txnid'] = this.txnid;
    data['date'] = this.date;
    data['signature_request'] = this.signatureRequest;
    data['signature_response'] = this.signatureResponse;
    data['enc_request'] = this.encRequest;
    data['salt_request'] = this.saltRequest;
    data['enc_response'] = this.encResponse;
    data['salt_response'] = this.saltResponse;
    data['discriminator'] = this.discriminator;
    data['isLive'] = this.isLive;
    data['customerName'] = this.customerName;
    data['customerMobileNo'] = this.customerMobileNo;
    data['email'] = this.email;
    data['optionalUdf9'] = this.optionalUdf9;
    data['mprod'] = this.mprod;
    data['ttype'] = this.ttype;
    return data;
  }
}

class BillDesk {
  BillDesk(
      {this.checkSumKey,
      this.mercId,
      this.orderId,
      this.amount,
      this.orderDate,
      this.currency,
      this.ru,
      this.additionalInfo,
      this.device,
      this.itemCode});

  BillDesk.fromJson(Map<String, dynamic> json) {
    checkSumKey = json['checksum_key'];
    mercId = json['mercid'];
    orderId = json['orderid'];
    amount = json['amount'];
    orderDate = json['order_date'];
    currency = json['currency'];
    ru = json['ru'];
    itemCode = json['itemcode'];
    additionalInfo = json['additional_info'] != null ? AdditionalInfo.fromJson(json['additional_info']) : null;
    device =
    json['device'] != null ? Device.fromJson(json['device']) : null;
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['checksum_key'] = checkSumKey;
    data['mercid'] = mercId;
    data['orderid'] = orderId;
    data['amount'] = amount;
    data['order_date'] = orderDate;
    data['currency'] = currency;
    data['ru'] = ru;
    if (additionalInfo != null) {
      data['additional_info'] = additionalInfo!.toJson();
    }
    if (device != null) {
      data['device'] = device!.toJson();
    }
    return data;
  }
  String? checkSumKey;
  String? mercId;
  String? orderId;
  String? amount;
  String? orderDate;
  String? currency;
  String? ru;
  String? itemCode;
  AdditionalInfo? additionalInfo;
  Device? device;
}

class Device {
  String? initChannel;
  String? ip;
  String? acceptHeader;
  String? userAgent;
  String? fingerPrintId;
  String? browserTz;
  String? browserColorDepth;
  String? browserJavaEnabled;
  String? browserScreenHeight;
  String? browserScreenWidth;
  String? browserLanguage;
  String? browserJsEnabled;

  Device.fromJson(Map<String, dynamic> json) {
    initChannel = json['init_channel'];
    ip = json['ip'];
    acceptHeader = json['accept_header'];
    userAgent = json['user_agent'];
    fingerPrintId = json['fingerprintid'];
    browserTz = json['browser_tz'];
    browserColorDepth = json['browser_color_depth'];
    browserJavaEnabled = json['browser_java_enabled'];
    browserScreenHeight = json['browser_screen_height'];
    browserScreenWidth = json['browser_screen_width'];
    browserLanguage = json['browser_language'];
    browserJsEnabled = json['browser_javascript_enabled'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['init_channel'] = initChannel;
    data['ip'] = ip;
    data['accept_header'] = acceptHeader;
    data['user_agent'] = userAgent;
    data['fingerprintid'] = fingerPrintId;
    data['browser_tz'] = browserTz;
    data['browser_color_depth'] = browserColorDepth;
    data['browser_java_enabled'] = browserJavaEnabled;
    data['browser_screen_height'] = browserScreenHeight;
    data['browser_screen_width'] = browserScreenWidth;
    data['browser_language'] = browserLanguage;
    data['browser_javascript_enabled'] = browserJsEnabled;
    return data;
  }
}

class AdditionalInfo {
  String? additionalInfo1;
  String? additionalInfo2;

  AdditionalInfo.fromJson(Map<String, dynamic> json) {
    additionalInfo1 = json['additional_info1'];
    additionalInfo2 = json['additional_info2'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['additional_info1'] = additionalInfo1;
    data['additional_info2'] = additionalInfo2;
    return data;
  }
}

class BillDeskDataNew{

  String? token;
  String? bdOrderId;
  String? merchantId;
  String? returnUrl;

  BillDeskDataNew.fromJson(Map<String, dynamic> json) {
    token = json['authorization_token'];
    bdOrderId = json['bdorderid'];
    merchantId = json['merchantId'];
    returnUrl = json['returnUrl'];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['authorization_token'] = token;
    data['bdorderid'] = bdOrderId;
    data['merchantId'] = merchantId;
    data['returnUrl'] = returnUrl;
    return data;
  }
}

class EaseBuzz{
  String? key;
  String? salt;
  String? env;
  String? amount;
  String? txnid;
  String? firstname;
  String? email;
  String? phone;
  String? productinfo;
  @JsonKey(name: "access_key")
  String? accessKey;
  int? status;
  @JsonKey(name: "split_payments")
  String? splitPayments;

  /*
  * 0 = {map entry} "key" -> "VKXPM7JYSO"
1 = {map entry} "salt" -> "BB99PVRO79"
2 = {map entry} "env" -> "prod"
3 = {map entry} "amount" -> "1"
4 = {map entry} "txnid" -> "1257"
5 = {map entry} "firstname" -> "user"
6 = {map entry} "email" -> "parent.infotute@gmail.com"
7 = {map entry} "phone" -> "0070860323"
8 = {map entry} "productinfo" -> "Mobile"
9 = {map entry} "access_key" -> "b56694c868b892237be7b97d5e73b3a60baecf6073290bcd06bd4eb05baa70b0"
10 = {map entry} "status" -> 1
11 = {map entry} "split_payments" -> "{\"Hostelfeesfederal\":1}"
  * */

  EaseBuzz.fromJson(Map<String, dynamic> json) {
    key = json['key'];
    salt = json['salt'];
    env = json['env'];
    amount = json['amount'];
    txnid = json['txnid'];
    firstname = json['firstname'];
    email = json['email'];
    phone = json['phone'];
    productinfo = json['productinfo'];
    accessKey = json["access_key"];
    status = json["status"];
    splitPayments = json["split_payments"];
  }

  Map<String, dynamic> toJson() {
    final Map<String, dynamic> data = Map<String, dynamic>();
    data['merchant_key'] = key;
    data['salt'] = salt;
    data['env'] = env;
    data['amount'] = amount;
    data['txnid'] = txnid;
    data['firstname'] = firstname;
    data['email'] = email;
    data['phone'] = phone;
    data['productinfo'] = productinfo;
    data['access_key'] = accessKey;
    data['status'] = status;
    data["split_payments"] = splitPayments;
    return data;
  }
}


