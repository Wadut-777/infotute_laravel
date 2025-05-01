import 'dart:developer';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/ocr.dart';
import 'package:infotute_app/Ui/teachers%20flow/markAttendance/widget/StudentScreen.dart';
import 'package:infotute_app/constant/button/AttendanceBadgeButton.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkClassesResponse.dart';
import 'package:infotute_app/models/Teacher/markAttendance/MarkAttendanceResponse.dart';
import 'package:infotute_app/provider/teacher/markAttendance/TeacherMarkAttendanceProvider.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';

class AttendanceScreen extends StatefulWidget {
  AttendanceScreen({Key? key, required this.name, required this.image})
      : super(key: key);
  String image;
  String name;

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  TeacherMarkAttendanceProvider providerTeacher = TeacherMarkAttendanceProvider();
  late FToast fToast;
  List<Classes> dropdownClass = [];
  Classes? selectedClass;
  Sections? selectedSession;
  String finalDate = DateFormat("yyyy-MM-dd").format(DateTime.now());
  String selectedButton = 'unassigned';
  List<Users> dataList = [];
  List<Users> dataListFilter = [];
  List<Users> dataListSelected = [];
  late String selectedRadio;
  MarkAttendanceResponse? markAttendanceResponse;
  bool isLoading = false;
  bool selectMode = false;
  int selectedType = 0; // unassigned, Leave, etc...
  TextEditingController mSearchQueryController = TextEditingController();
  int countMarked = 0;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchClasses();
    selectedRadio = "";
    super.initState();
  }

  void fetchClasses() async {
    MarkClassesResponse? response =
        await providerTeacher.getMarkClasses(fToast, context);

    // Check if categories are available
    if (response != null) {
      dropdownClass = response.classes!;
      setState(() {});
    }
  }

  @override
  void didChangeDependencies() {
    log('AttendanceScreen didChangeDependencies');
    log('Ref $refresh');

    if (refresh) {
      context
          .read<TeacherMarkAttendanceProvider>()
          .getMarkAttendance(
              selectedSession!.id.toString(), finalDate, fToast, context)
          .then((response) {
        markAttendanceResponse = response;
        dataList = response!.attendanceStatus![selectedType].users!;
        dataListFilter = response.attendanceStatus![selectedType].users!;
        setState(() {});
        // markAttendanceResponse = response;
      });
      refresh = false;
      setState(() {});
    } else {}

    // OK
    super.didChangeDependencies();
  }

  Future<MarkAttendanceResponse?> fetchAttendanceInfo() async {
    MarkAttendanceResponse? response = await context
        .read<TeacherMarkAttendanceProvider>()
        .getMarkAttendance(
            selectedSession!.id.toString(), finalDate, fToast, context);
    return response;
  }

  setSelectedRadio(String val) {
    setState(() {
      selectedRadio = val;
    });
  }

  @override
  Widget build(BuildContext context) {
    // final provider = context.watch<TeacherMarkAttendanceProvider>();

    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ),
        elevation: 0,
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
            alignment: Alignment.topCenter,
            children: [
              Container(
                height: 180,
                width: double.infinity,
                decoration: BoxDecoration(
                  image: DecorationImage(
                    image: AssetImage(
                      ImageConstant.studentBg,
                    ),
                    fit: BoxFit.cover,
                  ),
                ),
              ),
              Positioned(
                top: 0,
                left: 0,
                right: 0,
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(5, 0, 0, 10),
                  child: Column(
                    children: [
                      Row(
                        children: [
                          Container(
                            height: 70,
                            width: 70,
                            decoration: BoxDecoration(
                              borderRadius: BorderRadius.circular(35),
                              // color: Colors.grey,
                              border: Border.all(color: Colors.white, width: 2),
                              image: widget.image != null &&
                                      widget.image.isNotEmpty
                                  ? DecorationImage(
                                      image: NetworkImage(widget.image),
                                      fit: BoxFit.cover)
                                  : DecorationImage(
                                      image: AssetImage(ImageConstant.teacher),
                                      fit: BoxFit.cover,
                                      alignment: Alignment.centerLeft),
                            ),
                          ),
                          const SizedBox(
                            width: 10,
                          ),
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const Text(
                                "Hello",
                                style: TextStyle(
                                    fontWeight: FontWeight.w400,
                                    fontSize: 16,
                                    color: Colors.white),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              Text(
                                widget.name.toString(),
                                style: const TextStyle(
                                    fontWeight: FontWeight.w400,
                                    fontSize: 16,
                                    color: Colors.white),
                              ),
                            ],
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 15,
                      ),
                      Row(
                        children: [
                          Container(
                            width: 160,
                            height: 40,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(10),
                            ),
                            padding: const EdgeInsets.symmetric(horizontal: 10),
                            child: DropdownButton<Classes>(
                                underline: Container(),
                                isExpanded: true,
                                value: selectedClass,
                                hint: Center(
                                    child: Text(
                                  selectedClass != null
                                      ? selectedClass!.className.toString()
                                      : 'Class',
                                  style:
                                      const TextStyle(color: Color(0xffF2AE2C)),
                                )),
                                style: const TextStyle(
                                    fontSize: 14,
                                    fontWeight: FontWeight.w400,
                                    color: Color(0xffF2AE2C)),
                                items: dropdownClass.map((Classes classes) {
                                  return DropdownMenuItem<Classes>(
                                    value: classes,
                                    child: Text(classes.className.toString()),
                                  );
                                }).toList(),
                                onChanged: (Classes? newValue) {
                                  if (newValue != null) {
                                    selectedClass = newValue;
                                    selectedSession = null;
                                    setState(() {});
                                  }
                                }),
                          ),
                          const SizedBox(
                            width: 15,
                          ),
                          Container(
                            width: 130,
                            height: 40,
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(10),
                            ),
                            padding: const EdgeInsets.symmetric(horizontal: 10),
                            child: IgnorePointer(
                              ignoring: selectedClass == null,
                              child: DropdownButton<Sections>(
                                  underline: Container(),
                                  isExpanded: true,
                                  value: selectedSession,
                                  hint: const Center(
                                      child: Text(
                                    'Section',
                                    style: TextStyle(color: Color(0xffF2AE2C)),
                                  )),
                                  style: const TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w400,
                                      color: Color(0xffF2AE2C)),
                                  items: selectedClass?.sections
                                          ?.map((Sections section) {
                                        return DropdownMenuItem<Sections>(
                                          value: section,
                                          child: Text(section.code.toString()),
                                        );
                                      }).toList() ??
                                      [],
                                  onChanged: (Sections? newValue) {
                                    setState(() {
                                      selectedSession = newValue;
                                      // context.read<TeacherMarkAttendanceProvider>().getMarkAttendance(selectedSession!.id.toString(),finalDate,fToast,context);
                                      isLoading = true;
                                      print("isLoading??${isLoading}");
                                      fetchAttendance();
                                    });
                                  }),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(
                        height: 10,
                      ),
                      selectedClass != null && selectedSession != null
                          ? Row(
                              children: [
                                TextButton(
                                  onPressed: () async {
                                    DateTime? pickDate = await showDatePicker(
                                        context: context,
                                        initialDate: DateTime.now(),
                                        firstDate: DateTime(1995),
                                        lastDate: DateTime(2100),
                                        builder: (BuildContext context,
                                            Widget? child) {
                                          return Theme(
                                            data: ThemeData.dark().copyWith(
                                              colorScheme:
                                              const ColorScheme.dark(
                                                primary: Color(0xff0086C8),
                                                onPrimary: Colors.white,
                                                surface: Colors.white,
                                                onSurface: Colors.black,
                                              ),
                                              dialogBackgroundColor:
                                              Colors.white,
                                            ),
                                            child: child!,
                                          );
                                        });
                                    if (pickDate != null) {
                                      setState(() {
                                        isLoading = true;
                                        print("is:Loadingnnn>${isLoading}");
                                        finalDate = DateFormat("yyyy-MM-dd")
                                            .format(pickDate);

                                        fetchAttendanceInfo().then((response) {
                                          if (response != null &&
                                              response.toString().isNotEmpty) {
                                            setState(() {
                                              dataList = response
                                                      .attendanceStatus![selectedType]
                                                      .users! ?? [];
                                              isLoading = false;
                                              print("IsLOADING>>${isLoading}");
                                              markAttendanceResponse = response;
                                            });
                                          }
                                        });
                                      });
                                      // context.read<TeacherMarkAttendanceProvider>().getMarkAttendance(selectedSession!.id.toString(),finalDate,fToast,context);
                                    }
                                  },
                                  style: TextButton.styleFrom(
                                      padding: EdgeInsets.zero),
                                  child: Row(
                                    children: [
                                      Text(
                                        finalDate,
                                        style: const TextStyle(
                                            color: Colors.white, fontSize: 16),
                                      ),
                                      Icon(
                                        Icons.calendar_today_outlined,
                                        color: Colors.white.withOpacity(0.8),
                                        size: 20,
                                      ),
                                    ],
                                  ),
                                ),
                                const SizedBox(
                                  width: 3,
                                ),
                                InkWell(
                                  onTap: () {
                                   /* Navigator.push(
                                        context,
                                        CustomRoute(
                                            builder: (context) => OcrTablePage())
                                    );*/
                                  },
                                  child: Container(
                                    decoration: BoxDecoration(
                                      color: ColorConstant.btnColor,
                                      borderRadius: BorderRadius.circular(20),
                                    ),
                                    padding: const EdgeInsets.symmetric(
                                        horizontal: 5, vertical: 8),
                                    child: const Text(
                                      "OCR",
                                      style: TextStyle(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w600,
                                          color: Colors.black),
                                    ),
                                  ),
                                ),
                                const SizedBox(
                                  width: 5,
                                ),
                                dataList != null && dataList.isNotEmpty
                                    ? InkWell(
                                        onTap: () {
                                          showDialog(
                                            context: context,
                                            builder: (BuildContext context) {
                                              return RadioDialog(
                                                isMarkToAll: false,
                                                dataList: dataList,
                                                selectedRadio: selectedRadio,
                                                onRadioSelected:
                                                    setSelectedRadio,
                                                studentId: dataList
                                                    .map((student) =>
                                                        student.uniqueId
                                                            .toString())
                                                    .toList(),
                                                finalDate: finalDate,
                                                markAttendanceResponse:
                                                    markAttendanceResponse!,
                                                isAll: true,
                                                section_id: selectedSession!.id
                                                    .toString(),
                                                index: 0,
                                                selectedType: selectedType,
                                                context: context
                                              );
                                            },
                                          ).then((value) {
                                            setState(() {
                                              refresh = true;
                                            });
                                          });
                                        },
                                        child: Container(
                                          decoration: BoxDecoration(
                                            color: ColorConstant.btnColor,
                                            borderRadius:
                                                BorderRadius.circular(20),
                                          ),
                                          padding: const EdgeInsets.symmetric(
                                              horizontal: 5, vertical: 8),
                                          child: const Text(
                                            "Mark To All",
                                            style: TextStyle(
                                                fontSize: 13,
                                                fontWeight: FontWeight.w600,
                                                color: Colors.black),
                                          ),
                                        ),
                                      )
                                    : Container(),
                                const SizedBox(
                                  width: 5,
                                ),
                                dataListSelected != null && dataListSelected.isNotEmpty
                                    ? InkWell(
                                  onTap: () {
                                    showDialog(
                                      context: context,
                                      builder: (BuildContext context) {
                                        return RadioDialog(
                                          isMarkToAll: true,
                                            dataList: dataListSelected,
                                            selectedRadio: selectedRadio,
                                            onRadioSelected:
                                            setSelectedRadio,
                                            studentId: dataListSelected
                                                .map((student) =>
                                                student.uniqueId
                                                    .toString())
                                                .toList(),
                                            finalDate: finalDate,
                                            markAttendanceResponse:
                                            markAttendanceResponse!,
                                            isAll: true,
                                            section_id: selectedSession!.id
                                                .toString(),
                                            index: 0,
                                            selectedType: selectedType,
                                            context: context
                                        );
                                      },
                                    ).then((value) {
                                      setState(() {
                                        dataListSelected.clear();
                                      });
                                    });
                                  },
                                  child: Container(
                                    decoration: BoxDecoration(
                                      color: ColorConstant.btnColor,
                                      borderRadius:
                                      BorderRadius.circular(20),
                                    ),
                                    padding: const EdgeInsets.symmetric(
                                        horizontal: 5, vertical: 8),
                                    child: Text(
                                      "Mark To Selected($countMarked)",
                                      style: const TextStyle(
                                          fontSize: 13,
                                          fontWeight: FontWeight.w600,
                                          color: Colors.black),
                                    ),
                                  ),
                                )
                                    : Container()
                              ],
                            )
                          : Container(),
                    ],
                  ),
                ),
              ),
            ],
          ),
          selectedClass != null && selectedSession != null
              ? markAttendanceResponse != null &&
                      markAttendanceResponse.toString().isNotEmpty
                  ? Expanded(
                    child: Column(
                      children: [
                        const SizedBox(
                          height: 8,
                        ),
                        SizedBox(
                          height: 60,
                          child: ListView.separated(
                            padding:
                                const EdgeInsets.symmetric(horizontal: 15),
                            shrinkWrap: true,
                            scrollDirection: Axis.horizontal,
                            itemCount: markAttendanceResponse!
                                .attendanceStatus!.length,
                            itemBuilder: (context, index) {
                              final attendanceData = markAttendanceResponse!
                                  .attendanceStatus![index];
                              return AttendanceBadgeButton(
                                code: attendanceData.code.toString(),
                                text: attendanceData.name.toString(),
                                badgeValue:
                                    attendanceData.users!.length.toString(),
                                onPressed: () {
                                  setState(() {
                                    selectedType = index;
                                  });
                                  handleButtonPressed(
                                    attendanceData.name.toString(),
                                    attendanceData.users!,
                                  );
                                },
                                color: attendanceData.color.toString(),
                                selected: selectedButton ==
                                    attendanceData.name.toString(),
                              );
                            },
                            separatorBuilder:
                                (BuildContext context, int index) {
                              return const SizedBox(
                                width: 20,
                              );
                            },
                          ),
                        ),
                        const SizedBox(
                          height: 5,
                        ),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            _buildSearchField(),
                          ],
                        ),
                        isLoading != true
                            ? dataList != null &&
                                    dataList.isNotEmpty &&
                                    markAttendanceResponse!
                                        .attendanceStatus![selectedType].holiday
                                        .toString()
                                        .isEmpty
                                ? Expanded(
                                  child: SingleChildScrollView(
                                    child: ListView.separated(
                                        shrinkWrap: true,
                                        itemCount: dataList.length,
                                        physics:
                                            const NeverScrollableScrollPhysics(),
                                        itemBuilder: (context, index) {
                                          Users item = dataList[index];
                                          return GestureDetector(
                                            onTap: () {
                                              // if multi-select mode is true, tap should select List item
                                              if (selectMode && dataListSelected.isNotEmpty) {
                                                setState(() {
                                                  if(dataListSelected.contains(dataList[index])){
                                                    dataListSelected.remove(
                                                        dataList[index]);
                                                  }else {
                                                    dataListSelected.add(
                                                        dataList[index]);
                                                  }
                                                  countMarked = dataListSelected.length;
                                                });
                                              } else {
                                                // Stop multi-select mode when there's no more selected List item
                                                debugPrint('selectMode STOP');
                                                selectMode = false;
                                                Navigator.push(
                                                    context,
                                                    CustomRoute(
                                                        builder: (context) =>
                                                            StudentScreen(
                                                              users: item,
                                                            )
                                                    )
                                                );
                                              }
                                            },
                                            // Start List multi-select mode on long press
                                            onLongPress: () {
                                              if (!selectMode) {
                                                selectMode = true;
                                              }
                                              setState(() {
                                                if(dataListSelected.contains(dataList[index])) {
                                                  dataListSelected.remove(
                                                      dataList[index]);
                                                }else{
                                                  dataListSelected.add(
                                                      dataList[index]);
                                                }
                                                countMarked = dataListSelected.length;
                                              });
                                            },
                                            child: Card(
                                              child: Container(
                                                color: dataListSelected.contains(dataList[index]) ? Colors.lightBlueAccent : Colors.white,
                                                child: Padding(
                                                  padding:
                                                  const EdgeInsets.symmetric(
                                                      horizontal: 10,
                                                      vertical: 12),
                                                  child: Row(
                                                    mainAxisAlignment:
                                                    MainAxisAlignment
                                                        .spaceBetween,
                                                    crossAxisAlignment:
                                                    CrossAxisAlignment.start,
                                                    children: [
                                                      Container(
                                                        height: 80,
                                                        width: 80,
                                                        decoration: BoxDecoration(
                                                            borderRadius:
                                                            BorderRadius.circular(
                                                                40),
                                                            image: item.image !=
                                                                null &&
                                                                item.image
                                                                    .toString()
                                                                    .isNotEmpty
                                                                ? DecorationImage(
                                                                image: NetworkImage(item
                                                                    .image
                                                                    .toString()),
                                                                fit: BoxFit
                                                                    .cover)
                                                                : DecorationImage(
                                                                image: AssetImage(
                                                                    ImageConstant.student),
                                                                fit: BoxFit.cover)),
                                                      ),
                                                      const SizedBox(
                                                        width: 15,
                                                      ),
                                                      Expanded(
                                                        flex: 3,
                                                        child: Column(
                                                          crossAxisAlignment:
                                                          CrossAxisAlignment
                                                              .start,
                                                          mainAxisAlignment:
                                                          MainAxisAlignment
                                                              .spaceEvenly,
                                                          children: [
                                                            Text(
                                                              item.name
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontSize: 18,
                                                                  fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                                  color: Colors
                                                                      .black),
                                                            ),
                                                            const SizedBox(
                                                              height: 5,
                                                            ),
                                                            Text(
                                                              "UniqueId: ${item.uniqueId}",
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                                  fontSize: 12,
                                                                  color: Theme.of(
                                                                      context)
                                                                      .primaryColor),
                                                            ),
                                                            const SizedBox(
                                                              height: 5,
                                                            ),
                                                            Text(
                                                              "Roll No: ${item.rollNo}",
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                                  fontSize: 12,
                                                                  color: Theme.of(
                                                                      context)
                                                                      .primaryColor),
                                                            ),
                                                            const SizedBox(
                                                              height: 5,
                                                            ),
                                                            Text(
                                                              "Admission No: ${item.admissionNo}",
                                                              style: TextStyle(
                                                                  fontWeight:
                                                                  FontWeight
                                                                      .w500,
                                                                  fontSize: 12,
                                                                  color: Theme.of(
                                                                      context)
                                                                      .primaryColor),
                                                            ),
                                                          ],
                                                        ),
                                                      ),
                                                      Column(
                                                        children: [
                                                          InkWell(
                                                              onTap: () {
                                                                showDialog(
                                                                  context:
                                                                  context,
                                                                  builder:
                                                                      (BuildContext
                                                                  context) {
                                                                    return RadioDialog(
                                                                      isMarkToAll: false,
                                                                      dataList:
                                                                      dataList,
                                                                      selectedRadio:
                                                                      selectedRadio,
                                                                      onRadioSelected:
                                                                      setSelectedRadio,
                                                                      id: item
                                                                          .uniqueId
                                                                          .toString(),
                                                                      finalDate:
                                                                      finalDate,
                                                                      markAttendanceResponse:
                                                                      markAttendanceResponse!,
                                                                      isAll:
                                                                      false,
                                                                      section_id:
                                                                      selectedSession!
                                                                          .id
                                                                          .toString(),
                                                                      index: index,
                                                                      selectedType: selectedType,
                                                                      context: context,
                                                                    );
                                                                  },
                                                                ).then((value){
                                                                  setState(() {});
                                                                });
                                                              },
                                                              child: const Icon(
                                                                Icons.check_circle_outline_rounded,
                                                                size: 30,
                                                                color: Colors.green,
                                                              ),
                                                          ),
                                                          const SizedBox(
                                                            height: 5,
                                                          ),
                                                          Container(
                                                            decoration:
                                                            BoxDecoration(
                                                              color: Color(
                                                                  int.parse(item
                                                                      .statusColor
                                                                      .toString()
                                                                      .replaceAll(
                                                                      '#',
                                                                      '0xff'))),
                                                              shape:
                                                              BoxShape.circle,
                                                            ),
                                                            child: Padding(
                                                              padding:
                                                              const EdgeInsets
                                                                  .all(10),
                                                              child: Text(
                                                                item.statusCode
                                                                    .toString(),
                                                                style: const TextStyle(
                                                                    fontSize: 18,
                                                                    fontWeight:
                                                                    FontWeight
                                                                        .w500),
                                                              ),
                                                            ),
                                                          ),
                                                        ],
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                            ),
                                          );
                                        },
                                        separatorBuilder:
                                            (BuildContext context, int index) {
                                          return const SizedBox(
                                            height: 15,
                                          );
                                        },
                                      ),
                                  ),
                                )
                                : Padding(
                                    padding: EdgeInsets.only(
                                        top: MediaQuery.of(context)
                                                .size
                                                .height *
                                            1 /
                                            4),
                                    child: Center(
                                      child: Text(
                                        "No Classes due to ${markAttendanceResponse!.attendanceStatus![selectedType].holiday.toString()}",
                                        style: const TextStyle(
                                            fontSize: 18,
                                            fontWeight: FontWeight.w500,
                                            color: Colors.black),
                                      ),
                                    ),
                                  )
                            : const CustomLoader()
                      ],
                    ),
                  )
                  : const Center(
                      child: CustomLoader(),
                    )
              : Center(
                  child: Padding(
                    padding: EdgeInsets.only(
                        top: MediaQuery.of(context).size.height * 1 / 3),
                    child: const Text(
                      "Select Your option from above",
                      style: TextStyle(
                          fontWeight: FontWeight.w700,
                          fontSize: 18,
                          color: Colors.black54),
                    ),
                  ),
                ),
        ],
      ),
    );
  }

  //Search inputField
  Widget _buildSearchField() {
    return SizedBox(
      width: MediaQuery.sizeOf(context).width,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 15.0,vertical: 2),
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
    List<Users> filteredList = [];
    if (newQuery.isEmpty) {
      dataList = dataListFilter;
      setData(dataList);
    } else {
      dataList = dataListFilter;
      for (int i = 0; i < dataList!.length; i++) {

        if (dataList[i].name != null &&
            dataList[i]
                .name!
                .toString()
                .toLowerCase()
                .contains(newQuery.toLowerCase()) ||
            dataList[i].uniqueId != null &&
                dataList[i]
                    .uniqueId!
                    .toLowerCase()
                    .contains(newQuery.toLowerCase()) ||
            dataList[i].rollNo != null &&
                dataList[i]
                    .rollNo!
                    .toLowerCase()
                    .contains(newQuery.toLowerCase())) {
          filteredList.add(dataList[i]);
        }
      }
      setData(filteredList);
    }
  }

  //this method is for refreshing the data according to the given list
  setData(List<Users> list) {
    setState(() {
      dataList = list;
      debugPrint("Filter List==>${dataList!.length}");
      setState(() {

      });
    });
  }

  void handleButtonPressed(String status, List<Users> listData) {
    dataList = listData;
    setState(() {});
  }

  fetchAttendance(){
    fetchAttendanceInfo().then((response) {
      isLoading = false;
      print("isLoading:::?${isLoading}");
      if (response != null &&
          response.toString().isNotEmpty) {
        setState(() {
          dataList = response
              .attendanceStatus![selectedType].users! ?? [];
          dataListFilter = response
              .attendanceStatus![selectedType].users! ?? [];
          markAttendanceResponse = response;
        });
      } else {
        isLoading = false;
        print("isLoading[[[${isLoading}");
      }
    });
  }
}

