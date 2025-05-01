import 'package:intl/intl.dart';

class FormatedDate {


//16 APR
  static  String getformatedDate(String createdDate) {
    String date = createdDate;
    DateTime parseDate = DateFormat("dd-MM-yyyy HH:mm:ss").parse(date);
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd MMM');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  static  String getformatDate(String createdDate) {
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd HH:mm:ss").parse(date);
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd MMM');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //16 APR 12:08 AM
  static String getDetailDate(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("dd-MM-yyyy HH:mm:ss").parse(date);
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd MMM,h:mm a');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //16 APR 12:08 AM
  static String getDetailsDate(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd HH:mm:ss").parse(date);
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd MMM h:mm a');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //16 APR 2022, 04:06 AM
  static String getFullDate(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd HH:mm:ss").parse(date);//2023-01-04 22:00:00
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd MMM yyyy,h:mm a');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //01-12-2022
  static String getDate(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd").parse(date);//2023-01-04
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd-MM-yyyy');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //APR -03- 2023
  static String getMonthDate(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd").parse(date);//2023-01-04
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('MMM dd,yyyy');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //09: 00 AM
  static String getTime(String createdTime){
    String date = createdTime;
    DateTime parseDate = DateFormat("HH:mm:ss").parse(date);// 22:00:00
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('h:mm a');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //03 May 2023
  static String getOnlyDate(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd").parse(date);//2023-01-04 22:00:00
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd MMM yyyy');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

  //24-05-2023 04:22 PM
  static String getDateTime(String createdDate){
    String date = createdDate;
    DateTime parseDate = DateFormat("yyyy-MM-dd HH:mm:ss").parse(date);
    var inputDate = DateTime.parse(parseDate.toString());
    var outputFormat = DateFormat('dd-MM-yyyy h:mm a');
    String outputDate = outputFormat.format(inputDate);
    return outputDate;
  }

}