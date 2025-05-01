import 'package:infotute_app/constant/images/imageConstant.dart';


class TeacherLms {
  String name;
  String image;
  String status;
  bool isSelected;

  TeacherLms({required this.name,required this.image,required this.status,required this.isSelected});
}

List<TeacherLms> teacherLmsList = [
  TeacherLms(name: "Discussions", image: ImageConstant.discussion_icon, status: "discussion", isSelected: false),
  TeacherLms(name: "Flip Class", image: ImageConstant.flipClass_icon, status: "flipClass", isSelected: false),
  TeacherLms(name: "Assignment", image: ImageConstant.flipAssignment_icon, status: "assignment", isSelected: false),
  TeacherLms(name: "HW", image: ImageConstant.homework_icon, status: "hw", isSelected: false),
  TeacherLms(name: "Quiz", image: ImageConstant.quiz_icon, status: "quiz", isSelected: false),
  TeacherLms(name: "Workshop", image: ImageConstant.workShop_icon, status: "workshop", isSelected: false),
  TeacherLms(name: "Students", image: ImageConstant.student_icon, status: "students", isSelected: false),
  TeacherLms(name: "Mark and Grade", image: ImageConstant.flipAssignment_icon, status: "mark&grade", isSelected: false),
];