import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/student/ResultAssessmentRespomse.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';

import '../../../../constant/images/imageConstant.dart';
import '../../../../constant/route/customRoute.dart';
import '../../../../constant/service_constant.dart';
import '../../../../models/Students.dart';
import '../../../../provider/Student/studentResultProvider.dart';
import '../../inbox/widget/attachFile.dart';
import '../leaves/AttachmentView.dart';

class ExamResultDetailScreen extends StatefulWidget {
  ExamResultDetailScreen({super.key, required this.gradeId,required this.students});

  String gradeId;
  // pass students here
  Students students;
  @override
  State<ExamResultDetailScreen> createState() => _ExamResultDetailScreenState();
}

class _ExamResultDetailScreenState extends State<ExamResultDetailScreen> {
  bool allAssessmentSwitch = false;
  late FToast fToast;
  Assessment? assessment;
  AssessmentsList? selectedAssesment;
  bool isMarksheet = false;

  getAssessmentDetails() async {
    context
        .read<StudentResultProvider>()
        .getAssessmentDetails(widget.students.unique_id!, widget.gradeId, fToast, context)
        .then((value) {
      setState(() {
        assessment = Assessment.fromJson(value as Map<String, dynamic>);
        if (assessment!.assessments != null &&
            assessment!.assessments!.isNotEmpty) {
          selectedAssesment = assessment!.assessments![0];
          isMarksheet = true;
        }
      });
    });
  }

