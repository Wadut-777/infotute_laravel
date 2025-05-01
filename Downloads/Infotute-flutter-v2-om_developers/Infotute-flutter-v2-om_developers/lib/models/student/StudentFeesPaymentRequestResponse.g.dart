// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentFeesPaymentRequestResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentFeesPaymentRequestResponse _$StudentFeesPaymentRequestResponseFromJson(
        Map<String, dynamic> json) =>
    StudentFeesPaymentRequestResponse(
      status: json['status'] as String?,
      message: json['message'] as String?,
      data: json['data'] == null
          ? null
          : PaymentData.fromJson(json['data'] as Map<String, dynamic>),
      federal: json['federal'] == null
          ? null
          : Federal.fromJson(json['federal'] as Map<String, dynamic>),
      paymentGateway: json['payment_gateway'] as String?,
      billDesk: json['billdesk'] == null
          ? null
          : BillDesk.fromJson(json['billdesk'] as Map<String, dynamic>),
      
      billDeskDataNew: json['billdesk_data_new'] == null
          ? null
          : BillDeskDataNew.fromJson(
              json['billdesk_data_new'] as Map<String, dynamic>),
      easeBuzz: json["param"] == null
          ? null
          : EaseBuzz.fromJson(json["param"] as Map<String,dynamic>)
    );

Map<String, dynamic> _$StudentFeesPaymentRequestResponseToJson(
        StudentFeesPaymentRequestResponse instance) =>
    <String, dynamic>{
      'status': instance.status,
      'message': instance.message,
      'data': instance.data,
      'federal': instance.federal,
      'payment_gateway': instance.paymentGateway,
      'billdesk': instance.billDesk,
      'billdesk_data_new': instance.billDeskDataNew,
    };

PaymentData _$PaymentDataFromJson(Map<String, dynamic> json) => PaymentData(
      txnscamt: json['txnscamt'] as int?,
      merchantId: json['merchantId'] as String?,
      password: json['password'] as String?,
      prodid: json['prodid'] as String?,
      txncurr: json['txncurr'] as String?,
      clientcode: json['clientcode'] as String?,
      custacc: json['custacc'] as String?,
      channelid: json['channelid'] as String?,
      amt: json['amt'] as String?,
      txnid: json['txnid'] as String?,
      date: json['date'] as String?,
      signatureRequest: json['signature_request'] as String?,
      signatureResponse: json['signature_response'] as String?,
      encRequest: json['enc_request'] as String?,
      saltRequest: json['salt_request'] as String?,
      saltResponse: json['salt_response'] as String?,
      encResponse: json['enc_response'] as String?,
      discriminator: json['discriminator'] as String?,
      isLive: json['isLive'] as bool?,
      customerName: json['customerName'] as String?,
      customerMobileNo: json['customerMobileNo'] as String?,
      email: json['email'] as String?,
      optionalUdf9: json['optionalUdf9'] as String?,
      mprod: json['mprod'] as String?,
      ttype: json['ttype'] as String?,
    );

Map<String, dynamic> _$PaymentDataToJson(PaymentData instance) =>
    <String, dynamic>{
      'txnscamt': instance.txnscamt,
      'merchantId': instance.merchantId,
      'password': instance.password,
      'prodid': instance.prodid,
      'txncurr': instance.txncurr,
      'clientcode': instance.clientcode,
      'custacc': instance.custacc,
      'channelid': instance.channelid,
      'amt': instance.amt,
      'txnid': instance.txnid,
      'date': instance.date,
      'signature_request': instance.signatureRequest,
      'signature_response': instance.signatureResponse,
      'enc_request': instance.encRequest,
      'salt_request': instance.saltRequest,
      'salt_response': instance.saltResponse,
      'enc_response': instance.encResponse,
      'discriminator': instance.discriminator,
      'isLive': instance.isLive,
      'customerName': instance.customerName,
      'customerMobileNo': instance.customerMobileNo,
      'email': instance.email,
      'optionalUdf9': instance.optionalUdf9,
      'mprod': instance.mprod,
      'ttype': instance.ttype,
    };
