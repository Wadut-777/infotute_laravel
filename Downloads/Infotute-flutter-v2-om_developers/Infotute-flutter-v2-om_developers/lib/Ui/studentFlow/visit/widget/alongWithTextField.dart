import 'dart:developer';

import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/studentFlow/visit/visitRequestScreen.dart';

import 'package:infotute_app/Ui/studentFlow/visit/widget/createVisit.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';

class AlongWithTextFields extends StatefulWidget {
  final int index;
  AlongWithTextFields(this.index);
  @override
  _AlongWithTextFieldsState createState() => _AlongWithTextFieldsState();
}

class _AlongWithTextFieldsState extends State<AlongWithTextFields> {
  late TextEditingController _nameController;
  late Map<String, dynamic> name;
  @override
  void initState() {
    super.initState();
    _nameController = TextEditingController();
  }

  @override
  void dispose() {
    _nameController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    // WidgetsBinding.instance.addPostFrameCallback((timeStamp) {
    //   _nameController.text =
    //       CreateVisitState.alongWithList[widget.index] = name;
    // });
    for (int i = 0; i < CreateVisitState.alongWithList.length; i++) {
      log("message naaa ${_nameController.text}");
      name = {"along_with_name": _nameController.text};
      log("message dsgvsdzgv ${name}");
      CreateVisitState.alongWithList[i] = name;
    }
    return TextFormField(
      controller: _nameController,
      decoration: InputDecoration(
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
      onChanged: (v) =>
          CreateVisitState.alongWithList[widget.index] = {"name": v},
    );
    /* Container(
      padding: const EdgeInsets.all(10),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(10),
      ),
      child: TextFormField(
        controller: _nameController,
        // save text field data in friends list at index
        // whenever text field value changes
        onChanged: (v) => CreateVisitState.alongWithList[widget.index] =
        {"name": v},
        decoration: const InputDecoration(

        ),
        validator: (v){
          if(v!.trim().isEmpty) return 'Please enter name';
          return null;
        },
      ),
    );
*/
  }
}
