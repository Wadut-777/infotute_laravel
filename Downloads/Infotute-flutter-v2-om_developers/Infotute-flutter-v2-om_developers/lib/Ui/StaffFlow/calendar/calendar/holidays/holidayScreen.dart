import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/holidays/widget/createHoliday.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/holidays/widget/createHoliday.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/provider/Student/studentCalendarProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../constant/color/colorConstant.dart';

class StaffCalendarHolidayScreen extends StatefulWidget {
  StaffCalendarHolidayScreen({Key? key, required this.edit}) : super(key: key);
  bool edit;

  @override
  State<StaffCalendarHolidayScreen> createState() =>
      _StaffCalendarHolidayScreenState();
}

class _StaffCalendarHolidayScreenState
    extends State<StaffCalendarHolidayScreen> {
  @override
  void initState() {
    super.initState();
  }
  //
  // @override
  // void didChangeDependencies() {
  //   log('StaffCalendarScreen didChangeDependencies');
  //   log('refresh $refresh');
  //
  //   // if (refresh == true) {
  //   // context
  //   //     .read<StudentCalendarProvider>()
  //   //     .getCalendarEvents(finalDate, fToast, context);
  //   // context
  //   //     .read<StudentCalendarProvider>()
  //   //     .getCalendarNotices(finalDate, fToast, context);
  //   // context
  //   //     .read<StudentCalendarProvider>()
  //   //     .getCalendarHolidays(finalDate, fToast, context);
  //   // refresh = false;
  //   // } else {}
  //
  //   super.didChangeDependencies();
  // }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StudentCalendarProvider>();

    return Expanded(
      child: Scaffold(
        body: provider.holidayResponse != null &&
                provider.holidayResponse.toString().isNotEmpty
            ? provider.holidayResponse!.calendar!.length != 0 &&
                    provider.holidayResponse!.calendar.toString().isNotEmpty
                ? ListView.separated(
                    shrinkWrap: true,
                    padding: const EdgeInsets.symmetric(
                        horizontal: 10, vertical: 15),
                    itemBuilder: (context, index) {
                      final holidayData = provider.holidayResponse!.calendar;
                      return Stack(
                        children: [
                          Container(
                            width: double.infinity,
                            padding: const EdgeInsets.symmetric(
                                horizontal: 15, vertical: 25),
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(15),
                              color: const Color(0xffDEEEF7),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  "${FormatedDate.getMonthDate(holidayData![index].holidays![0].start_date.toString())} - ${FormatedDate.getMonthDate(holidayData[index].holidays![0].end_date.toString())}",
                                  style: TextStyle(
                                      fontSize: 20,
                                      fontWeight: FontWeight.w500,
                                      color: Theme.of(context).primaryColor),
                                ),
                                const SizedBox(
                                  height: 10,
                                ),
                                Text(
                                  holidayData[index]
                                      .holidays![0]
                                      .title
                                      .toString(),
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 18,
                                      color: Colors.black),
                                ),
                                const SizedBox(
                                  height: 8,
                                ),
                                Row(
                                  children: [
                                    const Icon(
                                      Icons.circle,
                                      size: 10,
                                      color: Colors.red,
                                    ),
                                    const SizedBox(
                                      width: 5,
                                    ),
                                    Flexible(
                                      child: Text(
                                        holidayData[index]
                                            .holidays![0]
                                            .description
                                            .toString(),
                                        maxLines: 4,
                                        style: const TextStyle(
                                            fontSize: 16,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.grey),
                                      ),
                                    ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                          /*   Positioned(
                        top: 15,
                        right: 0,
                        child: Column(
                          children: [
                            widget.edit ? Row(
                              children: [
                                InkWell(
                                    onTap: (){
                                      print("object");
                                    },
                                    child: Image.asset(ImageConstant.chapter_edit,fit: BoxFit.cover,height: 35,)),
                                const SizedBox(width: 10,),
                                InkWell(
                                    onTap: () {
                                      showDialog(context: context, builder: (context){
                                        return AlertDialog(
                                          title: const Text("Are you sure you want to delete?"),
                                          actions: [
                                            TextButton(onPressed: (){
                                              Navigator.of(context).pop(true);
                                            }, child: const Text("NO"),),
                                            TextButton(onPressed: (){
                                              setState(() {

                                              });
                                            }, child: const Text("Yes"),),
                                          ],
                                        );
                                      });

                                    },
                                    child: Image.asset(ImageConstant.chapter_delete,fit: BoxFit.cover,height: 35,)),
                              ],
                            ) : Container(),
                            const SizedBox(height: 8,),
                           */ /* Container(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 15, vertical: 5),
                              decoration:  BoxDecoration(
                                borderRadius: const BorderRadius.only(
                                  topLeft: Radius.circular(15),
                                  bottomLeft: Radius.circular(15),
                                ),
                                color: Theme.of(context).primaryColor,
                              ),
                              child:  const Text(
                                "View",
                                style: TextStyle(
                                    fontWeight: FontWeight.w500,
                                    fontSize: 14,
                                    color: Colors.white
                                ),
                              ),
                            ),*/ /*
                          ],
                        ),
                      ),*/
                        ],
                      );
                    },
                    separatorBuilder: (context, item) {
                      return const MySeparator(
                        color: Colors.grey,
                      );
                    },
                    itemCount: provider.holidayResponse!.calendar!.length)
                : Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      crossAxisAlignment: CrossAxisAlignment.center,
                      children: [
                        Image.asset(
                          ImageConstant.no_content,
                          height: 150,
                        ),
                        const Text(
                          "No Holiday Available",
                          style: TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w500,
                              color: Colors.grey),
                        ),
                      ],
                    ),
                  )
            : Center(
                child: CustomLoader(),
              ),
        floatingActionButton: FloatingActionButton(
          backgroundColor: const Color(0xff0086C8),
          onPressed: () async {
            await showDialog(
              context: context,
              builder: (BuildContext context) {
                return const StaffCalendarCreateHolidayScreen();
              },
            );
          },
          child: const Icon(
            Icons.add,
            size: 40,
            color: Colors.white,
          ),
        ),
      ),
    );
  }
}
