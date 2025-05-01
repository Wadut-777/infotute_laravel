// ignore_for_file: prefer_const_constructors

import 'dart:developer';
import 'dart:io';

import 'package:billDeskSDK/sdk.dart';
import 'package:easebuzz_flutter/easebuzz_flutter.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/payment/atompayinit.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/widget/RangeFeesDetail.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/widget/feesDetailScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/FinanceInformation/widget/financeSummeryScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/service_constant.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/student/StudentFinanceResponse.dart';
import 'package:infotute_app/provider/Student/StudentfinanceProvider.dart';
import 'package:infotute_app/provider/parentDashboardProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shimmer_animation/shimmer_animation.dart';
import 'package:badges/badges.dart' as badge;
import 'package:weipl_checkout_flutter/weipl_checkout_flutter.dart';

import '../../../../constant/color/colorConstant.dart';
import '../../../../models/OrganizationSettingResponse.dart';
import '../../../../models/student/StudentFeesPaymentRequestResponse.dart';
import '../../../../provider/organizationSettingProvider.dart';
import 'payment/billDesk.dart';

class FinanceInformationScreen extends StatefulWidget {
  FinanceInformationScreen({Key? key}) : super(key: key);
  static String routeName = 'FinanceInformationScreen';

  // Students students;

  @override
  State<FinanceInformationScreen> createState() =>
      _FinanceInformationScreenState();
}

class _FinanceInformationScreenState extends State<FinanceInformationScreen> {
  late FToast fToast;
  bool isMulti = false;
  Students? _selectedStudent;
  List<Students>? students;
  ParentResponse? parentResponse;
  bool selectMode = false;
  int countMarked = 0;
  List<Invoices> dataListSelected = [];
  WeiplCheckoutFlutter wlCheckoutFlutter = WeiplCheckoutFlutter();
  String webUrl = '';
  OrganizationSettingResponse? organizationSettingResponse;
  int totalSelectedInvoice = 0;
  bool isPaid = true, isUnpaid = true, isRun = true;

  // easebuzz payment parameters
  final _easebuzzFlutterPlugin = EasebuzzFlutter();
  String _paymentResponse = 'No payment response yet';
  List<bool> listCheckBox = [];

