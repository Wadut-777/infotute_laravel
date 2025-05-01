/*
import 'dart:async';
import 'dart:developer';
import 'dart:io';

import 'package:flutter/material.dart';
import 'package:flutter_scalable_ocr/flutter_scalable_ocr.dart';
// import 'package:flutter_tesseract_ocr/android_ios.dart';
import 'package:image_picker/image_picker.dart';

import '../../../constant/images/imageConstant.dart';
import '../../../constant/route/customRoute.dart';
import '../../notification/notificationScreen.dart';

*/
/*class OCR extends StatefulWidget {
  const OCR({super.key});

  @override
  State<OCR> createState() => _OCRState();
}

class _OCRState extends State<OCR> {
  String text = "";
  final StreamController<String> controller = StreamController<String>();

  void setText(value) {
    controller.add(value);
  }

  @override
  void dispose() {
    controller.close();
    super.dispose();
  }
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        flexibleSpace: Image.asset(
          ImageConstant.studentBg,
          fit: BoxFit.fill,
        ),
        elevation: 0,
        actions: [
          IconButton(
            onPressed: () {
              Navigator.push(
                  context,
                  CustomRoute(
                      builder: (context) => NotificationScreen(
                        isShow: true,
                      )));
            },
            icon: const Icon(
              Icons.notifications_none_outlined,
              color: Colors.white,
              size: 30,
            ),
          ),
          const SizedBox(
            width: 10,
          ),
        ],
      ),
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.start,
          children: <Widget>[
            ScalableOCR(
                paintboxCustom: Paint()
                  ..style = PaintingStyle.stroke
                  ..strokeWidth = 4.0
                  ..color = const Color.fromARGB(153, 102, 160, 241),
                boxLeftOff: 5,
                boxBottomOff: 2.5,
                boxRightOff: 5,
                boxTopOff: 2.5,
                boxHeight: MediaQuery.of(context).size.height / 2,
                getRawData: (value) {
                  inspect(value);
                },
                getScannedText: (value) {
                  setText(value);
                }),
            StreamBuilder<String>(
              stream: controller.stream,
              builder: (BuildContext context, AsyncSnapshot<String> snapshot) {
                return Result(text: snapshot.data != null ? snapshot.data! : "");
              },
            )
          ],
        ),
      ),
    );
  }
}

class Result extends StatelessWidget {
  const Result({
    Key? key,
    required this.text,
  }) : super(key: key);

  final String text;

  @override
  Widget build(BuildContext context) {
    return Text("Readed text: $text");
  }
}*//*



class OcrTablePage extends StatefulWidget {
  @override
  _OcrTablePageState createState() => _OcrTablePageState();
}

class _OcrTablePageState extends State<OcrTablePage> {
  String ocrText = '';
  List<List<String>> tableData = [];

  Future<void> performOCR(File imageFile) async {
    // String text = await FlutterTesseractOcr.extractText(imageFile.path);
    // setState(() {
    //   ocrText = text;
    //   tableData = processTextToTable(text);
    // });
  }

  List<List<String>> processTextToTable(String text) {
    // This function processes the OCR text and converts it into table format.
    // Note: This is a very basic implementation and might need adjustments
    // based on your specific table format and OCR output.

    List<List<String>> table = [];
    List<String> rows = text.split('\n');
    for (String row in rows) {
      List<String> columns = row.split(RegExp(r'\s+')); // Split based on whitespace
      table.add(columns);
    }
    return table;
  }

  Future<void> pickImage() async {
    final ImagePicker picker = ImagePicker();
    final XFile? pickedFile = await picker.pickImage(source: ImageSource.gallery);
    if (pickedFile != null) {
      performOCR(File(pickedFile.path));
    } else {
      throw Exception('No image selected');
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('OCR Table Extraction'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(8.0),
        child: Column(
          children: [
            ElevatedButton(
              onPressed: pickImage,
              child: Text('Pick Image'),
            ),
            Expanded(
              child: ListView.builder(
                itemCount: tableData.length,
                itemBuilder: (context, index) {
                  return ListTile(
                    title: Text(tableData[index].join(', ')),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }
}
*/
