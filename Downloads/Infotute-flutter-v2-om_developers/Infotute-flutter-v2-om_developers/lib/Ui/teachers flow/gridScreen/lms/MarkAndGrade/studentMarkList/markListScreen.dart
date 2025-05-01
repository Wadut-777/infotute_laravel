// ignore_for_file: avoid_unnecessary_containers, prefer_const_constructors
import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/lms/markAndGrade/studentMarkList/MarkListResponse.dart';
import 'package:infotute_app/provider/teacher/lms/MarkAndGrade/teacherMarkAndGradeProvider.dart';
import 'package:provider/provider.dart';

class MarkListScreen extends StatefulWidget {
  MarkListScreen(
      {Key? key,
        required this.section_id,
        required this.subject_id,
        required this.subject_name,
        required this.grade_id,
        required this.name,
        required this.testList,
        required this.selectedExam
      })
      : super(key: key);
  String section_id;
  String subject_id;
  String subject_name;
  String grade_id;
  String name;
  List<dynamic> testList;
  String selectedExam;

  @override
  State<MarkListScreen> createState() => _MarkListScreenState();
}

class _MarkListScreenState extends State<MarkListScreen> {
  late FToast fToast;
  List<MarkListResponse>? markListResponse;
  List<MarkListResponse>? markListResponseFilter;
  int expandedIndex = -1;
  bool readOnly = true;
  List<TextEditingController> markController = [];

  // Exam Detail dropdown var
  List<String> examDetails = [];
  String selectedExam = "";
  bool assignSelectExam = true;

