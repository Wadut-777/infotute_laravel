// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'SearchingResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

SearchingResponse _$SearchingResponseFromJson(Map<String, dynamic> json) =>
    SearchingResponse(
      searchValue: json['search_value'] as String?,
      userList: (json['user_list'] as List<dynamic>?)
          ?.map((e) => UserList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$SearchingResponseToJson(SearchingResponse instance) =>
    <String, dynamic>{
      'search_value': instance.searchValue,
      'user_list': instance.userList,
    };

UserList _$UserListFromJson(Map<String, dynamic> json) => UserList(
      uniqueId: json['unique_id'] as String?,
      name: json['name'] as String?,
      userImage: json['user_image'] as String?,
      userPhone: json['user_phone'] as String?,
      userEmail: json['user_email'] as String?,
      designation: json['designation'] as String?,
      userType: json['user_type'] as String?,
      searchClass: json['class'] as String?,
      section: json['section'] as String?,
      fatherName: json['father_name'] as String?,
      motherName: json['mother_name'] as String?,
      parentPhone: json['parent_phone'] as String?,
      parentEmail: json['parent_email'] as String?,
    );

Map<String, dynamic> _$UserListToJson(UserList instance) => <String, dynamic>{
      'unique_id': instance.uniqueId,
      'name': instance.name,
      'user_image': instance.userImage,
      'user_phone': instance.userPhone,
      'user_email': instance.userEmail,
      'designation': instance.designation,
      'user_type': instance.userType,
      'class': instance.searchClass,
      'section': instance.section,
      'father_name': instance.fatherName,
      'mother_name': instance.motherName,
      'parent_phone': instance.parentPhone,
      'parent_email': instance.parentEmail,
    };
