// ignore_for_file: prefer_const_constructors, prefer_const_literals_to_create_immutables

import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:flutter_colorpicker/flutter_colorpicker.dart';
import 'package:flutter_typeahead/flutter_typeahead.dart';
import 'package:fluttertoast/fluttertoast.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';
import 'package:infotute_app/constant/seprator/mySeprator.dart';
import 'package:infotute_app/models/Teacher/calendar/event/EventCategoryResponse.dart';
import 'package:infotute_app/provider/teacher/calendar/teacherCalendarProvider.dart';
import 'package:infotute_app/provider/teacher/lms/TeacherLmsProvider.dart';
import 'package:provider/provider.dart';

class CreateEvent extends StatefulWidget {
  CreateEvent({Key? key, required this.date}) : super(key: key);
  String date;

  @override
  State<CreateEvent> createState() => _CreateEventState();
}

class _CreateEventState extends State<CreateEvent> {
  late FToast fToast;
  List<EventCategories> dropdownCategory = [];
  EventCategories? selectedCategory;
  String? selectedType;
  List<String> dropDownType = ['open', 'private'];
  Color selectedColor = Colors.transparent;
  String _searchKey = "";
  String organizer = "";
  final TextEditingController _searchController = TextEditingController();
  final TextEditingController _minController = TextEditingController();
  final TextEditingController _maxController = TextEditingController();

  @override
  void initState() {
    fToast = FToast();
    fToast.init(context);
    fetchCategory();
    super.initState();
  }

