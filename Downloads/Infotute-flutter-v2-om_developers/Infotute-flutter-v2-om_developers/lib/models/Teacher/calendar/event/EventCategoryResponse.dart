import 'package:json_annotation/json_annotation.dart';
part 'EventCategoryResponse.g.dart';

@JsonSerializable()
class EventCategoryResponse {
  EventCategoryResponse({
      this.eventCategories,});

  @JsonKey(name: "event_categories")
  List<EventCategories>? eventCategories;

  factory EventCategoryResponse.fromJson(Map<String, dynamic> json) =>
      _$EventCategoryResponseFromJson(json);

  Map<String, dynamic> toJson() => _$EventCategoryResponseToJson(this);

}


@JsonSerializable()
class EventCategories {
  EventCategories({
    this.id,
    this.category,
    this.status,
    this.createdAt,
    this.updatedAt,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "category")
  String? category;
  @JsonKey(name: "status")
  int? status;
  @JsonKey(name: "created_at")
  String? createdAt;
  @JsonKey(name: "updated_at")
  String? updatedAt;

  factory EventCategories.fromJson(Map<String, dynamic> json) =>
      _$EventCategoriesFromJson(json);

  Map<String, dynamic> toJson() => _$EventCategoriesToJson(this);

}