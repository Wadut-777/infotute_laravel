import 'package:json_annotation/json_annotation.dart';
part 'FlipClassLectureResponse.g.dart';

@JsonSerializable()
class FlipClassLectureResponse {
  FlipClassLectureResponse({
      this.teacher, 
      this.subject, 
      this.chapter_name,
      this.lecture_name,
      this.lecture_description,
      this.detailLecture,});

  @JsonKey(name: "teacher")
  String? teacher;
  @JsonKey(name: "Subject")
  String? subject;
  @JsonKey(name: "chapter_name")
  String? chapter_name;
  @JsonKey(name: "lecture_name")
  String? lecture_name;
  @JsonKey(name: "lecture_description")
  String? lecture_description;
  @JsonKey(name: "DetailLecture")
  List<DetailLecture>? detailLecture;

  factory FlipClassLectureResponse.fromJson(Map<String, dynamic> json) =>
      _$FlipClassLectureResponseFromJson(json);

  Map<String, dynamic> toJson() => _$FlipClassLectureResponseToJson(this);

}

@JsonSerializable()
class DetailLecture {
  DetailLecture({
    this.id,
    this.type,
    this.title,
    this.url,});

  @JsonKey(name: "id")
  String? id;
  @JsonKey(name: "type")
  String? type;
  @JsonKey(name: "title")
  String? title;
  @JsonKey(name: "url")
  String? url;

  factory DetailLecture.fromJson(Map<String, dynamic> json) =>
      _$DetailLectureFromJson(json);

  Map<String, dynamic> toJson() => _$DetailLectureToJson(this);

}