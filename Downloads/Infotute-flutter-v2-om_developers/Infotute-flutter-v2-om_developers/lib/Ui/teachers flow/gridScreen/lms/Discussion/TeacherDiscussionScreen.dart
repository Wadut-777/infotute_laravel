import 'dart:developer';
import 'dart:io';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:image_to_pdf_converter/image_to_pdf_converter.dart';
import 'package:infotute_app/Ui/studentFlow/gridScreen/leaves/AttachmentView.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/models/Teacher/lms/discussion/TeacherDiscussionResponse.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:multiple_image_camera/camera_file.dart';
import 'package:multiple_image_camera/multiple_image_camera.dart';
import 'package:provider/provider.dart';

import '../../../../../constant/route/customRoute.dart';

class TeacherDiscussionScreen extends StatefulWidget {
  TeacherDiscussionScreen(
      {Key? key, required this.sectionId, required this.subjectId})
      : super(key: key);
  String sectionId;
  String subjectId;

  @override
  State<TeacherDiscussionScreen> createState() =>
      _TeacherDiscussionScreenState();
}

class _TeacherDiscussionScreenState extends State<TeacherDiscussionScreen> {
  late FToast fToast;
  int expandedIndex = -1;
  final TextEditingController _commentController = TextEditingController();
  final TextEditingController messageController = TextEditingController();
  File? file;
  String? fileName;
  String filePath = '';
  bool refreshValue = false;
  bool isLoadingCreate = false;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchDiscussionData();
    super.initState();
  }

  @override
  void didChangeDependencies() {
    log('TeacherDiscussionScreen didChangeDependencies');
    log("REFRESH $refreshValue");

    if (refreshValue == true) {
      context.read<TeacherLmsProvider>().getLmsDiscussion(
          widget.sectionId, widget.subjectId, fToast, context); // oK
      refreshValue = false;
    } else {}
    super.didChangeDependencies();
  }

  Future<TeacherDiscussionResponse?> fetchDiscussionData() async {
    TeacherDiscussionResponse? discussionResponse = await context
        .read<TeacherLmsProvider>()
        .getLmsDiscussion(widget.sectionId, widget.subjectId, fToast, context);
    return discussionResponse;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherLmsProvider>();
    return provider.discussionResponse != null &&
            provider.discussionResponse.toString().isNotEmpty
        ? provider.discussionResponse!.posts != null &&
                provider.discussionResponse!.posts!.isNotEmpty
            ? Stack(
                children: [
                  ListView.separated(
                    shrinkWrap: true,
                    padding: const EdgeInsets.symmetric(vertical: 10),
                    itemCount: provider.discussionResponse!.posts!.length,
                    itemBuilder: (context, index) {
                      final discussionData = provider.discussionResponse!.posts;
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
                                discussionData![index].postMessage.toString(),
                                style: const TextStyle(
                                    fontSize: 18,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.black),
                              ),
                              const SizedBox(
                                height: 15,
                              ),
                              Row(
                                mainAxisAlignment:
                                    MainAxisAlignment.spaceBetween,
                                children: [
                                  Container(
                                    width: 80,
                                    height: 30,
                                    decoration: BoxDecoration(
                                        color: const Color(0xffCDCDCD),
                                        borderRadius:
                                            BorderRadius.circular(15)),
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
                                                discussionData[index].likes !=
                                                    null
                                            ? discussionData[index]
                                                .likes
                                                .toString()
                                            : "0"),
                                      ],
                                    ),
                                  ),
                                  InkWell(
                                    onTap: () {
                                      setState(() {
                                        // comment = !comment;
                                        if (expandedIndex == index) {
                                          expandedIndex =
                                              -1; // Collapse the details if already expanded
                                        } else {
                                          expandedIndex =
                                              index; // Expand the details of the tapped container
                                        }
                                      });
                                    },
                                    child: Container(
                                      width: 80,
                                      height: 30,
                                      decoration: BoxDecoration(
                                          color: const Color(0xffCDCDCD),
                                          borderRadius:
                                              BorderRadius.circular(15)),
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
                                  InkWell(
                                    onTap: () {
                                      if (discussionData[index].file != null &&
                                          discussionData[index].file != "") {
                                        String extension = discussionData[index].file!
                                            .substring(discussionData[index].file!
                                            .lastIndexOf(
                                            "."));
                                        if (extension ==
                                            ".pdf") {
                                          Navigator.push(
                                              context,
                                              CustomRoute(
                                                  builder: (context) => AttachmentView(attachPath: discussionData[index].file!, attachType: "pdf",downloadable: "no",)));
                                        }else {
                                          Navigator.push(
                                              context,
                                              CustomRoute(
                                                  builder: (context) =>
                                                      AttachmentFileScreen(
                                                          url: discussionData[
                                                          index]
                                                              .file!,
                                                          isShow: true)));
                                        }
                                      }
                                    },
                                    child: Container(
                                      width: 80,
                                      height: 30,
                                      decoration: BoxDecoration(
                                          color: const Color(0xffCDCDCD),
                                          borderRadius:
                                              BorderRadius.circular(15)),
                                      child: Row(
                                        mainAxisAlignment:
                                            MainAxisAlignment.spaceEvenly,
                                        children: [
                                          const Icon(
                                            Icons.attach_file_outlined,
                                            color: Colors.black,
                                            size: 20,
                                          ),
                                          Text(discussionData[index].file !=
                                                      null &&
                                                  discussionData[index].file !=
                                                      ""
                                              ? "1"
                                              : "0"),
                                        ],
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(
                                height: 20,
                              ),
                              if (expandedIndex == index)
                                discussionData[index].comments != null &&
                                        discussionData[index]
                                            .comments!
                                            .isNotEmpty
                                    ? ListView.separated(
                                        shrinkWrap: true,
                                        physics:
                                            const NeverScrollableScrollPhysics(),
                                        itemCount: discussionData[index]
                                            .comments!
                                            .length,
                                        itemBuilder: (context, item) {
                                          String date = discussionData[index]
                                              .comments![item]
                                              .commentedAt
                                              .toString()
                                              .split("T")
                                              .first
                                              .toString();
                                          String time = discussionData[index]
                                              .comments![item]
                                              .commentedAt
                                              .toString()
                                              .split("T")
                                              .last
                                              .toString();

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
                                                                    .circular(
                                                                        25),
                                                            image: DecorationImage(
                                                                image: AssetImage(
                                                                    ImageConstant
                                                                        .student),
                                                                fit: BoxFit
                                                                    .cover)),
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
                                                              discussionData[
                                                                      index]
                                                                  .comments![
                                                                      item]
                                                                  .commentedBy!
                                                                  .name
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w500,
                                                                  fontSize: 16,
                                                                  color: Colors
                                                                      .black),
                                                            ),
                                                            const SizedBox(
                                                              height: 8,
                                                            ),
                                                            Text(
                                                              discussionData[
                                                                      index]
                                                                  .comments![
                                                                      item]
                                                                  .comment
                                                                  .toString(),
                                                              style: const TextStyle(
                                                                  fontSize: 16,
                                                                  fontWeight:
                                                                      FontWeight
                                                                          .w400,
                                                                  color: Colors
                                                                      .black),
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
                                                                    .circular(
                                                                        15),
                                                            color: Theme.of(
                                                                    context)
                                                                .primaryColor),
                                                        child: Padding(
                                                          padding:
                                                              const EdgeInsets
                                                                  .symmetric(
                                                                  vertical: 5,
                                                                  horizontal:
                                                                      8),
                                                          child: Text(
                                                            // DateFormat.jm().format(DateTime.parse(discussionData[index].comments![item].commented_at.toString())),
                                                            "${FormatedDate.getDate(date)} ${FormatedDate.getTime(time)}",
                                                            style: const TextStyle(
                                                                fontWeight:
                                                                    FontWeight
                                                                        .w400,
                                                                fontSize: 12,
                                                                color: Colors
                                                                    .white),
                                                          ),
                                                        ),
                                                      ),
                                                    ],
                                                  ),
                                                ],
                                              ),
                                            ),
                                          );
                                        },
                                        separatorBuilder:
                                            (BuildContext context, int index) {
                                          return const SizedBox(
                                            height: 8,
                                          );
                                        },
                                      )
                                    : Container(),
                              const SizedBox(
                                height: 10,
                              ),
                              Container(
                                decoration: BoxDecoration(
                                    color: const Color(0xffE1E5E7),
                                    borderRadius: BorderRadius.circular(10)),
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
                                            borderRadius:
                                                BorderRadius.circular(10),
                                          ),
                                        ),
                                        readOnly: true,
                                        onTap: () {
                                          _showCommentDialog(
                                              context,
                                              discussionData[index]
                                                  .postId
                                                  .toString());
                                        },
                                      ),
                                    ),
                                    IconButton(
                                      onPressed: () {},
                                      icon: Icon(Icons.send,
                                          color:
                                              Theme.of(context).primaryColor),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                    separatorBuilder: (BuildContext context, int index) {
                      return const SizedBox(
                        height: 20,
                      );
                    },
                  ),
                  Positioned(
                    bottom: 0,
                    right: 0,
                    child: InkWell(
                      onTap: () {
                        createPost(context);
                      },
                      child: Container(
                          height: 50,
                          width: 50,
                          decoration: BoxDecoration(
                            color: Theme.of(context).primaryColor,
                            borderRadius: BorderRadius.circular(25),
                          ),
                          child: Image.asset(ImageConstant.add_icon)),
                    ),
                  ),
                ],
              )
            : Stack(
                children: [
                  SizedBox(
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
                  ),
                  Positioned(
                    bottom: 0,
                    right: 0,
                    child: InkWell(
                      onTap: () {
                        createPost(context);
                      },
                      child: Container(
                          height: 50,
                          width: 50,
                          decoration: BoxDecoration(
                            color: Theme.of(context).primaryColor,
                            borderRadius: BorderRadius.circular(25),
                          ),
                          child: Image.asset(ImageConstant
                              .add_icon) /*Icon(
                    Icons.add,
                    color: Colors.white,
                  ),*/
                          ),
                    ),
                  ),
                ],
              )
        : const Center(
            child: CustomLoader(),
          );
  }

  Future<void> createPost(BuildContext context) async {
    await showDialog(
        context: context,
        builder: (BuildContext context) {
          return Dialog(
            backgroundColor: Colors.transparent,
            insetPadding: const EdgeInsets.symmetric(horizontal: 16),
            child: GestureDetector(
              onTap: () {
                Focus.of(context).unfocus();
              },
              child: Container(
                // height: MediaQuery.of(context).size.height * 1 / 1.2,
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(20),
                  color: Colors.white,
                ),
                child: SingleChildScrollView(
                  child: Column(
                    // mainAxisSize: MainAxisSize.max,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Padding(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 20, vertical: 20),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const Text(
                              "Post Message",
                            ),
                            TextFormField(
                              controller: messageController,
                              decoration: InputDecoration(
                                enabledBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide:
                                      BorderSide(color: Colors.transparent),
                                ),
                                focusedBorder: const OutlineInputBorder(
                                  borderRadius:
                                      BorderRadius.all(Radius.circular(10)),
                                  borderSide:
                                      BorderSide(color: Colors.transparent),
                                ),
                                fillColor: ColorConstant.textbg,
                                filled: true,
                              ),
                              onChanged: (value) {
                                // context.read<TeacherComplainProvider>().changeTitle(value);
                              },
                            ),
                            const SizedBox(
                              height: 15,
                            ),
                            ElevatedButton(
                              onPressed: () {
                                _pickImageDialog(context);
                              },
                              style: ElevatedButton.styleFrom(
                                minimumSize: const Size(double.infinity, 50),
                                backgroundColor: const Color(0xff0086C8),
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(10),
                                ),
                              ),
                              child: const Text(
                                "CHOOSE ATTACHMENT FILE",
                                style: TextStyle(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w500,
                                    color: Colors.white),
                              ),
                            ),
                            const SizedBox(
                              height: 10,
                            ),
                            fileName.toString().isNotEmpty && fileName != null
                                ? Text(fileName.toString())
                                : Container(),
                            Padding(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 20, vertical: 30),
                              child: InkWell(
                                onTap: () {
                                  isLoadingCreate = true;
                                  if (messageController.text != null &&
                                      messageController.text.isNotEmpty) {
                                    context
                                        .read<TeacherLmsProvider>()
                                        .createPost(
                                            messageController.text.trim(),
                                            widget.sectionId,
                                            widget.subjectId,
                                            file,
                                            fToast,
                                            context)
                                        .then(
                                            (value) => isLoadingCreate = false);
                                    refreshValue = true;
                                    setState(() {});
                                  } else {
                                    ToastUtils.showToast(
                                        "Enter Message", fToast);
                                  }
                                },
                                child: Container(
                                  height: 50,
                                  decoration: BoxDecoration(
                                    borderRadius: BorderRadius.circular(25),
                                    color: ColorConstant.btnColor,
                                  ),
                                  child: Center(
                                      child: isLoadingCreate
                                          ? const CircularProgressIndicator(
                                              color: Colors.white)
                                          : const Text(
                                              "Add Post",
                                              style: TextStyle(
                                                  fontSize: 18,
                                                  fontWeight: FontWeight.w500,
                                                  color: Colors.black),
                                            )),
                                ),
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),
          );
        });
  }

  selectFile() async {
    final result = await FilePicker.platform.pickFiles();
    if (result != null) {
      setState(() {
        filePath = result.files.single.path!;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
    }
  }

  Future<void> _pickImageDialog(BuildContext context) async {
    List<MediaModel> images = [];
    List<File> files = [];
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: Text("Choose Image Source"),
          content: SingleChildScrollView(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceEvenly,
              children: <Widget>[
                GestureDetector(
                  child: const Column(
                    children: [
                      Icon(
                        Icons.file_copy_outlined,
                        size: 30,
                      ),
                      Text("Gallery"),
                    ],
                  ),
                  onTap: () async {
                    await _pickImage(ImageSource.gallery);
                    Navigator.of(context).pop();
                  },
                ),
                SizedBox(height: 10),
                GestureDetector(
                  child: Column(
                    children: [
                      Icon(
                        Icons.camera_alt_outlined,
                        size: 30,
                      ),
                      Text("Camera"),
                    ],
                  ),
                  onTap: () async {
                    await _pickImage(ImageSource.camera);
                    Navigator.of(context).pop();
                  },
                ),
                SizedBox(height: 10),
                GestureDetector(
                  child: Column(
                    children: [
                      Icon(
                        Icons.image,
                        size: 30,
                      ),
                      Text("Multi image"),
                    ],
                  ),
                  onTap: () async {
                    MultipleImageCamera.capture(
                      context: context,
                    ).then((value) async {
                      setState(() {
                        images = value;
                        for (MediaModel mediaModel in images) {
                          // File file = File(mediaModel.file);
                          files.add(mediaModel.file);
                        }
                      });
                      final result2 =
                          await ImageToPdf.imageList(listOfFiles: files);
                      print(result2.toString());
                      setState(() {
                        filePath = result2.path;
                        file = File(filePath);
                        fileName = file!.path.split('/').last;
                      });
                      Navigator.pop(context);
                    });
                  },
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Future<void> _pickImage(ImageSource source) async {
    // final ImagePicker _picker = ImagePicker();
    final result = await FilePicker.platform.pickFiles(allowMultiple: false);
    // final XFile? image = await _picker.pickImage(source: source);
    if (result != null) {
      setState(() {
        filePath = result.paths[0]!;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
      imageLoad = true;
      setState(() {});
    }
  }

  Future<void> _showCommentDialog(BuildContext context, String postId) async {
    await showDialog(
      context: context,
      builder: (BuildContext context) {
        return Dialog(
          backgroundColor: Colors.transparent,
          insetPadding: const EdgeInsets.symmetric(horizontal: 16),
          child: LayoutBuilder(
            builder: (BuildContext context, BoxConstraints constraints) {
              double maxDialogHeight =
                  MediaQuery.of(context).size.height * 1 / 3.5;
              double availableHeight = constraints.maxHeight;
              double dialogHeight = maxDialogHeight < availableHeight
                  ? maxDialogHeight
                  : availableHeight;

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
                                    context
                                        .read<TeacherLmsProvider>()
                                        .postComment(
                                            widget.sectionId,
                                            widget.subjectId,
                                            postId,
                                            _commentController.text,
                                            fToast,
                                            context);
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
  }
}
