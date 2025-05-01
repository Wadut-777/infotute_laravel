// ignore_for_file: avoid_print, use_build_context_synchronously, use_key_in_widget_constructors
import 'dart:convert';
import 'dart:developer';
import 'dart:io';
import 'package:android_path_provider/android_path_provider.dart';
import 'package:billDeskSDK/sdk.dart';
import 'package:device_info_plus/device_info_plus.dart';
import 'package:easebuzz_flutter/easebuzz_flutter.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_downloader/flutter_downloader.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:http/http.dart' as http;
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/payment/billDesk.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/StudentFeesPaymentRequestResponse.dart';
import 'package:infotute_app/provider/organizationSettingProvider.dart';
import 'package:open_file_plus/open_file_plus.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/provider/Student/StudentfinanceProvider.dart';
import 'package:path_provider/path_provider.dart';
import 'package:provider/provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:weipl_checkout_flutter/weipl_checkout_flutter.dart';
import 'dart:async';
import '../../../../../models/OrganizationSettingResponse.dart';
import '../../../../../models/ParentResponse.dart';
import '../../../../../models/student/StudentFinanaceDetailResponse.dart';
import '../payment/atompayinit.dart';
import 'package:badges/badges.dart' as badge;

class FeesDetailScreen extends StatefulWidget {
  FeesDetailScreen({required this.id, this.fId});

  String id;
  String? fId;

  @override
  State<FeesDetailScreen> createState() => _FeesDetailScreenState();
}

class _FeesDetailScreenState extends State<FeesDetailScreen> {
  late FToast fToast;
  String webUrl = '';
  late String _localPath;
  late bool _permissionReady;
  OrganizationSettingResponse? organizationSettingResponse;
  bool isLoadingIndicator = false;
  Invoice? invoice;
  ParentResponse? parentResponse;

  // easebuzz payment parameters
  final _easebuzzFlutterPlugin = EasebuzzFlutter();
  String _paymentResponse = 'No payment response yet';

