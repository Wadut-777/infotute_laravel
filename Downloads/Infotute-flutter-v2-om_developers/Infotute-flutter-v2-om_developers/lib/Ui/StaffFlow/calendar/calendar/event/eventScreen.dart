import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/StaffFlow/calendar/calendar/event/widget/createEvent.dart';
import 'package:infotute_app/Ui/teachers%20flow/calendar/event/widget/createEvent.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/Student/studentCalendarProvider.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:provider/provider.dart';

class StaffCalendarEventScreen extends StatefulWidget {
  StaffCalendarEventScreen({Key? key, required this.edit, required this.date})
      : super(key: key);
  bool edit;
  String date;

  @override
  State<StaffCalendarEventScreen> createState() =>
      _StaffCalendarEventScreenState();
}

class _StaffCalendarEventScreenState extends State<StaffCalendarEventScreen> {
  late FToast fToast;
  int expandedIndex = -1;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<StudentCalendarProvider>();

    return Expanded(
      child: Scaffold(
        body: provider.eventResponse != null &&
                provider.eventResponse.toString().isNotEmpty
            ? provider.eventResponse!.calendar!.length != 0 &&
                    provider.eventResponse!.calendar.toString().isNotEmpty
                ? ListView.separated(
                    shrinkWrap: true,
                    padding: const EdgeInsets.symmetric(
                        horizontal: 10, vertical: 15),
                    itemBuilder: (context, index) {
                      final calendarData = provider.eventResponse!.calendar;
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
                                  "${FormatedDate.getMonthDate(calendarData![index].events![0].start_date.toString())} - ${FormatedDate.getMonthDate(calendarData[index].events![0].end_date.toString())}",
                                  style: TextStyle(
                                      fontSize: 20,
                                      fontWeight: FontWeight.w500,
                                      color: Theme.of(context).primaryColor),
                                ),
                                const SizedBox(
                                  height: 10,
                                ),
                                Row(
                                  children: [
                                    const Icon(
                                      Icons.watch_later_outlined,
                                      color: Colors.green,
                                      size: 15,
                                    ),
                                    const SizedBox(
                                      width: 3,
                                    ),
                                    Text(
                                      FormatedDate.getTime(calendarData[index]
                                          .events![0]
                                          .start_time
                                          .toString()),
                                      style: const TextStyle(
                                          fontWeight: FontWeight.w500,
                                          color: Colors.black),
                                    ),
                                    const SizedBox(
                                      width: 10,
                                    ),
                                    const Icon(
                                      Icons.watch_later_outlined,
                                      color: Colors.red,
                                      size: 15,
                                    ),
                                    const SizedBox(
                                      width: 3,
                                    ),
                                    Text(
                                      FormatedDate.getTime(calendarData[index]
                                          .events![0]
                                          .end_time
                                          .toString()),
                                      style: const TextStyle(
                                          fontWeight: FontWeight.w500,
                                          color: Colors.black),
                                    ),
                                  ],
                                ),
                                const SizedBox(
                                  height: 10,
                                ),
                                Text(
                                  calendarData[index]
                                      .events![0]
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
                                    Expanded(
                                      child: Text(
                                        calendarData[index]
                                            .events![0]
                                            .description
                                            .toString(),
                                        style: const TextStyle(
                                            fontSize: 12,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.grey),
                                      ),
                                    ),
                                  ],
                                ),
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.end,
                                  children: [
                                    InkWell(
                                      onTap: () {
                                        setState(() {
                                          if (expandedIndex == index) {
                                            expandedIndex =
                                                -1; // Collapse the details if already expanded
                                          } else {
                                            expandedIndex =
                                                index; // Expand the details of the tapped container
                                          }
                                        });
                                      },
                                      child: Container(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 10, vertical: 10),
                                        decoration: BoxDecoration(
                                          borderRadius: const BorderRadius.only(
                                            topLeft: Radius.circular(15),
                                            bottomLeft: Radius.circular(15),
                                          ),
                                          color: Theme.of(context).primaryColor,
                                        ),
                                        child: Text(
                                          expandedIndex == index
                                              ? "Show Less"
                                              : "Show More",
                                          style: const TextStyle(
                                              fontWeight: FontWeight.w400,
                                              fontSize: 14,
                                              color: Colors.white),
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                                const SizedBox(
                                  height: 8,
                                ),
                                if (expandedIndex == index)
                                  Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        children: [
                                          const Text(
                                            "Event Manager :",
                                            style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                                color: Colors.black),
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Text(
                                            calendarData[index]
                                                .events![0]
                                                .organiser
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Row(
                                        children: [
                                          const Text(
                                            "Category :",
                                            style: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w400,
                                                color: Colors.black),
                                          ),
                                          const SizedBox(
                                            width: 5,
                                          ),
                                          Text(
                                            calendarData[index]
                                                .events![0]
                                                .category
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.start,
                                        children: [
                                          Row(
                                            children: [
                                              const Text(
                                                "Min Atendees :",
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(
                                                width: 5,
                                              ),
                                              Text(
                                                calendarData[index]
                                                    .events![0]
                                                    .min_attendees
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 16,
                                                    color: Colors.grey),
                                              ),
                                            ],
                                          ),
                                          const SizedBox(
                                            width: 15,
                                          ),
                                          Row(
                                            children: [
                                              const Text(
                                                "Max Atendees :",
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(
                                                width: 5,
                                              ),
                                              Text(
                                                calendarData[index]
                                                    .events![0]
                                                    .max_attendees
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 16,
                                                    color: Colors.grey),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        height: 10,
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.start,
                                        children: [
                                          Row(
                                            children: [
                                              const Text(
                                                "Event Type :",
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(
                                                width: 5,
                                              ),
                                              Text(
                                                calendarData[index]
                                                    .events![0]
                                                    .event_type
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 16,
                                                    color: Colors.grey),
                                              ),
                                            ],
                                          ),
                                          const SizedBox(
                                            width: 15,
                                          ),
                                          Row(
                                            children: [
                                              const Text(
                                                "Color :",
                                                style: TextStyle(
                                                    fontSize: 16,
                                                    fontWeight: FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                              const SizedBox(
                                                width: 5,
                                              ),
                                              Text(
                                                calendarData[index]
                                                    .events![0]
                                                    .event_color
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontWeight: FontWeight.w400,
                                                    fontSize: 16,
                                                    color: Colors.grey),
                                              ),
                                            ],
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                              ],
                            ),
                          ),
                          Positioned(
                            top: 15,
                            right: 0,
                            child: Column(
                              children: [
                                widget.edit
                                    ? Row(
                                        children: [
                                          InkWell(
                                              onTap: () {
                                                print("object");
                                              },
                                              child: Image.asset(
                                                ImageConstant.chapter_edit,
                                                fit: BoxFit.cover,
                                                height: 35,
                                              )),
                                          const SizedBox(
                                            width: 10,
                                          ),
                                          InkWell(
                                              onTap: () {
                                                showDialog(
                                                    context: context,
                                                    builder: (context) {
                                                      return AlertDialog(
                                                        title: const Text(
                                                            "Are you sure you want to delete?"),
                                                        actions: [
                                                          TextButton(
                                                            onPressed: () {
                                                              Navigator.of(
                                                                      context)
                                                                  .pop(true);
                                                            },
                                                            child: const Text(
                                                                "NO"),
                                                          ),
                                                          TextButton(
                                                            onPressed: () {
                                                              context
                                                                  .read<
                                                                      TeacherCalendarProvider>()
                                                                  .deleteEvent(
                                                                      calendarData[
                                                                              index]
                                                                          .events![
                                                                              0]
                                                                          .id
                                                                          .toString(),
                                                                      fToast,
                                                                      context);
                                                              setState(() {});
                                                            },
                                                            child: const Text(
                                                                "Yes"),
                                                          ),
                                                        ],
                                                      );
                                                    });
                                              },
                                              child: Image.asset(
                                                ImageConstant.chapter_delete,
                                                fit: BoxFit.cover,
                                                height: 35,
                                              )),
                                        ],
                                      )
                                    : Container(),
                                const SizedBox(
                                  height: 8,
                                ),
                                /* Container(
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
                            ),*/
                              ],
                            ),
                          ),
                        ],
                      );
                    },
                    separatorBuilder: (context, item) {
                      return const SizedBox(
                        height: 15,
                      );
                    },
                    itemCount: provider.eventResponse!.calendar!.length)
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
                          "No Event Available",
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
                return StaffCalendarCreateEventScreen(
                  edit: widget.edit,
                  date: widget.date,
                );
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