  @override
  void initState() {
    // TODO: implement initState
    fToast = FToast();
    fToast.init(context);
    getAssessmentDetails();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    return Scaffold(
      body: SingleChildScrollView(
        child: Column(
          children: [
            Container(
              // width: double.infinity,
              alignment: Alignment.bottomLeft,
              padding: EdgeInsets.fromLTRB(8, statusBarHeight, 20, 20),
              height: statusBarHeight + 260,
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
                    icon: const Icon(
                      Icons.arrow_back_sharp,
                      color: Colors.white,
                    ),
                  ),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Image.asset(
                        ImageConstant.resultTrophy,
                        height: 70,
                      ),
                    ],
                  ),
                  if (isMarksheet)
                    Row(
                      mainAxisAlignment: MainAxisAlignment.end,
                      children: [
                        InkWell(
                          onTap: () {
                            if (assessment!.result ==
                                "Result Not Published yet") {
                              ToastUtils.showToast(
                                  assessment!.result.toString(), fToast);
                              return;
                            }
                            Navigator.push(
                                context,
                                CustomRoute(
                                    builder: (context) => AttachmentView(
                                          attachPath:
                                              assessment!.result.toString(),
                                          attachType: "",
                                          downloadable: assessment!.downloadable.toString().toLowerCase(),
                                        )));
                          },
                          child: Container(
                            decoration: ShapeDecoration(
                                color: Colors.white,
                                shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(5))),
                            child: const Padding(
                              padding: EdgeInsets.symmetric(
                                  horizontal: 15, vertical: 5),
                              child: Text("Marksheet"),
                            ),
                          ),
                        )
                      ],
                    ),
                  Padding(
                    padding:
                        const EdgeInsets.only(top: 20, right: 15, left: 15),
                    child: Container(
                      decoration: ShapeDecoration(
                          color: Colors.white,
                          shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10))),
                      child: IntrinsicHeight(
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Padding(
                              padding: const EdgeInsets.all(5.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Padding(
                                    padding: const EdgeInsets.all(5.0),
                                    child: Text(assessment == null
                                        ? "00"
                                        : assessment!.highest!),
                                  ),
                                  const Padding(
                                    padding: EdgeInsets.all(5.0),
                                    child: Text("High Score"),
                                  )
                                ],
                              ),
                            ),
                            const VerticalDivider(
                              color: Colors.black,
                              thickness: 1,
                            ),
                            Padding(
                              padding: const EdgeInsets.all(5.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Padding(
                                    padding: const EdgeInsets.all(5.0),
                                    child: Text(assessment == null
                                        ? "00"
                                        : assessment!.average!),
                                  ),
                                  const Padding(
                                    padding: EdgeInsets.all(5.0),
                                    child: Text("Average Score"),
                                  )
                                ],
                              ),
                            ),
                            const VerticalDivider(
                              color: Colors.black,
                              thickness: 1,
                            ),
                            Padding(
                              padding: const EdgeInsets.all(5.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.center,
                                children: [
                                  Padding(
                                    padding: const EdgeInsets.all(5.0),
                                    child: Text(assessment == null
                                        ? "00"
                                        : assessment!.rank!),
                                  ),
                                  const Padding(
                                    padding: EdgeInsets.all(5.0),
                                    child: Text("Your Rank"),
                                  )
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  )
                ],
              ),
            ),
            const SizedBox(height: 10),
            assessment == null
                ? CustomLoader()
                : Padding(
                    padding: const EdgeInsets.all(8.0),
                    child: Column(
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Column(
                              children: [
                                const Text("All Assessment"),
                                Switch(
                                    value: allAssessmentSwitch,
                                    activeColor: const Color(0xff0086C8),
                                    // inactiveThumbColor: Colors.grey,
                                    inactiveTrackColor: Colors.grey,
                                    onChanged: (value) {
                                      setState(() {
                                        allAssessmentSwitch = value;
                                      });
                                    }),
                              ],
                            ),
                            if (!allAssessmentSwitch)
                              Column(
                                children: [
                                  const Text("Select Assessment"),
                                  Padding(
                                    padding: const EdgeInsets.only(top: 8.0),
                                    child: Container(
                                      width: 160,
                                      height: 40,
                                      decoration: const ShapeDecoration(
                                          shape: RoundedRectangleBorder(
                                        side: BorderSide(
                                            width: 1.0,
                                            style: BorderStyle.solid),
                                        borderRadius: BorderRadius.all(
                                            Radius.circular(5.0)),
                                      )),
                                      padding: const EdgeInsets.symmetric(
                                          horizontal: 10),
                                      child: selectedAssesment == null
                                          ? Container()
                                          : DropdownButton<AssessmentsList>(
                                              underline: Container(),
                                              isExpanded: true,
                                              value: selectedAssesment,
                                              hint: Center(
                                                  child: Text(
                                                selectedAssesment != null
                                                    ? selectedAssesment!.name
                                                        .toString()
                                                    : 'Class',
                                                style: const TextStyle(
                                                    color: Colors.black),
                                              )),
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  fontWeight: FontWeight.w400,
                                                  color: Colors.black),
                                              items: assessment!.assessments!
                                                  .map((AssessmentsList
                                                      assessmentsList) {
                                                return DropdownMenuItem<
                                                    AssessmentsList>(
                                                  value: assessmentsList,
                                                  child: Text(assessmentsList
                                                      .name
                                                      .toString()),
                                                );
                                              }).toList(),
                                              onChanged:
                                                  (AssessmentsList? newValue) {
                                                setState(() {
                                                  selectedAssesment = newValue;
                                                });
                                              }),
                                    ),
                                  )
                                ],
                              ),
                          ],
                        ),
                        const SizedBox(height: 20),
                        allAssessmentSwitch
                            ? SizedBox(
                                height: 370,
                                child: Row(
                                  children: [
                                    Flexible(
                                      flex: 1,
                                      child: Container(
                                        color: const Color(0xffADD8E6),
                                        padding: const EdgeInsets.all(8.0),
                                        child: Column(
                                          children: [
                                            const Center(
                                                child: Text(
                                              "Subject",
                                              style: TextStyle(
                                                  fontWeight: FontWeight.bold),
                                            )),
                                            Padding(
                                              padding: const EdgeInsets.only(
                                                  top: 5.0),
                                              child: Container(
                                                height: 1,
                                                // Specify the height of the divider
                                                color: Colors
                                                    .black, // You can set the color of the divider here
                                              ),
                                            ),
                                            ListView.builder(
                                              itemCount:
                                                  assessment!.subjects!.length,
                                              shrinkWrap: true,
                                              itemBuilder: (context, index) {
                                                return Padding(
                                                  padding:
                                                      const EdgeInsets.all(8.0),
                                                  child: Text(
                                                    assessment!.subjects![index]
                                                        .subjectName!,
                                                    style: TextStyle(
                                                        fontSize: 9.8),
                                                  ),
                                                );
                                              },
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                    Flexible(
                                      flex: 2,
                                      child: Container(
                                        color: const Color(0xffDAF3F8),
                                        child: ListView.builder(
                                          scrollDirection: Axis.horizontal,
                                          itemCount:
                                              assessment!.assessments!.length,
                                          itemBuilder: (BuildContext context,
                                              int index) {
                                            AssessmentsList assmentList =
                                                assessment!.assessments![index];
                                            return Row(
                                              children: [
                                                Column(
                                                  children: [
                                                    Center(
                                                        child: Padding(
                                                      padding:
                                                          const EdgeInsets.all(
                                                              8.0),
                                                      child: Text(
                                                        assmentList.name!,
                                                        style: const TextStyle(
                                                            fontWeight:
                                                                FontWeight
                                                                    .bold),
                                                      ),
                                                    )),
                                                    Container(
                                                      height: 1,
                                                      width: MediaQuery.sizeOf(
                                                                  context)
                                                              .width /
                                                          2,
                                                      color: Colors
                                                          .black, // You can set the color of the divider here
                                                    ),
                                                    const Padding(
                                                        padding:
                                                            EdgeInsets.only(
                                                                top: 20)),
                                                    Column(
                                                      children: assessment!
                                                          .subjects!
                                                          .map((e) {
                                                        String marks = "N/A";
                                                        for (Assessments subjectAssessment
                                                            in e.assessments!) {
                                                          if (subjectAssessment
                                                                  .assessmentId ==
                                                              assmentList.id!) {
                                                            marks = subjectAssessment
                                                                        .mark! ==
                                                                    "Not Published"
                                                                ? "Not Published"
                                                                : "${subjectAssessment.mark!} / ${subjectAssessment.totalMark!}";
                                                          }
                                                        }
                                                        return Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .all(8.0),
                                                          child: Text(marks),
                                                        );
                                                      }).toList(),
                                                    ),
                                                  ],
                                                ),
                                                if (index !=
                                                    assessment!.assessments!
                                                            .length -
                                                        1)
                                                  const VerticalDivider(
                                                    color: Colors.black,
                                                    thickness:
                                                        1, // adjust thickness as needed
                                                  ),
                                              ],
                                            );
                                          },
                                        ),
                                      ),
                                    ),
                                  ],
                                ),
                              )
                            : Row(
                                children: [
                                  Flexible(
                                    flex: 1,
                                    child: Container(
                                      color: const Color(0xffADD8E6),
                                      padding: const EdgeInsets.all(8.0),
                                      child: Column(
                                        children: [
                                          const Column(
                                            children: [
                                              Center(
                                                  child: Text(
                                                "Subject",
                                                style: TextStyle(
                                                    fontWeight:
                                                        FontWeight.bold),
                                              )),
                                              Divider(
                                                color: Colors.black,
                                              ),
                                            ],
                                          ),
                                          ListView.builder(
                                            itemCount:
                                                assessment!.subjects!.length,
                                            shrinkWrap: true,
                                            itemBuilder: (context, index) {
                                              return Padding(
                                                padding:
                                                    const EdgeInsets.all(8.0),
                                                child: Text(
                                                  assessment!.subjects![index]
                                                      .subjectName!,
                                                  style: const TextStyle(
                                                      fontSize: 9.8),
                                                ),
                                              );
                                            },
                                          ),
                                        ],
                                      ),
                                    ),
                                  ),
                                  Flexible(
                                    flex: 2,
                                    child: selectedAssesment == null
                                        ? Container()
                                        : Container(
                                            color: const Color(0xffDAF3F8),
                                            padding: const EdgeInsets.all(8.0),
                                            child: Column(
                                              children: [
                                                Column(
                                                  children: [
                                                    Center(
                                                        child: Text(
                                                      selectedAssesment!.name!,
                                                      style: const TextStyle(
                                                          fontWeight:
                                                              FontWeight.bold),
                                                    )),
                                                    const Divider(
                                                      color: Colors.black,
                                                    ),
                                                  ],
                                                ),
                                                ListView.builder(
                                                  itemCount: assessment!
                                                      .subjects!.length,
                                                  shrinkWrap: true,
                                                  itemBuilder:
                                                      (context, index) {
                                                    String marks = "N/A";
                                                    Subjects subject =
                                                        assessment!
                                                            .subjects![index];
                                                    for (Assessments subjectAssessment
                                                        in subject
                                                            .assessments!) {
                                                      if (subjectAssessment
                                                              .assessmentId ==
                                                          selectedAssesment!
                                                              .id!) {
                                                        marks = subjectAssessment
                                                                    .mark! ==
                                                                "Not Published"
                                                            ? "Not Published"
                                                            : "${subjectAssessment.mark!} / ${subjectAssessment.totalMark!}";
                                                      }
                                                    }
                                                    return Padding(
                                                      padding:
                                                          const EdgeInsets.all(
                                                              8.5),
                                                      child: Center(
                                                        child: Text(
                                                          marks,
                                                          style:
                                                              const TextStyle(
                                                                  fontSize:
                                                                      9.8),
                                                        ),
                                                      ),
                                                    );
                                                  },
                                                ),
                                              ],
                                            ),
                                          ),
                                  ),
                                ],
                              )
                      ],
                    ),
                  )
          ],
        ),
      ),
    );
  }
}
