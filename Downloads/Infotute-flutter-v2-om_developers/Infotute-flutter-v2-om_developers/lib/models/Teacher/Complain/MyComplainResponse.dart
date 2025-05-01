import 'package:json_annotation/json_annotation.dart';
part 'MyComplainResponse.g.dart';

@JsonSerializable()
class MyComplainResponse {
  MyComplainResponse({
      this.newComplain,
      this.resolved, 
      this.pending, 
      this.progress, 
      this.total, 
      this.allComplainList, 
      this.newComplainList, 
      this.pendingComplainList, 
      this.progressComplainList, 
      this.reviewComplainList, 
      this.resolvedComplainList, 
      this.reopenComplainList, 
      this.closedComplainList,});

 @JsonKey(name: "new")
  String? newComplain;
 @JsonKey(name: "resolved")
  String? resolved;
 @JsonKey(name: "pending")
  String? pending;
 @JsonKey(name: "progress")
  String? progress;
 @JsonKey(name: "total")
  String? total;
 @JsonKey(name: "all_complain_list")
  List<AllComplainList>? allComplainList;
 @JsonKey(name: "new_complain_list")
  List<NewComplainList>? newComplainList;
 @JsonKey(name: "pending_complain_list")
  List<PendingComplainList>? pendingComplainList;
 @JsonKey(name: "progress_complain_list")
  List<ProgressComplainList>? progressComplainList;
 @JsonKey(name: "review_complain_list")
  List<ReviewComplainList>? reviewComplainList;
 @JsonKey(name: "resolved_complain_list")
  List<ResolvedComplainList>? resolvedComplainList;
 @JsonKey(name: "reopen_complain_list")
  List<ReopenComplainList>? reopenComplainList;
 @JsonKey(name: "closed_complain_list")
  List<ClosedComplainList>? closedComplainList;

  factory MyComplainResponse.fromJson(Map<String, dynamic> json) =>
      _$MyComplainResponseFromJson(json);

  Map<String, dynamic> toJson() => _$MyComplainResponseToJson(this);
}

@JsonSerializable()
class AllComplainList {
  AllComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;


  factory AllComplainList.fromJson(Map<String, dynamic> json) =>
      _$AllComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$AllComplainListToJson(this);
}

@JsonSerializable()
class NewComplainList {
  NewComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;


  factory NewComplainList.fromJson(Map<String, dynamic> json) =>
      _$NewComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$NewComplainListToJson(this);
}


@JsonSerializable()
class PendingComplainList {
  PendingComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;


  factory PendingComplainList.fromJson(Map<String, dynamic> json) =>
      _$PendingComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$PendingComplainListToJson(this);
}

@JsonSerializable()
class ProgressComplainList {
  ProgressComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;


  factory ProgressComplainList.fromJson(Map<String, dynamic> json) =>
      _$ProgressComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$ProgressComplainListToJson(this);
}

@JsonSerializable()
class ReviewComplainList {
  ReviewComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;


  factory ReviewComplainList.fromJson(Map<String, dynamic> json) =>
      _$ReviewComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$ReviewComplainListToJson(this);
}

@JsonSerializable()
class ResolvedComplainList {
  ResolvedComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});


  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;

  factory ResolvedComplainList.fromJson(Map<String, dynamic> json) =>
      _$ResolvedComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$ResolvedComplainListToJson(this);
}

@JsonSerializable()
class ReopenComplainList {
  ReopenComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});


  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;

  factory ReopenComplainList.fromJson(Map<String, dynamic> json) =>
      _$ReopenComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$ReopenComplainListToJson(this);
}

@JsonSerializable()
class ClosedComplainList {
  ClosedComplainList({
    this.id,
    this.title,
    this.description,
    this.complain_unique_id,
    this.complain_category,
    this.status,
    this.assign,
    this.issue_date,
    this.raised_by,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "description")
  String? description;
  @JsonKey(name: "complain_unique_id")
  String? complain_unique_id;
  @JsonKey(name: "complain_category")
  String? complain_category;
  @JsonKey(name: "status")
  String? status;
  @JsonKey(name: "assign")
  Assign? assign;
  @JsonKey(name: "issue_date")
  String? issue_date;
  @JsonKey(name: "raised_by")
  RaisedBy? raised_by;


  factory ClosedComplainList.fromJson(Map<String, dynamic> json) =>
      _$ClosedComplainListFromJson(json);

  Map<String, dynamic> toJson() => _$ClosedComplainListToJson(this);
}

@JsonSerializable()
class Assign {
  Assign({
    this.uniqueId,
    this.name,
    this.assignDate,
    this.photo,});

 @JsonKey(name: "unique_id")
  String? uniqueId;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "assign_date")
  String? assignDate;
 @JsonKey(name: "photo")
  String? photo;

  factory Assign.fromJson(Map<String, dynamic> json) =>
      _$AssignFromJson(json);

  Map<String, dynamic> toJson() => _$AssignToJson(this);
}

@JsonSerializable()
class RaisedBy {
  RaisedBy({
    this.uniqueId,
    this.name,
    this.userType,
    this.photo,});

 @JsonKey(name: "unique_id")
  String? uniqueId;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "user_type")
  String? userType;
 @JsonKey(name: "photo")
  String? photo;

  factory RaisedBy.fromJson(Map<String, dynamic> json) =>
      _$RaisedByFromJson(json);

  Map<String, dynamic> toJson() => _$RaisedByToJson(this);

}