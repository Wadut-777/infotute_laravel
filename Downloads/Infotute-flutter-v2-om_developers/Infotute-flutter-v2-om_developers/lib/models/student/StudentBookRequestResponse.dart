import 'package:json_annotation/json_annotation.dart';

part 'StudentBookRequestResponse.g.dart';

@JsonSerializable()
class StudentBookRequestResponse {
  StudentBookRequestResponse({
      this.bookWishList,});


  @JsonKey(name: "book_wish_list")
  List<dynamic>? bookWishList;

  factory StudentBookRequestResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentBookRequestResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentBookRequestResponseToJson(this);
}