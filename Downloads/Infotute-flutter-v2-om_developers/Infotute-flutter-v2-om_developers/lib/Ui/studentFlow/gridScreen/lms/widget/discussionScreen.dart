import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/formate_date.dart';

import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:provider/provider.dart';

class DiscussionScreen extends StatefulWidget {
  DiscussionScreen({Key? key, required this.uniq_id, required this.subject_id})
      : super(key: key);
  String uniq_id;
  String subject_id;

  @override
  State<DiscussionScreen> createState() => _DiscussionScreenState();
}

class _DiscussionScreenState extends State<DiscussionScreen> {
  late FToast fToast;
  bool comment = false;
  final TextEditingController _commentController = TextEditingController();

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
          .getLmsDiscussion(widget.uniq_id, widget.subject_id, fToast,context),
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
          final discussionData = snapshot.data!.posts;
          if (discussionData != null && discussionData.isNotEmpty) {
            return ListView.separated(
              shrinkWrap: true,
              itemCount: discussionData.length,
              itemBuilder: (context, index) {
                return Card(
                  color: const Color(0xffDEEEF7),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(15),
                  ),
                  elevation: 3,
                  shadowColor: Colors.black,
                  child: Padding(
                    padding: const EdgeInsets.all(15),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          discussionData[index].post_message.toString(),
                          style: const TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.w500,
                              color: Colors.black),
                        ),
                        const SizedBox(
                          height: 15,
                        ),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Container(
                              width: 80,
                              height: 30,
                              decoration: BoxDecoration(
                                  color: const Color(0xffCDCDCD),
                                  borderRadius: BorderRadius.circular(15)),
                              child: Row(
                                mainAxisAlignment:
                                MainAxisAlignment.spaceEvenly,
                                children: [
                                  const Icon(
                                    Icons.thumb_up_alt,
                                    color: Colors.black,
                                    size: 20,
                                  ),
                                  Text(discussionData[index]
                                      .likes
                                      .toString()
                                      .isNotEmpty &&
                                      discussionData[index].likes != null
                                      ? discussionData[index].likes.toString()
                                      : "0"),
                                ],
                              ),
                            ),
                            InkWell(
                              onTap: () {
                                setState(() {
                                  comment = !comment;
                                });
                              },
                              child: Container(
                                width: 80,
                                height: 30,
                                decoration: BoxDecoration(
                                    color: const Color(0xffCDCDCD),
                                    borderRadius: BorderRadius.circular(15)),
                                child: Row(
                                  mainAxisAlignment:
                                  MainAxisAlignment.spaceEvenly,
                                  children: [
                                    const Icon(
                                      Icons.mode_comment,
                                      color: Colors.black,
                                      size: 20,
                                    ),
                                    Text(discussionData[index]
                                        .comments!
                                        .length
                                        .toString()),
                                  ],
                                ),
                              ),
                            ),
                            Container(
                              width: 80,
                              height: 30,
                              decoration: BoxDecoration(
                                  color: const Color(0xffCDCDCD),
                                  borderRadius: BorderRadius.circular(15)),
                              child: const Row(
                                mainAxisAlignment:
                                MainAxisAlignment.spaceEvenly,
                                children: [
                                  Icon(
                                    Icons.attach_file_outlined,
                                    color: Colors.black,
                                    size: 20,
                                  ),
                                  Text("0"),
                                ],
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(
                          height: 20,
                        ),
                        if (comment)
                          discussionData[index].comments != null &&
                              discussionData[index].comments!.isNotEmpty
                              ? ListView.separated(
                            shrinkWrap: true,
                            physics: const NeverScrollableScrollPhysics(),
                            itemCount:
                            discussionData[index].comments!.length,
                            itemBuilder: (context, item) {
                              String date = discussionData[index].comments![item].commented_at.toString().split("T").first.toString();
                              String time = discussionData[index].comments![item].commented_at.toString().split("T").last.toString();

                           /*   Text("2023-05-25T14:42:08".split("T").first.toString()),

                              Text("2023-05-25T14:42:08".split("T").last.toString()),*/
                              return Card(
                                elevation: 2,
                                shadowColor: Colors.black,
                                shape: RoundedRectangleBorder(
                                  borderRadius:
                                  BorderRadius.circular(10),
                                ),
                                child: Padding(
                                  padding: const EdgeInsets.all(10),
                                  child: Column(
                                    crossAxisAlignment:
                                    CrossAxisAlignment.start,
                                    children: [
                                      Row(
                                        children: [
                                          Container(
                                            height: 50,
                                            width: 50,
                                            decoration: BoxDecoration(
                                                borderRadius:
                                                BorderRadius
                                                    .circular(25),
                                                image: DecorationImage(
                                                    image: AssetImage(
                                                        ImageConstant
                                                            .student),
                                                    fit: BoxFit.cover)),
                                          ),
                                          const SizedBox(
                                            width: 10,
                                          ),
                                          Expanded(
                                            child: Column(
                                              crossAxisAlignment:
                                              CrossAxisAlignment
                                                  .start,
                                              children: [
                                                Text(
                                                  discussionData[index]
                                                      .comments![item]
                                                      .commented_by!
                                                      .name
                                                      .toString(),
                                                  style: const TextStyle(
                                                      fontWeight:
                                                      FontWeight.w500,
                                                      fontSize: 16,
                                                      color:
                                                      Colors.black),
                                                ),
                                                const SizedBox(
                                                  height: 8,
                                                ),
                                                Text(
                                                  discussionData[index]
                                                      .comments![item]
                                                      .comment
                                                      .toString(),
                                                  style: const TextStyle(
                                                      fontSize: 16,
                                                      fontWeight:
                                                      FontWeight.w400,
                                                      color:
                                                      Colors.black),
                                                ),
                                              ],
                                            ),
                                          ),
                                        ],
                                      ),
                                      Row(
                                        mainAxisAlignment:
                                        MainAxisAlignment.end,
                                        children: [
                                          Container(
                                            decoration: BoxDecoration(
                                                borderRadius:
                                                BorderRadius
                                                    .circular(15),
                                                color: Theme
                                                    .of(context)
                                                    .primaryColor),
                                            child: Padding(
                                              padding:
                                              const EdgeInsets.symmetric(vertical: 5,horizontal: 8),
                                              child: Text(
                                                // DateFormat.jm().format(DateTime.parse(discussionData[index].comments![item].commented_at.toString())),
                                                "${FormatedDate.getDate(date)} ${FormatedDate.getTime(time)}",
                                                style: const TextStyle(
                                                    fontWeight:
                                                    FontWeight.w400,
                                                    fontSize: 12,
                                                    color:
                                                    Colors.white),
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                              );
                            }, separatorBuilder: (BuildContext context, int index) {
                              return const SizedBox(height: 8,);
                          },
                          )
                              : Container(),
                        const SizedBox(
                          height: 10,
                        ),
                        Container(
                          decoration: BoxDecoration(
                              color: const Color(0xffE1E5E7),
                              borderRadius: BorderRadius.circular(10)
                          ),
                          child: Row(
                            children: [
                              Flexible(
                                flex: 6,
                                child: TextFormField(
                                  // controller: _commentController,
                                  decoration: InputDecoration(
                                    filled: true,
                                    fillColor: const Color(0xffE1E5E7),
                                    hintText: "Write a Comment",
                                    border: OutlineInputBorder(
                                      borderSide: BorderSide.none,
                                      borderRadius: BorderRadius.circular(10),
                                    ),
                                  ),
                                  readOnly: true,
                                  onTap: () {
                                    _showCommentDialog(context,discussionData[index].post_id.toString());
                                  },
                                ),
                              ),
                              IconButton(
                                onPressed: () {},
                                icon: Icon(Icons.send,
                                    color: Theme
                                        .of(context)
                                        .primaryColor),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                );
              }, separatorBuilder: (BuildContext context, int index) {
                return const SizedBox(height: 20,);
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
                      "No Discussion Available",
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


  Future<void> _showCommentDialog(BuildContext context,String post_id) async {
    await showDialog(
        context: context,
        builder: (BuildContext context) {
          return Dialog(
            backgroundColor: Colors.transparent,
            insetPadding: const EdgeInsets.symmetric(horizontal: 16),
            child: LayoutBuilder(
              builder: (BuildContext context, BoxConstraints constraints) {
                double maxDialogHeight = MediaQuery.of(context).size.height * 1 / 3.5;
                double availableHeight = constraints.maxHeight;
                double dialogHeight = maxDialogHeight < availableHeight ? maxDialogHeight : availableHeight;

                return Container(
                  height: dialogHeight,
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(20),
                    color: const Color(0xffDEEEF7),
                  ),
                  child: Column(
                    children: [
                      Container(
                        height: 60,
                        decoration: BoxDecoration(
                          borderRadius: const BorderRadius.only(
                            topLeft: Radius.circular(20),
                            topRight: Radius.circular(20),
                          ),
                          color: Theme.of(context).primaryColor,
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.end,
                          children: [
                            IconButton(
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
                      Expanded(
                        child: SingleChildScrollView(
                          child: Padding(
                            padding: const EdgeInsets.fromLTRB(10, 40, 10, 10),
                            child: Container(
                              decoration: BoxDecoration(
                                color: const Color(0xffE1E5E7),
                                borderRadius: BorderRadius.circular(10),
                              ),
                              padding: const EdgeInsets.all(2),
                              child: Row(
                                children: [
                                  Flexible(
                                    flex: 6,
                                    child: TextFormField(
                                      controller: _commentController,
                                      decoration: InputDecoration(
                                        filled: true,
                                        fillColor: const Color(0xffE1E5E7),
                                        hintText: "Write a Comment",
                                        border: OutlineInputBorder(
                                          borderSide: BorderSide.none,
                                          borderRadius: BorderRadius.circular(10),
                                        ),
                                      ),
                                      keyboardType: TextInputType.multiline,
                                      textInputAction: TextInputAction.newline,
                                      maxLines: null,
                                      onChanged: (value) {
                                        // Update the Dialog Container height dynamically
                                        // setState(() {});
                                      },
                                    ),
                                  ),
                                  IconButton(
                                    onPressed: () {
                                      context.read<StudentLmsSubjectProvider>().postDiscussionComment(widget.uniq_id, widget.subject_id, post_id,_commentController.text, fToast,context);
                                    },
                                    icon: Icon(
                                      Icons.send,
                                      color: Theme.of(context).primaryColor,
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                );
              },
            ),
          );
        },
    );
          /*Dialog(
            backgroundColor: Colors.transparent,
            insetPadding: const EdgeInsets.symmetric(horizontal: 16),
            child: Container(
              height: MediaQuery.of(context).size.height * 1 / 3.5,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(20),
                color: Color(0xffDEEEF7),
              ),
              // padding: EdgeInsets.all(10),
              child:  Column(
                children: [
                  Container(
                    height: 60,
                    decoration: BoxDecoration(
                      borderRadius: const BorderRadius.only(
                        topLeft: Radius.circular(20),
                        topRight: Radius.circular(20),
                      ),
                      color: Theme.of(context).primaryColor,
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.end,
                      children: [
                        IconButton(onPressed: (){
                          Navigator.of(context).pop(true);
                        }, icon: Icon(Icons.close,color: Colors.white,),),
                      ],
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.fromLTRB(10,40,10,10),
                    child: Container(
                      
                      decoration: BoxDecoration(
                          color: Color(0xffE1E5E7),
                          borderRadius: BorderRadius.circular(10)
                      ),
                      padding: EdgeInsets.all(2),
                      child: Row(
                        children: [
                          Flexible(
                            flex: 6,
                            child: TextFormField(
                              controller: _commentController,
                              decoration: InputDecoration(
                                filled: true,
                                fillColor: Color(0xffE1E5E7),
                                hintText: "Write a Comment",
                                border: OutlineInputBorder(
                                  borderSide: BorderSide.none,
                                  borderRadius: BorderRadius.circular(10),
                                ),
                              ),
                              keyboardType: TextInputType.multiline,
                              textInputAction: TextInputAction.newline,
                              maxLines: null,

                            ),
                          ),
                          IconButton(
                            onPressed: () {},
                            icon: Icon(Icons.send,
                                color: Theme
                                    .of(context)
                                    .primaryColor),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          );*/

  }
}
