import 'package:flutter/material.dart';
import 'package:infotute_app/Ui/teachers%20flow/gridScreen/lms/quiz/widget/createQuiz.dart';
import 'package:infotute_app/constant/color/colorConstant.dart';

class AlongWithMarkFields extends StatefulWidget {
  final int index;
  AlongWithMarkFields(this.index);
  @override
  _AlongWithMarkFieldsState createState() => _AlongWithMarkFieldsState();
}
class _AlongWithMarkFieldsState extends State<AlongWithMarkFields> {
  late TextEditingController _markController;
  late TextEditingController _queController;
  late TextEditingController _totalQueController;
  late Map<String,dynamic> distribution;
  @override
  void initState() {
    super.initState();
    _markController = TextEditingController();
    _queController = TextEditingController();
    _totalQueController = TextEditingController();
  }
  @override
  void dispose() {
    _markController.dispose();
    _queController.dispose();
    _totalQueController.dispose();
    super.dispose();
  }
  @override
  Widget build(BuildContext context) {
    for(int i=0;i<CreateQuizState.alongWithList.length;i++){
      distribution = {
        "mark" : _markController.text,
        "required_question" : _queController.text,
        "total_question" : _totalQueController.text,
      };
      CreateQuizState.alongWithList[widget.index] = distribution;
    }
    return  Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        SizedBox(
          width: 50,
          // height: 40,
          child: TextFormField(
            controller: _markController,
            keyboardType: TextInputType.number,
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
            onChanged: (v) => CreateQuizState.alongWithList[widget.index] =
            {"mark": v},

          ),
        ),
        SizedBox(
          width: 90,
          child: TextFormField(
            controller: _queController,
            keyboardType: TextInputType.number,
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
            onChanged: (v) => CreateQuizState.alongWithList[widget.index] =
            {"required_question": v},

          ),
        ),
        SizedBox(
          width: 90,
          child: TextFormField(
            controller: _totalQueController,
            keyboardType: TextInputType.number,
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
            onChanged: (v) => CreateQuizState.alongWithList[widget.index] =
            {"total_question": v},

          ),
        ),
      ],
    );

  }
}