  @override
  void initState() {
    log("iiddd ${widget.id}");
    fToast = FToast();
    fToast.init(context);
    _permissionReady = false;
    getOrganizationSettings();
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          // _updateGridScreen();
        });
      }
    });
    super.initState();
  }

  Future<ParentResponse?> fetchParentInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    ParentResponse? response = ParentResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.parentInfo)!));
    return response;
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    WeiplCheckoutFlutter wlCheckoutFlutter = WeiplCheckoutFlutter();
    return WillPopScope(
      onWillPop: () async {
        Navigator.of(context).pop(true);
        return true;
      },
      child: Container(
        height: double.infinity,
        width: double.infinity,
        decoration: BoxDecoration(
            image: DecorationImage(
                image: AssetImage(ImageConstant.newBackGroundImage),
                fit: BoxFit.cover)),
        child: Scaffold(
          backgroundColor: Colors.transparent,
          body: Padding(
            padding: EdgeInsets.fromLTRB(15, statusBarHeight, 15, 0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    IconButton(
                      onPressed: () {
                        Navigator.of(context).pop(true);
                      },
                      icon: Platform.isIOS
                          ? const Icon(
                              Icons.arrow_back_ios,
                              color: Colors.white,
                              size: 25,
                            )
                          : const Icon(
                              Icons.arrow_back,
                              color: Colors.white,
                              size: 25,
                            ),
                      style: IconButton.styleFrom(
                        padding: EdgeInsets.zero,
                      ),
                    ),
                    IconButton(
                      onPressed: () {
                        Navigator.push(
                            context,
                            CustomRoute(
                                builder: (context) => NotificationScreen(
                                      isShow: true,
                                    )));
                      },
                      icon: parentResponse != null &&
                              parentResponse!.parents!.pushNotificationCount !=
                                  null &&
                              parentResponse!.parents!.pushNotificationCount !=
                                  "0"
                          ? badge.Badge(
                              // Use the value of push_notification_count from the parentResponse to set the badge count
                              badgeContent: Text(
                                parentResponse!.parents!.pushNotificationCount
                                        .toString() ??
                                    '',
                                style: const TextStyle(
                                    color: Colors.white,
                                    fontSize: 10,
                                    fontWeight: FontWeight.w500),
                              ),
                              badgeStyle: badge.BadgeStyle(
                                shape: badge.BadgeShape.circle,
                                badgeColor: Colors.red,
                                borderRadius: BorderRadius.circular(4),
                                elevation: 0,
                              ),
                              position:
                                  badge.BadgePosition.topEnd(top: -8, end: -8),
                              child: const Icon(
                                Icons.notifications_none_outlined,
                                color: Colors.white,
                                size: 30,
                              ),
                            )
                          : const Icon(
                              Icons.notifications_none_outlined,
                              color: Colors.white,
                              size: 30,
                            ),
                    ),
                  ],
                ),
                const SizedBox(
                  height: 20,
                ),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text(
                      "Fees and Invoice",
                      style: TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 20,
                          color: Colors.white),
                    ),
                    InkWell(
                      onTap: () {
                        setState(() {
                          invoice = null;
                        });
                        getOrganizationSettings();
                      },
                      child: const Padding(
                        padding: EdgeInsets.only(right: 3.0),
                        child: Column(
                          children: [
                            Icon(
                              Icons.refresh,
                              color: Colors.white,
                              size: 25,
                            ),
                            Text(
                              "Refresh",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 15,
                                  color: Colors.white),
                            )
                          ],
                        ),
                      ),
                    )
                  ],
                ),
                invoice == null
                    ? const CustomLoader()
                    : Expanded(
                        child: SingleChildScrollView(
                          child: Padding(
                            padding: const EdgeInsets.fromLTRB(5, 90, 5, 10),
                            child: Stack(
                              // fit: StackFit.loose,
                              clipBehavior: Clip.none,
                              alignment: Alignment.topCenter,
                              children: [
                                Container(
                                  // height: 300,
                                  width: double.infinity,
                                  decoration: BoxDecoration(
                                    color: invoice!.invoice_status.toString() ==
                                            'paid'
                                        ? const Color(0xff0CC541)
                                        : const Color(0xffF83E5C),
                                  ),
                                  padding:
                                      const EdgeInsets.fromLTRB(15, 55, 15, 10),
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.center,
                                    children: [
                                      Text(
                                        invoice!.fees_name.toString(),
                                        style: const TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.w500,
                                            color: Color(0xff291014)),
                                      ),
                                      const SizedBox(
                                        height: 20,
                                      ),
                                      const MySeparator(
                                        color: Colors.grey,
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 30, vertical: 15),
                                        child: Row(
                                          mainAxisAlignment:
                                              MainAxisAlignment.spaceBetween,
                                          children: [
                                            const Text(
                                              "Total Amount",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.w700,
                                                  fontSize: 18,
                                                  color: Colors.white),
                                            ),
                                            Text(
                                              "\u{20B9} ${invoice!.tot_amount.toString()}",
                                              style: const TextStyle(
                                                  fontSize: 18,
                                                  fontWeight: FontWeight.w700,
                                                  color: Colors.white),
                                            )
                                          ],
                                        ),
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 8.0),
                                        child: Column(
                                          children: [
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const Text("Student"),
                                                Text(invoice!.student_name
                                                    .toString()),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const Text("Invoice No."),
                                                Text(invoice!.invoice_id
                                                    .toString()),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const Text("Fees Type"),
                                                Text(invoice!.fees_type
                                                    .toString()),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const Text("Invoice Date"),
                                                Text(FormatedDate.getDate(
                                                    invoice!.invoice_date
                                                        .toString())),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const Text("Due Dates"),
                                                Text(FormatedDate.getDate(
                                                    invoice!.due_date
                                                        .toString())),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                const Text("Status"),
                                                Text(invoice!.invoice_status
                                                    .toString()),
                                              ],
                                            ),
                                            const SizedBox(
                                              height: 5,
                                            ),
                                            invoice!.invoice_status
                                                        .toString() ==
                                                    'paid'
                                                ? Container()
                                                : Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      const Text(
                                                          "Total Paid Amount"),
                                                      Text(invoice!
                                                          .tot_paid_amount
                                                          .toString()),
                                                    ],
                                                  ),
                                            const SizedBox(
                                              height: 15,
                                            ),
                                          ],
                                        ),
                                      ),
                                      const MySeparator(
                                        color: Colors.grey,
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      const Text(
                                        "Items",
                                        style: TextStyle(
                                            fontWeight: FontWeight.w500,
                                            fontSize: 20,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      Padding(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 8.0),
                                        child: ListView.builder(
                                          itemCount: invoice!.items!.length,
                                          shrinkWrap: true,
                                          itemBuilder: (context, index) {
                                            return Padding(
                                              padding:
                                                  const EdgeInsets.symmetric(
                                                      vertical: 8.0),
                                              child: Container(
                                                width: double.infinity,
                                                decoration: BoxDecoration(
                                                    border: Border.all(
                                                        color: Colors.black26,
                                                        width: 3),
                                                    color: Colors.transparent),
                                                padding:
                                                    const EdgeInsets.all(10),
                                                child: Column(
                                                  children: [
                                                    Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Text(
                                                          invoice!.items![index]
                                                              .item_name
                                                              .toString(),
                                                          style:
                                                              const TextStyle(
                                                                  fontSize: 14,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w600,
                                                                  color: Colors
                                                                      .white),
                                                        ),
                                                        Text(
                                                          "Rs. ${invoice!.items![index].rate.toString()}",
                                                          style:
                                                              const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w600,
                                                                  fontSize: 14,
                                                                  color: Colors
                                                                      .white),
                                                        )
                                                      ],
                                                    ),
                                                    const SizedBox(
                                                      height: 10,
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            );
                                          },
                                        ),
                                      ),
                                      invoice!.discount_label
                                                  .toString()
                                                  .isNotEmpty &&
                                              invoice!.discount_label != null
                                          ? Row(
                                              mainAxisAlignment:
                                                  MainAxisAlignment
                                                      .spaceBetween,
                                              children: [
                                                Text(
                                                  invoice!.discount_label
                                                      .toString(),
                                                  style: const TextStyle(
                                                      fontSize: 12,
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      color: Colors.white),
                                                ),
                                                Text(
                                                  "${invoice!.discount_qty.toString()} %",
                                                  style: const TextStyle(
                                                      fontWeight:
                                                          FontWeight.w500,
                                                      fontSize: 12,
                                                      color: Colors.white),
                                                )
                                              ],
                                            )
                                          : Container(),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      const Divider(
                                        thickness: 1,
                                      ),
                                      const SizedBox(
                                        height: 15,
                                      ),
                                      invoice!.invoice_status.toString() ==
                                              'paid'
                                          ? ElevatedButton(
                                              onPressed: () async {
                                                setState(() {
                                                  isLoadingIndicator = true;
                                                });
                                                print("onpressed");
                                                _permissionReady =
                                                    await _checkPermission();
                                                log("_permissionReady $_permissionReady");
                                                if (_permissionReady) {
                                                  await _prepareSaveDir(
                                                      invoice!.url.toString(),
                                                      invoice!.invoice_id
                                                          .toString());
                                                }
                                                log("_permissionReady222 $_permissionReady");
                                              },
                                              style: ElevatedButton.styleFrom(
                                                backgroundColor:
                                                    ColorConstant.btnColor,
                                                minimumSize: Size(
                                                    MediaQuery.of(context)
                                                            .size
                                                            .width /
                                                        1.5,
                                                    50),
                                                shape: RoundedRectangleBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(25),
                                                ),
                                              ),
                                              child: isLoadingIndicator
                                                  ? const CircularProgressIndicator(
                                                      color: Colors.white,
                                                    )
                                                  : const Text(
                                                      "Download Invoice",
                                                      style: TextStyle(
                                                          fontSize: 18,
                                                          fontWeight:
                                                              FontWeight.w700,
                                                          color: Colors.black),
                                                    ),
                                            )
                                          : ElevatedButton(
                                              onPressed: () async {
                                                print("web url>>$webUrl");
                                                setState(() {
                                                  isLoadingIndicator = true;
                                                });

                                                if (webUrl != "") {
                                                  StudentFeesPaymentRequestResponse?
                                                      paymentRequest =
                                                      await context
                                                          .read<
                                                              StudentFinanceProvider>()
                                                          .getPaymentRequest(
                                                              invoice!
                                                                  .invoice_id
                                                                  .toString(),
                                                              webUrl,
                                                              fToast,
                                                              context)
                                                          .then((value) async {
                                                    setState(() {
                                                      isLoadingIndicator =
                                                          false;
                                                    });
                                                    if (value!.status ==
                                                        "success") {
                                                      if (value
                                                              .paymentGateway ==
                                                          "atom") {
                                                        PaymentData
                                                            paymentData =
                                                            value.data!;
                                                        AtomPayInit(
                                                          login: paymentData
                                                              .merchantId!,
                                                          password: paymentData
                                                              .password!,
                                                          prodid: paymentData
                                                              .prodid!,
                                                          txncurr: paymentData
                                                              .txncurr!,
                                                          custacc: paymentData
                                                              .custacc!,
                                                          amount:
                                                              paymentData.amt!,
                                                          txnid: paymentData
                                                              .txnid!,
                                                          requestHashKey:
                                                              paymentData
                                                                  .encRequest!,
                                                          responseHashKey:
                                                              paymentData
                                                                  .encResponse!,
                                                          requestEncryptionKey:
                                                              paymentData
                                                                  .saltRequest!,
                                                          responseDecryptionKey:
                                                              paymentData
                                                                  .saltResponse!,
                                                          mode: paymentData
                                                                  .isLive!
                                                              ? "live"
                                                              : "uat",
                                                          custFirstName:
                                                              paymentData
                                                                  .customerName!,
                                                          email: paymentData
                                                              .email!,
                                                          mobile: paymentData
                                                              .customerMobileNo!,
                                                          udf1: "udf1",
                                                          udf2: "udf2",
                                                          udf3: "udf3",
                                                          udf4: "udf4",
                                                          udf5: "udf5",
                                                          clientcode:
                                                              paymentData
                                                                  .clientcode!,
                                                          mccCode: paymentData
                                                              .merchantId!,
                                                          merchType: 'R',
                                                          custLastName: 'avcd',
                                                          address: 'mumbai',
                                                          context: context,
                                                        );
                                                      } else if (value
                                                              .paymentGateway ==
                                                          "federal") {
                                                        String deviceID =
                                                            ""; // initialize variable

                                                        if (Platform
                                                            .isAndroid) {
                                                          deviceID =
                                                              "AndroidSH2"; // Android-specific deviceId, supported options are "AndroidSH1" & "AndroidSH2"
                                                        } else if (Platform
                                                            .isIOS) {
                                                          deviceID =
                                                              "iOSSH2"; // iOS-specific deviceId, supported options are "iOSSH1" & "iOSSH2"
                                                        }

                                                        var reqJson = {
                                                          "features": {
                                                            "enableAbortResponse":
                                                                value
                                                                    .federal!
                                                                    .features!
                                                                    .enableAbortResponse,
                                                            "enableExpressPay":
                                                                value
                                                                    .federal!
                                                                    .features!
                                                                    .enableExpressPay,
                                                            "enableInstrumentDeRegistration":
                                                                value
                                                                    .federal!
                                                                    .features!
                                                                    .enableInstrumentDeRegistration,
                                                            "enableMerTxnDetails":
                                                                value
                                                                    .federal!
                                                                    .features!
                                                                    .enableMerTxnDetails
                                                          },
                                                          "consumerData": {
                                                            "deviceId":
                                                                deviceID,
                                                            "token": value
                                                                .federal!
                                                                .consumerData!
                                                                .token,
                                                            "paymentMode": value
                                                                .federal!
                                                                .consumerData!
                                                                .paymentMode,
                                                            "merchantLogoUrl": value
                                                                .federal!
                                                                .consumerData!
                                                                .merchantLogoUrl,
                                                            //provided merchant logo will be displayed
                                                            "merchantId": value
                                                                .federal!
                                                                .consumerData!
                                                                .merchantId,
                                                            "currency": value
                                                                .federal!
                                                                .consumerData!
                                                                .currency,
                                                            "consumerId": value
                                                                .federal!
                                                                .consumerData!
                                                                .consumerId,
                                                            "consumerMobileNo": value
                                                                .federal!
                                                                .consumerData!
                                                                .consumerMobileNo,
                                                            "consumerEmailId": value
                                                                .federal!
                                                                .consumerData!
                                                                .consumerEmailId,
                                                            "txnId": value
                                                                .federal!
                                                                .consumerData!
                                                                .txnId,
                                                            //Unique merchant transaction ID
                                                            "items": [
                                                              {
                                                                "itemId": value
                                                                    .federal!
                                                                    .consumerData!
                                                                    .items![0]
                                                                    .itemId!,
                                                                "amount": value
                                                                    .federal!
                                                                    .consumerData!
                                                                    .items![0]
                                                                    .amount!,
                                                                "comAmt": value
                                                                    .federal!
                                                                    .consumerData!
                                                                    .items![0]
                                                                    .comAmt!
                                                              }
                                                            ],
                                                            "customStyle": {
                                                              "PRIMARY_COLOR_CODE": value
                                                                  .federal!
                                                                  .consumerData!
                                                                  .customStyle!
                                                                  .pRIMARYCOLORCODE,
                                                              //merchant primary color code
                                                              "SECONDARY_COLOR_CODE": value
                                                                  .federal!
                                                                  .consumerData!
                                                                  .customStyle!
                                                                  .sECONDARYCOLORCODE,
                                                              //provide merchant's suitable color code
                                                              "BUTTON_COLOR_CODE_1": value
                                                                  .federal!
                                                                  .consumerData!
                                                                  .customStyle!
                                                                  .bUTTONCOLORCODE1,
                                                              //merchant"s button background color code
                                                              "BUTTON_COLOR_CODE_2": value
                                                                  .federal!
                                                                  .consumerData!
                                                                  .customStyle!
                                                                  .bUTTONCOLORCODE2
                                                              //provide merchant's suitable color code for button text
                                                            }
                                                          }
                                                        };

                                                        wlCheckoutFlutter.on(
                                                            WeiplCheckoutFlutter
                                                                .wlResponse,
                                                            handleResponse);
                                                        wlCheckoutFlutter
                                                            .open(reqJson);
                                                      } else if (value
                                                              .paymentGateway ==
                                                          "billdesk") {
                                                        ResponseHandler
                                                            responseHandler =
                                                            SdkResponseHandler(
                                                                flowType: FlowType
                                                                    .payments,
                                                                context:
                                                                    context,
                                                                onPressed: () {
                                                                  setState(() {
                                                                    invoice =
                                                                        null;
                                                                  });
                                                                  getOrganizationSettings();
                                                                  Navigator.pop(
                                                                      context,
                                                                      false);
                                                                });
                                                        SdkLauncher.launchWebView(
                                                            value.billDesk!,
                                                            value
                                                                .billDeskDataNew!,
                                                            context,
                                                            responseHandler);
                                                      } else if (value
                                                              .paymentGateway ==
                                                          "easebuzz") {
                                                        initiateEaseBuzzPayment(
                                                            value.easeBuzz!);
                                                      }
                                                    }
                                                  });
                                                  print(
                                                      "payment response in detail screen>>>$paymentRequest");
                                                } else {
                                                  ToastUtils.showToast(
                                                      "inst_webapplication is empty",
                                                      fToast);
                                                }
                                              },
                                              style: ElevatedButton.styleFrom(
                                                backgroundColor:
                                                    ColorConstant.btnColor,
                                                minimumSize: Size(
                                                    MediaQuery.of(context)
                                                            .size
                                                            .width /
                                                        1.5,
                                                    50),
                                                shape: RoundedRectangleBorder(
                                                  borderRadius:
                                                      BorderRadius.circular(25),
                                                ),
                                              ),
                                              child: isLoadingIndicator
                                                  ? const CircularProgressIndicator(
                                                      color: Colors.white,
                                                    )
                                                  : const Text(
                                                      "Pay Now",
                                                      style: TextStyle(
                                                          fontSize: 18,
                                                          fontWeight:
                                                              FontWeight.w700,
                                                          color: Colors.black),
                                                    ),
                                            ),
                                    ],
                                  ),
                                ),
                                Positioned(
                                  top: -50,
                                  child: Container(
                                    height: 100,
                                    width: 100,
                                    decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(50),
                                        image: DecorationImage(
                                            image: invoice!.invoice_status
                                                        .toString() ==
                                                    'paid'
                                                ? AssetImage(
                                                    ImageConstant.paid_icon,
                                                  )
                                                : AssetImage(
                                                    ImageConstant.unpaid_icon,
                                                  ),
                                            fit: BoxFit.cover,
                                            alignment: Alignment.center)),
                                  ),
                                ),
                                Positioned(
                                  top: 70,
                                  left: -20,
                                  child: Container(
                                    height: 50,
                                    width: 50,
                                    decoration: BoxDecoration(
                                      color: const Color(0xffEFF7FB),
                                      borderRadius: BorderRadius.circular(25),
                                      // image: DecorationImage(image: AssetImage(ImageConstant.paid_icon,),fit: BoxFit.cover,alignment: Alignment.center)
                                    ),
                                    child: const Center(
                                      child: Text(
                                        "data",
                                        style:
                                            TextStyle(color: Color(0xffEFF7FB)),
                                      ),
                                    ),
                                  ),
                                ),
                                Positioned(
                                  top: 70,
                                  right: -20,
                                  child: Container(
                                    height: 50,
                                    width: 50,
                                    decoration: BoxDecoration(
                                      color: const Color(0xffEFF7FB),
                                      borderRadius: BorderRadius.circular(25),
                                      // image: DecorationImage(image: AssetImage(ImageConstant.paid_icon,),fit: BoxFit.cover,alignment: Alignment.center)
                                    ),
                                    child: const Center(
                                      child: Text(
                                        "data",
                                        style:
                                            TextStyle(color: Color(0xffEFF7FB)),
                                      ),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Future<void> _downloadFile(String url, String id) async {
    print("download url>>$url");
    print("iDD>>$id");
    final deviceInfo = await DeviceInfoPlugin().androidInfo;
    if (Platform.isAndroid && deviceInfo.version.sdkInt! < 33) {
      await _getStoragePermission();
    }
    if (Platform.isIOS) {
      await _getStoragePermission();
    }
    try {
      SharedPreferences preferences = await SharedPreferences.getInstance();
      String? token = preferences.getString(ServiceConstant.token);

      Map<String, String> header = {"Authorization": "Bearer $token"};

      Uri uri = Uri.parse(url);

      String fileName =
          "${uri.pathSegments.last.split('.').first}-$id.${uri.pathSegments.last.split('.').last}";
      log("filll $fileName"); //'invoice.pdf';
      Directory? dir;
      if (Platform.isIOS) {
        print("ios");
        dir = await getApplicationDocumentsDirectory();
      } else {
        dir = Directory(_localPath);
        log("dir.path ${dir.path}");
        /*var status = await Permission.storage.status;
        if (status != PermissionStatus.granted) {
          log("status1... Notgranted.....");
          status = await Permission.storage.request();
          log("status1... ${status}");
        }
        var status2 = await Permission.manageExternalStorage.status;
        if (status2 != PermissionStatus.granted) {
          log("status2..Notgranted.");

          status2 = await Permission.storage.request();

          log("status2 ${status2}");
        }

        if (status2.isGranted) {
          const downloadsFolderPath = '/storage/emulated/0/Download/';
          dir = Directory(downloadsFolderPath);
          log("dirddd ${dir.path}");
        }*/
      }
      var dir2 = await getExternalStorageDirectory();
      String path = dir.path;

      final response = await http.get(uri, headers: header);
      log("PATH::: $path");
      final filePath = '${dir.path}/$fileName';
      log("PATH:::filePath $filePath");

      File file = File(filePath);
      // await file.writeAsBytes(response.bodyBytes);

      bool fileExists = await File(filePath).exists();
      print('File saved: $fileExists');
      if (fileExists) {
        const snackBar =
            SnackBar(content: Text('File downloaded successfully!'));
        ScaffoldMessenger.of(context).showSnackBar(snackBar);
        OpenFile.open(filePath);
      }
      // } else {
      //   const snackBar = SnackBar(content: Text('Please try again'));
      //   ScaffoldMessenger.of(context).showSnackBar(snackBar);
      // }
      else {
        await FlutterDownloader.loadTasks();
        try {
          final taskId = await FlutterDownloader.enqueue(
            url: url,
            savedDir: path,
            fileName: fileName,
            headers: header,
            // headers: requestHeaders,
            showNotification: true,
            // show download progress in status bar (for Android)
            openFileFromNotification:
                true, // click on notification to open downloaded file (for Android)
          );
          OpenFile.open(filePath);
        } catch (e) {
          log("catch $e");
        }
        // log("TaskID ${taskId}");

        if (Platform.isIOS) {
          // Check if the file exists in the documents directory
          String filePath = '${dir.path}/$fileName';
          bool fileExists = await File(filePath).exists();
          print('File saved: $fileExists');
          if (fileExists) {
            const snackBar =
                SnackBar(content: Text('File downloaded successfully!'));
            ScaffoldMessenger.of(context).showSnackBar(snackBar);

            OpenFile.open(filePath);
          } else {
            const snackBar = SnackBar(content: Text('Please try again'));
            ScaffoldMessenger.of(context).showSnackBar(snackBar);
          }
        }
      }
      setState(() {
        isLoadingIndicator = false;
      });
    } catch (e, stackTrace) {
      print('Error downloading file: $e');
      print('Stack trace: $stackTrace');
    }
  }

  Future<bool> _checkPermission() async {
    if (Platform.isIOS) {
      return true;
    }

    if (Platform.isAndroid) {
      final info = await DeviceInfoPlugin().androidInfo;
      if (info.version.sdkInt > 28) {
        return true;
      }

      final status = await Permission.storage.status;
      if (status == PermissionStatus.granted) {
        return true;
      }

      final result = await Permission.storage.request();
      return result == PermissionStatus.granted;
    }

    throw StateError('unknown platform');
  }

  Future<void> _prepareSaveDir(url, invoice) async {
    log("_prepareSaveDir,,,,");
    _localPath = (await _getSavedDir())!;
    final savedDir = Directory(_localPath);
    log("_localPath $_localPath");
    await _downloadFile(url, invoice.toString());
    if (!savedDir.existsSync()) {
      log("savedDirexistsSync $_localPath");

      await savedDir.create();
      // _downloadFile(url, invoice.toString());
    }
  }

  Future<String?> _getSavedDir() async {
    log("_getSavedDir");

    String? externalStorageDirPath;

    if (Platform.isAndroid) {
      log("Platform.isAndroid");
      try {
        externalStorageDirPath = await AndroidPathProvider.downloadsPath;
        // Create the infotute directory within the downloads directory
        Directory infotuteDirectory =
            Directory('$externalStorageDirPath/infotute-docs');
        if (!infotuteDirectory.existsSync()) {
          infotuteDirectory.createSync();
        }

        // assign the path of the infotute directory
        externalStorageDirPath = infotuteDirectory.path;
      } catch (err, st) {
        print('failed to get downloads path: $err, $st');

        final directory = await getExternalStorageDirectory();
        externalStorageDirPath = directory?.path;
      }
    } else if (Platform.isIOS) {
      // var dir = (await _dirsOnIOS)[0]; // temporary
      // var dir = (await _dirsOnIOS)[1]; // applicationSupport
      // var dir = (await _dirsOnIOS)[2]; // library
      var dir = (await _dirsOnIOS)[3]; // applicationDocuments
      // var dir = (await _dirsOnIOS)[4]; // downloads

      dir ??= await getApplicationDocumentsDirectory();
      externalStorageDirPath = dir.absolute.path;
    }

    return externalStorageDirPath;
  }

  Future<List<Directory?>> get _dirsOnIOS async {
    final temporary = await getTemporaryDirectory();
    final applicationSupport = await getApplicationSupportDirectory();
    final library = await getLibraryDirectory();
    final applicationDocuments = await getApplicationDocumentsDirectory();
    final downloads = await getDownloadsDirectory();

    final dirs = [
      temporary,
      applicationSupport,
      library,
      applicationDocuments,
      downloads
    ];

    return dirs;
  }

  Future _getStoragePermission() async {
    if (await Permission.storage.request().isGranted) {
    } else if (await Permission.storage.request().isPermanentlyDenied) {
      await openAppSettings();
    } else if (await Permission.storage.request().isDenied) {}
  }

  void getOrganizationSettings() async {
    context
        .read<OrganizationSettingProvider>()
        .getOrganizationSetting(fToast, context)
        .then((value) {
      organizationSettingResponse = value;
      webUrl = organizationSettingResponse!.inst_webapplication.toString();
    });

    context
        .read<StudentFinanceProvider>()
        .getFeesDetail(widget.id, widget.fId, fToast, context)
        .then((value) => {
              setState(() {
                if (value != null) {
                  invoice = value.invoice!;
                }
              })
            });
  }

  void handleResponse(Map<dynamic, dynamic> response) {
    showAlertDialog(context, "Payment gateway Response", "${response["msg"]}");
  }

  void showAlertDialog(BuildContext context, String title, String message) {
    // set up the buttons
    Widget continueButton = ElevatedButton(
      child: const Text("Okay"),
      onPressed: () {
        setState(() {
          invoice = null;
        });
        getOrganizationSettings();
        Navigator.pop(context, false);
      },
    );
    // show the dialog
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          contentPadding: const EdgeInsets.only(left: 25, right: 25),
          title: Center(
              child: Text(message.contains("SUCCESS")
                  ? "Payment Successful"
                  : "Payment Failed")),
          shape: const RoundedRectangleBorder(
              borderRadius: BorderRadius.all(Radius.circular(20.0))),
          /*content: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: <Widget>[
              const SizedBox(
                height: 20,
              ),
              Text(message.contains("SUCCESS")
                  ? "Payment Successful"
                  : "Payment Failed"),
            ],
          ),*/
          actions: [
            continueButton,
          ],
        );
      },
    );
  }


  Future<void> initiateEaseBuzzPayment(EaseBuzz easeBuzz) async {
    String accessKey = easeBuzz.accessKey!;
    String payMode = easeBuzz.env == "prod" ? "production" : "test";
    try {
      // Invoke the method on the platform to initiate payment
      final paymentResponse =
          await _easebuzzFlutterPlugin.payWithEasebuzz(accessKey, payMode);

      setState(() {
        _paymentResponse =
            paymentResponse!["result"].toString(); // Store and display response
      });
      await showDialog(
        context: context,
        builder: (BuildContext context) {
          return AlertDialog(
            contentPadding: const EdgeInsets.only(left: 25, right: 25),
            title: Center(
                child: Text(_paymentResponse == "user_cancelled" || _paymentResponse == "back_pressed" ? "Payment cancelled by user" : (_paymentResponse == "payment_successfull" ? "Payment SuccessFull" : (_paymentResponse == "payment_failed" ? "Payment Failed. Please retry!" : "")))),
            shape: const RoundedRectangleBorder(
                borderRadius: BorderRadius.all(Radius.circular(20.0))),
            actions: [
              ElevatedButton(
                child: const Text("Okay"),
                onPressed: () async {
                  await context
                      .read<
                      StudentFinanceProvider>()
                      .sendFurl(
                      paymentResponse!["payment_response"]["furl"],
                      fToast,
                      context);
                  Navigator.pop(context);
                  setState(() {
                    invoice = null;
                  });
                  getOrganizationSettings();
                },
              ),
            ],
          );
        },
      );
    } on PlatformException catch (e) {
      setState(() {
        _paymentResponse = "Payment failed: ${e.message}";
      });
      showDialog(
        context: context,
        builder: (BuildContext context) {
          return AlertDialog(
            contentPadding: const EdgeInsets.only(left: 25, right: 25),
            title: Center(child: Text(e.message.toString())),
            shape: const RoundedRectangleBorder(
                borderRadius: BorderRadius.all(Radius.circular(20.0))),
            actions: [
              ElevatedButton(
                child: const Text("Okay"),
                onPressed: () async {
                  setState(() {
                    invoice = null;
                  });
                  getOrganizationSettings();
                  Navigator.pop(context, false);
                },
              ),
            ],
          );
        },
      );
    }
  }
}