  void getOrganizationSettings() async {
    context
        .read<OrganizationSettingProvider>()
        .getOrganizationSetting(fToast, context)
        .then((value) {
      organizationSettingResponse = value;
      webUrl = organizationSettingResponse!.inst_webapplication.toString();
    });
  }

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    getData();
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          students = parentResponse!.students;
          _selectedStudent = students![0];
          // _updateGridScreen();
        });
      }
    });
    getOrganizationSettings();
    setState(() {});
    super.initState();
  }

  Future<ParentResponse?> fetchParentInfo() async {
    ParentResponse? response = await context
        .read<ParentDashboardProvider>()
        .getParentInfo(fToast, context);
    return response;
  }

  void getData() async {
    SharedPreferences preferences = await SharedPreferences.getInstance();
    setState(() {
      if (preferences.getBool(ServiceConstant.multi) != null) {
        isMulti = preferences.getBool(ServiceConstant.multiStudent)!;
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Container(
      height: double.infinity,
      width: double.infinity,
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: _selectedStudent != null && _selectedStudent.toString().isNotEmpty
            ? Padding(
                padding: EdgeInsets.fromLTRB(10, statusBarHeight, 10, 10),
                child: Column(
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
                                  parentResponse!
                                          .parents!.pushNotificationCount !=
                                      null &&
                                  parentResponse!
                                          .parents!.pushNotificationCount !=
                                      "0"
                              ? badge.Badge(
                                  // Use the value of push_notification_count from the parentResponse to set the badge count
                                  badgeContent: Text(
                                    parentResponse!
                                            .parents!.pushNotificationCount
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
                                  position: badge.BadgePosition.topEnd(
                                      top: -8, end: -8),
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
                    Padding(
                      padding: const EdgeInsets.only(left: 10),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  _selectedStudent!
                                      .details!.student_first_name!,
                                  style: TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 20,
                                      color: Colors.white),
                                ),
                                const Text(
                                  "Fees and Invoice",
                                  style: TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 20,
                                      color: Colors.white),
                                ),
                                Row(
                                  children: [
                                    const Text(
                                      "Class:",
                                      style: TextStyle(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w400,
                                          color: Colors.white),
                                    ),
                                    const SizedBox(
                                      width: 3,
                                    ),
                                    Text(
                                      _selectedStudent!.class_details!.name
                                          .toString(),
                                      style: const TextStyle(
                                          fontWeight: FontWeight.w400,
                                          fontSize: 16,
                                          color: Colors.white),
                                    ),
                                    const SizedBox(
                                      width: 10,
                                    ),
                                    const Text(
                                      "Section:",
                                      style: TextStyle(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w400,
                                          color: Colors.white),
                                    ),
                                    const SizedBox(
                                      width: 3,
                                    ),
                                    Text(
                                      _selectedStudent!.section_details!.name
                                          .toString(),
                                      style: const TextStyle(
                                          fontWeight: FontWeight.w400,
                                          fontSize: 16,
                                          color: Colors.white),
                                    ),
                                  ],
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                              ],
                            ),
                          ),
                          Column(
                            children: [
                              if (parentResponse!.students!.length > 1)
                                PopupMenuButton<Students>(
                                  offset: const Offset(0, -15),
                                  onSelected: (student) {
                                    setState(() {
                                      _selectedStudent = student;
                                      isRun = true;
                                    });
                                  },
                                  color: Colors.transparent,
                                  //Theme.of(context).primaryColor,
                                  itemBuilder: (context) {
                                    return students!.map((student) {
                                      return PopupMenuItem<Students>(
                                        value: student,
                                        padding: EdgeInsets.zero,
                                        child: Column(
                                          children: [
                                            Container(
                                              color: Theme.of(context)
                                                  .primaryColor,
                                              child: Row(
                                                children: [
                                                  Padding(
                                                    padding: const EdgeInsets
                                                        .symmetric(
                                                        vertical: 5,
                                                        horizontal: 8),
                                                    child: Container(
                                                      height: 30,
                                                      width: 30,
                                                      decoration: BoxDecoration(
                                                        borderRadius:
                                                            BorderRadius
                                                                .circular(15),
                                                        border: Border.all(
                                                            color: Colors.white,
                                                            width: 1),
                                                        image: student.details!
                                                                        .student_photo
                                                                        .toString() !=
                                                                    null &&
                                                                student.details!
                                                                        .student_photo
                                                                        .toString()
                                                                        .isNotEmpty ==
                                                                    true
                                                            ? DecorationImage(
                                                                image: NetworkImage(student
                                                                    .details!
                                                                    .student_photo
                                                                    .toString()),
                                                                fit: BoxFit
                                                                    .cover,
                                                                alignment:
                                                                    Alignment
                                                                        .center)
                                                            : DecorationImage(
                                                                image:
                                                                    AssetImage(ImageConstant.student.toString()),
                                                                fit: BoxFit.cover),
                                                      ),
                                                    ),
                                                  ),
                                                  Expanded(
                                                    child: Text(
                                                      "${student.details!.student_first_name.toString()[0]} ${student.details!.student_last_name.toString()[0]}",
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.w400,
                                                          fontSize: 18,
                                                          color: Colors.white),
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            const SizedBox(
                                              height: 3,
                                            ),
                                          ],
                                        ),
                                      );
                                    }).toList();
                                  },
                                  child: Container(
                                    height: 35,
                                    width: 100,
                                    decoration: BoxDecoration(
                                      color: Theme.of(context).primaryColor,
                                      borderRadius: BorderRadius.circular(5),
                                    ),
                                    child: Row(
                                      children: [
                                        Padding(
                                          padding: const EdgeInsets.all(5),
                                          child: Container(
                                            height: 25,
                                            width: 25,
                                            decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(12),
                                              border: Border.all(
                                                  color: Colors.white,
                                                  width: 1),
                                              image: _selectedStudent?.details!
                                                              .student_photo
                                                              .toString() !=
                                                          null &&
                                                      _selectedStudent?.details!
                                                              .student_photo
                                                              .toString()
                                                              .isNotEmpty ==
                                                          true
                                                  ? DecorationImage(
                                                      image: NetworkImage(
                                                          _selectedStudent!
                                                              .details!
                                                              .student_photo
                                                              .toString()),
                                                      fit: BoxFit.cover,
                                                      alignment:
                                                          Alignment.center)
                                                  : DecorationImage(
                                                      image: AssetImage(
                                                          ImageConstant.student
                                                              .toString()),
                                                      fit: BoxFit.cover),
                                            ),
                                          ),
                                        ),
                                        Expanded(
                                          child: Text(
                                            "${_selectedStudent?.details!.student_first_name.toString()[0] ?? ''} ${_selectedStudent?.details!.student_last_name.toString()[0] ?? ''}",
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.white),
                                          ),
                                        ),
                                        Container(
                                          width: 2,
                                          color: const Color(0xffe5e5e5),
                                        ),
                                        const Icon(Icons.keyboard_arrow_down,
                                            color: Colors.white),
                                      ],
                                    ),
                                  ),
                                ),
                              InkWell(
                                onTap: () {
                                  setState(() {
                                    isRun = true;
                                  });
                                },
                                child: Column(
                                  children: const [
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
                              )
                            ],
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(
                      height: 25,
                    ),
                    FinanceSummeryScreen(
                        uniq_id: _selectedStudent!.unique_id.toString()),
                    const SizedBox(
                      height: 10,
                    ),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Row(
                          children: [
                            Text("Paid"),
                            Checkbox(
                                value: isPaid,
                                activeColor: const Color(0xff0086C8),
                                onChanged: (bool? value) {
                                  setState(() {
                                    isPaid = value!;
                                  });
                                }),
                            Text("Unpaid"),
                            Checkbox(
                                activeColor: const Color(0xff0086C8),
                                value: isUnpaid,
                                onChanged: (bool? value) {
                                  setState(() {
                                    isUnpaid = value!;
                                  });
                                })
                          ],
                        ),
                        if (dataListSelected.isNotEmpty)
                          ElevatedButton(
                            onPressed: () async {
                              await showDialog(
                                  context: context,
                                  builder: (BuildContext context) {
                                    return Dialog(
                                      backgroundColor: Colors.transparent,
                                      insetPadding: const EdgeInsets.symmetric(
                                          horizontal: 16),
                                      child: Container(
                                        height:
                                            MediaQuery.of(context).size.height *
                                                1 /
                                                1.5,
                                        decoration: BoxDecoration(
                                          borderRadius:
                                              BorderRadius.circular(20),
                                          color: const Color(0xffD6D6D6),
                                        ),
                                        child: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          mainAxisSize: MainAxisSize.min,
                                          children: [
                                            Container(
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    const BorderRadius.only(
                                                  topLeft: Radius.circular(20),
                                                  topRight: Radius.circular(20),
                                                ),
                                                color: Theme.of(context)
                                                    .primaryColor,
                                              ),
                                              padding: const EdgeInsets.all(10),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment.end,
                                                crossAxisAlignment:
                                                    CrossAxisAlignment.center,
                                                children: [
                                                  const Text(
                                                    'Selected Invoices',
                                                    style: TextStyle(
                                                      fontWeight:
                                                          FontWeight.bold,
                                                      fontSize: 22,
                                                      color: Colors.white,
                                                    ),
                                                  ),
                                                  const SizedBox(
                                                    width: 45,
                                                  ),
                                                  // Spacer(),
                                                  IconButton(
                                                    padding: EdgeInsets.zero,
                                                    onPressed: () {
                                                      Navigator.of(context)
                                                          .pop(true);
                                                    },
                                                    icon: const Icon(
                                                      Icons.close,
                                                      color: Colors.white,
                                                    ),
                                                  ),
                                                ],
                                              ),
                                            ),
                                            Flexible(
                                                fit: FlexFit.loose,
                                                child: ListView.builder(
                                                  itemCount:
                                                      dataListSelected.length,
                                                  itemBuilder:
                                                      (context, index) {
                                                    return Padding(
                                                      padding:
                                                          const EdgeInsets.all(
                                                              8.0),
                                                      child: Row(
                                                        mainAxisAlignment:
                                                            MainAxisAlignment
                                                                .spaceBetween,
                                                        children: [
                                                          SizedBox(
                                                              width: 250,
                                                              child: Text(
                                                                  dataListSelected[
                                                                          index]
                                                                      .fees_name
                                                                      .toString())),
                                                          Text(dataListSelected[
                                                                  index]
                                                              .tot_amount
                                                              .toString()),
                                                        ],
                                                      ),
                                                    );
                                                  },
                                                )),
                                            Padding(
                                              padding:
                                                  const EdgeInsets.all(5.0),
                                              child: Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment.center,
                                                children: [
                                                  ElevatedButton(
                                                    onPressed: () async {
                                                      String invoice = "";
                                                      for (Invoices invoices
                                                          in dataListSelected) {
                                                        if (dataListSelected
                                                                .indexOf(
                                                                    invoices) ==
                                                            0) {
                                                          invoice = invoice +
                                                              invoices
                                                                  .invoice_id
                                                                  .toString();
                                                        } else if (dataListSelected
                                                                .last ==
                                                            invoices) {
                                                          invoice =
                                                              "$invoice,${invoices.invoice_id}";
                                                        } else {
                                                          invoice =
                                                              "$invoice,${invoices.invoice_id}";
                                                        }
                                                      }
                                                      if (webUrl != "") {
                                                        StudentFeesPaymentRequestResponse?
                                                            paymentRequest =
                                                            await context
                                                                .read<
                                                                    StudentFinanceProvider>()
                                                                .getPaymentRequestMulti(
                                                                    invoice,
                                                                    webUrl,
                                                                    fToast,
                                                                    context)
                                                                .then(
                                                                    (value) async {
                                                          /* setState(() {
                                                          isLoadingIndicator =
                                                          false;
                                                        });*/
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
                                                                password:
                                                                    paymentData
                                                                        .password!,
                                                                prodid:
                                                                    paymentData
                                                                        .prodid!,
                                                                txncurr:
                                                                    paymentData
                                                                        .txncurr!,
                                                                custacc:
                                                                    paymentData
                                                                        .custacc!,
                                                                amount:
                                                                    paymentData
                                                                        .amt!,
                                                                txnid:
                                                                    paymentData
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
                                                                email:
                                                                    paymentData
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
                                                                custLastName:
                                                                    'avcd',
                                                                address:
                                                                    'mumbai',
                                                                context:
                                                                    context,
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
                                                                  "enableAbortResponse": value
                                                                      .federal!
                                                                      .features!
                                                                      .enableAbortResponse,
                                                                  "enableExpressPay": value
                                                                      .federal!
                                                                      .features!
                                                                      .enableExpressPay,
                                                                  "enableInstrumentDeRegistration": value
                                                                      .federal!
                                                                      .features!
                                                                      .enableInstrumentDeRegistration,
                                                                  "enableMerTxnDetails": value
                                                                      .federal!
                                                                      .features!
                                                                      .enableMerTxnDetails
                                                                },
                                                                "consumerData":
                                                                    {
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
                                                                          .items![
                                                                              0]
                                                                          .itemId!,
                                                                      "amount": value
                                                                          .federal!
                                                                          .consumerData!
                                                                          .items![
                                                                              0]
                                                                          .amount!,
                                                                      "comAmt": value
                                                                          .federal!
                                                                          .consumerData!
                                                                          .items![
                                                                              0]
                                                                          .comAmt!
                                                                    }
                                                                  ],
                                                                  "customStyle":
                                                                      {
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
                                                                  .open(
                                                                      reqJson);
                                                            } else if (value
                                                                    .paymentGateway ==
                                                                "billdesk") {
                                                              ResponseHandler
                                                                  responseHandler =
                                                                  SdkResponseHandler(
                                                                      flowType:
                                                                          FlowType
                                                                              .payments,
                                                                      context:
                                                                          context,
                                                                      onPressed:
                                                                          () {
                                                                        /* setState(() {
                                                                invoice = null;
                                                              });*/
                                                                        // getOrganizationSettings();
                                                                        Navigator.pop(
                                                                            context,
                                                                            false);
                                                                      });
                                                              SdkLauncher.launchWebView(
                                                                  value
                                                                      .billDesk!,
                                                                  value
                                                                      .billDeskDataNew!,
                                                                  context,
                                                                  responseHandler);
                                                            } else if (value
                                                                    .paymentGateway ==
                                                                "easebuzz") {
                                                              initiateEaseBuzzPayment(
                                                                  value
                                                                      .easeBuzz!);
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
                                                    style: ElevatedButton
                                                        .styleFrom(
                                                      backgroundColor:
                                                          ColorConstant
                                                              .btnColor,
                                                      minimumSize: Size(
                                                          MediaQuery.of(context)
                                                                  .size
                                                                  .width /
                                                              1.5,
                                                          50),
                                                      shape:
                                                          RoundedRectangleBorder(
                                                        borderRadius:
                                                            BorderRadius
                                                                .circular(25),
                                                      ),
                                                    ),
                                                    child: /*isLoadingIndicator
                                                      ? const CircularProgressIndicator(
                                                    color: Colors.white,
                                                  )
                                                      :*/
                                                        const Text(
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
                                            )
                                          ],
                                        ),
                                      ),
                                    );
                                  });
                            },
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Theme.of(context).primaryColor,
                              minimumSize: Size(
                                  MediaQuery.of(context).size.width * 0.4, 30),
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(25),
                              ),
                            ),
                            child: Text(
                              "Pay \u{20B9}${totalSelectedInvoice.toString()}",
                              style: TextStyle(
                                  fontSize: 15,
                                  fontWeight: FontWeight.w700,
                                  color: Colors.white),
                            ),
                          ),
                        if (dataListSelected.isEmpty)
                          ElevatedButton(
                            onPressed: () async {
                              setState(() {
                                selectMode = !selectMode;
                              });
                            },
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Theme.of(context).primaryColor,
                              minimumSize: Size(
                                  MediaQuery.of(context).size.width * 0.3, 30),
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(25),
                              ),
                            ),
                            child: Text(
                              selectMode ? "Disable" : "Multi Payment",
                              style: TextStyle(
                                  fontSize: 15,
                                  fontWeight: FontWeight.w700,
                                  color: Colors.white),
                            ),
                          ),
                      ],
                    ),
                    FutureBuilder(
                      future: isRun ? getDataInvoice() : null,
                      builder: (context, snapshot) {
                        if (snapshot.connectionState ==
                            ConnectionState.waiting) {
                          log("connectionState.....");
                          // display a loader while data is being fetched
                          return Center(
                            child: CustomLoader(),
                          );
                        } else if (snapshot.hasError) {
                          // handle error
                          print("Error: ${snapshot.error}");
                          return Center(
                            child: Text(''),
                          );
                        } else {
                          if (snapshot.data != null) {
                            final range = snapshot.data!.range;
                            // final invoiceFinance = snapshot.data!.invoices;
                            final invoiceFinance = isUnpaid && isPaid
                                ? snapshot.data!.invoices
                                : (isUnpaid
                                    ? snapshot.data!.invoices!
                                        .where((element) =>
                                            element.invoice_status == 'unpaid')
                                        .toList()
                                    : (isPaid
                                        ? snapshot.data!.invoices!
                                            .where((element) =>
                                                element.invoice_status ==
                                                'paid')
                                            .toList()
                                        : []));
                            if (listCheckBox.isEmpty) {
                              listCheckBox = List.generate(
                                invoiceFinance!.length,
                                (index) => false,
                              );
                            }
                            if (range != null && range.isNotEmpty) {
                              return Expanded(
                                child: ListView.separated(
                                  shrinkWrap: true,
                                  itemCount: range.length,
                                  itemBuilder: (context, index) {
                                    List<Invoices> invoice = isUnpaid && isPaid
                                        ? range[index].invoices!
                                        : (isUnpaid
                                            ? range[index]
                                                .invoices!
                                                .where((element) =>
                                                    element.invoice_status ==
                                                    'unpaid')
                                                .toList()
                                            : (isPaid
                                                ? range[index]
                                                    .invoices!
                                                    .where((element) =>
                                                        element
                                                            .invoice_status ==
                                                        'paid')
                                                    .toList()
                                                : []));
                                    return Material(
                                      elevation: 3,
                                      shadowColor: Colors.black54,
                                      borderRadius: BorderRadius.circular(15),
                                      child: Container(
                                        width: double.infinity,
                                        decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(15),
                                            color: Colors.white),
                                        child: Column(
                                          children: [
                                            InkWell(
                                              onTap: () async {
                                                if (range[index]
                                                    .invoices!
                                                    .isNotEmpty) {
                                                  var result =
                                                      await Navigator.push(
                                                          context,
                                                          CustomRoute(
                                                              builder: (context) =>
                                                                  RangeFeesDetail(
                                                                    studId: _selectedStudent!
                                                                        .unique_id
                                                                        .toString(),
                                                                    range: range[
                                                                        index],
                                                                    index:
                                                                        index,
                                                                  )));
                                                  if (result) {
                                                    setState(() {
                                                      _selectedStudent = null;
                                                    });
                                                    fetchParentInfo()
                                                        .then((response) {
                                                      if (response != null &&
                                                          response
                                                              .toString()
                                                              .isNotEmpty) {
                                                        setState(() {
                                                          parentResponse =
                                                              response;
                                                          students =
                                                              parentResponse!
                                                                  .students;
                                                          _selectedStudent =
                                                              students![0];
                                                          isRun = true;
                                                          // _updateGridScreen();
                                                        });
                                                      }
                                                    });
                                                  }
                                                }
                                              },
                                              child: Container(
                                                width: double.infinity,
                                                decoration: BoxDecoration(
                                                  borderRadius:
                                                      const BorderRadius.only(
                                                    topRight:
                                                        Radius.circular(15),
                                                    topLeft:
                                                        Radius.circular(15),
                                                  ),
                                                  color: (range[index]
                                                              .tot_paid ==
                                                          range[index]
                                                              .tot_amount)
                                                      ? const Color(0xff7DFE97)
                                                      : const Color(0xffFF718F),
                                                ),
                                                child: Padding(
                                                  padding:
                                                      const EdgeInsets.fromLTRB(
                                                          15, 15, 0, 15),
                                                  child: Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Expanded(
                                                        child: Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .only(
                                                                  left: 10.0),
                                                          child: Center(
                                                            child: Text(
                                                              range[index]
                                                                  .range_name
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontSize: 18,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w600,
                                                                  color: Colors
                                                                      .black),
                                                              maxLines: 2,
                                                              softWrap: true,
                                                              overflow:
                                                                  TextOverflow
                                                                      .ellipsis,
                                                            ),
                                                          ),
                                                        ),
                                                      ),
                                                      Shimmer(
                                                        color: (range[index]
                                                                    .tot_paid ==
                                                                range[index]
                                                                    .tot_amount)
                                                            ? const Color(
                                                                0xff0CC541)
                                                            : const Color(
                                                                0xffF83E5C),
                                                        child: Container(
                                                          padding:
                                                              const EdgeInsets
                                                                  .symmetric(
                                                                  horizontal:
                                                                      25,
                                                                  vertical: 8),
                                                          decoration:
                                                              BoxDecoration(
                                                                  borderRadius:
                                                                      BorderRadius
                                                                          .only(
                                                                    topLeft: Radius
                                                                        .circular(
                                                                            15),
                                                                    bottomLeft:
                                                                        Radius.circular(
                                                                            15),
                                                                  ),
                                                                  color: Colors
                                                                      .white),
                                                          child: Text(
                                                            (range[index]
                                                                        .tot_paid ==
                                                                    range[index]
                                                                        .tot_amount)
                                                                ? "Paid"
                                                                : "Unpaid",
                                                            style: TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w500,
                                                                fontSize: 14,
                                                                color: (range[index]
                                                                            .tot_paid ==
                                                                        range[index]
                                                                            .tot_amount)
                                                                    ? const Color(
                                                                        0xff7DFE97)
                                                                    : const Color(
                                                                        0xffFF718F)),
                                                          ),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                            ),
                                            ExpansionTile(
                                              title: Column(
                                                children: [
                                                  Padding(
                                                      padding: EdgeInsets.only(
                                                          top: 10)),
                                                  Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Text(
                                                        "Total Amount : ${range[index].tot_amount!}",
                                                        style: TextStyle(
                                                            fontSize: 12),
                                                      ),
                                                      Text(
                                                        "Start Date : ${range[index].start_date!}",
                                                        style: TextStyle(
                                                            fontSize: 12),
                                                      ),
                                                    ],
                                                  ),
                                                  Padding(
                                                      padding: EdgeInsets.only(
                                                          top: 10)),
                                                  Row(
                                                    mainAxisAlignment:
                                                        MainAxisAlignment
                                                            .spaceBetween,
                                                    children: [
                                                      Text(
                                                        "Discount : ${range[index].tot_amount!}",
                                                        style: TextStyle(
                                                            fontSize: 12),
                                                      ),
                                                      Text(
                                                        "End Date : ${range[index].start_date!}",
                                                        style: TextStyle(
                                                            fontSize: 12),
                                                      ),
                                                    ],
                                                  )
                                                ],
                                              ),
                                              children: [
                                                invoice.isNotEmpty
                                                    ? SizedBox(
                                                        height: 300,
                                                        child:
                                                            ListView.separated(
                                                          shrinkWrap: true,
                                                          itemCount:
                                                              invoice.length,
                                                          itemBuilder:
                                                              (context, index) {
                                                            return InkWell(
                                                              onTap: () async {
                                                                var result = await Navigator.push(
                                                                    context,
                                                                    CustomRoute(
                                                                        builder: (context) => FeesDetailScreen(
                                                                              id: _selectedStudent!.unique_id.toString(),
                                                                              fId: invoice[index].id.toString(),
                                                                            )));
                                                                if (result) {
                                                                  setState(() {
                                                                    _selectedStudent =
                                                                        null;
                                                                  });
                                                                  fetchParentInfo()
                                                                      .then(
                                                                          (response) {
                                                                    if (response !=
                                                                            null &&
                                                                        response
                                                                            .toString()
                                                                            .isNotEmpty) {
                                                                      setState(
                                                                          () {
                                                                        parentResponse =
                                                                            response;
                                                                        students =
                                                                            parentResponse!.students;
                                                                        _selectedStudent =
                                                                            students![0];
                                                                        isRun =
                                                                            true;
                                                                        // _updateGridScreen();
                                                                      });
                                                                    }
                                                                  });
                                                                }
                                                              },
                                                              child: Material(
                                                                elevation: 3,
                                                                shadowColor:
                                                                    Colors
                                                                        .black54,
                                                                borderRadius:
                                                                    BorderRadius
                                                                        .circular(
                                                                            15),
                                                                child:
                                                                    Container(
                                                                  width: double
                                                                      .infinity,
                                                                  decoration: BoxDecoration(
                                                                      borderRadius:
                                                                          BorderRadius.circular(
                                                                              15),
                                                                      color: Colors
                                                                          .white),
                                                                  child: Column(
                                                                    children: [
                                                                      Container(
                                                                        width: double
                                                                            .infinity,
                                                                        decoration:
                                                                            BoxDecoration(
                                                                          borderRadius:
                                                                              const BorderRadius.only(
                                                                            topRight:
                                                                                Radius.circular(15),
                                                                            topLeft:
                                                                                Radius.circular(15),
                                                                          ),
                                                                          color: invoice[index].invoice_status == 'paid'
                                                                              ? const Color(0xff0CC541)
                                                                              : const Color(0xffF83E5C),
                                                                        ),
                                                                        child:
                                                                            Padding(
                                                                          padding: const EdgeInsets
                                                                              .fromLTRB(
                                                                              15,
                                                                              15,
                                                                              0,
                                                                              15),
                                                                          child:
                                                                              Row(
                                                                            mainAxisAlignment:
                                                                                MainAxisAlignment.spaceBetween,
                                                                            children: [
                                                                              Expanded(
                                                                                child: Text(
                                                                                  invoice[index].fees_name.toString(),
                                                                                  style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: Colors.black),
                                                                                  maxLines: 2,
                                                                                  softWrap: true,
                                                                                  overflow: TextOverflow.ellipsis,
                                                                                ),
                                                                              ),
                                                                              Shimmer(
                                                                                color: invoice[index].invoice_status == 'paid' ? const Color(0xff0CC541) : const Color(0xffF83E5C),
                                                                                child: Container(
                                                                                  padding: const EdgeInsets.symmetric(horizontal: 25, vertical: 8),
                                                                                  decoration: const BoxDecoration(
                                                                                    borderRadius: BorderRadius.only(
                                                                                      topLeft: Radius.circular(15),
                                                                                      bottomLeft: Radius.circular(15),
                                                                                    ),
                                                                                    color: Colors.white,
                                                                                  ),
                                                                                  child: Text(
                                                                                    invoice[index].invoice_status.toString(),
                                                                                    style: TextStyle(fontWeight: FontWeight.w500, fontSize: 14, color: invoice[index].invoice_status == 'paid' ? const Color(0xff0CC541) : const Color(0xffF83E5C)),
                                                                                  ),
                                                                                ),
                                                                              ),
                                                                            ],
                                                                          ),
                                                                        ),
                                                                      ),
                                                                      Padding(
                                                                        padding: const EdgeInsets
                                                                            .fromLTRB(
                                                                            15,
                                                                            10,
                                                                            20,
                                                                            10),
                                                                        child:
                                                                            Row(
                                                                          mainAxisAlignment:
                                                                              MainAxisAlignment.spaceBetween,
                                                                          children: [
                                                                            Text(
                                                                              "Total Fee: ${invoice[index].tot_amount.toString()}",
                                                                              style: const TextStyle(fontSize: 12, color: Colors.black87),
                                                                            ),
                                                                            Text(
                                                                              "Invoice Date: ${invoice[index].invoice_date.toString()}",
                                                                              style: const TextStyle(fontSize: 12, color: Colors.black87),
                                                                            ),
                                                                          ],
                                                                        ),
                                                                      ),
                                                                      Padding(
                                                                        padding: const EdgeInsets
                                                                            .fromLTRB(
                                                                            15,
                                                                            0,
                                                                            20,
                                                                            15),
                                                                        child:
                                                                            Row(
                                                                          mainAxisAlignment:
                                                                              MainAxisAlignment.spaceBetween,
                                                                          children: [
                                                                            Text(
                                                                              "Total Paid Amount: ${invoice[index].tot_paid_amount.toString()}",
                                                                              style: const TextStyle(fontSize: 12, color: Colors.black87),
                                                                            ),
                                                                            Text(
                                                                              "Due Date: ${invoice[index].due_date.toString()}",
                                                                              style: const TextStyle(fontSize: 12, color: Colors.black87),
                                                                            ),
                                                                          ],
                                                                        ),
                                                                      ),
                                                                      invoice[index].invoice_status ==
                                                                              'paid'
                                                                          ? Padding(
                                                                              padding: const EdgeInsets.fromLTRB(15, 0, 20, 15),
                                                                              child: Row(
                                                                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                                                                children: [
                                                                                  Text(
                                                                                    "Payment Date: ${invoice[index].payment!.payment_date.toString()}",
                                                                                    style: const TextStyle(fontSize: 12, color: Colors.black87),
                                                                                  ),
                                                                                  Expanded(
                                                                                      child: Text(
                                                                                    "Payment Method: ${invoice[index].payment!.payment_method.toString()}",
                                                                                    style: const TextStyle(fontSize: 12, color: Colors.black87),
                                                                                    textAlign: TextAlign.end,
                                                                                  )),
                                                                                ],
                                                                              ),
                                                                            )
                                                                          : Container(),
                                                                    ],
                                                                  ),
                                                                ),
                                                              ),
                                                            );
                                                          },
                                                          separatorBuilder:
                                                              (BuildContext
                                                                      context,
                                                                  int index) {
                                                            return const SizedBox(
                                                              height: 15,
                                                            );
                                                          },
                                                        ),
                                                      )
                                                    : Center(
                                                        child: Text(
                                                            "No data available",
                                                            style: TextStyle(
                                                                fontSize: 18,
                                                                color: Colors
                                                                    .red)),
                                                      ),
                                              ],
                                            )
                                          ],
                                        ),
                                      ),
                                    );
                                  },
                                  separatorBuilder:
                                      (BuildContext context, int index) {
                                    return const SizedBox(
                                      height: 15,
                                    );
                                  },
                                ),
                              );
                            } else if (invoiceFinance != null &&
                                invoiceFinance.isNotEmpty) {
                              return Expanded(
                                  child: ListView.separated(
                                shrinkWrap: true,
                                itemCount: invoiceFinance.length,
                                itemBuilder: (context, index) {
                                  return InkWell(
                                    onTap: () async {
                                      // if multi-select mode is true, tap should select List item
                                      if (selectMode) {
                                        if (invoiceFinance[index]
                                                .invoice_status !=
                                            'paid') {
                                          setState(() {
                                            if (dataListSelected.contains(
                                                invoiceFinance[index])) {
                                              dataListSelected.remove(
                                                  invoiceFinance[index]);
                                              totalSelectedInvoice =
                                                  totalSelectedInvoice -
                                                      int.parse(
                                                          invoiceFinance[index]
                                                              .tot_amount);
                                            } else {
                                              dataListSelected
                                                  .add(invoiceFinance[index]);
                                              totalSelectedInvoice =
                                                  totalSelectedInvoice +
                                                      int.parse(
                                                          invoiceFinance[index]
                                                              .tot_amount);
                                            }
                                            countMarked =
                                                dataListSelected.length;
                                          });
                                        }
                                      } else {
                                        // Stop multi-select mode when there's no more selected List item
                                        debugPrint('selectMode STOP');
                                        selectMode = false;
                                        var result = await Navigator.push(
                                            context,
                                            CustomRoute(
                                                builder: (context) =>
                                                    FeesDetailScreen(
                                                      id: _selectedStudent!
                                                          .unique_id
                                                          .toString(),
                                                      fId: invoiceFinance[index]
                                                          .id
                                                          .toString(),
                                                    )));
                                        if (result) {
                                          setState(() {
                                            _selectedStudent = null;
                                          });
                                          fetchParentInfo().then((response) {
                                            if (response != null &&
                                                response
                                                    .toString()
                                                    .isNotEmpty) {
                                              setState(() {
                                                parentResponse = response;
                                                students =
                                                    parentResponse!.students;
                                                _selectedStudent = students![0];
                                                isRun = true;
                                                // _updateGridScreen();
                                              });
                                            }
                                          });
                                        }
                                      }
                                    },
                                    /*onLongPress: () {
                                      if (invoiceFinance[index]
                                              .invoice_status !=
                                          'paid') {
                                        if (!selectMode) {
                                          selectMode = true;
                                        }
                                        setState(() {
                                          if (dataListSelected.contains(
                                              invoiceFinance[index])) {
                                            dataListSelected
                                                .remove(invoiceFinance[index]);
                                          } else {
                                            dataListSelected
                                                .add(invoiceFinance[index]);
                                          }
                                          totalSelectedInvoice =
                                              totalSelectedInvoice +
                                                  int.parse(
                                                      invoiceFinance[index]
                                                          .tot_amount);
                                          countMarked = dataListSelected.length;
                                        });
                                      }
                                    },*/
                                    /* if (selectMode)
                                          SizedBox(
                                            width: 30,
                                            child: invoiceFinance[index]
                                                .invoice_status !=
                                                'paid' ? Checkbox(
                                              activeColor:
                                                  const Color(0xff0086C8),
                                              value: listCheckBox[index],
                                              onChanged: (value) {
                                                setState(() {
                                                  listCheckBox[index] = value!;
                                                    if (dataListSelected
                                                        .contains(
                                                        invoiceFinance[index])) {
                                                      dataListSelected
                                                          .remove(
                                                          invoiceFinance[index]);
                                                      totalSelectedInvoice =
                                                          totalSelectedInvoice -
                                                              int.parse(
                                                                  invoiceFinance[index]
                                                                      .tot_amount);
                                                    } else {
                                                      dataListSelected
                                                          .add(
                                                          invoiceFinance[index]);
                                                      totalSelectedInvoice =
                                                          totalSelectedInvoice +
                                                              int.parse(
                                                                  invoiceFinance[index]
                                                                      .tot_amount);
                                                    }

                                                    countMarked =
                                                        dataListSelected.length;
                                                });
                                              },
                                            ) : Container(),
                                          ),*/
                                    child: Material(
                                      elevation: 3,
                                      shadowColor: Colors.black54,
                                      borderRadius:
                                          BorderRadius.circular(15),
                                      child: Container(
                                        decoration: BoxDecoration(
                                            borderRadius:
                                                BorderRadius.circular(15),
                                            color: Colors.white),
                                        child: Column(
                                          children: [
                                            Container(
                                              decoration: BoxDecoration(
                                                borderRadius:
                                                    const BorderRadius
                                                        .only(
                                                  topRight:
                                                      Radius.circular(15),
                                                  topLeft:
                                                      Radius.circular(15),
                                                ),
                                                color: invoiceFinance[
                                                                index]
                                                            .invoice_status ==
                                                        'paid'
                                                    ? const Color(
                                                        0xff0CC541)
                                                    : const Color(
                                                        0xffF83E5C),
                                              ),
                                              child: Padding(
                                                padding: const EdgeInsets
                                                    .fromLTRB(
                                                    15, 15, 0, 15),
                                                child: Row(
                                                  mainAxisAlignment:
                                                      MainAxisAlignment
                                                          .spaceBetween,
                                                  children: [
                                                    Expanded(
                                                      child: Text(
                                                        invoiceFinance[
                                                                index]
                                                            .fees_name
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 12,
                                                            fontWeight:
                                                                FontWeight
                                                                    .w600,
                                                            color: Colors
                                                                .black),
                                                        maxLines: 2,
                                                        softWrap: true,
                                                        overflow:
                                                            TextOverflow
                                                                .ellipsis,
                                                      ),
                                                    ),
                                                    Shimmer(
                                                      color: invoiceFinance[
                                                                      index]
                                                                  .invoice_status ==
                                                              'paid'
                                                          ? const Color(
                                                              0xff0CC541)
                                                          : const Color(
                                                              0xffF83E5C),
                                                      child: Container(
                                                        padding:
                                                            const EdgeInsets
                                                                .symmetric(
                                                                horizontal:
                                                                    25,
                                                                vertical:
                                                                    8),
                                                        decoration:
                                                            const BoxDecoration(
                                                          borderRadius:
                                                              BorderRadius
                                                                  .only(
                                                            topLeft: Radius
                                                                .circular(
                                                                    15),
                                                            bottomLeft: Radius
                                                                .circular(
                                                                    15),
                                                          ),
                                                          color: Colors
                                                              .white,
                                                        ),
                                                        child: Text(
                                                          invoiceFinance[
                                                                  index]
                                                              .invoice_status
                                                              .toString(),
                                                          style: TextStyle(
                                                              fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                              fontSize:
                                                                  14,
                                                              color: invoiceFinance[index].invoice_status ==
                                                                      'paid'
                                                                  ? const Color(
                                                                      0xff0CC541)
                                                                  : const Color(
                                                                      0xffF83E5C)),
                                                        ),
                                                      ),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ),
                                            Container(
                                              color: dataListSelected
                                                      .contains(
                                                          invoiceFinance[
                                                              index])
                                                  ? Colors.lightBlueAccent
                                                  : Colors.white,
                                              child: Column(
                                                children: [
                                                  Padding(
                                                    padding:
                                                        const EdgeInsets
                                                            .fromLTRB(15,
                                                            10, 20, 10),
                                                    child: Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Text(
                                                          "Total Fee: ${invoiceFinance[index].tot_amount.toString()}",
                                                          style: const TextStyle(
                                                              fontSize:
                                                                  12,
                                                              color: Colors
                                                                  .black87),
                                                        ),
                                                        Text(
                                                          "Invoice Date: ${invoiceFinance[index].invoice_date.toString()}",
                                                          style: const TextStyle(
                                                              fontSize:
                                                                  12,
                                                              color: Colors
                                                                  .black87),
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                  Padding(
                                                    padding:
                                                        const EdgeInsets
                                                            .fromLTRB(15,
                                                            0, 20, 15),
                                                    child: Row(
                                                      mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceBetween,
                                                      children: [
                                                        Text(
                                                          "Total Paid Amount: ${invoiceFinance[index].tot_paid_amount.toString()}",
                                                          style: const TextStyle(
                                                              fontSize:
                                                                  12,
                                                              color: Colors
                                                                  .black87),
                                                        ),
                                                        Text(
                                                          "Due Date: ${invoiceFinance[index].due_date.toString()}",
                                                          style: const TextStyle(
                                                              fontSize:
                                                                  12,
                                                              color: Colors
                                                                  .black87),
                                                        ),
                                                      ],
                                                    ),
                                                  ),
                                                  invoiceFinance[index]
                                                              .invoice_status ==
                                                          'paid'
                                                      ? Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .fromLTRB(
                                                                  15,
                                                                  0,
                                                                  20,
                                                                  15),
                                                          child: Row(
                                                            mainAxisAlignment:
                                                                MainAxisAlignment
                                                                    .spaceBetween,
                                                            children: [
                                                              Text(
                                                                "Payment Date: ${invoiceFinance[index].payment!.payment_date.toString()}",
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        12,
                                                                    color:
                                                                        Colors.black87),
                                                              ),
                                                              Expanded(
                                                                  child:
                                                                      Text(
                                                                "Payment Method: ${invoiceFinance[index].payment!.payment_method.toString()}",
                                                                style: const TextStyle(
                                                                    fontSize:
                                                                        12,
                                                                    color:
                                                                        Colors.black87),
                                                                textAlign:
                                                                    TextAlign
                                                                        .end,
                                                              )),
                                                            ],
                                                          ),
                                                        )
                                                      : Container(),
                                                ],
                                              ),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                  );
                                },
                                separatorBuilder:
                                    (BuildContext context, int index) {
                                  return const SizedBox(
                                    height: 15,
                                  );
                                },
                              ));
                            } else {
                              return Expanded(
                                child: SizedBox(
                                  height: double.infinity,
                                  width: double.infinity,
                                  child: Center(
                                    child: Column(
                                      mainAxisAlignment:
                                          MainAxisAlignment.center,
                                      crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                      children: [
                                        Image.asset(
                                          ImageConstant.no_content,
                                          height: 150,
                                        ),
                                        const Text(
                                          "No Content Available",
                                          style: TextStyle(
                                              fontSize: 14,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.grey),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              );
                            }
                          } else {
                            return Center(
                              child: CustomLoader(),
                            );
                          }
                        }
                      },
                    ),
                  ],
                ),
              )
            : Center(child: CustomLoader()),
      ),
    );
  }

  Future<StudentFinanceResponse?> getDataInvoice() async {
    setState(() {
      isRun = false;
    });
    return context.read<StudentFinanceProvider>().getFeesInvoice(
        _selectedStudent!.unique_id.toString(), fToast, context);
  }

  void handleResponse(Map<dynamic, dynamic> response) {
    showAlertDialog(context, "Payment gateway Response", "${response["msg"]}");
  }

  void showAlertDialog(BuildContext context, String title, String message) {
    // set up the buttons
    Widget continueButton = ElevatedButton(
      child: const Text("Okay"),
      onPressed: () {
        // getOrganizationSettings();
        Navigator.pop(context, false);
        Navigator.pop(context, false);
        setState(() {
          dataListSelected = [];
          totalSelectedInvoice = 0;
          countMarked = 0;
          isRun = true;
        });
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

  Future<void> initiateEaseBuzzPayment(EaseBuzz easebuzz) async {
    String accessKey = easebuzz.accessKey!;
    String payMode = easebuzz.env == "prod" ? "production" : "test";
    try {
      // Invoke the method on the platform to initiate payment
      final paymentResponse =
          await _easebuzzFlutterPlugin.payWithEasebuzz(accessKey, payMode);

      setState(() {
        _paymentResponse =
            paymentResponse!["result"].toString(); // Store and display response
      });
      showDialog(
        context: context,
        builder: (BuildContext context) {
          return AlertDialog(
            contentPadding: const EdgeInsets.only(left: 25, right: 25),
            title: Center(
                child: Text(_paymentResponse == "user_cancelled"
                    ? "Payment cancelled by user"
                    : (_paymentResponse == "payment_successfull"
                        ? "Payment SuccessFull"
                        : (_paymentResponse == "payment_failed"
                            ? "Payment Failed. Please retry!"
                            : "")))),
            shape: const RoundedRectangleBorder(
                borderRadius: BorderRadius.all(Radius.circular(20.0))),
            actions: [
              ElevatedButton(
                child: const Text("Okay"),
                onPressed: () async {
                  // getOrganizationSettings();
                  await context
                      .read<StudentFinanceProvider>()
                      .sendFurl(paymentResponse!["payment_response"]["furl"],
                          fToast, context)
                      .then(
                    (value) {
                      Navigator.pop(context, false);
                      Navigator.pop(context, false);
                      setState(() {
                        dataListSelected = [];
                        totalSelectedInvoice = 0;
                        countMarked = 0;
                        isRun = true;
                      });
                    },
                  );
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
                onPressed: () {
                  // getOrganizationSettings();
                  Navigator.pop(context, false);
                  Navigator.pop(context, false);
                  setState(() {
                    dataListSelected = [];
                    totalSelectedInvoice = 0;
                    countMarked = 0;
                    isRun = true;
                  });
                },
              )
            ],
          );
        },
      );
    }
  }
}
