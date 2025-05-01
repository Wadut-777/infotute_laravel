import 'package:json_annotation/json_annotation.dart';
part 'StudentAttendaceRespponse.g.dart';


@JsonSerializable()
class StudentAttendanceResponse {
  StudentAttendanceResponse({
      this.month, 
      this.subject, 
      this.attendance,
      this.status,});

  @JsonKey(name: "month")
  String? month;
  @JsonKey(name: "subject")
  Subject? subject;
  /*@JsonKey(name: "attendance")
  Attendance? attendance;*/
  @JsonKey(name: "attendance")
  Map<String, AttendanceRecord>? attendance;
  @JsonKey(name: "status")
  List<Status>? status;


  factory StudentAttendanceResponse.fromJson(Map<String, dynamic> json) =>
      _$StudentAttendanceResponseFromJson(json);

  Map<String, dynamic> toJson() => _$StudentAttendanceResponseToJson(this);

}

@JsonSerializable()
class Subject {
  Subject({
    this.id,
    this.name,
    this.code,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "name")
  String? name;
 @JsonKey(name: "code")
  String? code;


  factory Subject.fromJson(Map<String, dynamic> json) =>
      _$SubjectFromJson(json);

  Map<String, dynamic> toJson() => _$SubjectToJson(this);

}

@JsonSerializable()
class Status {
  Status({
    this.id,
    this.status_name,
    this.status_code,
    this.status_color,
    this.total,});

 @JsonKey(name: "id")
  String? id;
 @JsonKey(name: "status_name")
  String? status_name;
 @JsonKey(name: "status_code")
  String? status_code;
 @JsonKey(name: "status_color")
  String? status_color;
 @JsonKey(name: "total")
  String? total;


  factory Status.fromJson(Map<String, dynamic> json) =>
      _$StatusFromJson(json);

  Map<String, dynamic> toJson() => _$StatusToJson(this);

}

@JsonSerializable()
class AttendanceRecord {
  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "in_time")
  String? inTime;
  @JsonKey(name: "out_time")
  String? outTime;

  AttendanceRecord({
    this.id,
    this.inTime,
    this.outTime,
  });

  factory AttendanceRecord.fromJson(Map<String, dynamic> json) =>
      _$AttendanceRecordFromJson(json);

  Map<String, dynamic> toJson() => _$AttendanceRecordToJson(this);
}
