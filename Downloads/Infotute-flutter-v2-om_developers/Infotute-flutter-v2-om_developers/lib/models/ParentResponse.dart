import 'package:json_annotation/json_annotation.dart';
import 'Students.dart';

part 'ParentResponse.g.dart';

@JsonSerializable()
class ParentResponse {
  ParentResponse({
      this.parents, 
      this.students,});

 @JsonKey(name: "parents")
  Parents? parents;
 @JsonKey(name: "students")
  List<Students>? students;

  factory ParentResponse.fromJson(Map<String, dynamic> json) =>
      _$ParentResponseFromJson(json);

  Map<String, dynamic> toJson() => _$ParentResponseToJson(this);

}

@JsonSerializable()
class Parents {
  Parents({
    this.father_name,
    this.mother_name,
    this.mobile,
    this.email,
    this.unique_id,
    this.photo,
    this.motherPhoto,
    this.pushNotificationCount,
    this.smsMailCount,
  });

 @JsonKey(name: "father_name")
  String? father_name;
 @JsonKey(name: "mother_name")
  String? mother_name;
 @JsonKey(name: "mobile")
  String? mobile;
 @JsonKey(name: "email")
  String? email;
 @JsonKey(name: "unique_id")
  String? unique_id;
 @JsonKey(name: "photo")
  String? photo;
 @JsonKey(name: "mother_photo")
 String? motherPhoto;
 @JsonKey(name: "push_notification_count")
 String? pushNotificationCount;
 @JsonKey(name: "sms_mail_count")
 String? smsMailCount;


  factory Parents.fromJson(Map<String, dynamic> json) =>
      _$ParentsFromJson(json);

  Map<String, dynamic> toJson() => _$ParentsToJson(this);
}

