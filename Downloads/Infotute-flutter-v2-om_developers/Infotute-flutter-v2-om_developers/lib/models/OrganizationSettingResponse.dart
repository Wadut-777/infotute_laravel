import 'package:json_annotation/json_annotation.dart';

part 'OrganizationSettingResponse.g.dart';

@JsonSerializable()
class OrganizationSettingResponse {
  OrganizationSettingResponse({
    this.inst_logo,
    this.inst_name,
    this.inst_short_code,
    this.inst_address,
    this.inst_country,
    this.inst_phone_country_code,
    this.inst_postcode,
    this.inst_email,
    this.inst_phone,
    this.inst_timezone,
    this.inst_dateformat,
    this.inst_timeformat,
    this.inst_currency,
    this.inst_background_color_code,
    this.inst_loginscreen,
    this.inst_description,
    this.inst_loginscreenvideo,
    this.inst_academic_department,
    this.inst_academic_course,
    this.inst_academic_specialization,
    this.inst_academic_subject_credit,
    this.inst_latitude,
    this.inst_longitude,
    this.inst_radius,
    this.inst_affiliation_no,
    this.inst_school_code,
    this.inst_app_logo,
    this.inst_app_screen,
    this.inst_text_brand,
    this.inst_webapplication,
    this.inst_api,});

 @JsonKey(name: "inst_logo")
  String? inst_logo;
 @JsonKey(name: "inst_name")
  String? inst_name;
 @JsonKey(name: "inst_short_code")
  String? inst_short_code;
 @JsonKey(name: "inst_address")
  String? inst_address;
  @JsonKey(name: "inst_country")
  String? inst_country;
  @JsonKey(name: "inst_phone_country_code")
  String? inst_phone_country_code;
  @JsonKey(name: "inst_postcode")
  String? inst_postcode;
  @JsonKey(name: "inst_email")
  String? inst_email;
  @JsonKey(name: "inst_phone")
  String? inst_phone;
  @JsonKey(name: "inst_timezone")
  String? inst_timezone;
  @JsonKey(name: "inst_dateformat")
  String? inst_dateformat;
  @JsonKey(name: "inst_timeformat")
  String? inst_timeformat;
  @JsonKey(name: "inst_currency")
  String? inst_currency;
  @JsonKey(name: "inst_background_color_code")
  String? inst_background_color_code;
  @JsonKey(name: "inst_loginscreen")
  String? inst_loginscreen;
  @JsonKey(name: "inst_description")
  String? inst_description;
  @JsonKey(name: "inst_loginscreenvideo")
  String? inst_loginscreenvideo;
  @JsonKey(name: "inst_academic_department")
  String? inst_academic_department;
  @JsonKey(name: "inst_academic_course")
  String? inst_academic_course;
  @JsonKey(name: "inst_academic_specialization")
  String? inst_academic_specialization;
  @JsonKey(name: "inst_academic_subject_credit")
  String? inst_academic_subject_credit;
  @JsonKey(name: "inst_latitude")
  String? inst_latitude;
  @JsonKey(name: "inst_longitude")
  String? inst_longitude;
  @JsonKey(name: "inst_radius")
  String? inst_radius;
  @JsonKey(name: "inst_affiliation_no")
  String? inst_affiliation_no;
  @JsonKey(name: "inst_school_code")
  String? inst_school_code;
  @JsonKey(name: "inst_app_logo")
  String? inst_app_logo;
  @JsonKey(name: "inst_app_screen")
  String? inst_app_screen;
  @JsonKey(name: "inst_text_brand")
  String? inst_text_brand;
  @JsonKey(name: "inst_webapplication")
  String? inst_webapplication;
  @JsonKey(name: "inst_api")
  String? inst_api;

  factory OrganizationSettingResponse.fromJson(Map<String, dynamic> json) =>
      _$OrganizationSettingResponseFromJson(json);

  Map<String, dynamic> toJson() => _$OrganizationSettingResponseToJson(this);


}