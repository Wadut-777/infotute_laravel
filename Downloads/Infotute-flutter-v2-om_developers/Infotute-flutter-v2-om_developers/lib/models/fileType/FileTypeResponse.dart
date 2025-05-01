import 'package:json_annotation/json_annotation.dart';
part 'FileTypeResponse.g.dart';

@JsonSerializable()
class FileTypeResponse {
  FileTypeResponse({
      this.fileTypeList,});

  @JsonKey(name: "file_type_list")
  List<FileTypeList>? fileTypeList;

  factory FileTypeResponse.fromJson(Map<String, dynamic> json) =>
      _$FileTypeResponseFromJson(json);

  Map<String, dynamic> toJson() => _$FileTypeResponseToJson(this);
}

@JsonSerializable()
class FileTypeList {
  FileTypeList({
    this.id,
    this.fileType,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "file_type")
  String? fileType;

  factory FileTypeList.fromJson(Map<String, dynamic> json) =>
      _$FileTypeListFromJson(json);

  Map<String, dynamic> toJson() => _$FileTypeListToJson(this);
}