class SdkResponseHandler extends ResponseHandler {
  final FlowType flowType;
  final BuildContext context;
  final VoidCallback onPressed;

  SdkResponseHandler(
      {required this.flowType, required this.context, required this.onPressed});

  // Called when a transaction response is received
  @override
  void onTransactionResponse(TxnInfo txnInfo) {
    // Handle the transaction response here
    print(txnInfo.toString());
    Widget continueButton = ElevatedButton(
      child: const Text("Okay"),
      onPressed: onPressed,
    );
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          contentPadding: const EdgeInsets.only(left: 25, right: 25),
          title: Center(
              child: Text(!txnInfo.txnInfoMap['isCancelledByUser']
                  ? "Payment Successful"
                  : "Payment Failed")),
          shape: const RoundedRectangleBorder(
              borderRadius: BorderRadius.all(Radius.circular(20.0))),
          actions: [
            continueButton,
          ],
        );
      },
    );
  }

  @override
  void onError(SdkError sdkError) {
    // Handle the error here
    Widget continueButton = ElevatedButton(
      child: const Text("Okay"),
      onPressed: onPressed,
    );
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          contentPadding: const EdgeInsets.only(left: 25, right: 25),
          title: Center(child: Text(sdkError.msg)),
          shape: const RoundedRectangleBorder(
              borderRadius: BorderRadius.all(Radius.circular(20.0))),
          actions: [
            continueButton,
          ],
        );
      },
    );
  }
}
