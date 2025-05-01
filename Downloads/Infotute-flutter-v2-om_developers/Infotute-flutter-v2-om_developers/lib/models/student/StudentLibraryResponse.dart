
import 'package:json_annotation/json_annotation.dart';
part 'StudentLibraryResponse.g.dart';

@JsonSerializable()
class StudentLibraryResponse {
  StudentLibraryResponse({
      this.issued_book,
      this.pending_book,
      this.returned_book,
      this.overdue_book,
      this.all, 
      this.pending_list,
      this.returned_list,
      this.overdue_list,});


  @JsonKey(name: "issued_book")
  String? issued_book;
  @JsonKey(name: "pending_book")
  String? pending_book;
  @JsonKey(name: "returned_book")
  String? returned_book;
  @JsonKey(name: "overdue_book")
  String? overdue_book;
  @JsonKey(name: "all")
  List<All>? all;
  @JsonKey(name: "pending_list")
  List<PendingList>? pending_list;
  @JsonKey(name: "returned_list")
  List<ReturnedList>? returned_list;
  @JsonKey(name: "overdue_list")
  List<OverdueList>? overdue_list;

  factory StudentLibraryResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentLibraryResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentLibraryResponseToJson(this);
}

@JsonSerializable()
class All {
  All({
    this.id,
    this.image,
    this.name,
    this.category,
    this.status,
    this.unique_code,
    this.publisher,
    this.writer,
    this.issue_data,
    this.returned_data,
    this.due_return_data,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "category")
  String? category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "unique_code")
  String? unique_code;
  @JsonKey(name: "publisher")
  String? publisher;
  @JsonKey(name: "writer")
  String? writer;
  @JsonKey(name: "issue_data")
  String? issue_data;
  @JsonKey(name: "returned_data")
  String? returned_data;
  @JsonKey(name: "due_return_data")
  String? due_return_data;

  factory All.fromJson(Map<String, dynamic> json) =>
      _$AllFromJson(json);

  Map<String, dynamic> toJson() => _$AllToJson(this);
}

@JsonSerializable()
class ReturnedList {
  ReturnedList({
    this.id,
    this.image,
    this.name,
    this.category,
    this.status,
    this.unique_code,
    this.publisher,
    this.writer,
    this.issue_data,
    this.returned_data,
    this.due_return_data,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "category")
  String? category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "unique_code")
  String? unique_code;
  @JsonKey(name: "publisher")
  String? publisher;
  @JsonKey(name: "writer")
  String? writer;
  @JsonKey(name: "issue_data")
  String? issue_data;
  @JsonKey(name: "returned_data")
  String? returned_data;
  @JsonKey(name: "due_return_data")
  String? due_return_data;

  factory ReturnedList.fromJson(Map<String, dynamic> json) =>
      _$ReturnedListFromJson(json);

  Map<String, dynamic> toJson() => _$ReturnedListToJson(this);

}

@JsonSerializable()
class PendingList {
  PendingList({
    this.id,
    this.image,
    this.name,
    this.category,
    this.status,
    this.unique_code,
    this.publisher,
    this.writer,
    this.issue_data,
    this.returned_data,
    this.due_return_data,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "category")
  String? category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "unique_code")
  String? unique_code;
  @JsonKey(name: "publisher")
  String? publisher;
  @JsonKey(name: "writer")
  String? writer;
  @JsonKey(name: "issue_data")
  String? issue_data;
  @JsonKey(name: "returned_data")
  String? returned_data;
  @JsonKey(name: "due_return_data")
  String? due_return_data;

  factory PendingList.fromJson(Map<String, dynamic> json) =>
      _$PendingListFromJson(json);

  Map<String, dynamic> toJson() => _$PendingListToJson(this);
}

@JsonSerializable()
class OverdueList {
  OverdueList({
    this.id,
    this.image,
    this.name,
    this.category,
    this.status,
    this.unique_code,
    this.publisher,
    this.writer,
    this.issue_data,
    this.returned_data,
    this.due_return_data,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "image")
  String? image;
  @JsonKey(name: "name")
  String? name;
  @JsonKey(name: "category")
  String? category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "unique_code")
  String? unique_code;
  @JsonKey(name: "publisher")
  String? publisher;
  @JsonKey(name: "writer")
  String? writer;
  @JsonKey(name: "issue_data")
  String? issue_data;
  @JsonKey(name: "returned_data")
  String? returned_data;
  @JsonKey(name: "due_return_data")
  String? due_return_data;

  factory OverdueList.fromJson(Map<String, dynamic> json) =>
      _$OverdueListFromJson(json);

  Map<String, dynamic> toJson() => _$OverdueListToJson(this);
}