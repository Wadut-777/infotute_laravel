import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/lms/widget/chapterScreen.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:provider/provider.dart';

class FlipClassScreen extends StatefulWidget {
  FlipClassScreen({Key? key, required this.uniq_id, required this.subject_id})
      : super(key: key);
  String uniq_id;
  String subject_id;

  @override
  State<FlipClassScreen> createState() => _FlipClassScreenState();
}

class _FlipClassScreenState extends State<FlipClassScreen> {
  late FToast fToast;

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
          .getLmsFlipClass(widget.uniq_id, widget.subject_id, fToast,context),
      builder: (context, snapshot) {
        if (snapshot.connectionState == ConnectionState.waiting) {
          // display a loader while data is being fetched
          return  Center(
            child: CustomLoader(),
          );
        } else if (snapshot.hasError) {
          // handle error
          return Center(
            child: Text('Error: ${snapshot.error}'),
          );
        } else {
          final flipData = snapshot.data!.chapters;
          if (flipData != null && flipData.isNotEmpty) {
            return SingleChildScrollView(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text("Chapters",style: TextStyle(fontSize: 20,fontWeight: FontWeight.w500,color: Colors.black),),
                  const SizedBox(height: 10 ,),
                  ListView.separated(
                    shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: flipData.length,
                      itemBuilder: (context, index) {
                        return InkWell(
                          onTap: (){
                            Navigator.push(context, CustomRoute(builder: (context)=> ChapterScreen(uniq_id: widget.uniq_id, subject_id: widget.subject_id, class_id: flipData[index].id.toString(),)));
                          },
                          child: Stack(
                            children: [
                              Material(
                                elevation: 3,
                                borderRadius: BorderRadius.circular(15
                                ),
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
                                        padding: const EdgeInsets.fromLTRB(10,10,0,10),
                                        child: Row(
                                          children: [
                                            Container(
                                              height: 60,
                                              width: 60,
                                              decoration: BoxDecoration(
                                                borderRadius: BorderRadius.circular(30),
                                                image: DecorationImage(
                                                    image:
                                                    AssetImage(ImageConstant.flipClass),
                                                    fit: BoxFit.cover),
                                              ),
                                            ),
                                            const SizedBox(
                                              width: 15,
                                            ),
                                            Expanded(
                                              child: Column(
                                                crossAxisAlignment: CrossAxisAlignment.start,
                                                mainAxisAlignment:
                                                MainAxisAlignment.spaceBetween,
                                                children: [
                                                  Text(
                                                    flipData[index].name.toString(),
                                                    style: const TextStyle(
                                                        fontSize: 16,
                                                        fontWeight: FontWeight.w500,
                                                        color: Colors.black),
                                                  ),
                                                  const SizedBox(
                                                    height: 10,
                                                  ),
                                                  Text(
                                                    flipData[index]
                                                        .objective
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
                                    ],
                                  ),
                                ),
                              ),
                              Positioned(
                                top: 15,
                                right: 0,
                                child: Container(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 12, vertical: 5),
                                  decoration:  BoxDecoration(
                                    borderRadius: const BorderRadius.only(
                                      topLeft: Radius.circular(15),
                                      bottomLeft: Radius.circular(15),
                                    ),
                                    color:  Theme.of(context).primaryColor,
                                  ),
                                  child:  const Text("Read",
                                    style: TextStyle(
                                        fontWeight: FontWeight.w500,
                                        fontSize: 14,
                                        color: Colors.white
                                    ),
                                  ),
                                ),
                              ),
                            ],
                          ),
                        );
                      }, separatorBuilder: (BuildContext context, int index) {
                      return const SizedBox(height: 15,);
                  },
                  ),
                ],
              ),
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
                      "No Chapter Available",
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
