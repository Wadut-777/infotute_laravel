// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentCertificateResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentCertificateResponse _$StudentCertificateResponseFromJson(
        Map<String, dynamic> json) =>
    StudentCertificateResponse(
      entries: (json['certificate_badges_list'] as List<dynamic>?)
          ?.map((e) => Entries.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentCertificateResponseToJson(
        StudentCertificateResponse instance) =>
    <String, dynamic>{
      'certificate_badges_list': instance.entries,
    };

Entries _$EntriesFromJson(Map<String, dynamic> json) => Entries(
      fileUrl: json['file_url'] as String?,
      type: json['type'] as String?,
      downloadable: json['downloadable'] as String?,
    );

Map<String, dynamic> _$EntriesToJson(Entries instance) => <String, dynamic>{
      'file_url': instance.fileUrl,
      'type': instance.type,
      'downloadable': instance.downloadable,
    };
