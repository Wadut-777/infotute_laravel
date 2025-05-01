import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/coscholastic/skill_list.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/MarkAndGrade/studentMarkList/markListScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/lms/markAndGrade/gradeList/GradePeriodsListResponse.dart';
import 'package:infotute_app/provider/teacher/lms/MarkAndGrade/teacherMarkAndGradeProvider.dart';
import 'package:provider/provider.dart';

class TeacherMarkAndGradeScreen extends StatefulWidget {
  TeacherMarkAndGradeScreen(
      {Key? key,
      required this.section_id,
      required this.subject_id,
      required this.subject_name,
      required this.isCoScholastic})
      : super(key: key);
  String section_id;
  String subject_id;
  String subject_name;
  bool isCoScholastic;

  @override
  State<TeacherMarkAndGradeScreen> createState() =>
      _TeacherMarkAndGradeScreenState();
}

class _TeacherMarkAndGradeScreenState extends State<TeacherMarkAndGradeScreen> {
  late FToast fToast;
  GradePeriodsListResponse? gradePeriodsListResponse;
  bool isTeacher = false;
  List<bool> load = [];

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchGradeList();
    super.initState();
  }

  Future<GradePeriodsListResponse?> fetchGradeList() async {
    Map? result = await context
        .read<TeacherMarkAndGradeProvider>()
        .getGradeList(widget.section_id, fToast, context);
    if (kDebugMode) {
      print("result in markGrdae screen>>$result");
    }

    if (!result!['isError']) {
      if (result != null) {
        print("if result is not null");
        gradePeriodsListResponse = GradePeriodsListResponse.fromJson(
            result['value'] as Map<String, dynamic>);
        load = List<bool>.filled(
            gradePeriodsListResponse!.gradePeriodList!.length, false);
        setState(() {});
      }
    } else {
      print("else result null");
      if (result['value'] ==
          'Only Class Teacher of The current session have this access') {
        isTeacher = true;
      }
      setState(() {});
      print("result of gradeList in screen??${result.toString()}");
    }
    return gradePeriodsListResponse;
  }

  Future<Map<String, dynamic>> fetchTestList(String grade_id) async {
    Map? result = await context.read<TeacherMarkAndGradeProvider>().getTestList(
        widget.section_id, widget.subject_id, grade_id, fToast, context);
    if (kDebugMode) {
      print("result in markGrdae screen>>$result");
    }
    Map<String, dynamic> testList = {};
    if (!result!['isError']) {
      if (result != null) {
        print("if result is not null");
        testList = result["value"] as Map<String, dynamic>;
      }
    } else {
      print("else result null");
    }
    return testList;
  }

  @override
  Widget build(BuildContext context) {
    if (gradePeriodsListResponse != null &&
        gradePeriodsListResponse.toString().isNotEmpty) {
      if (gradePeriodsListResponse!.gradePeriodList != null &&
          gradePeriodsListResponse!.gradePeriodList!.isNotEmpty) {
        return ListView.separated(
          padding: const EdgeInsets.symmetric(vertical: 10),
          shrinkWrap: true,
          itemCount: gradePeriodsListResponse!.gradePeriodList!.length,
          itemBuilder: (context, index) {
            final gradeList = gradePeriodsListResponse!.gradePeriodList![index];
            return InkWell(
              onTap: () async {
                if(widget.isCoScholastic){
                  Navigator.push(
                      context,
                      CustomRoute(
                          builder: (context) => SkillList(
                            section_id: widget.section_id,
                            gpId: gradeList.id!,
                            remarkId: gradeList.coRemarkId!,
                            skillName: gradeList.name!,
                          )));
                }else {
                  setState(() {
                    load[index] = true;
                  });
                  await fetchTestList(gradeList.id.toString())
                      .then((value) async {
                    setState(() {
                      load[index] = false;
                    });
                    await showTestDialog(value["assessment_list"],
                        gradeList.id.toString(), gradeList.name.toString());
                  });
                }
              },
              child: Card(
                color: ColorConstant.cardbg,
                shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15)),
                child: Padding(
                  padding:
                      const EdgeInsets.symmetric(horizontal: 15, vertical: 30),
                  child: Center(
                      child: load[index]
                          ? CircularProgressIndicator()
                          : Text(
                              gradeList.name.toString(),
                              style: const TextStyle(
                                  fontSize: 20,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.black54),
                            )),
                ),
              ),
            );
          },
          separatorBuilder: (BuildContext context, int index) {
            return const SizedBox(
              height: 15,
            );
          },
        );
      } else {
        return SizedBox(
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
                  "No MarkAndGrade Available",
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w500,
                    color: Colors.grey,
                  ),
                ),
              ],
            ),
          ),
        );
      }
    } else if (gradePeriodsListResponse == null && isTeacher) {
      return Padding(
        padding: EdgeInsets.symmetric(horizontal: 10),
        child: Center(
          child: Text(
            "Only Class Teacher of The current session have this access",
            style: TextStyle(
              fontSize: 14,
              fontWeight: FontWeight.w500,
              color: Colors.grey,
            ),
            textAlign: TextAlign.center,
          ),
        ),
      );
    } else {
      return Center(
        child: CustomLoader(),
      );
    }
  }

  Future<void> showTestDialog(
      List<dynamic> value, String gradeId, String gradeName) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return Dialog(
          backgroundColor: Colors.transparent,
          insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          child: Container(
            height: MediaQuery.of(context).size.height * 1 / 1.4,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(20),
              color: Colors.white,
            ),
            child: SingleChildScrollView(
              child: Column(
                children: [
                  Container(
                    decoration: BoxDecoration(
                      borderRadius: const BorderRadius.only(
                        topLeft: Radius.circular(20),
                        topRight: Radius.circular(20),
                      ),
                      color: Theme.of(context).primaryColor,
                    ),
                    padding: const EdgeInsets.all(10),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.end,
                      crossAxisAlignment: CrossAxisAlignment.center,
                      children: [
                        const Text(
                          'Assessment',
                          style: TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 22,
                            color: Colors.white,
                          ),
                        ),
                        const SizedBox(
                          width: 55,
                        ),
                        // Spacer(),
                        IconButton(
                          padding: EdgeInsets.zero,
                          onPressed: () {
                            Navigator.of(context).pop(true);
                          },
                          icon: const Icon(
                            Icons.close,
                            color: Colors.white,
                          ),
                        ),
                      ],
                    ),
                  ),
                  Column(
                    children: value.map((item) {
                      return Padding(
                        padding: const EdgeInsets.all(8.0),
                        child: GestureDetector(
                          onTap: () {
                            if (widget.isCoScholastic) {
                            } else {
                              Navigator.pushReplacement(
                                  context,
                                  CustomRoute(
                                      builder: (context) => MarkListScreen(
                                          section_id: widget.section_id,
                                          subject_id: widget.subject_id,
                                          subject_name: widget.subject_name,
                                          grade_id: gradeId,
                                          name: gradeName,
                                          testList: value,
                                          selectedExam: item["name"])));
                            }
                          },
                          child: Container(
                            width: 250,
                            decoration: ShapeDecoration(
                                color: const Color(0xff0086C8),
                                shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(10))),
                            child: Padding(
                              padding: const EdgeInsets.all(12.0),
                              child: Center(
                                  child: Text(
                                item['name'],
                                style: TextStyle(
                                    color: Colors.white,
                                    fontWeight: FontWeight.bold,
                                    fontSize: 15),
                              )),
                            ),
                          ),
                        ),
                      );
                    }).toList(),
                  ),
                ],
              ),
            ),
          ),
        );
      },
    );
  }
