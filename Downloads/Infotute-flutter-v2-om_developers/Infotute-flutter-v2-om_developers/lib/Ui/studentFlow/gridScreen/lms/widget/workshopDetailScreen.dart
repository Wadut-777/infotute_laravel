import 'dart:convert';
import 'dart:io';

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:image_picker/image_picker.dart';
import 'package:infotute_app/Ui/notification/notificationScreen.dart';
import 'package:infotute_app/Ui/studentFlow/inbox/widget/attachFile.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/formate_date.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/loader/customLoader.dart';
import 'package:infotute_app/constant/route/customRoute.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/constant/toast.dart';
import 'package:infotute_app/provider/Student/studentLmsSubjectProvider.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shimmer_animation/shimmer_animation.dart';
import 'package:badges/badges.dart' as badge;
import '../../../../../constant/service_constant.dart';
import '../../../../../models/ParentResponse.dart';

class WorkshopDetailScreen extends StatefulWidget {
   WorkshopDetailScreen({Key? key,required this.subject,required this.uniq_id,required this.subject_id,required this.id}) : super(key: key);
  String subject;
  String uniq_id;
  String subject_id;
  String id;

  @override
  State<WorkshopDetailScreen> createState() => _WorkshopDetailScreenState();
}

class _WorkshopDetailScreenState extends State<WorkshopDetailScreen> {
  late FToast fToast;
  DateTime currentDate = DateTime.now();
   File? file;
  String? fileName;
  String filePath = '';
  TextEditingController textController = TextEditingController();
  ParentResponse? parentResponse;

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchWorkShopDetail();
    fetchParentInfo().then((response) {
      if (response != null && response.toString().isNotEmpty) {
        setState(() {
          parentResponse = response;
          // _updateGridScreen();
        });
      }
    });
    super.initState();
  }

  void fetchWorkShopDetail() async{
    await context.read<StudentLmsSubjectProvider>().getWorkshopDetail(widget.uniq_id, widget.subject_id, widget.id, fToast,context);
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
  Future<ParentResponse?> fetchParentInfo() async {
    SharedPreferences sharedPreferences = await SharedPreferences.getInstance();
    ParentResponse? response = ParentResponse.fromJson(
        jsonDecode(sharedPreferences.getString(ServiceConstant.parentInfo)!));
    return response;
  }
  @override
  Widget build(BuildContext context) {
    final statusBarHeight = MediaQuery.of(context).padding.top;
    final provider = context.watch<StudentLmsSubjectProvider>();


    return Container(
      decoration: BoxDecoration(
          image: DecorationImage(image: AssetImage(ImageConstant.newBackGroundImage),fit: BoxFit.cover)
      ),
      child: Scaffold(
        backgroundColor: Colors.transparent,
        resizeToAvoidBottomInset: true,
        body: Padding(
          padding:  EdgeInsets.symmetric(horizontal: 10,vertical: statusBarHeight),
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
                    icon: parentResponse != null &&
                        parentResponse!.parents!.pushNotificationCount != null &&
                        parentResponse!.parents!.pushNotificationCount != "0"
                        ? badge.Badge(
                      // Use the value of push_notification_count from the parentResponse to set the badge count
                      badgeContent: Text(
                        parentResponse!.parents!.pushNotificationCount
                            .toString() ??
                            '',
                        style: const TextStyle(
                            color: Colors.white,
                            fontSize: 10,
                            fontWeight: FontWeight.w500),
                      ),
                      badgeStyle: badge.BadgeStyle(
                        shape: badge.BadgeShape.circle,
                        badgeColor: Colors.red,
                        borderRadius: BorderRadius.circular(4),
                        elevation: 0,
                      ),
                      position: badge.BadgePosition.topEnd(top: -8, end: -8),
                      child: const Icon(
                        Icons.notifications_none_outlined,
                        color: Colors.white,
                        size: 30,
                      ),
                    )
                        : const Icon(
                      Icons.notifications_none_outlined,
                      color: Colors.white,
                      size: 30,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 8,),
              Padding(
                padding: const EdgeInsets.only(left: 15),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text("Attempt Workshop",style: TextStyle(fontSize: 22,fontWeight: FontWeight.w500,color: Colors.white),),
                    const SizedBox(height: 10,),
                    Row(
                      children: [
                        const Text("Subject:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.white),),
                        const SizedBox(width: 6,),
                        Text(widget.subject,style: const TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.white),)
                      ],
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 25,),
             provider.workshopDetailResponse != null && provider.workshopDetailResponse.toString().isNotEmpty ?
             Expanded(
               child: SingleChildScrollView(
                 child: Padding(
                   padding: const EdgeInsets.only(top: 20),
                   child: Column(
                     crossAxisAlignment: CrossAxisAlignment.center,
                     children: [
                       Text(provider.workshopDetailResponse!.detail!.title.toString(),style: const TextStyle(fontWeight: FontWeight.w700,fontSize: 20,color: Colors.black),),
                       const SizedBox(height: 15,),
                       const Padding(
                         padding: EdgeInsets.symmetric(horizontal: 8.0),
                         child: MySeparator(color: Colors.grey,),
                       ),
                       const SizedBox(height: 10,),
                       Stack(
                         children:[
                           Card(
                             elevation: 3,
                             shadowColor: Colors.black,
                             shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15),),
                             child: Padding(
                               padding: const EdgeInsets.symmetric(horizontal: 10,vertical: 20),
                               child: Column(
                                 crossAxisAlignment: CrossAxisAlignment.start,
                                 children: [
                                   const Center(child: Text("Description",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),)),
                                   const SizedBox(height: 8,),
                                   Text(provider.workshopDetailResponse!.detail!.description.toString(),textAlign: TextAlign.left,),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Created By:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.teacher!.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Max Score:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.max_score!.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Start Date:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(FormatedDate.getOnlyDate(provider.workshopDetailResponse!.detail!.start_date.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("End Date:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(FormatedDate.getOnlyDate(provider.workshopDetailResponse!.detail!.end_date.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Start Time:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(FormatedDate.getTime(provider.workshopDetailResponse!.detail!.start_time.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("End Time:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(FormatedDate.getTime(provider.workshopDetailResponse!.detail!.end_time.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("ReAttempt Limit:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.max_reattempt.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Submit After Due:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.enable_submit_after_end.toString() == '0' ? "No" : "Yes",style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Assesment Name:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.assessment_name.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Grade Scale Type:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.grade_scale!.type.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Grade Scale Name:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.grade_scale!.name.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ),
                                   const SizedBox(height: 10,),
                                   provider.workshopDetailResponse!.detail!.submit_detail!.file_size !=
                                       null &&
                                       provider.workshopDetailResponse!.detail!
                                           .submit_detail!.file_size
                                           .toString()
                                           .isNotEmpty
                                       ? Row(
                                     mainAxisAlignment:
                                     MainAxisAlignment
                                         .spaceBetween,
                                     children: [
                                       const Text(
                                         "File Type:",
                                         style: TextStyle(
                                             fontWeight:
                                             FontWeight.w500,
                                             fontSize: 18,
                                             color: Colors.black),
                                       ),
                                       Flexible(
                                         flex: 3,
                                         child: Text(
                                           provider.workshopDetailResponse!.detail!.submit_detail!
                                               .file_type
                                               .toString().replaceAll(RegExp(r'[\[\]""]'), ''),
                                           style: const TextStyle(
                                               fontSize: 16,
                                               fontWeight:
                                               FontWeight.w400,
                                               color: Colors.black),
                                         ),
                                       ),
                                       const Text(
                                         "File Size:",
                                         style: TextStyle(
                                             fontWeight:
                                             FontWeight.w500,
                                             fontSize: 18,
                                             color: Colors.black),
                                       ),
                                       Text(
                                         provider.workshopDetailResponse!.detail!.submit_detail!
                                             .file_size
                                             .toString(),
                                         style: const TextStyle(
                                             fontSize: 16,
                                             fontWeight:
                                             FontWeight.w400,
                                             color: Colors.black),
                                       ),
                                     ],
                                   )
                                       : Container(),
                                   const SizedBox(height: 10,),
                                   provider.workshopDetailResponse!.detail!.submit_detail!.word_limit !=
                                       null &&
                                       provider.workshopDetailResponse!.detail!
                                           .submit_detail!.word_limit
                                           .toString()
                                           .isNotEmpty ?
                                   Row(
                                     mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                     children: [
                                       const Text("Word Limit:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                       Text(provider.workshopDetailResponse!.detail!.submit_detail!.word_limit.toString().toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                     ],
                                   ) :Container(),
                                   const SizedBox(height: 10,),
                                   provider.workshopDetailResponse!.detail!.submit_detail!
                                       .max_attachment !=
                                       null &&
                                       provider.workshopDetailResponse!.detail!.submit_detail!
                                           .max_attachment
                                           .toString()
                                           .isNotEmpty
                                       ? Row(
                                     mainAxisAlignment:
                                     MainAxisAlignment
                                         .spaceBetween,
                                     children: [
                                       const Text(
                                         "MaxAttachment:",
                                         style: TextStyle(
                                             fontWeight:
                                             FontWeight.w500,
                                             fontSize: 18,
                                             color: Colors.black),
                                       ),
                                       Text(
                                         provider.workshopDetailResponse!.detail!.submit_detail!
                                             .max_attachment
                                             .toString(),
                                         style: const TextStyle(
                                             fontSize: 16,
                                             fontWeight:
                                             FontWeight.w400,
                                             color: Colors.black),
                                       ),
                                     ],
                                   )
                                       : Container(),
                                   const SizedBox(
                                     height: 10,
                                   ),
                                   provider.workshopDetailResponse!.detail!.attachment != null &&
                                       provider.workshopDetailResponse!.detail!
                                           .attachment!.isNotEmpty
                                       ? ListView.separated(
                                     shrinkWrap: true,
                                     physics: const NeverScrollableScrollPhysics(),
                                     itemCount: provider.workshopDetailResponse!.detail!
                                         .attachment!.length,
                                     itemBuilder: (context, item) {
                                       return ElevatedButton(
                                         onPressed: () {
                                           Navigator.push(context, CustomRoute(builder: (context)=>AttachmentFileScreen(url: provider.workshopDetailResponse!.detail!.attachment![item].url.toString(), isShow: true)));
                                         },
                                         style: ElevatedButton.styleFrom(
                                           backgroundColor: const Color(0xffA4D3E2),
                                           minimumSize: const Size(double.infinity, 50),
                                         ),
                                         child: const Text(
                                           "ATTACHMENT",
                                           style: TextStyle(
                                               fontWeight:
                                               FontWeight.w500,
                                               fontSize: 18,
                                               color:
                                               Colors.black),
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
                                   )
                                       : Container(),
                                 ],
                               ),
                             ),
                           ),
                           Positioned(
                             top: 3,
                             left: 3,
                             child: //provider.workshopDetailResponse!.detail!.mark != null && provider.workshopDetailResponse!.detail!.mark!.isNotEmpty ?
                             Shimmer(
                               color: Colors.white,
                               child: Container(
                                 padding:
                                 const EdgeInsets.symmetric(
                                     horizontal: 25,
                                     vertical: 8),
                                 decoration: BoxDecoration(
                                   borderRadius:
                                   const BorderRadius.only(
                                     topLeft:
                                     Radius.circular(15),
                                     bottomRight:
                                     Radius.circular(15),
                                   ),
                                   color: Theme.of(context).primaryColor,
                                 ),
                                 child: Text(provider.workshopDetailResponse!.detail!.mark.toString().isNotEmpty ?
                                 "${provider.workshopDetailResponse!.detail!.mark.toString()} Marks" :"N/A Marks",
                                   style: const TextStyle(
                                       fontWeight:
                                       FontWeight.w400,
                                       fontSize: 14,
                                       color: Colors.white
                                   ),
                                 ),
                               ),
                             ),
                             //: Container(),
                           ),
                         ],
                       ),
                       const SizedBox(height: 10,),
                       const Padding(
                         padding: EdgeInsets.symmetric(horizontal: 8.0),
                         child: MySeparator(color: Colors.grey,),
                       ),
                       const SizedBox(height: 15,),
                       const Text("Attempt",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 20,color: Colors.black),),
                       const SizedBox(height: 15,),
                       Padding(
                         padding: const EdgeInsets.symmetric(horizontal: 15),
                         child: Card(
                           shadowColor: Colors.black,
                           shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
                           elevation: 3,
                           child:  Padding(
                             padding: const EdgeInsets.symmetric(vertical: 30,horizontal: 10),
                             child: DateTime.parse(provider.workshopDetailResponse!.detail!.end_date.toString()).isAfter(currentDate) ||
                                 DateTime.parse(provider.workshopDetailResponse!.detail!.end_date.toString())
                                     .isAtSameMomentAs(currentDate)
                                 ? Column(
                               crossAxisAlignment:
                               CrossAxisAlignment.center,
                               children: [
                                 provider.workshopDetailResponse!.detail!.submit_type == 'online' ?
                                 TextFormField(
                                   controller : textController,
                                   decoration: InputDecoration(
                                     fillColor: ColorConstant.textbg,
                                     filled: true,
                                     hintText: "Write Answer here",
                                     enabledBorder: const OutlineInputBorder(
                                       borderRadius: BorderRadius.all(Radius.circular(10)),
                                       borderSide: BorderSide(color: Colors.white),
                                     ),
                                     focusedBorder: const OutlineInputBorder(
                                       borderRadius: BorderRadius.all(Radius.circular(10)),
                                       borderSide: BorderSide(color: Colors.white),
                                     ),
                                   ),maxLength: int.parse(provider.workshopDetailResponse!.detail!.submit_detail!.word_limit.toString()),
                                   onChanged: (value) {

                                   },
                                 ): ElevatedButton(
                                   onPressed: () {
                                     _pickImageDialog(context);
                                   },
                                   style:
                                   ElevatedButton.styleFrom(
                                       backgroundColor:
                                       Theme.of(context)
                                           .primaryColor
                                           .withOpacity(0.3),
                                       minimumSize: const Size(double.infinity, 40)
                                   ),
                                   child: const Text(
                                     "CHOOSE ATTACHMENT FILE",
                                     style: TextStyle(
                                         fontSize: 16,
                                         fontWeight:
                                         FontWeight.w500,
                                         color: Colors.white),
                                   ),
                                 ),
                                 Text(fileName != null && fileName!.isNotEmpty ? fileName.toString(): ""),
                                 const SizedBox(
                                   height: 30,
                                 ),
                                 ElevatedButton(
                                   onPressed: provider.workshopDetailResponse!.detail!.submit_type == 'online'? (){
                                     print("online");
                                     if(textController.text != null  && textController.text.isNotEmpty ){
                                       context.read<StudentLmsSubjectProvider>().workshopAttempt(widget.uniq_id, provider.workshopDetailResponse!.detail!.id, file,textController.text.toString(), fToast, context);
                                     }else{
                                       ToastUtils.showToast("Write Answer", fToast);
                                     }

                                   } : () {
                                     if(file!.path.toString() != null  && file!.path.isNotEmpty ){
                                       context.read<StudentLmsSubjectProvider>().workshopAttempt(widget.uniq_id, provider.workshopDetailResponse!.detail!.id, file,'', fToast, context);
                                     }else{
                                       ToastUtils.showToast("Select File", fToast);
                                     }

                                   },
                                   style: ElevatedButton.styleFrom(
                                       backgroundColor: ColorConstant.btnColor,
                                       shape: RoundedRectangleBorder(
                                         borderRadius: BorderRadius.circular(25),
                                       ),
                                       minimumSize: const Size(100, 50)
                                   ),
                                   child: const Text(
                                     "Submit Assignment",
                                     style: TextStyle(
                                         fontWeight:
                                         FontWeight.w500,
                                         fontSize: 18,
                                         color: Colors.black),
                                   ),
                                 ),

                               ],
                             )
                                 : const Center(child: Text("Due Date Is Over!!",style: TextStyle(fontWeight: FontWeight.w700,fontSize: 22,color: Colors.black),),),
                           ),
                         ),
                       ),
                     ],
                   ),
                 ),
               ),
             )
                 :CustomLoader(),
             /* FutureBuilder(
                  future: context.read<StudentLmsSubjectProvider>().getWorkshopDetail(widget.uniq_id, widget.subject_id, widget.id, fToast,context),
                  builder: (context,snapshot){
                    if (snapshot.connectionState == ConnectionState.waiting) {
                      return  Expanded(
                        child: Center(
                          child: CustomLoader(),
                        ),
                      );
                    } else if (snapshot.hasError) {
                      print("Error: ${snapshot.error}");
                      return Center(
                        child: Text(''),
                      );
                    }else{
                      final detailData = snapshot.data!.detail;
                      DateTime endDate = DateTime.parse(detailData!.end_date.toString());
                      return Expanded(
                        child: SingleChildScrollView(
                          child: Padding(
                            padding: const EdgeInsets.only(top: 20),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.center,
                              children: [
                                Text(detailData.title.toString(),style: const TextStyle(fontWeight: FontWeight.w700,fontSize: 20,color: Colors.black),),
                                const SizedBox(height: 15,),
                                const Padding(
                                  padding: EdgeInsets.symmetric(horizontal: 8.0),
                                  child: MySeparator(color: Colors.grey,),
                                ),
                                const SizedBox(height: 10,),
                                Stack(
                                  children:[
                                    Card(
                                    elevation: 3,
                                    shadowColor: Colors.black,
                                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15),),
                                    child: Padding(
                                      padding: const EdgeInsets.symmetric(horizontal: 10,vertical: 20),
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Center(child: Text("Description",style: TextStyle(fontSize: 18,fontWeight: FontWeight.w500,color: Colors.black),)),
                                          const SizedBox(height: 8,),
                                          Text(detailData.description.toString(),textAlign: TextAlign.left,),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Created By:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(snapshot.data!.teacher.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Max Score:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.max_score.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Start Date:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(FormatedDate.getOnlyDate(detailData.start_date.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("End Date:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(FormatedDate.getOnlyDate(detailData.end_date.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Start Time:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(FormatedDate.getTime(detailData.start_time.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("End Time:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(FormatedDate.getTime(detailData.end_time.toString()),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("ReAttempt Limit:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.max_reattempt.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Submit After Due:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.enable_submit_after_end.toString() == '0' ? "No" : "Yes",style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Assesment Name:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.assessment_name.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Grade Scale Type:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.grade_scale!.type.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Grade Scale Name:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.grade_scale!.name.toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ),
                                          const SizedBox(height: 10,),
                                          detailData.submit_detail!.file_size !=
                                              null &&
                                              detailData
                                                  .submit_detail!.file_size
                                                  .toString()
                                                  .isNotEmpty
                                              ? Row(
                                            mainAxisAlignment:
                                            MainAxisAlignment
                                                .spaceBetween,
                                            children: [
                                              const Text(
                                                "File Type:",
                                                style: TextStyle(
                                                    fontWeight:
                                                    FontWeight.w500,
                                                    fontSize: 18,
                                                    color: Colors.black),
                                              ),
                                              Flexible(
                                                flex: 3,
                                                child: Text(
                                                  detailData.submit_detail!
                                                      .file_type
                                                      .toString().replaceAll(RegExp(r'[\[\]""]'), ''),
                                                  style: const TextStyle(
                                                      fontSize: 16,
                                                      fontWeight:
                                                      FontWeight.w400,
                                                      color: Colors.black),
                                                ),
                                              ),
                                              const Text(
                                                "File Size:",
                                                style: TextStyle(
                                                    fontWeight:
                                                    FontWeight.w500,
                                                    fontSize: 18,
                                                    color: Colors.black),
                                              ),
                                              Text(
                                                detailData.submit_detail!
                                                    .file_size
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    fontWeight:
                                                    FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                            ],
                                          )
                                              : Container(),
                                          const SizedBox(height: 10,),
                                          detailData.submit_detail!.word_limit !=
                                              null &&
                                              detailData
                                                  .submit_detail!.word_limit
                                                  .toString()
                                                  .isNotEmpty ?
                                          Row(
                                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                            children: [
                                              const Text("Word Limit:",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 18,color: Colors.black),),
                                              Text(detailData.submit_detail!.word_limit.toString().toString(),style: const TextStyle(fontSize: 16,fontWeight: FontWeight.w400,color: Colors.black),),
                                            ],
                                          ) :Container(),
                                          const SizedBox(height: 10,),
                                          detailData.submit_detail!
                                              .max_attachment !=
                                              null &&
                                              detailData.submit_detail!
                                                  .max_attachment
                                                  .toString()
                                                  .isNotEmpty
                                              ? Row(
                                            mainAxisAlignment:
                                            MainAxisAlignment
                                                .spaceBetween,
                                            children: [
                                              const Text(
                                                "MaxAttachment:",
                                                style: TextStyle(
                                                    fontWeight:
                                                    FontWeight.w500,
                                                    fontSize: 18,
                                                    color: Colors.black),
                                              ),
                                              Text(
                                                detailData.submit_detail!
                                                    .max_attachment
                                                    .toString(),
                                                style: const TextStyle(
                                                    fontSize: 16,
                                                    fontWeight:
                                                    FontWeight.w400,
                                                    color: Colors.black),
                                              ),
                                            ],
                                          )
                                              : Container(),
                                          const SizedBox(
                                            height: 10,
                                          ),
                                          detailData.attachment != null &&
                                              detailData
                                                  .attachment!.isNotEmpty
                                              ? ListView.separated(
                                            shrinkWrap: true,
                                            physics: const NeverScrollableScrollPhysics(),
                                            itemCount: detailData
                                                .attachment!.length,
                                            itemBuilder: (context, item) {
                                              return ElevatedButton(
                                                onPressed: () {
                                                  Navigator.push(context, CustomRoute(builder: (context)=>AttachmentFileScreen(url: detailData.attachment![item].url.toString(), isShow: true)));
                                                },
                                                style: ElevatedButton.styleFrom(
                                                  backgroundColor: const Color(0xffA4D3E2),
                                                  minimumSize: const Size(double.infinity, 50),
                                                ),
                                                child: const Text(
                                                  "ATTACHMENT",
                                                  style: TextStyle(
                                                      fontWeight:
                                                      FontWeight.w500,
                                                      fontSize: 18,
                                                      color:
                                                      Colors.black),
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
                                          )
                                              : Container(),
                                        ],
                                      ),
                                    ),
                                  ),
                                    Positioned(
                                      top: 3,
                                      left: 3,
                                      child: //detailData.mark != null && detailData.mark!.isNotEmpty ?
                                      Shimmer(
                                        color: Colors.white,
                                        child: Container(
                                          padding:
                                          const EdgeInsets.symmetric(
                                              horizontal: 25,
                                              vertical: 8),
                                          decoration: BoxDecoration(
                                            borderRadius:
                                            const BorderRadius.only(
                                              topLeft:
                                              Radius.circular(15),
                                              bottomRight:
                                              Radius.circular(15),
                                            ),
                                            color: Theme.of(context).primaryColor,
                                          ),
                                          child: Text(detailData.mark.toString().isNotEmpty ?
                                            "${detailData.mark.toString()} Marks" :"N/A Marks",
                                            style: const TextStyle(
                                                fontWeight:
                                                FontWeight.w400,
                                                fontSize: 14,
                                                color: Colors.white
                                            ),
                                          ),
                                        ),
                                      ),
                                            //: Container(),
                                      ),
                                  ],
                                ),
                                const SizedBox(height: 10,),
                                const Padding(
                                  padding: EdgeInsets.symmetric(horizontal: 8.0),
                                  child: MySeparator(color: Colors.grey,),
                                ),
                                const SizedBox(height: 15,),
                                const Text("Attempt",style: TextStyle(fontWeight: FontWeight.w500,fontSize: 20,color: Colors.black),),
                                const SizedBox(height: 15,),
                                Padding(
                                  padding: const EdgeInsets.symmetric(horizontal: 15),
                                  child: Card(
                                    shadowColor: Colors.black,
                                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
                                    elevation: 3,
                                    child:  Padding(
                                      padding: const EdgeInsets.symmetric(vertical: 30,horizontal: 10),
                                      child:endDate.isAfter(currentDate) ||
                                          endDate
                                              .isAtSameMomentAs(currentDate)
                                          ? Column(
                                        crossAxisAlignment:
                                        CrossAxisAlignment.center,
                                        children: [
                                       detailData.submit_type == 'online' ?
                                      TextFormField(

                                        decoration: InputDecoration(
                                          fillColor: ColorConstant.textbg,
                                          filled: true,
                                          hintText: "Write Answer here",
                                          enabledBorder: const OutlineInputBorder(
                                            borderRadius: BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: Colors.white),
                                          ),
                                          focusedBorder: const OutlineInputBorder(
                                            borderRadius: BorderRadius.all(Radius.circular(10)),
                                            borderSide: BorderSide(color: Colors.white),
                                          ),
                                        ),maxLength: int.parse(detailData.submit_detail!.word_limit.toString()),
                                        onChanged: (value) {

                                        },
                                      ): ElevatedButton(
                                            onPressed: () {
                                              selectFile();
                                            },
                                            style:
                                            ElevatedButton.styleFrom(
                                                backgroundColor:
                                                Theme.of(context)
                                                    .primaryColor
                                                    .withOpacity(0.3),
                                                minimumSize: const Size(double.infinity, 40)
                                            ),
                                            child: const Text(
                                              "CHOOSE ATTACHMENT FILE",
                                              style: TextStyle(
                                                  fontSize: 16,
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  color: Colors.white),
                                            ),
                                          ),
                                          Text(fileName != null && fileName!.isNotEmpty ? fileName.toString(): ""),
                                          const SizedBox(
                                            height: 30,
                                          ),
                                          ElevatedButton(
                                            onPressed: () {
                                              if(file.path.toString() != null  && file.path.isNotEmpty ){
                                                context.read<StudentLmsSubjectProvider>().workshopAttempt(widget.uniq_id, detailData.id, file, fToast, context);
                                              }else{
                                                ToastUtils.showToast("Select File", fToast);
                                              }

                                            },
                                            style: ElevatedButton.styleFrom(
                                                backgroundColor: ColorConstant.btnColor,
                                                shape: RoundedRectangleBorder(
                                                  borderRadius: BorderRadius.circular(25),
                                                ),
                                                minimumSize: const Size(100, 50)
                                            ),
                                            child: const Text(
                                              "Submit Assignment",
                                              style: TextStyle(
                                                  fontWeight:
                                                  FontWeight.w500,
                                                  fontSize: 18,
                                                  color: Colors.black),
                                            ),
                                          ),

                                        ],
                                      )
                                          : const Center(child: Text("Due Date Is Over!!",style: TextStyle(fontWeight: FontWeight.w700,fontSize: 22,color: Colors.black),),),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                        ),
                      );
                    }
                  }),*/
            ],),
        ),
      ),
    );
  }
}
