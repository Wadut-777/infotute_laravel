import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/teachers%20flow/coscholastic/element_list.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/skillListModel.dart';
import 'package:infotute_app/provider/teacher/lms/MarkAndGrade/teacherMarkAndGradeProvider.dart';
import 'package:provider/provider.dart';

import '../../../constant/route/customRoute.dart';

class SkillList extends StatefulWidget {
  const SkillList(
      {Key? key,
        required this.section_id,
        required this.gpId,required this.remarkId,required this.skillName})
      : super(key: key);
  final String section_id;
  final String gpId;
  final String remarkId;
  final String skillName;

  @override
  State<SkillList> createState() =>
      _SkillListState();
}

class _SkillListState extends State<SkillList> {
  late FToast fToast;
  SkillListResponse? skillsListResponse;
  bool isTeacher = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchGradeList();
    super.initState();
  }
  Future<SkillListResponse?> fetchGradeList() async {
    Map? result = await context
        .read<TeacherMarkAndGradeProvider>()
        .getSkillsList(widget.section_id,widget.gpId, fToast, context);
    if (kDebugMode) {
      print("result in markGrdae screen>>$result");
    }

    if (!result!['isError']) {
      if (result != null) {
        print("if result is not null");
        skillsListResponse = SkillListResponse.fromJson(
            result['value'] as Map<String, dynamic>);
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
    return skillsListResponse;
  }
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text("Skills List (${widget.skillName})",style: const TextStyle(color: Colors.white),),
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ), //Theme.of(context).primaryColor,
        elevation: 0,
        // iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: bodyWidget(),
    );
  }

  Widget bodyWidget (){
    if (skillsListResponse != null &&
        skillsListResponse.toString().isNotEmpty) {
      if (skillsListResponse!.skillList != null &&
          skillsListResponse!.skillList!.isNotEmpty) {
        return ListView.separated(
          padding: const EdgeInsets.symmetric(vertical: 10),
          shrinkWrap: true,
          itemCount: skillsListResponse!.skillList!.length,
          itemBuilder: (context, index) {
            final skillList = skillsListResponse!.skillList![index];
            return InkWell(
              onTap: () async {
                Navigator.push(
                    context,
                    CustomRoute(
                        builder: (context) => ElementList(
                          section_id: widget.section_id,
                          gpId: widget.gpId,
                          skillId: skillList.id!,
                          remarkId: widget.remarkId,
                          skillName: skillList.name!,
                        )));
              },
              child: Card(
                color: ColorConstant.cardbg,
                shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15)),
                child: Padding(
                  padding:
                  const EdgeInsets.symmetric(horizontal: 15, vertical: 30),
                  child: Center(
                      child: Text(
                        skillList.name.toString(),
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
                  "No Skills Available",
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
    } else if (skillsListResponse == null && isTeacher) {
      return const Padding(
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
      return const Center(
        child: CustomLoader(),
      );
    }
  }
}
