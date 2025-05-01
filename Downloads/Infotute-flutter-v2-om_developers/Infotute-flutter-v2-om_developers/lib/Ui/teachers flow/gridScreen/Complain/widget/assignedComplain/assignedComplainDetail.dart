import 'dart:io';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:provider/provider.dart';
import '../../../../../../constant/color/colorConstant.dart';
import '../../../../../../models/Teacher/Complain/MyComplainResponse.dart';
import '../../../../../../provider/teacher/complain/TeacherComplainProvider.dart';

class AssignedComplainDetail extends StatefulWidget {
  AssignedComplainDetail({Key? key, required this.complainData})
      : super(key: key);
  Map<String, dynamic> complainData;

  @override
  State<AssignedComplainDetail> createState() => _AssignedComplainDetailState();
}

class _AssignedComplainDetailState extends State<AssignedComplainDetail> {
  late FToast fToast;
  Map<String, dynamic> actionRes = {};
  bool takeAction = false;
  TextEditingController feedBackController = TextEditingController();
  TextEditingController actionController = TextEditingController();
  String? selectedType;
  List<String> dropDownType = ["Sent For Review"];
  bool load = false;
  getComplain() {
    context
        .read<TeacherComplainProvider>()
        .getComplainActions(context, widget.complainData["id"], fToast)
        .then((value) {
      actionRes = value!;
      setState(() {});
    });
  }

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    getComplain();
    super.initState();
  }

  @override
  Widget build(BuildContext context) {
    Assign? assign = widget.complainData['assign'];
    RaisedBy raised = widget.complainData['raised_by'];

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: GestureDetector(
        onTap: () {
          Focus.of(context).unfocus();
        },
        child: Container(
          height: MediaQuery.of(context).size.height * 1 / 1.2,
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: Colors.white,
          ),
          child: Column(
            children: [
              Container(
                height: 50,
                decoration: BoxDecoration(
                    color: Theme.of(context).primaryColor,
                    borderRadius: const BorderRadius.only(
                        topRight: Radius.circular(20),
                        topLeft: Radius.circular(20))),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const SizedBox(
                      width: 20,
                    ),
                    const Center(
                      child: Text(
                        "Complain Details",
                        style: TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 22,
                          color: Colors.white,
                        ),
                      ),
                    ),
                    const Spacer(),
                    IconButton(
                        onPressed: () {
                          Navigator.of(context).pop(true);
                        },
                        icon: const Icon(
                          Icons.close,
                          color: Colors.white,
                        )),
                  ],
                ),
              ),
              Expanded(
                child: SingleChildScrollView(
                  child: Padding(
                    padding: const EdgeInsets.all(10),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          children: [
                            const Text(
                              "Unique Id : ",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                            Text(
                              widget.complainData['complain_unique_id'],
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                            ),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Row(
                          children: [
                            const Text(
                              "Title : ",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                            Text(
                              widget.complainData['title'],
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                            ),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              "Complain Category : ",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                            Expanded(
                                child: Text(
                              widget.complainData['complain_category'],
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                              softWrap: true,
                            )),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              "Assigned To : ",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                            Expanded(
                                child: Text(
                              "${assign!.name.toString()} On",
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w400,
                                color: Colors.black,
                              ),
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                              softWrap: true,
                            )),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              "Raised By : ",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                            Expanded(
                                child: Text(
                              "${raised.name.toString()} On ${widget.complainData['issue_date']}",
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                              softWrap: true,
                            )),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              "Description : ",
                              style: TextStyle(
                                  fontWeight: FontWeight.w500,
                                  fontSize: 18,
                                  color: Colors.black),
                            ),
                            Expanded(
                                child: Text(
                              widget.complainData['description'],
                              style: const TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w400,
                                  color: Colors.black),
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                              softWrap: true,
                            )),
                          ],
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        const Text(
                          "Action : ",
                          style: TextStyle(
                              fontWeight: FontWeight.w500,
                              fontSize: 18,
                              color: Colors.black),
                        ),
                        if (actionRes.isNotEmpty)
                          ListView.builder(
                              padding:
                                  const EdgeInsets.only(bottom: 15, top: 2),
                              shrinkWrap: true,
                              itemCount: actionRes["action_list"].length,
                              itemBuilder: (context, index) {
                                Map<String, dynamic> item =
                                    actionRes["action_list"][index];
                                return Card(
                                  child: Row(
                                    children: [
                                      SizedBox(
                                        width: 40,
                                      ),
                                      Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Text(item["created_at"]),
                                          Text(item["description"],softWrap: true,),
                                          Text(item["file"],softWrap: true,)
                                        ],
                                      ),
                                    ],
                                  ),
                                );
                              }),
                        CheckboxListTile(
                          title: Text("Take Action"),
                          value: takeAction,
                          onChanged: (bool? value) {
                            setState(() {
                             takeAction = value!;
                            });
                          },
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        if(takeAction)
                          TextFormField(
                            controller: actionController,
                            decoration: InputDecoration(
                              hintText: "Action",
                              labelText: "Action",
                              hintStyle: const TextStyle(fontSize: 18),
                              border: OutlineInputBorder(
                                borderSide: const BorderSide(color: Colors.black,width: 2,style: BorderStyle.solid),
                                borderRadius: BorderRadius.circular(10),
                              ),
                            ),
                          ),
                        if(!takeAction) ... [
                          TextFormField(
                            controller: feedBackController,
                            decoration: InputDecoration(
                              hintText: "Feedback",
                              labelText: "Feedback",
                              hintStyle: const TextStyle(fontSize: 18),
                              border: OutlineInputBorder(
                                borderSide: const BorderSide(color: Colors.black,width: 2,style: BorderStyle.solid),
                                borderRadius: BorderRadius.circular(10),
                              ),
                            ),
                          ),
                          const SizedBox(
                            height: 10,
                          ),
                          Container(
                            width: MediaQuery.sizeOf(context).width,
                            decoration: ShapeDecoration(
                                shape: OutlineInputBorder(
                                  borderSide: const BorderSide(color: Colors.black,width: 1),
                                  borderRadius: BorderRadius.circular(10),
                                ),
                            ),
                            child: Padding(
                              padding: const EdgeInsets.symmetric(horizontal: 8.0),
                              child: DropdownButton<String>(
                                value: selectedType,
                                hint: const Text('Complain Status'),
                                elevation: 0,
                                isExpanded: true,
                                underline: Container(),
                                items: dropDownType.map((String type) {
                                  return DropdownMenuItem<String>(
                                    value: type,
                                    child: Text(type),
                                  );
                                }).toList() ??
                                    [],
                                onChanged: (String? value) {
                                  setState(() {
                                    selectedType = value;
                                  });
                                },
                              ),
                            ),
                          ),
                        ],
                        const SizedBox(
                          height: 10,
                        ),
                        ElevatedButton(
                          onPressed: () {
                            // selectFile();
                            _pickImageDialog(context);
                          },
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Theme.of(context).primaryColor,
                            minimumSize: const Size(double.infinity, 50),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10),
                            ),
                          ),
                          child: const Text(
                            "CHOOSE ATTACHMENT",
                            style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w500,
                                color: Colors.white),
                          ),
                        ),
                        const SizedBox(
                          height: 10,
                        ),
                        Padding(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 20, vertical: 30),
                          child: InkWell(
                            onTap: () {
                              if(!takeAction){
                                String complainStatus = "";
                                if(feedBackController.text.isEmpty){
                                  ToastUtils.showToast("Please Enter feedback", fToast);
                                  return;
                                }
                                if(selectedType == null){
                                  ToastUtils.showToast("Choose Complain Status", fToast);
                                  return;
                                }
                                setState(() {
                                  load = true;
                                });

                                if(selectedType == "Sent For Review"){
                                  complainStatus = "3";
                                }
                                context
                                    .read<TeacherComplainProvider>()
                                    .changeComplainStatus(context, "assign_user",widget.complainData["id"],complainStatus, feedBackController.text.toString(), file, fToast)
                                    .then((value) {
                                  setState(() {
                                    load = false;
                                    ToastUtils.showToast(value!, fToast);
                                  });
                                });

                              }else{
                                if(actionController.text.isEmpty){
                                  ToastUtils.showToast("Please Enter Action", fToast);
                                  return;
                                }
                                setState(() {
                                  load = true;
                                });

                                context
                                    .read<TeacherComplainProvider>()
                                    .postComplainAction(context, widget.complainData["id"], actionController.text.toString(), file, fToast)
                                    .then((value) {
                                  setState(() {
                                    load = false;
                                    ToastUtils.showToast(value!, fToast);
                                  });
                                });
                              }
                            },
                            child: Container(
                              height: 50,
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(25),
                                color: ColorConstant.btnColor,
                              ),
                              child: Center(
                                  child: load ? const CircularProgressIndicator(color: Colors.white,) : const Text(
                                    "SUBMIT",
                                    style: TextStyle(
                                        fontSize: 18,
                                        fontWeight: FontWeight.w500,
                                        color: Colors.black),
                                  )
                              ),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  File? file;
  String? fileName;
  String filePath = '';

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
                  child: Column(
                    children: [
                      Icon(
                        Icons.photo,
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
              ],
            ),
          ),
        );
      },
    );
  }

  Future<void> _pickImage(ImageSource source) async {
    final ImagePicker _picker = ImagePicker();
    final XFile? image = await _picker.pickImage(source: source);
    if (image != null) {
      setState(() {
        filePath = image.path;
        file = File(filePath);
        fileName = file!.path.split('/').last;
      });
      imageLoad = true;
      setState(() {});
    }
  }
}
