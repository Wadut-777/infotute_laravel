
import 'package:json_annotation/json_annotation.dart';

part 'StudentComplainCategoryResponse.g.dart';

@JsonSerializable()
class StudentComplainCategoryResponse {
  StudentComplainCategoryResponse({
      this.categories,});

  @JsonKey(name: "categories")
  List<Categories>? categories;



  factory StudentComplainCategoryResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentComplainCategoryResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentComplainCategoryResponseToJson(this);

}

@JsonSerializable()
class Categories {
  Categories({
    this.id,
    this.name,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "name")
  String? name;

  factory Categories.fromJson(Map<String, dynamic> json) =>
      _$CategoriesFromJson(json);

  Map<String, dynamic> toJson() => _$CategoriesToJson(this);

}