import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/ratingBar/starDisplay.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:provider/provider.dart';

class ChooseElectiveScreen extends StatefulWidget {
  ChooseElectiveScreen({Key? key, required this.uniq_id}) : super(key: key);
  String uniq_id;

  @override
  State<ChooseElectiveScreen> createState() => _ChooseElectiveScreenState();
}

class _ChooseElectiveScreenState extends State<ChooseElectiveScreen> {
  bool mil = true;
  bool elective = false;
  late FToast fToast;
  int selectMil = -1;
  int selectElective = -1;
  String milSubjectId = '';
  String electiveSubjectId = '';

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(
              image: AssetImage(ImageConstant.backGroundImage),
              fit: BoxFit.cover)),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        appBar: AppBar(
          elevation: 0,
          flexibleSpace: Image.asset(
            ImageConstant.studentBg,
            fit: BoxFit.fill,
          ),
        ),
        body: Padding(
          padding: const EdgeInsets.symmetric(vertical: 5),
          child: Column(
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  ElevatedButton(
                    onPressed: () {
                      setState(() {
                        mil = true;
                        elective = false;
                      });
                    },
                    style: ElevatedButton.styleFrom(
                      shape: const RoundedRectangleBorder(),
                      backgroundColor:
                          mil ? Theme.of(context).primaryColor : Colors.white,
                      minimumSize:
                          Size(MediaQuery.of(context).size.width / 2.1, 40),
                      elevation: 0,
                    ),
                    child: const Text(
                      "MIL",
                      style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w300,
                          color: Colors.black),
                    ),
                  ),
// SizedBox(width: 10,),
                  ElevatedButton(
                    onPressed: () {
                      setState(() {
                        elective = true;
                        mil = false;
                      });
                    },
                    child: const Text(
                      "ELECTIVE",
                      style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w300,
                          color: Colors.black),
                    ),
                    style: ElevatedButton.styleFrom(
                        shape: const RoundedRectangleBorder(),
                        backgroundColor: elective
                            ? Theme.of(context).primaryColor
                            : Colors.white,
                        minimumSize:
                            Size(MediaQuery.of(context).size.width / 2.1, 40),
                        elevation: 0),
                  ),
                ],
              ),
              const SizedBox(
                height: 20,
              ),
             if (mil) FutureBuilder(
                future: context
                    .read<StudentLmsSubjectProvider>()
                    .getMilSubjects(widget.uniq_id, fToast,context) ,//: context.read<StudentLmsSubjectProvider>().getElectiveSubjects(widget.uniq_id, fToast),
                builder: (context,snapshot){
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    // display a loader while data is being fetched
                    return  Center(
                      child: CustomLoader(),
                    );
                  } else if (snapshot.hasError) {
                    print("Error: ${snapshot.error}");
                    // handle error
                    return Center(
                      child: Text(''),
                    );
                  } else {
                    final milSubject = snapshot.data!.subjects;
                    if (milSubject != null && milSubject.isNotEmpty) {
                      return Expanded(
                        child: SingleChildScrollView(
                          child: Column(
                            children: [
                              ListView.separated(
                                padding: const EdgeInsets.symmetric(
                                    vertical: 45, horizontal: 10),
                                shrinkWrap: true,
                                physics: NeverScrollableScrollPhysics(),
                                itemCount: milSubject.length,
                                itemBuilder: (context, index) {
                                  return InkWell(
                                    onTap: () {
                                      setState(() {
                                        selectMil =
                                        (selectMil == index)
                                            ? -1
                                            : index;
                                        milSubjectId = milSubject[selectMil].id.toString();
                                      });
                                    },
                                    child: Stack(
                                      // fit: StackFit.loose,
                                      clipBehavior: Clip.none,
                                      // alignment: Alignment.topRight,
                                      children: [
                                        Container(
                                          decoration: BoxDecoration(
                                            color: const Color(0xffE8BBC8),
                                            borderRadius: BorderRadius.circular(15),
                                          ),
                                          child: Column(
                                            children: [
                                              Material(
                                                elevation: 3,
                                                shadowColor: Colors.black54,
                                                borderRadius: BorderRadius.circular(15),
                                                child: Container(
                                                  // height : 100,
                                                  width: double.infinity,
                                                  decoration: BoxDecoration(
                                                    color: (selectMil == index)? Theme.of(context).primaryColor :Colors.white,
                                                    borderRadius:
                                                        BorderRadius.circular(15),
                                                  ),
                                                  padding: const EdgeInsets.fromLTRB(
                                                      15, 15, 15, 3),
                                                  child: Column(
                                                    crossAxisAlignment:
                                                        CrossAxisAlignment.start,
                                                    children: [
                                                      Row(
                                                        children: [
                                                          Container(
                                                            height: 30,
                                                            width: 30,
                                                            color:
                                                                const Color(0xff005911),
                                                            child: const Center(
                                                              child: Text(
                                                                "M",
                                                                style: TextStyle(
                                                                    color: Colors.white,
                                                                    fontSize: 18,
                                                                    fontWeight:
                                                                        FontWeight
                                                                            .w700),
                                                              ),
                                                            ),
                                                          ),
                                                          const SizedBox(
                                                            width: 10,
                                                          ),
                                                          Image.asset(
                                                            ImageConstant.openBook,
                                                            fit: BoxFit.cover,
                                                            height: 30,
                                                          ),
                                                          const SizedBox(
                                                            width: 10,
                                                          ),
                                                          Image.asset(
                                                            ImageConstant.library_icon,
                                                            fit: BoxFit.cover,
                                                            height: 30,
                                                          ),
                                                        ],
                                                      ),
                                                      const SizedBox(
                                                        height: 10,
                                                      ),
                                                      Text(
                                                        milSubject[index]
                                                            .name
                                                            .toString(),
                                                        style: const TextStyle(
                                                            fontSize: 20,
                                                            fontWeight: FontWeight.w700,
                                                            color: Colors.black),
                                                        maxLines: 2,
                                                        softWrap: true,
                                                        overflow: TextOverflow.ellipsis,
                                                      ),
                                                      const SizedBox(
                                                        height: 10,
                                                      ),
                                                      Row(
                                                        children: [
                                                          Text(
                                                            "Teacher :",
                                                            style: TextStyle(
                                                                fontWeight:
                                                                    FontWeight.w400,
                                                                fontSize: 18,
                                                                color: Theme.of(context)
                                                                    .primaryColor),
                                                          ),
                                                          Text(
                                                            milSubject[index]
                                                                .teacher
                                                                .toString(),
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight.w400,
                                                                fontSize: 18,
                                                                color: Colors.black),
                                                          ),
                                                        ],
                                                      ),
                                                      Padding(
                                                        padding: const EdgeInsets.only(
                                                            right: 8.0),
                                                        child: Row(
                                                          mainAxisAlignment:
                                                              MainAxisAlignment.end,
                                                          children: [
                                                            const StarDisplay(
                                                              value: 2,
                                                            ),
                                                            SizedBox(
                                                              width:
                                                                  MediaQuery.of(context)
                                                                          .size
                                                                          .width /
                                                                      3.5,
                                                            ),
                                                            // Chip(label: Text("View",style: TextStyle(fontWeight: FontWeight.w400,fontSize: 12,color: Colors.white),),backgroundColor: Theme.of(context).primaryColor,)
                                                          ],
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ),
                                              ),
                                              Container(
                                                // height: 40,
                                                width: double.infinity,
                                                decoration: const BoxDecoration(
                                                  color: Color(0xffE8BBC8),
                                                  borderRadius: BorderRadius.only(
                                                      bottomLeft: Radius.circular(15),
                                                      bottomRight: Radius.circular(15)),
                                                ),
                                                padding: const EdgeInsets.symmetric(
                                                    vertical: 14, horizontal: 10),
                                                child: Row(
                                                  children: [
                                                    Image.asset(
                                                      ImageConstant.assignment_icon,
                                                      fit: BoxFit.cover,
                                                      height: 15,
                                                    ),
                                                    const SizedBox(
                                                      width: 8,
                                                    ),
                                                    const Text(
                                                      "Assignment (3/2)",
                                                      style: TextStyle(
                                                          fontWeight: FontWeight.w400,
                                                          fontSize: 12,
                                                          color: Color(0xffEA1233)),
                                                    ),
                                                    const SizedBox(
                                                      width: 15,
                                                    ),
                                                    Image.asset(
                                                      ImageConstant.calendar_icon,
                                                      fit: BoxFit.cover,
                                                      height: 15,
                                                    ),
                                                    const SizedBox(
                                                      width: 8,
                                                    ),
                                                    const Text(
                                                      "Submission date 26/11/2022",
                                                      style: TextStyle(
                                                          fontWeight: FontWeight.w400,
                                                          fontSize: 12,
                                                          color: Color(0xffEA1233)),
                                                    ),
                                                  ],
                                                ),
                                              ),
                                            ],
                                          ),
                                        ),
                                        Positioned(
                                          top: -40,
                                          right: 10,
                                          child: Container(
                                            height: 100,
                                            width: 100,
                                            decoration: BoxDecoration(
                                              borderRadius: BorderRadius.circular(50),
                                              border: Border.all(
                                                color: Colors.black54,
                                                width: 1,
                                              ),
                                            ),
                                            child: ClipRRect(
                                              borderRadius: BorderRadius.circular(50),
                                              child: milSubject[index].subject_image != null && milSubject[index].subject_image.toString().isNotEmpty ? Image.network(
                                                milSubject[index].subject_image.toString(),
                                                fit: BoxFit.cover,
                                                errorBuilder: (BuildContext context, Object exception, StackTrace? stackTrace) {
                                                  return Image.asset(
                                                    ImageConstant.match_icon, // Replace with your actual asset image path
                                                    fit: BoxFit.cover,
                                                  );
                                                },
                                              ) : Image.asset(
                                                ImageConstant.match_icon, // Replace with your actual asset image path
                                                fit: BoxFit.cover,
                                              ),
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  );
                                },
                                separatorBuilder: (BuildContext context, int index) {
                                  return const Column(
                                    children: [
                                      SizedBox(
                                        height: 5,
                                      ),
                                      Divider(),
                                      SizedBox(
                                        height: 35,
                                      ),
                                    ],
                                  );
                                },
                              ),
                           milSubjectId.isNotEmpty && milSubjectId != null ? ElevatedButton(
                                onPressed: (){
                                  print("selected mil>>${selectMil}");
                                  print("subjectid mil>>${milSubjectId}");
                                  context.read<StudentLmsSubjectProvider>().requestMilSubject(widget.uniq_id, milSubjectId, fToast, context);
                              },
                             child: Text("Submit",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.white),),
                                style: ElevatedButton.styleFrom(backgroundColor: ColorConstant.btnColor),
                              ) : Container(),
                            ],
                          ),
                        ),
                      );
                    } else {
                     return Expanded(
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
                                const Text(
                                  "No Subjects Available",
                                  style: TextStyle(
                                      fontSize: 14,
                                      fontWeight: FontWeight.w500,
                                      color: Colors.grey),
                                ),
                              ],
                            ),
                          ),
                        ),
                      );
                    }
                  }
                },
              ) else FutureBuilder(
               future: context.read<StudentLmsSubjectProvider>().getElectiveSubjects(widget.uniq_id, fToast,context
               ),
                 builder: (context,snapshot){
                   if (snapshot.connectionState == ConnectionState.waiting) {
                     // display a loader while data is being fetched
                     return  Center(
                       child: CustomLoader(),
                     );
                   } else if (snapshot.hasError) {
                     // handle error
                     print("Error: ${snapshot.error}");
                     return Center(
                       child: Text(''),
                     );
                   } else {
                     final electiveSubject = snapshot.data!.subjects;
                     if (electiveSubject != null && electiveSubject.isNotEmpty) {
                       return Expanded(
                         child: SingleChildScrollView(
                           child: Column(
                             children: [
                               ListView.separated(
                                 padding: const EdgeInsets.symmetric(
                                     vertical: 45, horizontal: 10),
                                 shrinkWrap: true,
                                 physics: NeverScrollableScrollPhysics(),
                                 itemCount: electiveSubject.length,
                                 itemBuilder: (context, index) {
                                   return InkWell(
                                     onTap: () {
                                       setState(() {
                                         selectElective =
                                         (selectElective == index)
                                             ? -1
                                             : index;
                                         electiveSubjectId = electiveSubject[selectElective].id.toString();
                                       });
                                     },
                                     child: Stack(
                                       // fit: StackFit.loose,
                                       clipBehavior: Clip.none,
                                       // alignment: Alignment.topRight,
                                       children: [
                                         Container(
                                           decoration: BoxDecoration(
                                             color: const Color(0xffE8BBC8),
                                             borderRadius: BorderRadius.circular(15),
                                           ),
                                           child: Column(
                                             children: [
                                               Material(
                                                 elevation: 3,
                                                 shadowColor: Colors.black54,
                                                 borderRadius: BorderRadius.circular(15),
                                                 child: Container(
                                                   // height : 100,
                                                   width: double.infinity,
                                                   decoration: BoxDecoration(
                                                     color: (selectElective == index)? Theme.of(context).primaryColor :Colors.white,
                                                     borderRadius:
                                                     BorderRadius.circular(15),
                                                   ),
                                                   padding: const EdgeInsets.fromLTRB(
                                                       15, 15, 15, 3),
                                                   child: Column(
                                                     crossAxisAlignment:
                                                     CrossAxisAlignment.start,
                                                     children: [
                                                       Row(
                                                         children: [
                                                           Container(
                                                             height: 30,
                                                             width: 30,
                                                             color:
                                                             const Color(0xffF76B3B),
                                                             child: const Center(
                                                               child: Text(
                                                                 "E",
                                                                 style: TextStyle(
                                                                     color: Colors.white,
                                                                     fontSize: 18,
                                                                     fontWeight:
                                                                     FontWeight
                                                                         .w700),
                                                               ),
                                                             ),
                                                           ),
                                                           const SizedBox(
                                                             width: 10,
                                                           ),
                                                           Image.asset(
                                                             ImageConstant.openBook,
                                                             fit: BoxFit.cover,
                                                             height: 30,
                                                           ),
                                                           const SizedBox(
                                                             width: 10,
                                                           ),
                                                           Image.asset(
                                                             ImageConstant.library_icon,
                                                             fit: BoxFit.cover,
                                                             height: 30,
                                                           ),
                                                         ],
                                                       ),
                                                       const SizedBox(
                                                         height: 10,
                                                       ),
                                                       Text(
                                                         electiveSubject[index]
                                                             .name
                                                             .toString(),
                                                         style: const TextStyle(
                                                             fontSize: 20,
                                                             fontWeight: FontWeight.w700,
                                                             color: Colors.black),
                                                         maxLines: 2,
                                                         softWrap: true,
                                                         overflow: TextOverflow.ellipsis,
                                                       ),
                                                       const SizedBox(
                                                         height: 10,
                                                       ),
                                                       Row(
                                                         children: [
                                                           Text(
                                                             "Teacher :",
                                                             style: TextStyle(
                                                                 fontWeight:
                                                                 FontWeight.w400,
                                                                 fontSize: 18,
                                                                 color: Theme.of(context)
                                                                     .primaryColor),
                                                           ),
                                                           Text(
                                                             electiveSubject[index]
                                                                 .teacher
                                                                 .toString(),
                                                             style: const TextStyle(
                                                                 fontWeight:
                                                                 FontWeight.w400,
                                                                 fontSize: 18,
                                                                 color: Colors.black),
                                                           ),
                                                         ],
                                                       ),
                                                       Padding(
                                                         padding: const EdgeInsets.only(
                                                             right: 8.0),
                                                         child: Row(
                                                           mainAxisAlignment:
                                                           MainAxisAlignment.end,
                                                           children: [
                                                             const StarDisplay(
                                                               value: 2,
                                                             ),
                                                             SizedBox(
                                                               width:
                                                               MediaQuery.of(context)
                                                                   .size
                                                                   .width /
                                                                   3.5,
                                                             ),
                                                             // Chip(label: Text("View",style: TextStyle(fontWeight: FontWeight.w400,fontSize: 12,color: Colors.white),),backgroundColor: Theme.of(context).primaryColor,)
                                                           ],
                                                         ),
                                                       ),
                                                     ],
                                                   ),
                                                 ),
                                               ),
                                               Container(
                                                 // height: 40,
                                                 width: double.infinity,
                                                 decoration: const BoxDecoration(
                                                   color: Color(0xffE8BBC8),
                                                   borderRadius: BorderRadius.only(
                                                       bottomLeft: Radius.circular(15),
                                                       bottomRight: Radius.circular(15)),
                                                 ),
                                                 padding: const EdgeInsets.symmetric(
                                                     vertical: 14, horizontal: 10),
                                                 child: Row(
                                                   children: [
                                                     Image.asset(
                                                       ImageConstant.assignment_icon,
                                                       fit: BoxFit.cover,
                                                       height: 15,
                                                     ),
                                                     const SizedBox(
                                                       width: 8,
                                                     ),
                                                     const Text(
                                                       "Assignment (3/2)",
                                                       style: TextStyle(
                                                           fontWeight: FontWeight.w400,
                                                           fontSize: 12,
                                                           color: Color(0xffEA1233)),
                                                     ),
                                                     const SizedBox(
                                                       width: 15,
                                                     ),
                                                     Image.asset(
                                                       ImageConstant.calendar_icon,
                                                       fit: BoxFit.cover,
                                                       height: 15,
                                                     ),
                                                     const SizedBox(
                                                       width: 8,
                                                     ),
                                                     const Text(
                                                       "Submission date 26/11/2022",
                                                       style: TextStyle(
                                                           fontWeight: FontWeight.w400,
                                                           fontSize: 12,
                                                           color: Color(0xffEA1233)),
                                                     ),
                                                   ],
                                                 ),
                                               ),
                                             ],
                                           ),
                                         ),
                                         Positioned(
                                           top: -40,
                                           right: 10,
                                           child: Container(
                                             height: 100,
                                             width: 100,
                                             decoration: BoxDecoration(
                                               borderRadius: BorderRadius.circular(50),
                                               border: Border.all(
                                                 color: Colors.black54,
                                                 width: 1,
                                               ),
                                             ),
                                             child: ClipRRect(
                                               borderRadius: BorderRadius.circular(50),
                                               child: electiveSubject[index].subject_image != null && electiveSubject[index].subject_image.toString().isNotEmpty ? Image.network(
                                                 electiveSubject[index].subject_image.toString(),
                                                 fit: BoxFit.cover,
                                                 errorBuilder: (BuildContext context, Object exception, StackTrace? stackTrace) {
                                                   return Image.asset(
                                                     ImageConstant.match_icon, // Replace with your actual asset image path
                                                     fit: BoxFit.cover,
                                                   );
                                                 },
                                               ) : Image.asset(
                                                 ImageConstant.match_icon, // Replace with your actual asset image path
                                                 fit: BoxFit.cover,
                                               ),
                                             ),
                                           ),
                                         ),
                                       ],
                                     ),
                                   );
                                 },
                                 separatorBuilder: (BuildContext context, int index) {
                                   return const Column(
                                     children: [
                                       SizedBox(
                                         height: 5,
                                       ),
                                       Divider(),
                                       SizedBox(
                                         height: 35,
                                       ),
                                     ],
                                   );
                                 },
                               ),
                               // SizedBox(height: 10,),
                           electiveSubjectId.isNotEmpty && electiveSubjectId != null ? ElevatedButton(
                                 onPressed: (){
                                 print("subjectId>>${electiveSubjectId}");
                                 context.read<StudentLmsSubjectProvider>().requestElectiveSubject(widget.uniq_id, electiveSubjectId, fToast, context);
                               }, child: Text("Submit",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.white),),
                                 style: ElevatedButton.styleFrom(backgroundColor: ColorConstant.btnColor),
                               ) : Container(),

                             ],
                           ),
                         ),
                       );
                     } else {
                       return Expanded(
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
                                 const Text(
                                   "No Subjects Available",
                                   style: TextStyle(
                                       fontSize: 14,
                                       fontWeight: FontWeight.w500,
                                       color: Colors.grey),
                                 ),
                               ],
                             ),
                           ),
                         ),
                       );
                     }
                   }
                 },
             ),
            ],
          ),
        ),
      ),
    );
  }
}
