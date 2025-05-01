import 'package:json_annotation/json_annotation.dart';
part 'SearchingResponse.g.dart';

@JsonSerializable()
class SearchingResponse {
  SearchingResponse({
      this.searchValue, 
      this.userList,});

  @JsonKey(name: "search_value")
  String? searchValue;
  @JsonKey(name: "user_list")
  List<UserList>? userList;

  factory SearchingResponse.fromJson(Map<String, dynamic> json) =>
      _$SearchingResponseFromJson(json);

  Map<String, dynamic> toJson() => _$SearchingResponseToJson(this);
}


@JsonSerializable()
class UserList {
  UserList({
  this.uniqueId,
  this.name,
  this.userImage,
  this.userPhone,
  this.userEmail,
  this.designation,
  this.userType,
  this.searchClass,
  this.section,
  this.fatherName,
  this.motherName,
  this.parentPhone,
  this.parentEmail,});

@JsonKey(name: "unique_id")
String? uniqueId;
@JsonKey(name: "name")
String? name;
@JsonKey(name: "user_image")
String? userImage;
@JsonKey(name: "user_phone")
String? userPhone;
@JsonKey(name: "user_email")
String? userEmail;
@JsonKey(name: "designation")
String? designation;
@JsonKey(name: "user_type")
String? userType;
@JsonKey(name: "class")
String? searchClass;
@JsonKey(name: "section")
String? section;
@JsonKey(name: "father_name")
String? fatherName;
@JsonKey(name: "mother_name")
String? motherName;
@JsonKey(name: "parent_phone")
String? parentPhone;
@JsonKey(name: "parent_email")
String? parentEmail;

  factory UserList.fromJson(Map<String, dynamic> json) =>
      _$UserListFromJson(json);

  Map<String, dynamic> toJson() => _$UserListToJson(this);
}