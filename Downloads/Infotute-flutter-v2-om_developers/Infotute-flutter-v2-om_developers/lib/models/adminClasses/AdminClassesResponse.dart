import 'package:json_annotation/json_annotation.dart';
part 'AdminClassesResponse.g.dart';

@JsonSerializable()
class AdminClassesResponse {
  AdminClassesResponse({
      this.classes,});

@JsonKey(name: "classes")
  List<Classes>? classes;


  factory AdminClassesResponse.fromJson(Map<String, dynamic> json) =>
      _$AdminClassesResponseFromJson(json);

  Map<String, dynamic> toJson() => _$AdminClassesResponseToJson(this);
}

@JsonSerializable()
class Classes {
  Classes({
    this.classId,
    this.className,
    this.sections,});

  @JsonKey(name: "class_id")
  String? classId;
  @JsonKey(name: "class_name")
  String? className;
  @JsonKey(name: "sections")
  List<Sections>? sections;


  factory Classes.fromJson(Map<String, dynamic> json) =>
      _$ClassesFromJson(json);

  Map<String, dynamic> toJson() => _$ClassesToJson(this);
}

@JsonSerializable()
class Sections {
  Sections({
    this.id,
    this.name,
    this.code,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "code")
  String? code;

  factory Sections.fromJson(Map<String, dynamic> json) =>
      _$SectionsFromJson(json);

  Map<String, dynamic> toJson() => _$SectionsToJson(this);
}