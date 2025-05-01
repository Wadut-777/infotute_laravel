import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/assignmentDetailScreen.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:provider/provider.dart';

class AssignmentScreen extends StatefulWidget {
  AssignmentScreen({Key? key, required this.uniq_id, required this.subject_id})
      : super(key: key);
  String uniq_id;
  String subject_id;

  @override
  State<AssignmentScreen> createState() => _AssignmentScreenState();
}

class _AssignmentScreenState extends State<AssignmentScreen> {
  late FToast fToast;
  DateTime currentDate = DateTime.now();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: context
          .read<StudentLmsSubjectProvider>()
          .getLmsAssignment(widget.uniq_id, widget.subject_id, fToast, context),
      builder: (context, snapshot) {
        if (snapshot.connectionState == ConnectionState.waiting) {
          // display a loader while data is being fetched
          return Center(
            child: CustomLoader(),
          );
        } else if (snapshot.hasError) {
          // handle error
          return Center(
            child: Text('Error: ${snapshot.error}'),
          );
        } else {
          final assignmentData = snapshot.data!.detail;
          if (assignmentData != null && assignmentData.isNotEmpty) {
            return ListView.separated(
              shrinkWrap: true,
              itemCount: assignmentData.length,
              itemBuilder: (context, index) {
                DateTime endDate =
                    DateTime.parse(assignmentData[index].end_date.toString());
                return InkWell(
                  onTap: () {
                    Navigator.push(
                        context,
                        CustomRoute(
                            builder: (context) => AssignmentDetailScreen(
                                  subject: snapshot.data!.subject.toString(),
                                  uniq_id: widget.uniq_id,
                                  subject_id: widget.subject_id,
                                  id: assignmentData[index].id.toString(),
                                )));
                  },
                  child: Stack(
                    children: [
                      Material(
                        elevation: 3,
                        borderRadius: BorderRadius.circular(15),
                        child: Container(
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(15),
                            color: Colors.white,
                          ),
                          // padding: EdgeInsets.all(10),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Padding(
                                padding:
                                    const EdgeInsets.fromLTRB(10, 10, 0, 10),
                                child: Row(
                                  children: [
                                    Container(
                                      height: 60,
                                      width: 60,
                                      decoration: BoxDecoration(
                                        borderRadius: BorderRadius.circular(30),
                                        image: DecorationImage(
                                            image: AssetImage(
                                                ImageConstant.flipClass),
                                            fit: BoxFit.cover),
                                      ),
                                    ),
                                    const SizedBox(
                                      width: 15,
                                    ),
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceBetween,
                                        children: [
                                          Text(
                                            assignmentData[index]
                                                .title
                                                .toString(),
                                            style: const TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                                color: Colors.black),
                                            maxLines: 1,
                                            overflow: TextOverflow.ellipsis,
                                            softWrap: false,
                                          ),
                                          const SizedBox(
                                            height: 10,
                                          ),
                                          Text(
                                            assignmentData[index]
                                                .description
                                                .toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w400,
                                                fontSize: 16,
                                                color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                              /* Container(
                                width: double.infinity,
                                // height: 30,
                                decoration:  const BoxDecoration(
                                  borderRadius: BorderRadius.only(
                                    bottomRight: Radius.circular(15),
                                    bottomLeft: Radius.circular(15),
                                  ),
                                  color:  Color(0xffF9B2BE),
                                ),
                                child:  Padding(
                                  padding: const EdgeInsets.symmetric(vertical: 8.0),
                                  child: Column(
                                    // crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        mainAxisAlignment: MainAxisAlignment.center,
                                        children: [
                                          const Icon(
                                            Icons.history,
                                            color: Colors.red,
                                            size: 20,
                                          ),
                                          const Text(
                                            "Submission Date:",
                                            style: TextStyle(
                                                fontSize: 14,
                                                fontWeight: FontWeight.w500,
                                                color: Colors.red),
                                          ),
                                          const SizedBox(
                                            width: 3,
                                          ),
                                          Text(assignmentData[index].attempted_at.toString(),
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w500,
                                                fontSize: 12,
                                                color: Colors.red),
                                          )
                                        ],
                                      ),
                                      const SizedBox(height: 5,),
                                      Container(
                                        height: 30,
                                        constraints: const BoxConstraints(maxWidth: 200),
                                        decoration: BoxDecoration(
                                          color: endDate.isAfter(currentDate) || endDate.isAtSameMomentAs(currentDate) ? const Color(0xff00FF31) :const Color(0xffFA9696),
                                        ),
                                        child: Row(
                                          mainAxisAlignment: MainAxisAlignment.center,
                                          children: [
                                            const Icon(
                                              Icons.history,
                                              color: Colors.red,
                                              size: 20,
                                            ),
                                            const Text(
                                              "Due Date:",
                                              style: TextStyle(
                                                  fontSize: 14,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.red),
                                            ),
                                            const SizedBox(
                                              width: 3,
                                            ),
                                            Text(endDate.isAfter(currentDate) || endDate.isAtSameMomentAs(currentDate) ? FormatedDate.getDate(assignmentData[index].end_date.toString()) :
                                              "Due Date Is Over",
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w500,
                                                  fontSize: 12,
                                                  color: Colors.red),
                                            )
                                          ],
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),*/
                              Container(
                                width: double.infinity,
                                // height: 30,
                                decoration: const BoxDecoration(
                                  borderRadius: BorderRadius.only(
                                    bottomRight: Radius.circular(15),
                                    bottomLeft: Radius.circular(15),
                                  ),
                                  color: Color(0xffF9B2BE),
                                ),
                                padding: const EdgeInsets.symmetric(
                                    vertical: 15, horizontal: 10),
                                child: Row(
                                  mainAxisAlignment:
                                      MainAxisAlignment.spaceBetween,
                                  children: [
                                    Row(
                                      children: [
                                        Image.asset(
                                          ImageConstant.clock,
                                          height: 25,
                                          color: Colors.black,
                                        ),
                                        SizedBox(width: 10),
                                        Column(
                                          children: [
                                            Text(
                                              "Start Date: ${FormatedDate.getDate(assignmentData[index].start_date.toString())}",
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
                                                  color: Colors.black),
                                            ),
                                            const SizedBox(
                                              height: 8,
                                            ),
                                            Text(
                                              FormatedDate.getTime(
                                                  assignmentData[index]
                                                      .start_time
                                                      .toString()),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 12,
                                                  color: Colors.black),
                                            )
                                          ],
                                        ),
                                      ],
                                    ),
                                    Row(
                                      children: [
                                        Image.asset(
                                          ImageConstant.clock,
                                          height: 25,
                                          color: Colors.red,
                                        ),
                                        SizedBox(width: 10),
                                        Column(
                                          children: [
                                            Text(
                                              "Due Date: ${FormatedDate.getDate(assignmentData[index].end_date.toString())}",
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  fontWeight: FontWeight.w600,
                                                  color: Colors.red),
                                            ),
                                            const SizedBox(
                                              height: 8,
                                            ),
                                            Text(
                                              FormatedDate.getTime(
                                                  assignmentData[index]
                                                      .end_time
                                                      .toString()),
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w600,
                                                  fontSize: 12,
                                                  color: Colors.red),
                                            )
                                          ],
                                        ),
                                      ],
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      ),
                      Positioned(
                        top: 15,
                        right: 0,
                        child: Container(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 5, vertical: 5),
                          decoration: BoxDecoration(
                            borderRadius: const BorderRadius.only(
                              topLeft: Radius.circular(15),
                              bottomLeft: Radius.circular(15),
                            ),
                            color: assignmentData[index].attempted == 'no'
                                ? const Color(0xffCDCDCD)
                                : Theme.of(context).primaryColor,
                          ),
                          child: Text(
                            assignmentData[index].attempted == 'no'
                                ? "Not Attempted"
                                : " Attempted",
                            style: const TextStyle(
                                fontWeight: FontWeight.w500,
                                fontSize: 14,
                                color: Colors.white),
                          ),
                        ),
                      ),
                    ],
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
                      "No Assignment Available",
                      style: TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.w500,
                          color: Colors.grey),
                    ),
                  ],
                ),
              ),
            );
          }
        }
      },
    );
  }
}
