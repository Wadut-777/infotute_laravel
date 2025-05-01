import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/result/ExamResultDetailScreen.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/result/HallTicketDetailScreen.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/ParentResponse.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../constant/color/colorConstant.dart';
import '../../../../constant/images/imageConstant.dart';
import '../../../../constant/route/customRoute.dart';
import '../../../../constant/service_constant.dart';
import '../../../../models/Students.dart';
import '../../../../models/Teacher/TeacherResponse.dart';
import '../../../../models/Teacher/lms/markAndGrade/gradeList/GradePeriodsListResponse.dart';
import '../../../../models/student/StudentDashboardResponse.dart';
import '../../../../provider/Student/studentResultProvider.dart';

class ExamResultScreen extends StatefulWidget {
  ExamResultScreen({super.key, required this.students, required this.type});

  // pass students here
  Students students;

  // pass which type is selected i.e, Exam Schedule, HallTicket or Exam Results.
  String type;

  @override
  State<ExamResultScreen> createState() => _ExamResultScreenState();
}

class _ExamResultScreenState extends State<ExamResultScreen> {
  late FToast fToast;
  Map? periodList;
  GradePeriodsListResponse? gradePeriodsListResponse;

  @override
  void initState() {
    // TODO: implement initState
    fToast = FToast();
    fToast.init(context);
    getGradeList();
    super.initState();
  }

  getGradeList() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    String? userType = sharedPreferences.getString(ServiceConstant.userType);
    String? response =
        sharedPreferences.getString(ServiceConstant.selectedStudentSectionId);

    if (userType! != "staff") {
      context
          .read<StudentResultProvider>()
          .getGradePeriodList(response!, fToast, context)
          .then((value) {
        gradePeriodsListResponse =
            GradePeriodsListResponse.fromJson(value as Map<String, dynamic>);
        setState(() {
          periodList = value;
        });
      });
    } else {
      context
          .read<StudentResultProvider>()
          .getGradePeriodListPrinciple(response!, fToast, context)
          .then((value) {
        gradePeriodsListResponse =
            GradePeriodsListResponse.fromJson(value as Map<String, dynamic>);
        setState(() {
          periodList = value;
        });
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      body: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            // width: double.infinity,
            alignment: Alignment.bottomLeft,
            padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
            height: statusBarHeight + 130,
            width: double.infinity,
            decoration: BoxDecoration(
              image: DecorationImage(
                  image: AssetImage(
                    ImageConstant.studentBg,
                  ),
                  fit: BoxFit.cover),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.start,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                IconButton(
                  onPressed: () {
                    Navigator.of(context).pop(true);
                  },
                  icon: Icon(
                    Icons.arrow_back_sharp,
                    color: Colors.white,
                  ),
                ),
                SizedBox(height: 40),
                Padding(
                  padding: const EdgeInsets.only(left: 5),
                  child: Text(
                    "Class: ${widget.students.class_details!.name}    Section: ${widget.students.section_details!.code}",
                    style: TextStyle(fontSize: 15, color: Colors.white),
                  ),
                )
              ],
            ),
          ),
          SizedBox(height: 20),
          periodList == null
              ? CustomLoader()
              : Flexible(
            fit: FlexFit.loose,
                  child: ListView.separated(
                    padding: const EdgeInsets.symmetric(vertical: 10),
                    shrinkWrap: true,
                    itemCount:
                        gradePeriodsListResponse!.gradePeriodList!.length,
                    itemBuilder: (context, index) {
                      final gradeList =
                          gradePeriodsListResponse!.gradePeriodList![index];
                      return InkWell(
                        onTap: () async {
                          if (widget.type == "ExamResults") {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        ExamResultDetailScreen(
                                            gradeId: gradeList.id!,
                                            students: widget.students)));
                          } else if (widget.type == "HallTicket") {
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) =>
                                        HallTicketDetailScreen(
                                            gradeId: gradeList.id!,
                                            students: widget.students)));
                          }
                        },
                        child: Padding(
                          padding: const EdgeInsets.all(8.0),
                          child: Card(
                            color: ColorConstant.cardbg,
                            shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(15)),
                            child: Padding(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 15, vertical: 30),
                              child: Center(
                                  child: Text(
                                gradeList.name.toString(),
                                style: const TextStyle(
                                    fontSize: 20,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.black54),
                              )),
                            ),
                          ),
                        ),
                      );
                    },
                    separatorBuilder: (BuildContext context, int index) {
                      return const SizedBox(
                        height: 15,
                      );
                    },
                  ),
                )
        ],
      ),
    );
  }
}
