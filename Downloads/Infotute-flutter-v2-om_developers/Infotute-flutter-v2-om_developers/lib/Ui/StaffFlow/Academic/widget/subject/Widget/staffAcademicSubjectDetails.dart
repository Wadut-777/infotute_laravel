import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Assignment/TeacherAssignmentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/Discussion/TeacherDiscussionScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/MarkAndGrade/teacherMarkAndGradeScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/flip/chapter/TeacherFlipChapterScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/homework/teacherHomeworkScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/quiz/teacherQuizScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/student/TeacherLmsStudentScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/workshop/teacherWorkshopScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/model/teacherLms.dart';

import '../../../../../../constant/loader/apploader.dart';
import '../../../../../../models/staff/Academic/subjects/AcademicSubjectResponse.dart';

// import '../../../../../../models/Teacher/lms/subject/TeacherSubjectsResponse.dart';

class StaffAcademicSubjectDetailScreen extends StatefulWidget {
  StaffAcademicSubjectDetailScreen(
      {Key? key,
      required this.subjects,
      /*required this.subjects,required this.teacherName,*/ required this.sectionId,
      required this.class_id})
      : super(key: key);
  String sectionId;
  String class_id;
  Subjects subjects;
  // String teacherName;

  @override
  State<StaffAcademicSubjectDetailScreen> createState() =>
      _StaffAcademicSubjectDetailScreenState();
}

class _StaffAcademicSubjectDetailScreenState
    extends State<StaffAcademicSubjectDetailScreen> {
  int selectedIndex = -1;
  String status = '';

  @override
  void initState() {
    status = 'flipClass';
    selectedIndex = 1;
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        // backgroundColor: const Color(0xff0E7DC0),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Color(0xff023751)),
        actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => NotificationScreen(
                            isShow: true,
                          )));
            },
            icon: const Icon(
              Icons.notifications_none_outlined,
              color: Colors.white,
              size: 30,
            ),
          ),
          const SizedBox(
            width: 10,
          ),
        ],
      ),
      body: Column(
        children: [
          Stack(
            children: [
              Container(
                color: Theme.of(context).primaryColor,
                // padding: const EdgeInsets.symmetric(vertical: 10),
                child: Image.asset(
                  ImageConstant.studentBg,
                  fit: BoxFit.cover,
                  height: 150,
                  width: double.infinity,
                ),
              ),
              Positioned(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(15, 10, 10, 10),
                  child: Row(
                    // mainAxisSize: MainAxisSize.min,
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Flexible(
                        flex: 3,
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              widget.subjects.name.toString(),
                              style: const TextStyle(
                                  fontSize: 20,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.white),
                            ),
                            const SizedBox(
                              height: 20,
                            ),
                            Row(
                              children: [
                                Text(
                                  "Teacher :",
                                  style: TextStyle(
                                      fontSize: 16,
                                      fontWeight: FontWeight.w500,
                                      color: ColorConstant.btnColor),
                                ),
                                Text(
                                  widget.subjects.teacher.toString(),
                                  style: const TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.white),
                                  maxLines: 2,
                                ),
                              ],
                            ),
                            const SizedBox(
                              height: 15,
                            ),
                          ],
                        ),
                      ),
                      // SizedBox(width: 5,),
                      Column(
                        mainAxisAlignment: MainAxisAlignment.start,
                        children: [
                          Container(
                            height: 100,
                            width: 100,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(50),
                              color: Colors.grey,
                              image: DecorationImage(
                                  image: NetworkImage(
                                      widget.subjects.subjectImage.toString()),
                                  fit: BoxFit.cover),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ],
          ),
          Expanded(
            child: Padding(
              padding: const EdgeInsets.all(10),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Container(
                    height: 130,
                    width: double.infinity,
                    color: const Color(0xffD5F1F7),
                    padding: const EdgeInsets.symmetric(
                        horizontal: 20, vertical: 25),
                    child: Center(
                      child: ListView.separated(
                        // physics: NeverScrollableScrollPhysics(),
                        shrinkWrap: true,
                        scrollDirection: Axis.horizontal,
                        itemCount: teacherLmsList.length,
                        itemBuilder: (context, index) {
                          return InkWell(
                            onTap: () {
                              setState(() {
                                selectedIndex = index;
                                status = teacherLmsList[index].status;
                              });
                            },
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Image.asset(
                                  teacherLmsList[index].image.toString(),
                                  fit: BoxFit.cover,
                                  height: 50,
                                ),
                                const SizedBox(
                                  height: 5,
                                ),
                                Text(
                                  teacherLmsList[index].name,
                                  style: TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 16,
                                      color: selectedIndex == index
                                          ? Theme.of(context).primaryColor
                                          : Colors.grey),
                                ),
                              ],
                            ),
                          );
                        },
                        separatorBuilder: (BuildContext context, int index) {
                          return const SizedBox(
                            width: 20,
                          );
                        },
                      ),
                    ),
                  ),
                  // const SizedBox(height: 10,),
                  //this place to open listView to onclick screen to status wise like studentLmsList[index].status =='flip' that was second index screen that screen open in this place
                  getData(status),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget getData(String status) {
    if (status == 'discussion') {
      return TeacherDiscussionScreen(
        sectionId: widget.sectionId.toString(),
        subjectId: widget.subjects.id.toString(),
      );
    } else if (status == 'flipClass') {
      return TeacherFlipChapterScreen(
        section_id: widget.sectionId.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'assignment') {
      return TeacherAssignment(
        section_id: widget.sectionId.toString(),
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'hw') {
      return TeacherHomeworkScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'quiz') {
      return TeacherQuizScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
        class_id: widget.class_id,
      );
    } else if (status == 'workshop') {
      return TeacherWorkshopScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'students') {
      return TeacherLmsStudentScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
      );
    } else if (status == 'mark&grade') {
      return TeacherMarkAndGradeScreen(
        section_id: widget.sectionId,
        subject_id: widget.subjects.id.toString(),
        subject_name: widget.subjects.name.toString(),
        isCoScholastic: false,
      );
    } else {
      return Container();
    }
  }
}
