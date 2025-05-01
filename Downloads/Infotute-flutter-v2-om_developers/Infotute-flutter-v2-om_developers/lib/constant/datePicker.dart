

import 'package:flutter/material.dart';

class MonthYearPickerDialog extends StatefulWidget {
  @override
  _MonthYearPickerDialogState createState() => _MonthYearPickerDialogState();
}

class _MonthYearPickerDialogState extends State<MonthYearPickerDialog> {
  late int selectedMonth;
  late int selectedYear;

  @override
  void initState() {
    super.initState();
    final now = DateTime.now();
    selectedMonth = now.month;
    selectedYear = now.year;
  }

  void _handleMonthChanged(String? value) {
    if (value != null) {
      setState(() {
        selectedMonth = int.parse(value);
      });
    }
  }

  void _handleYearChanged(String? value) {
    if (value != null) {
      setState(() {
        selectedYear = int.parse(value);
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      title: const Text('Select Month and Year'),
      content: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Row(
            children: [
              const Text('Month:'),
              const SizedBox(width: 10),
              DropdownButton<String>(
                value: selectedMonth.toString(),
                onChanged: _handleMonthChanged,
                items: List<String>.generate(12, (index) => (index + 1).toString())
                    .map<DropdownMenuItem<String>>((String value) {
                  return DropdownMenuItem<String>(
                    value: value,
                    child: Text(value),
                  );
                }).toList(),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Row(
            children: [
              const Text('Year:'),
              const SizedBox(width: 10),
              DropdownButton<String>(
                value: selectedYear.toString(),
                onChanged: _handleYearChanged,
                items: List<String>.generate(10, (index) => (DateTime.now().year + index).toString())
                    .map<DropdownMenuItem<String>>((String value) {
                  return DropdownMenuItem<String>(
                    value: value,
                    child: Text(value),
                  );
                }).toList(),
              ),
            ],
          ),
        ],
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.pop(context),
          child: const Text('Cancel'),
        ),
        TextButton(
          onPressed: () {
            Navigator.pop(context, DateTime(selectedYear, selectedMonth));
          },
          child: const Text('OK'),
        ),
      ],
    );
  }
}

/*Future<DateTime?> showMonthYearPicker(BuildContext context) async {
  return await showDialog<DateTime>(
    context: context,
    builder: (BuildContext context) {
      return MonthYearPickerDialog();
    },
  );
}*/

/*
void _openDatePicker(BuildContext context) async {
  DateTime? pickedDate = await showMonthYearPicker(context);
  if (pickedDate != null) {
    int selectedMonth = pickedDate.month;
    int selectedYear = pickedDate.year;
    // Do something with the selected month and year
  }
}*/
