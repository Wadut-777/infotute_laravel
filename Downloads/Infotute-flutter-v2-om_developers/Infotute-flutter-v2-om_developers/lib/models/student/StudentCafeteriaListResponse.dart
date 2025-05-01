import 'package:json_annotation/json_annotation.dart';
part 'StudentCafeteriaListResponse.g.dart';

@JsonSerializable()
class StudentCafeteriaListResponse {
  StudentCafeteriaListResponse({
      this.cafeteriaList,});

 @JsonKey(name: "cafeteria_list")
  List<CafeteriaList>? cafeteriaList;

  factory StudentCafeteriaListResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentCafeteriaListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentCafeteriaListResponseToJson(this);
}

@JsonSerializable()
class CafeteriaList {
  CafeteriaList({
    this.id,
    this.cafeName,
    this.phone,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "cafe_name")
  String? cafeName;
 @JsonKey(name: "phone")
  String? phone;


  factory CafeteriaList.fromJson(Map<String, dynamic> json) =>
      _$CafeteriaListFromJson(json);

  Map<String, dynamic> toJson() => _$CafeteriaListToJson(this);

}