class RadioDialog extends StatefulWidget {
  final String selectedRadio;
  final ValueChanged<String> onRadioSelected;
  String? id;
  List<String>? studentId;
  bool isAll;
  bool isMarkToAll;
  String finalDate;
  List dataList;
  String section_id;
  MarkAttendanceResponse markAttendanceResponse;
  int index;
  BuildContext context;
  int selectedType;

  RadioDialog(
      {required this.selectedRadio,
      required this.onRadioSelected,
      required this.section_id,
      required this.dataList,
      this.id,
      required this.finalDate,
      required this.markAttendanceResponse,
      this.studentId,
        required this.index,
        required this.selectedType,
        required this.context,
        required this.isMarkToAll,
      required this.isAll});

  @override
  _RadioDialogState createState() => _RadioDialogState();
}

class _RadioDialogState extends State<RadioDialog> {
  late String selectedRadio;
  late String selectedRadioName;
  late String selectedRadioCode;
  late String selectedRadioColor;
  late FToast fToast;
  bool isLoading = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();

    selectedRadio = widget.selectedRadio; // Initialize with the selected value
  }

  @override
  Widget build(
    BuildContext context,
  ) {
    return Dialog(
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
      child: StatefulBuilder(
        builder: (BuildContext context, StateSetter setState) {
          final filteredList = widget.markAttendanceResponse.attendanceStatus!
              .where((status) => status.name != "unassigned")
              .toList();
          return Padding(
            padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 15),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text(
                  "Mark Attendance",
                  style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w600,
                      color: Colors.black),
                ),
                const SizedBox(
                  height: 20,
                ),
                ListView.builder(
                  shrinkWrap: true,
                  itemCount: filteredList.length,
                  itemBuilder: (BuildContext context, int index) {
                    final status = filteredList[index];

                    return RadioListTile<String>(
                      title: Text(status.name.toString()),
                      value: status.id.toString(),
                      groupValue: selectedRadio,
                      onChanged: (String? value) {
                        setState(() {
                          selectedRadio = value!;
                          selectedRadioName = status.name.toString();
                          selectedRadioCode = status.code.toString();
                          selectedRadioColor = status.color.toString();
                        });
                      },
                    );
                  },
                ),
                const SizedBox(
                  height: 25,
                ),
                InkWell(
                  onTap: () async {
                    setState(() {
                      isLoading = true;
                    });

                    if (selectedRadio.toString().isNotEmpty &&
                        selectedRadio != null) {

                      Map requestBody = {
                        "attendance_status_id": selectedRadio.toString(),
                        "unique_id": widget.isAll
                            ? widget.studentId.toString()
                            : widget.id, // uniq_id,
                      };

                      log("requestBody of radio >>${requestBody.toString()}");


                      await callMarkAttendence(requestBody);
                      for(AttendanceStatus status in  widget.markAttendanceResponse.attendanceStatus!){
                        if(status.name == selectedRadioName){
                          if(!widget.isAll) {
                            setState(() {
                              widget.dataList[widget.index].statusName = selectedRadioName;
                              widget.dataList[widget.index].statusCode = selectedRadioCode;
                              widget.dataList[widget.index].statusColor = selectedRadioColor;
                              status.users!.add(widget.dataList[widget.index]);
                              widget.dataList.removeAt(widget.index);
                            });
                          }else if(widget.isMarkToAll){
                            for(var marked in widget.dataList){
                              marked.statusName = selectedRadioName;
                              marked.statusCode = selectedRadioCode;
                              marked.statusColor = selectedRadioColor;
                              status.users!.add(marked);
                            }
                          }
                          break;
                        }
                      }
                      setState(() {
                        isLoading = false;
                      });
                      Navigator.of(context).pop(true);
                    }
                  },
                  child: Container(
                    height: 50,
                    decoration: BoxDecoration(
                        borderRadius: BorderRadius.circular(25),
                        color: ColorConstant.btnColor),
                    child: Center(
                        child: isLoading ? const CircularProgressIndicator() :const Text(
                      "Assign",
                      style: TextStyle(
                          fontWeight: FontWeight.w500,
                          fontSize: 18,
                          color: Colors.black),
                    )),
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Future<void> callMarkAttendence(Map requestBody) async{
    await context
        .read<TeacherMarkAttendanceProvider>()
        .markAttendance(widget.section_id, widget.finalDate,
        requestBody, fToast, context);
  }

}
