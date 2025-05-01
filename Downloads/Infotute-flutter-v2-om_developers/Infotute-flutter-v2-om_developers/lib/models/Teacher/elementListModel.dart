import 'package:json_annotation/json_annotation.dart';
part 'elementListModel.g.dart';

@JsonSerializable()
class ElementListResponse {
  ElementListResponse({
    this.elementList,});

  @JsonKey(name: "element_list")
  List<ElementList>? elementList;


  factory ElementListResponse.fromJson(Map<String, dynamic> json) =>
      _$ElementListResponseFromJson(json);

  Map<String, dynamic> toJson() => _$ElementListResponseToJson(this);
}

@JsonSerializable()
class ElementList {
  ElementList({
    this.id,
    this.name,
    this.max,
  });

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "max")
  String? max;


  factory ElementList.fromJson(Map<String, dynamic> json) =>
      _$ElementListFromJson(json);

  Map<String, dynamic> toJson() => _$ElementListToJson(this);
}