  void fetchCategory() async {
    EventCategoryResponse? response = await context
        .read<TeacherCalendarProvider>()
        .getEventCategory(fToast, context);
    // Check if categories are available
    if (response != null) {
      dropdownCategory = response.eventCategories!;
      setState(() {});
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<TeacherCalendarProvider>();

    return Dialog(
      backgroundColor: Colors.transparent,
      insetPadding: const EdgeInsets.symmetric(horizontal: 16),
      child: Stack(
        fit: StackFit.loose,
        children: [
          Container(
            height: MediaQuery.of(context).size.height,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(20),
              color: Colors.white,
            ),
            child: SingleChildScrollView(
              child: Padding(
                padding:
                    const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.end,
                      children: [
                        IconButton(
                          onPressed: () {
                            Navigator.of(context).pop(true);
                          },
                          icon: const Icon(
                            Icons.close,
                          ),
                        ),
                      ],
                    ),
                    const Text("Title"),
                    TextFormField(
                      initialValue: provider.titleText,
                      decoration: InputDecoration(
                        errorText: provider.title.error,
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
                            .read<TeacherCalendarProvider>()
                            .changeTitle(value);
                      },
                    ),
                    const SizedBox(
                      height: 10,
                    ),
                    const Text("Content Description"),
                    TextFormField(
                      initialValue: provider.descriptionText,
                      decoration: InputDecoration(
                        errorText: provider.description.error,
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
                            .read<TeacherCalendarProvider>()
                            .changeDescription(value);
                      },
                    ),
                    Stack(
                      children: [
                        Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const SizedBox(
                              height: 80,
                            ),
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Column(
                                  mainAxisSize: MainAxisSize.min,
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const Text("Start Date"),
                                    SizedBox(
                                      width: 160,
                                      child: TextFormField(
                                        readOnly: true,
                                        initialValue: provider.availableDate,
                                        decoration: InputDecoration(
                                            fillColor: ColorConstant.textbg,
                                            filled: true,
                                            enabledBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            focusedBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            hintText: provider.availableDate !=
                                                        null &&
                                                    provider.availableDate
                                                        .isNotEmpty
                                                ? provider.availableDate
                                                : "YYYY-MM-DD",
                                            hintStyle: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                                color: Theme.of(context)
                                                    .primaryColor)),
                                        onTap: () {
                                          context
                                              .read<TeacherCalendarProvider>()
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
                                    const Text("Start Time"),
                                    SizedBox(
                                      width: 115,
                                      child: TextFormField(
                                        initialValue: provider.availableTime,
                                        decoration: InputDecoration(
                                            fillColor: ColorConstant.textbg,
                                            filled: true,
                                            enabledBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            focusedBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            hintText: provider.availableTime !=
                                                        null &&
                                                    provider.availableTime
                                                        .isNotEmpty
                                                ? provider.availableTime
                                                : "00:00:00",
                                            hintStyle: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                                color: Theme.of(context)
                                                    .primaryColor)),
                                        readOnly: true,
                                        onTap: () {
                                          context
                                              .read<TeacherCalendarProvider>()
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
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Column(
                                  mainAxisSize: MainAxisSize.min,
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const Text("End Date"),
                                    SizedBox(
                                      width: 160,
                                      child: TextFormField(
                                        readOnly: true,
                                        initialValue: provider.dueDate,
                                        decoration: InputDecoration(
                                            fillColor: ColorConstant.textbg,
                                            filled: true,
                                            enabledBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            focusedBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            hintText: provider.dueDate !=
                                                        null &&
                                                    provider.dueDate.isNotEmpty
                                                ? provider.dueDate
                                                : "YYYY-MM-DD",
                                            hintStyle: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                                color: Theme.of(context)
                                                    .primaryColor)),
                                        onTap: () {
                                          context
                                              .read<TeacherCalendarProvider>()
                                              .selectDueDate(context);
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
                                    const Text("End Time"),
                                    SizedBox(
                                      width: 115,
                                      child: TextFormField(
                                        initialValue: provider.dueTime,
                                        decoration: InputDecoration(
                                            fillColor: ColorConstant.textbg,
                                            filled: true,
                                            enabledBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            focusedBorder:
                                                const OutlineInputBorder(
                                              borderRadius: BorderRadius.all(
                                                  Radius.circular(10)),
                                              borderSide: BorderSide(
                                                  color: Colors.white),
                                            ),
                                            hintText: provider.dueTime !=
                                                        null &&
                                                    provider.dueTime.isNotEmpty
                                                ? provider.dueTime
                                                : "00:00:00",
                                            hintStyle: TextStyle(
                                                fontSize: 16,
                                                fontWeight: FontWeight.w500,
                                                color: Theme.of(context)
                                                    .primaryColor)),
                                        readOnly: true,
                                        onTap: () {
                                          context
                                              .read<TeacherCalendarProvider>()
                                              .selectDueTime(context);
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
                            DropdownButton<EventCategories>(
                              value: selectedCategory,
                              hint: const Text('Category'),
                              elevation: 0,
                              underline: Container(),
                              isExpanded: true,
                              items: dropdownCategory
                                  .map((EventCategories category) {
                                return DropdownMenuItem<EventCategories>(
                                  value: category,
                                  child: Text(category.category.toString()),
                                );
                              }).toList(),
                              onChanged: (EventCategories? value) {
                                setState(() {
                                  selectedCategory = value!;
                                });
                              },
                            ),
                            const SizedBox(
                              height: 10,
                            ),
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                SizedBox(
                                  width: 140,
                                  child: DropdownButton<String>(
                                    value: selectedType,
                                    hint: const Text('Event Type'),
                                    elevation: 0,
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
                                const SizedBox(
                                  width: 10,
                                ),
                                SizedBox(
                                  width: 135,
                                  child: ElevatedButton(
                                    onPressed: () {
                                      showDialog(
                                        context: context,
                                        builder: (BuildContext context) {
                                          return AlertDialog(
                                            title: const Text('Select a color'),
                                            content: SingleChildScrollView(
                                              child: ColorPicker(
                                                pickerColor: selectedColor,
                                                onColorChanged: (color) {
                                                  selectedColor = color;
                                                },
                                                showLabel: true,
                                                pickerAreaHeightPercent: 0.8,
                                              ),
                                            ),
                                            actions: <Widget>[
                                              ElevatedButton(
                                                child: const Text('Done'),
                                                onPressed: () {
                                                  setState(() {
                                                    // Update the button's background color
                                                    selectedColor =
                                                        selectedColor;
                                                  });
                                                  Navigator.of(context).pop();
                                                },
                                              ),
                                            ],
                                          );
                                        },
                                      );
                                    },
                                    style: ElevatedButton.styleFrom(
                                        backgroundColor: selectedColor,
                                        shape: RoundedRectangleBorder(
                                          borderRadius:
                                              BorderRadius.circular(10),
                                        )),
                                    child: Text(
                                      "Choose Color",
                                      style: TextStyle(
                                          fontWeight: FontWeight.w500,
                                          fontSize: 16,
                                          color:
                                              Theme.of(context).primaryColor),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(
                              height: 10,
                            ),
                            selectedType == 'private'
                                ? Row(
                                    mainAxisAlignment:
                                        MainAxisAlignment.spaceBetween,
                                    children: [
                                      Column(
                                        mainAxisSize: MainAxisSize.min,
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          const Text("Min Attendees"),
                                          SizedBox(
                                            width: 140,
                                            child: TextFormField(
                                              readOnly: true,
                                              controller: _minController,
                                              decoration: InputDecoration(
                                                fillColor: ColorConstant.textbg,
                                                filled: true,
                                                enabledBorder:
                                                    const OutlineInputBorder(
                                                  borderRadius:
                                                      BorderRadius.all(
                                                          Radius.circular(10)),
                                                  borderSide: BorderSide(
                                                      color: Colors.white),
                                                ),
                                                focusedBorder:
                                                    const OutlineInputBorder(
                                                  borderRadius:
                                                      BorderRadius.all(
                                                          Radius.circular(10)),
                                                  borderSide: BorderSide(
                                                      color: Colors.white),
                                                ),
                                              ),
                                              onTap: () {},
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(
                                        width: 10,
                                      ),
                                      Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          const Text("Max Attendees"),
                                          SizedBox(
                                            width: 140,
                                            child: TextFormField(
                                              controller: _maxController,
                                              decoration: InputDecoration(
                                                fillColor: ColorConstant.textbg,
                                                filled: true,
                                                enabledBorder:
                                                    const OutlineInputBorder(
                                                  borderRadius:
                                                      BorderRadius.all(
                                                          Radius.circular(10)),
                                                  borderSide: BorderSide(
                                                      color: Colors.white),
                                                ),
                                                focusedBorder:
                                                    const OutlineInputBorder(
                                                  borderRadius:
                                                      BorderRadius.all(
                                                          Radius.circular(10)),
                                                  borderSide: BorderSide(
                                                      color: Colors.white),
                                                ),
                                              ),
                                              readOnly: true,
                                              onTap: () {},
                                            ),
                                          ),
                                        ],
                                      ),
                                    ],
                                  )
                                : Container(),
                            const SizedBox(
                              height: 20,
                            ),
                            Center(
                              child: ElevatedButton(
                                onPressed: () {
                                  if (provider.isValid &&
                                      provider.availableDate != null &&
                                      provider.availableTime != null &&
                                      provider.dueDate != null &&
                                      provider.dueTime != null &&
                                      organizer.isNotEmpty &&
                                      selectedCategory != null &&
                                      selectedColor != null &&
                                      selectedType != null) {
                                    String colorHex =
                                        '#${selectedColor.value.toRadixString(16).substring(2)}';
                                    print('event_color: $colorHex');
                                    Map requestBody = {
                                      "title": provider.title.value.toString(),
                                      "description":
                                          provider.description.value.toString(),
                                      "start_date":
                                          provider.availableDate.toString(),
                                      "end_date": provider.dueDate.toString(),
                                      "start_time":
                                          provider.availableTime.toString(),
                                      "end_time": provider.dueTime.toString(),
                                      "event_color": colorHex,
                                      "organiser": organizer.toString(),
                                      "category":
                                          selectedCategory!.id.toString(),
                                      "min_attendees":
                                          _minController.text.isNotEmpty
                                              ? _minController.text
                                              : "0",
                                      "max_attendees":
                                          _maxController.text.isNotEmpty
                                              ? _maxController.text
                                              : "0",
                                      "event_type": selectedType.toString(),
                                    };
                                    print(
                                        "RequestBody of Create Event>>${requestBody.toString()}");

                                    context
                                        .read<TeacherCalendarProvider>()
                                        .createEvent(
                                            requestBody, fToast, context);
                                  }
                                  log("Refrr $refresh");
                                  refresh = true;
                                  log("Refrr $refresh");

                                  setState(() {});
                                },
                                style: ElevatedButton.styleFrom(
                                    backgroundColor: ColorConstant.btnColor,
                                    minimumSize:
                                        const Size(double.infinity, 50),
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(25),
                                    )),
                                child: const Text(
                                  "Create Event",
                                  style: TextStyle(
                                      fontWeight: FontWeight.w500,
                                      fontSize: 18,
                                      color: Colors.black),
                                ),
                              ),
                            ),
                          ],
                        ),
                        Positioned(
                          // top: MediaQuery.of(context).size.height * 1/1.5,
                          left: 0,
                          right: 0,
                          child: Padding(
                            padding: MediaQuery.of(context).viewPadding.top >
                                    30 //MediaQuery.of(context).viewPadding.top is the statusbar height, with a notch phone it results almost 50, without a notch it shows 24.0.For safety we have checked if its greater than thirty
                                ? const EdgeInsets.symmetric(
                                    vertical: 36.0, horizontal: 0.0)
                                : const EdgeInsets.symmetric(
                                    vertical: 14.0, horizontal: 0.0),
                            child: SingleChildScrollView(
                              child: TypeAheadField(
                                // autoFlipDirection: true,
                                //suggestionsBoxController: SuggestionsBoxController(),
                                suggestionsCallback: (pattern) async {
                                  print("SuggestionCallBack;;");
                                  //return await BackendService.getSuggestions(pattern);
                                  var suggestions = context
                                      .read<TeacherLmsProvider>()
                                      .getSearching(pattern, context, fToast);
                                  //print(suggestions.toString());
                                  return suggestions;
                                },
                                loadingBuilder: (context) {
                                  print("loadingBuilder:::");
                                  return const SizedBox(
                                    height: 100,
                                    child: Center(
                                      child: Expanded(
                                        flex: 1,
                                        child: Column(
                                          children: [
                                            Text(
                                              "Loading..",
                                              style:
                                                  TextStyle(color: Colors.grey),
                                            ),
                                          ],
                                        ),
                                      ),
                                    ),
                                  );
                                },
                                itemBuilder: (context, suggestion) {
                                  // print("suggestion??${suggestion!.name}");

                                  return Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      ListTile(
                                        dense: true,
                                        title: Row(
                                          children: [
                                            Text(
                                              suggestion!.name.toString(),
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
                                            style:
                                                TextStyle(color: Colors.grey))),
                                  );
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
                                            style:
                                                TextStyle(color: Colors.grey),
                                          ),
                                        ],
                                      ),
                                    ),
                                  );
                                },
                                onSuggestionSelected: (suggestion) {
                                  print("onSuggestionSelectedddd");
                                  _searchController.text =
                                      suggestion!.name.toString();
                                  _searchKey = suggestion.uniqueId.toString();
                                  organizer = suggestion.uniqueId.toString();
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
                                    hintText: "Search Event Manager",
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
                                      borderSide:
                                          BorderSide(color: Colors.white),
                                    ),
                                    focusedBorder: const OutlineInputBorder(
                                      borderRadius:
                                          BorderRadius.all(Radius.circular(10)),
                                      borderSide:
                                          BorderSide(color: Colors.white),
                                    ),
                                  ),
                                ),
                              ),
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
        ],
      ),
    );
  }
}
/*  Positioned(
            top: MediaQuery.of(context).size.height * 1/1.5,
              left: 0,
              right: 0,
              child:  Container(
                // width: MediaQuery.of(context).size.width * .6,
                child: Container(

                  child: Padding(
                    padding:MediaQuery.of(context).viewPadding.top >30 //MediaQuery.of(context).viewPadding.top is the statusbar height, with a notch phone it results almost 50, without a notch it shows 24.0.For safety we have checked if its greater than thirty
                        ? const EdgeInsets.symmetric(vertical: 36.0, horizontal: 0.0):
                    const EdgeInsets.symmetric(vertical: 14.0, horizontal: 0.0),
                    child: SingleChildScrollView(
                      child: TypeAheadField(
                        // autoFlipDirection: true,
                        //suggestionsBoxController: SuggestionsBoxController(),
                        suggestionsCallback: (pattern) async {
                          print("SuggestionCallBack;;");
                          //return await BackendService.getSuggestions(pattern);
                          var suggestions =  context.read<TeacherLmsProvider>().getSearching(pattern, context, fToast);
                          //print(suggestions.toString());
                          return suggestions;
                        },
                        loadingBuilder: (context) {
                          print("loadingBuilder:::");
                          return Container(
                            height: 100,
                            child: Center(
                              child: Expanded(
                                flex: 1,
                                child: Column(
                                  children: [
                                    Text(
                                      "Loading..",
                                      style: TextStyle(color: Colors.grey),
                                    ),
                                    CustomLoader(),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                        itemBuilder: (context, suggestion) {
                          print("suggestion??${suggestion!.name}");

                          return ListTile(
                            dense: true,
                            title: Text(
                              suggestion.name.toString(),
                              style: TextStyle(
                                  color: Colors.red),
                            ),
                            subtitle: Text(suggestion.userEmail.toString(),
                                style: TextStyle(
                                    color:Colors.black)),
                          );

                        },
                        noItemsFoundBuilder: (context) {
                          print("NoItemFoundBuilderrrr");
                          return Container(
                            height: 50,
                            child: Center(
                                child: Text(
                                    "not available",
                                    style: TextStyle(color: Colors.grey))),
                          );
                        },
                        onSuggestionSelected: (suggestion) {
                          print("onSuggestionSelectedddd");
                          _searchController.text = suggestion!.name.toString();
                          _searchKey = suggestion.toString();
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
                              hintText: "Flter",
                              hintStyle: TextStyle(
                                  fontSize: 12.0, color: Colors.grey),
                              enabledBorder: OutlineInputBorder(
                                borderSide:
                                BorderSide(color: Colors.black, width: 0.0),
                              ),
                              focusedBorder: OutlineInputBorder(
                                borderSide:
                                BorderSide(color:Colors.black, width: 0.0),
                              ),
                              contentPadding: EdgeInsets.all(0.0)),
                        ),
                      ),
                    ),
                  ),
                ),
              ),),*/
