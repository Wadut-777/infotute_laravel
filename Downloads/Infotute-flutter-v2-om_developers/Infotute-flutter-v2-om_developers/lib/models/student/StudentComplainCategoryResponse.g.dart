// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentComplainCategoryResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentComplainCategoryResponse _$StudentComplainCategoryResponseFromJson(
        Map<String, dynamic> json) =>
    StudentComplainCategoryResponse(
      categories: (json['categories'] as List<dynamic>?)
          ?.map((e) => Categories.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentComplainCategoryResponseToJson(
        StudentComplainCategoryResponse instance) =>
    <String, dynamic>{
      'categories': instance.categories,
    };

Categories _$CategoriesFromJson(Map<String, dynamic> json) => Categories(
      id: json['id'] as String?,
      name: json['name'] as String?,
    );

Map<String, dynamic> _$CategoriesToJson(Categories instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
    };
