
import 'package:json_annotation/json_annotation.dart';

part 'GetCodeResponse.g.dart';


@JsonSerializable()
class GetCodeResponse {
  const GetCodeResponse({
      this.institute,});

  @JsonKey(name: "institute")
 final Institute? institute;

  factory GetCodeResponse.fromJson(Map<String, dynamic> json) =>
      _$GetCodeResponseFromJson(json);

  Map<String, dynamic> toJson() => _$GetCodeResponseToJson(this);
  /*GetCodeResponse.fromJson(dynamic json) {
    institute = json['institute'] != null ? Institute.fromJson(json['institute']) : null;
  }
  Map<String, dynamic> toJson() {
    final map = <String, dynamic>{};
    if (institute != null) {
      map['institute'] = institute!.toJson();
    }
    return map;
  }*/

}


@JsonSerializable()
class Institute {
  Institute({
    this.code,
    this.url,
    this.name,
    this.logo,});

  @JsonKey(name: "code")
  String? code;
  @JsonKey(name: "url")
  String? url;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "logo")
  String? logo;


  factory Institute.fromJson(Map<String, dynamic> json) =>
      _$InstituteFromJson(json);

  Map<String, dynamic> toJson() => _$InstituteToJson(this);


  /*Institute.fromJson(dynamic json) {
    code = json['code'];
    url = json['url'];
    name = json['name'];
    logo = json['logo'];
  }
  Map<String, dynamic> toJson() {
    final map = <String, dynamic>{};
    map['code'] = code;
    map['url'] = url;
    map['name'] = name;
    map['logo'] = logo;
    return map;
  }*/

}