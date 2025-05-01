import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/payment/atom_pay_helper.dart';

import 'package:http/http.dart' as http;
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/payment/web_view_container.dart';

class AtomPayInit {
  // merchant configuration data
  String login = "317157"; //mandatory
  String password = 'Test@123'; //mandatory
  String prodid = 'NSE'; //mandatory
  String requestHashKey = 'KEY1234567234'; //mandatory
  String responseHashKey = 'KEYRESP123657234'; //mandatory
  String requestEncryptionKey = 'A4476C2062FFA58980DC8F79EB6A799E'; //mandatory
  String responseDecryptionKey = '75AEF0FA1B94B3C10D4F5B268F757F11'; //mandatory
  String txnid = 'test240223'; // mandatory // this should be unique each time
  String clientcode = "NAVIN"; //mandatory
  String txncurr = "INR"; //mandatory
  String mccCode = "5499"; //mandatory
  String merchType = "R"; //mandatory
  String amount = "1.00"; //mandatory

  String mode = "uat"; // change live for production

  String custFirstName = 'test'; //optional
  String custLastName = 'user'; //optional
  String mobile = '8888888888'; //optional
  String email = 'test@gmail.com'; //optional
  String address = 'mumbai'; //optional
  String custacc = '639827'; //optional
  String udf1 = "udf1"; //optional
  String udf2 = "udf2"; //optional
  String udf3 = "udf3"; //optional
  String udf4 = "udf4"; //optional
  String udf5 = "udf5"; //optional

  String authApiUrl = "https://caller.atomtech.in/ots/aipay/auth"; // uat


  String returnUrl =
      "https://pgtest.atomtech.in/mobilesdk/param"; //return url uat

  String payDetails = '';
  BuildContext context;

  AtomPayInit(
      {required this.login, // merchant id
      required this.password, // password
      required this.prodid, // prodid
      required this.requestHashKey,// password encrypt
      required this.responseHashKey,// password decrypt
      required this.requestEncryptionKey, // salt request
      required this.responseDecryptionKey,// salt response
      required this.txnid,
      required this.clientcode,
      required this.txncurr,
      required this.mccCode, // constant
      required this.merchType, // constant
      required this.amount,
      required this.mode,
      required this.custFirstName,
      required this.custLastName,
      required this.mobile,
      required this.email,
      required this.address,
      required this.custacc,
      required this.udf1,
      required this.udf2,
      required this.udf3,
      required this.udf4,
      required this.udf5,
      required this.context }){
    initNdpsPayment(context, responseHashKey, responseDecryptionKey);
  }

  void initNdpsPayment(BuildContext context, String responseHashKey,
      String responseDecryptionKey) {
    _getEncryptedPayUrl(context, responseHashKey, responseDecryptionKey);
  }

  _getEncryptedPayUrl(context, responseHashKey, responseDecryptionKey) async {
    String reqJsonData = _getJsonPayloadData();
    debugPrint(reqJsonData);
    const platform = MethodChannel('flutter.dev/NDPSAESLibrary');
    try {
      final String result = await platform.invokeMethod('NDPSAESInit', {
        'AES_Method': 'encrypt',
        'text': reqJsonData, // plain text for encryption
        'encKey': requestEncryptionKey, // encryption key
        'hashKey': requestHashKey // password for encryption
      });
      String authEncryptedString = result.toString();
      // here is result.toString() parameter you will receive encrypted string
      // debugPrint("generated encrypted string: '$authEncryptedString'");
      _getAtomTokenId(context, authEncryptedString);
    } on PlatformException catch (e) {
      debugPrint("Failed to get encryption string: '${e.message}'.");
    }
  }

  _getAtomTokenId(context, authEncryptedString) async {
    var request = http.Request(
        'POST', mode == "live" ? Uri.parse("https://payment1.atomtech.in/ots/aipay/auth"):Uri.parse("https://caller.atomtech.in/ots/aipay/auth"));
    request.bodyFields = {'encData': authEncryptedString, 'merchId': login};

    http.StreamedResponse response = await request.send();
    if (response.statusCode == 200) {
      var authApiResponse = await response.stream.bytesToString();
      final split = authApiResponse.trim().split('&');
      final Map<int, String> values = {
        for (int i = 0; i < split.length; i++) i: split[i]
      };
      final splitTwo = values[1]!.split('=');
      if (splitTwo[0] == 'encData') {
        const platform = MethodChannel('flutter.dev/NDPSAESLibrary');
        try {
          final String result = await platform.invokeMethod('NDPSAESInit', {
            'AES_Method': 'decrypt',
            'text': splitTwo[1].toString(),
            'encKey': responseDecryptionKey,
            'hashKey': responseHashKey // password for decryption
          });
          debugPrint(result.toString()); // to read full response
          var respJsonStr = result.toString();
          Map<String, dynamic> jsonInput = jsonDecode(respJsonStr);
          if (jsonInput["responseDetails"]["txnStatusCode"] == 'OTS0000') {
            final atomTokenId = jsonInput["atomTokenId"].toString();
            debugPrint("atomTokenId: $atomTokenId");
            final String payDetails =
                '{"atomTokenId" : "$atomTokenId","merchId": "$login","emailId": "$email","mobileNumber":"$mobile", "returnUrl":"$returnUrl"}';
            _openNdpsPG(
                payDetails, context, responseHashKey, responseDecryptionKey);
          } else {
            debugPrint("Problem in auth API response");
          }
        } on PlatformException catch (e) {
          debugPrint("Failed to decrypt: '${e.message}'.");
        }
      }
    }
  }

  _openNdpsPG(payDetails, context, responseHashKey, responseDecryptionKey) {
    Navigator.push(
        context,
        MaterialPageRoute(
            builder: (context) => WebViewContainer(
                mode, payDetails, responseHashKey, responseDecryptionKey)));
  }

  _getJsonPayloadData() {
    var payDetails = {};
    payDetails['login'] = login;
    payDetails['password'] = password;
    payDetails['prodid'] = prodid;
    payDetails['custFirstName'] = custFirstName;
    payDetails['custLastName'] = custLastName;
    payDetails['amount'] = amount;
    payDetails['mobile'] = mobile;
    payDetails['address'] = address;
    payDetails['email'] = email;
    payDetails['txnid'] = txnid;
    payDetails['custacc'] = custacc;
    payDetails['requestHashKey'] = requestHashKey;
    payDetails['responseHashKey'] = responseHashKey;
    payDetails['requestencryptionKey'] = requestEncryptionKey;
    payDetails['responseencypritonKey'] = responseDecryptionKey;
    payDetails['clientcode'] = clientcode;
    payDetails['txncurr'] = txncurr;
    payDetails['mccCode'] = mccCode;
    payDetails['merchType'] = merchType;
    payDetails['returnUrl'] = returnUrl;
    payDetails['mode'] = mode;
    payDetails['udf1'] = udf1;
    payDetails['udf2'] = udf2;
    payDetails['udf3'] = udf3;
    payDetails['udf4'] = udf4;
    payDetails['udf5'] = udf5;
    String jsonPayLoadData = getRequestJsonData(payDetails);
    return jsonPayLoadData;
  }
}