/* return gradePeriodsListResponse != null && gradePeriodsListResponse.toString().isNotEmpty ?  gradePeriodsListResponse!.gradePeriodList != null &&
        gradePeriodsListResponse!.gradePeriodList!.isNotEmpty
            ? Expanded(
                child: ListView.separated(
                  shrinkWrap: true,
                  itemCount: gradePeriodsListResponse!.gradePeriodList!.length,
                  itemBuilder: (context,index){
                    final gradeList = gradePeriodsListResponse!.gradePeriodList![index];
                    return Text(gradeList.name.toString());
                  }, separatorBuilder: (BuildContext context, int index) {
                    return SizedBox(height: 15,);
                },
                ),
              ) :Expanded(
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
              Text(
              "No MarkAndGrade Available",
                style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w500,
                    color: Colors.grey),
              ),
            ],
          ),
        ),
      ),
    )
        :gradePeriodsListResponse == null && gradePeriodsListResponse.toString().isEmpty && isTeacher ?  const Expanded(
      child: Padding(
        padding: EdgeInsets.symmetric(horizontal: 10),
        child: Center(
          child: Text("Only Class Teacher of The current session have this access",
            style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w500,
                color: Colors.grey),
            textAlign: TextAlign.center,
          ),
        ),
      ),
    ) :Center(
      child: CustomLoader(),
    );
  }*/
}
