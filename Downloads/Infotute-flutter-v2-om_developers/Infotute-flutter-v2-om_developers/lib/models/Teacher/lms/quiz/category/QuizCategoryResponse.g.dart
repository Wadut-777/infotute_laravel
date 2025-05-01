// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'QuizCategoryResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

QuizCategoryResponse _$QuizCategoryResponseFromJson(
        Map<String, dynamic> json) =>
    QuizCategoryResponse(
      categoryList: (json['category_list'] as List<dynamic>?)
          ?.map((e) => CategoryList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$QuizCategoryResponseToJson(
        QuizCategoryResponse instance) =>
    <String, dynamic>{
      'category_list': instance.categoryList,
    };

CategoryList _$CategoryListFromJson(Map<String, dynamic> json) => CategoryList(
      id: json['id'] as String?,
      title: json['title'] as String?,
      description: json['description'] as String?,
    );

Map<String, dynamic> _$CategoryListToJson(CategoryList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      'description': instance.description,
    };
