import 'dart:convert';

import 'package:billDeskSDK/sdk.dart';
import 'package:flutter/cupertino.dart';
import 'package:http/http.dart';
import 'package:infotute_app/models/student/StudentFeesPaymentRequestResponse.dart';

class SdkLauncher {
  static Future<Response> createOrder(BillDesk billDesk, BillDeskDataNew billDeskDataNew) async {
    return await post(
        Uri.parse('https://api.billdesk.com/payments/ve1_2/orders/create'),
        // Uri.parse('https://uat1.billdesk.com/u2/payments/ve1_2/orders/create'),
          body: {
          "mercid": billDesk.mercId,
          "orderid": billDesk.orderId,
          "amount": billDesk.amount,
          "order_date": billDesk.orderDate,
          "currency": billDesk.currency,
          "ru": billDesk.ru,
          "additional_info": {
            "additional_info1": billDesk.additionalInfo!.additionalInfo1,
            "additional_info2": billDesk.additionalInfo!.additionalInfo2
          },
          "itemcode": billDesk.itemCode,
          "invoice": {
            "invoice_number": "MEINVU111111221133",
            "invoice_display_number": "11221133",
            "customer_name": "John",
            "invoice_date": "2021-09-03T13:21:50+05:30",
            "gst_details": {
              "cgst": "8.00",
              "sgst": "8.00",
              "igst": "0.00",
              "gst": "16.00",
              "cess": "0.00",
              "gstincentive": "5.00",
              "gstpct": "16.00",
              "gstin": "12344567"
            }
          },
          "device": {
            "init_channel": billDesk.device!.initChannel,
            "ip": billDesk.device!.ip,
            "user_agent": billDesk.device!.userAgent,
            "accept_header": billDesk.device!.acceptHeader,
            "fingerprintid": billDesk.device!.fingerPrintId,
            "browser_tz": billDesk.device!.browserTz,
            "browser_color_depth": billDesk.device!.browserColorDepth,
            "browser_java_enabled": billDesk.device!.browserJavaEnabled,
            "browser_screen_height": billDesk.device!.browserScreenHeight,
            "browser_screen_width": billDesk.device!.browserScreenWidth,
            "browser_language": billDesk.device!.browserLanguage,
            "browser_javascript_enabled": billDesk.device!.browserJsEnabled
          }
        },
        headers: {
          'content-type': 'application/jose',
          'bd-timestamp': '20200817132207',
          'accept': 'application/jose',
          'bd-traceid': '20200817132207ABD1K',
        });
  }

  static launchWebView(BillDesk billDesk, BillDeskDataNew billDeskDataNew,BuildContext context, ResponseHandler responseHandler) {
    // var orderResponse = await createOrder(billDesk,billDeskDataNew);

    final flowConfigMap = {
      'merchantId': billDeskDataNew.merchantId,
      'bdOrderId': billDeskDataNew.bdOrderId,
      'authToken': billDeskDataNew.token,
      'childWindow': false,
      'returnUrl': billDeskDataNew.returnUrl,
      'retryCount': 0,
      /*'prefs': {
        "payment_categories": ["card", "nb","emi","upi","wallets","qr","gpay"],
        "allowed_bins": ["459150", "525211"]
      }, 'netBanking': {
        "showPopularBanks": "Y",
        "popularBanks": ["Kotak Bank", " AXIS Bank [Retail]"]}*/
    };
    final sdkConfigMap = {
      "flowConfig": flowConfigMap,
      "flowType": "payments",
      "merchantLogo": "",
        'themeConfig': jsonDecode('{ "sdkPrimaryColor": "#69068a", "sdkAccentColor": "#cf5df5", "sdkBackgroundColor": "#f2caff", "sdkBannerColor": "#982cbb"}')
    };
    final sdkConfig = SdkConfig(
        sdkConfigJson: SdkConfiguration.fromJson(sdkConfigMap),
        responseHandler: responseHandler,
        isDevModeAllowed: false,
        isUATEnv: false, // true for UAT, false for live
        isJailBreakAllowed: false);

    SDKWebView.openSDKWebView(sdkConfig);
  }

}


