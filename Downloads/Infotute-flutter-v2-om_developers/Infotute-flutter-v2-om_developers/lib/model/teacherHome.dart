import 'package:infotute_app/constant/images/imageConstant.dart';

class TeacherHomeMedel {
  String name;
  String image;

  TeacherHomeMedel({required this.name, required this.image});
}

List<TeacherHomeMedel> homeModelList = [
  TeacherHomeMedel(name: "LMS", image: ImageConstant.lms),
  // TeacherHomeMedel(name: "Library Information Display", image: ImageConstant.library),
  TeacherHomeMedel(name: "School Calendar Display", image: ImageConstant.cal),
  TeacherHomeMedel(name: "My Complains", image: ImageConstant.complain),
  TeacherHomeMedel(name: "Upload", image: ImageConstant.upload),
  TeacherHomeMedel(name: "My Attendance", image: ImageConstant.attendance),
  // TeacherHomeMedel(name: "Visits", image: ImageConstant.library),
  TeacherHomeMedel(name: "Leaves", image: ImageConstant.leave),
  // TeacherHomeMedel(name: "Cafeteria", image: ImageConstant.cafe),
];

List<TeacherHomeMedel> staffHome2List = [
  TeacherHomeMedel(
      name: "Library Information Display", image: ImageConstant.library),
  TeacherHomeMedel(name: "My Complains", image: ImageConstant.complain),
  TeacherHomeMedel(name: "My Attendance", image: ImageConstant.attendance),
  TeacherHomeMedel(name: "School Calendar Display", image: ImageConstant.cal),
  TeacherHomeMedel(name: "My Visitors", image: ImageConstant.library),
  TeacherHomeMedel(name: "Leaves", image: ImageConstant.leave),
  TeacherHomeMedel(name: "Upload", image: ImageConstant.upload),
  TeacherHomeMedel(name: "Cafeteria", image: ImageConstant.cafe),
  TeacherHomeMedel(name: "Academic", image: ImageConstant.academic_photo),
];

List<TeacherHomeMedel> staffHRMSTeacherList = [
  TeacherHomeMedel(name: "Subjects", image: ImageConstant.lms),
  TeacherHomeMedel(name: "Class Schedule", image: ImageConstant.leave),
  TeacherHomeMedel(
      name: "Library Information Display", image: ImageConstant.library),
  TeacherHomeMedel(name: "Attendance", image: ImageConstant.attendance),
];
List<TeacherHomeMedel> staffHRMSStaffList = [
  TeacherHomeMedel(
      name: "Library Information Display", image: ImageConstant.library),
  TeacherHomeMedel(name: "Attendance", image: ImageConstant.attendance),
];

List<TeacherHomeMedel> academicSubjectList = [
  TeacherHomeMedel(name: "Subjects", image: ImageConstant.lms),
  TeacherHomeMedel(name: "Class Schedule", image: ImageConstant.leave),
  TeacherHomeMedel(
      name: "Library Information Display", image: ImageConstant.library),
  TeacherHomeMedel(name: "Attendance", image: ImageConstant.attendance),
  TeacherHomeMedel(name: "Results", image: ImageConstant.result),
  TeacherHomeMedel(name: "Finance", image: ImageConstant.finance),
];
