// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'StudentLibraryResponse.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

StudentLibraryResponse _$StudentLibraryResponseFromJson(
        Map<String, dynamic> json) =>
    StudentLibraryResponse(
      issued_book: json['issued_book'] as String?,
      pending_book: json['pending_book'] as String?,
      returned_book: json['returned_book'] as String?,
      overdue_book: json['overdue_book'] as String?,
      all: (json['all'] as List<dynamic>?)
          ?.map((e) => All.fromJson(e as Map<String, dynamic>))
          .toList(),
      pending_list: (json['pending_list'] as List<dynamic>?)
          ?.map((e) => PendingList.fromJson(e as Map<String, dynamic>))
          .toList(),
      returned_list: (json['returned_list'] as List<dynamic>?)
          ?.map((e) => ReturnedList.fromJson(e as Map<String, dynamic>))
          .toList(),
      overdue_list: (json['overdue_list'] as List<dynamic>?)
          ?.map((e) => OverdueList.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$StudentLibraryResponseToJson(
        StudentLibraryResponse instance) =>
    <String, dynamic>{
      'issued_book': instance.issued_book,
      'pending_book': instance.pending_book,
      'returned_book': instance.returned_book,
      'overdue_book': instance.overdue_book,
      'all': instance.all,
      'pending_list': instance.pending_list,
      'returned_list': instance.returned_list,
      'overdue_list': instance.overdue_list,
    };

All _$AllFromJson(Map<String, dynamic> json) => All(
      id: json['id'] as String?,
      image: json['image'] as String?,
      name: json['name'] as String?,
      category: json['category'] as String?,
      status: json['status'] as String?,
      unique_code: json['unique_code'] as String?,
      publisher: json['publisher'] as String?,
      writer: json['writer'] as String?,
      issue_data: json['issue_data'] as String?,
      returned_data: json['returned_data'] as String?,
      due_return_data: json['due_return_data'] as String?,
    );

Map<String, dynamic> _$AllToJson(All instance) => <String, dynamic>{
      'id': instance.id,
      'image': instance.image,
      'name': instance.name,
      'category': instance.category,
      'status': instance.status,
      'unique_code': instance.unique_code,
      'publisher': instance.publisher,
      'writer': instance.writer,
      'issue_data': instance.issue_data,
      'returned_data': instance.returned_data,
      'due_return_data': instance.due_return_data,
    };

ReturnedList _$ReturnedListFromJson(Map<String, dynamic> json) => ReturnedList(
      id: json['id'] as String?,
      image: json['image'] as String?,
      name: json['name'] as String?,
      category: json['category'] as String?,
      status: json['status'] as String?,
      unique_code: json['unique_code'] as String?,
      publisher: json['publisher'] as String?,
      writer: json['writer'] as String?,
      issue_data: json['issue_data'] as String?,
      returned_data: json['returned_data'] as String?,
      due_return_data: json['due_return_data'] as String?,
    );

Map<String, dynamic> _$ReturnedListToJson(ReturnedList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'image': instance.image,
      'name': instance.name,
      'category': instance.category,
      'status': instance.status,
      'unique_code': instance.unique_code,
      'publisher': instance.publisher,
      'writer': instance.writer,
      'issue_data': instance.issue_data,
      'returned_data': instance.returned_data,
      'due_return_data': instance.due_return_data,
    };

PendingList _$PendingListFromJson(Map<String, dynamic> json) => PendingList(
      id: json['id'] as String?,
      image: json['image'] as String?,
      name: json['name'] as String?,
      category: json['category'] as String?,
      status: json['status'] as String?,
      unique_code: json['unique_code'] as String?,
      publisher: json['publisher'] as String?,
      writer: json['writer'] as String?,
      issue_data: json['issue_data'] as String?,
      returned_data: json['returned_data'] as String?,
      due_return_data: json['due_return_data'] as String?,
    );

Map<String, dynamic> _$PendingListToJson(PendingList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'image': instance.image,
      'name': instance.name,
      'category': instance.category,
      'status': instance.status,
      'unique_code': instance.unique_code,
      'publisher': instance.publisher,
      'writer': instance.writer,
      'issue_data': instance.issue_data,
      'returned_data': instance.returned_data,
      'due_return_data': instance.due_return_data,
    };

OverdueList _$OverdueListFromJson(Map<String, dynamic> json) => OverdueList(
      id: json['id'] as String?,
      image: json['image'] as String?,
      name: json['name'] as String?,
      category: json['category'] as String?,
      status: json['status'] as String?,
      unique_code: json['unique_code'] as String?,
      publisher: json['publisher'] as String?,
      writer: json['writer'] as String?,
      issue_data: json['issue_data'] as String?,
      returned_data: json['returned_data'] as String?,
      due_return_data: json['due_return_data'] as String?,
    );

Map<String, dynamic> _$OverdueListToJson(OverdueList instance) =>
    <String, dynamic>{
      'id': instance.id,
      'image': instance.image,
      'name': instance.name,
      'category': instance.category,
      'status': instance.status,
      'unique_code': instance.unique_code,
      'publisher': instance.publisher,
      'writer': instance.writer,
      'issue_data': instance.issue_data,
      'returned_data': instance.returned_data,
      'due_return_data': instance.due_return_data,
    };
