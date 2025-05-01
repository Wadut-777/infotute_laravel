import 'package:flutter/material.dart';



class CodeField extends StatelessWidget {
  final TextEditingController controller;
  final bool autoFocus;
// final FToast fToast;
  const CodeField(this.controller, this.autoFocus);

  @override
  Widget build(BuildContext context) {
    return Material(
      elevation: 3,
      borderRadius: BorderRadius.circular(10),
      child: Container(
        height: 44,
        width: 44,
        decoration: BoxDecoration(
          // border: Border.all(color: Colors.grey),
          borderRadius: BorderRadius.circular(10),
          color: Colors.white,
          // shape: BoxShape.rectangle,
        ),
        child: Center(
          child: AspectRatio(
            aspectRatio: 1,
            child: TextFormField(
              toolbarOptions:
              const ToolbarOptions(copy: false, cut: false, paste: false),
              // obscureText: true,
              controller: controller,
              maxLength: 1,
              autofocus: autoFocus,
              decoration:  InputDecoration(
                  counterText: "",
                  border: InputBorder.none,
                  focusedBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(10),
                      borderSide: const BorderSide(color: Colors.black54)
                  )
              ),
              showCursor: false,
              textAlign: TextAlign.center,
              keyboardType: TextInputType.number,
              // textInputAction: TextInputAction.next,
              style: const TextStyle(color: Colors.black, fontSize: 18),
              maxLines: 1,
              onChanged: (value) {
                if (value.length == 1) {
                  FocusScope.of(context).nextFocus();
                }
                if (value.length <= 0) {
                  FocusScope.of(context).previousFocus();
                }
              },
            ),
          ),
        ),
      ),
    );
  }
}

/*

Widget otpTextField(BuildContext context, bool autoFocus) {
  return Material(
    elevation: 3,
    borderRadius: BorderRadius.circular(10),
    child: Container(
      height: 44,
      width: 44,
      decoration: BoxDecoration(
        // border: Border.all(color: Colors.grey),
        borderRadius: BorderRadius.circular(10),
        color: Colors.white,
        // shape: BoxShape.rectangle,
      ),
      child: Center(
        child: AspectRatio(
          aspectRatio: 1,
          child: TextFormField(
            toolbarOptions:
            const ToolbarOptions(copy: false, cut: false, paste: false),
            // obscureText: true,
            // controller: codeController,
            maxLength: 1,
            autofocus: autoFocus,
            decoration:  InputDecoration(
                counterText: "",
                border: InputBorder.none,
                focusedBorder: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(10),
                    borderSide: BorderSide(color: Colors.black54)
                )
            ),
            showCursor: false,
            textAlign: TextAlign.center,
            keyboardType: TextInputType.number,
            // textInputAction: TextInputAction.next,
            style: const TextStyle(color: Colors.black, fontSize: 18),
            maxLines: 1,
            onChanged: (value) {
              if (value.length == 1) {

                FocusScope.of(context).nextFocus();
              }
              if (value.length <= 0) {
                FocusScope.of(context).previousFocus();
              }
              if(value.length == 3){
                print("value length>>${value.length}");
              }
            },
            validator: (value){
              if(value.toString().isEmpty  || value.toString() == null){
                return ToastUtils.showToast("Please Enter Institute Code",fToast);
              }
              return null;
            },
          ),
        ),
      ),
    ),
  );
}*/
