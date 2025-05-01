import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/images/imageConstant.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/provider/teacher/complain/TeacherComplainProvider.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:infotute_app/provider/teacher/upload/TeacherUpladProvider.dart';
import 'package:provider/provider.dart';

import '../../../../../../models/Teacher/Complain/MyComplainResponse.dart';

class ManagerDetail extends StatefulWidget {
   ManagerDetail({Key? key,required this.complainData}) : super(key: key);
  Map<String, dynamic> complainData;

  @override
  State<ManagerDetail> createState() => _ManagerDetailState();
}

class _ManagerDetailState extends State<ManagerDetail> {
  late FToast fToast;
  String _searchKey = "";
  String user = "";
  final TextEditingController _searchController = TextEditingController();


  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    super.initState();
  }




  @override
  Widget build(BuildContext context) {
    Assign? assign = widget.complainData['assign'];
    RaisedBy raised = widget.complainData['raised_by'];

    return Dialog(
      backgroundColor: Colors.transparent,
      clipBehavior: Clip.none,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Container(
        height: MediaQuery.of(context).size.height * 1 / 1.2,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
          color: const Color(0xffD6D6D6),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              decoration: BoxDecoration(
                borderRadius: const BorderRadius.only(
                  topLeft: Radius.circular(20),
                  topRight: Radius.circular(20),
                ),
                color: Theme.of(context).primaryColor,
              ),
              padding: const EdgeInsets.all(10),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.end,
                crossAxisAlignment: CrossAxisAlignment.center,
                children: [
                  const Text(
                    'Complain Details',
                    style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 22,
                      color: Colors.white,
                    ),
                  ),
                  const SizedBox(
                    width: 45,
                  ),
                  // Spacer(),
                  IconButton(
                    padding: EdgeInsets.zero,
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
                  padding: const EdgeInsets.fromLTRB(20, 15, 10, 10),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text("Unique Id",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      Text(
                        widget.complainData['complain_unique_id'],
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      const Text("Title",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      Text(
                        widget.complainData['title'],
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      const Text("Complain Category",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      Text(
                        widget.complainData['complain_category'],
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      const Text("Assign To",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      Text(
                        assign!.name.toString().isNotEmpty && assign.name != null
                            ? assign.name.toString()
                            : "Not Assign Yet On",
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      const Text("Raised By",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      Text(
                        "${raised.name.toString()} On ${widget.complainData['issue_date']}",
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      const Text("Description",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      Text(
                        widget.complainData['description'],
                        style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),
                      const Text("Actions",
                          style: TextStyle(
                              fontWeight: FontWeight.w700,
                              fontSize: 18,
                              color: Colors.black)),
                      const SizedBox(
                        height: 3,
                      ),
                      const Text(
                        "No Action Taken Yet for this Complain",
                        style: TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.w500,
                            color: Colors.grey),
                      ),
                      const SizedBox(
                        height: 20,
                      ),

                    ],
                  ),
                ),
              ),
            ),
         widget.complainData['status'] == 'pending' ? Column(
           children: [
             Padding(
               padding: const EdgeInsets.symmetric(horizontal: 15),
               child: Padding(
                 padding: MediaQuery.of(context).viewPadding.top > 30
                     ? const EdgeInsets.symmetric(vertical: 36.0, horizontal: 0.0)
                     : const EdgeInsets.symmetric(vertical: 14.0, horizontal: 0.0),
                 child: SingleChildScrollView(
                     child: TypeAheadField(
                       // autoFlipDirection: true,
                       //suggestionsBoxController: SuggestionsBoxController(),
                       hideSuggestionsOnKeyboardHide: false,
                       suggestionsCallback: (pattern) async {
                         print("SuggestionCallBack;;");
                         var suggestions = context
                             .read<TeacherLmsProvider>()
                             .getSearching(pattern, context, fToast);
                         print(suggestions.toString());
                         return suggestions;
                       },
                       loadingBuilder: (context) {
                         print("loadingBuilder:::");
                         return const SizedBox(
                           height: 100,
                           child: Center(
                             child: Column(
                               children: [
                                 Text(
                                   "Loading..",
                                   style: TextStyle(color: Colors.grey),
                                 ),
                               ],
                             ),
                           ),
                         );
                       },
                       itemBuilder: (context, suggestion) {
                         return Column(
                           crossAxisAlignment: CrossAxisAlignment.start,
                           children: [
                             ListTile(
                               dense: true,
                               leading: Container(
                                 height: 40,
                                 width: 40,
                                 decoration: BoxDecoration(
                                   image:suggestion!.userImage.toString().isNotEmpty && suggestion.userImage != null ? DecorationImage(
                                       image: NetworkImage(
                                           suggestion.userImage.toString()),
                                       fit: BoxFit.cover) : DecorationImage(image: AssetImage(ImageConstant.student),fit: BoxFit.cover),
                                   borderRadius: BorderRadius.circular(20),
                                 ),
                               ),
                               title: Row(
                                 children: [
                                   Expanded(
                                     child: Text(
                                       suggestion.name.toString(),
                                       style: const TextStyle(
                                           color: Colors.black, fontSize: 16),
                                     ),
                                   ),
                                   Text(
                                     "(${suggestion.userType.toString()})",
                                     style: const TextStyle(
                                         fontSize: 14, color: Colors.black),
                                   ),
                                 ],
                               ),
                               subtitle: Column(
                                 crossAxisAlignment: CrossAxisAlignment.start,
                                 children: [
                                   Text(
                                       "Designation: ${suggestion.designation.toString()}",
                                       style: TextStyle(
                                           color: Theme.of(context).primaryColor,
                                           fontSize: 12)),
                                   Text(
                                       "UniqueId: ${suggestion.uniqueId.toString()}",
                                       style: TextStyle(
                                           color: Theme.of(context).primaryColor,
                                           fontSize: 12)),
                                 ],
                               ),
                             ),
                             const SizedBox(
                               height: 10,
                             ),
                             const MySeparator(
                               color: Colors.grey,
                             ),
                             const SizedBox(
                               height: 10,
                             ),
                           ],
                         );
                       },
                       noItemsFoundBuilder: (context) {
                         print("NoItemFoundBuilderrrr");
                         return const SizedBox(
                           height: 50,
                           child: Center(
                               child: Text("not available",
                                   style: TextStyle(color: Colors.grey))),
                         );
                       },
                       onSuggestionSelected: (suggestion) {
                         print("onSuggestionSelectedddd");
                         _searchController.text = suggestion!.name.toString();
                         _searchKey = suggestion.uniqueId.toString();
                         user = suggestion.uniqueId.toString();
                         setState(() {});
                       },
                       textFieldConfiguration: TextFieldConfiguration(
                         onTap: () {
                           print("textfieldPressed");
                         },
                         //autofocus: true,
                         controller: _searchController,
                         onSubmitted: (txt) {
                           _searchKey = txt;
                           setState(() {});
                           // _onSearchSubmit();
                         },
                         decoration: InputDecoration(
                           // errorText: provider.title.error,
                           hintText: "Search User",
                           hintStyle: const TextStyle(
                               fontSize: 16,
                               fontWeight: FontWeight.w400,
                               color: Colors.black),
                           fillColor: ColorConstant.textbg,
                           filled: true,
                           suffixIcon: const Icon(
                             Icons.search,
                             color: Colors.white,
                           ),
                           enabledBorder: const OutlineInputBorder(
                             borderRadius: BorderRadius.all(Radius.circular(10)),
                             borderSide: BorderSide(color: Colors.white),
                           ),
                           focusedBorder: const OutlineInputBorder(
                             borderRadius: BorderRadius.all(Radius.circular(10)),
                             borderSide: BorderSide(color: Colors.white),
                           ),
                         ),
                       ),
                     )
                 ),
               ),
             ),
              const SizedBox(height: 20,),
              Center(
                child: ElevatedButton(
                  onPressed: (){
                    print("idd>>>${widget.complainData['id'].toString()}");
                    context.read<TeacherComplainProvider>().assignComplainUser(widget.complainData['id'].toString(),user.toString(), fToast, context);
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: ColorConstant.btnColor,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    minimumSize: const Size(100, 40),
                  ),
                  child: const Text("Assign User",style: TextStyle(fontSize: 16,fontWeight: FontWeight.w500,color: Colors.black,),),
                ),
              ),
            ],) :Container(),

          ],
        ),
      ),
    );
  }
}
