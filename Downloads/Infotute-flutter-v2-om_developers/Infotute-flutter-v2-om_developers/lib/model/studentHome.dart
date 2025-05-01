import 'package:infotute_app/constant/images/imageConstant.dart';

class StudentHomeModel {
  String name;
  String image;

  StudentHomeModel({required this.name, required this.image});
}

List<StudentHomeModel> studentModelList = [
  StudentHomeModel(name: "LMS", image: ImageConstant.lms),
  StudentHomeModel(
      name: "Attendance Record Display", image: ImageConstant.attendance),
  StudentHomeModel(
      name: "Finance Information Display", image: ImageConstant.finance),
  StudentHomeModel(
      name: "Library Information Display", image: ImageConstant.library),
  // StudentHomeMedel(name: "Bus Track", image: ImageConstant.bus_track),
  StudentHomeModel(name: "My Complains", image: ImageConstant.complain),
  StudentHomeModel(name: "School Calendar Display", image: ImageConstant.cal),
  StudentHomeModel(name: "Exams & Results", image: ImageConstant.result),
  StudentHomeModel(name: "My Visits", image: ImageConstant.library),
  StudentHomeModel(name: "Leaves", image: ImageConstant.leave),
  // StudentHomeMedel(name: "Cafeteria", image: ImageConstant.cafe),
];

List<StudentHomeModel> searchStudentModelList = [
  StudentHomeModel(name: "Subjects", image: ImageConstant.lms),
  StudentHomeModel(name: "Class Schedule", image: ImageConstant.leave),
  StudentHomeModel(
      name: "Library Information Display", image: ImageConstant.library),
  StudentHomeModel(name: "Attendance", image: ImageConstant.attendance),
];
// StudentHomeMedel(name: "Bus Track", image: ImageConstant.bus_track),
// StudentHomeMedel(name: "My Complains", image: ImageConstant.complain),
// StudentHomeMedel(name: "School Calendar Display", image: ImageConstant.cal),
// StudentHomeMedel(name: "Visits", image: ImageConstant.library),
// StudentHomeMedel(name: "Cafeteria", image: ImageConstant.cafe),

/* StudentHomeModel(name: "Subjects", image: ImageConstant.lms),
  StudentHomeModel(name: "Class Schedule", image: ImageConstant.leave),
  StudentHomeModel(name: "Library Information Display", image: ImageConstant.library),
  StudentHomeModel(name: "Attendance", image: ImageConstant.attendance),
  StudentHomeModel(name: "Results", image: ImageConstant.result),
  StudentHomeModel(name: "Finance", image: ImageConstant.finance),*/
