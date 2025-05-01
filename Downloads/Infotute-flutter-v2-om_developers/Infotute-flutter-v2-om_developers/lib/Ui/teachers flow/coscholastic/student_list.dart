import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/models/remark_detail.dart';
import 'package:infotute_app/provider/teacher/lms/MarkAndGrade/teacherMarkAndGradeProvider.dart';
import 'package:provider/provider.dart';

import '../../../models/Teacher/studentListModel.dart';

class StudentList extends StatefulWidget {
  const StudentList(
      {Key? key,
        required this.section_id,
        required this.gpId,required this.elementId,required this.remarkId,required this.elementName})
      : super(key: key);
  final String section_id;
  final String gpId;
  final String elementId;
  final String remarkId;
  final String elementName;

  @override
  State<StudentList> createState() =>
      _StudentListState();
}

class _StudentListState extends State<StudentList> {
  late FToast fToast;
  StudentListResponse? studentListResponse;
  StudentListResponse? studentListResponseFilter;
  RemarkDetails? remarkDetailResponse;
  List<List<RemarkElementList>> remarkElementList = [];
  List<RemarkElementList>? selectedRemarkElement;
  bool isTeacher = false;
  bool readOnly = true;
  List<TextEditingController> markController = [];
  List<TextEditingController> remarkController = [];
  List<FocusNode> focusNodes = [];
  List<FocusNode> focusNodesRemark = [];
  // Search
  TextEditingController mSearchQueryController = TextEditingController();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchGradeList();
    super.initState();
  }
  Future<StudentListResponse?> fetchGradeList() async {
    if(studentListResponse != null && studentListResponse!.skillList!.isNotEmpty){
      studentListResponse!.skillList!.clear();
      studentListResponseFilter!.skillList!.clear();
    }
    Map? result = await context
        .read<TeacherMarkAndGradeProvider>()
        .getStudentListFromElement(widget.section_id,widget.gpId,widget.elementId, fToast, context);
    if (kDebugMode) {
      print("result in markGrdae screen>>$result");
    }

    if (!result!['isError']) {
      if (result != null) {
        print("if result is not null");
        studentListResponse = StudentListResponse.fromJson(
            result['value'] as Map<String, dynamic>);
        studentListResponseFilter = StudentListResponse.fromJson(
            result['value'] as Map<String, dynamic>);
        focusNodes = List.generate(studentListResponse!.skillList!.length, (index) => FocusNode());
        focusNodesRemark = List.generate(studentListResponse!.skillList!.length, (index) => FocusNode());
        markController = List.generate(studentListResponse!.skillList!.length, (index) => TextEditingController());
        remarkController = List.generate(studentListResponse!.skillList!.length, (index) => TextEditingController());

        setState(() {});
        getRemarkList();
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
    return studentListResponse;
  }

  Future<RemarkDetails?> getRemarkList() async {
    if(widget.remarkId != "") {
      Map? result = await context
          .read<TeacherMarkAndGradeProvider>()
          .getRemarkList(widget.remarkId, fToast, context);

      if (kDebugMode) {
        print("result in markGrdae screen>>$result");
      }

      if (!result!['isError']) {
        if (result != null) {
          print("if result is not null");
          remarkDetailResponse = RemarkDetails.fromJson(
              result['value'] as Map<String, dynamic>);
          remarkElementList = List.generate(studentListResponse!.skillList!.length, (index) => remarkDetailResponse!.remarkDetailsList!.remarkElementList!);
          selectedRemarkElement = List.generate(studentListResponse!.skillList!.length, (index) => remarkDetailResponse!.remarkDetailsList!.remarkElementList![0]);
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
      return remarkDetailResponse;
    }
  }
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text("Student List (${widget.elementName})",style: const TextStyle(color: Colors.white),),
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
    if (studentListResponse != null &&
        studentListResponse.toString().isNotEmpty) {
      if (studentListResponse!.skillList != null &&
          studentListResponse!.skillList!.isNotEmpty) {
        return Column(
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                _buildSearchField(),
                Padding(
                  padding: const EdgeInsets.only(right: 10.0),
                  child: TextButton(
                    onPressed: () async{
                      if(!readOnly){
                        await fetchGradeList();
                      }
                      setState(() {
                        readOnly = !readOnly;
                      });
                    },
                    child: Text(
                      !readOnly
                          ? "Cancel"
                          : "Edit",
                      style: TextStyle(
                          fontSize: 16,
                          color: !readOnly
                              ? Colors.red
                              : Theme.of(context)
                              .primaryColor),
                    ),
                  ),
                ),
              ],
            ),
            Expanded(
              child: ListView.builder(
                padding: const EdgeInsets.only(bottom: 15, top: 2),
                shrinkWrap: true,
                itemCount: studentListResponse!.skillList!.length,
                itemBuilder: (context, index) {
                  final studentList = studentListResponse!.skillList![index];
                  markController[index].text = studentList.skillDetails!.result!.toString();
                  remarkController[index].text = studentList.skillDetails!.comment!.toString();
                  bool isAbsent = false,isDelStdMarks= false,abBack= false,abTextColor= false,isShowMarks = false;
                  if(studentList.skillDetails!.result == ""){
                    isAbsent = true;
                    isDelStdMarks = false;
                  }else{
                    if(studentList.skillDetails!.abs == "1"){
                      isAbsent = true;
                    }else{
                      isAbsent = false;
                    }
                    isDelStdMarks = true;
                  }

                  if(studentList.skillDetails!.abs == "1"){
                    abBack = true;// set to red
                    abTextColor = true; // set to white
                    isShowMarks = false;
                    isDelStdMarks = false;
                  }else{
                    abBack = false;// set to grey
                    abTextColor = true; // set to black
                    isShowMarks = true;
                  }

                  bool isDeleteMarks = !isShowMarks;

                  return Card(
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(15),
                      ),
                      color: ColorConstant.cardbg,
                      child: Padding(
                        padding:
                        const EdgeInsets.fromLTRB(15, 10, 15, 15),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              crossAxisAlignment:
                              CrossAxisAlignment.start,
                              children: [
                                Padding(
                                  padding:
                                  const EdgeInsets.only(top: 2.0),
                                  child: Container(
                                    height: 60,
                                    width: 60,
                                    decoration: BoxDecoration(
                                      borderRadius:
                                      BorderRadius.circular(30),
                                      border: Border.all(
                                        color: Colors.black54,
                                        width: 1,
                                      ),
                                    ),
                                    child: ClipRRect(
                                      borderRadius:
                                      BorderRadius.circular(50),
                                      child: studentList.photo
                                          .toString() !=
                                          null &&
                                          studentList.photo
                                              .toString()
                                              .isNotEmpty
                                          ? Image.network(
                                        studentList.photo.toString(),
                                        fit: BoxFit.cover,
                                        errorBuilder:
                                            (BuildContext context,
                                            Object exception,
                                            StackTrace?
                                            stackTrace) {
                                          return Image.asset(
                                            ImageConstant
                                                .people_photo,
                                            // Replace with your actual asset image path
                                            fit: BoxFit.cover,
                                          );
                                        },
                                      )
                                          : Image.asset(
                                        ImageConstant
                                            .people_photo,
                                        // Replace with your actual asset image path
                                        fit: BoxFit.cover,
                                      ),
                                    ),
                                  ),
                                ),
                                const SizedBox(
                                  width: 10,
                                ),
                                Expanded(
                                  flex: 2,
                                  child: Column(
                                    crossAxisAlignment:
                                    CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        studentList.name.toString(),
                                        style: const TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                      const SizedBox(height: 5),
                                      Text(
                                        "UID : ${studentList.uniqueId}",
                                        style: const TextStyle(
                                            fontSize: 15,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black54),
                                      ),
                                      Text(
                                        "Roll No. : ${studentList.rollNo}",
                                        style: const TextStyle(
                                            fontSize: 15,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black54),
                                      )
                                    ],
                                  ),
                                ),
                                const SizedBox(
                                  width: 5,
                                ),
                                Expanded(
                                  flex: 2,
                                  child: Column(
                                    crossAxisAlignment:
                                    CrossAxisAlignment.center,
                                    children: [
                                      const Text(
                                        "Result",
                                        style: TextStyle(
                                            fontSize: 12,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                      if (isShowMarks) ...[
                                        const SizedBox(
                                          height: 5,
                                        ),
                                        Row(
                                          mainAxisAlignment:
                                          MainAxisAlignment.center,
                                          crossAxisAlignment:
                                          CrossAxisAlignment.center,
                                          children: [
                                            (readOnly == true)
                                                ? Text(studentList.skillDetails!.result
                                                .toString())
                                                : SizedBox(
                                              height: 40,
                                              width: 50,
                                              child:
                                              TextFormField(
                                                controller:
                                                markController[index],
                                                readOnly:
                                                readOnly,
                                                focusNode: focusNodes[index],
                                                keyboardType:TextInputType.number,
                                                decoration:
                                                InputDecoration(
                                                  // isCollapsed: true,
                                                  contentPadding:
                                                  EdgeInsets
                                                      .only(
                                                    top: 20,
                                                    right: 20,
                                                    left: 10,
                                                    // bottom: 20,
                                                  ),
                                                  fillColor: Colors
                                                      .transparent,
                                                  isDense: true,
                                                  focusedBorder: OutlineInputBorder(
                                                      borderSide:
                                                      BorderSide(
                                                          color:
                                                          Colors.grey)),
                                                  enabledBorder: OutlineInputBorder(
                                                      borderSide:
                                                      BorderSide(
                                                          color:
                                                          Colors.grey)),
                                                  filled: readOnly
                                                      ? false
                                                      : true,
                                                  border:
                                                  InputBorder
                                                      .none,
                                                ),
                                                onFieldSubmitted: (value) async {
                                                  if((index + 1) != focusNodes.length) {
                                                    FocusScope.of(context)
                                                        .requestFocus(
                                                        focusNodes[index +
                                                            1]);
                                                  } else{
                                                    FocusScope.of(context)
                                                        .requestFocus(
                                                        focusNodes[index]);
                                                  }
                                                  Map requestBody = {
                                                    "result": markController[index].text
                                                        .toString(),
                                                    "comment": null,
                                                    "student_unique_id": studentList.uniqueId,
                                                    "abs": "0"
                                                  };
                                                  await context
                                                      .read<
                                                      TeacherMarkAndGradeProvider>()
                                                      .insertMarkCoScholistic(
                                                      widget.section_id,
                                                      widget.gpId,
                                                      widget.elementId,
                                                      requestBody,
                                                      fToast,
                                                      context);
                                                  studentList.skillDetails!.result = markController[index].text.toString();
                                                },
                                              ),
                                            ),
                                          ],
                                        ),
                                      ],
                                    ],
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(
                              height: 10,
                            ),
                            Row(
                              crossAxisAlignment:
                              CrossAxisAlignment.center,
                              children: [
                                const Text(
                                  "Remark",
                                  style: TextStyle(
                                      fontSize: 12,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.black),
                                ),
                                if (isShowMarks && widget.remarkId == "") ...[
                                  const SizedBox(
                                    width: 10,
                                  ),
                                  Row(
                                    mainAxisAlignment:
                                    MainAxisAlignment.center,
                                    crossAxisAlignment:
                                    CrossAxisAlignment.center,
                                    children: [
                                      (readOnly == true)
                                          ? Text(studentList.skillDetails!.comment
                                          .toString())
                                          : SizedBox(
                                        height: 40,
                                        width: 200,
                                        child:
                                        TextFormField(
                                          controller:
                                          remarkController[index],
                                          readOnly:
                                          readOnly,
                                          focusNode: focusNodesRemark[index],
                                          decoration:
                                          InputDecoration(
                                            contentPadding:
                                            const EdgeInsets
                                                .only(
                                              top: 20,
                                              right: 20,
                                              left: 10,
                                            ),
                                            fillColor: Colors
                                                .transparent,
                                            isDense: true,
                                            focusedBorder: const OutlineInputBorder(
                                                borderSide:
                                                BorderSide(
                                                    color:
                                                    Colors.grey)),
                                            enabledBorder: const OutlineInputBorder(
                                                borderSide:
                                                BorderSide(
                                                    color:
                                                    Colors.grey)),
                                            filled: readOnly
                                                ? false
                                                : true,
                                            border:
                                            InputBorder
                                                .none,
                                          ),
                                          onFieldSubmitted: (value) async {
                                            if((index + 1) != focusNodesRemark.length) {
                                              FocusScope.of(context)
                                                  .requestFocus(
                                                  focusNodesRemark[index +
                                                      1]);
                                            } else{
                                              FocusScope.of(context)
                                                  .requestFocus(
                                                  focusNodesRemark[index]);
                                            }
                                            Map requestBody = {
                                              "result": null,
                                              "comment": remarkController[index].text
                                                  .toString(),
                                              "student_unique_id": studentList.uniqueId,
                                              "abs": "0"
                                            };
                                            await context
                                                .read<
                                                TeacherMarkAndGradeProvider>()
                                                .insertMarkCoScholistic(
                                                widget.section_id,
                                                widget.gpId,
                                                widget.elementId,
                                                requestBody,
                                                fToast,
                                                context);
                                            studentList.skillDetails!.comment = remarkController[index].text.toString();
                                          },
                                        ),
                                      ),
                                    ],
                                  ),
                                ] else if(isShowMarks) ...[
                                  const SizedBox(
                                    width: 10,
                                  ),
                                  (readOnly == true)
                                      ? Text(studentList.skillDetails!.comment
                                      .toString())
                                      : Container(
                                    width: 160,
                                    height: 40,
                                    decoration: BoxDecoration(
                                      color: Colors.white,
                                      borderRadius: BorderRadius.circular(10),
                                    ),
                                    padding: const EdgeInsets.symmetric(horizontal: 10),
                                    child: DropdownButton<RemarkElementList>(
                                        underline: Container(),
                                        isExpanded: true,
                                        value: selectedRemarkElement![index],
                                        hint: Center(
                                            child: Text(
                                              selectedRemarkElement != null
                                                  ? selectedRemarkElement![index].name.toString()
                                                  : 'Select Remark',
                                            )),
                                        style: const TextStyle(
                                            fontSize: 14,
                                            fontWeight: FontWeight.w400,
                                            color: Colors.black),
                                        items: remarkElementList[index].map((RemarkElementList remarkElementList) {
                                          return DropdownMenuItem<RemarkElementList>(
                                            value: remarkElementList,
                                            child: Text(remarkElementList.name.toString()),
                                          );
                                        }).toList(),
                                        onChanged: (RemarkElementList? newValue) async{
                                          if (newValue != null) {
                                            setState(() {
                                              selectedRemarkElement![index] = newValue;
                                            });

                                            Map requestBody = {
                                              "result": markController[index].text
                                                  .toString(),
                                              "comment": newValue.id,
                                              "student_unique_id": studentList.uniqueId,
                                              "abs": "0"
                                            };
                                            await context
                                                .read<
                                                TeacherMarkAndGradeProvider>()
                                                .insertMarkCoScholistic(
                                                widget.section_id,
                                                widget.gpId,
                                                widget.elementId,
                                                requestBody,
                                                fToast,
                                                context);
                                            studentList.skillDetails!.comment = newValue.name;
                                          }
                                        }),
                                  ),
                                ]
                              ],
                            ),
                            if (isAbsent)
                              Center(
                                child: ElevatedButton(
                                  style: ElevatedButton.styleFrom(
                                      backgroundColor:
                                      abBack
                                          ? Colors.red
                                          : const Color(0xffD3D3D3),
                                      shape: RoundedRectangleBorder(
                                          borderRadius:
                                          BorderRadius.circular(
                                              10))),
                                  onPressed: () async {
                                    if (studentList.skillDetails!.abs !=
                                        "1") {
                                      Map requestBody = {
                                        "result": markController[index].text
                                            .toString(),
                                        "comment": remarkController[index].text
                                            .toString(),
                                        "student_unique_id": studentList.uniqueId,
                                        "abs": "1"
                                      };
                                      await context
                                          .read<
                                          TeacherMarkAndGradeProvider>()
                                          .insertMarkCoScholistic(
                                          widget.section_id,
                                          widget.gpId,
                                          widget.elementId,
                                          requestBody,
                                          fToast,
                                          context);

                                      setState(() {
                                        studentList.skillDetails!.abs = "1";
                                      });

                                    } else {
                                      Fluttertoast.showToast(
                                          msg:
                                          "Student is  absent");
                                    }
                                  },
                                  child: Text(
                                    "Absent",
                                    style: TextStyle(
                                        fontSize: 16,
                                        color:
                                        abTextColor
                                            ? Colors.white
                                            : Colors.black),
                                  ),
                                ),
                              ),
                          ],
                        ),
                      ));
                },
              ),
            ),
          ],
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
                  "No Students Available",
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
    } else if (studentListResponse == null && isTeacher) {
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

  //Search inputField
  Widget _buildSearchField() {
    return SizedBox(
      width: 270,
      child: Padding(
        padding: const EdgeInsets.all(5.0),
        child: TextField(
          autocorrect: false,
          enableSuggestions: false,
          controller: mSearchQueryController,
          cursorColor: Colors.black,
          decoration: const InputDecoration(
              hintText: "Search Student",
              border: InputBorder.none,
              hintStyle: TextStyle(color: Colors.black),
              filled: true,
              fillColor: Color(0xffEEF1F9),
              suffixIcon: Icon(Icons.search)
          ),
          style: const TextStyle(color: Colors.black, fontSize: 16.0),
          onChanged: (query) => updateSearchQuery(query),
        ),
      ),
    );
  }

  void updateSearchQuery(String newQuery) {
    List<StudentSkillList> filteredList = [];
    if (newQuery.isEmpty) {
      studentListResponse!.skillList = studentListResponseFilter!.skillList;
      setData(studentListResponse!.skillList!);
    } else {
      studentListResponse!.skillList = studentListResponseFilter!.skillList;
      for (int i = 0; i < studentListResponse!.skillList!.length; i++) {

        if (studentListResponse!.skillList![i].name != null &&
            studentListResponse!.skillList![i]
                .name!
                .toString()
                .toLowerCase()
                .contains(newQuery.toLowerCase()) ||
            studentListResponse!.skillList![i].uniqueId != null &&
                studentListResponse!.skillList![i]
                    .uniqueId!
                    .toLowerCase()
                    .contains(newQuery.toLowerCase()) ||
            studentListResponse!.skillList![i].rollNo != null &&
                studentListResponse!.skillList![i]
                    .rollNo!
                    .toLowerCase()
                    .contains(newQuery.toLowerCase())) {
          filteredList.add(studentListResponse!.skillList![i]);
        }
      }
      setData(filteredList);
    }
  }

  //this method is for refreshing the data according to the given list
  setData(List<StudentSkillList> list) {
    setState(() {
      studentListResponse!.skillList = list;
      debugPrint("Filter List==>${studentListResponse!.skillList!.length}");
      setState(() {

      });
    });
  }
}