  // Search
  TextEditingController mSearchQueryController = TextEditingController();
  bool isLoadDefaultSettings = true;
  List<FocusNode> focusNodes = [];

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchMarkList();
    super.initState();
  }

  Future<void> fetchMarkList() async {
    if(markListResponse != null && markListResponse!.isNotEmpty){
      markListResponse!.clear();
      markListResponseFilter!.clear();
      examDetails.clear();
    }
    setState(() {});
    markListResponse = await context
        .read<TeacherMarkAndGradeProvider>()
        .getMarkList(widget.section_id, widget.subject_id, widget.grade_id,
        context, fToast);
    markListResponseFilter = await context
        .read<TeacherMarkAndGradeProvider>()
        .getMarkList(widget.section_id, widget.subject_id, widget.grade_id,
        context, fToast);
    // Add examList to model
    for (Map exam in widget.testList) {
      examDetails.add(exam["name"]);
    }
    focusNodes = List.generate(markListResponse!.length, (index) => FocusNode());
    markController = List.generate(markListResponse!.length, (index) => TextEditingController());
    if (assignSelectExam) {
      selectedExam = widget.selectedExam;
      assignSelectExam = false;
    }
    setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    // final provider = context.watch<TeacherMarkAndGradeProvider>();

    return Container(
      decoration: BoxDecoration(
        image: DecorationImage(
            image: AssetImage(ImageConstant.newBackGroundImage),
            fit: BoxFit.cover),
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        body: Padding(
          padding: EdgeInsets.fromLTRB(10, statusBarHeight, 5, 10),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  IconButton(
                      onPressed: () {
                        Navigator.of(context).pop(true);
                      },
                      padding: EdgeInsets.zero,
                      icon: Platform.isAndroid
                          ? const Icon(
                        Icons.arrow_back,
                        size: 25,
                        color: Colors.white,
                      )
                          : const Icon(
                        Icons.arrow_back_ios_new,
                        size: 25,
                        color: Colors.white,
                      )),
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
                ],
              ),
              const SizedBox(
                height: 20,
              ),
              Padding(
                padding: const EdgeInsets.only(left: 10),
                child: Text(
                  widget.name,
                  style: const TextStyle(
                      fontSize: 25,
                      fontWeight: FontWeight.w500,
                      color: Colors.white),
                ),
              ),
              Padding(
                padding: const EdgeInsets.only(left: 10),
                child: Text(
                  widget.subject_name,
                  style: const TextStyle(
                      fontSize: 25,
                      fontWeight: FontWeight.w500,
                      color: Colors.white),
                ),
              ),
              const SizedBox(
                height: 70,
              ),
              markListResponse != null && markListResponse!.isNotEmpty
                  ? DropdownButtonHideUnderline(
                child: DropdownButtonFormField<String>(
                  decoration: InputDecoration(
                      border: InputBorder.none,
                      filled: true,
                      fillColor: Color(0xffEEF1F9)),
                  value: selectedExam,
                  elevation: 0,
                  items: examDetails.map((String type) {
                    return DropdownMenuItem<String>(
                      value: type,
                      child: Text(type),
                    );
                  }).toList() ??
                      [],
                  onChanged: (String? value) {
                    setState(() {
                      selectedExam = value!;
                    });
                  },
                ),
              )
                  : Container(),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  _buildSearchField(),
                  Padding(
                    padding: const EdgeInsets.only(right: 10.0),
                    child: TextButton(
                      onPressed: () async{
                        if(!readOnly){
                          await fetchMarkList();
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
              markListResponse != null && markListResponse!.isNotEmpty
                  ? Expanded(
                child: ListView.builder(
                  padding: const EdgeInsets.only(bottom: 15, top: 2),
                  shrinkWrap: true,
                  // itemCount: 1,
                  itemCount: markListResponse!.length,
                  itemBuilder: (context, index) {
                    final markList = markListResponse![index];
                    // Get selected exam details as per change in dropdown
                    ExamDetails? examCurrent;
                    for (ExamDetails exam in markList.examDetails!) {
                      if (exam.name == selectedExam) {
                        examCurrent = exam;
                      }
                    }
                    markController[index].text = examCurrent!.mark.toString();

                    bool isAbsent = false,isDelStdMarks= false,abBack= false,abTextColor= false,isShowMarks = false;
                    if(examCurrent!.mark == ""){
                      isAbsent = true;
                      isDelStdMarks = false;
                    }else{
                      if(examCurrent.abs == "1"){
                        isAbsent = true;
                      }else{
                        isAbsent = false;
                      }
                      isDelStdMarks = true;
                    }

                    if(examCurrent.abs == "1"){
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
                              /* Row(
                                        mainAxisAlignment: MainAxisAlignment.end,
                                        children: [
                                          if (isEdit)
                                            TextButton(
                                            onPressed: () {
                                              setState(() {
                                                if (expandedIndex == index) {
                                                  expandedIndex = -1;
                                                  readOnly = true;
                                                  // Collapse the details if already expanded
                                                } else {
                                                  expandedIndex = index;
                                                  readOnly =
                                                      false; // Expand the details of the tapped container
                                                }
                                              });
                                            },
                                            child: Text(
                                              expandedIndex == index
                                                  ? "Cancel"
                                                  : "Edit",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  color: expandedIndex == index
                                                      ? Colors.red
                                                      : Theme.of(context)
                                                          .primaryColor),
                                            ),
                                          ),
                                        ],
                                      ),*/
                              // SizedBox(height: 5,),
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
                                        child: markList.photo
                                            .toString() !=
                                            null &&
                                            markList.photo
                                                .toString()
                                                .isNotEmpty
                                            ? Image.network(
                                          markList.photo.toString(),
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
                                          markList.name.toString(),
                                          style: const TextStyle(
                                              fontSize: 18,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black),
                                        ),
                                        const SizedBox(height: 5),
                                        Text(
                                          "UID : ${markList.uniqueId}",
                                          style: const TextStyle(
                                              fontSize: 15,
                                              fontWeight: FontWeight.w500,
                                              color: Colors.black54),
                                        ),
                                        Text(
                                          "Roll No. : ${markList.rollNo}",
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
                                        Text(
                                          examCurrent.name.toString(),
                                          style: const TextStyle(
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
                                              /*   // Text(markList
                                                      //     .examDetails![0].mark
                                                      //     .toString()),*/

                                              (readOnly == true)
                                                  ? Text(examCurrent.mark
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
                                                  keyboardType:(examCurrent.type == "grade" ||  examCurrent.type == "manual_entry") ? null : TextInputType.number,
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
                                                  onChanged:
                                                      (value) {
                                                    // Map requestBody = {
                                                    //   "value":
                                                    //       markController
                                                    //           .text
                                                    //           .toString(),
                                                    // };
                                                    // Future.delayed(
                                                    //     Duration(
                                                    //         seconds: 5),
                                                    //     () {
                                                    //   context
                                                    //       .read<
                                                    //           TeacherMarkAndGradeProvider>()
                                                    //       .insertMark(
                                                    //           markList
                                                    //               .uniqueId
                                                    //               .toString(),
                                                    //           markList
                                                    //               .examDetails![
                                                    //                   0]
                                                    //               .id
                                                    //               .toString(),
                                                    //           requestBody,
                                                    //           fToast,
                                                    //           context);
                                                    // });
                                                  },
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
                                                      "value": markController[index].text
                                                          .toString(),
                                                    };
                                                    await context
                                                        .read<
                                                        TeacherMarkAndGradeProvider>()
                                                        .insertMark(
                                                        markList.uniqueId
                                                            .toString(),
                                                        examCurrent!.id.toString(),
                                                        requestBody,
                                                        fToast,
                                                        context);
                                                    examCurrent.mark = markController[index].text.toString();
                                                  },
                                                ),
                                              ),
                                              SizedBox(width: 10),
                                              Text("/"),
                                              SizedBox(width: 10),
                                              Text(examCurrent.totalMark
                                                  .toString()),
                                            ],
                                          ),
                                          Text(
                                            "Passing Mark: ${examCurrent.passMark}",
                                            style: TextStyle(
                                                color: Colors.grey),
                                          ),
                                        ],
                                        if (isDeleteMarks)
                                          ElevatedButton(
                                            style: ElevatedButton.styleFrom(
                                                backgroundColor:Colors.red,
                                                shape: RoundedRectangleBorder(
                                                    borderRadius:
                                                    BorderRadius.circular(
                                                        10))),
                                            onPressed: () async {
                                              await context
                                                  .read<
                                                  TeacherMarkAndGradeProvider>()
                                                  .deleteStudMarks(
                                                  markList.uniqueId
                                                      .toString(),
                                                  examCurrent!.id
                                                      .toString(),
                                                  fToast,
                                                  context);
                                              setState(() {
                                                examCurrent!.abs = "";
                                                examCurrent.mark = "";
                                              });
                                              // await fetchMarkList();


                                            },
                                            child: Text(
                                              "Delete",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  color:
                                                  Colors.white),
                                            ),
                                          ),
                                        // Text(markList.examDetails![0].totalMark.toString(),style: const TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black54),)
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                              if (expandedIndex == index)
                                Center(
                                  child: ElevatedButton(
                                    onPressed: () async {
                                      if (kDebugMode) {
                                        print(
                                            "mark.>>${markController[index].text}");
                                      }
                                      Map requestBody = {
                                        "value": markController[index].text
                                            .toString(),
                                      };
                                      await context
                                          .read<
                                          TeacherMarkAndGradeProvider>()
                                          .insertMark(
                                          markList.uniqueId
                                              .toString(),
                                          examCurrent!.id.toString(),
                                          requestBody,
                                          fToast,
                                          context);
                                      await fetchMarkList();
                                    },
                                    style: ElevatedButton.styleFrom(
                                        backgroundColor:
                                        Color(0xffD3D3D3),
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                            BorderRadius.circular(
                                                10))),
                                    child: Text(
                                      "Submit",
                                      style: TextStyle(
                                          fontSize: 16,
                                          color: Colors.black),
                                    ),
                                  ),
                                ),
                              if (isAbsent)
                                Center(
                                  child: ElevatedButton(
                                    style: ElevatedButton.styleFrom(
                                        backgroundColor:
                                        abBack
                                            ? Colors.red
                                            : Color(0xffD3D3D3),
                                        shape: RoundedRectangleBorder(
                                            borderRadius:
                                            BorderRadius.circular(
                                                10))),
                                    onPressed: () async {
                                      if (examCurrent!.abs !=
                                          "1") {
                                        Map requestBody = {
                                          "value": 'absent',
                                        };
                                        await context
                                            .read<
                                            TeacherMarkAndGradeProvider>()
                                            .insertMark(
                                            markList.uniqueId
                                                .toString(),
                                            examCurrent.id
                                                .toString(),
                                            requestBody,
                                            fToast,
                                            context);

                                        setState(() {
                                          examCurrent!.abs = "1";
                                        });
                                        // await fetchMarkList();
                                      } else {
                                        Fluttertoast.showToast(
                                            msg:
                                            "Student is already absent");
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
                              if (isDelStdMarks)
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.end,
                                  children: [
                                    InkWell(
                                      child: Image.asset(
                                        ImageConstant.chapter_delete,
                                        height: 30,
                                      ),
                                      onTap: () async{
                                        await context
                                            .read<
                                            TeacherMarkAndGradeProvider>()
                                            .deleteStudMarks(
                                            markList.uniqueId
                                                .toString(),
                                            examCurrent!.id
                                                .toString(),
                                            fToast,
                                            context);

                                        setState(() {
                                          examCurrent!.mark = "";
                                        });
                                        // await fetchMarkList();
                                      },
                                    )],
                                )
                            ],
                          ),
                        ));
                  },
                ),
              )
                  : Expanded(child: Center(child: CustomLoader())),
            ],
          ),
        ),
      ),
    );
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

  /*
  * Method is called when data is being searched in search field
  * param: newQuery: pass searched text
  * */
  void updateSearchQuery(String newQuery) {
    List<MarkListResponse> filteredList = [];
    if (newQuery.isEmpty) {
      markListResponse = markListResponseFilter;
      setData(markListResponse!);
    } else {
      markListResponse = markListResponseFilter;
      for (int i = 0; i < markListResponse!.length; i++) {

        if (markListResponse![i].name != null &&
            markListResponse![i]
                .name!
                .toString()
                .toLowerCase()
                .contains(newQuery.toLowerCase()) ||
            markListResponse![i].uniqueId != null &&
                markListResponse![i]
                    .uniqueId!
                    .toLowerCase()
                    .contains(newQuery.toLowerCase()) ||
            markListResponse![i].rollNo != null &&
                markListResponse![i]
                    .rollNo!
                    .toLowerCase()
                    .contains(newQuery.toLowerCase())) {
          filteredList.add(markListResponse![i]);
        }
      }
      setData(filteredList);
    }
  }

  //this method is for refreshing the data according to the given list
  setData(List<MarkListResponse> list) {
    setState(() {
      markListResponse = list;
      debugPrint("Filter List==>${markListResponse!.length}");
      setState(() {

      });
    });
  }

/*// when search text is removed
  void _stopSearching() {
    _clearSearchQuery();
    setState(() {
      _isSearching = false;
    });
  }*/

/*// when cross icon press while searching
  void _clearSearchQuery() {
    setState(() {
      mSearchQueryController.clear();
      updateSearchQuery("");
    });
  }*/
}
