// import 'package:flutter/material.dart';
// import 'package:fluttertoast/fluttertoast.dart';
// import 'package:infotute_app/constant/data/staff/staffrepository.dart';
// import 'package:infotute_app/constant/formate_date.dart';
// import 'package:infotute_app/models/Students.dart';
// import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
// import 'package:infotute_app/models/student/StudentAttendaceRespponse.dart';
// import 'package:intl/intl.dart';
//

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/attendance_record/leaveRequest/studentAttendanceLeaveRequest.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Attendance/attendanceLeaveRequest/attendanceLeaveRequest.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/models/Teacher/lms/student/StudentSubjectResponse.dart';
import 'package:infotute_app/provider/Student/studentAttendanceProvider.dart';
import 'package:infotute_app/provider/staff/Academic/staffAcademicProvider.dart';
import 'package:intl/intl.dart';
import 'package:syncfusion_flutter_charts/charts.dart';

class AcademicAttendanceRecordScreen extends StatefulWidget {
  AcademicAttendanceRecordScreen({Key? key, required this.studentList})
      : super(key: key);
  StudentList studentList;

  @override
  State<AcademicAttendanceRecordScreen> createState() =>
      _AcademicAttendanceRecordScreenState();
}

class _AcademicAttendanceRecordScreenState
    extends State<AcademicAttendanceRecordScreen> {
  StaffAcademicProvider attendanceProvider = StaffAcademicProvider();
  late FToast fToast;
  // final PageController _pageController = PageController(initialPage: DateTime.now().month - 1);
  late PageController _pageController;
  int _currentMonthIndex = DateTime.now().month - 1;
  int _currentYear = DateTime.now().year;
  List<Map<String, dynamic>> attendanceList = [];
  // StudentAttendanceResponse attendanceResponse = StudentAttendanceResponse();
  List statusData = [];
  DateTime now = DateTime.now();
  String selectedDate = '';
  Color statusColor = Colors.transparent;
  String statusName = 'N/A';
  String statusCode = '';
  String checkIn = '';
  String checkOut = '';

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    _currentMonthIndex = DateTime.now().month - 1;
    _currentYear = DateTime.now().year;
    _pageController = PageController(
        initialPage: (_currentYear - 2020) * 12 + _currentMonthIndex);
    fetchAttendanceInfo(true);
    super.initState();
  }

  Future<void> fetchAttendanceInfo(bool isFirst) async {
    Map? response =
        await attendanceProvider.getAcademicStudentAttendanceProvider(
      widget.studentList.studentUniqueId.toString(),
      "$_currentYear/${_currentMonthIndex + 1}",
      fToast,
      context,
    );

    setState(
      () {
        attendanceList.clear();
        Map<String, dynamic> attendance = response!['value']['attendance'];
        statusData = response['value']['status'];
        /* print("attendance data >> $attendance");
      print("status list>>${statusData}");*/

        attendance.forEach((key, value) {
          Map<String, dynamic> map = value;
          map['index'] = key;
          attendanceList.add(map);
        });
        if(isFirst) {
          selectedDate = DateFormat('dd-MM-yyyy').format(DateTime.now());
          var statusData = getStatusData(attendanceList[DateTime.now().day - 1]['id']);

          if (statusData != null) {
            statusColor = statusData['color'];
            statusName = statusData['name'];
            statusCode = statusData['code'];
          }
        }
      });
  }

  @override
  Widget build(BuildContext context) {
    // final provider = context.watch<StudentAttendanceProvider>();
    return Scaffold(
      appBar: AppBar(
        title: Text(
          '${_getMonthName(_currentMonthIndex)} $_currentYear',
        ),
        bottom: PreferredSize(
          preferredSize: const Size(double.infinity, 30),
          child: Padding(
            padding: const EdgeInsets.only(bottom: 0),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: _buildWeekdayLabels(),
            ),
          ),
        ),
      ),
      body: Column(
        children: [
          SizedBox(
            height: MediaQuery.of(context).size.height * 1 / 2.6,
            child: Card(
              elevation: 3,
              shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(25)),
              child: Padding(
                padding: const EdgeInsets.fromLTRB(0, 15, 0, 10),
                child: PageView.builder(
                  controller: _pageController,
                  itemCount: (2025 - 2020 + 1) * 12,
                  onPageChanged: (index) {
                    setState(() {
                      _currentMonthIndex = index % 12;
                      _currentYear = 2020 + (index ~/ 12);
                    });
                    fetchAttendanceInfo(false);
                  },
                  itemBuilder: (context, index) {
                    final monthIndex = index % 12;
                    final year = 2020 + (index ~/ 12);
                    final startDate = DateTime(year, monthIndex + 1, 1);
                    final endDate = DateTime(year, monthIndex + 1 + 1, 0);
                    final daysInMonth = endDate.day;
                    final firstWeekday = startDate.weekday;

                    return GridView.builder(
                      gridDelegate:
                          const SliverGridDelegateWithFixedCrossAxisCount(
                        crossAxisCount: 7,
                      ),
                      itemCount: attendanceList.length +
                          firstWeekday, //attendanceList.length + firstWeekday,
                      itemBuilder: (context, dayIndex) {
                        if (dayIndex < firstWeekday) {
                          return Container(); // Empty container for leading empty cells
                        }
                        final day = dayIndex - firstWeekday + 1;
                        final date =
                            DateTime(_currentYear, monthIndex + 1, day);

                        var attendanceData =
                            attendanceList[dayIndex - firstWeekday];
                        var statusId = attendanceData['id'];
                        var statusData = getStatusData(statusId);

                        if (statusData != null) {
                          statusColor = statusData['color'];
                          statusName = statusData['name'];
                          statusCode = statusData['code'];
                        }

                        bool isToday = DateTime.now().year == _currentYear &&
                            DateTime.now().month == monthIndex &&
                            day == DateTime.now().day;

                        return GestureDetector(
                          onTap: () {
                            setState(() {
                              selectedDate =
                                  DateFormat('dd-MM-yyyy').format(date);
                              if (statusData != null) {
                                statusColor = statusData['color'];
                                statusName = statusData['name'];
                                statusCode = statusData['code'];
                                checkIn = attendanceList[dayIndex -
                                                firstWeekday]['in_time'] !=
                                            null &&
                                        attendanceList[dayIndex - firstWeekday]
                                                ['in_time']
                                            .toString()
                                            .isNotEmpty
                                    ? FormatedDate.getTime(
                                        attendanceList[dayIndex - firstWeekday]
                                            ['in_time'])
                                    : "N/A";
                                checkOut = attendanceList[dayIndex -
                                                firstWeekday]['out_time'] !=
                                            null &&
                                        attendanceList[dayIndex - firstWeekday]
                                                ['out_time']
                                            .toString()
                                            .isNotEmpty
                                    ? FormatedDate.getTime(
                                        attendanceList[dayIndex - firstWeekday]
                                            ['out_time'])
                                    : "N/A";
                              }
                            });
                          },
                          child: Container(
                            alignment: Alignment.center,
                            margin: const EdgeInsets.all(4),
                            decoration: BoxDecoration(
                              color: statusColor, //Color(0xffCDCDCD)
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                              children: [
                                Text(
                                  attendanceList[dayIndex - firstWeekday]
                                                  ['in_time'] !=
                                              null &&
                                          attendanceList[dayIndex -
                                                  firstWeekday]['in_time']
                                              .toString()
                                              .isNotEmpty
                                      ? FormatedDate.getTime(attendanceList[
                                          dayIndex - firstWeekday]['in_time'])
                                      : "N/A",
                                  style: const TextStyle(fontSize: 8),
                                ),
                                Text(
                                  "$day",
                                  style: TextStyle(
                                    color: isToday ? Colors.red : Colors.black,
                                  ),
                                ),
                                Text(
                                  attendanceList[dayIndex - firstWeekday]
                                                  ['out_time'] !=
                                              null &&
                                          attendanceList[dayIndex -
                                                  firstWeekday]['out_time']
                                              .toString()
                                              .isNotEmpty
                                      ? FormatedDate.getTime(attendanceList[
                                          dayIndex - firstWeekday]['out_time'])
                                      : "N/A",
                                  style: const TextStyle(fontSize: 8),
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                    );
                  },
                ),
              ),
            ),
          ),
          const SizedBox(
            height: 20,
          ),
          Expanded(
            child: SingleChildScrollView(
              child: Column(
                children: [
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 15),
                    child: Container(
                      decoration: BoxDecoration(
                        color: Colors.grey,
                        borderRadius: BorderRadius.circular(10),
                      ),
                      padding: const EdgeInsets.all(10),
                      child: Column(
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.end,
                            children: [
                              const Text(
                                "Today:",
                                style: TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.black),
                              ),
                              const SizedBox(
                                width: 3,
                              ),
                              Text(
                                DateFormat('dd-MM-yyyy').format(now),
                                // '${DateTime.now().day} - ${_currentMonthIndex +1} - ${DateTime.now().year}',
                                style: const TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.black),
                              ),
                            ],
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          if (selectedDate != null && selectedDate.isNotEmpty)
                            Column(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                const Text(
                                  "Selected Date:",
                                  style: TextStyle(
                                      fontSize: 20,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.black),
                                ),
                                Text(
                                  selectedDate,
                                  style: const TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.black),
                                ),
                              ],
                            ),
                          Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 20),
                            child: Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Image.asset(
                                      ImageConstant.checkIn,
                                      height: 60,
                                      fit: BoxFit.cover,
                                      color: const Color(0xff4A854D),
                                    ),
                                    Text(
                                      checkIn.isNotEmpty ? checkIn : "N/A",
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Color(0xff4A854D)),
                                    ),
                                  ],
                                ),
                                Column(
                                  crossAxisAlignment: CrossAxisAlignment.center,
                                  children: [
                                    Image.asset(
                                      ImageConstant.checkOut,
                                      height: 60,
                                      fit: BoxFit.cover,
                                      color: const Color(0xffE45159),
                                    ),
                                    Text(
                                      checkOut.isNotEmpty ? checkOut : "N/A",
                                      style: const TextStyle(
                                          fontSize: 18,
                                          fontWeight: FontWeight.w500,
                                          color: Color(0xffE45159)),
                                    ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                           InkWell(
                            onTap:  statusName != 'Holiday'
                                ? () async {
                                    await showDialog(
                                      context: context,
                                      builder: (BuildContext context) {
                                        return StudentAttendanceLeaveRequest(
                                          date: selectedDate,
                                          id: widget.studentList.studentUniqueId
                                              .toString(),
                                        );
                                      },
                                    );
                                  }
                                :
                                () {},
                            child: Container(
                              decoration: BoxDecoration(
                                  color: statusColor,
                                  borderRadius: BorderRadius.circular(15)),
                              child: Padding(
                                padding: const EdgeInsets.symmetric(
                                    vertical: 10, horizontal: 20),
                                child: Text(
                                  statusName,
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 18,
                                      color: Colors.black),
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.only(left: 15.0),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.start,
                      children: [
                        Text(
                          '${_getMonthName(_currentMonthIndex)} $_currentYear',
                          style: const TextStyle(
                              fontWeight: FontWeight.bold, fontSize: 20),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(
                    height: 10,
                  ),
                  SizedBox(
                    height: 300,
                    child: SfCircularChart(
                      series: <CircularSeries>[
                        RadialBarSeries<dynamic, String>(
                            dataSource: statusData,
                            trackOpacity: 0.07,
                            cornerStyle: CornerStyle.bothCurve,
                            useSeriesColor: true,
                            radius: '100%',
                            innerRadius: '10%',
                            dataLabelSettings: const DataLabelSettings(
                              // Renders the data label
                              isVisible: true,
                            ),
                            dataLabelMapper: (dynamic data, _) {
                              var totalValue = int.parse(data['total']);
                              var sumTotal = statusData.fold(
                                  0,
                                      (total, item) =>
                                  total + int.parse(item['total']));
                              var percentage = (totalValue / sumTotal) * 100;

                              String formattedPercentage =
                              percentage.toStringAsFixed(2);
                              return "${data['status_name']} ($formattedPercentage %)";
                            },
                            pointColorMapper: (dynamic data, _) {
                              return Color(int.parse(
                                  data['status_color'].replaceAll('#', '0xff')));
                            },
                            xValueMapper: (dynamic data, _) {
                              return data['status_name'];
                            },
                            yValueMapper: (dynamic data, _) {
                              var totalValue = int.parse(data['total']);
                              var sumTotal = statusData.fold(
                                  0,
                                      (total, item) =>
                                  total + int.parse(item['total']));
                              var percentage = (totalValue / sumTotal) * 100;

                              String formattedPercentage =
                              percentage.toStringAsFixed(2);
                              return double.parse(formattedPercentage);
                            })
                      ],
                    ),
                  ),
                  /*SizedBox(
                    height: 160,
                    child: ListView.separated(
                      padding: const EdgeInsets.fromLTRB(20, 20, 10, 0),
                      shrinkWrap: true,
                      scrollDirection: Axis.horizontal,
                      itemBuilder: (context, index) {
                        var totalValue = int.parse(statusData[index]['total']);
                        var sumTotal = statusData.fold(0,
                            (total, item) => total + int.parse(item['total']));
                        var percentage = (totalValue / sumTotal) * 100;

                        var formattedPercentage = percentage.toStringAsFixed(2);
                        *//*String cardColor = statusData[index]['status_color'];

                                      Color? finalCardColor;
                                      try {
                                        finalCardColor = Color(int.parse(cardColor.replaceAll('#', ''), radix: 16));
                                      } catch (e) {
                                        print('Error parsing color: $e');
                                      }*//*

                        return Material(
                          elevation: 2,
                          borderRadius: BorderRadius.circular(10),
                          shadowColor: Colors.black87,
                          child: Container(
                            height: 160,
                            width: 100,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(10),
                              color: Color(int.parse(statusData[index]
                                      ['status_color']
                                  .replaceAll('#', '0xff'))),
                            ),
                            padding: const EdgeInsets.all(10),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Text(
                                  statusData[index]['status_name'],
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 14,
                                      color: Colors.black),
                                ),
                                Chip(label: Text("$formattedPercentage%")),
                                Text(
                                  statusData[index]['status_code'],
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 24,
                                      color: Colors.black),
                                ),
                                const SizedBox(
                                  height: 8,
                                ),
                                Text(
                                  statusData[index]['total'],
                                  style: const TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 14,
                                      color: Colors.black),
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                      separatorBuilder: (BuildContext context, int index) {
                        return const SizedBox(
                          width: 15,
                        );
                      },
                      itemCount: statusData.length,
                    ),
                  ),*/
                ],
              ),
            ),
          ),
          const SizedBox(
            height: 20,
          ),
        ],
      ),
    );
  }

  Map<String, dynamic>? getStatusData(String statusId) {
    for (var status in statusData) {
      if (status['id'] == statusId) {
        return {
          'name': status['status_name'],
          'code': status['status_code'],
          'color': Color(
              int.parse(status['status_color'].substring(1), radix: 16) +
                  0xFF000000),
        };
      }
    }
    return null; // Return null if status id is not found
  }

  List<Widget> _buildWeekdayLabels() {
    final weekdayLabels = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
    return weekdayLabels
        .map((weekday) => Container(
              alignment: Alignment.center,
              child: Text(
                weekday,
                style: const TextStyle(
                    fontWeight: FontWeight.bold, color: Colors.white),
              ),
            ))
        .toList();
  }

  String _getMonthName(int monthIndex) {
    const monthNames = [
      'January',
      'February',
      'March',
      'April',
      'May',
      'June',
      'July',
      'August',
      'September',
      'October',
      'November',
      'December',
    ];
    return monthNames[monthIndex];
  }
}

// class AcademicAcademicAttendanceRecordScreen extends StatefulWidget {
//   AcademicAcademicAttendanceRecordScreen({Key? key, required this.studentList})
//       : super(key: key);
//   StudentList studentList;
//
//   @override
//   State<AcademicAcademicAttendanceRecordScreen> createState() =>
//       _AcademicAcademicAttendanceRecordScreenState();
// }
//
// class _AcademicAcademicAttendanceRecordScreenState
//     extends State<AcademicAcademicAttendanceRecordScreen> {
//   StaffRepository attendanceProvider = StaffRepository();
//   late FToast fToast;
//   final PageController _pageController =
//       PageController(initialPage: DateTime.now().month - 1);
//   int _currentMonthIndex = DateTime.now().month - 1;
//   int _currentYear = DateTime.now().year;
//   List<Map<String, dynamic>> attendanceList = [];
//   StudentAttendanceResponse attendanceResponse = StudentAttendanceResponse();
//   List statusData = [];
//   DateTime now = DateTime.now();
//   String selectedDate = '';
//   Color statusColor = Colors.transparent;
//   String statusName = 'N/A';
//   String statusCode = '';
//
//   @override
//   void initState() {
//     fToast = FToast();
//     fToast.init(context);
//     fetchAttendanceInfo();
//     super.initState();
//   }
//
//   Future<void> fetchAttendanceInfo() async {
//     Map? response = await attendanceProvider.getAcademicStudentAttendance(
//       widget.studentList.studentUniqueId.toString(),
//       "$_currentYear/${_currentMonthIndex + 1}",
//       /*fToast,
//       context,*/
//     );
//
//     setState(() {
//       attendanceList.clear();
//       Map<String, dynamic> attendance = response!['value']['attendance'];
//       statusData = response['value']['status'];
//       print("attendance data >> $attendance");
//       print("status list>>${statusData}");
//
//       attendance.forEach((key, value) {
//         Map<String, dynamic> map = value;
//         map['index'] = key;
//         attendanceList.add(map);
//       });
//     });
//   }
//
//   @override
//   Widget build(BuildContext context) {
//     // final provider = context.watch<StudentAttendanceProvider>();
//     return Scaffold(
//       appBar: AppBar(
//         title: Text(
//           '${_getMonthName(_currentMonthIndex)} $_currentYear',
//         ),
//         bottom: PreferredSize(
//           preferredSize: const Size(double.infinity, 30),
//           child: Padding(
//             padding: const EdgeInsets.only(bottom: 8.0),
//             child: Row(
//               mainAxisAlignment: MainAxisAlignment.spaceEvenly,
//               children: _buildWeekdayLabels(),
//             ),
//           ),
//         ),
//       ),
//       body: Column(
//         children: [
//           Expanded(
//             flex: 1,
//             child: Card(
//               elevation: 3,
//               shape: RoundedRectangleBorder(
//                   borderRadius: BorderRadius.circular(25)),
//               child: Padding(
//                 padding: const EdgeInsets.fromLTRB(0, 15, 0, 10),
//                 child: PageView.builder(
//                   controller: _pageController,
//                   itemCount: 12,
//                   onPageChanged: (index) {
//                     setState(() {
//                       _currentMonthIndex = index;
//                       _currentYear = DateTime.now().year;
//                     });
//                     fetchAttendanceInfo();
//                   },
//                   itemBuilder: (context, index) {
//                     final monthIndex = index + 1;
//                     final startDate = DateTime(_currentYear, monthIndex, 1);
//                     final endDate = DateTime(_currentYear, monthIndex + 1, 0);
//                     final daysInMonth = endDate.day;
//                     final firstWeekday = startDate.weekday;
//
//                     return GridView.builder(
//                       gridDelegate:
//                           const SliverGridDelegateWithFixedCrossAxisCount(
//                         crossAxisCount: 7,
//                       ),
//                       itemCount: attendanceList.length +
//                           firstWeekday, //attendanceList.length + firstWeekday,
//                       itemBuilder: (context, dayIndex) {
//                         if (dayIndex < firstWeekday) {
//                           return Container(); // Empty container for leading empty cells
//                         }
//                         final day = dayIndex - firstWeekday + 1;
//                         final date = DateTime(_currentYear, monthIndex, day);
//
//                         var attendanceData =
//                             attendanceList[dayIndex - firstWeekday];
//                         var statusId = attendanceData['id'];
//                         var statusData = getStatusData(statusId);
//
//                         if (statusData != null) {
//                           statusColor = statusData['color'];
//                           statusName = statusData['name'];
//                           statusCode = statusData['code'];
//                         }
//
//                         bool isToday = DateTime.now().year == _currentYear &&
//                             DateTime.now().month == monthIndex &&
//                             day == DateTime.now().day;
//
//                         return GestureDetector(
//                           onTap: () {
//                             setState(() {
//                               selectedDate =
//                                   DateFormat('dd-MM-yyyy').format(date);
//                               if (statusData != null) {
//                                 statusColor = statusData['color'];
//                                 statusName = statusData['name'];
//                                 statusCode = statusData['code'];
//                               }
//                             });
//                           },
//                           child: Container(
//                             alignment: Alignment.center,
//                             margin: const EdgeInsets.all(4),
//                             decoration: BoxDecoration(
//                               color: statusColor, //Color(0xffCDCDCD)
//                             ),
//                             child: Column(
//                               crossAxisAlignment: CrossAxisAlignment.center,
//                               mainAxisAlignment: MainAxisAlignment.spaceEvenly,
//                               children: [
//                                 Text(
//                                   attendanceList[dayIndex - firstWeekday]
//                                                   ['in_time'] !=
//                                               null &&
//                                           attendanceList[dayIndex -
//                                                   firstWeekday]['in_time']
//                                               .toString()
//                                               .isNotEmpty
//                                       ? FormatedDate.getTime(attendanceList[
//                                           dayIndex - firstWeekday]['in_time'])
//                                       : "N/A",
//                                   style: const TextStyle(fontSize: 8),
//                                 ),
//                                 Text(
//                                   "$day",
//                                   style: TextStyle(
//                                     color: isToday ? Colors.red : Colors.black,
//                                   ),
//                                 ),
//                                 Text(
//                                   attendanceList[dayIndex - firstWeekday]
//                                                   ['out_time'] !=
//                                               null &&
//                                           attendanceList[dayIndex -
//                                                   firstWeekday]['out_time']
//                                               .toString()
//                                               .isNotEmpty
//                                       ? FormatedDate.getTime(attendanceList[
//                                           dayIndex - firstWeekday]['out_time'])
//                                       : "N/A",
//                                   style: const TextStyle(fontSize: 8),
//                                 ),
//                               ],
//                             ),
//                           ),
//                         );
//                       },
//                     );
//                   },
//                 ),
//               ),
//             ),
//           ),
//           const SizedBox(
//             height: 20,
//           ),
//           const Text(
//             "OverAll:",
//             style: TextStyle(
//                 fontSize: 20, fontWeight: FontWeight.w500, color: Colors.black),
//           ),
//           const Row(
//             mainAxisAlignment: MainAxisAlignment.center,
//             children: [
//               Text(
//                 "Today's In:",
//                 style: TextStyle(
//                     fontSize: 20,
//                     fontWeight: FontWeight.w500,
//                     color: Colors.black),
//               ),
//             ],
//           ),
//           const Row(
//             mainAxisAlignment: MainAxisAlignment.center,
//             children: [
//               Text(
//                 "Today's Out:",
//                 style: TextStyle(
//                     fontSize: 20,
//                     fontWeight: FontWeight.w500,
//                     color: Colors.black),
//               ),
//             ],
//           ),
//           Row(
//             mainAxisAlignment: MainAxisAlignment.center,
//             children: [
//               const Text(
//                 "Today's Date:",
//                 style: TextStyle(
//                     fontSize: 20,
//                     fontWeight: FontWeight.w500,
//                     color: Colors.black),
//               ),
//               const SizedBox(
//                 width: 3,
//               ),
//               Text(
//                 DateFormat('dd-MM-yyyy').format(now),
//                 // '${DateTime.now().day} - ${_currentMonthIndex +1} - ${DateTime.now().year}',
//                 style: const TextStyle(
//                   fontSize: 16,
//                   fontWeight: FontWeight.w400,
//                 ),
//               ),
//             ],
//           ),
//           if (selectedDate != null && selectedDate.isNotEmpty)
//             Column(
//               children: [
//                 Row(
//                   mainAxisAlignment: MainAxisAlignment.center,
//                   children: [
//                     const Text(
//                       "Selected Date:",
//                       style: TextStyle(
//                           fontSize: 20,
//                           fontWeight: FontWeight.w500,
//                           color: Colors.black),
//                     ),
//                     const SizedBox(
//                       width: 3,
//                     ),
//                     Text(
//                       selectedDate,
//                       style: const TextStyle(
//                         fontSize: 16,
//                         fontWeight: FontWeight.w400,
//                       ),
//                     ),
//                   ],
//                 ),
//                 const SizedBox(
//                   height: 15,
//                 ),
//                 Container(
//                   decoration: BoxDecoration(
//                       color: statusColor,
//                       borderRadius: BorderRadius.circular(15)),
//                   child: Padding(
//                     padding: const EdgeInsets.symmetric(
//                         vertical: 10, horizontal: 20),
//                     child: Text(
//                       statusName,
//                       style: const TextStyle(
//                           fontWeight: FontWeight.w500,
//                           fontSize: 18,
//                           color: Colors.black),
//                     ),
//                   ),
//                 ),
//               ],
//             ),
//           const SizedBox(
//             height: 20,
//           ),
//         ],
//       ),
//     );
//   }
//
//   Map<String, dynamic>? getStatusData(String statusId) {
//     for (var status in statusData) {
//       if (status['id'] == statusId) {
//         return {
//           'name': status['status_name'],
//           'code': status['status_code'],
//           'color': Color(
//               int.parse(status['status_color'].substring(1), radix: 16) +
//                   0xFF000000),
//         };
//       }
//     }
//     return null; // Return null if status id is not found
//   }
//
//   List<Widget> _buildWeekdayLabels() {
//     final weekdayLabels = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
//     return weekdayLabels
//         .map((weekday) => Container(
//               alignment: Alignment.center,
//               child: Text(
//                 weekday,
//                 style: const TextStyle(
//                     fontWeight: FontWeight.bold, color: Colors.white),
//               ),
//             ))
//         .toList();
//   }
//
//   String _getMonthName(int monthIndex) {
//     const monthNames = [
//       'January',
//       'February',
//       'March',
//       'April',
//       'May',
//       'June',
//       'July',
//       'August',
//       'September',
//       'October',
//       'November',
//       'December',
//     ];
//     return monthNames[monthIndex];
//   }
// }
