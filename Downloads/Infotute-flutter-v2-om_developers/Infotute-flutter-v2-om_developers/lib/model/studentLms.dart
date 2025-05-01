import 'package:infotute_app/constant/images/imageConstant.dart';

class StudentLms {
  String name;
  String image;
  String status;
  bool isSelected;

  StudentLms({required this.name,required this.image,required this.status,required this.isSelected});
}

List<StudentLms> studentLmsList = [
  StudentLms(name: "Discussions", image: ImageConstant.discussion_icon, status: "discussion", isSelected: false),
  StudentLms(name: "Flip Class", image: ImageConstant.flipClass_icon, status: "flipClass", isSelected: false),
  StudentLms(name: "Assignment", image: ImageConstant.flipAssignment_icon, status: "assignment", isSelected: false),
  StudentLms(name: "HW", image: ImageConstant.homework_icon, status: "hw", isSelected: false),
  StudentLms(name: "Quiz", image: ImageConstant.quiz_icon, status: "quiz", isSelected: false),
  StudentLms(name: "Workshop", image: ImageConstant.workShop_icon, status: "workshop", isSelected: false),
];