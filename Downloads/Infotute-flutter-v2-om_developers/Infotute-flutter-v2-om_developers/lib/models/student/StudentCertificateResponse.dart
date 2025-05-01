import 'package:json_annotation/json_annotation.dart';

part 'StudentCertificateResponse.g.dart';

@JsonSerializable()
class StudentCertificateResponse {
  StudentCertificateResponse({
    this.entries,
  });

  @JsonKey(name: "certificate_badges_list")
  List<Entries>? entries;

  factory StudentCertificateResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentCertificateResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentCertificateResponseToJson(this);
}

@JsonSerializable()
class Entries {
  Entries({this.fileUrl, this.type, this.downloadable});

  @JsonKey(name: "file_url")
  String? fileUrl;
  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "downloadable")
  String? downloadable;

  factory Entries.fromJson(Map<String, dynamic> json) =>
      _$EntriesFromJson(json);

  Map<String, dynamic> toJson() => _$EntriesToJson(this);
}
