// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'EventCategoryResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

EventCategoryResponse _$EventCategoryResponseFromJson(
        Map<String, dynamic> json) =>
    EventCategoryResponse(
      eventCategories: (json['event_categories'] as List<dynamic>?)
          ?.map((e) => EventCategories.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$EventCategoryResponseToJson(
        EventCategoryResponse instance) =>
    <String, dynamic>{
      'event_categories': instance.eventCategories,
    };

EventCategories _$EventCategoriesFromJson(Map<String, dynamic> json) =>
    EventCategories(
      id: json['id'] as String?,
      category: json['category'] as String?,
      status: json['status'] as int?,
      createdAt: json['created_at'] as String?,
      updatedAt: json['updated_at'] as String?,
    );

Map<String, dynamic> _$EventCategoriesToJson(EventCategories instance) =>
    <String, dynamic>{
      'id': instance.id,
      'category': instance.category,
      'status': instance.status,
      'created_at': instance.createdAt,
      'updated_at': instance.updatedAt,
    };
