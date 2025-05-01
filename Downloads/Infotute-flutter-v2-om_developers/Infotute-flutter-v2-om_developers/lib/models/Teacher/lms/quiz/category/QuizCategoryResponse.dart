import 'package:json_annotation/json_annotation.dart';
part 'QuizCategoryResponse.g.dart';

@JsonSerializable()
class QuizCategoryResponse {
  QuizCategoryResponse({
      this.categoryList,});

  @JsonKey(name: "category_list")
  List<CategoryList>? categoryList;

  factory QuizCategoryResponse.fromJson(Map<String, dynamic> json) =>
      _$QuizCategoryResponseFromJson(json);

  Map<String, dynamic> toJson() => _$QuizCategoryResponseToJson(this);
}

@JsonSerializable()
class CategoryList {
  CategoryList({
    this.id,
    this.title,
    this.description,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "title")
  String? title;
 @JsonKey(name: "description")
  String? description;


  factory CategoryList.fromJson(Map<String, dynamic> json) =>
      _$CategoryListFromJson(json);

  Map<String, dynamic> toJson() => _$CategoryListToJson(this);
}