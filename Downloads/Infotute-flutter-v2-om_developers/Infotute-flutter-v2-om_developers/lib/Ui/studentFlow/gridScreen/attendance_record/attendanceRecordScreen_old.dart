/*
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/models/StudentAttendaceRespponse.dart';
import 'package:infotute_app/models/Students.dart';
import 'package:infotute_app/provider/studentAttendanceProvider.dart';
import 'package:intl/intl.dart';



class AttendanceRecordScreen extends StatefulWidget {
   AttendanceRecordScreen({Key? key,required this.students}) : super(key: key);
  Students students;

  @override
  State<AttendanceRecordScreen> createState() => _AttendanceRecordScreenState();
}

class _AttendanceRecordScreenState extends State<AttendanceRecordScreen> {
  StudentAttendanceProvider attendanceProvider = StudentAttendanceProvider();
  late FToast fToast;
  final PageController _pageController = PageController(initialPage: DateTime.now().month - 1);
  int _currentMonthIndex = DateTime.now().month - 1;
  int _currentYear = DateTime.now().year;
  List<Map<String, dynamic>> attendanceList = [];
   StudentAttendanceResponse attendanceResponse = StudentAttendanceResponse();
   List statusData =[];
  DateTime now = DateTime.now();
  String selectedDate = '';
  Color statusColor = Colors.transparent;
  String statusName = 'N/A';
  String statusCode = '';

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
fetchAttendanceInfo();
    super.initState();
  }
  Future<void> fetchAttendanceInfo() async {
    Map? response = await attendanceProvider.getAttendance(
      widget.students.unique_id.toString(),
      "$_currentYear/${_currentMonthIndex + 1}",
      fToast,
      context,
    );

    setState(() {
      attendanceList.clear();
      Map<String, dynamic> attendance = response!['value']['attendance'];
    statusData = response['value']['status'];
     */
/* print("attendance data >> $attendance");
      print("status list>>${statusData}");*//*


      attendance.forEach((key, value) {
        Map<String, dynamic> map = value;
        map['index'] = key;
        attendanceList.add(map);
      });
    });
  }



  @override
  Widget build(BuildContext context) {
    // final provider = context.watch<StudentAttendanceProvider>();
    return  Scaffold(
      appBar: AppBar(
        title: Text(
          '${_getMonthName(_currentMonthIndex)} $_currentYear',
        ),
        bottom: PreferredSize(
          preferredSize: const Size(double.infinity, 30),
          child:  Padding(
            padding: const EdgeInsets.only(bottom: 8.0),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: _buildWeekdayLabels(),
            ),
          ),),
      ),
      body:  Column(
                      children: [
                        Expanded(
                          flex: 1,
                          child: Card(
                            elevation: 3,
                            shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(25)
                            ),
                            child: Padding(
                              padding: const EdgeInsets.fromLTRB(0,15,0,10),
                              child: PageView.builder(
                                controller: _pageController,
                                itemCount: 12,
                                onPageChanged: (index) {
                                  setState(() {

                                    _currentMonthIndex = index;
                                    _currentYear = DateTime
                                        .now()
                                        .year;

                                  });
                                  fetchAttendanceInfo();

                                },
                                itemBuilder: (context, index) {
                                  final monthIndex = index + 1;
                                  final startDate = DateTime(_currentYear, monthIndex, 1);
                                  final endDate = DateTime(_currentYear, monthIndex + 1, 0);
                                  final daysInMonth = endDate.day;
                                  final firstWeekday = startDate.weekday;

                                  return GridView.builder(
                                    gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                                      crossAxisCount: 7,
                                    ),
                                    itemCount: attendanceList.length + firstWeekday,//attendanceList.length + firstWeekday,
                                    itemBuilder: (context, dayIndex) {

                                      if (dayIndex < firstWeekday) {
                                        return Container(); // Empty container for leading empty cells
                                      }
                                      final day = dayIndex - firstWeekday +1;
                                      final date = DateTime(_currentYear, monthIndex, day);


                                      var attendanceData = attendanceList[dayIndex - firstWeekday];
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
                                            selectedDate = DateFormat('dd-MM-yyyy').format(date);
                                            if (statusData != null) {
                                              statusColor = statusData['color'];
                                              statusName = statusData['name'];
                                              statusCode = statusData['code'];
                                            }
                                          });
                                        },
                                        child: Container(
                                          alignment: Alignment.center,
                                          margin: const EdgeInsets.all(4),
                                          decoration:  BoxDecoration(
                                              color:  statusColor,//Color(0xffCDCDCD)

                                          ),
                                          child: Column(
                                            crossAxisAlignment: CrossAxisAlignment.center,
                                            mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                                            children: [
                                              Text(attendanceList[dayIndex - firstWeekday]['in_time'] != null && attendanceList[dayIndex - firstWeekday]['in_time'].toString().isNotEmpty ? FormatedDate.getTime(attendanceList[dayIndex - firstWeekday]['in_time']) : "N/A",style: const TextStyle(fontSize: 8),),
                                               Text(
                                                  "$day",
                                                  style: TextStyle(
                                                    color:isToday?Colors.red: Colors.black,
                                                  ),
                                                ),
                                              Text(attendanceList[dayIndex - firstWeekday]['out_time'] != null && attendanceList[dayIndex - firstWeekday]['out_time'].toString().isNotEmpty ? FormatedDate.getTime(attendanceList[dayIndex - firstWeekday]['out_time']) : "N/A",style: const TextStyle(fontSize: 8),),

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
                        const SizedBox(height: 20,),
                        const Text("OverAll:",style: TextStyle(fontSize: 20,fontWeight: FontWeight.w500,color: Colors.black),),
                        const Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Text("Today's In:",style: TextStyle(fontSize: 20,fontWeight: FontWeight.w500,color: Colors.black),),

                          ],
                        ),
                        const Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Text("Today's Out:",style: TextStyle(fontSize: 20,fontWeight: FontWeight.w500,color: Colors.black),),
                          ],
                        ),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Text("Today's Date:",style: TextStyle(fontSize: 20,fontWeight: FontWeight.w500,color: Colors.black),),
                            const SizedBox(width: 3,),
                            Text(DateFormat('dd-MM-yyyy').format(now),
                              // '${DateTime.now().day} - ${_currentMonthIndex +1} - ${DateTime.now().year}',
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w400,
                              ),
                            ),
                          ],
                        ),
                        if(selectedDate != null && selectedDate.isNotEmpty)
                          Column(
                            children: [
                              Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  const Text("Selected Date:",style: TextStyle(fontSize: 20,fontWeight: FontWeight.w500,color: Colors.black),),
                                  const SizedBox(width: 3,),
                                  Text(
                                    selectedDate,
                                    style: const TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w400,
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(height: 15,),
                              Container(
                                decoration: BoxDecoration(
                                  color: statusColor,
                                  borderRadius: BorderRadius.circular(15)
                                ),
                                child: Padding(
                                  padding: const EdgeInsets.symmetric(vertical: 10,horizontal: 20),
                                  child: Text(statusName,style: const TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                ),
                              ),
                            ],
                          ),


                        const SizedBox(height: 20,),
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
          'color': Color(int.parse(status['status_color'].substring(1), radix: 16) + 0xFF000000),
        };
      }
    }
    return null; // Return null if status id is not found
  }

  List<Widget> _buildWeekdayLabels() {
    final weekdayLabels = ['SUN','MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
    return weekdayLabels
        .map((weekday) => Container(
      alignment: Alignment.center,
      child: Text(
        weekday,
        style: const TextStyle(
            fontWeight: FontWeight.bold,
            color: Colors.white
        ),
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
*/
