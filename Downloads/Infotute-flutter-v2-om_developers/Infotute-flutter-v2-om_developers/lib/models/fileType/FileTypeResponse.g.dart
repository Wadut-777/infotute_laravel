// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'FileTypeResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

FileTypeResponse _$FileTypeResponseFromJson(Map<String, dynamic> json) =>
    FileTypeResponse(
      fileTypeList: (json['file_type_list'] as List<dynamic>?)
          ?.map((e) => FileTypeList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$FileTypeResponseToJson(FileTypeResponse instance) =>
    <String, dynamic>{
      'file_type_list': instance.fileTypeList,
    };

FileTypeList _$FileTypeListFromJson(Map<String, dynamic> json) => FileTypeList(
      id: json['id'] as String?,
      fileType: json['file_type'] as String?,
    );

Map<String, dynamic> _$FileTypeListToJson(FileTypeList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'file_type': instance.fileType,
    };
