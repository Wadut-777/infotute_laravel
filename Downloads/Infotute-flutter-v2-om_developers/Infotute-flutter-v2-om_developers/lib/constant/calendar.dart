import 'package:flutter/material.dart';

class CalendarPage extends StatefulWidget {
  @override
  _CalendarPageState createState() => _CalendarPageState();
}

class _CalendarPageState extends State<CalendarPage> {
  final PageController _pageController = PageController(initialPage: DateTime.now().month - 1);
  int _currentMonthIndex = DateTime.now().month - 1;
  int _currentYear = DateTime.now().year;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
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
      body: Padding(
        padding: const EdgeInsets.fromLTRB(5,15,5,8),
        child: Column(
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
                        itemCount: daysInMonth + firstWeekday,
                        itemBuilder: (context, dayIndex) {
                          if (dayIndex < firstWeekday) {
                            return Container(); // Empty container for leading empty cells
                          }
                          final day = dayIndex - firstWeekday + 1;
                          final date = DateTime(
                              _currentYear, monthIndex, day);

                          return GestureDetector(
                            onTap: () {
                              // Handle day selection here
                              print("daysInMonth>>$daysInMonth");
                              print("firstWeekday>>>$firstWeekday");
                              // print("attendanceList.length>>${attendanceList.length}");
                              print("length>>${daysInMonth + firstWeekday}");
                            },
                            child: Container(
                              alignment: Alignment.center,
                              margin: const EdgeInsets.all(4),
                              decoration: BoxDecoration(
                                shape: BoxShape.circle,
                                color: date == DateTime.now()
                                    ? Colors.blue
                                    : Colors.transparent,
                              ),
                              child: Column(
                                children: [
                                  Container(
                                    height: 40,
                                    width: 40,
                                    decoration: const BoxDecoration(
                                        color: Colors.grey
                                    ),
                                    // padding: EdgeInsets.all(10),
                                    child: Center(
                                      child: Text(
                                        '$day',
                                        style: TextStyle(
                                          color: date == DateTime.now()
                                              ? Colors.white
                                              : Colors.black,
                                        ),
                                      ),
                                    ),
                                  ),
                                  /*Text(
                                DateFormat.E().format(date),
                                style: TextStyle(
                                  color: Colors.grey,
                                  fontSize: 12,
                                ),
                              ),*/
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

          ],
        ),
      ),
    );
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