import 'package:json_annotation/json_annotation.dart';

part 'remark_detail.g.dart';

@JsonSerializable()
class RemarkDetails {
  @JsonKey(name: "remark_details")
  RemarkDetailsList? remarkDetailsList;

  RemarkDetails({this.remarkDetailsList});

  factory RemarkDetails.fromJson(Map<String, dynamic> json) =>
      _$RemarkDetailsFromJson(json);

  Map<String, dynamic> toJson() => _$RemarkDetailsToJson(this);
}

@JsonSerializable()
class RemarkDetailsList {
  String? id;
  String? name;
  @JsonKey(name: "remark_element_list")
  List<RemarkElementList>? remarkElementList;

  RemarkDetailsList({this.id, this.name, this.remarkElementList});


  factory RemarkDetailsList.fromJson(Map<String, dynamic> json) =>
      _$RemarkDetailsListFromJson(json);

  Map<String, dynamic> toJson() => _$RemarkDetailsListToJson(this);
}

@JsonSerializable()
class RemarkElementList {
  String? id;
  String? name;

  RemarkElementList({this.id, this.name});

  factory RemarkElementList.fromJson(Map<String, dynamic> json) =>
      _$RemarkElementListFromJson(json);

  Map<String, dynamic> toJson() => _$RemarkElementListToJson(this);
}