// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables, unnecessary_string_interpolations

import 'dart:io';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/provider/staff/Home/homeProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

import '../../../../constant/images/imageConstant.dart';
import '../../../../constant/loader/customLoader.dart';
import '../../../../models/staff/Home/Revenues Models/CashPayment.dart';

class StaffHomeDebitCardPayment extends StatefulWidget {
  StaffHomeDebitCardPayment({Key? key, required this.name, required this.date,required this.photo})
      : super(key: key);
  String name;
  String date;
  String photo;

  @override
  State<StaffHomeDebitCardPayment> createState() =>
      _StaffHomeDebitCardPaymentState();
}

class _StaffHomeDebitCardPaymentState extends State<StaffHomeDebitCardPayment> {
  late FToast fToast;

  fetchCashResponse() async {
    CashPaymentResponse? response = await context
        .read<StaffHomeProvider>()
        .getDebitCardPaymentData(fToast, context, widget.date);
    setState(() {});
    return response;
  }

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchCashResponse();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    String date =
        "${DateFormat("dd/MM/yyyy").format(DateTime.parse(widget.date))}";

    return Scaffold(
      body: Column(
        children: [
          Container(
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 180,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                IconButton(
                    onPressed: () {
                      Navigator.of(context).pop(true);
                    },
                    padding: EdgeInsets.zero,
                    icon: Platform.isAndroid
                        ? const Icon(
                            Icons.arrow_back,
                            size: 25,
                            color: Colors.white,
                          )
                        : const Icon(
                            Icons.arrow_back_ios_new,
                            size: 25,
                            color: Colors.white,
                          )),
                Padding(
                  padding:
                      const EdgeInsets.symmetric(vertical: 15, horizontal: 20),
                  child: Row(
                    children: [
                      Container(
                        height: 80,
                        width: 80,
                        decoration: BoxDecoration(
                          borderRadius: BorderRadius.circular(40),
                          // color: Colors.grey,
                          border: Border.all(color: Colors.white, width: 2),
                           image: widget.photo
                               .toString()
                               .isNotEmpty
                               ? DecorationImage(
                               image: NetworkImage(
                                   widget.photo),
                               fit: BoxFit.cover,
                               alignment:
                               Alignment.center)
                               : DecorationImage(
                              image: AssetImage(ImageConstant.teacher),
                              fit: BoxFit.cover,
                              alignment: Alignment.centerLeft),
                        ),
                      ),
                      const SizedBox(
                        width: 10,
                      ),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            "Hello",
                            style: TextStyle(
                                fontSize: 18,
                                fontWeight: FontWeight.w500,
                                color: Colors.white),
                          ),
                          SizedBox(height: 5),
                          Text(
                            widget.name,
                            style: TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.w600,
                                color: Colors.white),
                          ),
                          const SizedBox(height: 10),
                          Text(
                            "Date: $date",
                            style: TextStyle(
                                fontWeight: FontWeight.w400,
                                fontSize: 14,
                                color: Colors.white),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          Consumer<StaffHomeProvider>(
            builder: (BuildContext context, value, Widget? child) {
              final cashPaymentResponse = value.cashPaymentResponse;

              return cashPaymentResponse != null &&
                      cashPaymentResponse.toString().isNotEmpty
                  ? cashPaymentResponse.financeDetails != null &&
                          cashPaymentResponse.financeDetails.isNotEmpty
                      ? Expanded(
                          child: ListView.separated(
                              itemBuilder: (context, index) {
                                var cashData =
                                    cashPaymentResponse.financeDetails[index];
                                return Card(
                                  margin: EdgeInsets.all(10),
                                  child: Padding(
                                    padding: const EdgeInsets.only(
                                        left: 15, bottom: 15, top: 15),
                                    child: Row(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Container(
                                          height: 60,
                                          width: 60,
                                          decoration: BoxDecoration(
                                              borderRadius:
                                                  BorderRadius.circular(30),
                                              image: cashData.image != null &&
                                                      cashData.image
                                                          .toString()
                                                          .isNotEmpty
                                                  ? DecorationImage(
                                                      image: NetworkImage(
                                                          cashData.image
                                                              .toString()),
                                                      fit: BoxFit.cover)
                                                  : DecorationImage(
                                                      image: AssetImage(
                                                          ImageConstant
                                                              .student),
                                                      fit: BoxFit.cover)),
                                        ),
                                        SizedBox(width: 15),
                                        Expanded(
                                          child: Column(
                                            crossAxisAlignment:
                                                CrossAxisAlignment.start,
                                            children: [
                                              Row(
                                                children: [
                                                  Text(
                                                    cashData.userName
                                                        .toString(),
                                                    style: TextStyle(
                                                        fontSize: 18,
                                                        fontWeight:
                                                            FontWeight.w600,
                                                        color: Colors.black),
                                                  ),
                                                  Spacer(),
                                                  Container(
                                                    alignment: Alignment.center,
                                                    height: 30,
                                                    width: 90,
                                                    decoration: BoxDecoration(
                                                      color: Colors.blue,
                                                      boxShadow: [
                                                        BoxShadow(
                                                          color: Colors.black
                                                              .withOpacity(0.5),
                                                          blurRadius: 2,
                                                        ),
                                                      ],
                                                      borderRadius:
                                                          BorderRadius.only(
                                                        topLeft:
                                                            Radius.circular(30),
                                                        bottomLeft:
                                                            Radius.circular(30),
                                                      ),
                                                    ),
                                                    child: Text(
                                                      "\u{20B9} ${cashData.paidAmount}",
                                                      style: TextStyle(
                                                          color: Colors.white),
                                                    ),
                                                  )
                                                ],
                                              ),
                                              SizedBox(
                                                height: 8,
                                              ),
                                              Row(
                                                mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                children: [
                                                  Text(
                                                    "Unique Id: ${cashData.uniqueId.toString()}",
                                                    style: TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.blue
                                                            .withOpacity(0.7)),
                                                  ),
                                                  Text(
                                                    "Invoice Id: ${cashData.invoiceId.toString()}",
                                                    style: TextStyle(
                                                        fontSize: 14,
                                                        fontWeight:
                                                            FontWeight.w500,
                                                        color: Colors.blue
                                                            .withOpacity(0.7)),
                                                  ),
                                                  SizedBox(width: 5),
                                                ],
                                              ),
                                              SizedBox(height: 10),
                                              Text(
                                                "Designation: ${cashData.userType.toString()}",
                                                style: TextStyle(
                                                    fontSize: 14,
                                                    // fontWeight: FontWeight.w500,
                                                    color: Colors.blue
                                                        .withOpacity(0.7)),
                                              ),
                                              SizedBox(
                                                height: 8,
                                              ),
                                            ],
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                );
                              },
                              separatorBuilder: (context, index) {
                                return SizedBox(height: 10);
                              },
                              itemCount:
                                  cashPaymentResponse.financeDetails.length),
                        )
                      : Expanded(
                          child: SizedBox(
                          height: double.infinity,
                          width: double.infinity,
                          child: Center(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  ImageConstant.no_content,
                                  height: 150,
                                ),
                                const Text(
                                  "No Data Available",
                                  style: TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.grey),
                                ),
                              ],
                            ),
                          ),
                        ))
                  : CustomLoader();
            },
          ),
        ],
      ),
    );
  }
}
