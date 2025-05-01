import 'package:json_annotation/json_annotation.dart';
part 'StaffReconciliationResponse.g.dart';

@JsonSerializable()
class StaffReconciliationResponse {
  StaffReconciliationResponse({
      this.collectorList,});

  @JsonKey(name: "collector_list")
  List<CollectorList>? collectorList;


  factory StaffReconciliationResponse.fromJson(Map<String, dynamic> json) =>
      _$StaffReconciliationResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StaffReconciliationResponseToJson(this);
}

@JsonSerializable()
class CollectorList {
  CollectorList({
    this.uniqueId,
    this.userType,
    this.userName,
    this.userPhone,
    this.image,});

  @JsonKey(name: "unique_id")
  String? uniqueId;
  @JsonKey(name: "user_type")
  String? userType;
  @JsonKey(name: "user_name")
  String? userName;
  @JsonKey(name: "user_phone")
  String? userPhone;
  @JsonKey(name: "image")
  String? image;

  factory CollectorList.fromJson(Map<String, dynamic> json) =>
      _$CollectorListFromJson(json);

  Map<String, dynamic> toJson() => _$CollectorListToJson(this);
}