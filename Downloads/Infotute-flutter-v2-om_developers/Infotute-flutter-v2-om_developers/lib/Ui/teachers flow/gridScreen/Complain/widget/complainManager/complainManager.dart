import 'package:auto_size_text/auto_size_text.dart';
import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/Complain/widget/complainManager/managerDetail.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/provider/teacher/complain/TeacherComplainProvider.dart';
import 'package:provider/provider.dart';
import 'package:shimmer_animation/shimmer_animation.dart';

import '../../../../../../models/Teacher/Complain/MyComplainResponse.dart';

class ComplainManager extends StatefulWidget {
   ComplainManager({Key? key,required this.dataList}) : super(key: key);
  List<Map<String, dynamic>> dataList;

  @override
  State<ComplainManager> createState() => _ComplainManagerState();
}

class _ComplainManagerState extends State<ComplainManager> {
  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherComplainProvider>();

    return widget.dataList.isNotEmpty &&
        widget.dataList.isNotEmpty
        ? Expanded(
      child: ListView.separated(
        padding: const EdgeInsets.symmetric(horizontal: 8),
        shrinkWrap: true,
        itemCount: widget.dataList.length,
        itemBuilder: (context, index) {

          final item = widget.dataList[index];
          Assign? assign = item['assign'];
          RaisedBy? raised = item['raised_by'];

          return InkWell(
            onTap: () {
              _showComplainDetail(context, item);
            },
            child: Stack(
              children:[
                Container(
                decoration: BoxDecoration(
                  color: const Color(
                      0xffD6D6D6),
                  borderRadius:
                  BorderRadius
                      .circular(15),
                ),
                padding: const EdgeInsets
                    .fromLTRB(
                    10, 15, 8, 10),
                child: Column(
                  crossAxisAlignment:
                  CrossAxisAlignment
                      .start,
                  mainAxisAlignment:
                  MainAxisAlignment
                      .spaceBetween,
                  children: [
                    Row(
                      children: [
                        const Text(
                          "Complain No:",
                          style: TextStyle(
                              fontWeight:
                              FontWeight
                                  .w700,
                              fontSize:
                              16,
                              color: Colors
                                  .black),
                        ),
                        const SizedBox(
                          width: 3,
                        ),
                        Text(
                          item[
                          'complain_unique_id'],
                          style: const TextStyle(
                              fontSize:
                              14,
                              fontWeight:
                              FontWeight
                                  .w700,
                              color: Colors
                                  .black),
                        ),
                      ],
                    ),
                    const SizedBox(
                      height: 15,
                    ),
                    Row(
                      mainAxisAlignment:MainAxisAlignment.start,
                      children: [
                        Expanded(
                          flex: 2,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              const Text("Raised By",style: TextStyle(fontSize: 16,fontWeight: FontWeight.w700,color: Colors.black),),
                              const SizedBox(height: 8,),
                              Container(
                                height: 60,
                                width: 60,
                                decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(30),
                                    image: raised!.photo != null && raised.photo.toString().isNotEmpty ? DecorationImage(image: NetworkImage(raised.photo.toString()),fit: BoxFit.cover) : DecorationImage(image: AssetImage(ImageConstant.teacher))
                                ),
                              ),
                              const SizedBox(height: 8,),
                              Padding(
                                padding: const EdgeInsets.only(left: 8.0),
                                child: Text(raised.name.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w700,color: Colors.black),textAlign: TextAlign.center,),
                              ),
                            ],
                          ),
                        ),
                        item['status'] !=
                            'pending' ?  Expanded(
                          flex: 2,
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.center,
                            children: [
                              const Text("Assigned To",style: TextStyle(fontSize: 16,fontWeight: FontWeight.w700,color: Colors.black),),
                              const SizedBox(height: 8,),
                              Container(
                                height: 60,
                                width: 60,
                                decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(30),
                                    image: assign!.photo != null && assign.photo.toString().isNotEmpty ? DecorationImage(image: NetworkImage(assign.photo.toString()),fit: BoxFit.cover) : DecorationImage(image: AssetImage(ImageConstant.student))
                                ),
                              ),
                              const SizedBox(height: 8,),
                              Text(assign.name.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w700,color: Colors.black),textAlign: TextAlign.center,),
                            ],
                          ),
                        ) : Container(),
                      ],
                    ),
                    const SizedBox(height: 20,),
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text("Title :",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 16,color: Colors.black),),
                            SizedBox(
                              height: 10,
                            ),
                            Text("Description :",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 16,color: Colors.black),),
                          ],
                        ),
                        const SizedBox(width: 10,),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              AutoSizeText(
                                item['title'],
                                style: const TextStyle(
                                    fontWeight:
                                    FontWeight
                                        .w400,
                                    fontSize: 16,
                                    color: Colors
                                        .black54),
                              ),
                              const SizedBox(
                                height: 10,
                              ),
                              AutoSizeText(
                                item['description'],
                                style: const TextStyle(
                                    fontWeight:
                                    FontWeight
                                        .w400,
                                    fontSize: 16,
                                    color: Colors
                                        .black54),
                                maxLines: 3,
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 15,),
                    Text(
                      "Raised On : ${item['issue_date'] != null && item['issue_date'].toString().isNotEmpty ? FormatedDate.getOnlyDate(item['issue_date']) : ""}",
                      style: const TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.w400,
                          color: Colors.black),
                    ),
                  ],
                ),
              ),
                Positioned(
                  top: 10,
                  right: 0,
                  child: Shimmer(
                    color: Colors.white,
                    child: Container(
                      padding:
                      const EdgeInsets.symmetric(
                          horizontal: 25,
                          vertical: 8),
                      decoration:  BoxDecoration(
                        borderRadius:
                        BorderRadius.only(
                          topLeft:
                          Radius.circular(15),
                          bottomLeft:
                          Radius.circular(15),
                        ),
                        color: item['status'] ==
                            'pending' || item['status'] ==
                            'closed'
                            ? const Color(0xffF83E5C) :Color(0xffFA9696),
                      ),
                      child: Text(
                        item['status']
                            .toString(),
                        style: TextStyle(
                            fontWeight:
                            FontWeight.w400,
                            fontSize: 14,
                            color: Colors.white
                        ),
                      ),
                    ),
                  ),),
          ],

            ),
          );
        },
        separatorBuilder:
            (BuildContext context,
            int index) {
          return const SizedBox(
            height: 10,
          );
        },
      ),
    ) : Expanded(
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
                "No Complain Available",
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

  Future<void> _showComplainDetail(BuildContext context, Map<String, dynamic> complainData) async {
    await showDialog(
        context: context,
        builder: (BuildContext context) {
          return ManagerDetail(complainData: complainData);
        });
  }

}
