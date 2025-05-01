import 'package:flutter/material.dart';

import '../../../constant/images/imageConstant.dart';
import '../gridScreen/lms/MarkAndGrade/teacherMarkAndGradeScreen.dart';

class CoScholasticScreen extends StatefulWidget {
  const CoScholasticScreen({super.key,required this.section_id,});

  final String section_id;
  @override
  State<CoScholasticScreen> createState() => _CoScholasticScreenState();
}

class _CoScholasticScreenState extends State<CoScholasticScreen> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text("Co Scholastic",style: TextStyle(color: Colors.white),),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: TeacherMarkAndGradeScreen(
        section_id: widget.section_id,
        subject_id: "",
        subject_name: "",
        isCoScholastic: true,
      ),
    );
  }
}
