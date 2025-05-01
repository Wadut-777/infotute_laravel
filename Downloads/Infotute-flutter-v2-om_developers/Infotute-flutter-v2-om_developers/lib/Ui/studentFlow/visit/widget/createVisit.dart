// ignore_for_file: avoid_print, prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/Ui/studentFlow/visit/widget/alongWithTextField.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/provider/Student/studentVisitorsProvider.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:provider/provider.dart';

class CreateVisit extends StatefulWidget {
  const CreateVisit({Key? key}) : super(key: key);

  @override
  CreateVisitState createState() => CreateVisitState();
}

class CreateVisitState extends State<CreateVisit> {
  static List<Map<String, dynamic>?> alongWithList = [null];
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
    final provider = context.watch<StudentVisitorsProvider>();

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Container(
        height: MediaQuery.of(context).size.height * 1 / 1.2,
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(20),
          color: Colors.white,
        ),
        child: SingleChildScrollView(
          child: Column(
            // mainAxisSize: MainAxisSize.max,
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
                      'Create A Visit',
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 22,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(width: 45),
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
              Padding(
                padding:
                    const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Padding(
                      padding: MediaQuery.of(context).viewPadding.top >
                              30 //MediaQuery.of(context).viewPadding.top is the statusbar height, with a notch phone it results almost 50, without a notch it shows 24.0.For safety we have checked if its greater than thirty
                          ? const EdgeInsets.symmetric(
                              vertical: 36.0, horizontal: 0.0)
                          : const EdgeInsets.symmetric(
                              vertical: 14.0, horizontal: 0.0),
                      child: SingleChildScrollView(
                        child: TypeAheadField(
                          suggestionsCallback: (pattern) async {
                            print("SuggestionCallBack;;>>${pattern}");
                            var suggestions = context
                                .read<TeacherLmsProvider>()
                                .getSearching(pattern, context, fToast);
                            return suggestions;
                          },
                          errorBuilder: (context, object) {
                            // log("error::::: $object");
                            return SizedBox(
                              height: 80,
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
                            print("itemBulder>>${suggestion!.name.toString()}");
                            return Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                suggestion.toString().isNotEmpty &&
                                        suggestion != null
                                    ? ListTile(
                                        dense: true,
                                        title: Row(
                                          children: [
                                            Text(
                                              suggestion.name.toString(),
                                              style: const TextStyle(
                                                  color: Colors.black,
                                                  fontSize: 16),
                                            ),
                                            Text(
                                              "(${suggestion.userType.toString()})",
                                              style: const TextStyle(
                                                  fontSize: 14,
                                                  color: Colors.black),
                                            ),
                                          ],
                                        ),
                                        subtitle: Column(
                                          crossAxisAlignment:
                                              CrossAxisAlignment.start,
                                          children: [
                                            Text(
                                                "Designation: ${suggestion.designation.toString()}",
                                                style: TextStyle(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    fontSize: 12)),
                                            Text(
                                                "UniqueId: ${suggestion.uniqueId.toString()}",
                                                style: TextStyle(
                                                    color: Theme.of(context)
                                                        .primaryColor,
                                                    fontSize: 12)),
                                          ],
                                        ),
                                      )
                                    : Container(),
                                const SizedBox(height: 10),
                                const MySeparator(color: Colors.grey),
                                const SizedBox(height: 10),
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
                            print("onSuggestionSelectedddd>>${suggestion}");
                            _searchController.text =
                                suggestion!.name.toString();
                            _searchKey = suggestion.uniqueId.toString();
                            user = suggestion.uniqueId.toString();
                            setState(() {});
                            // _onSearchSubmit();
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
                              hintText: "Search who you want to meet",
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
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                borderSide: BorderSide(color: Colors.white),
                              ),
                              focusedBorder: const OutlineInputBorder(
                                borderRadius:
                                    BorderRadius.all(Radius.circular(10)),
                                borderSide: BorderSide(color: Colors.white),
                              ),
                            ),
                          ),
                        ),
                      ),
                    ),
                    const SizedBox(
                      height: 15,
                    ),
                    const Text("Coming From"),
                    TextFormField(
                      // initialValue: provider.comingFromText,
                      decoration: InputDecoration(
                        errorText: provider.comingFrom.error,
                        fillColor: ColorConstant.textbg,
                        filled: true,
                        enabledBorder: const OutlineInputBorder(
                          borderRadius: BorderRadius.all(Radius.circular(10)),
                          borderSide: BorderSide(color: Colors.white),
                        ),
                        focusedBorder: const OutlineInputBorder(
                          borderRadius: BorderRadius.all(Radius.circular(10)),
                          borderSide: BorderSide(color: Colors.white),
                        ),
                      ),
                      onChanged: (value) {
                        context
                            .read<StudentVisitorsProvider>()
                            .changeComingFrom(value);
                      },
                    ),
                    const SizedBox(
                      height: 10,
                    ),
                    const Text("Representing"),
                    TextFormField(
                      // initialValue: provider.represtingText,
                      decoration: InputDecoration(
                        errorText: provider.representing.error,
                        fillColor: ColorConstant.textbg,
                        filled: true,
                        enabledBorder: const OutlineInputBorder(
                          borderRadius: BorderRadius.all(Radius.circular(10)),
                          borderSide: BorderSide(color: Colors.white),
                        ),
                        focusedBorder: const OutlineInputBorder(
                          borderRadius: BorderRadius.all(Radius.circular(10)),
                          borderSide: BorderSide(color: Colors.white),
                        ),
                      ),
                      maxLines: 2,
                      onChanged: (value) {
                        context
                            .read<StudentVisitorsProvider>()
                            .changeRepresenting(value);
                      },
                    ),
                    const SizedBox(
                      height: 10,
                    ),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Column(
                          mainAxisSize: MainAxisSize.min,
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text("Visit Date"),
                            SizedBox(
                              width: 120,
                              child: TextFormField(
                                readOnly: true,
                                // initialValue: provider.dateformate,
                                decoration: InputDecoration(
                                    fillColor: ColorConstant.textbg,
                                    filled: true,
                                    enabledBorder: const OutlineInputBorder(
                                      borderRadius:
                                          BorderRadius.all(Radius.circular(10)),
                                      borderSide:
                                          BorderSide(color: Colors.white),
                                    ),
                                    focusedBorder: const OutlineInputBorder(
                                      borderRadius:
                                          BorderRadius.all(Radius.circular(10)),
                                      borderSide:
                                          BorderSide(color: Colors.white),
                                    ),
                                    hintText: provider.dateformate != null &&
                                            provider.dateformate.isNotEmpty
                                        ? provider.dateformate
                                        : "YYYY-MM-DD",
                                    hintStyle: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: Theme.of(context).primaryColor)),
                                onTap: () {
                                  context
                                      .read<StudentVisitorsProvider>()
                                      .selectDate(context);
                                },
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(
                          width: 10,
                        ),
                        Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Text("Visit Time"),
                            SizedBox(
                              width: 120,
                              child: TextFormField(
                                // initialValue: provider.timeformate,
                                decoration: InputDecoration(
                                    fillColor: ColorConstant.textbg,
                                    filled: true,
                                    enabledBorder: const OutlineInputBorder(
                                      borderRadius:
                                          BorderRadius.all(Radius.circular(10)),
                                      borderSide:
                                          BorderSide(color: Colors.white),
                                    ),
                                    focusedBorder: const OutlineInputBorder(
                                      borderRadius:
                                          BorderRadius.all(Radius.circular(10)),
                                      borderSide:
                                          BorderSide(color: Colors.white),
                                    ),
                                    hintText: provider.timeformate != null &&
                                            provider.timeformate.isNotEmpty
                                        ? provider.timeformate
                                        : "00:00:00",
                                    hintStyle: TextStyle(
                                        fontSize: 16,
                                        fontWeight: FontWeight.w500,
                                        color: Theme.of(context).primaryColor)),
                                readOnly: true,
                                onTap: () {
                                  context
                                      .read<StudentVisitorsProvider>()
                                      .selectTime(context);
                                },
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                    const SizedBox(
                      height: 10,
                    ),
                    const Text("Along With"),
                    ..._getAlongWith(),
                    const SizedBox(
                      height: 20,
                    ),
                    Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 20),
                      child: InkWell(
                        onTap: () {
                          String alongWithListString =
                              jsonEncode(alongWithList);

                          if (provider.isValid &&
                              alongWithListString.isNotEmpty &&
                              provider.dateformate.isNotEmpty &&
                              provider.timeformate.isNotEmpty) {
                            context
                                .read<StudentVisitorsProvider>()
                                .createStudentVisitor(
                                    user.toString(),
                                    provider.comingFrom.value!.trim(),
                                    provider.representing.value!.trim(),
                                    alongWithListString,
                                    "${provider.dateformate} ${provider.timeformate}",
                                    fToast,
                                    context);
                            setState(() {});
                          }
                        },
                        child: Container(
                          height: 50,
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(25),
                            color: provider.isValid &&
                                    provider.dateformate.isNotEmpty &&
                                    provider.timeformate.isNotEmpty
                                ? ColorConstant.btnColor
                                : ColorConstant.btnColor.withOpacity(0.5),
                          ),
                          child: const Center(
                              child: Text(
                            "Create",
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
    );
  }

  List<Widget> _getAlongWith() {
    List<Widget> alongWithTextFieldsList = [];
    for (int i = 0; i < alongWithList.length; i++) {
      alongWithTextFieldsList.add(Padding(
        padding: const EdgeInsets.symmetric(vertical: 16.0),
        child: Row(
          children: [
            Expanded(child: AlongWithTextFields(i)),
            const SizedBox(
              width: 16,
            ),
            // we need add button at last friends row only
            _addRemoveButton(i == alongWithList.length - 1, i),
          ],
        ),
      ));
    }
    return alongWithTextFieldsList;
  }

  Widget _addRemoveButton(bool add, int index) {
    return InkWell(
      onTap: () {
        if (add) {
          // add new text-fields at the top of all friends textfields
          alongWithList.insert(index + 1, null);
        } else
          alongWithList.removeAt(index);
        setState(() {});
      },
      child: Container(
        width: 30,
        height: 30,
        decoration: BoxDecoration(
          color: (add) ? Colors.green : Colors.red,
          borderRadius: BorderRadius.circular(20),
        ),
        child: Icon(
          (add) ? Icons.add : Icons.remove,
          color: Colors.white,
        ),
      ),
    );
  }
}
