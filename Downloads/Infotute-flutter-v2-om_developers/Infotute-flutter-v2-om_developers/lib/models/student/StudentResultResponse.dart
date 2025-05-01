import 'package:json_annotation/json_annotation.dart';
part 'StudentResultResponse.g.dart';

@JsonSerializable()
class StudentResultResponse {
  StudentResultResponse({
      this.image,});


  @JsonKey(name: "image")
  String? image;

  factory StudentResultResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentResultResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentResultResponseToJson(this);

}